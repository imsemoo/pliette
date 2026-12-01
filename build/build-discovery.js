// Builds the Discovery Room homepage template:
//  1. renders the React hero to HTML in Node (this is the static fallback that ships in the page),
//  2. takes the top bar, sections 02 to 10 and the footer from home.tpl.html,
//  3. writes build/discovery.tpl.html, which build-page.js then inlines into one file.
const fs = require('fs');
const path = require('path');
const React = require('react');
const { renderToString } = require('react-dom/server');

const root = path.join(__dirname, '..');
const A = JSON.parse(fs.readFileSync(path.join(__dirname, 'assets.json'), 'utf8'));
const Hero = require(path.join(root, 'public', 'js', 'hero.js'))(React);

// This build ships as one file, so the two hero images are inlined. On the real site they are
// files with srcset: room-800/1280/1920.webp, piece-corset-360/600.webp and piece-corset-back-360/600.webp in site/img.
// The piece is the shop's own product photo, cut out by build/process-piece-corset.py.
const webp = f => 'data:image/webp;base64,' + fs.readFileSync(path.join(root, 'public', 'img', f)).toString('base64');
const props = {
  wordmark: A.files['logo/pliette-wordmark-reversed.svg'].replace(/<title>[^<]*<\/title>/, '').replace(/id="wr/g, 'id="hw').replace(/url\(#wr/g, 'url(#hw'),
  room: { src: webp('room-1920.webp'), width: 1920, height: 1072 },
  piece: {
    image: webp('piece-corset-600.webp'), width: 600, height: 804, reflection: webp('piece-corset-200.webp'),
    alt: 'Agent Provocateur May Soiree corset in wine red lace and silk, shown alone in a glass display case',
    back: { image: webp('piece-corset-back-600.webp'), alt: 'The same corset from the back: a satin lace-up panel with ribbon ties and gold-tone eyelets' },
    // piece details as given by the shop for this listing; nothing here is invented
    brand: 'Agent Provocateur', name: 'May Soiree corset, wine red', fabric: 'Lace, silk', size: '4 (L / 40 / 12)', condition: 'Very good', stock: '1 of 1', href: '#new',
  },
  copy: {
    eyebrow: 'The Discovery Room',
    lines: ['Not everything beautiful', 'is made to be', 'found twice.'],
    sub: "Discover exceptional pieces from the world's most loved fashion labels.",
    cta: { label: 'ENTER THE COLLECTION', href: '#new' },
  },
};
const ssr = renderToString(React.createElement(Hero, props));
// the images are already in the rendered markup; the hydration props read them back from there instead of carrying a second copy
const json = JSON.stringify({ ...props, room: { ...props.room, src: '' }, piece: { ...props.piece, image: '', reflection: '', back: { ...props.piece.back, image: '' } } }).replace(/</g, '\\u003c');

let home = fs.readFileSync(path.join(__dirname, 'home.tpl.html'), 'utf8').replace(/\r\n/g, '\n');
const cut = (a, b) => { const i = home.indexOf(a), j = home.indexOf(b, i); if (i < 0 || j < 0) throw new Error('cut: ' + a); return home.slice(i, j); };
let top = cut('<div class="hm-top">', '<main id="top">');
const logoA = 'aria-label="Pliette home">{{svg:logo/pliette-wordmark-primary.svg}}</a>';
if (!top.includes(logoA)) throw new Error('logo anchor');
top = top.replace('<div class="hm-top">', '<div class="hm-top is-dark" data-room-bar>')
  .replace(logoA, 'aria-label="Pliette home"><span class="lg-light">{{svg:logo/pliette-wordmark-primary.svg}}</span><span class="lg-dark">{{svg:logo/pliette-wordmark-reversed.svg}}</span></a>');
const sections = cut('  <div class="pl-container">\n    <ul class="hm-facts">', '</main>');
const footer = cut('<!-- 11 Footer -->', '<script>');

const tpl = `<title>Pliette Discovery Room</title>
<meta name="claude:viewport-fit-sides" content="cover">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Hanken+Grotesk:wght@400;500;600&family=Instrument+Serif:ital@0;1&family=Markazi+Text:wght@400;500&family=Readex+Pro:wght@400;500;600&display=swap">
<style>
{{css:public/css/pliette.css}}
{{css:public/css/home.css}}
{{css:public/css/hero.css}}
:root{color-scheme:light}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);z-index:11;background:var(--pl-burgundy)}
</style>

${top}
<main id="top">
  <!-- 01 Hero: The Discovery Room. The markup below is the React component rendered at build time. -->
  <script>
  // First visit with motion allowed: keep the room dark until the hero script takes over (4 s at most).
  (function(){var d=document.documentElement,seen=false;try{seen=sessionStorage.getItem('pl-room')==='1'}catch(e){}
    if(!seen&&!matchMedia('(prefers-reduced-motion: reduce)').matches){d.classList.add('dr-pending');setTimeout(function(){d.classList.remove('dr-pending')},4000)}})();
  </script>
  <div id="hero-root" class="dr-root">${ssr}</div>

  <div class="dr-after" data-room-after>
${sections}
  </div>
</main>

<div class="dr-after" style="margin-block-start:0;clip-path:none;padding-block-start:0">
${footer}
</div>

<script type="application/json" id="hero-props">${json}</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/react/18.3.1/umd/react.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.3.1/umd/react-dom.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script>
{{js:public/js/pliette.js}}
</script>
<script>
{{js:public/js/home.js}}
</script>
<script>
{{js:public/js/hero.js}}
</script>
<script>
(function () {
  // hydrate the server-rendered hero
  var el = document.getElementById('hero-root');
  if (window.React && window.ReactDOM && window.PlietteHero) {
    var props = JSON.parse(document.getElementById('hero-props').textContent);
    props.room.src = el.querySelector('.dr__plate').getAttribute('src');
    props.piece.image = el.querySelector('.dr__piece--front').getAttribute('src');
    props.piece.back.image = el.querySelector('.dr__piece--back').getAttribute('src');
    props.piece.reflection = el.querySelector('.dr__refl img').getAttribute('src');
    ReactDOM.hydrateRoot(el, React.createElement(PlietteHero, props));
  } else {
    document.documentElement.classList.remove('dr-pending');
  }
  // the top bar is light-on-dark while the room is in view, and returns to linen once the page covers it
  var bar = document.querySelector('[data-room-bar]'), after = document.querySelector('[data-room-after]'), tick = false;
  function measure() { document.documentElement.style.setProperty('--top-h', bar.offsetHeight + 'px'); }
  function sync() { tick = false; bar.classList.toggle('is-dark', after.getBoundingClientRect().top > bar.offsetHeight + 24); }
  function onScroll() { if (!tick) { tick = true; requestAnimationFrame(sync); } }
  measure(); sync();
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', function () { measure(); onScroll(); });
  document.addEventListener('pl:subscribe', function (e) { e.detail.help.textContent = 'Design preview. No address was stored.'; });
})();
</script>
`;
fs.writeFileSync(path.join(__dirname, 'discovery.tpl.html'), tpl);
console.log('ok discovery.tpl.html', tpl.length, 'ssr', ssr.length);
