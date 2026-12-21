/* Cart: AJAX add-to-cart with badge + toast animations */
(function () {
  const csrf = document.querySelector('meta[name=csrf-token]')?.content;
  window.toast = function (msg, type = 'success') {
    const wrap = document.getElementById('toastWrap'); if (!wrap) return;
    const t = document.createElement('div');
    t.className = 'toast-rs ' + type; t.textContent = msg; wrap.appendChild(t);
    setTimeout(() => { t.classList.add('out'); setTimeout(() => t.remove(), 400); }, 2800);
  };

  document.addEventListener('submit', async (e) => {
    const form = e.target.closest('.add-to-cart-form'); if (!form) return;
    e.preventDefault();
    const btn = form.querySelector('button[type=submit]'); const original = btn.innerHTML;
    btn.disabled = true;
    try {
      const res = await fetch(form.action, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, body: new FormData(form) });
      const data = await res.json();
      if (!res.ok) throw new Error(data.message || 'Could not add item.');
      const badge = document.getElementById('cartBadge');
      if (badge) { badge.textContent = data.count; badge.classList.remove('d-none', 'bump'); void badge.offsetWidth; badge.classList.add('bump'); }
      btn.classList.add('btn-added'); btn.innerHTML = '<i class="bi bi-check2"></i> Added';
      toast(data.message);
      setTimeout(() => { btn.classList.remove('btn-added'); btn.innerHTML = original; btn.disabled = false; }, 1400);
    } catch (err) {
      toast(err.message, 'error'); btn.innerHTML = original; btn.disabled = false;
    }
  });

  // Cart page: animate row removal before submitting
  document.addEventListener('submit', (e) => {
    const f = e.target.closest('.remove-form'); if (!f || f.dataset.go) return;
    e.preventDefault();
    f.closest('.cart-row')?.classList.add('removing');
    f.dataset.go = 1; setTimeout(() => f.submit(), 380);
  });
})();
