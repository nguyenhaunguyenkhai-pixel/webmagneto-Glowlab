#!/usr/bin/env python3
"""Draws the GlowLab logo, favicon and product illustrations (macOS + Google Chrome).

Usage: python3 draw_brand.py <module dir> <theme dir> <scratch dir>
"""
import struct
import subprocess
import sys
from pathlib import Path

CHROME = "/Applications/Google Chrome.app/Contents/MacOS/Google Chrome"
MODULE, THEME, WORK = (Path(a).resolve() for a in sys.argv[1:4])
WORK.mkdir(parents=True, exist_ok=True)

# The mark, traced from the brand's reference image (box 195 0 530 620).
G = ("M515 80C470 75 425 80 380 98C275 142 208 238 208 345C208 495 336 607 490 607"
     "C560 607 628 580 680 538L680 360L588 401L588 558C560 574 528 583 492 583"
     "C384 583 305 482 305 345C305 207 372 105 462 90C478 87 496 85 515 80Z")
BAR = ("M452 378C478 350 500 337 535 336C562 335 578 339 600 338C636 336 664 327 692 308"
       "C676 345 640 374 596 377C552 380 500 377 452 378Z")
STAR = ("M604 0C615 66 643 98 718 106C643 117 613 150 603 220C592 148 566 118 494 106"
        "C568 95 596 66 604 0Z")


def mark(uid, start, end, x=0, y=0, h=40):
    """The mark as a nested <svg>, h pixels high."""
    w = h * 530 / 620
    return (f'<svg x="{x}" y="{y}" width="{w:.1f}" height="{h}" viewBox="195 0 530 620">'
            f'<defs><linearGradient id="{uid}" x1="208" y1="80" x2="680" y2="607" gradientUnits="userSpaceOnUse">'
            f'<stop offset="0" stop-color="{start}"/><stop offset="1" stop-color="{end}"/></linearGradient></defs>'
            f'<path fill="url(#{uid})" d="{G}{BAR}{STAR}"/></svg>')


def svg(w, h, body):
    return f'<svg xmlns="http://www.w3.org/2000/svg" width="{w}" height="{h}" viewBox="0 0 {w} {h}">{body}</svg>\n'


def logo(start, end, text):
    return svg(180, 40, mark("g", start, end, 0, 1, 38) +
               f'<text x="40" y="29" font-family="Georgia, \'Times New Roman\', serif" font-size="25" '
               f'textLength="132" lengthAdjust="spacingAndGlyphs" fill="{text}">GlowLab</text>')


def shoot(source, w, h, target, transparent=False):
    page = WORK / "page.html"
    page.write_text(f'<!doctype html><meta charset="utf-8"><body style="margin:0">{source}</body>', encoding="utf-8")
    png = WORK / "shot.png"
    args = [CHROME, "--headless=new", "--disable-gpu", "--hide-scrollbars", "--force-device-scale-factor=1",
            f"--user-data-dir={WORK / 'chrome'}", f"--window-size={w},{h}", f"--screenshot={png}"]
    if transparent:
        args.append("--default-background-color=00000000")
    subprocess.run(args + [page.as_uri()], check=True, capture_output=True, timeout=60)
    if target.suffix == ".jpg":
        subprocess.run(["sips", "-s", "format", "jpeg", "-s", "formatOptions", "90", str(png), "--out", str(target)],
                       check=True, capture_output=True)
    else:
        target.write_bytes(png.read_bytes())


