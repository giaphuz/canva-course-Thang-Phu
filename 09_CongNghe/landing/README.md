# Landing khoá học Canva (bản demo)

| File | Nội dung |
|---|---|
| `index.html` | Trang giới thiệu khoá học (miễn phí, không nhắc đến tiền) |
| `dang-ky.html` | Trang đăng ký demo. Hỏi họ tên, email, vai trò và nhu cầu, rồi hiện nút "Vào lớp học" dẫn tới Moodle. **Không gửi hay lưu dữ liệu.** |

**Xem trang:** mở trực tiếp `index.html` bằng Chrome hoặc Edge, không cần máy chủ. Thêm `?theme=dark` vào cuối địa chỉ để xem chế độ tối.

## Nội dung lấy từ đâu
Toàn bộ chữ trên trang lấy từ tài liệu của nhóm (`00_QuanLy/`): phân tích khách hàng, learning map, bảng tiêu chí 100 điểm, đề bài thử thách cuối khoá.

- **Không có lời khen của học viên:** khoá chưa mở, nên trang không bịa đánh giá.
- **Điểm 41 và 88 ở thanh so sánh trước/sau là minh hoạ.** Khi có bài chấm thật thì thay số thật vào.

## Cấu trúc trang
Theo checklist landing page của checklist.design:
1. **Hero:**
   - Tiêu đề đánh vào nỗi đau "bị chê nhiều chữ".
   - Thanh kéo so sánh poster trước và sau của bài 1.1. Đây là yếu tố khiến khách hàng quyết định đăng ký, theo tài liệu phân tích.
   - Một nút hành động chính.
2. **Nỗi đau → lời giải:** ba câu nói quen thuộc của sinh viên.
3. **5 sản phẩm học xong làm được**, kèm mã bài.
4. **Lộ trình 4 module, 10 bài.** Từng module mở ra xem được. Module 0 bỏ qua được nếu đạt từ 70 điểm bài tự kiểm tra.
5. **Cách học (4 bước) và bảng tiêu chí 100 điểm.**
6. **So sánh với các cách học khác**, để trả lời câu hỏi "trên mạng có đầy video rồi mà?".
7. **Chứng nhận** (dùng ảnh xem thử từ `06_TaiNguyenChung/ChungNhan/`).
8. **Câu hỏi thường gặp**, có câu "Khoá này có phải của Canva không?".
9. **Kêu gọi đăng ký lần cuối** ở cuối trang.

Trên điện thoại, nút đăng ký luôn nằm ở đáy màn hình sau khi cuộn qua phần đầu trang.

## Cấu hình
- **Địa chỉ Moodle:** biến `window.MOODLE_URL` ở đầu `dang-ky.html`. Hiện trỏ tới Moodle trên WampServer qua Tailscale.
- **Ảnh, logo và màu không nằm trong thư mục này.** Trang dùng đường dẫn tương đối tới `../../06_TaiNguyenChung/ThuongHieu/` và `../../08_UXUI/DesignSystem/edtech-tokens.css`. Khi đưa lên hosting, phải chép kèm hai thư mục đó, hoặc gom vào `landing/assets/`.

## Việc còn lại khi chuyển sang bản thật
- **Nối form đăng ký với hệ thống thật:** API tự tạo tài khoản Moodle, hoặc Google Form kèm Apps Script.
- **Thay ảnh minh hoạ bằng sản phẩm mẫu thật** của bài 1.1 khi nhóm nội dung làm xong.
- **Thêm link nhóm hỏi đáp** khi CLB lập kênh.
