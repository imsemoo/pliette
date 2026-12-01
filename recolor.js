const fs = require('fs');
let s = fs.readFileSync('pliette-directions.src.html', 'utf8').replace(/\r\n/g, '\n');
const rep = (a, b) => { if (!s.includes(a)) throw new Error('MISS: ' + a.slice(0, 60)); s = s.split(a).join(b); };
const re = (r, b) => { if (!r.test(s)) throw new Error('MISS RE: ' + r); s = s.replace(r, b); };
const sw = (n, html) => { let i = -1, c = 0; s = s.replace(/<div class="sw">[\s\S]*?\n        <\/div>/g, m => (++c === n ? (i = 1, '<div class="sw">\n' + html + '\n        </div>') : m)); if (i < 0) throw new Error('sw ' + n); };

// ── tokens
re(/--a-paper:[^\n]*/, '--a-paper:#f1ece6; --a-white:#fbf8f4; --a-ink:#5c1426; --a-graphite:#6f5a5e; --a-crease:#dcd2c9; --a-seal:#a3243b;');
re(/--b-night:[^\n]*/, '--b-night:#1c070d; --b-bottle:#3d0f1c; --b-moss:#8a5560; --b-bone:#efe6dc; --b-champ:#cbb08a;');
re(/--c-clay:[^\n]*/, '--c-clay:#6b1a2e; --c-butter:#f6ede4; --c-slate:#e9c4c0; --c-lilac:#b5475a; --c-chalk:#fbf6f1; --c-ink:#2a0f16;');
rep('/* B — Plissé Noir */', '/* B — Bordeaux Noir */');
rep('/* C — Soft Fold */', '/* C — Rosé Fold */');
rep('.b .pleat{background:repeating-linear-gradient(90deg,#0f2a24 0,var(--b-bottle) 9px,#24544a 13px,#0f2a24 22px)}',
    '.b .pleat{background:repeating-linear-gradient(90deg,#2a0a13 0,var(--b-bottle) 9px,#5a1a2b 13px,#2a0a13 22px)}\n.silk{background:radial-gradient(120% 80% at 18% 8%,#7a2238 0,transparent 55%),radial-gradient(90% 70% at 88% 62%,#5a1527 0,transparent 60%),linear-gradient(125deg,#1c070d 0,#4a1220 38%,#22090f 52%,#6b1c30 70%,#1c070d 100%)}');
rep('.b .pleat-bone{background:repeating-linear-gradient(90deg,#d6cebd 0,var(--b-bone) 9px,#f6f1e6 13px,#d6cebd 22px)}',
    '.b .pleat-bone{background:repeating-linear-gradient(90deg,#dccfc2 0,var(--b-bone) 9px,#faf4ec 13px,#dccfc2 22px)}');
s = s.split('#17181a').join('#5c1426').split('#d5d5cd').join('#dcd2c9').split('#55575a').join('#6a4f55')
     .split('#0d1f1b').join('#1c070d').split('#c9a977').join('#cbb08a')
     .split('#c8643f').join('#6b1a2e').split('#33507a').join('#e9c4c0').split('#f3df9b').join('#f6ede4').split('#e4dfd2').join('#eadfd4');

// ── names
s = s.split('Plissé Noir').join('Bordeaux Noir').split('Soft Fold').join('Rosé Fold');

// ── header
rep('Three separate visual worlds built from the same idea', 'Round two, in burgundy. Three separate visual worlds built from the same idea');

// ── A
rep('The archive and the swing tag. Paper, ink and one red seal.', 'The archive and the swing tag. Linen paper, burgundy ink and one wine-red seal.');
sw(1, `          <div style="background:var(--a-white);border:1px solid var(--a-crease)"><b>Sheet</b>#FBF8F4</div>
          <div style="background:var(--a-paper);border:1px solid var(--a-crease)"><b>Linen</b>#F1ECE6</div>
          <div style="background:var(--a-crease)"><b>Crease</b>#DCD2C9</div>
          <div style="background:var(--a-graphite);color:#fff"><b>Mauve grey</b>#6F5A5E</div>
          <div style="background:var(--a-ink);color:#fff"><b>Burgundy</b>#5C1426</div>
          <div style="background:var(--a-seal);color:#fff"><b>Seal</b>#A3243B</div>`);
