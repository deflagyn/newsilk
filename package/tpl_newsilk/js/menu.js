(function () {
  const body = document.body;
  const toggle = document.querySelector('[data-menu-toggle]');
  const closeTriggers = document.querySelectorAll('[data-menu-close]');
  const mobileMenu = document.getElementById('mobile-menu');
  const backdrop = document.querySelector('.menu-backdrop');

  if (!toggle || !mobileMenu || !backdrop) {
    return;
  }

  function openMenu() {
    mobileMenu.hidden = false;
    backdrop.hidden = false;
    mobileMenu.classList.add('is-open');
    backdrop.classList.add('is-open');
    body.classList.add('menu-open');
    toggle.setAttribute('aria-expanded', 'true');
  }

  function closeMenu() {
    mobileMenu.classList.remove('is-open');
    backdrop.classList.remove('is-open');
    body.classList.remove('menu-open');
    toggle.setAttribute('aria-expanded', 'false');
    setTimeout(() => {
      mobileMenu.hidden = true;
      backdrop.hidden = true;
    }, 220);
  }

  toggle.addEventListener('click', () => {
    if (mobileMenu.classList.contains('is-open')) {
      closeMenu();
      return;
    }
    openMenu();
  });

  closeTriggers.forEach((el) => el.addEventListener('click', closeMenu));

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeMenu();
    }
  });

  document.querySelectorAll('.has-submenu > .submenu-toggle').forEach((btn) => {
    btn.addEventListener('click', function () {
      const parent = this.closest('li');
      const expanded = parent.classList.toggle('is-open');
      this.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    });
  });
})();
