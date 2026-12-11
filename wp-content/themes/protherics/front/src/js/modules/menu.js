const selector = {
  hamburger: '.js-menu-button',
  menuItemWithSubmenu: '.js-menu-btn',
  header: '.l-header',
  menuItem: '.c-main-nav-list__item',
  openMenuItem: '.c-main-nav-list__item.is-open',
  searchBar: '.js-search-bar',
  submenu: '.c-main-nav-list__submenu',
  submenuLink: '.c-main-nav-sublist__link',
}

const state = {
  isOpen: 'is-open',
}

const Menu = {
  header: null,
  hamburger: null,
  searchBar: null,
  itemsWithSubmenu: [],

  handleCloseSearchBar: () => {
    if (Menu.searchBar) {
      Menu.searchBar.classList.remove(state.isOpen);
    }
  },

  setExpanded: (button, isExpanded) => {
    if (button) {
      button.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
    }
  },

  closeMenuItem: (menuItem) => {
    if (!menuItem) return;
    menuItem.classList.remove(state.isOpen);
    const button = menuItem.querySelector(selector.menuItemWithSubmenu);
    Menu.setExpanded(button, false);
  },

  closeAllSubmenus: (except = null) => {
    Menu.header.querySelectorAll(selector.openMenuItem).forEach((item) => {
      if (item !== except) {
        Menu.closeMenuItem(item);
      }
    });
  },

  openMenuItem: (menuItem) => {
    Menu.closeAllSubmenus(menuItem);
    menuItem.classList.add(state.isOpen);
    const button = menuItem.querySelector(selector.menuItemWithSubmenu);
    Menu.setExpanded(button, true);
  },

  handleToggleMenu: () => {
    const willOpen = !Menu.header.classList.contains(state.isOpen);
    Menu.header.classList.toggle(state.isOpen);

    if (!willOpen) {
      Menu.closeAllSubmenus();
    }

    const burgerButton = Menu.hamburger.querySelector('button');
    if (burgerButton) {
      burgerButton.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
      burgerButton.setAttribute('aria-label', willOpen ? 'Close the menu' : 'Open the menu');
    }
  },

  isDesktop: () => window.matchMedia('(min-width: 1024px)').matches,

  handleToggleSubmenu: (e) => {
    // Desktop opens on hover / focus-within via CSS; keep click for mobile + touch
    if (Menu.isDesktop()) {
      return;
    }

    const menuLink = e.currentTarget;
    const menuItem = menuLink.closest(selector.menuItem);

    Menu.handleCloseSearchBar();

    if (menuItem.classList.contains(state.isOpen)) {
      Menu.closeMenuItem(menuItem);
    } else {
      Menu.openMenuItem(menuItem);
    }
  },

  handleDesktopHoverEnter: (e) => {
    if (!Menu.isDesktop()) return;
    const menuItem = e.currentTarget;
    Menu.handleCloseSearchBar();
    Menu.openMenuItem(menuItem);
  },

  handleDesktopHoverLeave: (e) => {
    if (!Menu.isDesktop()) return;
    Menu.closeMenuItem(e.currentTarget);
  },

  handleDocumentClick: (e) => {
    if (!Menu.header.contains(e.target)) {
      Menu.closeAllSubmenus();
      return;
    }

    // Close desktop dropdown when clicking another top-level item without children
    const clickedItem = e.target.closest(selector.menuItem);
    if (
      clickedItem
      && !clickedItem.classList.contains('c-main-nav-list__item--has-children')
      && window.matchMedia('(min-width: 1024px)').matches
    ) {
      Menu.closeAllSubmenus();
    }
  },

  handleKeydown: (e) => {
    if (e.key !== 'Escape') return;

    const openItem = Menu.header.querySelector(selector.openMenuItem);
    if (openItem) {
      const button = openItem.querySelector(selector.menuItemWithSubmenu);
      Menu.closeMenuItem(openItem);
      if (button) button.focus();
      return;
    }

    if (Menu.header.classList.contains(state.isOpen)) {
      Menu.handleToggleMenu();
      const burgerButton = Menu.hamburger.querySelector('button');
      if (burgerButton) burgerButton.focus();
    }
  },

  handleSubmenuKeydown: (e) => {
    const menuItem = e.currentTarget.closest(selector.menuItem);
    if (!menuItem || !menuItem.classList.contains(state.isOpen)) return;

    const links = Array.from(menuItem.querySelectorAll(selector.submenuLink));
    if (!links.length) return;

    const currentIndex = links.indexOf(document.activeElement);

    if (e.key === 'ArrowDown') {
      e.preventDefault();
      const next = currentIndex < 0 ? 0 : (currentIndex + 1) % links.length;
      links[next].focus();
    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      const prev = currentIndex <= 0 ? links.length - 1 : currentIndex - 1;
      links[prev].focus();
    } else if (e.key === 'Home') {
      e.preventDefault();
      links[0].focus();
    } else if (e.key === 'End') {
      e.preventDefault();
      links[links.length - 1].focus();
    }
  },

  addEventListeners: () => {
    Menu.hamburger.addEventListener('click', Menu.handleToggleMenu);

    Menu.itemsWithSubmenu.forEach((itemWithSubmenu) => {
      itemWithSubmenu.addEventListener('click', Menu.handleToggleSubmenu);
      itemWithSubmenu.addEventListener('keydown', Menu.handleSubmenuKeydown);

      const menuItem = itemWithSubmenu.closest(selector.menuItem);
      if (menuItem) {
        menuItem.addEventListener('mouseenter', Menu.handleDesktopHoverEnter);
        menuItem.addEventListener('mouseleave', Menu.handleDesktopHoverLeave);

        const submenu = menuItem.querySelector(selector.submenu);
        if (submenu) {
          submenu.addEventListener('keydown', Menu.handleSubmenuKeydown);
        }
      }
    });

    document.addEventListener('click', Menu.handleDocumentClick);
    document.addEventListener('keydown', Menu.handleKeydown);
  },

  init: () => {
    Menu.header = document.querySelector(selector.header);
    Menu.hamburger = document.querySelector(selector.hamburger);
    Menu.itemsWithSubmenu = document.querySelectorAll(selector.menuItemWithSubmenu);
    Menu.searchBar = document.querySelector(selector.searchBar);

    if (!Menu.header || !Menu.hamburger) return;

    const burgerButton = Menu.hamburger.querySelector('button');
    if (burgerButton) {
      burgerButton.setAttribute('aria-expanded', 'false');
      burgerButton.setAttribute('aria-controls', 'main-menu');
    }

    Menu.addEventListeners();
  },
}

Menu.init();
