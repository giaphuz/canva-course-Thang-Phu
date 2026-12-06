# Cách chạy: python 09_CongNghe/tools/tachnen_icon3d.py 06_TaiNguyenChung/Icon3D/goc 06_TaiNguyenChung/Icon3D
"""Tách nền trắng của ảnh xem trước 3dicons: chỉ vùng trắng NỐI VỚI MÉP ảnh mới thành trong suốt
(giữ phần sáng bên trong icon), viền chuyển tiếp dùng color-to-alpha để không bị quầng trắng."""
import sys, glob, os
from collections import deque
from PIL import Image, ImageFilter
import numpy as np

src, out = sys.argv[1], sys.argv[2]
os.makedirs(out, exist_ok=True)
for f in sorted(glob.glob(os.path.join(src, '*.webp'))):
    im = np.asarray(Image.open(f).convert('RGB')).astype(np.float32)
    h, w, _ = im.shape
    mn = im.min(axis=2)
    near = mn >= 236                      # gần trắng
    bg = np.zeros((h, w), bool)
    q = deque()
    for x in range(w):
        for y in (0, h - 1):
            if near[y, x] and not bg[y, x]: bg[y, x] = True; q.append((y, x))
    for y in range(h):
        for x in (0, w - 1):
            if near[y, x] and not bg[y, x]: bg[y, x] = True; q.append((y, x))
    while q:
        y, x = q.popleft()
        for dy, dx in ((1,0),(-1,0),(0,1),(0,-1)):
            ny, nx = y+dy, x+dx
            if 0 <= ny < h and 0 <= nx < w and not bg[ny, nx] and near[ny, nx]:
                bg[ny, nx] = True; q.append((ny, nx))
    # dải viền 3px quanh nền: color-to-alpha (trắng) để mép mềm
    bgimg = Image.fromarray((bg * 255).astype(np.uint8))
    band = np.asarray(bgimg.filter(ImageFilter.MaxFilter(7))) > 0
    band &= ~bg
    alpha = np.full((h, w), 255.0)
    alpha[bg] = 0
    a = (255 - mn) / 255.0                 # độ "không trắng"
    a = np.clip(a * 1.15, 0, 1)
    alpha[band] = np.minimum(255, a[band] * 255)
    rgb = im.copy()
    sel = band & (alpha > 0)
    al = (alpha[sel] / 255.0)[:, None]
    rgb[sel] = np.clip((im[sel] - 255 * (1 - al)) / np.maximum(al, 1e-3), 0, 255)
    rgba = np.dstack([rgb, alpha]).astype(np.uint8)
    img = Image.fromarray(rgba, 'RGBA')
    bbox = img.getbbox()
    img = img.crop(bbox)
    side = max(img.size); pad = int(side * 0.04)
    canvas = Image.new('RGBA', (side + 2*pad, side + 2*pad), (0, 0, 0, 0))
    canvas.paste(img, ((canvas.width - img.width)//2, (canvas.height - img.height)//2))
    name = os.path.splitext(os.path.basename(f))[0]
    canvas.resize((256, 256), Image.LANCZOS).save(os.path.join(out, name + '.png'))
    canvas.resize((128, 128), Image.LANCZOS).save(os.path.join(out, name + '.webp'), 'WEBP', quality=88, method=6)
    print(name, canvas.size)
