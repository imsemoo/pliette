// Hero parity check: React must find exactly the markup it would render itself, or hydration
// throws the server markup away. This renders the hero with React (same props the page ships)
// and writes it to dist/_ssr.html; the browser check compares it node by node with the Blade
// output in dist/index.html. Run after php build/render.php. Not shipped.
const fs = require('fs');
const path = require('path');
const React = require('react');
const { renderToString } = require('react-dom/server');

const dist = path.join(__dirname, '..', 'dist');
const html = fs.readFileSync(path.join(dist, 'index.html'), 'utf8');
const props = JSON.parse(html.match(/<script type="application\/json" id="hero-props">([\s\S]*?)<\/script>/)[1]);
props.wordmark = html.match(/<div class="dr__mark" aria-hidden="true">([\s\S]*?)<\/div><div class="pl-container dr__in">/)[1];
const Hero = require(path.join(__dirname, '..', 'public', 'js', 'hero.js'))(React);
fs.writeFileSync(path.join(dist, '_ssr.html'), renderToString(React.createElement(Hero, props)));
console.log('ok dist/_ssr.html');
