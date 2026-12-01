// temporary test copies of the page (not shipped): timers instead of rAF so a hidden pane still animates
const fs=require('fs'),path=require('path');const root=path.join(__dirname,'..');
const s=fs.readFileSync(path.join(root,'pliette-discovery-room.html'),'utf8');
const g='<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>';
if(!s.includes(g)) throw new Error('gsap tag');
const raf='window.requestAnimationFrame=function(cb){return setTimeout(function(){cb(performance.now())},16)};window.cancelAnimationFrame=clearTimeout;';
const lag=g+'<script>gsap.ticker.lagSmoothing(0);</script>';
fs.writeFileSync(path.join(root,'test-room.html'),'<script>try{sessionStorage.removeItem("pl-room")}catch(e){}'+raf+'</script>'+s.replace(g,lag));
fs.writeFileSync(path.join(root,'test-room-reduce.html'),'<script>try{sessionStorage.removeItem("pl-room")}catch(e){}'+raf+'var __mm=window.matchMedia.bind(window);window.matchMedia=function(q){var r=__mm(q);if(q.indexOf("prefers-reduced-motion")>-1)return {matches:true,media:q,addEventListener:function(){},removeEventListener:function(){}};return r};</script>'+s.replace(g,lag));
fs.writeFileSync(path.join(root,'test-room-nojs.html'),s.replace(/<script[\s\S]*?<\/script>/g,''));
console.log('tests ok');
