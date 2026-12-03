/* Pliette component behaviour. No dependencies. Everything is opt-in through data attributes,
   so server-rendered (Blade) markup works without it and gains behaviour when it loads. */
(function () {
  'use strict';
  var T = window.plT || function (k, r) { for (var x in r || {}) k = k.split(':' + x).join(r[x]); return k; };
  var N = window.plN || function (k, n) { var p = k.replace(/\{\d+\}|\[\d+,\s*(\d+|\*)\]/g, '').split('|'); return (n === 1 ? p[0] : p[p.length - 1]).trim().split(':count').join(n); };

  // Saved pieces: hearts with data-pl-save are remembered in this browser only (no account yet).
  var SAVED = 'pl-saved', saved = [];
  try { saved = JSON.parse(localStorage.getItem(SAVED) || '[]'); } catch (e) {}
  function markSaved(id, on) {
    document.querySelectorAll('[data-pl-save="' + CSS.escape(id) + '"]').forEach(function (b) { b.setAttribute('aria-pressed', on ? 'true' : 'false'); });
  }
  saved.forEach(function (id) { markSaved(id, true); });
  // the header heart shows how many pieces are saved, and says it in its name
  function showSavedCount() {
    var n = saved.length;
    document.querySelectorAll('[data-pl-saved-count]').forEach(function (c) { c.textContent = n; c.hidden = n === 0; });
    document.querySelectorAll('[data-pl-saved-link]').forEach(function (a) { a.setAttribute('aria-label', n ? T('Wishlist, :n saved', { n: n }) : T('Wishlist')); });
  }
  showSavedCount();

  // Toggle buttons: wishlist hearts and filter chips. State lives in aria-pressed; the name stays the same.
  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-pl-toggle]');
    if (!t) return;
    var on = t.getAttribute('aria-pressed') !== 'true';
    t.setAttribute('aria-pressed', on ? 'true' : 'false');
    var label = t.getAttribute(on ? 'data-label-on' : 'data-label-off');
    if (label) t.setAttribute('aria-label', label);
    var id = t.getAttribute('data-pl-save');
    if (id) {
      markSaved(id, on);
      saved = saved.filter(function (x) { return x !== id; });
      if (on) saved.push(id);
      try { localStorage.setItem(SAVED, JSON.stringify(saved)); } catch (e) {}
      showSavedCount();
    }
    t.dispatchEvent(new CustomEvent('pl:toggle', { bubbles: true, detail: { pressed: on } }));
  });

  // Front/back views on a product: one image shown at a time, the hidden one is aria-hidden.
  document.querySelectorAll('[data-pl-views]').forEach(function (frame) {
    var views = frame.querySelectorAll('.pl-view');
    var buttons = frame.querySelectorAll('[data-pl-view]');
    frame.querySelector('.pl-views').hidden = false;
    buttons.forEach(function (b) {
      b.addEventListener('click', function () {
        var i = Number(b.getAttribute('data-pl-view'));
        views.forEach(function (v, n) {
          v.classList.toggle('is-on', n === i);
          if (n === i) v.removeAttribute('aria-hidden'); else v.setAttribute('aria-hidden', 'true');
        });
        buttons.forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
      });
    });
  });

  // Mobile menu: the nav gets .is-open, the button mirrors it in aria-expanded. Escape closes.
  document.querySelectorAll('[data-pl-menu-button]').forEach(function (btn) {
    var nav = btn.closest('.pl-nav');
    function set(open) {
      nav.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.setAttribute('aria-label', btn.getAttribute(open ? 'data-label-close' : 'data-label-open'));
    }
    btn.addEventListener('click', function () { set(!nav.classList.contains('is-open')); });
    nav.addEventListener('keydown', function (e) { if (e.key === 'Escape' && nav.classList.contains('is-open')) { set(false); btn.focus(); } });
  });

  // Gallery: a thumb swaps the main image, its alt text and the caption.
  document.querySelectorAll('[data-pl-gallery]').forEach(function (g) {
    var main = g.querySelector('[data-pl-gallery-main]');
    var label = g.querySelector('[data-pl-gallery-label]');
    var count = g.querySelector('[data-pl-gallery-count]');
    var thumbs = [].slice.call(g.querySelectorAll('.pl-gallery__thumb'));
    thumbs.forEach(function (t, i) {
      t.addEventListener('click', function () {
        thumbs.forEach(function (o) { o.removeAttribute('aria-current'); });
        t.setAttribute('aria-current', 'true');
        var img = t.querySelector('img');
        // srcset first: while it is set, the browser ignores src
        if (t.hasAttribute('data-srcset')) main.srcset = t.getAttribute('data-srcset'); else main.removeAttribute('srcset');
        main.src = t.getAttribute('data-full') || img.src;
        main.alt = t.getAttribute('data-alt') || img.alt;
        main.classList.toggle('is-cutout', t.hasAttribute('data-cutout'));
        if (label) label.textContent = t.getAttribute('data-label') || '';
        if (count) count.textContent = (i + 1) + ' / ' + thumbs.length;
      });
    });
  });

  // Search: show the clear button only when there is text.
  document.querySelectorAll('[data-pl-search]').forEach(function (s) {
    var input = s.querySelector('.pl-search__input');
    var clear = s.querySelector('[data-pl-search-clear]');
    if (!input || !clear) return;
    function sync() { clear.hidden = !input.value; }
    input.addEventListener('input', sync);
    clear.addEventListener('click', function () { input.value = ''; sync(); input.focus(); input.dispatchEvent(new Event('input', { bubbles: true })); });
    sync();
  });

  // Clear all filters inside the nearest [data-pl-filters].
  document.addEventListener('click', function (e) {
    var c = e.target.closest('[data-pl-filters-clear]');
    if (!c) return;
    var root = c.closest('[data-pl-filters]');
    root.querySelectorAll('[aria-pressed="true"]').forEach(function (b) { b.setAttribute('aria-pressed', 'false'); });
    root.querySelectorAll('input[type="checkbox"]').forEach(function (b) { b.checked = false; });
    root.querySelectorAll('input[type="number"]').forEach(function (b) { b.value = ''; });
  });

  // Email validation message for newsletter forms. A valid address fires a cancelable
  // "pl:subscribe" event; unless a listener cancels it, the form posts to its action as normal.
  document.querySelectorAll('[data-pl-newsletter]').forEach(function (f) {
    var input = f.querySelector('input[type="email"]');
    var help = f.querySelector('.pl-help');
    f.addEventListener('submit', function (e) {
      var ok = input.value.trim() !== '' && input.checkValidity();
      input.setAttribute('aria-invalid', ok ? 'false' : 'true');
      if (!ok) { e.preventDefault(); help.textContent = f.getAttribute('data-msg-invalid'); input.focus(); return; }
      help.textContent = '';
      var go = f.dispatchEvent(new CustomEvent('pl:subscribe', { bubbles: true, cancelable: true, detail: { email: input.value.trim(), help: help } }));
      if (!go) e.preventDefault();
    });
  });

  // Bag, static build: the slugs of the pieces added on their pages, kept in this browser. Nothing is held.
  var BAG = 'pl-bag';
  window.plBag = {
    get: function () { try { var b = JSON.parse(localStorage.getItem(BAG) || '[]'); return Array.isArray(b) ? b : []; } catch (e) { return []; } },
    set: function (list) { try { localStorage.setItem(BAG, JSON.stringify(list)); } catch (e) {} window.plBag.count(); },
    count: function () {
      var n = window.plBag.get().length;
      document.querySelectorAll('[data-pl-bag-count]').forEach(function (c) { c.textContent = n; c.hidden = n === 0; });
      document.querySelectorAll('[data-pl-bag-link]').forEach(function (a) { a.setAttribute('aria-label', n ? N('{1} Bag, 1 piece|[2,*] Bag, :count pieces', n) : T('Bag')); });
    }
  };
  window.plBag.count();
  window.addEventListener('storage', function (e) { if (e.key === BAG) window.plBag.count(); });

  // Language switch: the other language opens on the same filters, search and section as this page.
  // Read at click time, because the shop and search pages rewrite the address as filters change.
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[hreflang]');
    if (!a || !(location.search || location.hash)) return;
    a.href = a.href.split(/[?#]/)[0] + location.search + location.hash;
  });

  // Swap button: shows its "done" label for a moment when the page calls plDone(button).
  window.plDone = function (btn, ms) {
    btn.classList.add('is-done');
    clearTimeout(btn._plT);
    btn._plT = setTimeout(function () { btn.classList.remove('is-done'); }, ms || 1600);
  };
})();
