// Passkey/WebAuthn: biometrik perangkat, login 1 klik.
(function () {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const b64ToBuf = (s) => {
    s = s.replace(/-/g, '+').replace(/_/g, '/');
    while (s.length % 4) s += '=';
    return Uint8Array.from(atob(s), (c) => c.charCodeAt(0)).buffer;
  };
  const bufToB64 = (buf) => btoa(String.fromCharCode(...new Uint8Array(buf)))
    .replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
  const supported = () => Boolean(window.isSecureContext && typeof window.PublicKeyCredential !== 'undefined' && navigator.credentials);
  const unsupportedReason = () => {
    if (!window.isSecureContext) return 'Halaman harus dibuka lewat HTTPS agar biometrik aktif.';
    if (typeof window.PublicKeyCredential === 'undefined') return 'Browser ini belum mendukung WebAuthn / Passkey.';
    return 'Biometrik belum didukung browser ini.';
  };

  async function postJson(url, body) {
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
      body: body ? JSON.stringify(body) : null,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw new Error(data.message || 'Gagal. Coba lagi.');
    return data;
  }

  function note(el, msg, ok) {
    if (!el) return;
    el.textContent = msg;
    el.className = 'alert mt-3 mb-0 ' + (ok ? 'alert-success' : 'alert-danger');
    el.classList.remove('d-none');
  }

  // Tombol "Aktifkan Biometrik" di Pengaturan Akun
  const registerBtn = document.getElementById('passkey-register');
  if (registerBtn) {
    const box = document.getElementById('passkey-note');
    if (!supported()) {
      registerBtn.disabled = true;
      note(box, 'Browser/perangkat ini belum mendukung passkey, atau halaman belum HTTPS.', false);
    }
    registerBtn.addEventListener('click', async () => {
      registerBtn.disabled = true;
      try {
        const options = await postJson(registerBtn.dataset.optionsUrl);
        options.challenge = b64ToBuf(options.challenge);
        options.user.id = b64ToBuf(options.user.id);
        options.excludeCredentials = (options.excludeCredentials || []).map((c) => ({ ...c, id: b64ToBuf(c.id) }));
        const cred = await navigator.credentials.create({ publicKey: options });
        const result = await postJson(registerBtn.dataset.registerUrl, {
          id: cred.id,
          name: 'Perangkat ini',
          response: {
            attestationObject: bufToB64(cred.response.attestationObject),
            clientDataJSON: bufToB64(cred.response.clientDataJSON),
            transports: cred.response.getTransports ? cred.response.getTransports() : [],
          },
        });
        note(box, result.message, true);
        setTimeout(() => location.reload(), 900);
      } catch (e) {
        note(box, e.message || 'Pendaftaran biometrik dibatalkan.', false);
        registerBtn.disabled = false;
      }
    });
  }

  // Tombol "Masuk dengan Biometrik" di halaman login (1 klik)
  const loginBtn = document.getElementById('passkey-login');
  if (loginBtn) {
    const box = document.getElementById('passkey-note');
    if (!supported()) {
      loginBtn.disabled = true;
      const reason = unsupportedReason();
      loginBtn.title = reason;
      note(box, reason, false);
    }
    loginBtn.addEventListener('click', async () => {
      loginBtn.disabled = true;
      try {
        const options = await postJson(loginBtn.dataset.optionsUrl);
        options.challenge = b64ToBuf(options.challenge);
        const cred = await navigator.credentials.get({ publicKey: options });
        const result = await postJson(loginBtn.dataset.loginUrl, {
          id: cred.id,
          response: {
            authenticatorData: bufToB64(cred.response.authenticatorData),
            clientDataJSON: bufToB64(cred.response.clientDataJSON),
            signature: bufToB64(cred.response.signature),
            userHandle: cred.response.userHandle ? bufToB64(cred.response.userHandle) : null,
          },
        });
        location.href = result.redirect;
      } catch (e) {
        note(box, e.message || 'Login biometrik dibatalkan.', false);
        loginBtn.disabled = false;
      }
    });
  }
})();
