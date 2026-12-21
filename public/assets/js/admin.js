(function () {
  document.getElementById('sidebarToggle')?.addEventListener('click', () => document.getElementById('sidebar').classList.toggle('open'));
  // confirm destructive actions
  document.addEventListener('submit', (e) => {
    const f = e.target.closest('[data-confirm]');
    if (f && !confirm(f.dataset.confirm)) e.preventDefault();
  });
  // image preview on file select
  document.querySelectorAll('input[type=file][data-preview]').forEach((inp) => inp.addEventListener('change', () => {
    const img = document.getElementById(inp.dataset.preview);
    if (img && inp.files[0]) { img.src = URL.createObjectURL(inp.files[0]); img.classList.remove('d-none'); }
  }));
  // revenue chart
  const el = document.getElementById('revenueChart');
  if (el && window.Chart) {
    const d = JSON.parse(el.dataset.chart);
    new Chart(el, {
      type: 'line',
      data: { labels: d.labels, datasets: [{ label: 'Revenue (PKR)', data: d.values, borderColor: '#c9a24b', backgroundColor: 'rgba(201,162,75,.15)', fill: true, tension: .35, pointRadius: 3 }] },
      options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
        scales: { x: { ticks: { color: '#a99c86' }, grid: { display: false } }, y: { beginAtZero: true, ticks: { color: '#a99c86' }, grid: { color: 'rgba(201,162,75,.1)' } } } }
    });
  }
})();
