# Measures a red garment in a photo: its typical colour (median of the red pixels, with hue) and its
# waist curve (narrowest width in the middle of the body divided by the widths at the top and hem bands).
# usage: python -I garment-measure.py image [image ...]
import sys, colorsys
import numpy as np
from PIL import Image

def measure(path):
    a = np.asarray(Image.open(path).convert('RGB').resize((600, 0) if False else Image.open(path).size)).astype(np.float32) / 255
    r, g, b = a[..., 0], a[..., 1], a[..., 2]
    mx, mn = a.max(2), a.min(2)
    sat = (mx - mn) / np.maximum(mx, 1e-3)
    red = (r == mx) & (sat > 0.45) & (r > 0.35) & (g < 0.6 * r + 0.08)
    px = a[red]
    med = np.median(px, axis=0)
    h, s, v = colorsys.rgb_to_hsv(*med)
    rows = red.sum(1)
    ys = np.where(rows > rows.max() * 0.25)[0]
    top, bot = ys.min(), ys.max()
    span = bot - top
    widths = []
    for y in range(top, bot + 1):
        xs = np.where(red[y])[0]
        widths.append(xs.max() - xs.min() if len(xs) > 5 else 0)
    widths = np.array(widths, dtype=np.float32)
    top_w = np.percentile(widths[: max(3, span // 12)], 75)
    hem_w = np.percentile(widths[int(span * 0.82): int(span * 0.92)], 50)
    mid = widths[int(span * 0.3): int(span * 0.7)]
    waist = mid.min()
    hexc = '#%02X%02X%02X' % tuple(int(c * 255) for c in med)
    return hexc, round(h * 360) % 360, round(s, 2), round(waist / top_w, 2), round(waist / hem_w, 2)

for p in sys.argv[1:]:
    hexc, hue, s, wt, wh = measure(p)
    print(f'{p:28s} colour {hexc}  hue {hue:3d}  sat {s}  waist/top {wt}  waist/hem {wh}')
