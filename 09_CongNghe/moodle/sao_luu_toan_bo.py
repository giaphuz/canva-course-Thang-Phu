"""Sao lưu TOÀN BỘ Moodle đủ 3 thành phần (theo bài thực hành P3 Backup & Restore):
  1. Cơ sở dữ liệu     -> csdl.sql.gz        (mysqldump, không khoá bảng)
  2. moodledata        -> moodledata.zip     (bỏ bộ nhớ đệm / tệp tạm: Moodle tự tạo lại)
  3. Mã nguồn Moodle   -> ma-nguon.zip       (gồm config.php và mọi plugin đang cài)
Kèm KHOI_PHUC.md hướng dẫn khôi phục từng bước.

Chạy tay:   python 09_CongNghe/moodle/sao_luu_toan_bo.py
Chạy tự động: lịch Windows "EdTech Moodle SaoLuu" (Chủ nhật 03:00), tạo bằng:
    python 09_CongNghe/moodle/sao_luu_toan_bo.py --cai-lich

Kết quả ở 07_SaoLuu/Moodle/ToanBo/<ngày-giờ>/ (không lên GitHub). Giữ 4 bản gần nhất, bản cũ hơn tự xoá.
Nên chép thư mục ToanBo lên Drive: bản sao lưu nằm cùng máy thì hỏng máy là mất cả hai.
Thư mục ToanBo có mật khẩu cơ sở dữ liệu (trong config.php) và dữ liệu học viên: không chia sẻ công khai.
"""
import datetime as dt
import gzip
import json
import os
import shutil
import subprocess
import sys
import zipfile
from pathlib import Path

HERE = Path(__file__).resolve().parent
PROJECT = HERE.parent.parent
OUT_ROOT = PROJECT / "07_SaoLuu" / "Moodle" / "ToanBo"
MOODLE = Path(os.environ.get("MOODLE_DIR", r"C:\wamp64\www\moodle"))
PHP = Path(os.environ.get("PHP_EXE", r"C:\wamp64\bin\php\php8.3.28\php.exe"))
KEEP = 4
TASK = "EdTech Moodle SaoLuu"

# Thư mục trong moodledata Moodle tự tạo lại, không cần sao lưu.
SKIP_DATA = {"cache", "localcache", "temp", "sessions", "trashdir", "lock", "muc"}
# Tệp đã nén sẵn: lưu nguyên để nhanh.
STORED = {".mp4", ".webm", ".mov", ".mp3", ".m4a", ".mbz", ".zip", ".gz", ".jpg", ".jpeg", ".png", ".webp", ".gif", ".pdf", ".woff", ".woff2"}


def log(msg: str) -> None:
    line = f"[{dt.datetime.now():%Y-%m-%d %H:%M:%S}] {msg}"
    print(line, flush=True)
    with open(OUT_ROOT / "nhat-ky.txt", "a", encoding="utf-8") as f:
        f.write(line + "\n")


def moodle_config() -> dict:
    """Đọc cấu hình kết nối từ config.php của Moodle (không in mật khẩu ra màn hình)."""
    code = ("define('CLI_SCRIPT',1);define('ABORT_AFTER_CONFIG',1);require '" + str(MOODLE / "config.php").replace("\\", "/") + "';"
            "echo json_encode(['host'=>$CFG->dbhost,'name'=>$CFG->dbname,'user'=>$CFG->dbuser,'pass'=>$CFG->dbpass,"
            "'port'=>$CFG->dboptions['dbport']??'','data'=>$CFG->dataroot,'www'=>$CFG->wwwroot,'type'=>$CFG->dbtype]);")
    out = subprocess.run([str(PHP), "-r", code], capture_output=True, text=True, check=True).stdout
    return json.loads(out[out.index("{"):])


