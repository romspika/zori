"""Собирает тему «Ясенок» (сайт детского лагеря) вместе с фото в архив yasenok.zip.

Запуск из папки kasimov-zori:
    python build_yasenok.py

Что делает:
  1. ищет в media/ папку yasenok с фото старого сайта (images/photos/…, images/rooms/…, images/medical/…);
  2. по таблице yasenok/inc/photos.csv кладёт фото в yasenok/assets/img/:
     «слот.webp» (до 960 px) и «слот-l.webp» (до 1600 px), обрезает, если так написано в таблице;
     если рядом со снимком лежит правленая версия с «_up» в имени (house-19.jpg → house-19_up.png), берёт её;
  3. если снимка со старого сайта нет — берёт запасной из yasenok-src/ (фото из КП и макета);
  4. рисует лист yasenok-foto.jpg — все фото сайта с подписями, чтобы проверить глазами;
  5. собирает yasenok.zip для загрузки в WordPress.

Необязательно:
    --src "E:\\kasimov-zori\\media\\yasenok"   где лежат фото старого сайта, если скрипт не нашёл их сам
    --media media                             папка со всеми исходниками
    --force                                   пересобрать все фото, даже если они не менялись
"""
import argparse
import csv
import hashlib
import json
import subprocess
import sys
import unicodedata
import zipfile
from pathlib import Path

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8", errors="replace")

HERE = Path(__file__).resolve().parent
THEME = HERE / "yasenok"
IMG = THEME / "assets" / "img"
KIT = HERE / "yasenok-src"
SMALL, LARGE, HERO = 960, 1600, 2200
Q_SMALL, Q_LARGE, Q_HERO = 76, 80, 86
PICS = (".jpg", ".jpeg", ".png", ".webp")


def fail(msg):
    print("\nОШИБКА: " + msg)
    sys.exit(1)


def norm(s):
    return unicodedata.normalize("NFC", s).lower().replace("ё", "е").replace("\\", "/").strip()


def find_src(media, given):
    if given:
        p = Path(given)
        if not p.is_dir():
            fail("нет папки " + given)
        return p
    if not media.is_dir():
        return None
    hits = [p for p in media.rglob("*") if p.is_dir() and norm(p.name) == "yasenok"]
    return sorted(hits, key=lambda p: len(p.parts))[0] if hits else None


class Finder:
    """Ищет снимок по пути из таблицы. Путь можно не повторять точно: подойдёт и файл с тем же именем
    в другой папке (кроме уменьшенных копий preview/ — из одинаковых берётся самый большой файл)."""

    def __init__(self, root):
        self.files = []
        if root:
            for p in root.rglob("*"):
                if p.is_file() and p.suffix.lower() in PICS:
                    self.files.append((norm(p.relative_to(root).as_posix()), p))

    def get(self, src):
        kind, _, rel = src.partition(":")
        if kind == "kit":
            p = KIT / rel
            p = p if p.is_file() else None
        elif kind == "y":
            p = self.find(norm(rel))
        else:
            p = Path(src) if Path(src).is_file() else None
        return (edited(p) or p) if p else None

    def find(self, rel):
        exact = [p for r, p in self.files if r == rel or r.endswith("/" + rel)]
        if exact:
            return exact[0]
        name = rel.split("/")[-1]
        same = [p for r, p in self.files if r.split("/")[-1] == name and "/preview/" not in "/" + r]
        return max(same, key=lambda p: p.stat().st_size) if same else None


def edited(p):
    """Правленая версия рядом со снимком: house-19.jpg → house-19_up.png."""
    for q in sorted(p.parent.iterdir()):
        if norm(q.stem) == norm(p.stem) + "_up" and q.suffix.lower() in PICS:
            return q
    return None


def apply_ops(im, ops):
    """ops из таблицы: crop:слева,сверху,справа,снизу (доли), bright:1.1, flip."""
    from PIL import ImageEnhance, ImageOps
    for op in ops:
        name, _, arg = op.strip().partition(":")
        w, h = im.size
        if name == "crop":
            a, b, c, d = [float(v) for v in arg.split(",")]
            im = im.crop((int(w * a), int(h * b), int(w * c), int(h * d)))
        elif name == "bright":
            im = ImageEnhance.Brightness(im).enhance(float(arg or 1.1))
        elif name == "flip":
            im = ImageOps.mirror(im)
        elif name:
            raise ValueError("неизвестная операция в photos.csv: " + op)
    return im


