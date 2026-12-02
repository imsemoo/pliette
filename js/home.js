/* Pliette homepage behaviour: section rules that draw once,
   the style quiz and the gift finder. Both finders are GET forms that work without this
   script; with it they end in a summary of the answers and the matching pieces, in place. */
(function () {
  'use strict';
  var T = window.plT || function (k, r) { for (var x in r || {}) k = k.split(':' + x).join(r[x]); return k; };
  var N = window.plN || function (k, n) { var p = k.replace(/\{\d+\}|\[\d+,\s*(\d+|\*)\]/g, '').split('|'); return (n === 1 ? p[1] || p[0] : p[p.length - 1]).trim().split(':count').join(n); };

  var root = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Section rules draw across the first time their section is seen. Only the rule waits:
  // headings and content are always visible.
  if (!reduce && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.remove('is-waiting'); io.unobserve(e.target); } });
    }, { threshold: 0.6 });
    document.querySelectorAll('.hm-rule').forEach(function (r) {
      if (r.getBoundingClientRect().top > window.innerHeight) { r.classList.add('is-waiting'); void r.offsetWidth; io.observe(r); }
    });
  }

  function picked(scope) {
    var out = [];
    scope.querySelectorAll('fieldset[data-q]').forEach(function (f) {
      var c = f.querySelector('input:checked');
      out.push([f.getAttribute('data-q'), c ? c.parentNode.textContent.trim() : null]);
    });
    return out;
  }

  // Show the listed pieces that fit the answers. Only the fields named in data-by are compared,
  // because those are the only ones the catalogue records. "any" or no answer matches everything.
  function showMatches(form) {
    var box = form.querySelector('[data-hm-matches]');
    if (!box) return;
    var answers = new FormData(form), by = box.getAttribute('data-by').split(' '), n = 0;
    box.querySelectorAll('li').forEach(function (li) {
      var ok = by.every(function (k) { var v = answers.get(k); return !v || v === 'any' || li.getAttribute('data-' + k) === v; });
      li.hidden = !ok;
      if (ok) n++;
    });
    var names = by.map(function (k) { return T(k); });
    var list = names.length > 1 ? names.slice(0, -1).join(T(', ')) + T(' and ') + names[names.length - 1] : names[0];
    box.querySelector('[data-hm-match-count]').textContent = N('{0} Nothing matches these answers right now. New pieces are listed as they arrive.|{1} One piece matches.|[2,*] :count pieces match.', n)
      // say what was compared, so the other answers are not taken as filters
      + ' ' + T('Matched on :list; the other answers go to the shop.', { list: list });
    var url = new URL(form.getAttribute('action'), location.href);
    url.search = new URLSearchParams(answers).toString();
    box.querySelector('[data-hm-shop-link]').href = url.href;
  }
  function fillSummary(dl, rows, empty) {
    dl.textContent = '';
    rows.forEach(function (r) {
      var dt = document.createElement('dt'), dd = document.createElement('dd');
      dt.textContent = r[0]; dd.textContent = r[1] || empty;
      dl.appendChild(dt); dl.appendChild(dd);
    });
  }

  // 06 Style quiz: one question at a time, Back and Next, then a summary.
  var quiz = document.querySelector('[data-hm-quiz]');
  if (quiz) {
    var quizForm = quiz.querySelector('form');
    quiz.querySelectorAll('[data-hm-js]').forEach(function (n) { n.hidden = false; });
    quiz.querySelectorAll('[data-hm-nojs]').forEach(function (n) { n.hidden = true; });
    var steps = [].slice.call(quiz.querySelectorAll('[data-step]'));
    var dots = [].slice.call(quiz.querySelectorAll('.hm-quiz__dots i'));
    var count = quiz.querySelector('[data-hm-count]');
    var back = quiz.querySelector('[data-hm-back]');
    var next = quiz.querySelector('[data-hm-next]');
    var at = 0, last = steps.length - 1;
    var show = function (i, focus) {
      at = i;
      steps.forEach(function (s, n) { s.hidden = n !== i; });
      dots.forEach(function (d, n) { d.classList.toggle('is-on', n <= i); });
      back.disabled = i === 0;
      next.hidden = i === last;
      count.textContent = i === last ? T('Your choices') : T('Question :n of :total', { n: i + 1, total: last });
      if (i === last) { fillSummary(quiz.querySelector('[data-hm-summary]'), picked(quiz), T('No preference')); showMatches(quizForm); }
      if (focus) { var t = steps[i].querySelector('input, [tabindex]'); if (t) t.focus({ preventScroll: true }); }
    };
    quizForm.addEventListener('submit', function (e) { e.preventDefault(); if (at < last) show(at + 1, true); });   // Enter on an answer moves on
    back.addEventListener('click', function () { if (at > 0) show(at - 1, true); });
    next.addEventListener('click', function () { if (at < last) show(at + 1, true); });
    quiz.querySelector('[data-hm-restart]').addEventListener('click', function () {
      quiz.querySelectorAll('input:checked').forEach(function (c) { c.checked = false; });
      show(0, true);
    });
    show(0, false);
  }

  // 07 Gift finder: all questions visible, one button, then a summary line.
  var gift = document.querySelector('[data-hm-gift]');
  if (gift) {
    gift.addEventListener('submit', function (e) {
      e.preventDefault();
      var box = gift.querySelector('[data-hm-gift-result]');
      fillSummary(box.querySelector('dl'), picked(gift), T('Not chosen'));
      showMatches(gift);
      box.hidden = false;
      box.setAttribute('tabindex', '-1');
      box.focus({ preventScroll: false });
    });
  }
})();
