# usage: corset.py photo.webp outdir workdir [name]   (name defaults to piece-corset)
# Cuts the garment out of a product photo taken on a white form against a grey curtain.
# Kept: anything clearly red (satin, lace over lining, pink mesh) and the dark lace close to it.
# Dropped: the curtain and the white form, so the piece hangs alone in the case.
import sys, os
import numpy as np
from PIL import Image, ImageFilter
src, out, work = sys.argv[1:4]
name = sys.argv[4] if len(sys.argv) > 4 else 'piece-corset'
im = Image.open(src).convert('RGB'); W, H = im.size
a = np.asarray(im).astype(np.float32) / 255

def lab(rgb):
    c = np.where(rgb > 0.04045, ((rgb + 0.055) / 1.055) ** 2.4, rgb / 12.92)
    X = (0.4124 * c[..., 0] + 0.3576 * c[..., 1] + 0.1805 * c[..., 2]) / 0.95047
    Y = 0.2126 * c[..., 0] + 0.7152 * c[..., 1] + 0.0722 * c[..., 2]
    Z = (0.0193 * c[..., 0] + 0.1192 * c[..., 1] + 0.9505 * c[..., 2]) / 1.08883
    f = lambda t: np.where(t > 0.008856, np.cbrt(t), 7.787 * t + 16 / 116)
    return 116 * f(Y) - 16, 500 * (f(X) - f(Y)), 200 * (f(Y) - f(Z))
L, A, B = lab(a)
ss = lambda x, lo, hi: np.clip((x - lo) / (hi - lo), 0, 1) ** 2 * (3 - 2 * np.clip((x - lo) / (hi - lo), 0, 1))
img = lambda m: Image.fromarray((np.clip(m, 0, 1) * 255).astype(np.uint8))
arr = lambda i: np.asarray(i).astype(np.float32) / 255

red = ss(A, float(os.environ.get('A0', 10)), float(os.environ.get('A1', 17)))            # clearly red or pink
core = arr(img(red > 0.5).filter(ImageFilter.MedianFilter(5)))                           # solid garment, specks removed
near = arr(img(core).filter(ImageFilter.MaxFilter(int(os.environ.get('NEAR', 21)))))     # a band around it for the lace edge
bgL = arr(img(L / 100).filter(ImageFilter.MaxFilter(15)).filter(ImageFilter.GaussianBlur(6))) * 100   # local paper-white level
dark = ss((bgL - L) / np.maximum(bgL - 18, 1), 0.42, 0.8) * near                         # dark threads against a lighter ground
dark = dark * ss(A - 0.5 * B, 0.5, 3.0)
if os.environ.get('DARK', '1') == '0':   # pieces with no dark lace: keep only the red, so shadows on the form never come along
    dark = dark * 0                                                   # the lace is red-black; brown cast shadows on the form are not
alpha = np.maximum(red * arr(img(core).filter(ImageFilter.MaxFilter(5))), dark)
alpha = arr(img(alpha).filter(ImageFilter.MaxFilter(3)).filter(ImageFilter.MinFilter(3)))  # close glitter pinholes
alpha = arr(img(alpha).filter(ImageFilter.GaussianBlur(0.6)))

# edge colour: semi-transparent pixels take the colour of the solid garment next to them, not of the form behind
solid = (alpha > 0.9).astype(np.float32)
num = np.stack([arr(img(a[..., i] * solid).filter(ImageFilter.GaussianBlur(3))) for i in range(3)], -1)
den = arr(img(solid).filter(ImageFilter.GaussianBlur(3)))[..., None]
fg = np.where(den > 0.02, num / np.maximum(den, 1e-3), a)
k = alpha[..., None]
rgb = np.where(k > 0.9, a, fg)
rgba = Image.fromarray((np.dstack([np.clip(rgb, 0, 1), alpha]) * 255).astype(np.uint8), 'RGBA')
rgba.save(os.path.join(work, name + '-cut.png'))
ys, xs = np.where(alpha > 0.5); box = (xs.min(), ys.min(), xs.max() + 1, ys.max() + 1)
print('bbox', box, 'of', (W, H))

# check sheet: cut-out over the room's lit wall colour, and over mid grey to expose halos
cut = rgba.crop(box)
sheet = Image.new('RGB', (cut.size[0] * 2 + 60, cut.size[1] + 40), (146, 61, 74))
sheet.paste((110, 110, 110), (cut.size[0] + 40, 0, sheet.size[0], sheet.size[1]))
sheet.paste(cut, (20, 20), cut); sheet.paste(cut, (cut.size[0] + 40, 20), cut)
sheet.save(os.path.join(work, name + '-check.jpg'), quality=92)

# web files: the piece centred on a 3:4 canvas (the glass is 3:4.1), about 80% of its height
CW, CH = 600, 804
s = min(0.80 * CH / cut.size[1], 0.74 * CW / cut.size[0])
piece = cut.convert('RGBa').resize((round(cut.size[0] * s), round(cut.size[1] * s)), Image.LANCZOS).convert('RGBA')
canvas = Image.new('RGBA', (CW, CH), (0, 0, 0, 0))
canvas.alpha_composite(piece, ((CW - piece.size[0]) // 2, round(CH * 0.095)))
for w in (600, 360, 200):   # 200 is for the faint floor reflection
    r = canvas if w == CW else canvas.convert('RGBa').resize((w, round(w * CH / CW)), Image.LANCZOS).convert('RGBA')
    p = os.path.join(out, '%s-%d.webp' % (name, w)); r.save(p, 'WEBP', quality=86, method=6)
    print(os.path.basename(p), r.size, os.path.getsize(p), 'scale %.2f' % s)