def find_mysqldump() -> Path:
    for base in sorted((Path(r"C:\wamp64\bin\mysql")).glob("mysql*"), reverse=True):
        exe = base / "bin" / "mysqldump.exe"
        if exe.exists():
            return exe
    found = shutil.which("mysqldump")
    if not found:
        sys.exit("Không tìm thấy mysqldump.exe")
    return Path(found)


def dump_db(cfg: dict, dest: Path) -> None:
    env = dict(os.environ, MYSQL_PWD=cfg["pass"] or "")
    cmd = [str(find_mysqldump()), "-h", cfg["host"] or "localhost", "-u", cfg["user"], "--single-transaction", "--quick",
           "--routines", "--default-character-set=utf8mb4", cfg["name"]]
    if cfg["port"]:
        cmd[1:1] = ["-P", str(cfg["port"])]
    with subprocess.Popen(cmd, stdout=subprocess.PIPE, stderr=subprocess.PIPE, env=env) as p, gzip.open(dest, "wb", 6) as gz:
        shutil.copyfileobj(p.stdout, gz, 1024 * 1024)
        err = p.stderr.read().decode("utf-8", "replace")
    if p.returncode:
        raise RuntimeError("mysqldump lỗi: " + err.strip())


def zip_dir(src: Path, dest: Path, skip_top: set = frozenset(), skip_names: set = frozenset()) -> int:
    n = 0
    with zipfile.ZipFile(dest, "w", zipfile.ZIP_DEFLATED, compresslevel=6, allowZip64=True) as z:
        for root, dirs, files in os.walk(src):
            rel = Path(root).relative_to(src)
            if rel == Path("."):
                dirs[:] = [d for d in dirs if d not in skip_top]
            dirs[:] = [d for d in dirs if d not in skip_names]
            for name in files:
                p = Path(root) / name
                arc = str(rel / name)
                kind = zipfile.ZIP_STORED if p.suffix.lower() in STORED else zipfile.ZIP_DEFLATED
                try:
                    z.write(p, arc, compress_type=kind)
                    n += 1
                except (PermissionError, FileNotFoundError):
                    pass  # tệp đang bị khoá / vừa bị xoá: bỏ qua
    return n


GUIDE = """# Khôi phục Moodle từ bản sao lưu này

Bản sao lưu ngày {when}. Moodle gốc: {www}

## Cần có
WampServer (hoặc máy chủ có PHP 8.3 + MySQL/MariaDB), 3 tệp trong thư mục này.

## Các bước (giống bài thực hành P3)
1. **Bật chế độ bảo trì** ở Moodle đang chạy (nếu còn chạy): `php admin/cli/maintenance.php --enable`.
2. **Mã nguồn**: giải nén `ma-nguon.zip` vào thư mục web mới, ví dụ `C:\\wamp64\\www\\moodle` (hoặc `...\\newlms`).
3. **moodledata**: giải nén `moodledata.zip` vào thư mục dữ liệu, ví dụ `C:\\wamp64\\moodledata`.
   (Thư mục cache, temp, sessions không có trong bản sao: Moodle tự tạo lại.)
4. **Cơ sở dữ liệu**: tạo cơ sở dữ liệu trống (utf8mb4), ví dụ `moodle`, rồi nhập:
   - phpMyAdmin: chọn cơ sở dữ liệu → Import → chọn `csdl.sql.gz` → Import; hoặc
   - lệnh: `gzip -dc csdl.sql.gz | mysql -u root -p moodle`
5. **Sửa `config.php`** trong mã nguồn: `$CFG->dbname`, `$CFG->dbuser`, `$CFG->dbpass`, `$CFG->wwwroot` (địa chỉ mới), `$CFG->dataroot` (thư mục bước 3).
   Nếu chỉ thử nghiệm bên cạnh bản thật: thêm `$CFG->noemailever = true;` để bản thử không gửi thư cho học viên.
6. **Nếu địa chỉ web đổi** (khác `{www}`, ví dụ lên tên miền riêng hoặc máy chủ mới): đổi mọi link cũ nằm trong bài học,
   ảnh, trang… sang địa chỉ mới bằng công cụ "Tìm và thay" của Moodle. **Sao lưu trước khi chạy.**
   - Web: `<địa chỉ mới>/admin/tool/replace/index.php`
   - Lệnh: `php admin/tool/replace/cli/replace.php --search=//<địa chỉ cũ, bỏ https:> --replace=//<địa chỉ mới> --shorten --non-interactive`
   Vẫn giữ địa chỉ cũ (chỉ khôi phục tại chỗ) thì bỏ qua bước này.
7. **Nếu đây là BẢN SAO để thử** (bản thật vẫn chạy song song): xoá mã nhận diện site để bản sao không bị coi là cùng
   một site với bản thật: `DELETE FROM mdl_config WHERE name = 'siteidentifier';` (đổi `mdl_` nếu `$CFG->prefix` khác).
   Khôi phục thay cho bản thật thì KHÔNG xoá.
8. Mở trình duyệt vào địa chỉ mới, đăng nhập admin. Chạy `php admin/cli/purge_caches.php`.
9. Tắt bảo trì: `php admin/cli/maintenance.php --disable`.

Tham khảo: docs.moodle.org/403/en/Site_restore, .../Moodle_migration, .../Search_and_replace_tool.

## Chỉ cần lấy lại một khoá?
Dùng tệp `.mbz` trong `07_SaoLuu/Moodle/TuDong` (sao lưu tự động hằng đêm của Moodle):
Quản trị trang → Khoá học → Khôi phục khoá học → tải tệp .mbz lên.
"""


