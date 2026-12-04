# C05 · Tài nguyên chung của khóa Canva

Thư mục này tương ứng với `06_TaiNguyenChung` trên Drive. Làm ngày 04/12/2026.

| File | Dùng để làm gì | Ai dùng |
|---|---|---|
| `TemplateSlide/Chung_TemplateSlide_v1.pptx` | Template slide bài giảng: 12 kiểu slide theo khung 4C, điền sẵn nội dung mẫu của bài 1.2, kèm 1 trang hướng dẫn | Người làm slide |
| `Thumbnail/*_Thumbnail_v1.png` | Thumbnail 1280×720 cho 15 video | Người đăng tải |
| `Intro/*_Intro_v1.mp4` | Intro 5 giây có mã bài và tên bài (1920×1080, 30fps) | Người edit |
| `Outro/*_Outro_v1.mp4` | Outro 6 giây: "Giờ tới lượt bạn" và tên bài tiếp theo | Người edit |
| `ChungNhan/Chung_ChungNhan_Mau_v1.pdf` | Mẫu chứng nhận A4 ngang. Các trường `{{HO_TEN}}`, `{{DIEM}}`, `{{XEP_LOAI}}`, `{{NGAY_CAP}}`, `{{MA_CN}}`, `{{NGUOI_KY_1}}`, `{{NGUOI_KY_2}}` sẽ được tự điền ở bước C07 | Truyền thông / C07 |
| `ChungNhan/Chung_ChungNhan_XemThu_v1.png` | Bản xem thử chứng nhận đã điền dữ liệu mẫu | Duyệt mẫu |
| `ThuongHieu/` | Logo CLB, linh vật ếch (ảnh gốc và 8 sticker), template cũ của CLB | Mọi người |
| `../09_CongNghe/tools/` | Mã nguồn để sinh lại các file trên khi đổi tên bài hoặc đổi thiết kế | Phụ trách công nghệ |

## Đưa template slide vào Canva (làm một lần)
1. Mở Canva, bấm **Tải lên** (Upload) và chọn `Chung_TemplateSlide_v1.pptx`. Canva sẽ tự chuyển file thành một bản thiết kế chỉnh sửa được.
2. Kiểm tra font đang là **Be Vietnam Pro** và chữ có đủ dấu.
3. Đổi tên bản thiết kế thành `Chung_TemplateSlide_v1`, đặt vào thư mục Team của khóa và chia sẻ quyền **xem** cho cả nhóm.
4. Mỗi người làm slide **tạo bản sao** (Make a copy), không sửa trực tiếp bản gốc.

## Quy tắc khi làm slide
Trang đầu của template đã ghi đủ. Tóm tắt lại:
- **Chừa trống 180px ở đáy slide.** Phụ đề và thanh điều khiển của trình phát video nằm ở đó.
- **Chữ thân bài tối thiểu 34px (17pt)**, vì học viên xem trên điện thoại.
- **Mỗi slide một ý**, tối đa khoảng 25 chữ.
- **Chỉ dùng 4 màu của khóa:** teal `#00C4CC`, trắng, violet `#5A32FA`, ruby `#D50D38` (dùng rất ít). Nút màu teal luôn dùng chữ tối.
- **Đầu mỗi slide:** đổi mã bài, và đặt chấm đậm trên thanh 4C vào đúng phần đang nói.
- **Đánh dấu nút đang bấm** bằng vòng tím, mỗi slide tối đa 1 vòng.
- **Bài nhiều công cụ:** mở đầu mỗi đoạn bằng slide "Chuyển đoạn", có mục lục và mốc thời gian.

## Sinh lại thumbnail, intro, outro
Dùng khi đổi tên bài hoặc thêm bài. Cần Chrome, Node 22 trở lên và ffmpeg. Không phải cài thêm gói npm nào.

```bash
cd ../09_CongNghe/tools
# 1. Sửa tên bài trong lessons.json (lấy từ tab BÀI HỌC NHỎ)
node render.js              # sinh lại tất cả, khoảng vài phút
node render.js 1.2 2.1      # chỉ sinh lại vài bài
node render.js --thumbs     # chỉ sinh lại thumbnail
```

- Thiết kế của intro, outro và thumbnail nằm trong `09_CongNghe/tools/video_frame.html`.
- Template slide được sinh bằng `python 09_CongNghe/tools/build_slide_template.py`.
- Mẫu chứng nhận nằm trong `09_CongNghe/tools/certificate.html`. Mở với đuôi `#demo` để xem thử bằng dữ liệu mẫu.
- Xuất PDF chứng nhận: `chrome --headless=new --allow-file-access-from-files --no-pdf-header-footer --print-to-pdf=ChungNhan/Chung_ChungNhan_Mau_v1.pdf ../09_CongNghe/tools/certificate.html`

## Chưa xong hoặc cần nhóm quyết
- **Tên chính thức của khóa** trên chứng nhận đang tạm ghi là "Khóa học Thiết kế với Canva". Cần chốt tên.
- **Tên người ký** trên chứng nhận đang để `{{NGUOI_KY_1}}` và `{{NGUOI_KY_2}}`.
- **Mã QR tra cứu** trên chứng nhận sẽ được sinh tự động ở bước C07.
- **Intro và outro chưa có nhạc**, chỉ có hình. Nếu cần nhạc, chọn nhạc không bản quyền trong tab TÀI NGUYÊN rồi ghép ở khâu edit.
