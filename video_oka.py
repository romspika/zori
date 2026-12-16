"""Сжимает видео корпуса № 2 для сайта Ока SPA. Исходники не трогает.

Запуск из папки kasimov-zori:
    python video_oka.py

Берёт все .mp4 и .mov из «media/Видео номеров от Артура» и кладёт лёгкие копии с теми же именами
в «media/Видео для сайта». Их загрузите в WordPress: Медиафайлы → Добавить файл.

Необязательно:
    --from "E:\\путь"   другая папка с видео
    --mute              убрать звук
"""
import argparse
import subprocess
import sys
from pathlib import Path

if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8", errors="replace")

HERE = Path(__file__).resolve().parent


def ffmpeg():
    try:
        import imageio_ffmpeg
    except ImportError:
        print("Ставлю ffmpeg: pip install imageio-ffmpeg ...")
        if subprocess.run([sys.executable, "-m", "pip", "install", "imageio-ffmpeg"]).returncode:
            sys.exit("Не удалось поставить. Выполните: python -m pip install imageio-ffmpeg")
        import imageio_ffmpeg
    return imageio_ffmpeg.get_ffmpeg_exe()


def main():
    ap = argparse.ArgumentParser()
    ap.add_argument("--from", dest="src", default=str(HERE / "media" / "Видео номеров от Артура"))
    ap.add_argument("--out", default=str(HERE / "media" / "Видео для сайта"))
    ap.add_argument("--mute", action="store_true")
    a = ap.parse_args()
    src, out = Path(a.src), Path(a.out)
    if not src.is_dir():
        sys.exit("Нет папки: %s\nУкажите её: python video_oka.py --from \"E:\\путь\"" % src)
    files = sorted(p for p in src.iterdir() if p.suffix.lower() in (".mp4", ".mov", ".m4v"))
    if not files:
        sys.exit("В папке нет видео: %s" % src)
    exe = ffmpeg()
    out.mkdir(parents=True, exist_ok=True)
    bad = []
    for p in files:
        dst, tmp = out / (p.stem + ".mp4"), out / "_сжимаю.mp4"
        if dst.exists() and dst.stat().st_mtime >= p.stat().st_mtime:
            print("уже готово  " + dst.name)
            continue
        cmd = [exe, "-y", "-v", "error", "-i", str(p), "-map", "0:v:0", "-map_metadata", "-1",
               # короткая сторона не больше 720, стороны чётные, пропорции те же
               "-vf", "scale='if(gt(iw,ih),-2,min(720,iw))':'if(gt(iw,ih),min(720,ih),-2)',scale=trunc(iw/2)*2:trunc(ih/2)*2,fps=30",
               "-c:v", "libx264", "-preset", "medium", "-crf", "27", "-pix_fmt", "yuv420p", "-movflags", "+faststart"]
        cmd += ["-an"] if a.mute else ["-map", "0:a:0?", "-c:a", "aac", "-b:a", "96k", "-ac", "2"]
        if subprocess.run(cmd + [str(tmp)]).returncode or not tmp.exists():
            bad.append(p.name)
            tmp.unlink(missing_ok=True)
            continue
        tmp.replace(dst)
        print("ok  %-36s %6.1f → %5.1f МБ" % (dst.name, p.stat().st_size / 1048576, dst.stat().st_size / 1048576))
    print("\nГотово: " + str(out))
    if bad:
        print("Не получилось: " + ", ".join(bad))


if __name__ == "__main__":
    main()
