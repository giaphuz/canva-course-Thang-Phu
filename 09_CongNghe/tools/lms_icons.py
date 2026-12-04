"""Tạo sprite icon Lucide cho giao diện LMS (plugin local_edtech).

Chạy:  python 09_CongNghe/tools/lms_icons.py

- Icon gốc (ISC, https://lucide.dev) dùng chung thư mục với landing: landing/assets/icons-src/<tên>.svg.
- Ghi ra plugins/local_edtech/templates/icons.mustache (được chrome.mustache nhúng một lần mỗi trang).
- Dùng trong template/JS:  <svg class="edtech-i"><use href="#edt-i-<tên>"/></svg>
- Thêm icon: chép .svg vào icons-src, thêm tên vào ICONS bên dưới, chạy lại.
"""
import re
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
SRC = ROOT / "landing" / "assets" / "icons-src"
OUT = ROOT / "moodle" / "plugins" / "local_edtech" / "templates" / "icons.mustache"

ICONS = [
    "flame", "star", "shield", "shield-check", "medal", "trending-up", "timer", "trophy", "target", "brain",
    "party-popper", "graduation-cap", "presentation", "sparkles", "lock", "check", "sun", "moon", "monitor",
    "message-circle", "life-buoy", "bug", "hourglass", "undo-2", "circle-check", "chevron-right", "award",
    "house", "book-open", "play", "list-checks", "pencil-ruler", "file-text", "user-round", "chart-column", "chevron-down", "arrow-right", "x",
]

symbols = []
for name in ICONS:
    svg = (SRC / f"{name}.svg").read_text(encoding="utf-8")
    inner = re.search(r"<svg[^>]*>(.*)</svg>", svg, re.S).group(1)
    inner = re.sub(r"\s+", " ", re.sub(r"<!--.*?-->", "", inner)).strip()
    symbols.append(f'<symbol id="edt-i-{name}" viewBox="0 0 24 24">{inner}</symbol>')

OUT.write_text(
    "{{!\n    @template local_edtech/icons\n\n"
    "    Bộ icon Lucide (ISC) dạng sprite, tạo bằng 09_CongNghe/tools/lms_icons.py. Đừng sửa tay.\n}}\n"
    '<svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" style="position:absolute" aria-hidden="true">'
    + "".join(symbols) + "</svg>\n",
    encoding="utf-8",
)
print(f"{len(ICONS)} icon -> {OUT}")
