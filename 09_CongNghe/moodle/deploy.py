"""Chép 2 plugin của khoá vào Moodle trên WampServer và dựng trang giới thiệu (landing) vào /local/edtech/landing/.

Chạy:  python 09_CongNghe/moodle/deploy.py
Sau đó: C:\\wamp64\\bin\\php\\php8.3.28\\php.exe C:\\wamp64\\www\\moodle\\admin\\cli\\upgrade.php --non-interactive
        C:\\wamp64\\bin\\php\\php8.3.28\\php.exe C:\\wamp64\\www\\moodle\\admin\\cli\\purge_caches.php
Đổi thư mục Moodle bằng biến môi trường MOODLE_DIR nếu cài chỗ khác.
"""
import os
import re
import shutil
from pathlib import Path

HERE = Path(__file__).resolve().parent
PROJECT = HERE.parent.parent
MOODLE = Path(os.environ.get("MOODLE_DIR", r"C:\wamp64\www\moodle"))
PUBLIC = MOODLE / "public" if (MOODLE / "public").is_dir() else MOODLE

TARGETS = {
    HERE / "plugins" / "local_edtech": PUBLIC / "local" / "edtech",
    HERE / "plugins" / "block_edtech": PUBLIC / "blocks" / "edtech",
}


def copy_plugin(src: Path, dst: Path) -> None:
    if dst.exists():
        shutil.rmtree(dst)
    shutil.copytree(src, dst, ignore=shutil.ignore_patterns("__pycache__", "*.pyc", ".DS_Store"))
    print(f"  {src.name:14s} -> {dst}")


def build_landing(dst: Path) -> None:
    """Trang giới thiệu tĩnh: đổi đường dẫn tài nguyên sang ảnh trong plugin."""
    # Landing đã tự đủ (assets/ nằm trong thư mục landing), nên chép nguyên thư mục.
    src = PROJECT / "09_CongNghe" / "landing"
    if dst.exists():
        shutil.rmtree(dst)
    shutil.copytree(src, dst, ignore=shutil.ignore_patterns("icons-src", "README.md", ".DS_Store"))
    page = dst / "dang-ky.html"
    html = page.read_text(encoding="utf-8")
    # Cùng máy chủ với Moodle nên dùng đường dẫn tương đối, link công khai nào cũng chạy.
    html = re.sub(r'window\.MOODLE_URL\s*=\s*"[^"]*"', 'window.MOODLE_URL = "/login/index.php"', html)
    page.write_text(html, encoding="utf-8")
    print(f"  landing        -> {dst}")


def main() -> None:
    print("Chép plugin vào", PUBLIC)
    for src, dst in TARGETS.items():
        copy_plugin(src, dst)
    build_landing(PUBLIC / "local" / "edtech" / "landing")
    # Câu chữ tiếng Việt chỉnh riêng: Moodle đọc từ <moodledata>/lang/vi_local/.
    # moodledata: biến MOODLE_DATA, hoặc cạnh thư mục Moodle (www/moodledata), hoặc ở gốc WAMP (C:/wamp64/moodledata).
    candidates = [Path(os.environ["MOODLE_DATA"])] if os.environ.get("MOODLE_DATA") else []
    candidates += [MOODLE.parent / "moodledata", MOODLE.parent.parent / "moodledata"]
    data = next((c for c in candidates if c.is_dir()), candidates[0])
    local_lang = HERE / "lang-vi-local"
    if data.is_dir() and local_lang.is_dir():
        out = data / "lang" / "vi_local"
        out.mkdir(parents=True, exist_ok=True)
        for f in local_lang.glob("*.php"):
            shutil.copy2(f, out / f.name)
        print("  lang-vi-local  ->", out)
    elif local_lang.is_dir():
        print("  cảnh báo: không thấy thư mục moodledata, chưa chép lang-vi-local (đặt biến MOODLE_DATA)")
    print("Xong. Chạy upgrade.php rồi purge_caches.php (xem đầu file).")


if __name__ == "__main__":
    main()
