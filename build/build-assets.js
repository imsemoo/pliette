// Generates outlined SVG brand assets + tokens into ../brand, and assets.json for the guidelines page.
const fs = require('fs');
const path = require('path');
const g = JSON.parse(fs.readFileSync(path.join(__dirname, 'glyphs.json'), 'utf8'));
const out = path.join(__dirname, '..', 'brand');
for (const d of ['logo', 'pattern', 'icons']) fs.mkdirSync(path.join(out, d), { recursive: true });

const C = { burgundy: '#5C1426', rose: '#B5475A', blush: '#E9C4C0', sheet: '#FBF8F4', linen: '#F1ECE6', crease: '#DCD2C9', mauve: '#6F5A5E', seal: '#A3243B', deep: '#2A0F16' };

// ── wordmark geometry (font units, bbox moved to 0,0)
const [bx0, by0, bx1, by1] = g.word.bounds;
const W = +(bx1 - bx0).toFixed(1), H = by1 - by0;
const shift = `translate(${-bx0} ${-by0})`;
// fold line: same 112deg / 53% cut that was approved on screen
const fx = y => +(1354.5 - 0.4045 * (y - 463.8)).toFixed(1);
const L = `-60,-60 ${fx(-60)},-60 ${fx(H + 60)},${H + 60} -60,${H + 60}`;
const R = `${fx(-60)},-60 ${W + 60},-60 ${W + 60},${H + 60} ${fx(H + 60)},${H + 60}`;
const PAD = 120;
const svgOpen = (w, h, title) => `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${w} ${h}" role="img" aria-label="${title}"><title>${title}</title>`;

function wordInner(a, b, id) {
  if (!b) return `<path transform="${shift}" d="${g.word.d}" fill="${a}"/>`;
  return `<defs><clipPath id="${id}l"><polygon points="${L}"/></clipPath><clipPath id="${id}r"><polygon points="${R}"/></clipPath></defs>` +
    `<g clip-path="url(#${id}l)"><path transform="${shift}" d="${g.word.d}" fill="${a}"/></g>` +
    `<g clip-path="url(#${id}r)"><path transform="${shift}" d="${g.word.d}" fill="${b}"/></g>`;
}
const wordmark = (a, b, id) => svgOpen(W + PAD * 2, H + PAD * 2, 'Pliette') + `<g transform="translate(${PAD} ${PAD})">${wordInner(a, b, id)}</g></svg>`;

// ── tag mark (62 x 78 grid)
const [px0, py0, px1, py1] = g.p.bounds;
const ps = 38 / (py1 - py0), pw = (px1 - px0) * ps;
const pT = `translate(${(30 - pw / 2 - px0 * ps).toFixed(2)} ${(27 - py0 * ps).toFixed(2)}) scale(${ps.toFixed(5)})`;
const markInner = (line, fold, letter) =>
  `<path d="M3 3H43L59 19V75H3Z" fill="none" stroke="${line}" stroke-width="2.5" stroke-linejoin="round"/>` +
  `<path d="M43 3V19H59Z" fill="${fold}" stroke="${line}" stroke-width="2.5" stroke-linejoin="round"/>` +
  `<path transform="${pT}" d="${g.p.d}" fill="${letter}"/>`;
const mark = (line, fold, letter) => svgOpen(62, 78, 'Pliette tag mark') + markInner(line, fold, letter) + '</svg>';

// ── monogram (square, for avatars and favicons)
const ms = 300 / (py1 - py0), mw = (px1 - px0) * ms;
const mT = `translate(${(256 - mw / 2 - px0 * ms - 10).toFixed(2)} ${(106 - py0 * ms).toFixed(2)}) scale(${ms.toFixed(5)})`;
const monogram = (bg, fold, letter) => svgOpen(512, 512, 'Pliette monogram') +
  `<path d="M0 0H372L512 140V512H0Z" fill="${bg}"/><path d="M372 0V140H512Z" fill="${fold}"/><path transform="${mT}" d="${g.p.d}" fill="${letter}"/></svg>`;

// ── horizontal lockup: mark + wordmark
const lk = 78 / H * 0.62;            // wordmark scaled so its height sits inside the tag height
const lockup = (line, fold, a, b, id) => {
  const ww = W * lk, wh = H * lk, gap = 22, tw = 62 + gap + ww, p = 14;
  return svgOpen(+(tw + p * 2).toFixed(1), 78 + p * 2, 'Pliette') + `<g transform="translate(${p} ${p})">${markInner(line, fold, a)}` +
    `<g transform="translate(${62 + gap} ${((78 - wh) / 2 + 3).toFixed(2)}) scale(${lk.toFixed(5)})">${wordInner(a, b, id)}</g></g></svg>`;
};

