/* Menu page: category filter + live search with smooth transitions (falls back to normal links) */
(function () {
  const grid = document.getElementById('menu-grid'); if (!grid) return;
  const form = document.getElementById('menuSearch');
  let timer;

  async function load(url, push = true) {
    grid.classList.add('switching');
    try {
      const [res] = await Promise.all([fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } }), new Promise((r) => setTimeout(r, 260))]);
      const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
      grid.innerHTML = doc.getElementById('menu-grid').innerHTML;
      const pills = doc.getElementById('catPills'); if (pills) document.getElementById('catPills').innerHTML = pills.innerHTML;
      if (push) history.pushState({}, '', url);
      if (window.AOS) AOS.refresh();
    } catch (e) { location.href = url; return; }
    grid.classList.remove('switching');
  }

  document.addEventListener('click', (e) => {
    const link = e.target.closest('[data-menu-link]'); if (!link) return;
    e.preventDefault(); e.stopPropagation();
    load(link.href);
  }, true);

  form?.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
      const params = new URLSearchParams(new FormData(form));
      for (const [k, v] of [...params]) if (!v) params.delete(k);
      load(form.action + (params.toString() ? '?' + params : ''));
    }, 350);
  });
  form?.addEventListener('submit', (e) => { e.preventDefault(); form.dispatchEvent(new Event('input')); });
  window.addEventListener('popstate', () => load(location.href, false));

  // Food details quantity selector
  document.querySelectorAll('[data-qty-step]').forEach((b) => b.addEventListener('click', () => {
    const input = document.getElementById(b.dataset.target);
    input.value = Math.min(20, Math.max(1, (parseInt(input.value, 10) || 1) + parseInt(b.dataset.qtyStep, 10)));
  }));
})();
