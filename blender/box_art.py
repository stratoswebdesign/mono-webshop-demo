"""
A doboz textúrái a címkerajzból – semmi kitalált vagy újragépelt felirat.

  python3 blender/box_art.py

Kimenet (blender/textures):
  box-classic-color.png, box-sleep-color.png   a doboz négy oldala kiterítve (elöl, jobb, hát, bal)
  box-height.png                               a dobozon körbefutó dombornyomott vonal magasságtérképe

A doboz előlapja „ugyanaz a rend, mint a címkén, nagyobban”: a feliratokat ezért a meglévő
címkerajzból (label-*-color.png) emeljük át.
"""
import os
import random

import numpy as np
from PIL import Image, ImageDraw, ImageFilter

HERE = os.path.dirname(os.path.abspath(__file__))
TEX = os.path.join(HERE, "textures")

# A doboz méretei (mm) a 114 mm magas üveghez – egyezik a mono/box.py-val
BOX_W, BOX_D, BOX_H = 52.0, 40.0, 118.0
PX = 24                      # képpont / mm
PERIM = 2 * (BOX_W + BOX_D)

# A címke mérete: 91,8 × 45,9 mm, a rajz 4096 × 2048 képpont
LABEL_W_MM = 91.8
PAPER = {"classic": (0xEB, 0xE3, 0xD3), "sleep": (0x1F, 0x3B, 0x30)}
INK = {"classic": (0x26, 0x22, 0x1E), "sleep": (0xEF, 0xE6, 0xD3)}

# A vonal (src/lib/motif.ts pontsora)
MOTIF = [
    (0, 335), (34, 327), (70, 338), (104, 322), (140, 331), (168, 312),
    (189, 298), (199, 262), (211, 229), (232, 214), (251, 233), (246, 263), (262, 283), (286, 291),
    (320, 278), (351, 293), (386, 270), (421, 283), (455, 262),
    (477, 240), (484, 197), (500, 161), (523, 150), (539, 173), (530, 207), (548, 233),
    (574, 223), (591, 181), (584, 141), (603, 105), (598, 65), (617, 29), (641, 15),
    (663, 35), (660, 73), (677, 105), (668, 143), (689, 177), (684, 215), (705, 245),
    (731, 263), (752, 248), (770, 214), (787, 182), (809, 176), (823, 201), (816, 233), (837, 263),
    (871, 281), (906, 272), (941, 291), (975, 284), (1000, 297),
]
MOTIF_W = 1000.0
BASE_Y = 335.0


def tail(x0, x1, y0, y1, seed):
    """Alacsony, szabálytalan folytatás a motívum két oldalán: a vonal körbefut a dobozon."""
    rng = random.Random(seed)
    pts, x = [], x0
    while True:
        x += rng.uniform(30, 62)
        if x >= x1 - 25:
            break
        pts.append((x, rng.uniform(318, 341)))
    return [(x0, y0)] + pts + [(x1, y1)]


def catmull(points, per=14):
    out = []
    for i in range(len(points) - 1):
        p0 = points[i - 1] if i else points[i]
        p1, p2 = points[i], points[i + 1]
        p3 = points[i + 2] if i + 2 < len(points) else p2
        for k in range(per):
            t = k / per
            t2, t3 = t * t, t * t * t
            out.append(tuple(
                0.5 * ((2 * p1[a]) + (-p0[a] + p2[a]) * t + (2 * p0[a] - 5 * p1[a] + 4 * p2[a] - p3[a]) * t2
                       + (-p0[a] + 3 * p1[a] - 3 * p2[a] + p3[a]) * t3) for a in (0, 1)))
    out.append(points[-1])
    return out


def ridge(size, polyline, width_px, blur_px):
    """Lekerekített gerinc a vonal mentén: vastag vonal + elmosás, 0..1 magasság."""
    big = Image.new("L", size, 0)
    draw = ImageDraw.Draw(big)
    draw.line(polyline, fill=255, width=max(1, int(round(width_px))), joint="curve")
    r = width_px / 2
    for x, y in (polyline[0], polyline[-1]):
        draw.ellipse((x - r, y - r, x + r, y + r), fill=255)
    big = big.filter(ImageFilter.GaussianBlur(blur_px))
    arr = np.asarray(big).astype(np.float32) / 255.0
    arr = arr / max(arr.max(), 1e-6)
    return np.clip(arr, 0, 1) ** 0.85


