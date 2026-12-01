# The Red Desire, 15 s, 24 fps, vertical 9:16 (default) or wide 16:9 for the website (argument 16x9). Builds every frame from the approved stills and the satin clip,
# then encodes with the music. Run from img/src/laperla/film:  python -I ../../../../build/film-laperla.py [16x9]
# Only the opening satin shot is generated video; the reveal, details and turn are camera moves over the
# three approved stills (front, side, back), so the garment never changes between shots.
import os, subprocess, shutil, sys
import numpy as np
from PIL import Image

WIDE = len(sys.argv) > 1 and sys.argv[1] == '16x9'
FPS, DUR = 24, 15.0
W, H = (1920, 1080) if WIDE else (1080, 1920)
OUT = 'frames'
shutil.rmtree(OUT, ignore_errors=True); shutil.rmtree('satin', ignore_errors=True); os.makedirs(OUT); os.makedirs('satin')

front = Image.open('../test-frame-4k.png').convert('RGB')
side = Image.open('../side-4k.png').convert('RGB')
back = Image.open('../back-4k.png').convert('RGB')
endcard = Image.open('../endcard-16x9.png' if WIDE else '../endcard-9x16.png').convert('RGB')

# satin: 2.5 s from 1.0 s into the clip, graded toward the brand's burgundy shadows
subprocess.run(['ffmpeg', '-v', 'error', '-y', '-ss', '1.0', '-t', '2.6', '-i', 's1-satin.mp4', '-vf', f'fps={FPS},crop=1080:608:0:752,scale={W}:{H}' if WIDE else f'fps={FPS},scale={W}:{H}', 'satin/%03d.png'], check=True)
satin = sorted(os.listdir('satin'))

def grade_satin(img):
    a = np.asarray(img).astype(np.float32)
    lum = a.mean(axis=2, keepdims=True) / 255
    dark = (1 - lum) ** 2
    a = a * np.array([1.02, 0.9, 0.93]) + dark * np.array([26, 2, 9])     # lift shadows into deep burgundy
    return Image.fromarray(np.clip(a, 0, 255).astype(np.uint8))

def ease(x):
    x = min(1, max(0, x)); return x * x * (3 - 2 * x)

def view(img, cx, cy, w):
    """1080x1920 window of a still, centred on (cx, cy), w source pixels wide."""
    h = w * H / W
    return img.resize((W, H), Image.LANCZOS, box=(cx - w / 2, cy - h / 2, cx + w / 2, cy + h / 2))

def mix(a, b, k):
    return Image.blend(a, b, ease(k))

def fold_wipe(a, b, k):
    """Brand transition: the next shot slides in along the 22 degree fold line, with a soft edge."""
    pos = -300 + ease(k) * (W * np.cos(np.radians(22)) + H * np.sin(np.radians(22)) + 600)
    m = np.clip((pos - fold) / 80 + 0.5, 0, 1)[..., None]
    return Image.fromarray((np.asarray(a) * (1 - m) + np.asarray(b) * m).astype(np.uint8))

def bright(img, k):
    return Image.fromarray(np.clip(np.asarray(img).astype(np.float32) * k, 0, 255).astype(np.uint8))

# a soft blush band at the brand's 22 degree fold angle, swept across for the light moves
yy, xx = np.mgrid[0:H, 0:W].astype(np.float32)
fold = xx * np.cos(np.radians(22)) + yy * np.sin(np.radians(22))
def sweep(img, k, strength=0.22):
    pos = -400 + k * (W + 1400)
    band = np.exp(-((fold - pos) / 140) ** 2)[..., None] * strength
    a = np.asarray(img).astype(np.float32)
    a = a + (np.array([233, 196, 192]) - a) * band
    return Image.fromarray(np.clip(a, 0, 255).astype(np.uint8))