rep('Seal red is used only as a dot: the sticker, a sold marker, one link state. Never as a background.', 'Burgundy replaces black for all type and line work. The brighter seal red is used only as a dot: the sticker, a sold marker, one link state.');
rep('Top-down flat lays on white and bone paper', 'Top-down flat lays on linen and ivory paper');
rep('Ivory rigid box or kraft mailer, blind-debossed wordmark.', 'Ivory rigid box with a burgundy paper bag, blind-debossed wordmark.');
rep('tied on black cotton string.', 'tied on burgundy cotton string.');
rep('The red seal dot as the only colour event.', 'Burgundy ink on linen, with the seal dot as the only bright accent.');

// ── B
rep('The pleat after dark. Bottle green, bone and champagne with a classic didone. The most traditionally luxurious of the three, built for gifting and evening.',
    'Burgundy silk after dark. Deep bordeaux, ivory and soft gold with a classic didone. Closest to your silk reference and the most traditionally luxurious of the three.');
re(/<img style="grid-column:span 2;grid-row:span 2" src="\{\{B1\}\}"[^>]*>/, '<div class="silk" style="grid-column:span 2;grid-row:span 2" role="img" aria-label="Drawn burgundy silk texture"></div>');
re(/<img style="grid-column:span 4" src="\{\{B2\}\}"[^>]*>/, '<div class="silk" style="grid-column:span 4;transform:scaleX(-1)"></div>');
sw(2, `          <div style="background:var(--b-night)"><b>Night</b>#1C070D</div>
          <div style="background:var(--b-bottle);border:1px solid var(--b-moss)"><b>Bordeaux</b>#3D0F1C</div>
          <div style="background:var(--b-moss)"><b>Mauve</b>#8A5560</div>
          <div style="background:var(--b-bone);color:var(--b-night)"><b>Ivory</b>#EFE6DC</div>
          <div style="background:var(--b-champ);color:var(--b-night)"><b>Soft gold</b>#CBB08A</div>`);
rep('Champagne is for hairlines, the mark and foil. Product pages switch to bone so garments show true colour.', 'Soft gold is for hairlines, the mark and foil. Product pages switch to ivory so garments show true colour. Silk tiles here are drawn, not photographed.');
rep('Champagne hairlines and generous dark space.', 'Soft gold hairlines and generous dark space.');
rep('Bottle-green rigid box with a pleat-embossed lid.', 'Deep burgundy rigid box with a pleat-embossed lid.');
rep('Champagne satin ribbon, bone pleated tissue.', 'Ivory satin ribbon, ivory pleated tissue.');
rep('Low-key single light source, satin and velvet highlights.', 'Low-key single light source on burgundy satin and velvet.');

// ── C
rep('The fold as colour. One sheet, two sides: clay and slate, butter and lilac. Younger, social-first and warm, with a heavy lowercase wordmark cut by a fold.',
    'The fold as colour. One sheet, two sides: burgundy and blush, with rose and cream. Closest to your packaging reference. Younger and social-first, with a heavy lowercase wordmark cut by a fold.');
rep('.c .lockup{background:var(--c-butter)}', '.c .lockup{background:var(--c-chalk)}');
s = s.split('linear-gradient(112deg,var(--c-clay) 0 53%,var(--c-slate) 53%)').join('linear-gradient(112deg,var(--c-clay) 0 53%,var(--c-lilac) 53%)');
re(/<img style="grid-column:span 2;grid-row:span 2" src="\{\{C1\}\}"[^>]*>/, '<div class="fold" style="grid-column:span 2;grid-row:span 2"></div>');
rep('<div class="fold" style="grid-column:span 2"></div>\n          <div class="fold2"', '<div style="grid-column:span 2;background:var(--c-clay)"></div>\n          <div class="fold2"');
rep('<p class="note">One generated image for this direction. The other tiles are drawn, because the image quota ran out.</p>', '<p class="note">All tiles in this direction are drawn. No photographs yet.</p>');
sw(3, `          <div style="background:var(--c-clay);color:var(--c-chalk)"><b>Burgundy</b>#6B1A2E</div>
          <div style="background:var(--c-lilac);color:var(--c-chalk)"><b>Rose</b>#B5475A</div>
          <div style="background:var(--c-slate)"><b>Blush</b>#E9C4C0</div>
          <div style="background:var(--c-butter);border:1px solid #eadfd4"><b>Cream</b>#F6EDE4</div>
          <div style="background:var(--c-chalk);border:1px solid #eadfd4"><b>Chalk</b>#FBF6F1</div>
          <div style="background:var(--c-ink);color:#fff"><b>Ink</b>#2A0F16</div>`);
