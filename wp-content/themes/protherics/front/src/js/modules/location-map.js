const selector = {
  section: '.l-location-map',
  map: '.js-location-map',
  data: '.js-location-map-data',
  reset: '.js-location-map-reset',
};

// Global callback name, must match the callback parameter in the template.
const callbackName = 'prothericsInitLocationMaps';

const config = {
  defaultCenter: { lat: 48.5, lng: 10 },
  defaultZoom: 4,
  singleLocationZoom: 6,
  fitPadding: 60,
  iconWidth: 22,
  iconHeight: 26,
  // Pin hover lift, in pixels and ms.
  hoverLift: 4,
  hoverDuration: 200,
  // Never closer than a continent, even on a large map.
  maxContinentZoom: 5,
  minContinentZoom: 2,
  // Camera move, in ms: a base time plus extra per zoom level, with a cap.
  continuousBase: 700,
  continuousPerZoom: 350,
  continuousMax: 2200,
};

// Running camera animations, one per map.
const animations = new WeakMap();

// Checked in order. Smaller regions come before the ones that overlap them.
const continents = [
  { north: 71, south: 35, west: -25, east: 40 },
  { north: 37, south: -35, west: -18, east: 52 },
  { north: 70, south: 25, west: -140, east: -52 },
  { north: 13, south: -56, west: -82, east: -34 },
  { north: -9, south: -44, west: 112, east: 154 },
  { north: 77, south: -10, west: 40, east: 180 },
];

// Muted palette that follows the theme colours. No POI, transit or labels.
const mapStyles = [
  { featureType: 'poi', stylers: [{ visibility: 'off' }] },
  { featureType: 'transit', stylers: [{ visibility: 'off' }] },
  { featureType: 'road', stylers: [{ visibility: 'off' }] },
  { elementType: 'labels', stylers: [{ visibility: 'off' }] },
  { featureType: 'landscape', elementType: 'geometry', stylers: [{ color: '#D6D1CB' }] },
  { featureType: 'water', elementType: 'geometry', stylers: [{ color: '#F4F2EF' }] },
  { featureType: 'administrative', elementType: 'geometry.stroke', stylers: [{ color: '#F4F2EF' }] },
  { featureType: 'administrative.country', elementType: 'geometry.stroke', stylers: [{ color: '#F4F2EF' }, { weight: 2 }] },
];

