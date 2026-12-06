# Môi trường và plugin của khoá Canva

Kiểm kê ngày 04/12/2026 trên máy dựng khoá gốc. Máy khác cần **cùng phiên bản Moodle** và **các plugin bên dưới** (bằng hoặc mới hơn) thì mới khôi phục được file `.mbz`.

## Phần mềm nền
| Thành phần | Phiên bản |
|---|---|
| Moodle | 5.3.1 (Build: 20261112), `$version = 2026100501` |
| PHP | 8.3.28 (ZTS, x64), cần `max_input_vars >= 5000` khi nâng cấp |
| CSDL | MySQL 8.4.7 (WampServer), tiền tố bảng `mdl_` |
| Máy chủ web | WampServer 64 bit (Apache) |

## Plugin ngoài lõi
| Plugin | Phiên bản (version / release) | Dùng để làm gì | Nguồn tải |
|---|---|---|---|
| `mod_interactivevideo` | 2026111000 / 2.4 | Video tương tác: chương, câu hỏi, nội dung chèn | https://moodle.org/plugins/mod_interactivevideo |
| ↳ `ivplugin_chapter`, `ivplugin_contentbank`, `ivplugin_iframe`, `ivplugin_richtext`, `ivplugin_skipsegment` | đi kèm | Kiểu mục trong video | Có sẵn trong gói `mod_interactivevideo` |
| `mod_customcert` | 2026100505 / 5.3.5 | Chứng nhận PDF | https://moodle.org/plugins/mod_customcert |
| ↳ 18 `customcertelement_*` | đi kèm | Thành phần trên chứng nhận | Có sẵn trong gói `mod_customcert` |
| `theme_boost_union` | 2026100503 / v5.3-r3 | Giao diện site (logo, màu, chân trang, favicon) | https://moodle.org/plugins/theme_boost_union |
| `block_xp` | 2026100300 / 21.0 | Level Up XP | https://moodle.org/plugins/block_xp |
| `block_completion_progress` | 2026101200 | Thanh tiến độ hoàn thành | https://moodle.org/plugins/block_completion_progress |
| `mod_checklist` | 2026092500 / 4.1.0.9 | Danh sách việc cần làm | https://moodle.org/plugins/mod_checklist |
| `local_edtech` | xem `plugins/local_edtech/version.php` | Ếch Tếch, chuỗi ngày học, sao, ôn tập, xếp hạng, trang giới thiệu, đăng nhập/đăng ký | Repo này: `09_CongNghe/moodle/plugins/local_edtech` |
| `block_edtech` | xem `plugins/block_edtech/version.php` | Cột phải "Góc học tập" | Repo này: `09_CongNghe/moodle/plugins/block_edtech` |

Cài plugin tải từ Moodle Plugins Directory: chọn đúng bản cho Moodle 5.3, giải nén vào thư mục tương ứng trong `public/` (`mod/`, `theme/`, `blocks/`), rồi chạy `admin/cli/upgrade.php`. Hai plugin của CLB thì chạy `python 09_CongNghe/moodle/deploy.py`.

## Khoá học
| Mục | Giá trị |
|---|---|
| Id trên máy gốc | 5 (máy khác sẽ khác, script tìm theo shortname) |
| Shortname | `CANVA-EDTECH-01` |
| Tên đầy đủ | Canva Thực Chiến: Từ mẫu có sẵn đến sản phẩm của riêng bạn |
| Số hoạt động | 76 |
| Dung lượng tệp | khoảng 10,8 MB (3 video tương tác 7,4 MB, ảnh huy hiệu 1,8 MB, còn lại là ảnh bìa, SCORM, H5P, ảnh chứng nhận) |

## Đơn vào khoá (từ 05/12/2026)
Học viên mới **không vào thẳng khoá** nữa: đăng ký xong là gửi đơn, admin hoặc giáo viên của khoá duyệt. Học viên cũ giữ nguyên.

| Việc | Ở đâu |
|---|---|
| Học viên gửi / sửa / huỷ đơn | Tổng quan khoá học → mục **Các khoá của CLB** (`/local/edtech/tongquan.php#cac-khoa`). Khi đăng ký có 2 ô không bắt buộc: "Bạn biết khoá qua đâu?" và "Ghi chú cho người duyệt". |
| Duyệt đơn | `/local/edtech/requests.php` (admin: Quản trị trang → Plugin cục bộ → Khoá Canva → Đơn vào khoá; giáo viên: menu "Xem thêm" trong khoá). Lọc theo khoá, trạng thái, nguồn, tìm chữ (ví dụ "cô Lan"); duyệt / từ chối đã chọn; **Duyệt tất cả đang lọc**. |
| Duyệt bằng Excel | Trên trang Đơn vào khoá: Tải Excel → điền cột **Duyệt** (CÓ / KHÔNG, để trống là bỏ qua; cột Lời nhắn gửi kèm khi từ chối) → Tải lên → xem trước → Áp dụng. |
| Thời gian nhận đơn, số chỗ | `/local/edtech/coursecfg.php?id=<id khoá>` (link "Cài đặt nhận đơn" trên thẻ khoá). Đủ chỗ thì đơn mới vào **danh sách chờ**. |
| Ai duyệt được | Admin: mọi khoá. Giáo viên (editingteacher): chỉ khoá mình dạy (quyền `local/edtech:approverequests`). |

