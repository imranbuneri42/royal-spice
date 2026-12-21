/* Animations: preloader, navbar, counters, back-to-top, page transitions, AOS */
(function () {
  const $ = (s, r = document) => r.querySelector(s);
  const start = performance.now();

  // Preloader
  window.addEventListener('load', () => {
    const wait = Math.max(0, 700 - (performance.now() - start));
    setTimeout(() => $('#preloader')?.classList.add('done'), wait);
  });

  // AOS
  if (window.AOS) AOS.init({ duration: 800, easing: 'ease-out-cubic', once: true, offset: 70, disable: () => window.matchMedia('(prefers-reduced-motion: reduce)').matches });

  // Navbar + back-to-top
  const nav = $('.navbar-rs'), top = $('#backToTop');
  const onScroll = () => {
    nav?.classList.toggle('scrolled', window.scrollY > 40);
    top?.classList.toggle('show', window.scrollY > 500);
  };
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  top?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  // Animated counters (Intersection Observer)
  const counters = document.querySelectorAll('[data-count]');
  if (counters.length) {
    const io = new IntersectionObserver((entries) => entries.forEach((e) => {
      if (!e.isIntersecting) return;
      const el = e.target, target = parseInt(el.dataset.count, 10) || 0, dur = 1600, t0 = performance.now();
      const tick = (t) => {
        const p = Math.min((t - t0) / dur, 1);
        el.textContent = Math.floor((1 - Math.pow(1 - p, 3)) * target).toLocaleString();
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
      io.unobserve(el);
    }), { threshold: .4 });
    counters.forEach((c) => io.observe(c));
  }

  // Page transition on internal links
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a');
    if (!a || e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) return;
    const href = a.getAttribute('href');
    if (!href || href.startsWith('#') || a.target === '_blank' || a.hasAttribute('data-no-transition') || a.hasAttribute('data-bs-toggle')) return;
    if (a.origin !== location.origin || a.pathname === location.pathname && a.hash) return;
    e.preventDefault();
    document.body.classList.add('page-leave');
    setTimeout(() => (location.href = a.href), 230);
  });
  window.addEventListener('pageshow', () => document.body.classList.remove('page-leave'));

  // Loading spinner on form submit
  document.addEventListener('submit', (e) => {
    const f = e.target;
    if (f.matches('.add-to-cart-form, [data-no-spinner]')) return;
    const btn = f.querySelector('button[type=submit]:not([data-no-spinner])');
    if (btn && !btn.disabled) {
      setTimeout(() => { btn.disabled = true; btn.dataset.html = btn.innerHTML; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Please wait'; }, 0);
    }
  });
  window.addEventListener('pageshow', () => document.querySelectorAll('button[data-html]').forEach((b) => { b.disabled = false; b.innerHTML = b.dataset.html; }));
})();
