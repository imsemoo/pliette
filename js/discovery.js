/* Homepage boot: hydrates the server-rendered Discovery Room and keeps the top bar in step with it. */
(function () {
  'use strict';
  var el = document.getElementById('hero-root');
  var data = document.getElementById('hero-props');

  // hydrate the hero in place. The wordmark is read from the markup rather than shipped twice.
  if (el && data && window.React && window.ReactDOM && window.PlietteHero) {
    var props = JSON.parse(data.textContent);
    props.wordmark = el.querySelector('.dr__mark').innerHTML;
    ReactDOM.hydrateRoot(el, React.createElement(PlietteHero, props), {
      onRecoverableError: function (err) { console.error('[hero] hydration:', err && err.message); }
    });
  } else {
    document.documentElement.classList.remove('dr-pending');   // a script failed to load: show the static room now
  }

  // the top bar is light-on-dark while the room is in view, and returns to linen once the page covers it
  var bar = document.querySelector('[data-room-bar]'), after = document.querySelector('[data-room-after]'), tick = false;
  if (!bar || !after) return;
  function measure() { document.documentElement.style.setProperty('--top-h', bar.offsetHeight + 'px'); }
  function sync() { tick = false; bar.classList.toggle('is-dark', after.getBoundingClientRect().top > bar.offsetHeight + 24); }
  function onScroll() { if (!tick) { tick = true; requestAnimationFrame(sync); } }
  measure(); sync();
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', function () { measure(); onScroll(); });
})();