Khoá thử: `php 09_CongNghe/moodle/build/khoa_thu.php` tạo 3 khoá ảo (cùng danh mục với khoá chính) (gắn nhãn "Khoá thử", học viên cũng thấy), `kt_giaovien1` dạy "Canva nâng cao", `kt_giaovien2` dạy "Canva kết hợp ChatGPT", kèm 5 đơn mẫu của `kt_hocvien1..4`.

Người chưa được duyệt: đăng nhập (kể cả Google) hoặc mở trang chủ đều về **Tổng quan khoá học**, đầu trang có khung "Đơn của bạn đang chờ giáo viên duyệt" (4 bước: tạo tài khoản → gửi đơn → chờ duyệt → vào học).

Bảng điều khiển: chỉ dùng khối gốc "Tổng quan về khoá học" (hiện khoá đã ghi danh). `php 09_CongNghe/moodle/build/bang_dieu_khien.php` gỡ khối "Khoá học" nếu có, đặt lại Bảng điều khiển của mọi người, ghi danh mọi admin làm Giáo viên ở các khoá của CLB (để admin thấy khoá mình quản lý; khoá tạo sau thì chạy lại script), gom khoá thử về danh mục chính và xoá danh mục trống.

## Sao lưu và khôi phục (từ 05/12/2026, theo tài liệu P3)
| Loại | Khi nào | Ở đâu | Cách |
|---|---|---|---|
| **Sao lưu tự động của Moodle** (từng khoá, kèm học viên) | Mỗi đêm 02:00, giữ 7 bản | `07_SaoLuu/Moodle/TuDong/*.mbz` | Quản trị trang → Khoá học → Sao lưu → Cài đặt sao lưu tự động (cron Moodle chạy). Lấy lại 1 khoá: Khôi phục khoá học → tải tệp .mbz. |
| **Sao lưu toàn bộ** (cơ sở dữ liệu + moodledata + mã nguồn) | Chủ nhật 03:00 (lịch Windows "EdTech Moodle SaoLuu"), giữ 4 bản | `07_SaoLuu/Moodle/ToanBo/<ngày>/` kèm `KHOI_PHUC.md` | `python 09_CongNghe/moodle/sao_luu_toan_bo.py` (chạy tay); `--cai-lich` để tạo lại lịch. Nên chép lên Drive. |
| **Diễn tập khôi phục** | Khi muốn kiểm tra bản sao lưu còn dùng được | Bản thử `C:\wamp64\www\newlms`, CSDL `newlms`, `http://127.0.0.1:8090` (không gửi thư) | `python 09_CongNghe/moodle/dien_tap_khoi_phuc.py` (thêm `--xem` để mở xem), xong chạy `--don-dep`. Lần đầu 05/12/2026: ĐẠT, 59 giây. |

Trang bảo trì: `build/bao-tri.html` được `build/vi_local_strings.php` chép vào `moodledata/climaintenance.template.html` (Moodle dùng khi bật bảo trì bằng lệnh `php admin/cli/maintenance.php --enable`, miễn là ô "Thông báo bảo trì" trong cài đặt để trống). Bảo trì bật trên web dùng chuỗi `sitemaintenance` đã Việt hoá.

Thư nhắc học: Cài đặt chung của Khoá Canva → "Tối đa thư nhắc học mỗi ngày" (mặc định 300) để không vượt giới hạn gửi của Gmail cá nhân.

Ô tìm khoá cạnh logo: `hook_callbacks::course_search_html()` gửi tới trang tìm khoá gốc `/course/search.php`; điện thoại hiện nút kính lúp.

## Nhập danh sách học viên, tạo khoá từ khoá mẫu (theo tài liệu P1)
Tệp mẫu và hướng dẫn từng bước: `09_CongNghe/moodle/mau/` (`nhap-hoc-vien.csv`, `tao-khoa-tu-mau.csv`, `HUONG_DAN.md`). Đều dùng công cụ gốc "Upload users" / "Upload courses".
Tài khoản tạo bằng tệp hoặc admin tạo tay **không** tạo đơn chờ duyệt (chỉ tự đăng ký mới tạo đơn: `authflow::$signingup`).