const LocationMap = {
  parseData(script) {
    if (!script) return null;

    try {
      return JSON.parse(script.textContent);
    } catch (error) {
      console.error(error);
      return null;
    }
  },

  // The box is taller than the image by the hover lift, so the lifted pin
  // still covers the pointer and does not flicker at its tip.
  markerIcon(url) {
    return {
      url,
      size: new google.maps.Size(config.iconWidth, config.iconHeight + config.hoverLift),
      scaledSize: new google.maps.Size(config.iconWidth, config.iconHeight),
      anchor: new google.maps.Point(config.iconWidth / 2, config.iconHeight),
    };
  },

  loadIcon(url) {
    if (!url || !window.google || !window.google.maps) return null;

    return LocationMap.markerIcon(url);
  },

  // Moves the icon anchor rather than the element, so it works however Google draws the marker.
  liftMarker(marker, lifted) {
    const icon = marker.getIcon();
    if (!icon || typeof icon === 'string' || !icon.anchor) return;

    const from = icon.anchor.y;
    const to = config.iconHeight + (lifted ? config.hoverLift : 0);

    cancelAnimationFrame(marker.get('liftFrame'));
    if (from === to) return;

    const start = performance.now();

    const step = (now) => {
      const progress = Math.min(1, (now - start) / config.hoverDuration);
      const eased = 1 - Math.pow(1 - progress, 3);

      marker.setIcon({
        ...icon,
        anchor: new google.maps.Point(icon.anchor.x, from + (to - from) * eased),
      });

      if (progress < 1) marker.set('liftFrame', requestAnimationFrame(step));
    };

    marker.set('liftFrame', requestAnimationFrame(step));
  },

  bindLift(marker) {
    marker.addListener('mouseover', () => LocationMap.liftMarker(marker, true));
    marker.addListener('mouseout', () => LocationMap.liftMarker(marker, false));
  },

  loadIcons(pins) {
    return Object.fromEntries(
      pins.map((pin) => [pin.id, LocationMap.loadIcon(pin.icon)])
    );
  },

  isValidPosition(position) {
    return (
      position.lat >= -90 &&
      position.lat <= 90 &&
      position.lng >= -180 &&
      position.lng <= 180
    );
  },

  latRad(lat) {
    const sin = Math.sin((lat * Math.PI) / 180);
    const radX2 = Math.log((1 + sin) / (1 - sin)) / 2;

    return Math.max(Math.min(radX2, Math.PI), -Math.PI) / 2;
  },

  zoomForSpan(mapPx, fraction) {
    if (!mapPx || !fraction) return config.minContinentZoom;

    return Math.round(Math.log(mapPx / 256 / fraction) / Math.LN2);
  },

  zoomForContinent(map, position) {
    const continent = continents.find(
      (area) =>
        position.lat <= area.north &&
        position.lat >= area.south &&
        position.lng >= area.west &&
        position.lng <= area.east
    );

    if (!continent) return config.minContinentZoom;

    const latFraction =
      (LocationMap.latRad(continent.north) - LocationMap.latRad(continent.south)) /
      Math.PI;
    let lngDiff = continent.east - continent.west;
    if (lngDiff < 0) lngDiff += 360;
    const lngFraction = lngDiff / 360;

    const mapEl = map.getDiv();
    const zoom = Math.min(
      LocationMap.zoomForSpan(mapEl.offsetWidth, lngFraction),
      LocationMap.zoomForSpan(mapEl.offsetHeight, latFraction)
    );

    return Math.max(config.minContinentZoom, Math.min(zoom, config.maxContinentZoom));
  },

  stopAnimation(map) {
    const animation = animations.get(map);
    if (!animation) return;

    window.cancelAnimationFrame(animation.frame);
    animations.delete(map);
  },

  easeInOut(progress) {
    return progress < 0.5
      ? 4 * progress * progress * progress
      : 1 - Math.pow(-2 * progress + 2, 3) / 2;
  },

  animateCamera(map, center, zoom, done) {
    LocationMap.stopAnimation(map);

    const projection = map.getProjection();
    const reduceMotion =
      window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!projection || reduceMotion) {
      map.setCenter(center);
      map.setZoom(zoom);
      if (done) done();
      return;
    }

    LocationMap.animateContinuous(map, center, zoom, done);
  },

  // Fractional zoom and centre in one call. Vector maps have moveCamera, which
  // sets both at once; raster maps take them one after the other.
  setCamera(map, center, zoom) {
    if (typeof map.moveCamera === 'function') {
      map.moveCamera({ center, zoom });
      return;
    }

    map.setCenter(center);
    map.setZoom(zoom);
  },

  // One continuous move: the zoom and the centre change together on every frame
  // with fractional map.setZoom values. The centre follows the zoom so the target
  // glides to the middle of the map instead of drifting past it.
  animateContinuous(map, center, zoom, done) {
    const projection = map.getProjection();
    const startZoom = map.getZoom();
    const from = projection.fromLatLngToPoint(map.getCenter());
    const to = projection.fromLatLngToPoint(new google.maps.LatLng(center));

    // Take the short way round the world.
    if (to.x - from.x > 128) to.x -= 256;
    if (from.x - to.x > 128) to.x += 256;

    const animation = { frame: 0 };
    const levels = Math.abs(zoom - startZoom);
    const duration = Math.min(
      config.continuousBase + levels * config.continuousPerZoom,
      config.continuousMax
    );
    const startScale = Math.pow(2, -startZoom);
    const scaleSpan = startScale - Math.pow(2, -zoom);
    const startTime = window.performance.now();

    const finish = () => {
      animations.delete(map);
      LocationMap.setCamera(map, center, zoom);
      if (done) done();
    };

    const tick = (now) => {
      const progress = Math.min((now - startTime) / duration, 1);
      const eased = LocationMap.easeInOut(progress);
      const currentZoom = startZoom + (zoom - startZoom) * eased;

      // How far along the path the centre has to be at this zoom.
      const travelled =
        Math.abs(scaleSpan) < 1e-9
          ? eased
          : (startScale - Math.pow(2, -currentZoom)) / scaleSpan;

      LocationMap.setCamera(map, projection.fromPointToLatLng(
        new google.maps.Point(
          from.x + (to.x - from.x) * travelled,
          from.y + (to.y - from.y) * travelled
        )
      ), currentZoom);

      if (progress < 1) {
        animation.frame = window.requestAnimationFrame(tick);
      } else {
        finish();
      }
    };

    animations.set(map, animation);
    animation.frame = window.requestAnimationFrame(tick);
  },

  focusPin(map, position, done) {
    if (!LocationMap.isValidPosition(position)) {
      if (done) done();
      return;
    }

    const targetZoom = LocationMap.zoomForContinent(map, position);
    // Stay at a closer zoom if the user already zoomed in past continent level.
    const zoom = Math.max(targetZoom, map.getZoom());

    LocationMap.animateCamera(map, position, zoom, done);
  },

  createPopup(location, onClose) {
    const popup = document.createElement('div');
    popup.className = 'c-location-map__popup';

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'c-location-map__popup-close';
    closeBtn.setAttribute('aria-label', 'Close');
    closeBtn.addEventListener('click', onClose);
    popup.appendChild(closeBtn);

    if (location.title) {
      const title = document.createElement('h3');
      title.className = 'c-location-map__popup-title';
      title.textContent = location.title;
      popup.appendChild(title);
    }

    if (location.address) {
      // Address is HTML from the WYSIWYG field, already sanitised with wp_kses_post in PHP.
      const content = document.createElement('div');
      content.className = 'c-location-map__popup-content';
      content.innerHTML = location.address;
      popup.appendChild(content);
    }

    if (location.cta && location.cta.url && location.cta.title) {
      const cta = document.createElement('a');
      cta.className =
        'c-btn c-btn--primary c-btn--arrowed c-btn--small c-location-map__popup-cta';
      cta.href = location.cta.url;
      cta.textContent = location.cta.title;

      if (location.cta.target) {
        cta.target = location.cta.target;
      }

      if (location.cta.target === '_blank') {
        cta.rel = 'noopener noreferrer';
      }

      popup.appendChild(cta);
    }

    return popup;
  },

  initMap(element, data, icons) {
    const options = {
      center: config.defaultCenter,
      zoom: config.defaultZoom,
      mapTypeControl: false,
      streetViewControl: false,
      fullscreenControl: false,
      // Show the classic + / − buttons instead of the collapsed camera control.
      cameraControl: false,
      zoomControl: true,
    };

    // A Map ID means vector rendering with the style set in Google Cloud Console.
    // Google ignores inline styles in that case, so only add them without an ID.
    if (data.mapId) {
      options.mapId = data.mapId;
    } else {
      options.styles = mapStyles;
    }

    const map = new google.maps.Map(element, options);

    const infoWindow = new google.maps.InfoWindow({
      headerDisabled: true,
      maxWidth: 250,
    });

    const bounds = new google.maps.LatLngBounds();
    let activeMarker = null;
    let defaultView = null;

    data.locations.forEach((location) => {
      const position = { lat: location.latitude, lng: location.longitude };
      if (!LocationMap.isValidPosition(position)) return;

      const marker = new google.maps.Marker({
        map,
        position,
        title: location.title || '',
        icon: (location.pinId && icons[location.pinId]) || undefined,
      });

      LocationMap.bindLift(marker);

      const openPopup = () => {
        infoWindow.setContent(
          LocationMap.createPopup(location, () => infoWindow.close())
        );
        infoWindow.open({ anchor: marker, map });
      };

      marker.addListener('click', () => {
        infoWindow.close();
        activeMarker = marker;

        // Open the popup once the camera has arrived, so it does not fight the glide.
        LocationMap.focusPin(map, position, () => {
          if (activeMarker !== marker) return;

          openPopup();
        });
      });

      bounds.extend(position);
    });

    // Dragging takes over from a running glide.
    map.addListener('dragstart', () => LocationMap.stopAnimation(map));

    const locationCount = data.locations.filter((location) =>
      LocationMap.isValidPosition({ lat: location.latitude, lng: location.longitude })
    ).length;

    if (locationCount > 1) {
      map.fitBounds(bounds, config.fitPadding);
    } else if (locationCount === 1) {
      map.setCenter(bounds.getCenter());
      map.setZoom(config.singleLocationZoom);
    }

    // Capture the opening view once fitBounds (or the single-pin zoom) has settled.
    const captureDefault = map.addListener('idle', () => {
      google.maps.event.removeListener(captureDefault);

      const center = map.getCenter();
      if (!center) return;

      defaultView = {
        center: center.toJSON(),
        zoom: map.getZoom(),
      };
    });

    const section = element.closest(selector.section);
    const resetBtn = section ? section.querySelector(selector.reset) : null;

    if (resetBtn) {
      resetBtn.addEventListener('click', () => {
        if (!defaultView) return;

        infoWindow.close();
        activeMarker = null;
        LocationMap.animateCamera(map, defaultView.center, defaultView.zoom);
      });
    }
  },

  initBlock(element) {
    const section = element.closest(selector.section);
    const data = LocationMap.parseData(
      section ? section.querySelector(selector.data) : null
    );

    if (!data) return;

    const pins = data.pins || [];
    const icons = LocationMap.loadIcons(pins);

    LocationMap.initMap(element, data, icons);
  },

  initAll() {
    if (!window.google || !window.google.maps) return;

    document.querySelectorAll(selector.map).forEach((element) => {
      LocationMap.initBlock(element);
    });
  },
};

// Google Maps calls this once the API is loaded (see callback parameter in the template).
window[callbackName] = LocationMap.initAll;

// Fallback in case the API was already loaded before this module ran.
if (window.google && window.google.maps) {
  LocationMap.initAll();
}
