"""Собирает тему Ока SPA (сайт корпуса № 2, oka-spa-zori.ru) вместе с фото в архив oka-spa.zip.

Запуск из папки kasimov-zori:
    python build_oka.py

Что делает:
  1. ищет в media/ папки «Фото Фотографа» и «Корпус № 2 (наша аренда)»;
  2. по таблице oka-spa/inc/photos.csv кладёт фото в oka-spa/assets/img/ (выпрямляет «рыбий глаз», режет склейки, ужимает);
     если рядом со снимком лежит правленая версия с «_up» в имени (IMG_9213.jpg → IMG_9213_up.png), берёт её;
     JPG и PNG одинаково переводятся в webp, отдельно перекодировать ничего не нужно;
  3. если нового снимка нет — берёт запасной со старого сайта (raw/…/corpus2/images);
  4. собирает oka-spa.zip для загрузки в WordPress.

Необязательно:
    --foto "E:\\путь\\к\\папке"      где лежат фото фотографа, если скрипт не нашёл их сам
    --korpus2 "E:\\путь\\к\\папке"   то же для папки «Корпус № 2 (наша аренда)»
    --media media                     папка со всеми исходниками
    --force                           пересобрать все фото, даже если они не менялись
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
THEME = HERE / "oka-spa"
IMG = THEME / "assets" / "img"
OLD = HERE / "raw" / "site" / "kasimovskie-zori.ru" / "corpus2" / "images"
SMALL, LARGE = 960, 1600
Q_SMALL, Q_LARGE, Q_HERO = 74, 76, 86


def fail(msg):
    print("\nОШИБКА: " + msg)
    sys.exit(1)


def norm(s):
    return unicodedata.normalize("NFC", s).lower().replace("ё", "е").strip()


def find_korpus2(media, given):
    if given:
        p = Path(given)
        if not p.is_dir():
            fail("нет папки " + given)
        return p
    if media.is_dir():
        hits = [p for p in media.rglob("*") if p.is_dir() and "корпус" in norm(p.name) and "наша аренда" in norm(p.name)]
        if hits:
            return sorted(hits, key=lambda p: len(p.parts))[0]
        # запасной признак: папка, внутри которой есть 301/, 302/ и 401/ со снимками
        for p in sorted(media.rglob("302"), key=lambda p: len(p.parts)):
            if p.is_dir() and (p.parent / "301").is_dir() and (p.parent / "401").is_dir():
                return p.parent
    return None


def find_foto(media, given):
    if given:
        p = Path(given)
        if not p.is_dir():
            fail("нет папки " + given)
        return p
    hits = [p for p in media.rglob("*") if p.is_dir() and "фотографа" in norm(p.name)] if media.is_dir() else []
    return sorted(hits, key=lambda p: len(p.parts))[0] if hits else None


def index_dir(root):
    """Файлы папки по пути внутри неё и просто по имени: регистр и ё/е не важны."""
    idx = {}
    for p in sorted(root.rglob("*")) if root else []:
        if p.is_file():
            idx[norm(p.relative_to(root).as_posix())] = p
            idx.setdefault("name:" + norm(p.name), p)
    return idx


def edited(p):
    """Правленая версия рядом со снимком: IMG_9213.jpg → IMG_9213_up.png."""
    for q in sorted(p.parent.iterdir()):
        if norm(q.stem) == norm(p.stem) + "_up" and q.suffix.lower() in (".png", ".jpg", ".jpeg", ".webp"):
            return q
    return None


class Finder:
    def __init__(self, media, k2, foto):
        self.media = media
        self.dirs = {"k2": index_dir(k2), "foto": index_dir(foto)}

    def get(self, src):
        p = self.find(src)
        return (edited(p) or p) if p else None

    def find(self, src):
        kind, _, rel = src.partition(":")
        if kind in self.dirs:
            idx, name = self.dirs[kind], rel.split("/")[-1]
            stem = name.rpartition(".")[0]
            tries = [name] + [stem + "_up" + e for e in (".png", ".jpg")]      # исходник убрали, осталась правленая версия
            p = idx.get(norm(rel)) or next((idx["name:" + norm(t)] for t in tries if "name:" + norm(t) in idx), None)
        elif kind == "old":
            p = OLD / (rel + ".jpg")
        elif kind == "media":
            p = self.media / rel
        elif kind == "theme":
            p = HERE / "san-zori" / "assets" / "img" / (rel + ".jpg")
        elif kind == "kit":
            p = HERE / "oka-src" / rel
        else:
            p = Path(src)
        return p if p and p.is_file() else None


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--media", default="media")
    ap.add_argument("--foto", default="")
    ap.add_argument("--korpus2", default="")
    ap.add_argument("--out", default="oka-spa.zip")
    ap.add_argument("--force", action="store_true")
    a = ap.parse_args()

    if not (THEME / "style.css").exists():
        fail("рядом нет папки oka-spa/. Распакуйте комплект в папку kasimov-zori/.")
    try:
        import PIL  # noqa: F401
    except ImportError:
        print("Ставлю Pillow: pip install pillow ...")
        if subprocess.run([sys.executable, "-m", "pip", "install", "pillow"]).returncode:
            fail("не удалось поставить Pillow. Выполните: python -m pip install pillow")
    from PIL import Image, ImageOps
    from oka_photos import apply_ops

    media = Path(a.media) if Path(a.media).is_absolute() else HERE / a.media
    foto, k2 = find_foto(media, a.foto), find_korpus2(media, a.korpus2)
    if not foto:
        fail("не нашёл папку «Фото Фотографа» в %s. Укажите её: python build_oka.py --foto \"E:\\путь\\к\\папке\"" % media)
    print("Фото фотографа: %s" % foto)
    print("Снимки «Корпус № 2 (наша аренда)»: %s\n" % (k2 or "папка не найдена — беру фото со старого сайта"))
    finder = Finder(media, k2, foto)

    IMG.mkdir(parents=True, exist_ok=True)
    state_file = IMG / ".build.json"
    state = {} if a.force or not state_file.exists() else json.loads(state_file.read_text(encoding="utf-8"))
    code = hashlib.sha1((HERE / "oka_photos.py").read_bytes()).hexdigest()[:8]
    new_state, seen, spare, absent, fixed = {}, set(), [], [], []

    with open(THEME / "inc" / "photos.csv", encoding="utf-8-sig") as f:
        rows = list(csv.DictReader(f))
    for row in rows:
        slot, found = row["slot"], None
        variants = [v for v in row["source"].split("|") if v.strip()]
        for n, v in enumerate(variants):
            src, *ops = v.split(";")
            p = finder.get(src.strip())
            if p:
                found = (n, p, ops)
                break
        small, large = IMG / (slot + ".webp"), IMG / (slot + "-l.webp")
        if not found:
            small.unlink(missing_ok=True)
            large.unlink(missing_ok=True)
            absent.append("%s — %s" % (slot, row["where"]))
            continue
        n, p, ops = found
        # один и тот же снимок в галерее номера дважды не нужен (бывает, пока вместо нового кадра стоит запасной)
        twin = (slot.rsplit("-", 1)[0] if slot.startswith("room-") else slot, p.name, ";".join(ops))
        if twin in seen:
            small.unlink(missing_ok=True)
            large.unlink(missing_ok=True)
            absent.append("%s — %s (повтор)" % (slot, row["where"]))
            continue
        seen.add(twin)
        if n and variants[0].startswith(("k2:", "foto:")):
            spare.append(slot)
        if norm(p.stem).endswith("_up"):
            fixed.append("%s — %s" % (slot, p.name))
        hero = slot.startswith("hero")
        key = "%s|%s|%d|%d|%s|%d-%d-%d" % (p.name, ";".join(ops), p.stat().st_size, int(p.stat().st_mtime), code, LARGE, Q_LARGE, Q_SMALL)
        new_state[slot] = key
        if state.get(slot) == key and small.exists():
            continue
        im = Image.open(p)
        edge = 3200 if ops or hero else 2 * LARGE         # для обрезки и выпрямления нужен запас по размеру
        im.draft("RGB", (edge, edge))
        im = ImageOps.exif_transpose(im)
        if im.mode in ("RGBA", "LA", "PA") or "transparency" in im.info:
            im = im.convert("RGBA")                       # прозрачные места PNG — белым
            im = Image.alpha_composite(Image.new("RGBA", im.size, "white"), im)
        im = im.convert("RGB")
        im.thumbnail((edge, edge), Image.LANCZOS)
        im = apply_ops(im, ops)
        wide = 2200 if hero else LARGE
        big = im.copy()
        big.thumbnail((wide, wide), Image.LANCZOS)
        big.save(large, "WEBP", quality=Q_HERO if hero else Q_LARGE, method=5)
        im.thumbnail((SMALL, SMALL), Image.LANCZOS)
        im.save(small, "WEBP", quality=Q_SMALL, method=5)
        print("ok  %-16s <- %s  %d×%d" % (slot, p.name, big.width, big.height))
    state_file.write_text(json.dumps(new_state, ensure_ascii=False, indent=0), encoding="utf-8")

    used = {r["slot"] for r in rows}
    for p in IMG.glob("*.webp"):                         # фото, которых больше нет в таблице
        if (p.stem[:-2] if p.stem.endswith("-l") else p.stem) not in used:
            p.unlink()

    out = HERE / a.out
    with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED) as z:
        for p in sorted(THEME.rglob("*")):
            if p.is_file() and not p.name.startswith("."):
                z.write(p, Path("oka-spa") / p.relative_to(THEME))

    ignore = HERE / ".gitignore"                          # архив темы в репозиторий не нужен, он собирается заново
    if ignore.exists() and "/" + a.out not in ignore.read_text(encoding="utf-8").split():
        with open(ignore, "a", encoding="utf-8") as f:
            f.write("\n# Результат сборки темы Ока SPA\n/%s\n" % a.out)
        print("\nВ .gitignore добавлена строка /" + a.out)

    print("\nФото на сайте: %d из %d." % (len(rows) - len(absent), len(rows)))
    if fixed:
        print("Взяты правленые версии (_up):\n  " + "\n  ".join(fixed))
    if spare:
        print("Снимка из таблицы нет, стоит запасной: " + ", ".join(spare))
    if absent:
        print("Без фото (блок на сайте скрыт):\n  " + "\n  ".join(absent))
    print("\nГотово: %s, %.1f МБ" % (out, out.stat().st_size / 1048576))
    print("WordPress: Внешний вид → Темы → Добавить → Загрузить тему.")


if __name__ == "__main__":
    main()
