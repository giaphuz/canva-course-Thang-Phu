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
    src = PROJECT / "09_CongNghe" / "landing"
    dst.mkdir(parents=True, exist_ok=True)
    shutil.copy2(PROJECT / "08_UXUI" / "DesignSystem" / "edtech-tokens.css", dst / "edtech-tokens.css")
    cert = PROJECT / "06_TaiNguyenChung" / "ChungNhan" / "Chung_ChungNhan_XemThu_v1.png"
    if cert.exists():
        shutil.copy2(cert, dst / "chung-nhan.png")
    for page in ("index.html", "dang-ky.html"):
        html = (src / page).read_text(encoding="utf-8")
        html = html.replace("../../08_UXUI/DesignSystem/edtech-tokens.css", "edtech-tokens.css")
        html = html.replace("../../06_TaiNguyenChung/ThuongHieu/Logo/edtech-mark.png", "../pix/logo-mark.png")
        html = html.replace("../../06_TaiNguyenChung/ChungNhan/Chung_ChungNhan_XemThu_v1.png", "chung-nhan.png")
        html = re.sub(r"\.\./\.\./06_TaiNguyenChung/ThuongHieu/LinhVat/Sticker/frog-([a-z]+)\.png", r"../pix/frog/\1.webp", html)
        # Cùng máy chủ với Moodle nên dùng đường dẫn tương đối, link công khai nào cũng chạy.
        html = re.sub(r'window\.MOODLE_URL\s*=\s*"[^"]*"', 'window.MOODLE_URL = "/login/index.php"', html)
        left = re.findall(r'(?:src|href)="\.\./\.\./[^"]+"', html)
        if left:
            print("  cảnh báo, còn đường dẫn chưa đổi:", left[:5])
        (dst / page).write_text(html, encoding="utf-8")
    print(f"  landing        -> {dst}")


def main() -> None:
    print("Chép plugin vào", PUBLIC)
    for src, dst in TARGETS.items():
        copy_plugin(src, dst)
    build_landing(PUBLIC / "local" / "edtech" / "landing")
    print("Xong. Chạy upgrade.php rồi purge_caches.php (xem đầu file).")


if __name__ == "__main__":
    main()
