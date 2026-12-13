(function () {
  'use strict';

  const root = document.documentElement;

  function setThemeIcon() {
    const btn = document.getElementById('themeToggle');
    if (!btn) return;
    const dark = root.getAttribute('data-bs-theme') === 'dark';
    btn.innerHTML = dark ? '<i class="bi bi-sun"></i>' : '<i class="bi bi-moon-stars"></i>';
  }
  setThemeIcon();

  document.addEventListener('click', function (e) {
    const toggle = e.target.closest('#themeToggle');
    if (toggle) {
      const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-bs-theme', next);
      try { localStorage.setItem('wd-theme', next); } catch (err) {}
      setThemeIcon();
      document.dispatchEvent(new CustomEvent('wd:theme', { detail: next }));
    }
  });

  const sidebar = document.getElementById('appSidebar');
  const backdrop = document.getElementById('sidebarBackdrop');
  const sidebarToggle = document.getElementById('sidebarToggle');
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function () {
      sidebar.classList.toggle('show');
      if (backdrop) backdrop.classList.toggle('show');
    });
    if (backdrop) backdrop.addEventListener('click', function () {
      sidebar.classList.remove('show');
      backdrop.classList.remove('show');
    });
  }

  document.querySelectorAll('input[data-money]').forEach(function (input) {
    input.addEventListener('blur', function () {
      let v = input.value.trim().replace(/[R$\s.]/g, '').replace(',', '.');
      const n = parseFloat(v);
      if (!isNaN(n)) input.value = n.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    });
  });

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!confirm(form.getAttribute('data-confirm'))) e.preventDefault();
    });
  });

  setTimeout(function () {
    document.querySelectorAll('.alert-dismissible.auto-dismiss').forEach(function (el) {
      if (window.bootstrap) bootstrap.Alert.getOrCreateInstance(el).close();
    });
  }, 6000);

  window.WD = window.WD || {};
  window.WD.money = function (value) {
    return 'R$ ' + (parseFloat(value || 0)).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  };
  window.WD.debounce = function (fn, wait) {
    let t;
    return function () {
      const ctx = this, args = arguments;
      clearTimeout(t);
      t = setTimeout(function () { fn.apply(ctx, args); }, wait);
    };
  };
})();
