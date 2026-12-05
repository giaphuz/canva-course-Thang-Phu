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

Bảng điều khiển: `php 09_CongNghe/moodle/build/bang_dieu_khien.php` thêm khối gốc của Moodle **"Khoá học"** (block_course_list) lên đầu cột giữa và đặt lại Bảng điều khiển của mọi người. Khối này chỉ liệt kê tên khoá khi site có **1 danh mục nhìn thấy được**, nên script gom khoá thử về danh mục chính và xoá danh mục trống (kể cả "Danh mục 1" có sẵn khi cài: admin vẫn thấy danh mục ẩn). Thêm danh mục mới sau này thì khối sẽ hiện tên danh mục thay vì tên khoá.