def label_ink(variant):
    """A címkerajz festékfedettsége (0..1) – a papírszíntől mért távolságból."""
    img = np.asarray(Image.open(os.path.join(TEX, f"label-{variant}-color.png")).convert("RGB")).astype(np.float32)
    paper = np.array(PAPER[variant], np.float32)
    ink = np.array(INK[variant], np.float32)
    axis = ink - paper
    cover = ((img - paper) @ axis) / float(axis @ axis)
    return np.clip(cover, 0, 1)


def bbox(mask, y0, y1, thresh=0.35):
    sub = mask[y0:y1] > thresh
    ys = np.where(sub.any(axis=1))[0]
    xs = np.where(sub.any(axis=0))[0]
    return xs[0], y0 + ys[0], xs[-1] + 1, y0 + ys[-1] + 1


def box_color(variant):
    cover = label_ink(variant)
    h_px, w_px = cover.shape
    label_px = w_px / LABEL_W_MM                       # képpont / mm a címkén
    # Felső szövegblokk (mono / termék / megnevezés) és a „30 ml” – a címke saját elrendezéséből
    top = bbox(cover, 0, int(26.0 * label_px))
    logo = bbox(cover, 0, int(11.5 * label_px))
    vol = bbox(cover, int(38.0 * label_px), h_px)

    logo_w_mm = (logo[2] - logo[0]) / label_px
    scale = 35.8 / logo_w_mm                           # a dobozon a logó 35,8 mm széles
    margin_mm = 5.3
    logo_base_mm = 0.279 * BOX_H                       # a logó alapvonala az előlap tetejétől
    vol_base_mm = 0.905 * BOX_H

    canvas = Image.new("RGB", (int(PERIM * PX), int(BOX_H * PX)), PAPER[variant])
    alpha = Image.new("L", canvas.size, 0)

    def place(box, x_mm):
        x0, y0, x1, y1 = box
        pad = 6
        crop = Image.fromarray((cover[y0 - pad:y1 + pad, x0 - pad:x1 + pad] * 255).astype(np.uint8))
        k = scale * PX / label_px
        crop = crop.resize((max(1, round(crop.width * k)), max(1, round(crop.height * k))), Image.LANCZOS)
        return crop, int(round(x_mm * PX - pad * k)), k

    # A felső blokk a logó alapvonalához igazítva (a logó alja = alapvonal)
    crop, x, k = place(top, margin_mm)
    logo_bottom_in_crop = (logo[3] - top[1] + 6) * k
    alpha.paste(crop, (x, int(round(logo_base_mm * PX - logo_bottom_in_crop))))
    crop, x, k = place(vol, margin_mm)
    alpha.paste(crop, (x, int(round(vol_base_mm * PX - crop.height + 6 * k))))

    ink = Image.new("RGB", canvas.size, INK[variant])
    canvas = Image.composite(ink, canvas, alpha)
    path = os.path.join(TEX, f"box-{variant}-color.png")
    canvas.save(path, optimize=True)
    print("mentve:", os.path.relpath(path, HERE), canvas.size, f"logó {logo_w_mm:.1f} mm → ×{scale:.2f}")


def box_height():
    unit = BOX_W / MOTIF_W * PX                        # a motívum = az előlap szélessége
    perim_units = PERIM * PX / unit
    base_px = 0.79 * BOX_H * PX                        # a vonal alapja az előlap 79%-ánál
    right = tail(MOTIF_W, MOTIF_W + 600, MOTIF[-1][1], 329, seed=11)
    mid = tail(MOTIF_W + 600, perim_units - 600, 329, 322, seed=23)
    left = tail(perim_units - 600, perim_units, 322, MOTIF[0][1], seed=5)
    pts = MOTIF + right[1:] + mid[1:] + left[1:]
    line = [(x * unit, base_px + (y - BASE_Y) * unit) for x, y in catmull(pts)]
    arr = ridge((int(PERIM * PX), int(BOX_H * PX)), line, width_px=0.95 * PX, blur_px=0.2 * PX)
    path = os.path.join(TEX, "box-height.png")
    Image.fromarray((np.clip(arr, 0, 1) * 65535).astype(np.uint16)).save(path)
    print("mentve:", os.path.relpath(path, HERE), arr.shape[::-1])


if __name__ == "__main__":
    for v in ("classic", "sleep"):
        box_color(v)
    box_height()
