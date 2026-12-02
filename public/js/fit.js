/* My size and the fit check. The visitor's letter size (and, optionally, waist in cm) is kept in this browser
   (localStorage "pl-size"). Pieces declare what they know about their size in data attributes:
     data-fit-letter="l"          the letter size on the label (xs, s, m, l, xl), if any
     data-fit-label="42 (L)"      the size as the label gives it, for the sentence
     data-fit-waist="62-80"       a measured waist range in cm, if the piece has one
   Elements with data-fit-badge get a short mark ("Your size", "One size off"); elements with data-fit-check get
   the full sentence. It compares labels and measurements; it never says a piece will fit. */
(function () {
  'use strict';
  var T = window.plT || function (k, r) { for (var x in r || {}) k = k.split(':' + x).join(r[x]); return k; };
  var N = window.plN || function (k, n) { var p = k.replace(/\{\d+\}|\[\d+,\s*(\d+|\*)\]/g, '').split('|'); return (n === 1 ? p[1] || p[0] : p[p.length - 1]).trim().split(':count').join(n); };

  var KEY = 'pl-size';
  var ORDER = ['xs', 's', 'm', 'l', 'xl'];
  var NAMES = { xs: 'XS', s: 'S', m: 'M', l: 'L', xl: 'XL' };
  var dialog = document.querySelector('[data-fit-dialog]');
  var me = read();

  function read() {
    try { var v = JSON.parse(localStorage.getItem(KEY) || 'null'); return v && ORDER.indexOf(v.letter) > -1 ? v : null; } catch (e) { return null; }
  }
  function write(v) {
    try { if (v) localStorage.setItem(KEY, JSON.stringify(v)); else localStorage.removeItem(KEY); } catch (e) {}
    me = v;
    paint();
    document.dispatchEvent(new CustomEvent('pl:size', { detail: me }));
  }

  // compare one piece with the saved size
  function judge(el) {
    var letter = (el.getAttribute('data-fit-letter') || '').toLowerCase();
    var label = el.getAttribute('data-fit-label') || '';
    var range = (el.getAttribute('data-fit-waist') || '').split('-').map(Number);
    var fromListing = el.getAttribute('data-fit-waist-source') === 'listing';
    var cup = el.getAttribute('data-fit-cup');
    var out = { tone: 'none', mark: '', text: '' };
    if (!me) return out;
    var mine = NAMES[me.letter];
    var gap = ORDER.indexOf(letter) === -1 ? null : Math.abs(ORDER.indexOf(letter) - ORDER.indexOf(me.letter));
    var hasWaist = !!(me.waist && range.length === 2 && range[0] && range[1]);
    var inside = hasWaist && me.waist >= range[0] && me.waist <= range[1];

    // the label: the mark says only what the label says
    var r = { label: label, mine: mine };
    if (gap === null) out.text = T('The label gives :label, with no letter size to compare with your :mine.', r);
    else if (gap === 0) out.text = T('Your label size: labelled :label, and you wear :mine.', r);
    else if (gap === 1) out.text = T('One size off: labelled :label, and you wear :mine.', r);
    else out.text = T('Not your size: labelled :label, and you wear :mine.', r);
    if (cup) out.text += ' ' + T('The cup (:cup) is not compared.', { cup: cup });

    // the waist, where the piece has a range
    if (hasWaist) {
      var w = { from: range[0], to: range[1], waist: me.waist };
      out.text += ' ' + (fromListing
        ? (inside ? T("The seller's listing gives its waist as :from to :to cm; yours, :waist cm, is inside that range.", w) : T("The seller's listing gives its waist as :from to :to cm; yours, :waist cm, is outside it.", w))
        : (inside ? T('Its waist stretches from :from to :to cm; yours, :waist cm, is inside that range.', w) : T('Its waist stretches from :from to :to cm; yours, :waist cm, is outside it.', w)));
    }

    // one mark, one tone, chosen together
    if (gap === 0) { out.mark = T(hasWaist && !inside ? 'Check the waist' : 'Your label size'); out.tone = hasWaist && !inside ? 'near' : 'yes'; }
    else if (gap === 1) { out.mark = T('One size off'); out.tone = hasWaist && !inside ? 'no' : 'near'; }
    else if (gap !== null) { out.mark = T(hasWaist && inside ? 'Waist in range' : 'Not your size'); out.tone = hasWaist && inside ? 'near' : 'no'; }
    else if (hasWaist) { out.mark = T(inside ? 'Waist in range' : 'Waist out of range'); out.tone = inside ? 'near' : 'no'; }
    return out;
  }

  function paint() {
    document.querySelectorAll('[data-fit-badge]').forEach(function (b) {
      var j = judge(b);
      b.hidden = !j.mark;
      b.textContent = j.mark;
      b.setAttribute('data-tone', j.tone);
    });
    document.querySelectorAll('[data-fit-check]').forEach(function (c) {
      var j = judge(c);
      var text = c.querySelector('[data-fit-text]');
      c.setAttribute('data-tone', me ? j.tone : 'unset');
      text.textContent = me ? j.text : T('Set your size once to see how this piece compares.');
      c.querySelectorAll('[data-fit-open]').forEach(function (b) { b.textContent = T(me ? 'Change my size' : 'Set my size'); });
    });
    document.querySelectorAll('[data-fit-current]').forEach(function (s) { s.textContent = me ? (me.waist ? T(':size, waist :waist cm', { size: NAMES[me.letter], waist: me.waist }) : NAMES[me.letter]) : T('Not set'); });
    document.querySelectorAll('[data-fit-only]').forEach(function (b) { b.hidden = !me; if (me) b.textContent = T('Only my size (:size)', { size: NAMES[me.letter] }); });
  }

  // the dialog
  if (dialog && typeof dialog.showModal === 'function') {
    var form = dialog.querySelector('[data-fit-form]');
    var waist = form.elements.waist;
    var error = dialog.querySelector('[data-fit-error]');
    var opener = null;
    document.addEventListener('click', function (e) {
      var b = e.target.closest('[data-fit-open]');
      if (!b) return;
      opener = b;
      error.textContent = '';
      waist.removeAttribute('aria-invalid');
      [].forEach.call(form.elements.letter, function (r) { r.checked = !!me && r.value === me.letter; });
      waist.value = me && me.waist ? me.waist : '';
      dialog.showModal();
      (form.querySelector('input[name="letter"]:checked') || form.querySelector('input[name="letter"]')).focus();   // start on the sizes, not the close button
    });
    dialog.querySelector('[data-fit-close]').addEventListener('click', function () { dialog.close(); });
    dialog.addEventListener('close', function () { if (opener) opener.focus(); });
    dialog.addEventListener('click', function (e) { if (e.target === dialog) dialog.close(); });   // a click on the backdrop
    form.addEventListener('submit', function (e) {
      var letter = form.elements.letter.value;
      // "72cm" or a locale comma leaves value empty with badInput set: that is an error, not "no waist"
      var w = waist.validity.badInput ? NaN : waist.value.trim() === '' ? null : Number(waist.value);
      if (!letter) { e.preventDefault(); error.textContent = T('Choose your usual size.'); form.querySelector('input[name="letter"]').focus(); return; }
      if (w !== null && (!isFinite(w) || w < 40 || w > 160)) { e.preventDefault(); error.textContent = T('Give your waist in centimetres, between 40 and 160.'); waist.setAttribute('aria-invalid', 'true'); waist.focus(); return; }
      write({ letter: letter, waist: w ? Math.round(w) : null });
    });
    dialog.querySelector('[data-fit-clear]').addEventListener('click', function () { write(null); dialog.close(); });
    // the size bar and the fit check appear only where the dialog can open
    document.querySelectorAll('[data-fit-check], [data-fit-bar]').forEach(function (c) { c.hidden = false; });
  }
  // without <dialog> support the size controls stay hidden rather than half-working

  // "Only my size": shop.js handles it in the static build; on a server-rendered shop, set the filter and submit
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-fit-only]');
    if (!b || !me || window.plShopLive) return;
    var f = b.form || document.getElementById(b.getAttribute('form')) || b.closest('form') || document.querySelector('[data-sh-form]');
    if (!f || !f.elements.size) return;
    f.elements.size.value = me.letter;
    if (f.requestSubmit) f.requestSubmit(); else f.submit();
  });
  // a size set in another tab
  window.addEventListener('storage', function (e) { if (e.key === KEY) { me = read(); paint(); } });

  window.plFit = { get: function () { return me; } };
  paint();
})();
