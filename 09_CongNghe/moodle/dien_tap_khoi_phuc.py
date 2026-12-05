"""Diễn tập khôi phục (bài thực hành P3): dựng một bản Moodle THỨ HAI từ bản sao lưu toàn bộ, kiểm tra chạy được, rồi dọn.

Bản thật (cổng 8081, link công khai) KHÔNG bị đụng tới. Bản thử:
  mã nguồn  C:\\wamp64\\www\\newlms      dữ liệu  C:\\wamp64\\newlms_data      cơ sở dữ liệu  newlms
  địa chỉ   http://127.0.0.1:8090 (máy chủ PHP có sẵn, chỉ máy này mở được)
Bản thử không bao giờ gửi thư ($CFG->noemailever) và không chạy cron.

  python 09_CongNghe/moodle/dien_tap_khoi_phuc.py            # khôi phục bản mới nhất trong 07_SaoLuu/Moodle/ToanBo, kiểm tra, giữ lại
  python 09_CongNghe/moodle/dien_tap_khoi_phuc.py --xem      # như trên + chạy máy chủ ở http://127.0.0.1:8090 để tự mở xem (Ctrl+C để dừng)
  python 09_CongNghe/moodle/dien_tap_khoi_phuc.py --don-dep  # xoá bản thử (thư mục + cơ sở dữ liệu newlms)
"""
import gzip
import json
import os
import re
import shutil
import subprocess
import sys
import time
import urllib.request
import zipfile
from pathlib import Path

HERE = Path(__file__).resolve().parent
PROJECT = HERE.parent.parent
BACKUPS = PROJECT / "07_SaoLuu" / "Moodle" / "ToanBo"
PHP = Path(os.environ.get("PHP_EXE", r"C:\wamp64\bin\php\php8.3.28\php.exe"))
REAL = Path(r"C:\wamp64\www\moodle")
CODE = Path(r"C:\wamp64\www\newlms")
DATA = Path(r"C:\wamp64\newlms_data")
DB = "newlms"
PORT = 8090
URL = f"http://127.0.0.1:{PORT}"


def say(msg: str) -> None:
    print(msg, flush=True)


def real_db() -> dict:
    code = ("define('CLI_SCRIPT',1);define('ABORT_AFTER_CONFIG',1);require '" + str(REAL / "config.php").replace("\\", "/") + "';"
            "echo json_encode(['host'=>$CFG->dbhost,'user'=>$CFG->dbuser,'pass'=>$CFG->dbpass]);")
    out = subprocess.run([str(PHP), "-r", code], capture_output=True, text=True, check=True).stdout
    return json.loads(out[out.index("{"):])


def mysql_exe() -> Path:
    for base in sorted(Path(r"C:\wamp64\bin\mysql").glob("mysql*"), reverse=True):
        if (base / "bin" / "mysql.exe").exists():
            return base / "bin" / "mysql.exe"
    sys.exit("Không tìm thấy mysql.exe")


def mysql(cfg: dict, sql: str = "", stdin=None, db: str = "") -> None:
    cmd = [str(mysql_exe()), "-h", cfg["host"] or "localhost", "-u", cfg["user"], "--default-character-set=utf8mb4"]
    if sql:
        cmd += ["-e", sql]
    if db:
        cmd.append(db)
    env = dict(os.environ, MYSQL_PWD=cfg["pass"] or "")
    subprocess.run(cmd, stdin=stdin, env=env, check=True)


def clean(cfg: dict) -> None:
    mysql(cfg, f"DROP DATABASE IF EXISTS `{DB}`;")
    for p in (CODE, DATA):
        if p.exists():
            shutil.rmtree(p, ignore_errors=True)
    say(f"Đã xoá bản thử: {CODE}, {DATA}, cơ sở dữ liệu {DB}.")