def brand():
    images = THEME / "web/images"
    (images / "logo.svg").write_text(logo("#c9a0b6", "#8a6079", "#6e4259"))
    (images / "logo-dark.svg").write_text(logo("#f6e3ee", "#c79bb5", "#f4e6ee"))
    # Favicon: the mark in white on a rounded brand square, so it reads on light and dark tab bars.
    icon = svg(64, 64, '<rect width="64" height="64" rx="14" fill="#8a6079"/>' + mark("f", "#ffffff", "#f6e3ee", 8, 4, 56))
    png = WORK / "favicon.png"
    shoot(icon, 64, 64, png, transparent=True)
    data = png.read_bytes()
    # An .ico file may carry a PNG as its only image.
    ico = struct.pack("<HHHBBBBHHII", 0, 1, 1, 64, 64, 0, 0, 1, 32, len(data), 22) + data
    target = THEME / "Magento_Theme/web/favicon.ico"
    target.parent.mkdir(parents=True, exist_ok=True)
    target.write_bytes(ico)


# ---------- product illustrations, on a 1000 x 1000 grid, base line at y=805 ----------

INK = "#6e4259"
BODY = {"pink": "#f6bfcb", "blush": "#fbd9e0", "cream": "#fbead7", "sand": "#ecd8bd",
        "rose": "#edaab8", "plum": "#7a3e4b", "gold": "#d4ab7c", "ivory": "#f6ead6"}


def shade(uid, colour):
    """Cylinder shading: darker edges and one highlight, laid over the base colour."""
    return (f'<linearGradient id="{uid}" x1="0" x2="1" y1="0" y2="0">'
            '<stop offset="0" stop-color="#000" stop-opacity=".07"/><stop offset=".18" stop-color="#fff" stop-opacity=".05"/>'
            '<stop offset=".23" stop-color="#fff" stop-opacity=".45"/><stop offset=".30" stop-color="#fff" stop-opacity=".02"/>'
            '<stop offset=".62" stop-color="#000" stop-opacity=".03"/><stop offset=".85" stop-color="#000" stop-opacity=".17"/>'
            '<stop offset="1" stop-color="#000" stop-opacity=".16"/></linearGradient>')


def part(x, y, w, h, colour, r=10):
    base = f'x="{x}" y="{y}" width="{w}" height="{h}" rx="{r}"'
    return f'<rect {base} fill="{BODY.get(colour, colour)}"/><rect {base} fill="url(#shade)"/>'


def label(cx, cy, name, size=1.0, ink=INK, start="#c9a0b6", end="#8a6079"):
    h = 74 * size
    return (mark(f"m{cx}{cy}", start, end, cx - h * 530 / 620 / 2, cy - h - 30 * size, h) +
            f'<text x="{cx}" y="{cy + 10 * size}" text-anchor="middle" font-family="Georgia, serif" '
            f'font-size="{36 * size}" fill="{ink}">GlowLab</text>' +
            (f'<rect x="{cx - 32 * size}" y="{cy + 27 * size}" width="{64 * size}" height="2" fill="{ink}" opacity=".55"/>' if name else "") +
            f'<text x="{cx}" y="{cy + 55 * size}" text-anchor="middle" font-family="Helvetica Neue, Arial, sans-serif" '
            f'font-size="{16 * size}" letter-spacing="{0.5 * size}" fill="{ink}">{name}</text>')


def dropper(name, colour):
    return (part(469, 155, 62, 110, "blush", 31) + part(440, 250, 120, 100, "gold") +
            part(380, 335, 240, 470, colour, 55) + label(500, 560, name))


def bottle(name, colour):
    return part(458, 200, 84, 75, "ivory") + part(370, 265, 260, 540, colour, 55) + label(500, 515, name)


def tube(name):
    d = "M358 220L642 220L608 745L392 745Z"
    return (f'<path d="{d}" fill="{BODY["cream"]}"/><path d="{d}" fill="url(#shade)"/>' +
            part(415, 735, 170, 70, "gold") + label(500, 450, name, 0.95))


def jar(name):
    return part(285, 415, 430, 130, "gold", 22) + part(300, 540, 400, 265, "blush", 50) + label(500, 690, name, 0.95)


def pump(name):
    return (part(486, 163, 148, 32, "gold", 16) + part(486, 170, 28, 95, "gold", 4) +
            part(445, 250, 110, 55, "gold") + part(365, 295, 270, 510, "cream", 60) + label(500, 535, name))


