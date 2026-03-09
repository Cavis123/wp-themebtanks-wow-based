(function () {
  function initSmoothScroll() {
    document.querySelectorAll('[data-scroll], .site-nav a[href^="#"]').forEach(function (el) {
      el.addEventListener('click', function (e) {
        const href = el.getAttribute('href');
        if (!href || !href.startsWith('#')) return;

        const target = document.querySelector(href);
        if (!target) return;

        e.preventDefault();
        const headerOffset = 76;
        const elementPosition = target.getBoundingClientRect().top + window.scrollY;
        window.scrollTo({ top: elementPosition - headerOffset, behavior: 'smooth' });
      });
    });
  }

  function initMobileNav() {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('.site-nav');
    if (!toggle || !nav) return;

    const closeSubmenus = function () {
      nav.querySelectorAll('.menu-item-has-children.is-open').forEach(function (item) {
        item.classList.remove('is-open');
        const button = item.querySelector(':scope > .submenu-toggle');
        if (button) button.setAttribute('aria-expanded', 'false');
      });
    };

    const closeMenu = function () {
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
      closeSubmenus();
    };

    nav.querySelectorAll('.menu-item-has-children').forEach(function (item, index) {
      const link = item.querySelector(':scope > a');
      const submenu = item.querySelector(':scope > .sub-menu');
      if (!link || !submenu) return;

      let button = item.querySelector(':scope > .submenu-toggle');
      if (!button) {
        button = document.createElement('button');
        button.type = 'button';
        button.className = 'submenu-toggle';
        button.setAttribute('aria-label', 'Toggle submenu');
        const submenuId = submenu.id || ('submenu-' + index + '-' + Math.random().toString(36).slice(2, 7));
        submenu.id = submenuId;
        button.setAttribute('aria-controls', submenuId);
        button.setAttribute('aria-expanded', 'false');
        item.appendChild(button);
      }

      button.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        const isMobile = window.matchMedia('(max-width: 920px)').matches;
        if (!isMobile) return;

        const isOpen = item.classList.toggle('is-open');
        button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });
    });

    toggle.addEventListener('click', function () {
      const isOpen = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      if (!isOpen) closeSubmenus();
    });

    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        if (!window.matchMedia('(max-width: 920px)').matches) return;
        closeMenu();
      });
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closeMenu();
    });

    document.addEventListener('click', function (event) {
      if (!nav.contains(event.target) && !toggle.contains(event.target)) closeMenu();
    });

    window.addEventListener('resize', function () {
      if (!window.matchMedia('(max-width: 920px)').matches) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        closeSubmenus();
      }
    });
  }

  function initHeaderState() {
    const header = document.querySelector('.site-header');
    if (!header) return;
    const update = function () {
      header.classList.toggle('scrolled', window.scrollY > 14);
    };
    update();
    window.addEventListener('scroll', update, { passive: true });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initSmoothScroll();
    initMobileNav();
    initHeaderState();
  });
})();