def restore(cfg: dict, src: Path) -> None:
    if CODE.exists() or DATA.exists():
        sys.exit("Bản thử đã có. Chạy --don-dep trước.")
    say(f"Khôi phục từ {src.name}")
    say("  B2. Giải nén mã nguồn ...")
    with zipfile.ZipFile(src / "ma-nguon.zip") as z:
        z.extractall(CODE)
    say("  B3. Giải nén moodledata ...")
    with zipfile.ZipFile(src / "moodledata.zip") as z:
        z.extractall(DATA)
    say("  B4. Tạo cơ sở dữ liệu newlms và nhập csdl.sql.gz ...")
    mysql(cfg, f"CREATE DATABASE `{DB}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;")
    with gzip.open(src / "csdl.sql.gz", "rb") as gz:
        cmd = [str(mysql_exe()), "-h", cfg["host"] or "localhost", "-u", cfg["user"], "--default-character-set=utf8mb4", DB]
        p = subprocess.Popen(cmd, stdin=subprocess.PIPE, env=dict(os.environ, MYSQL_PWD=cfg["pass"] or ""))
        shutil.copyfileobj(gz, p.stdin, 1024 * 1024)
        p.stdin.close()
        if p.wait():
            sys.exit("Nhập cơ sở dữ liệu lỗi.")
    say("  B5. Sửa config.php (cơ sở dữ liệu, địa chỉ, thư mục dữ liệu, không gửi thư) ...")
    conf = CODE / "config.php"
    s = conf.read_text(encoding="utf-8")
    s = re.sub(r"\$CFG->dbname\s*=\s*'[^']*';", f"$CFG->dbname    = '{DB}';", s)
    s = re.sub(r"\$CFG->wwwroot\s*=\s*'[^']*';[^\n]*", f"$CFG->wwwroot   = '{URL}';", s, count=1)
    s = re.sub(r"\$CFG->sslproxy\s*=\s*true;[^\n]*", "$CFG->sslproxy  = false;", s, count=1)
    s = re.sub(r"\$CFG->dataroot\s*=\s*'[^']*';", "$CFG->dataroot  = '" + str(DATA).replace("\\", "\\\\") + "';", s)
    # Bỏ đoạn đổi địa chỉ theo cổng 8081 của bản thật.
    s = re.sub(r"if \(\(\$_SERVER\['HTTP_HOST'\].*?\n}\n", "", s, flags=re.S)
    s = s.replace("require_once(__DIR__ . '/lib/setup.php');",
                  "// BẢN DIỄN TẬP KHÔI PHỤC: không gửi thư cho học viên thật.\n$CFG->noemailever = true;\n"
                  "require_once(__DIR__ . '/lib/setup.php');")
    conf.write_text(s, encoding="utf-8")
    say("  B6. Bản sao để thử: xoá mã nhận diện site (để không bị coi là cùng một site với bản thật) ...")
    mysql(cfg, "DELETE FROM mdl_config WHERE name = 'siteidentifier';", db=DB)
    say("  B7. Làm mới bộ nhớ đệm ...")
    subprocess.run([str(PHP), str(CODE / "admin" / "cli" / "purge_caches.php")], check=True)


def check() -> bool:
    code = ("define('CLI_SCRIPT',1);require '" + str(CODE / "config.php").replace("\\", "/") + "';"
            "echo json_encode(['www'=>$CFG->wwwroot,'db'=>$CFG->dbname,'data'=>$CFG->dataroot,'mail'=>!empty($CFG->noemailever),"
            "'users'=>$DB->count_records('user',['deleted'=>0]),'courses'=>$DB->count_records('course')-1,"
            "'files'=>$DB->count_records_select('files',\"filename <> '.'\"),"
            "'version'=>get_config('local_edtech','version')]);")
    out = subprocess.run([str(PHP), "-r", code], capture_output=True, text=True).stdout
    info = json.loads(out[out.index("{"):])
    say(f"  Kiểm tra: địa chỉ {info['www']}, cơ sở dữ liệu {info['db']}, không gửi thư: {info['mail']}")
    say(f"            {info['users']} tài khoản, {info['courses']} khoá, {info['files']} tệp, plugin khoá Canva {info['version']}")
    # Tệp trong moodledata khớp với cơ sở dữ liệu?
    code2 = ("define('CLI_SCRIPT',1);require '" + str(CODE / "config.php").replace("\\", "/") + "';"
             "$fs=get_file_storage();$miss=0;$n=0;"
             "foreach($DB->get_records_select('files',\"filename <> '.'\",null,'','id,contenthash',0,400) as $f){$n++;"
             "$p=$CFG->dataroot.'/filedir/'.substr($f->contenthash,0,2).'/'.substr($f->contenthash,2,2).'/'.$f->contenthash;"
             "if(!file_exists($p))$miss++;}echo json_encode(['n'=>$n,'miss'=>$miss]);")
    out2 = subprocess.run([str(PHP), "-r", code2], capture_output=True, text=True).stdout
    f = json.loads(out2[out2.index("{"):])
    say(f"            Tệp thực trong moodledata: thiếu {f['miss']} / {f['n']} tệp đã thử")
    return f["miss"] == 0 and info["db"] == DB and info["mail"]


def serve(keep: bool) -> bool:
    srv = subprocess.Popen([str(PHP), "-S", f"127.0.0.1:{PORT}", "-t", str(CODE / "public")],
                           stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    ok = True
    try:
        time.sleep(2)
        for path, want in (("/login/index.php", "Đăng nhập"), ("/local/edtech/index.php", "Canva")):
            try:
                body = urllib.request.urlopen(URL + path, timeout=120).read().decode("utf-8", "replace")
                good = want in body
            except Exception as e:  # noqa: BLE001
                body, good = str(e), False
            say(f"  Mở {URL}{path}: {'chạy được' if good else 'LỖI'}")
            ok = ok and good
        if keep:
            say(f"\nMở {URL} trong trình duyệt để xem bản thử. Ctrl+C để dừng.")
            srv.wait()
    except KeyboardInterrupt:
        pass
    finally:
        srv.terminate()
    return ok


def main() -> None:
    cfg = real_db()
    if "--don-dep" in sys.argv:
        clean(cfg)
        return
    sets = sorted(p for p in BACKUPS.iterdir() if p.is_dir() and (p / "csdl.sql.gz").exists()) if BACKUPS.exists() else []
    if not sets:
        sys.exit("Chưa có bản sao lưu toàn bộ. Chạy sao_luu_toan_bo.py trước.")
    t0 = time.time()
    restore(cfg, sets[-1])
    ok = check()
    ok = serve("--xem" in sys.argv) and ok
    say(f"\n{'ĐẠT' if ok else 'CHƯA ĐẠT'}: khôi phục trong {time.time() - t0:.0f} giây. Dọn bản thử: --don-dep")


if __name__ == "__main__":
    main()
