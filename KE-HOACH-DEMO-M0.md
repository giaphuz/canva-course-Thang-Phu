# Kế hoạch bản demo: hết Module 0

Mục tiêu là một học viên đi trọn được hành trình đầu tiên:
**trang giới thiệu → vào Moodle → video mở đầu (V1) → bài tự kiểm tra đầu vào (TKĐV) → bài 0.1 → bài 0.2**.
Học viên đạt từ 70 điểm ở TKĐV thì được bỏ qua Module 0.

## 1. Tài liệu cần xin nhóm (tải về đúng thư mục)

| # | Tài liệu | Bài | Để vào | Đã có |
|---|---|---|---|---|
| 1 | Đề cương chi tiết | TKĐV, 0.1, 0.2 | `01_NoiDung/M00/` | ☐ |
| 2 | Script 2 cột (hình ảnh / lời thoại) | V1, TKĐV, 0.1, 0.2 | `01_NoiDung/M00/`, `01_NoiDung/MV/` | ☐ |
| 3 | Slide (nếu nhóm đã làm) | TKĐV, 0.2, V1 | `02_Slide/M00/`, `02_Slide/MV/` | ☐ |
| 4 | Sản phẩm mẫu + link file Canva mẫu: thẻ hoặc thiệp (0.1); bản lỗi và bản đã sửa (0.2) | 0.1, 0.2 | `05_BaiTap_FileMau/M00/` | ☐ |
| 5 | Bộ tự kiểm tra: checklist 12–15 dòng, 5 câu chọn hình kèm đáp án, poster mẫu có lỗi, 3 bài mẫu đã chấm | TKĐV | `05_BaiTap_FileMau/Chung/TuKiemTraDauVao/` | ☐ |
| 6 | Câu hỏi nhanh cuối bài kèm đáp án (cột P tab BÀI HỌC NHỎ) | 0.1, 0.2 | `05_BaiTap_FileMau/M00/` | ☐ |
| 7 | Tóm tắt một trang | 0.1, 0.2 | `05_BaiTap_FileMau/M00/` | ☐ |
| 8 | Video: giọng AI + quay thô, hoặc video đã edit | V1, TKĐV, 0.1, 0.2 | `03_VideoTho/`, `04_VideoHoanChinh/` | ☐ |

Thiếu mục nào thì demo vẫn chạy: tôi đặt **nội dung giữ chỗ có ghi rõ "bản nháp"**, khi có tài liệu thật chỉ cần thay vào.

## 2. Phần tôi và bạn làm (UX/UI + công nghệ)

| Việc | Kết quả | Trạng thái |
|---|---|---|
| Template slide, thumbnail, intro/outro, chứng nhận (C05) | `06_TaiNguyenChung/` | ✅ Xong |
| Trang giới thiệu khóa (landing), bản demo | `09_CongNghe/landing/`: `index.html` + `dang-ky.html` (đăng ký demo, không gửi dữ liệu, có nút vào Moodle). Khóa miễn phí, không nhắc đến tiền | ✅ Xong bản demo |
| Moodle chạy trên máy | Dùng **Moodle 5.3.1 có sẵn trên WampServer**, truy cập qua Tailscale (xem `09_CongNghe/moodle/README.md`). Cấu hình Docker để dự phòng | ✅ Có sẵn |
| Giao diện Moodle theo bảng màu EdTech | Boost Union + plugin riêng `local_edtech` (ếch Tếch, sáng/tối, trang đăng nhập, góp ý, cài đặt âm thanh) + khối `block_edtech` (cột phải) | ✅ Xong |
| Khóa học Module 0 trên Moodle | Mở đầu (6 bước) → Module 0 (video tương tác, đọc, kiểm tra, phiếu, nộp) → chứng nhận Module 0 (demo); khoá tuần tự; huy hiệu sao bạc/vàng; Module 1–3 hiện tên bài, khoá tới 01/06/2027. Dựng bằng `09_CongNghe/moodle/build/build_course.php` | ✅ Xong (video, âm thanh: demo) |
| Bài tự kiểm tra đầu vào dạng tương tác | SCORM có sẵn, hoàn thành khi có điểm; từ 70 điểm được đi thẳng Module 1 | ✅ Có (chưa thử SCORM bằng tài khoản học viên) |
| Thử trọn hành trình trên điện thoại và máy tính | Đã thử ở 375px, 800px, 1366px, sáng/tối với tài khoản `hv_demo`; lỗi tìm thấy đã sửa (xem GHI_CHU_TRIEN_KHAI_KHOA_CANVA.docx) | ✅ Xong |

## 3. Cần bạn quyết
- ~~Nơi chạy demo~~: đã chốt dùng Moodle có sẵn trên WampServer, chia sẻ qua địa chỉ Tailscale.
- ~~Giá trên landing~~: đã chốt coi khóa là miễn phí, trang không nhắc đến tiền.
- ~~Video chưa có~~: đã dùng video giữ chỗ ghi “VIDEO DEMO” (V1, 0.1, 0.2), thay khi nhóm gửi video thật.
- **Còn chờ bạn:** Gmail gửi thư (SMTP), đăng nhập Google (OAuth), repo GitHub riêng tư. Chi tiết trong `GHI_CHU_TRIEN_KHAI_KHOA_CANVA.docx`.
