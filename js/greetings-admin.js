/* Show Greetings - settings and bookings page. FPP loads this on the plugin's pages. */
(function () {
  'use strict';
  function start() {
    var app = document.getElementById('sgApp');
    if (!app) return;

    var BASE = 'api/plugin/fpp-plugin-greetings/';
    var $ = function (id) { return document.getElementById(id); };
    var settings = {};

    function api(path, body) {
      var opts = body === undefined ? { cache: 'no-store' } :
        { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) };
      return fetch(BASE + path, opts).then(function (r) {
        return r.json().catch(function () { return { ok: false, error: 'Unexpected reply (' + r.status + ')' }; })
          .then(function (j) { if (r.status === 503 && j && j.offline) showOffline(true); return j; });
      });
    }
    function esc(s) {
      return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
      });
    }
    function flash(id, text, ms) {
      $(id).textContent = text;
      if (ms) setTimeout(function () { if ($(id).textContent === text) $(id).textContent = ''; }, ms);
    }
    function toast(text, ok) {
      if (window.jQuery && jQuery.jGrowl) jQuery.jGrowl(text, { themeState: ok ? 'success' : 'danger' });
    }
    function showOffline(on) { $('sgOffline').classList.toggle('d-none', !on); }
    function fmtDay(d) {
      return new Date(d + 'T12:00').toLocaleDateString(undefined, { weekday: 'short', month: 'short', day: 'numeric' });
    }
    function fmtTime(t) {
      var p = t.split(':').map(Number);
      return ((p[0] + 11) % 12 + 1) + ':' + String(p[1]).padStart(2, '0') + (p[0] < 12 ? ' AM' : ' PM');
    }
    var STATUS = { pending: 'text-bg-warning', approved: 'text-bg-success', denied: 'text-bg-danger', cancelled: 'text-bg-secondary' };

    function loadBookings() {
      return api('sg/bookings' + ($('sgPast').checked ? '?past=1' : '')).then(function (list) {
        if (!Array.isArray(list)) return;
        showOffline(false);
        var waiting = list.filter(function (b) { return b.status === 'pending'; }).length;
        $('sgPending').textContent = waiting + ' waiting';
        if (!list.length) { $('sgRows').innerHTML = '<tr><td colspan="4" class="text-body-secondary p-3">No bookings yet.</td></tr>'; return; }
        var day = '', html = '';
        list.forEach(function (b) {
          var parts = b.slot.split(' '), d = parts[0], t = parts[1];
          if (d !== day) { day = d; html += '<tr class="table-active"><td colspan="4"><strong>' + esc(fmtDay(d)) + '</strong></td></tr>'; }
          var acts = [];
          if (b.status !== 'approved') acts.push('<button type="button" class="btn btn-sm btn-success" data-a="approve" data-id="' + b.id + '">Approve</button>');
          if (b.status === 'pending') acts.push('<button type="button" class="btn btn-sm btn-outline-danger" data-a="deny" data-id="' + b.id + '">Deny</button>');
          if (b.status === 'approved') acts.push('<button type="button" class="btn btn-sm btn-outline-secondary" data-a="cancel" data-id="' + b.id + '">Cancel</button>');
          acts.push('<button type="button" class="btn btn-sm btn-outline-secondary" data-a="delete" data-id="' + b.id + '" aria-label="Delete booking">Delete</button>');
          html += '<tr><td><strong>' + esc(b.name) + '</strong>' +
            (b.category ? ' <span class="badge bg-secondary-subtle text-secondary-emphasis">' + esc(b.category) + '</span>' : '') +
            (b.shown ? ' <span class="small text-body-secondary">shown ' + b.shown + '×</span>' : '') +
            '<div class="small text-body-secondary">' + esc(b.message) + '</div></td>' +
            '<td class="text-nowrap">' + esc(fmtTime(t)) + '</td>' +
            '<td><span class="badge ' + (STATUS[b.status] || 'text-bg-secondary') + '">' + esc(b.status) + '</span></td>' +
            '<td class="text-end"><div class="d-flex flex-wrap gap-1 justify-content-end">' + acts.join('') + '</div></td></tr>';
        });
        $('sgRows').innerHTML = html;
      });
    }

    function loadStatus() {
      return api('sg/status').then(function (s) {
        if (!s || s.ok === false) return;
        showOffline(false);
        var bits = [];
        if (s.now_showing) bits.push('Showing now: ' + s.now_showing);
        else if (s.last_shown) bits.push('Last shown at ' + new Date(s.last_shown.at).toLocaleTimeString() + ': ' + s.last_shown.text);
        if (s.last_error) bits.push('Last error: ' + s.last_error);
        $('sgStatus').textContent = bits.join(' · ') || 'Running (version ' + s.version + '). Nothing shown yet.';
        $('sgNoModel').classList.toggle('d-none', !!s.model_set);
        var badge = $('sgPublicBadge');
        badge.textContent = s.public_running ? 'Booking page on (port ' + s.public_port + ')' : (s.public_error || 'Booking page off');
        badge.className = 'badge ' + (s.public_running ? 'text-bg-success' : (s.public_error ? 'text-bg-danger' : 'text-bg-secondary'));
        if (s.longest_seconds) $('sgLongest').textContent = 'The longest possible message takes about ' + s.longest_seconds +
          ' seconds to scroll at these settings. Keep "Seconds a greeting needs" above that.';
      });
    }

    function fillSelect(sel, path, cur) {
      return api(path).then(function (names) {
        if (!Array.isArray(names)) names = [];
        if (cur && names.indexOf(cur) < 0) names.unshift(cur);
        sel.innerHTML = (sel.name === 'model' ? '<option value="">Choose a model…</option>' : '') +
          names.map(function (n) { return '<option>' + esc(n) + '</option>'; }).join('');
        sel.value = cur || '';
      });
    }

    function drawQR() {
      var url = settings.public_url, box = $('sgQr');
      box.innerHTML = '';
      $('sgQrUrl').textContent = url || 'Set the public booking address in Settings.';
      if (!url || typeof qrcode !== 'function') return;
      var qr = qrcode(0, 'M');
      qr.addData(url);
      qr.make();
      box.innerHTML = qr.createSvgTag({ cellSize: 4, margin: 2, scalable: true, alt: 'QR code for ' + url });
    }

    function syncTiming() {
      var m = $('sgTiming').value;
      document.querySelectorAll('.sgBetween').forEach(function (el) { el.classList.toggle('d-none', m !== 'between'); });
      $('sgSlotLen').classList.toggle('invisible', m === 'before_after');
    }

    function loadSlots() {
      return api('sg/slots').then(function (g) {
        if (!Array.isArray(g)) return;
        var times = [], total = 0;
        g.forEach(function (x) { total += x.slots.length; x.slots.forEach(function (s) { if (times.length < 8) times.push(s.label); }); });
        $('sgSlotPreview').textContent = 'Visitors can pick: ' + times.join(', ') + (total > 8 ? '…' : '') + ' (' + total + ' a night).';
      });
    }

    function loadSettings() {
      return api('sg/settings').then(function (s) {
        if (!s || s.ok === false) return;
        settings = s;
        var f = $('sgForm');
        Array.prototype.forEach.call(f.elements, function (el) {
          if (!el.name || !(el.name in s)) return;
          if (el.type === 'checkbox') el.checked = !!s[el.name];
          else el.value = s[el.name];
        });
        if (!s.fpp_url) f.elements.fpp_url.value = location.protocol + '//' + location.hostname + (location.port ? ':' + location.port : '');
        document.querySelectorAll('.sgPort').forEach(function (el) { el.textContent = s.public_port; });
        $('sgRetention').textContent = 'Bookings are deleted automatically ' + s.keep_days + ' days after their time. Names stay on this FPP only.';
        syncTiming();
        loadSlots();
        drawQR();
        fillSelect(f.elements.model, 'sg/models', s.model);
        fillSelect(f.elements.font, 'sg/fonts', s.font);
        var lines = (s.phrases || '').split('\n').filter(function (l) { return l.indexOf('|') >= 0 && l.trim().charAt(0) !== '#'; });
        $('sgTPhrase').innerHTML = lines.map(function (l, i) {
          var p = l.split('|');
          return '<option value="' + i + '">' + esc(p[0].trim()) + ': ' + esc(p.slice(1).join('|').trim()) + '</option>';
        }).join('');
      });
    }

    function formData() {
      var data = {};
      Array.prototype.forEach.call($('sgForm').elements, function (el) {
        if (el.name) data[el.name] = el.type === 'checkbox' ? el.checked : el.value;
      });
      return data;
    }

    $('sgForm').addEventListener('submit', function (e) {
      e.preventDefault();
      api('sg/settings', formData()).then(function (r) {
        if (r.ok === false) { flash('sgSMsg', 'Not saved: ' + (r.error || ''), 8000); toast('Settings not saved', false); return; }
        flash('sgSMsg', 'Saved.', 3000); toast('Settings saved', true);
        loadSettings(); loadBookings(); loadStatus();
      });
    });

    $('sgTiming').addEventListener('change', syncTiming);
    $('sgPast').addEventListener('change', loadBookings);

    $('sgRows').addEventListener('click', function (e) {
      var b = e.target.closest('button[data-a]');
      if (!b) return;
      if (b.dataset.a === 'delete' && !b.dataset.sure) { b.dataset.sure = '1'; b.textContent = 'Delete?'; return; }
      api('sg/bookings/' + b.dataset.id + '/' + b.dataset.a, {}).then(loadBookings);
    });

    function confirmButton(id, label, path) {
      var btn = $(id);
      btn.addEventListener('click', function () {
        if (!btn.dataset.sure) { btn.dataset.sure = '1'; btn.dataset.label = btn.textContent; btn.textContent = label; setTimeout(function () { btn.dataset.sure = ''; btn.textContent = btn.dataset.label; }, 4000); return; }
        btn.dataset.sure = ''; btn.textContent = btn.dataset.label;
        api(path, {}).then(function (r) { toast('Deleted ' + (r.deleted || 0) + ' booking(s)', true); loadBookings(); });
      });
    }
    confirmButton('sgDeletePast', 'Click again to delete past', 'sg/delete_past');
    confirmButton('sgDeleteAll', 'Click again to delete ALL', 'sg/delete_all');

    $('sgTest').addEventListener('click', function () {
      api('sg/test', { name: $('sgTName').value, gift: $('sgTGift').value, phrase: $('sgTPhrase').value }).then(function (r) {
        flash('sgTMsg', r.ok ? 'Showing for about ' + r.seconds + ' s: “' + r.message + '”' : (r.error || 'Could not show it.'), 15000);
        setTimeout(loadStatus, 1500);
      });
    });

    $('sgAdd').addEventListener('click', function () {
      var v = $('sgADt').value;
      if (!v) { flash('sgAMsg', 'Pick a date and time.', 4000); return; }
      var p = v.split('T');
      api('sg/book', { name: $('sgAName').value, date: p[0], time: p[1].slice(0, 5) }).then(function (r) {
        flash('sgAMsg', r.ok ? 'Added.' : (r.error || 'Not added.'), 4000);
        if (r.ok) { $('sgAName').value = ''; loadBookings(); }
      });
    });

    $('sgNotifyTest').addEventListener('click', function () {
      var f = $('sgForm').elements;
      api('sg/notify_test', { notify_url: f.notify_url.value, notify_format: f.notify_format.value }).then(function (r) {
        flash('sgNMsg', r.ok ? 'Test alert sent. Check your phone.' : (r.message || r.error || 'Could not send.'), 8000);
      });
    });

    $('sgStart').addEventListener('click', function () {
      $('sgStart').disabled = true;
      fetch(BASE + 'sg/start', { method: 'POST' }).then(function () {
        setTimeout(function () { $('sgStart').disabled = false; refreshAll(); }, 2500);
      });
    });

    function refreshAll() { loadSettings(); loadBookings(); loadStatus(); }
    refreshAll();
    setInterval(function () { if (!document.hidden) { loadBookings(); loadStatus(); } }, 10000);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
})();
