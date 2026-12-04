# Moodle cho bản demo

## Đang dùng: Moodle có sẵn trên WampServer
| Mục | Giá trị |
|---|---|
| Phiên bản | Moodle 5.3.1 (Build 20261112) |
| Mã nguồn | `C:\wamp64\www\moodle` (gốc web là `public\`) |
| Dữ liệu | `C:\wamp64\moodledata` |
| Cơ sở dữ liệu | MySQL trong WampServer, CSDL `moodle`, tiền tố bảng `mdl_` |
| Địa chỉ chính (`wwwroot`) | `https://desktop-9kv485n.tail02f60b.ts.net` (qua Tailscale) |
| Địa chỉ trên máy | `http://127.0.0.1:8081` (dùng thử trên máy, không chuyển hướng); `http://moodle.local` tự chuyển về địa chỉ chính |

- **Bật/tắt:** dùng biểu tượng WampServer ở khay hệ thống.
- **Vì sao không dùng Docker:** máy đã có sẵn Moodle 5.3.1 chạy tốt trên WAMP và đã có địa chỉ Tailscale để chia sẻ.

## Dự phòng: Docker (chưa dùng)
`docker-compose.yml` và `.env.example` là cấu hình Docker tương đương, gồm Moodle 5.3 và PostgreSQL 17.
- **Dùng khi nào:** khi cần dựng Moodle trên máy khác hoặc trên máy chủ thật, cho đồng nhất.
- **Cách dùng:** sao chép `.env.example` thành `.env`, điền mật khẩu, rồi chạy `docker compose up -d`.

## Lưu ý an toàn
- Nếu bật **Tailscale Funnel**, trang Moodle mở công khai ra Internet; nếu chỉ dùng **Tailscale Serve**, chỉ máy trong mạng Tailscale của bạn vào được. Hãy kiểm tra mình đang dùng chế độ nào.
- Tài khoản admin cần mật khẩu mạnh.
- **Không đưa `config.php` của Moodle lên GitHub**, vì file này chứa mật khẩu CSDL. Hiện mã nguồn Moodle nằm ngoài thư mục dự án nên không có nguy cơ này.

## Khoá Canva trên Moodle (dựng ngày 04/12/2026)
| Thành phần | Vị trí |
|---|---|
| Plugin `local_edtech` (ếch Tếch, chuỗi ngày học, sao, thẻ bảo vệ, ôn tập kiểu Anki, 4 bảng xếp hạng, góp ý, đăng ký theo vai trò, duyệt giáo viên, lời thoại video, trang cá nhân) | `plugins/local_edtech` |
| Plugin `block_edtech` (cột phải: ôn tập, chuỗi, huy hiệu, bảng xếp hạng) | `plugins/block_edtech` |
| Script dựng khoá id 5 (chạy lặp lại được) và nội dung chữ | `build/build_course.php`, `build/content.php` |
| Tài khoản thử `hv_demo` (mật khẩu trong `.env`) | `build/test_accounts.php [--reset]` |
| Phông Be Vietnam Pro cho PDF chứng nhận (chép phông chuẩn sang `moodledata/fonts` rồi thêm Be Vietnam Pro) | `build/install_pdf_fonts.php` |
| Giao diện LMS (cùng ngôn ngữ với landing: Nunito, teal #00C4CC + tím #5A32FA, nút 3D, thẻ viền 2px, icon Lucide, logo thật trên thanh trên). Nằm trong `styles.css`; phần "Lớp phủ Moodle" đổi nút, thẻ, biểu mẫu, thanh trên của Moodle; trang đăng nhập thay khối "500M users" bằng nền thương hiệu. Icon: chạy `python 09_CongNghe/tools/lms_icons.py` sau khi thêm icon | `plugins/local_edtech/styles.css`, `templates/icons.mustache` |
| 78 bản dịch tiếng Việt còn thiếu trong Moodle 5.3 (ghi vào `moodledata/lang/vi_local`) | `build/vi_local_strings.php` |

Cập nhật sau khi sửa mã (nếu trình duyệt vẫn hiện CSS cũ thì tải lại cứng; Moodle đặt tên file CSS theo số phiên bản chung):
```
python 09_CongNghe/moodle/deploy.py
C:\wamp64\bin\php\php8.3.28\php.exe -d max_input_vars=5000 C:\wamp64\www\moodle\admin\cli\upgrade.php --non-interactive
C:\wamp64\bin\php\php8.3.28\php.exe C:\wamp64\www\moodle\admin\cli\purge_caches.php
```
Chạy lại script dựng khoá: `php -d max_input_vars=5000 09_CongNghe/moodle/build/build_course.php` (thêm `--rebuild-items` để dựng lại chương và câu hỏi trong video; sẽ mất tiến độ video của học viên).

**Truy cập thử trên máy:** `config.php` có thêm khối cho `http://127.0.0.1:8081` dùng địa chỉ cục bộ (chỉ khớp yêu cầu từ chính máy này). Bản cũ: `config.php.bak-20261204`. Ghi chú đầy đủ: `GHI_CHU_TRIEN_KHAI_KHOA_CANVA.docx` ở thư mục gốc dự án.

## Dựng lại khoá trên máy mới
Nội dung khoá (module, bài, video tương tác, câu hỏi, huy hiệu, chứng nhận) nằm trong CSDL Moodle. Repo chuyển nó giữa các máy bằng hai thứ:
- `khoa-hoc/khoa-canva-YYYY-MM-DD.mbz`: bản sao lưu khoá **không kèm người dùng** (không học viên, bài nộp, log, điểm).
- `build/site_settings.json`: cài đặt cấp site mà `.mbz` không chứa: theme, logo, màu, chân trang, favicon, menu, đăng nhập/đăng ký, cài đặt `local_edtech`, `customcert`, `block_xp`, trường hồ sơ "vai trò", nhóm lộ trình. File này không có mật khẩu hay token.

Các bước dưới đây ví dụ trên WampServer, PHP ở `C:\wamp64\bin\php\php8.3.28\php.exe`. Moodle cài chỗ khác thì đặt biến môi trường `MOODLE_DIR` (cả script PHP lẫn `deploy.py` đều đọc biến này).
1. Cài **Moodle 5.3.1** (cùng bản hoặc mới hơn) và các plugin trong [`PLUGINS.md`](PLUGINS.md).
2. Kéo repo về rồi cài hai plugin của CLB: chạy `python 09_CongNghe/moodle/deploy.py`, sau đó `php -d max_input_vars=5000 <moodle>/admin/cli/upgrade.php --non-interactive`.
3. Khôi phục khoá và nạp cài đặt site:
   ```
   php 09_CongNghe/moodle/build/restore_course.php
   ```
   Script tự lấy file `.mbz` mới nhất trong `khoa-hoc/`, tạo khoá `CANVA-EDTECH-01`, rồi chạy `import_site_settings.php`. Nếu máy đã có khoá này thì thêm `--replace`: nội dung cũ bị xoá và khôi phục đè, ghi danh được giữ.
4. Tuỳ chọn:
   - phông Be Vietnam Pro cho PDF chứng nhận: `build/install_pdf_fonts.php`;
   - 78 bản dịch tiếng Việt còn thiếu: `build/vi_local_strings.php`;
   - tài khoản thử: `build/review_accounts.php` (mật khẩu đặt trong `.env` trên máy bạn).
5. Chạy `php <moodle>/admin/cli/purge_caches.php` rồi mở khoá.

`build_course.php` chạy được trên mọi máy:
- Tìm khoá theo shortname. Muốn đổi khoá thì đặt biến `EDTECH_COURSE`.
- Tìm hoạt động theo idnumber: WELCOME, GUIDE, L1.1 = bài, P1.1 = trang đọc, Q1.1 = kiểm tra, CL1.1 = phiếu, A1.1 = nộp bài...
- Thiếu plugin tuỳ chọn (Boost Union, customcert, XP, Completion Progress) thì bỏ qua phần đó và cảnh báo.

**Khi thêm hoạt động mới, hãy đặt Mã ID (idnumber)** để script tìm được.

## Quy trình làm chung (hai người, một khoá)
1. Trước khi sửa: chạy `git pull`, rồi `php 09_CongNghe/moodle/build/restore_course.php --replace` để máy mình giống bản mới nhất.
2. Sửa khoá trên Moodle, hoặc sửa `build_course.php` rồi chạy lại.
3. Xuất lại:
   ```
   php 09_CongNghe/moodle/build/backup_course.php          # ra khoa-hoc/khoa-canva-<ngày>.mbz
   php 09_CongNghe/moodle/build/export_site_settings.php   # cập nhật build/site_settings.json
   ```
   Xoá các file `.mbz` cũ hơn trong `khoa-hoc/` (git đã giữ lịch sử).
4. Tạo nhánh riêng, commit, đẩy lên, mở Pull Request vào `main`. **Không đẩy thẳng `main`.**
5. Người kia duyệt PR và gộp, rồi làm lại bước 1.

Nếu hai người cùng sửa khoá một lúc thì bản sau ghi đè bản trước, vì file `.mbz` không gộp được như mã. Hãy hẹn nhau: một người sửa, người kia chờ PR được gộp.

Dung lượng file `.mbz`:
- dưới 50 MB: commit thẳng (hiện khoảng 10 MB);
- 50–100 MB: dùng Git LFS (`git lfs track "*.mbz"`);
- trên 100 MB: không commit, đính vào GitHub Release và ghi link ở đây.

**Không bao giờ đưa lên repo:**
- `config.php` của Moodle, `.env`, mật khẩu CSDL;
- token và khoá bí mật (Tailscale, SMTP, Google OAuth);
- thư mục `moodledata`;
- file dump CSDL (`*.sql`).

Bản dump CSDL để ở `C:\Users\<bạn>\MoodleBackups\`, ngoài thư mục dự án.
