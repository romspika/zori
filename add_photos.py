"""Кладёт фото в тему san-zori и собирает архив для загрузки в WordPress.

Запуск из папки kasimov-zori:
    python add_photos.py --media media/renamed --theme san-zori --out san-zori.zip

Нужен Pillow: pip install pillow
"""
import argparse
import csv
import sys
import zipfile
from pathlib import Path

from PIL import Image, ImageOps

# Консоль Windows по умолчанию в cp1251 — переводим вывод в UTF-8.
if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8", errors="replace")


def main() -> int:
    ap = argparse.ArgumentParser()
    ap.add_argument("--media", default="media/renamed", help="папка с переименованными фото")
    ap.add_argument("--theme", default="san-zori", help="папка темы")
    ap.add_argument("--map", default="img-map.csv", help="таблица: слот → файл")
    ap.add_argument("--out", default="san-zori.zip", help="итоговый архив")
    args = ap.parse_args()

    media, theme = Path(args.media), Path(args.theme)
    img_dir = theme / "assets" / "img"
    img_dir.mkdir(parents=True, exist_ok=True)

    done, missing, waiting = 0, [], []
    with open(args.map, encoding="utf-8") as f:
        for row in csv.DictReader(f):
            if not row["source"].strip():
                waiting.append(f'{row["slot"]}: {row["where"]}')
                continue
            src = media / row["source"]
            if not src.is_file():
                missing.append(f'{row["slot"]}: нет файла {src}')
                continue
            im = ImageOps.exif_transpose(Image.open(src)).convert("RGB")
            max_w = int(row["max_width"])
            if row["slot"].startswith(("room-", "cottage-", "winter-")):
                large_file = img_dir / "large" / f'{row["slot"]}.jpg'
                if im.width > max_w:
                    large_file.parent.mkdir(exist_ok=True)
                    large = im.copy()
                    large.thumbnail((1600, 1600), Image.LANCZOS)
                    large.save(large_file, "JPEG", quality=80, optimize=True, progressive=True)
                elif large_file.is_file():
                    # При замене исходника на небольшой лайтбокс использует фото карточки.
                    large_file.unlink()
            if im.width > max_w:
                im = im.resize((max_w, round(im.height * max_w / im.width)), Image.LANCZOS)
            dst = img_dir / f'{row["slot"]}.jpg'
            im.save(dst, "JPEG", quality=82, optimize=True, progressive=True)
            done += 1
            print(f'ok  {row["slot"]:<20} <- {row["source"]}  {im.width}×{im.height}  {dst.stat().st_size // 1024} КБ')

    with zipfile.ZipFile(args.out, "w", zipfile.ZIP_DEFLATED) as z:
        for p in sorted(theme.rglob("*")):
            if p.is_file() and not p.name.startswith("."):
                z.write(p, Path("san-zori") / p.relative_to(theme))

    size_mb = Path(args.out).stat().st_size / 1024 / 1024
    print(f"\nФото: {done}, не найдено: {len(missing)}")
    for m in missing:
        print("  " + m)
    if waiting:
        print(f"\nЖдут ваших фото (в img-map.csv не указан файл), пока там цветной блок: {len(waiting)}")
        for w in waiting:
            print("  " + w)
        print("Положите свой файл в san-zori/assets/img/<слот>.jpg или впишите путь в колонку source.")
    print(f"Архив: {args.out}, {size_mb:.1f} МБ")
    return 0


if __name__ == "__main__":
    sys.exit(main())