def sheet(rows, out):
    """Лист для проверки: каждое фото сайта с именем слота и источником."""
    from PIL import Image, ImageDraw
    cells = [(r["slot"], r["_from"], IMG / (r["slot"] + ".webp")) for r in rows if (IMG / (r["slot"] + ".webp")).exists()]
    if not cells:
        return
    cw, ch, cols = 300, 250, 5
    page = Image.new("RGB", (cols * cw + 10, ((len(cells) + cols - 1) // cols) * ch + 10), "white")
    d = ImageDraw.Draw(page)
    for i, (slot, src, f) in enumerate(cells):
        x, y = 10 + (i % cols) * cw, 10 + (i // cols) * ch
        im = Image.open(f).convert("RGB")
        im.thumbnail((cw - 14, ch - 50))
        page.paste(im, (x, y))
        d.text((x, y + ch - 46), slot, fill="black")
        d.text((x, y + ch - 30), src[-44:], fill=(110, 110, 110))
    page.save(out, quality=82)


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--media", default="media")
    ap.add_argument("--src", default="")
    ap.add_argument("--out", default="yasenok.zip")
    ap.add_argument("--force", action="store_true")
    a = ap.parse_args()

    if not (THEME / "style.css").exists():
        fail("рядом нет папки yasenok/. Распакуйте комплект в папку kasimov-zori/.")
    if not KIT.is_dir():
        fail("рядом нет папки yasenok-src/ (запасные фото из КП и макета). Распакуйте комплект целиком.")
    try:
        import PIL  # noqa: F401
    except ImportError:
        print("Ставлю Pillow: pip install pillow ...")
        if subprocess.run([sys.executable, "-m", "pip", "install", "pillow"]).returncode:
            fail("не удалось поставить Pillow. Выполните: python -m pip install pillow")
    from PIL import Image, ImageOps

    media = Path(a.media) if Path(a.media).is_absolute() else HERE / a.media
    src = find_src(media, a.src)
    print("Фото старого сайта: %s\n" % (src or "папка media/yasenok не найдена — беру запасные из yasenok-src/"))
    finder = Finder(src)

    IMG.mkdir(parents=True, exist_ok=True)
    state_file = IMG / ".build.json"
    state = {} if a.force or not state_file.exists() else json.loads(state_file.read_text(encoding="utf-8"))
    code = hashlib.sha1(Path(__file__).read_bytes()).hexdigest()[:8]
    new_state, spare, absent, fixed = {}, [], [], []

    with open(THEME / "inc" / "photos.csv", encoding="utf-8-sig") as f:
        rows = list(csv.DictReader(f))
    for row in rows:
        slot, found = row["slot"], None
        variants = [v for v in row["source"].split("|") if v.strip()]
        for n, v in enumerate(variants):
            s, *ops = v.split(";")
            p = finder.get(s.strip())
            if p:
                found = (n, p, ops)
                break
        small, large = IMG / (slot + ".webp"), IMG / (slot + "-l.webp")
        if not found:
            small.unlink(missing_ok=True)
            large.unlink(missing_ok=True)
            absent.append("%s — %s" % (slot, row["where"]))
            row["_from"] = ""
            continue
        n, p, ops = found
        row["_from"] = p.name
        if n and variants[0].startswith("y:"):
            spare.append("%s ← %s" % (slot, p.name))
        if norm(p.stem).endswith("_up"):
            fixed.append("%s — %s" % (slot, p.name))
        hero = slot.startswith("hero")
        key = "%s|%s|%d|%d|%s" % (p.as_posix(), ";".join(ops), p.stat().st_size, int(p.stat().st_mtime), code)
        new_state[slot] = key
        if state.get(slot) == key and small.exists() and large.exists():
            continue
        im = Image.open(p)
        im = ImageOps.exif_transpose(im)
        if im.mode in ("RGBA", "LA", "PA") or "transparency" in im.info:
            im = im.convert("RGBA")                       # прозрачные места PNG — белым
            im = Image.alpha_composite(Image.new("RGBA", im.size, "white"), im)
        im = apply_ops(im.convert("RGB"), ops)
        big = im.copy()
        big.thumbnail((HERO if hero else LARGE,) * 2, Image.LANCZOS)
        big.save(large, "WEBP", quality=Q_HERO if hero else Q_LARGE, method=5)
        im.thumbnail((SMALL, SMALL), Image.LANCZOS)
        im.save(small, "WEBP", quality=Q_SMALL, method=5)
        print("ok  %-12s <- %-22s %d×%d" % (slot, p.name, big.width, big.height))
    state_file.write_text(json.dumps(new_state, ensure_ascii=False, indent=0), encoding="utf-8")

    used = {r["slot"] for r in rows}
    for p in IMG.iterdir():                               # всё лишнее: фото не из таблицы, копии «-s» и логотипы из 1.0.0
        stem = p.stem[:-2] if p.stem.endswith("-l") else p.stem
        if p.is_file() and not p.name.startswith(".") and (p.suffix.lower() != ".webp" or stem not in used):
            p.unlink()
    (THEME / "inc" / "img-sizes.php").unlink(missing_ok=True)   # таблица размеров из 1.0.0 больше не нужна

    sheet(rows, HERE / "yasenok-foto.jpg")

    out = HERE / a.out
    with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED) as z:
        for p in sorted(THEME.rglob("*")):
            if p.is_file() and not p.name.startswith("."):
                z.write(p, Path("yasenok") / p.relative_to(THEME))

    ignore = HERE / ".gitignore"                          # архив и лист проверки в репозиторий не нужны
    if ignore.exists():
        have = ignore.read_text(encoding="utf-8").split()
        add = [x for x in ("/" + a.out, "/yasenok-foto.jpg") if x not in have]
        if add:
            with open(ignore, "a", encoding="utf-8") as f:
                f.write("\n# Результат сборки темы «Ясенок»\n" + "\n".join(add) + "\n")
            print("\nВ .gitignore добавлено: " + ", ".join(add))

    print("\nФото на сайте: %d из %d." % (len(rows) - len(absent), len(rows)))
    if fixed:
        print("Взяты правленые версии (_up):\n  " + "\n  ".join(fixed))
    if spare:
        print("Снимка со старого сайта нет, стоит запасной:\n  " + "\n  ".join(spare))
    if absent:
        print("Без фото (на сайте этого фото просто не будет):\n  " + "\n  ".join(absent))
    print("\nЛист для проверки: yasenok-foto.jpg")
    print("Готово: %s, %.1f МБ" % (out, out.stat().st_size / 1048576))
    print("WordPress: Внешний вид → Темы → Добавить → Загрузить тему.")


if __name__ == "__main__":
    main()