FULL = 3072                       # full-width window of a 4K still
macros = [  # (still, cx, cy, width): mesh, top band and bow, panels, ruffles in profile, lace-up
    (front, 1500, 2800, 760), (front, 1250, 2330, 560), (front, 1520, 2660, 980),
    (side, 1250, 2860, 760), (back, 1330, 2420, 560)]
if WIDE:   # same details, framed for a wide screen
    macros = [(front, 1500, 2820, 1150), (front, 1350, 2300, 1000), (front, 1560, 2760, 1500),
              (side, 1300, 2900, 1150), (back, 1400, 2520, 1000)]
VIEW_W = 2900 if WIDE else 2500

def frame(t):
    if t < 2.5:                                            # 01 the mystery: satin in the beam
        img = grade_satin(Image.open('satin/' + satin[min(len(satin) - 1, int(t * FPS))]).convert('RGB'))
        img = bright(img, ease(t / 0.6))
        if t > 2.2:                                        # dissolve into the dark room
            k = (t - 2.2) / 0.3
            img = mix(img, bright(view(front, 1536, 2752, FULL), 0.12), k)
        return img
    if t < 5.5:                                            # 02 the reveal: light comes up, slow dolly in
        k = (t - 2.5) / 3.0
        img = view(front, 1536, 2752 + 60 * ease(k), FULL / (1 + 0.12 * ease(k)))
        return bright(img, 0.12 + 0.88 * ease((t - 2.6) / 1.6))
    if t < 9.0:                                            # 03 the details: five macros, 0.7 s each
        i, local = int((t - 5.5) / 0.7), (t - 5.5) % 0.7
        i = min(i, 4)
        s, cx, cy, w = macros[i]
        img = view(s, cx, cy, w / (1 + 0.05 * local / 0.7))
        if local < 0.16 and i > 0:
            ps, pcx, pcy, pw = macros[i - 1]
            img = fold_wipe(view(ps, pcx, pcy, pw / 1.05), img, local / 0.16)
        return img
    if t < 12.0:                                           # 04 the signature: front, side, back
        k = (t - 9.0) / 3.0
        drift = 70 * (k - 0.5)
        shots = [view(front, 1536 + drift, 2780, VIEW_W), view(side, 1536 + drift, 2780, VIEW_W), view(back, 1536 + drift, 2780, VIEW_W)]
        j = min(2, int((t - 9.0) / 1.0)); local = (t - 9.0) - j
        img = shots[j]
        if local > 0.62 and j < 2:
            img = fold_wipe(img, shots[j + 1], (local - 0.62) / 0.38)
        return sweep(img, k, 0.16)
    k = (t - 12.0) / 3.0                                   # 05 the final frame: Pliette end card
    base = view(front, 1536, 2752, FULL)
    img = mix(base, endcard, (t - 12.0) / 0.6)
    img = img.resize((W, H), Image.LANCZOS, box=(W * 0.015 * k, H * 0.015 * k, W * (1 - 0.015 * k), H * (1 - 0.015 * k)))
    if 13.0 < t < 14.2:
        img = sweep(img, (t - 13.0) / 1.2, 0.2)
    if t > 14.5:
        img = bright(img, 1 - ease((t - 14.5) / 0.5))
    return img

NAME = 'the-red-desire-16x9.mp4' if WIDE else 'the-red-desire-9x16.mp4'
n = int(DUR * FPS)
for f in range(n):
    frame(f / FPS).save(f'{OUT}/{f:04d}.jpg', quality=92)
print('frames', n)

subprocess.run(['ffmpeg', '-v', 'error', '-y', '-framerate', str(FPS), '-i', f'{OUT}/%04d.jpg', '-i', 'music.mp3',
                '-c:v', 'libx264', '-preset', 'slow', '-crf', '17', '-pix_fmt', 'yuv420p', '-profile:v', 'high',
                '-c:a', 'aac', '-b:a', '192k', '-af', 'afade=t=in:d=0.3,afade=t=out:st=14.0:d=1.0', '-t', str(DUR),
                '-movflags', '+faststart', NAME], check=True)
print('ok', NAME)