def perfume(name):
    return (part(443, 200, 114, 130, "gold", 18) + part(463, 320, 74, 50, "ivory", 4) +
            part(315, 360, 370, 445, "rose", 80) + '<circle cx="500" cy="585" r="130" fill="#fdf5ef"/>' +
            label(500, 605, name, 0.9))


def lipstick(colour):
    d = "M446 440L446 270L554 200L554 440Z"
    return (f'<path d="{d}" fill="{colour}"/><path d="{d}" fill="url(#shade)"/>' +
            part(437, 440, 126, 110, "gold", 8) + part(415, 545, 170, 260, "plum", 14) +
            label(500, 680, "", 0.7, "#fdf0f2", "#fdf0f2", "#e8c4d4"))


def compact(colour):
    """Blush compact: an open lid behind a round pan of colour."""
    return (f'<ellipse cx="500" cy="430" rx="190" ry="175" fill="{BODY["plum"]}"/>'
            '<ellipse cx="500" cy="430" rx="155" ry="142" fill="#e9e2e6"/>'
            f'<ellipse cx="500" cy="700" rx="235" ry="105" fill="{BODY["gold"]}"/>'
            f'<ellipse cx="500" cy="682" rx="185" ry="76" fill="{colour}"/>'
            '<ellipse cx="455" cy="660" rx="70" ry="24" fill="#fff" opacity=".28"/>' +
            label(500, 430, "SOFT BLUSH", 0.9))


def mascara(name, body="plum"):
    return (part(452, 185, 96, 300, "gold", 22) + part(437, 480, 126, 325, body, 30) +
            label(500, 650, name, 0.62, "#fdf0f2", "#fdf0f2", "#e8c4d4"))


PRODUCTS = {
    "GL-CLEANSER": tube("SOFT FOAM CLEANSER"),
    "GL-CREAM": jar("BARRIER MOISTURIZER"),
    "GL-LIPSTICK": lipstick("#c0707a"),
    "GL-LIPSTICK-ROSE-NUDE": lipstick("#c0707a"),
    "GL-LIPSTICK-CORAL": lipstick("#ee735f"),
    "GL-LIPSTICK-CLASSIC-RED": lipstick("#b31f31"),
    "GL-LOTION": pump("BODY LOTION"),
    "GL-MASCARA": mascara("DAILY MASCARA"),
    "GL-PERFUME": perfume("BLOOM EAU DE PARFUM"),
    "GL-PERFUME-30ML": perfume("BLOOM EAU DE PARFUM"),
    "GL-PERFUME-50ML": perfume("BLOOM EAU DE PARFUM"),
    "GL-PERFUME-100ML": perfume("BLOOM EAU DE PARFUM"),
    "GL-REMOVER": bottle("CLEANSING WATER", "blush"),
    "GL-SERUM-HA": dropper("HYDRATING SERUM", "cream"),
    "GL-SERUM": dropper("NIACINAMIDE SERUM", "pink"),
    "GL-TONER": bottle("CALMING TONER", "sand"),
    "GL-LOTION-200ML": pump("BODY LOTION 200ML"),
    "GL-LOTION-400ML": pump("BODY LOTION 400ML"),
    "GL-MASCARA-BROWN": mascara("DAILY MASCARA", "#6b4a3a"),
    "GL-BLUSH": compact("#e58f86"),
    "GL-BLUSH-PEACH": compact("#f2a07b"),
    "GL-BLUSH-ROSE": compact("#d9798c"),
    "GL-BLUSH-TERRACOTTA": compact("#bf6650"),
}

# Samples, minis and gifts: the same containers, smaller.
def small(art, factor):
    return f'<g transform="translate(500 805) scale({factor}) translate(-500 -805)">{art}</g>'