def run() -> None:
    OUT_ROOT.mkdir(parents=True, exist_ok=True)
    stamp = dt.datetime.now().strftime("%Y-%m-%d_%H%M")
    out = OUT_ROOT / stamp
    out.mkdir()
    cfg = moodle_config()
    log(f"Bắt đầu sao lưu toàn bộ -> {out}")

    dump_db(cfg, out / "csdl.sql.gz")
    log(f"  1/3 Cơ sở dữ liệu: {(out / 'csdl.sql.gz').stat().st_size / 1e6:.1f} MB")

    n = zip_dir(Path(cfg["data"]), out / "moodledata.zip", skip_top=SKIP_DATA)
    log(f"  2/3 moodledata: {n} tệp, {(out / 'moodledata.zip').stat().st_size / 1e6:.1f} MB")

    n = zip_dir(MOODLE, out / "ma-nguon.zip", skip_names={".git", "node_modules"})
    log(f"  3/3 Mã nguồn: {n} tệp, {(out / 'ma-nguon.zip').stat().st_size / 1e6:.1f} MB")

    (out / "KHOI_PHUC.md").write_text(GUIDE.format(when=stamp, www=cfg["www"]), encoding="utf-8")

    sets = sorted(p for p in OUT_ROOT.iterdir() if p.is_dir())
    for old in sets[:-KEEP]:
        shutil.rmtree(old, ignore_errors=True)
        log(f"  Xoá bản cũ: {old.name}")
    log("Xong.")


def install_task() -> None:
    py = Path(sys.executable)
    pyw = py.with_name("pythonw.exe")
    exe = pyw if pyw.exists() else py
    tr = f'"{exe}" "{Path(__file__).resolve()}"'
    subprocess.run(["schtasks", "/Create", "/TN", TASK, "/SC", "WEEKLY", "/D", "SUN", "/ST", "03:00", "/TR", tr, "/F"], check=True)
    print(f"Đã tạo lịch Windows '{TASK}': Chủ nhật 03:00. Xem / tắt trong Task Scheduler.")


if __name__ == "__main__":
    if "--cai-lich" in sys.argv:
        install_task()
    else:
        try:
            run()
        except Exception as e:  # ghi lỗi vào nhật ký để biết khi chạy tự động
            OUT_ROOT.mkdir(parents=True, exist_ok=True)
            log(f"LỖI: {e}")
            raise
