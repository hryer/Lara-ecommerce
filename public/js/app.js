// Orizin: small progressive enhancements. Every page works without this file.
(function () {
  'use strict';
  var root = document.documentElement;
  root.classList.remove('no-js');

  // Mobile navigation toggle.
  var header = document.querySelector('.site-header');
  var toggle = document.querySelector('.nav-toggle');
  if (header && toggle) {
    toggle.addEventListener('click', function () {
      var open = header.getAttribute('data-open') === 'true';
      header.setAttribute('data-open', open ? 'false' : 'true');
      toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
    });
  }

  // Close an open <details class="menu"> when clicking elsewhere or pressing Escape.
  document.addEventListener('click', function (e) {
    document.querySelectorAll('details.menu[open]').forEach(function (d) {
      if (!d.contains(e.target)) d.removeAttribute('open');
    });
  });
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    document.querySelectorAll('details.menu[open]').forEach(function (d) {
      d.removeAttribute('open');
      d.querySelector('summary').focus();
    });
  });

  // Destructive links (data-confirm) ask first in a dialog.
  var dialog = document.getElementById('confirm-dialog');
  if (dialog && typeof dialog.showModal === 'function') {
    var text = dialog.querySelector('[data-confirm-text]');
    var go = dialog.querySelector('[data-confirm-go]');
    document.addEventListener('click', function (e) {
      var link = e.target.closest('a[data-confirm]');
      if (!link) return;
      e.preventDefault();
      text.textContent = link.getAttribute('data-confirm');
      go.setAttribute('href', link.getAttribute('href'));
      dialog.showModal();
    });
    dialog.querySelector('[data-confirm-cancel]').addEventListener('click', function () {
      dialog.close();
    });
  }

  // Login page: fill a demo account.
  document.querySelectorAll('.demo-fill').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.getElementById('email').value = btn.getAttribute('data-email');
      document.getElementById('password').value = btn.getAttribute('data-password');
      document.getElementById('password').focus();
    });
  });
})();