PRODUCTS.update({
    "GL-SAMPLE-TONER": small(bottle("TONER 10ML", "sand"), 0.55),
    "GL-SAMPLE-SERUM": small(dropper("SERUM 5ML", "cream"), 0.55),
    "GL-SAMPLE-CREAM": small(jar("CREAM 5ML"), 0.55),
    "GL-GIFT-CLEANSER": small(tube("CLEANSER 30ML"), 0.7),
    "GL-GIFT-LOTION": small(pump("LOTION 50ML"), 0.7),
    "GL-MINI-CLEANSER": small(tube("CLEANSER 30ML"), 0.7),
    "GL-MINI-LOTION": small(pump("LOTION 50ML"), 0.7),
})

# Products that now use photographs: never draw over them.
PHOTOS = {"GL-SERUM", "GL-MASCARA", "GL-MASCARA-BLACK", "GL-CLEANSER", "GL-CREAM", "GL-LOTION", "GL-LOTION-200ML",
          "GL-LOTION-400ML", "GL-PERFUME", "GL-PERFUME-30ML", "GL-PERFUME-50ML", "GL-PERFUME-100ML", "GL-BLUSH"}
# Sets are drawn as their items standing together.
SETS = {
    "GL-COMBO-CLEAN": ["GL-REMOVER", "GL-CLEANSER", "GL-TONER"],
    "GL-COMBO-HYDRATE": ["GL-SERUM-HA", "GL-CREAM"],
    "GL-COMBO-MAKEUP": ["GL-MASCARA", "GL-LIPSTICK-CORAL"],
    "combo-duong-lao": ["GL-REMOVER", "GL-LIPSTICK-ROSE-NUDE"],
}


def stage(content, w, h, view, top, bottom, plate=True):
    defs = (f'<defs>{shade("shade", None)}<linearGradient id="bg" x1="0" y1="0" x2="0" y2="1">'
            f'<stop offset="0" stop-color="{top}"/><stop offset="1" stop-color="{bottom}"/></linearGradient>'
            '<filter id="blur" x="-50%" y="-100%" width="200%" height="300%"><feGaussianBlur stdDeviation="9"/></filter></defs>')
    floor = ('<ellipse cx="500" cy="815" rx="380" ry="70" fill="#fcf5ee" stroke="#cbbdb3" stroke-width="5"/>'
             if plate else "")
    return (f'<svg xmlns="http://www.w3.org/2000/svg" width="{w}" height="{h}" viewBox="{view}" style="display:block">{defs}'
            f'<rect x="-500" y="-500" width="2000" height="2000" fill="url(#bg)"/>{floor}{content}</svg>')


def shadow(cx, rx):
    return f'<ellipse cx="{cx}" cy="806" rx="{rx}" ry="20" fill="#8d6e63" opacity=".28" filter="url(#blur)"/>'


def group_art(skus):
    step = 700 / len(skus)
    return "".join(
        shadow(150 + step * (i + 0.5), 100) +
        f'<g transform="translate({150 + step * (i + 0.5)} 805) scale(0.72) translate(-500 -805)">{PRODUCTS[sku]}</g>'
        for i, sku in enumerate(skus))


def products(only=None):
    out = MODULE / "media/products"
    for name, skus in SETS.items():
        if only is None or name in only:
            # The user's own set is attached by hand, so it stays out of the command's folder.
            folder = out if name.startswith("GL-") else WORK
            shoot(stage(group_art(skus), 1000, 1000, "0 0 1000 1000", "#f9f0ee", "#f1e2d2"),
                  1000, 1000, folder / f"{name}.jpg")
    for sku, art in PRODUCTS.items():
        if sku in PHOTOS or (only is not None and sku not in only):
            continue
        shoot(stage(shadow(500, 160) + art, 1000, 1000, "0 0 1000 1000", "#f9f0ee", "#f1e2d2"),
              1000, 1000, out / f"{sku}.jpg")


# ---------- Tet pictures: gift boxes and the home page cover ----------

