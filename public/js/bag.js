/* Bag, static build: shows the pieces added in this browser (pliette.js keeps their slugs under "pl-bag"),
   adds up the listed prices of the pieces still for sale, and removes a piece on request. */
(function () {
  'use strict';
  var T = window.plT || function (k, r) { for (var x in r || {}) k = k.split(':' + x).join(r[x]); return k; };
  var N = window.plN || function (k, n) { var p = k.replace(/\{\d+\}|\[\d+,\s*(\d+|\*)\]/g, '').split('|'); return (n === 0 ? p[0] : n === 1 ? p[1] || p[0] : p[p.length - 1]).trim().split(':count').join(n); };

  var list = document.querySelector('[data-bg-list]');
  if (!list || !window.plBag) return;
  var full = document.querySelector('[data-bg-full]');
  var empty = document.querySelector('[data-bg-empty]');
  var countEl = document.querySelector('[data-bg-count]');
  var subtotalEl = document.querySelector('[data-bg-subtotal]');
  var lines = [].slice.call(list.querySelectorAll('[data-bg-slug]'));
  var fmt = new Intl.NumberFormat('en-US');

  // forget slugs that are no longer listed, so the header count matches this page
  var listed = lines.map(function (li) { return li.getAttribute('data-bg-slug'); });
  var bag = window.plBag.get();
  var kept = bag.filter(function (s, i) { return listed.indexOf(s) > -1 && bag.indexOf(s) === i; });   // listed, once each
  if (kept.length !== bag.length) window.plBag.set(kept);

  function render() {
    var inBag = window.plBag.get(), n = 0, sum = 0;
    lines.forEach(function (li) {
      var on = inBag.indexOf(li.getAttribute('data-bg-slug')) > -1;
      li.hidden = !on;
      if (!on) return;
      n++;
      var price = li.getAttribute('data-bg-price');
      if (price) sum += +price;   // sold pieces and pieces without a price add nothing
    });
    countEl.textContent = N('{0} No pieces|{1} 1 piece|[2,*] :count pieces', n);
    subtotalEl.textContent = T('EGP :price', { price: fmt.format(sum) });
    full.hidden = n === 0;
    empty.hidden = n > 0;
    return n;
  }
  render();

  // the remove form posts in Laravel; here the bag lives in this browser
  list.addEventListener('submit', function (e) {
    if (!e.target.matches('[data-bg-remove-form]')) return;
    e.preventDefault();
    var li = e.target.closest('[data-bg-slug]');
    var shown = lines.filter(function (x) { return !x.hidden; });
    var at = shown.indexOf(li);
    window.plBag.set(window.plBag.get().filter(function (s) { return s !== li.getAttribute('data-bg-slug'); }));
    render();
    // keep focus in the list: the piece that took this one's place, else the one before, else the way back to the pieces
    shown.splice(at, 1);
    var to = shown[at] || shown[at - 1];
    if (to) to.querySelector('[data-bg-remove]').focus();
    else empty.querySelector('a').focus();
  });

  window.addEventListener('storage', function (e) { if (e.key === 'pl-bag') render(); });
})();