const files = {
  'logo/pliette-wordmark-primary.svg': wordmark(C.burgundy, C.rose, 'wp'),
  'logo/pliette-wordmark-reversed.svg': wordmark(C.sheet, C.blush, 'wr'),
  'logo/pliette-wordmark-burgundy.svg': wordmark(C.burgundy),
  'logo/pliette-wordmark-ivory.svg': wordmark(C.sheet),
  'logo/pliette-mark.svg': mark(C.burgundy, C.rose, C.burgundy),
  'logo/pliette-mark-reversed.svg': mark(C.sheet, C.blush, C.sheet),
  'logo/pliette-lockup-horizontal.svg': lockup(C.burgundy, C.rose, C.burgundy, C.rose, 'lp'),
  'logo/pliette-lockup-horizontal-reversed.svg': lockup(C.sheet, C.blush, C.sheet, C.blush, 'lr'),
  'logo/pliette-monogram.svg': monogram(C.burgundy, C.rose, C.sheet),
  'logo/pliette-monogram-light.svg': monogram(C.linen, C.rose, C.burgundy),
};

// ── patterns (seamless tiles)
files['pattern/pliette-pattern-crease.svg'] = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 160"><rect width="240" height="160" fill="${C.sheet}"/><path d="M80 0V160M160 0V160M0 80H240" stroke="${C.crease}" stroke-width="1" fill="none"/></svg>`;
files['pattern/pliette-pattern-fold.svg'] = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96"><rect width="96" height="96" fill="${C.linen}"/><path d="M0 0H48L0 48Z" fill="${C.burgundy}"/><path d="M96 96H48L96 48Z" fill="${C.blush}"/></svg>`;
files['pattern/pliette-pattern-corner.svg'] = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="${C.burgundy}"/><path d="M40 0H64V24Z" fill="${C.rose}"/></svg>`;

// ── icons: 24px grid, 1.5 stroke, round joins. Rectangular icons carry the folded corner.
const icons = {
  tag: '<path d="M4 3h11l5 5v13H4z"/><path d="M15 3v5h5"/><circle cx="8" cy="7.5" r="1.1"/>',
  'one-of-one': '<path d="M4 4h11l5 5v11H4z"/><path d="M15 4v5h5"/><path d="M10 12.5l2-1.5v6"/>',
  size: '<path d="M3 8h18v8H3z"/><path d="M7 8v3M11 8v4.5M15 8v3M19 8v2"/>',
  fabric: '<path d="M3 7c3-2 6 2 9 0s6-2 9 0M3 12c3-2 6 2 9 0s6-2 9 0M3 17c3-2 6 2 9 0s6-2 9 0"/>',
  search: '<circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/>',
  wishlist: '<path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0 1 12 7.2 4.3 4.3 0 0 1 19.5 10c0 5.400-7.500 10-7.500 10z"/>',
  bag: '<path d="M5 8h14l-1 13H6z"/><path d="M9 8V6.500a3 3 0 0 1 6 0V8"/>',
  box: '<path d="M3 8l9-4.500L21 8v9l-9 4.500L3 17z"/><path d="M3 8l9 4.500L21 8M12 12.500v9"/>',
  exchange: '<path d="M4 9h14l-3-3M20 15H6l3 3"/>',
  filter: '<path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/>',
  gift: '<path d="M4 10h16v10H4zM3 7h18v3H3zM12 7v13"/><path d="M12 7c-1.500-3.500-5-3.500-5-1.500S10 7 12 7zM12 7c1.500-3.500 5-3.500 5-1.500S14 7 12 7z"/>',
  check: '<path d="M4 12.500l5 5L20 6.500"/>',
  menu: '<path d="M4 7h16M4 12h16M4 17h10"/>',
  arrow: '<path d="M4 12h16M14 6l6 6-6 6"/>',
  close: '<path d="M6 6l12 12M18 6L6 18"/>',
  account: '<circle cx="12" cy="8" r="3.500"/><path d="M5 20c.800-4 3.600-6 7-6s6.200 2 7 6"/>',
};
const iconSvg = b => `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">${b}</svg>`;
for (const [k, b] of Object.entries(icons)) files[`icons/${k}.svg`] = iconSvg(b);

// ── tokens
files['tokens.css'] = `/* Pliette brand tokens — approved direction A + C (burgundy) */
:root {
  --pl-burgundy: ${C.burgundy};   /* primary: wordmark, type, lines */
  --pl-rose: ${C.rose};       /* fold accent, second half of the wordmark */
  --pl-blush: ${C.blush};      /* reversed fold accent, soft surfaces */
  --pl-sheet: ${C.sheet};      /* lightest surface */
  --pl-linen: ${C.linen};      /* page ground */
  --pl-crease: ${C.crease};     /* hairlines, borders */
  --pl-mauve: ${C.mauve};      /* secondary text */
  --pl-deep: ${C.deep};       /* long body text */
  --pl-seal: ${C.seal};       /* the seal dot only */

  --pl-font-logo: "Bricolage Grotesque", system-ui, sans-serif;      /* logo only, 800 */
  --pl-font-display: "Instrument Serif", Georgia, serif;             /* headlines */
  --pl-font-text: "Hanken Grotesk", system-ui, sans-serif;           /* body, UI */
  --pl-font-data: "DM Mono", ui-monospace, monospace;                /* tags, piece data */
}
`;

for (const [f, body] of Object.entries(files)) fs.writeFileSync(path.join(out, f), body);
fs.writeFileSync(path.join(__dirname, 'assets.json'), JSON.stringify({ files, icons, W, H, C }));
console.log(Object.keys(files).length, 'files', { W, H, cutTop: fx(0), cutBottom: fx(H) });