RED, DARK_RED, GOLD, GOLD_LIGHT = "#b3202e", "#8e1822", "#d9a93b", "#f3d98b"
TET_BOXES = {
    "GL-TET-CLEAN": ["GL-REMOVER", "GL-CLEANSER", "GL-TONER"],
    "GL-TET-HYDRATE": ["GL-SERUM-HA", "GL-CREAM"],
    "GL-TET-MAKEUP": ["GL-MASCARA", "GL-LIPSTICK-CORAL"],
}


def ribbon_bow(cx, cy, scale=1.0):
    """A gold bow: two loops and a knot."""
    return (f'<g transform="translate({cx} {cy}) scale({scale})">'
            f'<path d="M0 0C-70-90-190-80-160 0C-140 50-50 30 0 0Z" fill="{GOLD}"/>'
            f'<path d="M0 0C70-90 190-80 160 0C140 50 50 30 0 0Z" fill="{GOLD}"/>'
            f'<path d="M0 0C-60-60-140-50-120 0C-105 30-45 20 0 0Z" fill="{GOLD_LIGHT}" opacity=".55"/>'
            f'<circle cx="0" cy="2" r="24" fill="{GOLD_LIGHT}"/></g>')


def gift_box(x, y, w, h, label=True):
    """A red box with a lid, a gold ribbon and, optionally, the GlowLab label."""
    lid = h * 0.2
    body = (f'<rect x="{x}" y="{y + lid * .9}" width="{w}" height="{h - lid * .9}" rx="14" fill="{RED}"/>'
            f'<rect x="{x}" y="{y + lid * .9}" width="{w}" height="{h - lid * .9}" rx="14" fill="url(#shade)"/>'
            f'<rect x="{x - w * .04}" y="{y}" width="{w * 1.08}" height="{lid}" rx="12" fill="{DARK_RED}"/>'
            f'<rect x="{x + w / 2 - w * .06}" y="{y}" width="{w * .12}" height="{h}" fill="{GOLD}"/>'
            f'<rect x="{x - w * .04}" y="{y + lid * .45}" width="{w * 1.08}" height="{lid * .12}" fill="{GOLD}" opacity=".7"/>')
    if label:
        body += (f'<text x="{x + w * .27}" y="{y + h * .62}" text-anchor="middle" font-family="Georgia, serif" '
                 f'font-size="{w * .075}" fill="{GOLD_LIGHT}">GlowLab</text>'
                 f'<text x="{x + w * .27}" y="{y + h * .72}" text-anchor="middle" font-family="Georgia, serif" '
                 f'font-size="{w * .05}" letter-spacing="3" fill="{GOLD_LIGHT}">TẾT 2027</text>')
    return body + ribbon_bow(x + w / 2, y + 6, w / 520)


def tet_box_art(skus):
    """Products standing behind a red gift box, so they look packed."""
    step = 700 / len(skus)
    items = "".join(
        f'<g transform="translate({150 + step * (i + 0.5)} 790) scale(0.78) translate(-500 -805)">{PRODUCTS[sku]}</g>'
        for i, sku in enumerate(skus))
    return items + gift_box(170, 560, 660, 270)


def lantern(cx, cy, r):
    return (f'<line x1="{cx}" y1="0" x2="{cx}" y2="{cy - r}" stroke="{GOLD}" stroke-width="4"/>'
            f'<rect x="{cx - r * .32}" y="{cy - r - 14}" width="{r * .64}" height="18" rx="5" fill="{GOLD}"/>'
            f'<ellipse cx="{cx}" cy="{cy}" rx="{r}" ry="{r * .86}" fill="{RED}"/>'
            f'<ellipse cx="{cx}" cy="{cy}" rx="{r}" ry="{r * .86}" fill="url(#shade)"/>'
            f'<ellipse cx="{cx}" cy="{cy}" rx="{r * .45}" ry="{r * .86}" fill="none" stroke="{GOLD}" stroke-width="3" opacity=".8"/>'
            f'<rect x="{cx - r * .32}" y="{cy + r * .78}" width="{r * .64}" height="14" rx="5" fill="{GOLD}"/>'
            f'<line x1="{cx}" y1="{cy + r * .86 + 10}" x2="{cx}" y2="{cy + r * .86 + 70}" stroke="{GOLD}" stroke-width="5"/>')


