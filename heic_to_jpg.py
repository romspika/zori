"""Переводит фото HEIC/HEIF (снимки с iPhone) в обычные JPG.

Запуск (из любой папки):
    python heic_to_jpg.py "E:\\02newsite\\21112026\\forsite\\объявления"
    python heic_to_jpg.py "E:\\путь\\к\\папке" --max 3000
JPG кладётся рядом с каждым исходным файлом (то же имя, расширение .jpg). Уже сделанные файлы пропускаются,
исходные HEIC не удаляются и не меняются. Поворот кадра по EXIF учитывается.

Нужно один раз установить: pip install pillow pillow-heif
Параметр --max задаёт наибольшую сторону в пикселях (по умолчанию размер не меняется; для чтения текста с досок лучше не уменьшать).
"""
import argparse
import sys
from pathlib import Path

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8", errors="replace")

try:
    from PIL import Image, ImageOps
    from pillow_heif import register_heif_opener
except ImportError:
    print("Не хватает библиотек. Выполните: pip install pillow pillow-heif")
    sys.exit(1)

register_heif_opener()
EXT = {".heic", ".heif"}


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("folder", help="папка с HEIC (подпапки тоже просматриваются) или один файл")
    ap.add_argument("--max", type=int, default=0, help="наибольшая сторона в пикселях, 0 — не менять")
    ap.add_argument("--quality", type=int, default=92, help="качество JPG, по умолчанию 92")
    args = ap.parse_args()

    root = Path(args.folder)
    if root.is_file():
        files = [root] if root.suffix.lower() in EXT else []
    elif root.is_dir():
        files = sorted(p for p in root.rglob("*") if p.is_file() and p.suffix.lower() in EXT)
    else:
        print("Не найдено:", root)
        return 1
    if not files:
        print("HEIC-файлов не нашлось.")
        return 0

    done = skipped = failed = 0
    for p in files:
        out = p.with_suffix(".jpg")
        if out.exists():
            skipped += 1
            continue
        try:
            with Image.open(p) as im:
                im = ImageOps.exif_transpose(im).convert("RGB")
                if args.max and max(im.size) > args.max:
                    im.thumbnail((args.max, args.max), Image.LANCZOS)
                im.save(out, "JPEG", quality=args.quality, optimize=True)
            done += 1
            print(f"ok   {out.name}  {im.size[0]}x{im.size[1]}")
        except Exception as e:  # noqa: BLE001 — показываем причину и идём дальше
            failed += 1
            print(f"ОШИБКА {p.name}: {e}")
    print(f"\nГотово: сделано {done}, пропущено (уже есть) {skipped}, с ошибкой {failed}.")
    return 0 if not failed else 2


if __name__ == "__main__":
    sys.exit(main())
