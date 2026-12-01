# usage: process.py piece.png room.png outdir workdir
import sys, os
import numpy as np
from PIL import Image, ImageFilter
piece_p, room_p, out, work = sys.argv[1:5]

# ---------- room: grade toward the brand ramp (deep -> burgundy -> rose -> blush), keep 25% of the photo's own colour
rm = np.asarray(Image.open(room_p).convert('RGB')).astype(np.float32)
L = (0.299 * rm[..., 0] + 0.587 * rm[..., 1] + 0.114 * rm[..., 2]) * 0.78
stops = np.array([0, 24, 43.5, 106, 207, 255], np.float32)
cols = np.array([[6, 2, 4], [42, 15, 22], [92, 20, 38], [181, 71, 90], [233, 196, 192], [251, 248, 244]], np.float32)
gm = np.stack([np.interp(L, stops, cols[:, i]) for i in range(3)], -1)
room = np.clip(gm * 0.75 + rm * 0.78 * 0.25, 0, 255).astype(np.uint8)
room_im = Image.fromarray(room)
for w in (1920, 1280, 800):
    h = round(w * room_im.size[1] / room_im.size[0])
    r = room_im.resize((w, h), Image.LANCZOS)
    p = os.path.join(out, 'room-%d.webp' % w); r.save(p, 'WEBP', quality=86, method=6)
    print(p, r.size, os.path.getsize(p))
room_im.resize((1400, 781), Image.LANCZOS).save(os.path.join(work, 'room-graded-prev.jpg'), quality=88)

# ---------- piece: cut the robe, hanger and rail out of the dark backdrop
im = Image.open(piece_p).convert('RGB'); W, H = im.size
a = np.asarray(im).astype(np.float32)
Lp = 0.299 * a[..., 0] + 0.587 * a[..., 1] + 0.114 * a[..., 2]
# rail rows: bright band near the top, measured on the lit left part
prof = Lp[int(.02 * H):int(.10 * H), int(.04 * W):int(.16 * W)].mean(1)
rows = np.where(prof > (prof.min() + prof.max()) / 2)[0] + int(.02 * H)
y0, y1 = int(rows.min()), int(rows.max())
print('rail rows', y0, y1, 'of', H)
m = Image.fromarray(((Lp > 70) * 255).astype(np.uint8))
m = m.filter(ImageFilter.MaxFilter(5)).filter(ImageFilter.MinFilter(5))   # close pinholes
m = m.filter(ImageFilter.MinFilter(5))                                    # pull the edge 2px inside the fabric
mm = np.asarray(m).copy()
mm[y0 + 1:y1, :] = 255                                                    # the rail stays whole, lit or not
alpha = Image.fromarray(mm).filter(ImageFilter.GaussianBlur(1.4))
alpha.save(os.path.join(work, 'alpha-full.png'))
rgba = im.copy(); rgba.putalpha(alpha)
def scaled(w):
    h = round(w * H / W)
    return rgba.convert('RGBa').resize((w, h), Image.LANCZOS).convert('RGBA')
for w in (600, 360):
    r = scaled(w); p = os.path.join(out, 'piece-robe-%d.webp' % w); r.save(p, 'WEBP', quality=84, method=6)
    print(p, r.size, os.path.getsize(p))

# ---------- checks for my eyes: robe over the lit part of the wall, and zooms on hook and edges
bg = room_im.resize((1920, 1072), Image.LANCZOS).crop((1150, 250, 1150 + 640, 250 + 800)).convert('RGBA')
r = scaled(520); bg.alpha_composite(r, (60, 40)); bg.convert('RGB').save(os.path.join(work, 'comp.jpg'), quality=90)
z = Image.new('RGB', (1200, 600), (150, 90, 100))
hook = rgba.crop((int(.36 * W), 0, int(.64 * W), int(.14 * H))).resize((600, 400), Image.LANCZOS)
z.paste(hook, (0, 0), hook)
edge = rgba.crop((int(.2 * W), int(.52 * H), int(.42 * W), int(.66 * H))).resize((600, 510), Image.LANCZOS)
z.paste(edge, (600, 0), edge)
z.save(os.path.join(work, 'zoom.jpg'), quality=90)
