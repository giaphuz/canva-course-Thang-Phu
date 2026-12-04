"""Nhúng bộ icon Lucide vào các trang landing dưới dạng SVG sprite.

Chạy:  python 09_CongNghe/tools/inline_icons.py

- Icon gốc (ISC, https://lucide.dev) nằm ở landing/assets/icons-src/<tên>.svg.
- Script quét các trang landing, thấy `#i-<tên>` hoặc icon("<tên>") nào thì đưa icon đó
  vào sprite, thay vào khoảng giữa <!--ICONS--> và <!--/ICONS-->.
- Chạy lại nhiều lần vẫn cho cùng kết quả. Muốn thêm icon: chép file .svg vào icons-src
  (tải từ https://cdn.jsdelivr.net/npm/lucide-static@latest/icons/<tên>.svg), dùng trong HTML, rồi chạy lại.
"""
import re
import sys
from pathlib import Path

LANDING = Path(__file__).resolve().parent.parent / "landing"
SRC = LANDING / "assets" / "icons-src"
PAGES = sorted(LANDING.glob("*.html"))
SCRIPTS = sorted((LANDING / "assets").glob("*.js"))

used = set()
for f in PAGES + SCRIPTS:
    text = f.read_text(encoding="utf-8")
    used |= set(re.findall(r"#i-([a-z0-9-]+)", text))
    used |= set(re.findall(r'icon\("([a-z0-9-]+)"\)', text))

missing = sorted(n for n in used if not (SRC / f"{n}.svg").exists())
if missing:
    sys.exit("Thiếu icon trong icons-src: " + ", ".join(missing))

symbols = []
for name in sorted(used):
    svg = (SRC / f"{name}.svg").read_text(encoding="utf-8")
    inner = re.search(r"<svg[^>]*>(.*)</svg>", svg, re.S).group(1)
    inner = re.sub(r"\s+", " ", re.sub(r"<!--.*?-->", "", inner)).strip()
    symbols.append(f'<symbol id="i-{name}" viewBox="0 0 24 24">{inner}</symbol>')

sprite = ('<!--ICONS--><svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute" aria-hidden="true">'
          + "".join(symbols) + "</svg><!--/ICONS-->")

for page in PAGES:
    html = page.read_text(encoding="utf-8")
    new = re.sub(r"<!--ICONS-->.*?<!--/ICONS-->", lambda _: sprite, html, flags=re.S)
    if new != html:
        page.write_text(new, encoding="utf-8")
    print(f"{page.name}: {len(used)} icon, sprite {len(sprite)} ký tự")
