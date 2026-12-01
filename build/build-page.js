// usage: node build/build-page.js <template in build/> <output in project root>
const fs=require('fs'),path=require('path');
const root=path.join(__dirname,'..');
const A=JSON.parse(fs.readFileSync(path.join(__dirname,'assets.json'),'utf8'));
let s=fs.readFileSync(path.join(__dirname,process.argv[2]),'utf8');
const lum=h=>{const c=[1,3,5].map(i=>parseInt(h.slice(i,i+2),16)/255).map(v=>v<=.03928?v/12.92:((v+.055)/1.055)**2.4);return .2126*c[0]+.7152*c[1]+.0722*c[2]};
const cr=(a,b)=>{const x=lum(A.C[a]),y=lum(A.C[b]);return ((Math.max(x,y)+.05)/(Math.min(x,y)+.05)).toFixed(1)+' : 1'};
let n=0;
s=s.replace(/\{\{(css|js):([^}]+)\}\}/g,(m,t,f)=>fs.readFileSync(path.join(root,f),'utf8'));
s=s.replace(/\{\{svg:([^}]+)\}\}/g,(m,f)=>{ if(!A.files[f]) throw new Error('svg '+f); n++; return A.files[f].replace(/id="(\w+)([lr])"/g,`id="$1${n}$2"`).replace(/url\(#(\w+)([lr])\)/g,`url(#$1${n}$2)`).replace(/<title>[^<]*<\/title>/,''); });
s=s.replace(/\{\{bg:([^}]+)\}\}/g,(m,f)=>{ if(!A.files[f]) throw new Error('bg '+f); return 'url(data:image/svg+xml;base64,'+Buffer.from(A.files[f]).toString('base64')+')'; });
s=s.replace(/\{\{img:(\w+)\}\}/g,(m,k)=>'data:image/png;base64,'+fs.readFileSync(path.join(root,'img',k+'.png')).toString('base64'));
s=s.replace(/\{\{cr:(\w+):(\w+)\}\}/g,(m,a,b)=>cr(a,b));
s=s.replace(/\{\{icon:([\w-]+)\}\}/g,(m,k)=>{ if(!A.icons[k]) throw new Error('icon '+k); return '<svg class="pl-icon" viewBox="0 0 24 24" aria-hidden="true">'+A.icons[k]+'</svg>'; });
s=s.replace('{{icons}}',Object.entries(A.icons).map(([k,b])=>`<div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${b}</svg><span class="cap">${k}</span></div>`).join(''));
if(/\{\{/.test(s)) throw new Error('left: '+s.match(/\{\{[^}]*\}\}/)[0]);
fs.writeFileSync(path.join(root,process.argv[3]),s);
console.log('ok',process.argv[3],s.length);
