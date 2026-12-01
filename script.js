(function () {
  var y = document.querySelector('[data-year]');
  if (y) y.textContent = new Date().getFullYear();

  var flag = document.querySelector('[data-show-if="fehler"]');
  if (flag && /[?&]fehler=1/.test(location.search)) flag.hidden = false;

  var form = document.querySelector('form[data-contact]');
  if (!form) return;
  var status = form.querySelector('[data-status]');
  var button = form.querySelector('button[type="submit"]');
  var ts = form.querySelector('input[name="ts"]');
  if (ts) ts.value = String(Date.now());

  // GitHub Pages führt kein PHP aus: dort ist die Seite nur eine Vorschau.
  var preview = /\.github\.io$/i.test(location.hostname);

  function show(msg, ok) {
    status.textContent = msg;
    status.className = 'notice ' + (ok ? 'ok' : 'error');
    status.hidden = false;
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }
    if (preview) {
      show('Vorschau auf GitHub Pages: Das Formular versendet hier nichts. Bitte schreib an support@juradeck.de.', false);
      return;
    }
    button.disabled = true;
    status.hidden = true;
    fetch(form.action, {
      method: 'POST',
      headers: { Accept: 'application/json' },
      body: new URLSearchParams(new FormData(form))
    })
      .then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (d) { return { ok: r.ok && d.ok, d: d }; });
      })
      .then(function (res) {
        if (res.ok) {
          form.reset();
          if (ts) ts.value = String(Date.now());
          show('Danke, deine Nachricht ist angekommen. Wir melden uns per E-Mail.', true);
        } else {
          show(res.d.error || 'Die Nachricht konnte nicht gesendet werden. Bitte schreib uns an support@juradeck.de.', false);
        }
      })
      .catch(function () {
        show('Keine Verbindung. Bitte versuch es erneut oder schreib uns an support@juradeck.de.', false);
      })
      .then(function () { button.disabled = false; });
  });
})();
