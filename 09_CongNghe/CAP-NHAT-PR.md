# Cập nhật của nhánh `thang/landing-giao-dien-moi`

Tác giả: ncthangtt. Nhánh này đã gộp `main` (đăng nhập/đăng ký popup, sao lưu `.mbz`) nên chỉ cần merge, không cần giải quyết xung đột thủ công.

## Tóm tắt
| Phần | Thay đổi |
| --- | --- |
| Landing (`landing/`) | Dựng lại giao diện: hero có ếch Tếch động, 5 sản phẩm, 4 module, 4 bước và thang 100 điểm, bảng so sánh, thử thách cuối khoá, FAQ. Vẫn giữ `data-auth="login\|signup"` và `href="assets/..."` để `local_edtech/index.php` thay đường dẫn như cũ. |
| Giao diện học viên (`plugins/local_edtech`) | Khung mới cho Tổng quan, Lộ trình, Hồ sơ, Xếp hạng; thanh trên khi vào hoạt động (nút thoát, tiến độ, trước/sau); thanh tab dưới; viên thuốc Trước/Tiếp theo gọn giữa màn hình; nút Đăng xuất trong Hồ sơ. |
| Bài đọc (`lesson.js`) | Bài dài tự chia thành từng bước có thanh tab và nút Quay lại/Tiếp; bỏ emoji, số khoanh tròn, nhãn nội bộ ("ẢNH MINH HOẠ SẼ BỔ SUNG", "ÂM THANH DEMO"); khối "Sau bài này..." và các hộp ghi chú thành chữ phẳng, không hộp nền; phiếu hướng dẫn có ô tick lưu trên máy và thành thẻ trên điện thoại. |
| Video tương tác (`video.js`) | Toàn màn hình có đường dự phòng bằng CSS khi trình duyệt chặn Fullscreen API (iPhone, trình duyệt nhúng). |
| Việt hoá (`lang-vi-local/`) | Thêm `customcert`, `glossary`, `h5pactivity`, `scorm`, `checklist`; bổ sung `completion`, `quiz`. |
| Chứng nhận | Sửa lỗi font TCPDF khi tạo PDF tiếng Việt (cài font bằng `build/install_pdf_fonts.php`). |
| Diễn đàn | Nút "Thêm chủ đề thảo luận" hiện rõ. |
| **Bài tự kiểm tra đầu vào** (`khoa-hoc/scorm-tkdv/`) | Viết lại, khó hơn nhiều (xem dưới). |

## Bài tự kiểm tra đầu vào mới
Gói SCORM 1.2, đạt từ 70/100 thì mở Module 1:
- Phần 1: tự đánh giá thao tác, không tính điểm.
- Phần 2 (30 điểm): 6 câu về poster (phân cấp theo mục tiêu, tương phản đo bằng tỉ lệ thật, khoảng cách gần nhau, ghép font, quy tắc 60-30-10) và một câu thao tác Canva.
- Phần 3 (40 điểm): tìm 8 lỗi trên một poster, 10 lượt bấm, bấm sai trừ 2 điểm.
- Phần 4 (30 điểm): tự chỉnh poster hỏng cho đạt 6 tiêu chí, chỉ nộp một lần, có bẫy (bảng màu nhìn đẹp nhưng trượt tương phản).

Nguồn ở `moodle/khoa-hoc/scorm-tkdv/`, gói nén `moodle/khoa-hoc/scorm_tkdv.zip`.

## Cách cập nhật trên máy khác
1. `cd 09_CongNghe/moodle && python deploy.py` (chép plugin, ngôn ngữ), rồi chạy `admin/cli/upgrade.php` và `admin/cli/purge_caches.php` (thêm `--lang` một lần để nạp chuỗi Việt hoá).
2. Bài đầu vào mới **không nằm trong tệp `.mbz` cũ**: vào hoạt động "Bài tự kiểm tra đầu vào" > Cài đặt > Gói, tải lên `scorm_tkdv.zip`. Hoặc khôi phục lại `.mbz` sau khi sao lưu mới từ máy của ncthangtt.
3. Tên hoạt động đã bỏ ký hiệu ①②… và emoji trong CSDL của máy ncthangtt; trên máy khác chúng vẫn có cho đến khi sửa tên (giao diện học viên không hiển thị chúng ở bài đọc nhưng danh sách thì có).

## Chưa làm / cần kiểm tra
- Chưa thử bài đầu vào mới và quiz bằng tài khoản học viên thật (mới xem bằng admin).
- Trang SCORM trình phát vẫn là giao diện Moodle thô với tài khoản admin; học viên thì dùng khung riêng nhưng chưa kiểm tra.
- Số liệu "Video 12 phút" trong vài bài đọc lệch với video 0.1 thật (khoảng 7:42).
- Hồ sơ ghi tiến độ 0% trong khi Tổng quan ghi 14%.
- Nội dung bài tự kiểm tra Module 1-3 và ngân hàng câu hỏi chờ nhóm nội dung.
- Đăng nhập Google và gửi thư Gmail do giaphuz làm; tên miền `lms.ncthang.id.vn` do ncthangtt quản lý (xem `tools/lms-domain-setup.ps1`).
