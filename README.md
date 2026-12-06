# Canva-Course-Thang-Phu · Khoá học Canva, CLB EdTech Bách Khoa

> **Đây chỉ là sản phẩm kết thúc học phần môn E-learning, không phải khoá học chính thức của CLB EdTech Bách Khoa. Logo CLB được dùng khi đã xin phép. Toàn bộ thông tin trên trang sẽ bị xoá khi kết thúc học phần.**

> **Bản làm việc chung của Thắng và Phú.** Đây là bản sao độc lập của dự án `edtech-canva-moodle` (chụp ngày 06/12/2026), tách ra để phát triển tiếp mà không ảnh hưởng bản gốc. Thắng có toàn quyền chỉnh sửa và tự duyệt thay đổi của mình; Phú xem thay đổi qua lịch sử commit và Pull Request ở kho này.
>
> Muốn cài và chạy thử trên máy: xem `09_CongNghe/moodle/` (hướng dẫn cài, `deploy.py`, thư mục `build/`). Sổ tay vận hành cho Admin và Giáo viên nằm ở `09_CongNghe/moodle/so-tay/`.

Đây là kho phần **UX/UI, quản lý và công nghệ** của khóa học Canva cho học sinh, sinh viên: 4 module, 10 bài và thử thách cuối khóa là làm một infographic. Nội dung bài giảng do các thành viên khác soạn trên Drive.

## Cấu trúc thư mục

```
Canva-Course-Thang-Phu/
├── 00_QuanLy/               Kế hoạch, phân tích khách hàng, rubric (KHÔNG lên GitHub)
├── 01_NoiDung/              Đề cương, script theo module (M00–M03, MV)
├── 02_Slide/                Slide bài giảng theo module
├── 03_VideoTho/             Giọng AI và video quay thô (file video không lên GitHub)
├── 04_VideoHoanChinh/       Video đã edit (file video không lên GitHub)
├── 05_BaiTap_FileMau/       File mẫu, tóm tắt, câu hỏi nhanh; Chung/ cho tự kiểm tra và thử thách
├── 06_TaiNguyenChung/       Tài nguyên chung giao cho nhóm (C05)
│   ├── ThuongHieu/          Logo/, LinhVat/ (ảnh gốc + Sticker/), template CLB cũ
│   ├── TemplateSlide/  Thumbnail/  Intro/  Outro/  ChungNhan/   (sinh tự động)
│   └── README.md
├── 07_SaoLuu/               Sao lưu file Canva (không lên GitHub)
├── 08_UXUI/                 SoTay/ (sổ tay UX/UI), DesignSystem/ (token màu, trang bảng màu)
├── 09_CongNghe/             tools/ (script, shot.js chụp màn hình), landing/ (trang giới thiệu + đăng ký demo), moodle/ (Moodle trên WAMP + Docker dự phòng); sắp có c07-chung-nhan/
└── KE-HOACH-DEMO-M0.md      Kế hoạch bản demo đến hết Module 0
```

Thư mục 01–07 khớp với Drive `CANVA_COURSE`; **bản chính của 01–05 và 07 nằm trên Drive**, ở máy chỉ để bản tải về khi làm demo. 08 và 09 là phần thêm cho UX/UI và công nghệ.

## Quyết định đã chốt
- **Bảng màu v2:**
  - Chế độ sáng: teal `#00C4CC` (màu Canva) cùng trắng, violet `#5A32FA` làm màu phụ, ruby `#D50D38` lấy từ logo và dùng rất ít.
  - Chế độ tối: nền `#0A0F1C`.
  - Nút teal luôn dùng chữ tối.
  - Chi tiết: `08_UXUI/DesignSystem/`.
- **Thanh toán đặt bên ngoài:** trang landing kèm cổng thanh toán, sau đó cấp tài khoản Moodle chỉ để học.

## Chạy các script
Cần Python 3 (kèm `python-pptx` và `Pillow`), Node.js 22 trở lên, Google Chrome và ffmpeg. Không cần `npm install`.

```bash
cd 09_CongNghe/tools
python build_slide_template.py     # -> 06_TaiNguyenChung/TemplateSlide/
node render.js                     # -> Thumbnail/, Intro/, Outro/ cho 15 bài
node render.js 1.2 --thumbs        # chỉ thumbnail của bài 1.2
```

- **Danh sách bài:** nằm trong `09_CongNghe/tools/lessons.json`, lấy từ tab BÀI HỌC NHỎ của file kế hoạch.
- **Chứng nhận:** mở `09_CongNghe/tools/certificate.html#demo` để xem thử. Để xuất PDF, dùng lệnh in thành PDF của Chrome (lệnh cụ thể có trong `06_TaiNguyenChung/README.md`).
- **Trang bảng màu:** mở trực tiếp file `08_UXUI/DesignSystem/bang-mau-edtech.html` bằng trình duyệt, thêm `?theme=dark` để xem chế độ tối.

## Lưu ý khi đẩy lên GitHub
- **Kho đang để công khai (public)**, ai cũng xem được. Vì vậy chỉ đưa lên những gì được phép công khai; logo, linh vật và template của CLB đã nằm trong kho, cân nhắc kỹ trước khi thêm tài sản mới.
- **Tên file tài nguyên dùng chữ không dấu, không dấu cách**, để tránh lỗi khi dùng chung giữa Windows và Mac.
- **Không commit file trong `00_QuanLy/` và các file sinh tự động.** `.gitignore` đã chặn sẵn.
