"""Обработка одного снимка для сайта Ока SPA. Используется из build_oka.py, отдельно запускать не нужно."""
import math

from PIL import Image, ImageEnhance, ImageOps


def defish(im, fov=115.0, k=0.9, grid=(36, 24)):
    """Выпрямляет кадр, снятый «рыбьим глазом»: стены и окна становятся ровными, края немного обрезаются.

    fov — угол съёмки по диагонали в градусах, k — сила исправления (1 — полностью прямые линии).
    """
    w, h = im.size
    fs = math.hypot(w, h) / 2 / (2 * math.sin(math.radians(fov) / 4))

    def out_r(rs):                     # радиус на исходнике -> радиус на результате (в единицах fs)
        return math.tan(k * 2 * math.asin(rs / (2 * fs))) / k

    def src_r(r):                      # обратное преобразование
        return 2 * fs * math.sin(math.atan(k * r) / k / 2)

    hw, hh = out_r(w / 2) * 0.97, out_r(h / 2) * 0.985
    ow = w
    oh = int(round(ow * hh / hw))

    def src(x, y):
        u, v = (x / ow * 2 - 1) * hw, (y / oh * 2 - 1) * hh
        r = math.hypot(u, v)
        s = src_r(r) / r if r > 1e-9 else fs
        return u * s + w / 2, v * s + h / 2

    gx, gy = grid
    xs = [round(ow * i / gx) for i in range(gx + 1)]
    ys = [round(oh * j / gy) for j in range(gy + 1)]
    mesh = []
    for j in range(gy):
        for i in range(gx):
            x0, x1, y0, y1 = xs[i], xs[i + 1], ys[j], ys[j + 1]
            quad = src(x0, y0) + src(x0, y1) + src(x1, y1) + src(x1, y0)
            mesh.append(((x0, y0, x1, y1), quad))
    return im.transform((ow, oh), Image.MESH, mesh, Image.BICUBIC)


def warm(im, amount=0.5):
    """Тёплый вечерний тон для первого экрана."""
    tone = ImageOps.colorize(ImageOps.grayscale(im), black="#1c0e10", mid="#a6512f", white="#ffdcb4", midpoint=118)
    return ImageEnhance.Color(Image.blend(im, tone, amount)).enhance(1.08)


def apply_ops(im, ops):
    """ops — список вида ['fish', 'left:0.49', 'flip']."""
    for op in ops:
        name, _, arg = op.partition(":")
        w, h = im.size
        if name == "fish":
            im = defish(im, *[float(a) for a in arg.split(",")] if arg else [])
        elif name in ("left", "right"):                     # половина склейки из двух кадров
            x = int(w * float(arg or 0.5))
            im = im.crop((0, 0, x - 6, h)) if name == "left" else im.crop((x + 6, 0, w, h))
        elif name == "crop":                                # доли: слева, сверху, справа, снизу
            a, b, c, d = [float(v) for v in arg.split(",")]
            im = im.crop((int(w * a), int(h * b), int(w * c), int(h * d)))
        elif name == "flip":
            im = ImageOps.mirror(im)
        elif name == "warm":
            im = warm(im, float(arg or 0.5))
        elif name == "bright":
            im = ImageEnhance.Brightness(im).enhance(float(arg or 1.1))
        else:
            raise ValueError("неизвестная операция: " + op)
    return im