rep('<div class="p s6" style="background:var(--c-lilac)">', '<div class="p s6" style="background:var(--c-slate)">');
rep('text-transform:uppercase;margin:0;color:var(--c-slate)}', 'text-transform:uppercase;margin:0;color:var(--c-clay)}');
rep('<p class="spec-m" style="color:var(--c-slate)">', '<p class="spec-m">');
rep('<div style="background:var(--c-butter)"><span class="wm" style="font-size:52px;', '<div style="background:var(--c-chalk);border:1px solid #eadfd4"><span class="wm" style="font-size:52px;');
rep('<div style="background:var(--c-slate);color:var(--c-butter)"><span class="wm" style="font-size:52px">', '<div style="background:var(--c-slate);color:var(--c-clay)"><span class="wm" style="font-size:52px">');
rep('<div style="background:var(--c-clay);color:var(--c-ink)"><svg width="40"', '<div style="background:var(--c-clay);color:var(--c-chalk)"><svg width="40"');
rep('.c .mailer span{position:absolute;right:16px;bottom:12px;color:var(--c-ink);font-size:28px}', '.c .mailer span{position:absolute;right:16px;bottom:12px;color:var(--c-chalk);font-size:28px}');
rep('Reads as fashion more than luxury, and bright backdrops compete with garment colours.', 'Reads as fashion more than luxury, and blush pulls the brand toward pink.');
rep('Pieces on wooden hangers or folded on coloured paper backdrops.', 'Pieces on wooden hangers or folded on blush and cream paper backdrops.');
rep('<div style="background:linear-gradient(135deg,var(--c-clay) 22%,var(--c-slate) 22%);color:var(--c-chalk)"><small style="color:var(--c-ink)">New in</small>',
    '<div style="background:linear-gradient(135deg,var(--c-slate) 22%,var(--c-clay) 22%);color:var(--c-chalk)"><small style="color:var(--c-ink)">New in</small>');
rep('font-size:clamp(22px,4vw,40px);color:var(--c-slate)">fresh finds.', 'font-size:clamp(22px,4vw,40px);color:var(--c-clay)">fresh finds.');
rep('<span style="background:var(--c-slate);color:var(--c-chalk);padding:10px 14px', '<span style="background:var(--c-slate);color:var(--c-ink);padding:10px 14px');
rep('<span style="background:var(--c-clay);color:var(--c-ink);padding:10px 14px', '<span style="background:var(--c-clay);color:var(--c-chalk);padding:10px 14px');
rep('<span style="background:var(--c-lilac);padding:10px 14px', '<span style="background:var(--c-lilac);color:var(--c-chalk);padding:10px 14px');
rep('.c .fold2{background:linear-gradient(315deg,var(--c-lilac) 38%,var(--c-butter) 38%)}', '.c .fold2{background:linear-gradient(315deg,var(--c-slate) 38%,var(--c-butter) 38%)}');

// ── recommendation
rep('<li>Neutral paper never fights the colour of garments from many different brands.</li>', '<li>Linen and ivory never fight the colour of garments from many different brands, and burgundy stays the signature.</li>');
rep('<li>Least like other lingerie brands, which lean dark and gold (B) or bright and playful (C).</li>', '<li>Least like other lingerie brands, which lean dark and gold (B) or pink (C). The dark silk of B can still be used for campaign and hero imagery inside A.</li>');
rep('<td>Backdrops distort garment colour</td>', '<td>Blush makes the brand read as pink</td>');
rep('Six mood images were generated with Canva and show no people or mannequins. They are low-resolution previews.', 'The three photographs in direction A were generated with Canva, are low-resolution previews and show no people or mannequins. All other tiles are drawn.');

fs.writeFileSync('pliette-directions.src.html', s);
for (const k of ['A1', 'A2', 'A3']) s = s.replace('{{' + k + '}}', 'data:image/png;base64,' + fs.readFileSync('img/' + k + '.png').toString('base64'));
if (s.includes('{{')) throw new Error('placeholder left');
fs.writeFileSync('pliette-directions.html', s);
console.log('ok', s.length);
