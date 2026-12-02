/* Wishlist, static build: shows the pieces saved in this browser (pliette.js stores their slugs).
   A piece un-hearted here stays until the page is left, so a mistaken tap can be undone. */
(function () {
  'use strict';
  var T = window.plT || function (k, r) { for (var x in r || {}) k = k.split(':' + x).join(r[x]); return k; };
  var N = window.plN || function (k, n) { var p = k.replace(/\{\d+\}|\[\d+,\s*(\d+|\*)\]/g, '').split('|'); return (n === 1 ? p[1] || p[0] : p[p.length - 1]).trim().split(':count').join(n); };

  var grid = document.querySelector('[data-wl-grid]');
  if (!grid) return;
  var countEl = document.querySelector('[data-wl-count]');
  var empty = document.querySelector('[data-wl-empty]');
  var saved = [];
  try { saved = JSON.parse(localStorage.getItem('pl-saved') || '[]'); } catch (e) {}

  // forget saved slugs that are no longer listed, so the header count matches this page
  var listed = [].map.call(grid.querySelectorAll('[data-wl-slug]'), function (li) { return li.getAttribute('data-wl-slug'); });
  var kept = saved.filter(function (s) { return listed.indexOf(s) > -1; });
  if (kept.length !== saved.length) {
    saved = kept;
    try { localStorage.setItem('pl-saved', JSON.stringify(saved)); } catch (e) {}
    document.querySelectorAll('[data-pl-saved-count]').forEach(function (c) { c.textContent = saved.length; c.hidden = saved.length === 0; });
  }

  var shown = 0;
  grid.querySelectorAll('[data-wl-slug]').forEach(function (li) {
    var on = saved.indexOf(li.getAttribute('data-wl-slug')) > -1;
    li.hidden = !on;
    if (on) shown++;
  });
  function say(n) { countEl.textContent = N('{0} No pieces|{1} 1 piece|[2,*] :count pieces', n); }
  say(shown);
  empty.hidden = shown > 0;
  grid.hidden = shown === 0;

  // keep the count honest while hearts are toggled on this page
  grid.addEventListener('pl:toggle', function () {
    say(grid.querySelectorAll('li:not([hidden]) [data-pl-save][aria-pressed="true"]').length);
  });
})();