def blossoms(points):
    out = ""
    for x, y, r in points:
        petals = "".join(f'<circle cx="{x + r * .62 * cos:.1f}" cy="{y + r * .62 * sin:.1f}" r="{r * .5:.1f}" fill="#f6b8c4"/>'
                         for cos, sin in ((0, -1), (.95, -.31), (.59, .81), (-.59, .81), (-.95, -.31)))
        out += petals + f'<circle cx="{x}" cy="{y}" r="{r * .26:.1f}" fill="{GOLD}"/>'
    return out


def tet():
    out = MODULE / "media/products"
    for sku, skus in TET_BOXES.items():
        shoot(stage(tet_box_art(skus), 1000, 1000, "0 0 1000 1000", "#fbe6dd", "#f3cfb0", plate=False),
              1000, 1000, out / f"{sku}.jpg")
    hero = (f'<defs>{shade("shade", None)}<linearGradient id="bg" x1="0" y1="0" x2="1" y2="0">'
            '<stop offset="0" stop-color="#fbf1e6"/><stop offset=".45" stop-color="#f6e1cf"/><stop offset="1" stop-color="#e9b9a0"/></linearGradient>'
            '<radialGradient id="sun" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#d23a3a"/><stop offset="1" stop-color="#b3202e"/></radialGradient>'
            '<filter id="blur" x="-50%" y="-100%" width="200%" height="300%"><feGaussianBlur stdDeviation="14"/></filter></defs>'
            '<rect width="2400" height="1200" fill="url(#bg)"/>'
            f'<circle cx="1800" cy="560" r="470" fill="url(#sun)" opacity=".92"/>'
            f'<circle cx="1800" cy="560" r="500" fill="none" stroke="{GOLD}" stroke-width="6" opacity=".8"/>'
            f'<circle cx="1800" cy="560" r="530" fill="none" stroke="{GOLD}" stroke-width="2" opacity=".6"/>'
            f'{lantern(1450, 190, 80)}{lantern(2230, 150, 70)}{lantern(2050, 250, 54)}'
            f'<path d="M2400 700C2150 620 2000 500 1830 520C1700 535 1620 470 1560 410" fill="none" stroke="#6b3a2a" stroke-width="12" stroke-linecap="round"/>'
            f'{blossoms([(2300, 690, 46), (2160, 610, 40), (2010, 540, 44), (1860, 520, 36), (1700, 505, 40), (1590, 430, 34)])}'
            '<rect x="1250" y="1030" width="1150" height="170" fill="#e7c9b0"/>'
            '<ellipse cx="1790" cy="1040" rx="520" ry="34" fill="#7a4a3a" opacity=".25" filter="url(#blur)"/>'
            f'{gift_box(1500, 700, 560, 330)}'
            f'<g transform="translate(1330 1030) scale(.62) translate(-500 -805)">{PRODUCTS["GL-PERFUME"]}</g>'
            f'<g transform="translate(2250 1030) scale(.6) translate(-500 -805)">{PRODUCTS["GL-SERUM-HA"]}</g>'
            f'<g transform="translate(2125 1030) scale(.46) translate(-500 -805)">{PRODUCTS["GL-CREAM"]}</g>')
    shoot(svg(2400, 1200, hero), 2400, 1200, THEME / "web/images/hero-tet.jpg")


