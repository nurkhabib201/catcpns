/* Icon mata untuk semua input password/secret: intip yang sedang diketik.
   Secret tersimpan tidak pernah dikirim server ke halaman ini. */
(function () {
  var EYE = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>';
  var EYE_OFF = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.9 4.2A9.5 9.5 0 0 1 12 4c6.5 0 10 8 10 8a13.2 13.2 0 0 1-2.2 3.1M6.6 6.6C3.8 8.5 2 12 2 12s3.5 8 10 8c1.5 0 2.9-.4 4.1-1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/><path d="m3 3 18 18"/></svg>';

  function attach(input) {
    if (input.dataset.passwordEye || input.type !== 'password') return;
    input.dataset.passwordEye = '1';
    var wrap = document.createElement('span');
    wrap.className = 'password-eye-wrap';
    // Pindahkan margin (mb-3 dll) ke pembungkus agar mata tetap di tengah input.
    Array.prototype.slice.call(input.classList).forEach(function (c) {
      if (/^m[btsexy]?-\d+$/.test(c)) { wrap.classList.add(c); input.classList.remove(c); }
    });
    input.parentNode.insertBefore(wrap, input);
    wrap.appendChild(input);
    input.classList.add('password-eye-input');

    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'password-eye-btn';
    btn.innerHTML = EYE_OFF;
    btn.setAttribute('aria-label', 'Lihat password');
    btn.setAttribute('aria-pressed', 'false');
    btn.title = 'Lihat password';
    btn.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.innerHTML = show ? EYE : EYE_OFF;
      btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Lihat password');
      btn.setAttribute('aria-pressed', show ? 'true' : 'false');
      btn.title = show ? 'Sembunyikan password' : 'Lihat password';
      input.focus({ preventScroll: true });
    });
    wrap.appendChild(btn);
  }

  function scan(node) {
    if (!node.querySelectorAll) return;
    node.querySelectorAll('input[type="password"]').forEach(attach);
  }

  function init() {
    scan(document);
    new MutationObserver(function (muts) {
      muts.forEach(function (m) {
        m.addedNodes.forEach(function (n) {
          if (n.nodeType !== 1) return;
          if (n.matches && n.matches('input[type="password"]')) attach(n);
          scan(n);
        });
      });
    }).observe(document.body, { childList: true, subtree: true });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
