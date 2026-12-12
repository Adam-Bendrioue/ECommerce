document.addEventListener('DOMContentLoaded', () => {
  document.body.classList.add('adamtech-loaded');
  const selectors = ['.product-card', '.panel', '.detail', '.section', '.category-card', '.family-card', '.filters', '.heading'];
  const els = document.querySelectorAll(selectors.join(','));
  els.forEach(el => el.classList.add('reveal-item'));
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    els.forEach(el => io.observe(el));
  } else {
    els.forEach(el => el.classList.add('is-visible'));
  }
});