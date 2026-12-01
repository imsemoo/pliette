// Temporary test copies of dist/index.html (deleted after use, never shipped):
//  test.html         timers instead of requestAnimationFrame, so the intro runs in a hidden pane;
//                    records a node before hydration to prove React kept the server markup
//  test-reduce.html  the same, with prefers-reduced-motion forced on
//  test-nojs.html    every script removed
const fs = require('fs'), path = require('path');
const dist = path.join(__dirname, '..', 'dist');
const s = fs.readFileSync(path.join(dist, 'index.html'), 'utf8');
const shim = '<script>try{sessionStorage.removeItem("pl-room")}catch(e){}window.requestAnimationFrame=function(cb){return setTimeout(function(){cb(performance.now())},16)};window.cancelAnimationFrame=clearTimeout;document.addEventListener("DOMContentLoaded",function(){window.gsap&&gsap.ticker.lagSmoothing(0)});</script>';
const reduce = '<script>var __mm=window.matchMedia.bind(window);window.matchMedia=function(q){var r=__mm(q);if(q.indexOf("prefers-reduced-motion")>-1)return{matches:true,media:q,addEventListener:function(){},removeEventListener:function(){}};return r};</script>';
const probe = '<script>window.__pre=document.querySelector(".dr__glass");</script>';
const anchor = '<script type="application/json" id="hero-props">';
if (!s.includes('<head>') || !s.includes(anchor)) throw new Error('anchors');
const withProbe = s.replace(/(<script type="application\/json" id="hero-props">[\s\S]*?<\/script>)/, '$1' + probe);
fs.writeFileSync(path.join(dist, 'test.html'), withProbe.replace('<head>', '<head>' + shim));
fs.writeFileSync(path.join(dist, 'test-reduce.html'), withProbe.replace('<head>', '<head>' + shim + reduce));
fs.writeFileSync(path.join(dist, 'test-nojs.html'), s.replace(/<script[\s\S]*?<\/script>/g, ''));
console.log('tests ok');
