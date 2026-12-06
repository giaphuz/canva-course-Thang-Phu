# Landing khoá Canva (bản demo, giao diện mới)

Nhánh `thang/landing-giao-dien-moi`. Giao diện dựng lại theo bố cục và thành phần kiểu Duolingo (Nunito, nút 3D, thẻ bo tròn, thanh tiến độ, panel tối), nhưng **màu là của CLB**: teal `#00C4CC` (chính), tím `#5A32FA` (phụ), xanh đậm `#100F3E`. Không dùng xanh lá Duolingo. **Chỉ đổi giao diện, nội dung chữ giữ nguyên.** Bản teal cũ vẫn nằm ở nhánh `main`. **LMS (plugin `local_edtech`) dùng chung ngôn ngữ thiết kế này**, xem `09_CongNghe/moodle/README.md`.

| File | Nội dung |
|---|---|
| `index.html` | Trang giới thiệu khoá học (miễn phí, không nhắc đến tiền) |
| `dang-ky.html` | Trang đăng ký demo. Hỏi họ tên, email, vai trò và nhu cầu, rồi hiện nút "Vào lớp học" dẫn tới Moodle. **Không gửi hay lưu dữ liệu.** |
| `assets/landing.css` | Toàn bộ CSS và token màu (biến `--primary*`, `--accent*`, `--dark-blue`...). Chế độ tối nằm ở khối `[data-theme="dark"]` |
| `assets/landing.js` | Đổi sáng/tối, thanh kéo trước/sau, lộ trình, bảng so sánh |
| `assets/img/` | Logo thật `logo-edtech-bach-khoa.png` (cắt từ `06_TaiNguyenChung/ThuongHieu/Logo/`), 8 ảnh ếch (webp, lấy từ plugin `local_edtech`), ảnh chứng nhận xem thử |
| `assets/fonts/feather-bold.woff2` | Font Feather Bold |
| `assets/icons-src/` | Icon Lucide gốc (`.svg`) |

**Xem trang:** chạy `python -m http.server 8765 --directory 09_CongNghe/landing` rồi mở `http://localhost:8765`. Thêm `?theme=dark` để xem chế độ tối. Thư mục này **tự đủ**, chép nguyên thư mục lên hosting là chạy (không còn đường dẫn `../../`).

## Logo và font
- **Tên và logo CLB luôn dùng ảnh logo thật**, không gõ chữ "edtech" bằng font khác.
- **Nunito** (Google Fonts) cho toàn bộ chữ, tiêu đề dùng đậm 900.
- **Feather Bold** chỉ dùng cho con số (41, 88, 70+, số module), class `.feather`. Font này **thiếu nhiều dấu tiếng Việt** (ế, ạ, ộ, ữ, ơ, ư...), nên mọi chữ tiếng Việt dùng Nunito.
- Feather Bold lấy từ onlinewebfonts.com (giấy phép CC BY 4.0, đã ghi nguồn ở chân trang). Đây là kiểu chữ gần với font riêng của Duolingo; nếu trang mở công khai lâu dài, nên cân nhắc đổi sang font có giấy phép rõ ràng.

## Icon
Dùng bộ **Lucide** (ISC), nhúng thẳng vào trang dưới dạng SVG sprite, không dùng emoji. Thêm icon mới:
1. Tải `https://cdn.jsdelivr.net/npm/lucide-static@latest/icons/<tên>.svg` vào `assets/icons-src/`.
2. Dùng trong HTML: `<svg class="i"><use href="#i-<tên>"/></svg>`.
3. Chạy `python 09_CongNghe/tools/inline_icons.py` để nhúng lại sprite vào các trang.

## Lưu ý
- Nút chính màu teal dùng **chữ xanh đậm** (chữ trắng trên teal chỉ đạt khoảng 2:1, thấp hơn mức 4,5:1 mà bài 0.2 dạy). Đổi màu chủ đạo chỉ cần sửa các biến `--primary*` và `--accent*` ở đầu `landing.css`.
- Khoá dạy "tối đa 4 màu": trang chủ yếu dùng teal, tím, xanh đậm và trắng; đỏ, cam, vàng chỉ dùng cho nhãn nhỏ.
- **Địa chỉ Moodle:** biến `window.MOODLE_URL` ở đầu `dang-ky.html`. Hiện trỏ tới Moodle trên WampServer qua Tailscale.

## Việc còn lại khi chuyển sang bản thật
- **Nối form đăng ký với hệ thống thật:** API tự tạo tài khoản Moodle, hoặc Google Form kèm Apps Script.
- **Thay ảnh minh hoạ bằng sản phẩm mẫu thật** của bài 1.1 khi nhóm nội dung làm xong. Điểm 41 và 88 ở thanh so sánh là minh hoạ.
- **Thêm link nhóm hỏi đáp** khi CLB lập kênh.
- **Không có lời khen của học viên:** khoá chưa mở, nên trang không bịa đánh giá.
