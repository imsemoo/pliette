/* Search, static build: filters the listed pieces as you type. Every word typed must appear in a piece's
   brand, name, colour, kind or fabric. The address keeps ?q= in step so a search can be shared. */
(function () {
  'use strict';
  var T = window.plT || function (k, r) { for (var x in r || {}) k = k.split(':' + x).join(r[x]); return k; };
  var N = window.plN || function (k, n) { var p = k.replace(/\{\d+\}|\[\d+,\s*(\d+|\*)\]/g, '').split('|'); return (n === 1 ? p[1] || p[0] : p[p.length - 1]).trim().split(':count').join(n); };

  var form = document.querySelector('[data-se-form]');
  if (!form) return;
  var input = form.querySelector('[data-se-input]');
  var grid = document.querySelector('[data-se-grid]');
  var items = [].slice.call(grid.children);
  var countEl = document.querySelector('[data-se-count]');
  var empty = document.querySelector('[data-se-empty]');
  form.querySelector('[data-se-submit]').hidden = true;   // results follow the typing

  function run() {
    var q = input.value.trim();
    var words = q.toLowerCase().split(/\s+/).filter(Boolean);
    var n = 0;
    items.forEach(function (li) {
      var text = li.getAttribute('data-se-text');
      var on = words.length > 0 && words.every(function (w) { return text.indexOf(w) > -1; });
      li.hidden = !on;
      if (on) n++;
    });
    grid.hidden = n === 0;
    empty.hidden = !(words.length && n === 0);
    clearTimeout(say);   // the count is a live region: announce it once typing pauses, not mid-word
    say = setTimeout(function () { countEl.textContent = words.length ? N('{0} No pieces for “:q”|{1} 1 piece for “:q”|[2,*] :count pieces for “:q”', n).split(':q').join(q) : ''; }, 600);
    history.replaceState(null, '', location.pathname + (q ? '?q=' + encodeURIComponent(q) : '') + location.hash);
  }

  var t, say;
  input.addEventListener('input', function () { clearTimeout(t); t = setTimeout(run, 120); });
  form.addEventListener('submit', function (e) { e.preventDefault(); run(); });
  input.value = new URLSearchParams(location.search).get('q') || '';
  run();
})();
