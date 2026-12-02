/* Shop, static build. The page lists every piece; this script shows the ones that match kind, size and
   price band, sorts them, keeps the address in step (kind=…&size=…&budget=…&sort=…, the names the homepage
   finders send) and runs the fold: pieces unfold on arrival and fold away when a filter removes them.
   In Laravel the controller filters and orders, and this script is not loaded. */
(function () {
  'use strict';
  var T = window.plT || function (k, r) { for (var x in r || {}) k = k.split(':' + x).join(r[x]); return k; };
  var N = window.plN || function (k, n) { var p = k.replace(/\{\d+\}|\[\d+,\s*(\d+|\*)\]/g, '').split('|'); return (n === 1 ? p[1] || p[0] : p[p.length - 1]).trim().split(':count').join(n); };

  var form = document.querySelector('[data-sh-form]');
  if (!form) return;
  var root = document.documentElement;
  var grid = document.querySelector('[data-sh-grid]');
  var items = [].slice.call(grid.children);
  var countEl = document.querySelector('[data-sh-count]');
  var tailEl = document.querySelector('[data-sh-tail]');   // "each listed once" reads wrong after "No pieces"
  var empty = document.querySelector('[data-sh-empty]');
  var title = document.querySelector('[data-sh-title]');
  var unused = document.querySelector('[data-sh-unused]');
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var KEYS = ['kind', 'size', 'budget'];
  var SLOTS = ['a', 'b', 'c', 'd'];
  var NOT_USED = ['mood', 'occasion', 'taste'];   // finder answers the catalogue does not record yet
  var baseTitle = document.title;
  var state = {}, run = 0;
  window.plShopLive = true;   // fit.js leaves "Only my size" to this script

  form.querySelector('[data-sh-apply]').hidden = true;   // filters apply as they change

  function control(k) { return form.elements[k]; }
  function setControl(k, v) {
    var c = control(k);
    if (c instanceof RadioNodeList || c.type === 'radio') {
      if (!(c instanceof RadioNodeList)) c = [c];   // a single drawer (no categories) is one input, not a list
      var hit = [].slice.call(c).filter(function (r) { return r.value === v; })[0];
      (hit || [].slice.call(c).filter(function (r) { return r.value === 'any'; })[0]).checked = true;
      return !!hit;
    }
    var has = [].slice.call(c.options).some(function (o) { return o.value === v; });
    c.value = has ? v : 'any';
    return has;
  }
  function readForm() {
    KEYS.forEach(function (k) { state[k] = control(k).value || 'any'; });
    state.sort = control('sort').value;
  }

  function readAddress() {
    var q = new URLSearchParams(location.search), missing = [];
    KEYS.forEach(function (k) {
      var v = q.get(k) || 'any';
      state[k] = v;
      if (!setControl(k, v) && v !== 'any') missing.push(v);   // e.g. a gift kind the shop has no drawer for: kept, shown as no match
    });
    state.sort = ['new', 'price-asc', 'price-desc'].indexOf(q.get('sort')) > -1 ? q.get('sort') : 'new';
    setControl('sort', state.sort);
    var skipped = NOT_USED.filter(function (k) { var v = q.get(k); return v && v !== 'any' && v !== 'none'; });
    var notes = [];
    if (missing.length) notes.push(T('The shop has no ":kind" pieces right now.', { kind: missing.join('", "') }));
    if (skipped.length) notes.push(T('Your answers for :what are not used to match pieces yet. Kind, size and price are.', { what: skipped.map(function (k) { return T(k); }).join(T(' and ')) }));
    unused.hidden = notes.length === 0;
    unused.textContent = notes.join(' ');
  }

  function price(li) { var p = li.getAttribute('data-price'); return p === '' ? null : Number(p); }
  function matches(li) { return KEYS.every(function (k) { return state[k] === 'any' || li.getAttribute('data-' + k) === state[k]; }); }
  function ordered() {
    return items.slice().sort(function (a, b) {
      if (state.sort === 'new') return Number(b.getAttribute('data-new')) - Number(a.getAttribute('data-new'));
      var pa = price(a), pb = price(b);
      if (pa === null || pb === null) return pa === null ? (pb === null ? 0 : 1) : -1;   // no price goes last
      return state.sort === 'price-asc' ? pa - pb : pb - pa;
    });
  }

  // put the matching pieces in order, give each its place in the four-beat rhythm, and unfold them in turn
  function lay(shown, animate) {
    var i = 0;
    ordered().forEach(function (li) {
      grid.appendChild(li);
      li.classList.remove('is-leaving');
      SLOTS.forEach(function (s) { li.classList.remove('sh-piece--' + s); });
      if (shown.indexOf(li) === -1) { li.hidden = true; return; }
      li.hidden = false;
      li.classList.add('sh-piece--' + SLOTS[i % 4]);
      li.style.setProperty('--d', animate && !reduce ? Math.min(i, 5) * 90 + 'ms' : '0ms');
      i++;
    });
    if (!animate) { shown.forEach(function (li) { li.classList.remove('is-folded'); li.classList.add('is-in'); }); return; }
    shown.forEach(function (li) { li.classList.add('is-folded'); });
    void grid.offsetWidth;   // commit the folded state, so removing it now runs the transition (no frame wait: rAF stalls in background tabs)
    shown.forEach(function (li) { li.classList.remove('is-folded'); li.classList.add('is-in'); });
  }

  function summary(n) {
    countEl.textContent = N('{0} No pieces|{1} 1 piece|[2,*] :count pieces', n);
    if (tailEl) tailEl.hidden = n === 0;
    empty.hidden = n > 0;
    grid.hidden = n === 0;
    var opt = state.kind === 'any' ? null : form.querySelector('input[name="kind"][value="' + state.kind.replace(/"/g, '') + '"]');
    title.textContent = state.kind === 'any' ? title.getAttribute('data-default') : (opt ? opt.getAttribute('data-label') : state.kind.charAt(0).toUpperCase() + state.kind.slice(1));
    document.title = state.kind === 'any' ? baseTitle : T(':kind | Pliette', { kind: title.textContent });
    var q = new URLSearchParams();
    KEYS.forEach(function (k) { if (state[k] !== 'any') q.set(k, state[k]); });
    if (state.sort !== 'new') q.set('sort', state.sort);
    var s = q.toString();
    history.replaceState(null, '', location.pathname + (s ? '?' + s : '') + location.hash);
  }

  // a filter change: what leaves folds away first, then the new set unfolds; a newer change cancels an older one
  function update() {
    var my = ++run;
    var shown = items.filter(matches);
    summary(shown.length);
    var leaving = items.filter(function (li) { return !li.hidden; });   // the whole set refolds, so order and places change out of sight
    if (reduce || !leaving.length) { lay(shown, !reduce); return; }
    leaving.forEach(function (li) { li.style.setProperty('--d', '0ms'); li.classList.add('is-leaving', 'is-folded'); });
    setTimeout(function () { if (my === run) lay(shown, true); }, 340);
  }

  // arrow keys move through the drawers one change at a time: refold once they settle, not on every step
  var settle;
  form.addEventListener('change', function () { readForm(); unused.hidden = true; clearTimeout(settle); settle = setTimeout(update, 140); });
  form.addEventListener('submit', function (e) { e.preventDefault(); readForm(); update(); });
  document.querySelectorAll('[data-sh-clear]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      KEYS.forEach(function (k) { setControl(k, 'any'); });
      readForm(); unused.hidden = true; update();
      form.querySelector('input[name="kind"]:checked').focus();
    });
  });

  // "Only my size" (fit.js shows it once a size is saved): sets the size filter to it
  document.addEventListener('click', function (e) {
    if (!e.target.closest('[data-fit-only]') || !window.plFit || !window.plFit.get()) return;
    setControl('size', window.plFit.get().letter);
    readForm(); unused.hidden = true; update();
  });

  readAddress();
  // a kind opened from a link can sit past the edge of the scrolling drawer row: bring it into view (row only, the page stays put)
  var opened = form.querySelector('input[name="kind"]:checked');
  var row = opened && opened.closest('.sh-drawers__row');
  if (row && row.scrollWidth > row.clientWidth) {
    var drawer = opened.closest('label').getBoundingClientRect(), box = row.getBoundingClientRect();
    if (drawer.left < box.left || drawer.right > box.right) row.scrollLeft += (drawer.left + drawer.width / 2) - (box.left + box.width / 2);
  }
  var first = items.filter(matches);
  summary(first.length);
  lay(first, root.classList.contains('sh-enter'));
  root.classList.remove('sh-enter');
})();
