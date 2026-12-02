/* The Discovery Room hero. React components + one GSAP timeline + a 2D canvas ribbon.
   Works in two places: Node renders it to HTML at build time (the static fallback),
   and the browser hydrates that HTML and plays the intro. No Three.js: the scene is
   CSS layers over one room photograph, which keeps the hero light on mid-range phones. */
(function (root, factory) {
  if (typeof module === 'object' && module.exports) module.exports = factory;
  else root.PlietteHero = factory(root.React);
})(typeof self !== 'undefined' ? self : this, function (React) {
  'use strict';
  var T = (typeof window !== 'undefined' && window.plT) || function (k) { return k; };   // the page's translations (layout); English when absent
  var h = React.createElement;
  var useRef = React.useRef, useState = React.useState, useEffect = React.useEffect;
  var useLayout = typeof window !== 'undefined' ? React.useLayoutEffect : React.useEffect;

  // ── satin ribbon: a twisting strip drawn as thin quads, lit by its twist angle
  function startRibbon(canvas, state, light) {
    var ctx = canvas.getContext('2d'), raf = 0, t0 = performance.now(), w = 0, hgt = 0;
    var dpr = Math.min(window.devicePixelRatio || 1, light ? 1.5 : 2);
    var css = getComputedStyle(canvas);
    var cols = ['--pl-deep', '--pl-burgundy', '--pl-rose', '--pl-blush'].map(function (n) {
      var v = css.getPropertyValue(n).trim().replace('#', '');
      return [parseInt(v.slice(0, 2), 16), parseInt(v.slice(2, 4), 16), parseInt(v.slice(4, 6), 16)];
    });
    function mix(a, b, k) { return [a[0] + (b[0] - a[0]) * k, a[1] + (b[1] - a[1]) * k, a[2] + (b[2] - a[2]) * k]; }
    function shade(c, spec) {     // c: -1 back face … 1 front face. spec: 0…1 highlight along the ridge
      var base = c < 0 ? mix(cols[1], cols[0], 0.25 + 0.45 * -c) : mix(cols[1], cols[2], 0.35 + 0.65 * c);
      var out = mix(base, cols[3], spec * 0.85);
      return 'rgb(' + (out[0] | 0) + ',' + (out[1] | 0) + ',' + (out[2] | 0) + ')';
    }
    function size() { w = canvas.clientWidth; hgt = canvas.clientHeight; canvas.width = w * dpr; canvas.height = hgt * dpr; }
    size();
    window.addEventListener('resize', size);
    function frame(now) {
      raf = requestAnimationFrame(frame);
      var t = (now - t0) / 1000, step = 4, half = Math.max(46, hgt * 0.085);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      ctx.clearRect(0, 0, w, hgt);
      if (state.a <= 0.01) return;
      ctx.globalAlpha = state.a;
      var head = -0.15 * w + state.p * 1.5 * w, tail = head - 1.1 * w, px = null, pt = null, pb = null;
      for (var x = Math.max(-40, tail); x <= Math.min(w + 40, head); x += step) {
        var u = x / w;
        var cy = hgt * 0.5 + Math.sin(u * 5.2 + t * 1.1) * hgt * 0.13 + Math.sin(u * 2.1 - t * 0.6) * hgt * 0.07;
        var tw = u * 7.5 + t * 1.5, c = Math.cos(tw);
        var edge = Math.min(1, (head - x) / (0.2 * w), (x - tail) / (0.3 * w));   // taper at both ends
        var hw = (Math.abs(c) * half + 3) * Math.max(0, edge);
        var top = cy - hw, bot = cy + hw;
        if (px !== null) {
          var spec = Math.pow(Math.max(0, Math.cos(tw - 0.5)), 8);
          ctx.fillStyle = shade(c, c > 0 ? spec : spec * 0.25);
          ctx.beginPath(); ctx.moveTo(px, pt); ctx.lineTo(x + 0.6, top); ctx.lineTo(x + 0.6, bot); ctx.lineTo(px, pb); ctx.fill();
        }
        px = x; pt = top; pb = bot;
      }
    }
    raf = requestAnimationFrame(frame);
    return function () { cancelAnimationFrame(raf); window.removeEventListener('resize', size); ctx.setTransform(1, 0, 0, 1, 0, 0); ctx.clearRect(0, 0, canvas.width, canvas.height); };
  }

  // ── pieces of the room
  // With a room photograph the wall and floor come from the plate; without one they are drawn in CSS.
  function Gallery(p) {
    var room = p.room;
    if (room) return h('div', { className: 'dr__room dr__room--plate', 'data-depth': '0.3' },
      h('img', { className: 'dr__plate', src: room.src, srcSet: room.srcSet, sizes: room.sizes, width: room.width, height: room.height, alt: '', decoding: 'async' }));
    return h('div', { className: 'dr__room', 'data-depth': '0.3' },
      h('div', { className: 'dr__niche' }), h('div', { className: 'dr__niche' }), h('div', { className: 'dr__niche' }),
      h('div', { className: 'dr__floor' }));
  }
  function Curtain(p) {
    return h('div', { className: 'dr__drape dr__drape--' + p.side, 'data-depth': '1.3' }, h('div', { className: 'dr__curtain' }, h('i', null)));
  }
  function Hotspot(p) {
    var piece = p.piece;
    return h(React.Fragment, null,
      h('button', { className: 'dr__hot', type: 'button', 'aria-expanded': p.open ? 'true' : 'false', 'aria-controls': 'dr-card', 'aria-label': p.open ? T('Hide piece details') : T('Show piece details'), onClick: p.onToggle }),
      h('div', { className: 'dr__card', id: 'dr-card', hidden: !p.open },
        h('dl', null,
          h('dt', null, T('Brand')), h('dd', null, piece.brand),
          h('dt', null, T('Piece')), h('dd', null, piece.name),
          piece.fabric ? h('dt', null, T('Fabric')) : null, piece.fabric ? h('dd', null, piece.fabric) : null,
          h('dt', null, T('Size')), h('dd', null, piece.size),
          h('dt', null, T('Cond.')), h('dd', null, piece.condition),
          h('dt', null, T('Qty')), h('dd', null, piece.stock + ' ', h('span', { className: 'pl-seal' }))),   // one text node, so server markup from Blade hydrates cleanly
        h('a', { href: piece.href, tabIndex: p.open ? 0 : -1 }, T('View this piece'))));
  }
  // The piece is shown from real photographs only: a front, and a back when the shop has one.
  function DisplayCase(p) {
    var piece = p.piece, back = piece.back;
    return h('div', { className: 'dr__case-wrap' },   // no data-depth: the piece stays still while the room and curtains shift
      h('div', { className: 'dr__light', 'aria-hidden': 'true' }),
      h('div', { className: 'dr__pool', 'aria-hidden': 'true' }),
      h('div', { className: 'dr__glass' + (back ? ' can-turn' : '') },
        h('div', { className: 'dr__stage' },
          h('img', { className: 'dr__piece dr__piece--front', src: piece.image, srcSet: piece.srcSet, sizes: piece.sizes, alt: piece.alt, 'aria-hidden': p.flipped ? 'true' : undefined, width: piece.width, height: piece.height, decoding: 'async', draggable: false }),
          back ? h('img', { className: 'dr__piece dr__piece--back', src: back.image, srcSet: back.srcSet, sizes: piece.sizes, alt: back.alt, 'aria-hidden': p.flipped ? undefined : 'true', width: piece.width, height: piece.height, decoding: 'async', draggable: false }) : null,
          back ? h('i', { className: 'dr__sweep', 'aria-hidden': 'true' }) : null)),
      h('div', { className: 'dr__plinth', 'aria-hidden': 'true' }, h('div', { className: 'dr__refl' }, h('img', { src: piece.reflection || piece.image, alt: '' }))),
      back ? h('button', { className: 'dr__flip', type: 'button', onClick: p.onFlip },
        h('svg', { viewBox: '0 0 24 24', 'aria-hidden': 'true' }, h('path', { d: 'M4 12a8 8 0 0 1 14-5.3M20 12a8 8 0 0 1-14 5.3M18 3v4h-4M6 21v-4h4' })),
        p.flipped ? T('See the front') : T('See the back')) : null,
      p.children);
  }
  function Copy(p) {
    return h('div', { className: 'dr__copy' },
      h('p', { className: 'dr__eyebrow' }, p.eyebrow),
      h('h1', { className: 'dr__title', id: 'dr-title' }, p.lines.map(function (l, i) {
        var lastLine = i === p.lines.length - 1;
        return h('span', { className: 'dr__line', key: i }, h('span', null, lastLine ? h('i', null, l) : l + ' '));
      })),
      h('p', { className: 'dr__sub' }, p.sub),
      h('div', { className: 'dr__cta' }, h('a', { className: 'pl-btn pl-btn--on-brand', href: p.cta.href }, p.cta.label)));
  }

  function Hero(props) {
    var rootRef = useRef(null), canvasRef = useRef(null), tlRef = useRef(null);
    var introState = useState(false), intro = introState[0], setIntro = introState[1];
    var liveState = useState(false), live = liveState[0], setLive = liveState[1];
    var openState = useState(false), open = openState[0], setOpen = openState[1];
    var flipState = useState(false), flipped = flipState[0], setFlipped = flipState[1];
    var turnRef = useRef(null), hintRef = useRef(false);

    // intro: silk ribbon and wordmark, curtains open, light finds the piece, headline rises
    useLayout(function () {
      var el = rootRef.current, gsap = window.gsap;
      // the page hides the finished scene (html.dr-pending) while it waits for this script,
      // so a first visit starts from darkness instead of flashing the final frame
      var reveal = function () { document.documentElement.classList.remove('dr-pending'); };
      if (!gsap) { reveal(); setLive(true); return; }
      var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      var small = window.matchMedia('(max-width: 899px)').matches;
      var seen = false;
      try { seen = sessionStorage.getItem('pl-room') === '1'; } catch (e) {}
      var late = performance.now() > 2000;       // scripts arrived late: the page already showed the room (html.dr-pending lifts at 2 s), do not replay
      var stop = function () {}, stopListening = function () {};
      var ctx = gsap.context(function (self) {
        var q = self.selector;
        if (reduce || seen || late) {
          reveal();
          if (!reduce) gsap.from(q('.dr__copy > *'), { opacity: 0, duration: 0.4, stagger: 0.06, ease: 'power1.out' });
          setLive(true);
          return;
        }
        setIntro(true);
        var rib = { a: 0, p: 0 };
        stop = startRibbon(canvasRef.current, rib, small);
        gsap.set(q('.dr__curtain'), { scaleX: 1 });
        gsap.set(q('.dr__light, .dr__pool'), { opacity: 0 });
        gsap.set(q('.dr__case-wrap'), { opacity: 0, y: 16 });
        gsap.set(q('.dr__line > span'), { yPercent: 112 });
        gsap.set(q('.dr__eyebrow, .dr__sub, .dr__cta, .dr__hot'), { opacity: 0 });
        gsap.set(q('.dr__mark'), { opacity: 1, clipPath: 'polygon(0% 0%, 0% 0%, -16% 100%, 0% 100%)' });
        reveal();
        var done = function () {
          stop();
          gsap.set(q('.dr__mark'), { opacity: 0 });
          hintRef.current = true;
          setIntro(false); setLive(true);
          try { sessionStorage.setItem('pl-room', '1'); } catch (e) {}
        };
        var tl = gsap.timeline({ defaults: { ease: 'power4.out' }, onComplete: done });
        tl.to(rib, { a: 1, duration: 0.5, ease: 'none' }, 0)
          .to(rib, { p: 1, duration: 2.2, ease: 'power1.inOut' }, 0)
          .to(q('.dr__mark'), { clipPath: 'polygon(0% 0%, 116% 0%, 100% 100%, 0% 100%)', duration: 0.9 }, 0.4)
          .to(q('.dr__mark'), { opacity: 0, duration: 0.4, ease: 'power1.out' }, 1.6)
          .to(rib, { a: 0, duration: 0.5, ease: 'none' }, 1.6)
          .to(q('.dr__curtain'), { scaleX: small ? 0.08 : 0.16, duration: 1.4, ease: 'power3.inOut' }, 1.7)
          .fromTo(q('.dr__scene'), { scale: 0.955 }, { scale: 1, duration: 2.8, ease: 'power2.out' }, 1.8)
          .to(q('.dr__light, .dr__pool'), { opacity: 1, duration: 1.1, ease: 'power2.out' }, 2.2)
          .to(q('.dr__case-wrap'), { opacity: 1, y: 0, duration: 0.8 }, 2.3)
          .to(q('.dr__eyebrow'), { opacity: 1, duration: 0.4, ease: 'power1.out' }, 2.7)
          .to(q('.dr__line > span'), { yPercent: 0, duration: 0.6, stagger: 0.07 }, 2.8)
          .to(q('.dr__sub, .dr__cta'), { opacity: 1, duration: 0.4, ease: 'power1.out' }, 3.2)
          .to(q('.dr__hot'), { opacity: 1, duration: 0.4, ease: 'power1.out' }, 3.6);
        if (small) tl.timeScale(1.25);
        tlRef.current = tl;
        // never blocks: the first tap, key, wheel or touch finishes the intro at once
        var finish = function () { off(); if (tl.progress() < 1) tl.progress(1); };
        var evs = ['pointerdown', 'keydown', 'wheel', 'touchstart'];
        var off = function () { evs.forEach(function (n) { window.removeEventListener(n, finish); }); };
        evs.forEach(function (n) { window.addEventListener(n, finish, { passive: true }); });
        stopListening = off;
      }, el);
      return function () { stop(); stopListening(); ctx.revert(); };
    }, []);

    // live: the room follows the pointer a little. Desktop pointers only.
    useEffect(function () {
      var el = rootRef.current, gsap = window.gsap;
      if (!live || !gsap) return;
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      if (!window.matchMedia('(hover: hover) and (pointer: fine) and (min-width: 900px)').matches) return;
      var layers = [].slice.call(el.querySelectorAll('[data-depth]')).map(function (l) {
        return { d: +l.getAttribute('data-depth'), x: gsap.quickTo(l, 'x', { duration: 0.9, ease: 'power3.out' }), y: gsap.quickTo(l, 'y', { duration: 0.9, ease: 'power3.out' }) };
      });
      function move(e) {
        var r = el.getBoundingClientRect();
        var nx = (e.clientX - r.left) / r.width * 2 - 1, ny = (e.clientY - r.top) / r.height * 2 - 1;
        layers.forEach(function (l) { l.x(-nx * l.d * 14); l.y(-ny * l.d * 8); });
      }
      function rest() { layers.forEach(function (l) { l.x(0); l.y(0); }); }
      el.addEventListener('pointermove', move); el.addEventListener('pointerleave', rest);
      return function () { el.removeEventListener('pointermove', move); el.removeEventListener('pointerleave', rest); };
    }, [live]);

    // turn: a drag across the glass or the plinth button turns the piece between its two photographs.
    // It never turns by itself, apart from one small nudge after the intro to show that it can.
    // The faces fade as they come edge-on, so the eye reads a turning garment and not a flat card.
    useEffect(function () {
      var el = rootRef.current, gsap = window.gsap;
      var back = el.querySelector('.dr__piece--back');
      if (!live || !gsap || !back) return;
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;   // the button cross-fades instead (CSS)
      var glass = el.querySelector('.dr__glass'), stage = el.querySelector('.dr__stage');
      var front = el.querySelector('.dr__piece--front'), sweep = el.querySelector('.dr__sweep');
      var st = { a: 0 }, goal = 0, tween = null, drag = null;
      function show(k) { var t = Math.min(1, Math.max(0, (k - 0.1) / 0.5)); return t * t * (3 - 2 * t); }
      function render() {
        var c = Math.cos(st.a * Math.PI / 180);                   // 1 facing front, -1 facing back
        front.style.transform = 'rotateY(' + st.a + 'deg)'; front.style.opacity = show(c);
        back.style.transform = 'rotateY(' + (st.a - 180) + 'deg)'; back.style.opacity = show(-c);
        var f = (((st.a % 180) + 180) % 180) / 180;               // progress through the current half turn
        sweep.style.opacity = (1 - c * c) * 0.9; sweep.style.transform = 'translateX(' + ((f - 0.5) * 70) + '%)';
      }
      function settle(dur, ease) {
        if (tween) tween.kill();
        tween = gsap.to(st, { a: goal, duration: dur, ease: ease, onUpdate: render });
        setFlipped(Math.abs(Math.round(goal / 180)) % 2 === 1);
      }
      function down(e) {
        if (e.button > 0) return;
        drag = { id: e.pointerId, x: e.clientX, a: st.a, moved: false, lx: e.clientX, lt: e.timeStamp, v: 0 };
      }
      function move(e) {
        if (!drag || e.pointerId !== drag.id) return;
        var dx = e.clientX - drag.x, k = 180 / Math.max(160, glass.clientWidth);   // a drag across the case is half a turn
        if (!drag.moved) {
          if (Math.abs(dx) < 6) return;
          drag.moved = true;
          if (tween) tween.kill();
          try { glass.setPointerCapture(drag.id); } catch (err) {}
          glass.classList.add('is-dragging');
        }
        var dt = e.timeStamp - drag.lt;
        if (dt > 4) { drag.v = (e.clientX - drag.lx) / dt * k; drag.lx = e.clientX; drag.lt = e.timeStamp; }   // degrees per millisecond
        st.a = drag.a + dx * k; render();
      }
      function up(e) {
        if (!drag || e.pointerId !== drag.id) return;
        var d = drag; drag = null;
        glass.classList.remove('is-dragging');
        if (!d.moved) return;
        // carry a little of the throw, never more than one face further, and nothing if the hand had stopped
        var carry = e.timeStamp - d.lt > 80 ? 0 : Math.max(-90, Math.min(90, d.v * 160));
        goal = Math.round((st.a + carry) / 180) * 180;
        settle(0.6, 'power3.out');
      }
      stage.classList.add('is-3d');
      render();
      turnRef.current = function () { goal += 180; settle(0.9, 'power2.inOut'); };
      if (hintRef.current) {
        hintRef.current = false;
        tween = gsap.timeline({ delay: 0.3 })
          .to(st, { a: 22, duration: 0.5, ease: 'power2.out', onUpdate: render })
          .to(st, { a: 0, duration: 0.8, ease: 'power2.inOut', onUpdate: render });
      }
      glass.addEventListener('pointerdown', down); glass.addEventListener('pointermove', move);
      glass.addEventListener('pointerup', up); glass.addEventListener('pointercancel', up);
      return function () {
        if (tween) tween.kill();
        turnRef.current = null;
        glass.removeEventListener('pointerdown', down); glass.removeEventListener('pointermove', move);
        glass.removeEventListener('pointerup', up); glass.removeEventListener('pointercancel', up);
        stage.classList.remove('is-3d');
        [front, back, sweep].forEach(function (n) { n.style.transform = ''; n.style.opacity = ''; });
      };
    }, [live]);

    // hotspot: Escape or a click elsewhere closes the card
    useEffect(function () {
      if (!open) return;
      function key(e) { if (e.key === 'Escape') setOpen(false); }
      function click(e) { if (!e.target.closest('.dr__card, .dr__hot')) setOpen(false); }
      document.addEventListener('keydown', key); document.addEventListener('pointerdown', click);
      return function () { document.removeEventListener('keydown', key); document.removeEventListener('pointerdown', click); };
    }, [open]);

    function onFlip() { if (turnRef.current) turnRef.current(); else setFlipped(!flipped); }

    return h('section', { className: 'dr' + (live ? ' is-live' : '') + (flipped ? ' is-back' : ''), ref: rootRef, 'aria-labelledby': 'dr-title' },
      h('div', { className: 'dr__scene' },
        h(Gallery, { room: props.room }),
        h(DisplayCase, { piece: props.piece, flipped: flipped, onFlip: onFlip }, h(Hotspot, { piece: props.piece, open: open, onToggle: function () { setOpen(!open); } })),
        h(Curtain, { side: 'l' }), h(Curtain, { side: 'r' })),
      h('canvas', { className: 'dr__ribbon', ref: canvasRef, 'aria-hidden': 'true' }),
      h('div', { className: 'dr__mark', 'aria-hidden': 'true', dangerouslySetInnerHTML: { __html: props.wordmark } }),
      intro ? h('button', { className: 'dr__skip', type: 'button', onClick: function () { if (tlRef.current) tlRef.current.progress(1); } }, T('Skip intro')) : null,
      h('div', { className: 'pl-container dr__in' }, h(Copy, props.copy)));
  }

  return Hero;
});
