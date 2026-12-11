const selector = {
  list: '.c-timeline-list',
  item: ':scope > .c-timeline-list__item',
  card: '.c-timeline-box',
};

const layoutTimeline = (list) => {
  const items = [...list.querySelectorAll(selector.item)];

  if (items.length < 2) return;

  const stackGap = Number.parseFloat(
    getComputedStyle(list).getPropertyValue('--timeline-stack-gap')
  ) || 0;
  const heights = items.map((item) => {
    const card = item.querySelector(selector.card);

    return (card || item).getBoundingClientRect().height;
  });
  const tops = [0];

  for (let index = 1; index < items.length; index += 1) {
    let top = tops[index - 1] + heights[index - 1] / 2;

    if (index >= 2) {
      const minimumTop = tops[index - 2] + heights[index - 2] + stackGap;

      if (top < minimumTop) top = minimumTop;
    }

    tops.push(top);
  }

  items.forEach((item, index) => {
    if (index === 0) {
      item.style.marginTop = '';
    } else {
      const pull = tops[index] - (tops[index - 1] + heights[index - 1]);
      item.style.marginTop = `${pull}px`;
    }

    const spine = index === items.length - 1 ? 0 : tops[index + 1] - tops[index];
    item.style.setProperty('--timeline-spine', `${spine}px`);
  });
};

const Timeline = {
  init() {
    const lists = document.querySelectorAll(selector.list);

    if (!lists.length) return;

    lists.forEach((list) => {
      let frame = 0;

      const schedule = () => {
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(() => layoutTimeline(list));
      };

      schedule();

      if ('ResizeObserver' in window) {
        const observer = new ResizeObserver(schedule);
        list.querySelectorAll(selector.card).forEach((card) => observer.observe(card));
      } else {
        window.addEventListener('resize', schedule);
      }

      if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(schedule);
      }
    });
  },
};

Timeline.init();
