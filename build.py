"""Собирает тему san-zori с фото в один архив san-zori.zip.

Запуск из папки kasimov-zori:
    python build.py

Что делает:
  1. проверяет Python и Pillow (если Pillow нет — ставит сам);
  2. проверяет, что рядом есть san-zori/, img-map.csv, add_photos.py и media/renamed/;
  3. кладёт фото в san-zori/assets/img/, уменьшает их и собирает san-zori.zip;
  4. проверяет архив: показывает, каких фото не хватило.

Необязательные параметры: --media <папка с фото>  --out <имя архива>
"""
import argparse
import csv
import subprocess
import sys
import zipfile
from pathlib import Path

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8", errors="replace")

HERE = Path(__file__).resolve().parent


def fail(msg):
    print("\nОШИБКА: " + msg)
    sys.exit(1)


def ensure_pillow():
    try:
        import PIL  # noqa: F401
        return
    except ImportError:
        pass
    print("Pillow не установлен — ставлю: pip install pillow ...")
    r = subprocess.run([sys.executable, "-m", "pip", "install", "pillow"])
    if r.returncode != 0:
        fail("не удалось поставить Pillow. Выполните вручную:\n  python -m pip install pillow")
    try:
        import PIL  # noqa: F401
    except ImportError:
        fail("Pillow поставился, но не подключается. Запустите build.py заново.")


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--media", default="media/renamed", help="папка с переименованными фото")
    ap.add_argument("--out", default="san-zori.zip", help="итоговый архив")
    args = ap.parse_args()

    if sys.version_info < (3, 8):
        fail("нужен Python 3.8 или новее (сейчас %s)" % sys.version.split()[0])

    theme = HERE / "san-zori"
    media = (HERE / args.media)
    imap = HERE / "img-map.csv"
    adder = HERE / "add_photos.py"
    out = HERE / args.out

    for p, hint in ((theme / "style.css", "папка san-zori/ с темой"),
                    (imap, "файл img-map.csv"),
                    (adder, "файл add_photos.py")):
        if not p.exists():
            fail("не найдено: %s (%s). Распакуйте комплект в папку kasimov-zori/." % (p.name, hint))
    if not (theme / "page-lechenie.php").exists():
        fail("в san-zori/ нет page-lechenie.php — это старая версия темы. Распакуйте комплект 1.6 с заменой файлов.")
    if not media.is_dir():
        fail("нет папки с фото: %s\nУкажите путь: python build.py --media путь\\к\\renamed" % media)

    ensure_pillow()

    print("Тема: " + next((l.strip() for l in (theme / "style.css").read_text(encoding="utf-8").splitlines()
                           if l.strip().startswith("Version:")), "версия не указана"))
    print("Фото:  %s\n" % media)

    r = subprocess.run([sys.executable, str(adder), "--media", str(media), "--theme", str(theme),
                        "--map", str(imap), "--out", str(out)], cwd=str(HERE))
    if r.returncode != 0:
        fail("сборка архива не удалась (см. сообщения выше).")

    # проверка итогового архива
    with zipfile.ZipFile(out) as z:
        names = set(z.namelist())
    with open(imap, encoding="utf-8") as f:
        slots = [row["slot"] for row in csv.DictReader(f)]
    absent = [s for s in slots if "san-zori/assets/img/%s.jpg" % s not in names]
    print("\nВ архиве фото: %d из %d слотов." % (len(slots) - len(absent), len(slots)))
    if absent:
        print("Без фото остались (на сайте там будет цветной блок):")
        for s in absent:
            print("  - " + s)
    for need in ("san-zori/style.css", "san-zori/page-lechenie.php", "san-zori/inc/stay-data.php", "san-zori/inc/treatment-data.php"):
        if need not in names:
            fail("в архиве нет %s" % need)
    print("\nГотово: %s\nЗагрузите его: Внешний вид → Темы → Добавить → Загрузить тему → «Заменить текущую».\n"
          "Перед этим сделайте копию текущей темы с сайта." % out)


if __name__ == "__main__":
    main()