def tet_photos(source):
    """Tet pictures built on the product photographs in `source` (the PNG files from the shared Drive folder)."""
    src = Path(source).resolve()
    out = MODULE / "media/products"
    keep = WORK / "photo"
    keep.mkdir(parents=True, exist_ok=True)

    def photo(name, target):
        # Pass through sips so the page loads a small JPEG.
        subprocess.run(["sips", "-s", "format", "jpeg", "-s", "formatOptions", "88", "-Z", "1400",
                        str(src / f"{name}.png"), "--out", str(keep / target)], check=True, capture_output=True)
        return (keep / target).as_uri()

    defs = (f'<defs>{shade("shade", None)}<linearGradient id="bg" x1="0" y1="0" x2="1" y2="0">'
            '<stop offset="0" stop-color="#f7e9dc"/><stop offset=".5" stop-color="#f1d9c6"/><stop offset="1" stop-color="#e4bfa6"/></linearGradient>'
            '<linearGradient id="fade" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#000"/><stop offset=".32" stop-color="#fff"/></linearGradient>'
            '<mask id="photoMask" maskUnits="userSpaceOnUse" x="1160" y="-40" width="1300" height="1300">'
            '<rect x="1160" y="-40" width="1300" height="1300" fill="url(#fade)"/></mask></defs>')
    hero = (defs + '<rect width="2400" height="1200" fill="url(#bg)"/>'
            f'<image href="{photo("Nodo", "hero.jpg")}" x="1150" y="-40" width="1300" height="1300" preserveAspectRatio="xMidYMid slice" mask="url(#photoMask)"/>')
    shoot(svg(2400, 1200, hero), 2400, 1200, THEME / "web/images/hero-tet.jpg")

    boxes = {"GL-TET-CLEAN": "Suaruamat", "GL-TET-HYDRATE": "Kemduongam", "GL-TET-MAKEUP": None}
    for sku, name in boxes.items():
        href = photo(name, f"{sku}.jpg") if name else (MODULE / "media/products/GL-MASCARA.jpg").as_uri()
        body = (f'<defs>{shade("shade", None)}</defs>'
                f'<image href="{href}" x="-30" y="-30" width="1060" height="1060" preserveAspectRatio="xMidYMid slice"/>'
                f'<path d="M0 770Q500 735 1000 770L1000 1000L0 1000Z" fill="{RED}"/>'
                f'<path d="M0 770Q500 735 1000 770L1000 1000L0 1000Z" fill="url(#shade)" opacity=".5"/>'
                f'<path d="M0 786Q500 751 1000 786" fill="none" stroke="{GOLD}" stroke-width="5"/>'
                f'<text x="500" y="880" text-anchor="middle" font-family="Georgia, serif" font-size="58" fill="{GOLD_LIGHT}">HỘP QUÀ TẾT 2027</text>'
                f'<text x="500" y="940" text-anchor="middle" font-family="Georgia, serif" font-size="34" letter-spacing="6" fill="{GOLD_LIGHT}" opacity=".9">GLOWLAB</text>'
                f'{ribbon_bow(500, 760, .55)}'
                f'<circle cx="125" cy="125" r="84" fill="{RED}"/><circle cx="125" cy="125" r="84" fill="none" stroke="{GOLD}" stroke-width="5"/>'
                f'<circle cx="125" cy="125" r="70" fill="none" stroke="{GOLD_LIGHT}" stroke-width="2" opacity=".7"/>'
                f'<text x="125" y="122" text-anchor="middle" font-family="Georgia, serif" font-size="34" fill="{GOLD_LIGHT}">TẾT</text>'
                f'<text x="125" y="160" text-anchor="middle" font-family="Georgia, serif" font-size="30" fill="{GOLD_LIGHT}">2027</text>'
                f'<path d="M1000 90C900 130 840 200 760 190" fill="none" stroke="#6b3a2a" stroke-width="8" stroke-linecap="round"/>'
                f'{blossoms([(960, 105, 28), (890, 150, 26), (820, 190, 24), (760, 188, 20)])}')
        shoot(svg(1000, 1000, body), 1000, 1000, out / f"{sku}.jpg")


if __name__ == "__main__":
    brand()
    products()
    print("done")
