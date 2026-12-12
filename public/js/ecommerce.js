(() => {
  const root = document.documentElement;
  document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
    const next = root.dataset.theme === 'light' ? 'dark' : 'light';
    root.dataset.theme = next;
    try { localStorage.setItem('ecommerce-theme', next); } catch(e) {}
  });
  const toggle = document.querySelector('[data-menu-toggle]');
  const nav = document.getElementById('main-navigation');
  toggle?.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
  });
  document.querySelectorAll('[data-quantity]').forEach(group => {
    const field = group.querySelector('input');
    group.querySelectorAll('[data-step]').forEach(button => button.addEventListener('click', () => {
      const current = Number(field.value) || Number(field.min) || 1;
      field.value = Math.max(Number(field.min), Math.min(Number(field.max), current + Number(button.dataset.step)));
      field.dispatchEvent(new Event('change', {bubbles:true}));
    }));
  });
  document.querySelectorAll('[data-password-toggle]').forEach(button => button.addEventListener('click', () => {
    const input = button.parentElement.querySelector('input');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
    button.setAttribute('aria-pressed', String(show));
  }));
  document.querySelectorAll('[data-dismiss]').forEach(button => button.addEventListener('click', () => button.closest('.alert')?.remove()));
  const back = document.querySelector('[data-back-top]');
  if(back) {
    const update = () => { back.hidden = window.scrollY < 400; };
    window.addEventListener('scroll', update, {passive:true}); update();
    back.addEventListener('click', () => window.scrollTo({top:0,behavior:window.matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'}));
  }
})();
