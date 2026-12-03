"""Share images (og:image), 1200 x 630 JPG, for the site and for each piece, in English and Arabic.

Each card is an HTML page drawn by headless Chrome, then saved as JPG with Pillow:
the wordmark and a line of text on the deep ground, the piece's styled image on the far side
behind the brand's 22-degree fold. Run after a piece, its price or its name changes:

    python build/make-og.py

Writes public/img/og/site-<lang>.jpg and public/img/og/<slug>-<lang>.jpg.
"""
import html
import json
import os
import pathlib
import subprocess
import tempfile

from PIL import Image

ROOT = pathlib.Path(__file__).resolve().parent.parent
OUT = ROOT / 'public' / 'img' / 'og'
CHROME = next((p for p in [
    r'C:\Program Files\Google\Chrome\Application\chrome.exe',
    r'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe',
] if os.path.exists(p)), None)

catalogue = json.loads((ROOT / 'resources' / 'data' / 'catalogue.json').read_text(encoding='utf-8'))
ar = json.loads((ROOT / 'lang' / 'ar.json').read_text(encoding='utf-8'))
wordmark = (ROOT / 'brand' / 'logo' / 'pliette-wordmark-reversed.svg').read_text(encoding='utf-8')


def big(src):
    """The 1200 px file of an image when there is one."""
    p = ROOT / 'public' / src.replace('-600.webp', '-1200.webp')
    return p if p.exists() else ROOT / 'public' / src


def card(lang, title, lines, image):
    """lines: (text, latin) pairs; a latin part keeps its own direction inside Arabic."""
    rtl = lang == 'ar'
    # the fold: the image's inner edge leans 22 degrees (630 * tan 22 = 255 px)
    clip = 'polygon(0 0, 100% 0, 100% 100%, 255px 100%)' if not rtl else 'polygon(0 0, 100% 0, calc(100% - 255px) 100%, 0 100%)'
    fonts = ('family=Amiri:wght@400&family=Almarai:wght@400' if rtl
             else 'family=Instrument+Serif&family=Hanken+Grotesk:wght@400')
    display = '"Amiri", serif' if rtl else '"Instrument Serif", serif'
    text = '"Almarai", sans-serif' if rtl else '"Hanken Grotesk", sans-serif'
    body = ''.join('<p>' + ''.join(f'<bdi dir="ltr">{html.escape(t)}</bdi>' if latin else html.escape(t) for t, latin in line) + '</p>' for line in lines)
    return f'''<!doctype html><html lang="{lang}" dir="{'rtl' if rtl else 'ltr'}"><meta charset="utf-8">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?{fonts}&display=block">
<style>
  html, body {{ margin: 0; width: 1200px; height: 630px; overflow: hidden; background: #2A0F16; }}
  .img {{ position: absolute; inset-block: 0; inset-inline-end: 0; width: 640px; clip-path: {clip};
          background: url("{image.as_uri()}") center 30% / cover no-repeat; }}
  .copy {{ position: absolute; inset-block: 64px; inset-inline-start: 72px; width: 600px; display: flex; flex-direction: column; justify-content: space-between; }}
  .mark {{ width: 230px; direction: ltr; }} .mark svg {{ display: block; width: 100%; height: auto; }}
  h1 {{ margin: 0; text-wrap: balance; font: 400 {'60px/1.35' if rtl else '66px/1.05'} {display}; color: #FBF8F4; letter-spacing: {'normal' if rtl else '-0.01em'}; }}
  p {{ margin: 0; font: 400 24px/1.5 {text}; color: #E9C4C0; }}
  p + p {{ margin-block-start: 4px; }}
  .note {{ position: absolute; inset-block-end: 24px; inset-inline-end: 28px; padding: 6px 10px; font: 400 18px/1 {text}; color: #FBF8F4; background: rgb(42 15 22 / 0.72); }}
  .rule {{ height: 1px; background: #B5475A; margin-block: 28px 20px; width: 240px; }}
</style>
<div class="img"></div><span class="note">{'صورة تنسيقية' if rtl else 'Styled image'}</span>
<div class="copy"><div class="mark">{wordmark}</div><div><h1>{html.escape(title)}</h1><div class="rule"></div>{body}</div></div>
</html>'''


def shoot(page, out):
    with tempfile.TemporaryDirectory() as tmp:
        src = pathlib.Path(tmp) / 'card.html'
        png = pathlib.Path(tmp) / 'card.png'
        src.write_text(page, encoding='utf-8')
        subprocess.run([CHROME, '--headless=new', '--disable-gpu', '--hide-scrollbars', '--allow-file-access-from-files',
                        '--window-size=1200,630', '--virtual-time-budget=8000', f'--screenshot={png}', src.as_uri()],
                       check=True, capture_output=True, timeout=120)
        Image.open(png).convert('RGB').resize((1200, 630)).save(out, 'JPEG', quality=86, optimize=True, progressive=True)


def t(key):
    return ar.get(key, key)


def strip_isolates(s):
    return s.replace('\u2068', '').replace('\u2069', '')


if __name__ == '__main__':
    if not CHROME:
        raise SystemExit('Chrome or Edge is needed to draw the cards.')
    OUT.mkdir(parents=True, exist_ok=True)
    hero = big('img/piece-corset-scene-600.webp')
    shoot(card('en', 'Every piece is one of one.', [[('Lingerie, sleepwear and homewear from well-known labels, described as they are.', False)]], hero), OUT / 'site-en.jpg')
    shoot(card('ar', 'كل قطعة هنا… واحدة لا تتكرر', [[('لانجري وملابس نوم وبيت من دور معروفة، موصوفة كما هي.', False)]], hero), OUT / 'site-ar.jpg')
    for p in catalogue['products']:
        image = big(p['images']['front']['src'])
        size = p['size'] + (f" ({p['size_note']})" if p.get('size_note') else '')
        has_price = p.get('price') is not None
        price = f"EGP {p['price']:,}" if has_price else 'Price not set'
        shoot(card('en', f"{p['name']}, {p['colour'].lower()}",
                   [[(p['brand'], False)], [(f"Size {size} · {price}", False)]], image), OUT / f"{p['slug']}-en.jpg")
        a = p.get('ar', {})
        brand = [(a['brand'], False)] if a.get('brand') else [(p['brand'], True)]
        price_ar = [(f"{p['price']:,}", True), (' ' + t('EGP :price').replace(':price', '').strip(), False)] if has_price else [(t('Price not set'), False)]
        shoot(card('ar', strip_isolates(f"{a.get('name', p['name'])}، {a.get('colour', p['colour'])}"),
                   [brand, [(t('Size') + ' ', False), (size, True), (' · ', False)] + price_ar], image), OUT / f"{p['slug']}-ar.jpg")
        print('ok', p['slug'])
    print('done', OUT)
