"""Делает листы-миниатюры с подписями имён файлов: по одному набору листов на каждую папку-раздел.

Запуск (из любой папки):
    python make_sheets.py "C:\\путь\\к\\forsite"
    python make_sheets.py "C:\\путь\\к\\forsite" --only лечение ресторан баня спорткомплекс
Результат — папка листов рядом с forsite (forsite_листы). Листы — обычные JPG, их можно прикрепить в чат.

Нужен Pillow: pip install pillow
"""
import argparse
import sys
from pathlib import Path

from PIL import Image, ImageDraw, ImageFont, ImageOps

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8", errors="replace")

EXT = {".jpg", ".jpeg", ".png", ".webp"}
SKIP = {"ПРАЙСЫ"}          # папки без фото
COLS, ROWS = 5, 4          # 20 фото на лист
CELL_W, THUMB_H, CAP_H, PAD = 300, 200, 46, 10
FONT_PATHS = [
    "C:/Windows/Fonts/arial.ttf", "C:/Windows/Fonts/segoeui.ttf", "C:/Windows/Fonts/tahoma.ttf",
    "/Library/Fonts/Arial.ttf", "/System/Library/Fonts/Supplemental/Arial.ttf",
    "/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf", "/usr/share/fonts/dejavu/DejaVuSans.ttf",
]
TR = dict(zip("абвгдеёжзийклмнопрстуфхцчшщъыьэюя",
              ["a", "b", "v", "g", "d", "e", "e", "zh", "z", "i", "i", "k", "l", "m", "n", "o", "p", "r", "s", "t", "u",
               "f", "h", "ts", "ch", "sh", "sch", "", "y", "", "e", "yu", "ya"]))


def load_font(size):
    for p in FONT_PATHS:
        if Path(p).is_file():
            try:
                f = ImageFont.truetype(p, size)
                f.getmask("Ая")  # проверка, что кириллица есть
                return f, True
            except Exception:
                continue
    return ImageFont.load_default(), False


def translit(s):
    return "".join(TR.get(c.lower(), c) if c.lower() in TR else c for c in s)


def thumb(path):
    try:
        im = Image.open(path)
        im.draft("RGB", (CELL_W * 2, THUMB_H * 2))  # быстрое чтение больших JPG
        size = im.size
        im = ImageOps.exif_transpose(im).convert("RGB")
        im.thumbnail((CELL_W - 2 * PAD, THUMB_H))
        return im, size
    except Exception:
        return None, None


def real_size(path):
    try:
        with Image.open(path) as im:
            return im.size
    except Exception:
        return None


def fit(draw, text, font, width):
    if draw.textlength(text, font=font) <= width:
        return text
    while len(text) > 4 and draw.textlength("…" + text, font=font) > width:
        text = text[1:]
    return "…" + text


def make_sheets(section, root, outdir, font, has_cyr, files=None, label=None):
    label = label or section.name
    if files is None:
        files = sorted(p for p in section.rglob("*") if p.is_file() and p.suffix.lower() in EXT)
    if not files:
        return 0
    per = COLS * ROWS
    parts = [files[i:i + per] for i in range(0, len(files), per)]
    for n, part in enumerate(parts, 1):
        w = COLS * CELL_W
        title_h = 44
        h = title_h + ((len(part) + COLS - 1) // COLS) * (THUMB_H + CAP_H + PAD)
        sheet = Image.new("RGB", (w, h), "white")
        d = ImageDraw.Draw(sheet)
        title = f"{label} — листов {len(parts)}, фото {len(files)}, лист {n}"
        d.text((PAD, 12), title if has_cyr else translit(title), fill="black", font=font)
        for i, p in enumerate(part):
            x = (i % COLS) * CELL_W + PAD
            y = title_h + (i // COLS) * (THUMB_H + CAP_H + PAD)
            im, _ = thumb(p)
            if im:
                sheet.paste(im, (x + (CELL_W - 2 * PAD - im.width) // 2, y + (THUMB_H - im.height) // 2))
            d.rectangle([x, y, x + CELL_W - 2 * PAD, y + THUMB_H], outline="#bbbbbb")
            rel = p.relative_to(section).as_posix()
            sz = real_size(p)
            cap1 = rel if has_cyr else translit(rel)
            d.text((x, y + THUMB_H + 3), fit(d, cap1, font, CELL_W - 2 * PAD), fill="black", font=font)
            if sz:
                d.text((x, y + THUMB_H + 22), f"{sz[0]}×{sz[1]}", fill="#a00000" if sz[0] < 1200 else "#555555", font=font)
        name = f"{label}" + (f"_{n}" if len(parts) > 1 else "") + ".jpg"
        sheet.save(outdir / name, "JPEG", quality=85)
        print(f"ok  {name}  ({len(part)} фото)")
    return len(files)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("root", help="папка с фото (forsite)")
    ap.add_argument("--only", nargs="*", help="только эти папки первого уровня (часть названия, регистр не важен)")
    args = ap.parse_args()
    root = Path(args.root)
    if not root.is_dir():
        print("Папка не найдена:", root)
        return 1
    outdir = root.parent / (root.name + "_листы")
    outdir.mkdir(exist_ok=True)
    font, has_cyr = load_font(16)
    if not has_cyr:
        print("Шрифт с кириллицей не найден, подписи будут латиницей.")
    total = 0
    sections = [p for p in sorted(root.iterdir()) if p.is_dir() and p.name not in SKIP]
    if args.only:
        want = [w.lower() for w in args.only]
        sections = [p for p in sections if any(w in p.name.lower() for w in want)]
        if not sections and not any("корень" in w for w in want):
            print("Ни одна папка не подошла. Есть такие:", ", ".join(p.name for p in sorted(root.iterdir()) if p.is_dir()))
            return 1
    for s in sections:
        total += make_sheets(s, root, outdir, font, has_cyr)
    # фото, лежащие прямо в корне forsite (в --only для них слово "корень")
    loose = sorted(p for p in root.iterdir() if p.is_file() and p.suffix.lower() in EXT)
    if loose and (not args.only or any("корень" in w.lower() for w in args.only)):
        total += make_sheets(root, root, outdir, font, has_cyr, files=loose, label="корень")
    print(f"\nГотово: {total} фото. Листы лежат в: {outdir}")
    return 0


if __name__ == "__main__":
    sys.exit(main())
