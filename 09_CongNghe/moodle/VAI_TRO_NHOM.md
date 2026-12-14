# Vai trò trong nhóm và việc từng vai phụ trách

Tài liệu mô tả sáu vai trò trong dự án khoá học **Canva Thực Chiến** trên Moodle: mỗi vai trả lời câu hỏi gì, làm việc gì, giao việc cho ai. Một người có thể giữ nhiều vai.

| Người | Vai trò |
| --- | --- |
| (điền tên) | Trưởng nhóm; LMS Administrator; phát triển plugin |
| (điền tên) | ID, SME, UX/UI |

> Các vai chồng lấn nhau nhiều (xem mục 3). Bảng trên chỉ ghi vai theo phân công hiện tại, hãy điền tên và sửa khi nhóm đổi người.

---

## 1. Tóm tắt nhanh

| Vai | Câu hỏi vai đó phải trả lời | Sản phẩm đầu ra |
| --- | --- | --- |
| Trưởng nhóm | Ai làm gì, bao giờ xong? | Kế hoạch, phân việc, quyết định cuối |
| LMS Administrator | Hệ thống có chạy ổn không? | Moodle chạy, cấu hình, sao lưu |
| Phát triển plugin | Tính năng có chạy đúng không? | Mã plugin `local_edtech`, kiểm thử |
| ID (Instructional Designer) | Học thế nào thì hiệu quả? | Lộ trình, mục tiêu, đề bài, bảng tiêu chí |
| SME (Subject Matter Expert) | Nội dung có đúng không? | Kiến thức Canva chuẩn, sản phẩm mẫu |
| UX/UI | Dùng có dễ và đẹp không? | Giao diện, luồng thao tác của học viên |

---

## 2. Chi tiết từng vai

### Trưởng nhóm
- Chia việc, chốt hạn, theo dõi tiến độ, là đầu mối liên lạc với giảng viên và các bên.
- Quyết định cuối khi nhóm bất đồng.
- Duyệt thứ được đưa lên GitHub và nộp (xem mục 4).

### LMS Administrator
- Cài đặt và nâng cấp Moodle, cấu hình khoá học, tài khoản, quyền, sao lưu và phục hồi.
- Cài plugin lên Moodle (chỉ chép file thay đổi, **không chạy `deploy.py` từ nhánh cũ** vì nó xoá cả thư mục plugin).
- Nhập khoá API Gemini vào **Quản trị website → Plugin → Khoá Canva** (khoá chỉ nằm trong CSDL, không đưa lên GitHub).
- Quyết định các cài đặt: bật/tắt AI nhận xét, mở hết loại bài hay khoá theo tiến độ, số lượt mỗi ngày.
- Theo dõi hạn mức miễn phí của Gemini và xử lý khi hết hạn mức (xem `local_edtech/HUONG_DAN_AI_NHAN_XET.md`).

### Phát triển plugin
- Viết và sửa mã plugin `local_edtech`: lộ trình, bảng xếp hạng, quiz, ôn tập, trang **AI nhận xét bài nộp**.
- Viết kiểm thử (ví dụ `tests/aicham_standalone.php`), sửa lỗi, tạo commit và đẩy nhánh.
- Biến yêu cầu của ID thành mã. Ví dụ bảng tiêu chí chấm nằm trong `classes/local/aicham.php`.
- Không tự đổi tiêu chí chấm nếu chưa có ID/SME đồng ý.

### ID (Instructional Designer, thiết kế bài giảng)
- Đặt mục tiêu học tập cho từng bài, sắp xếp thứ tự bài, thiết kế hoạt động và bài tập (A0.1, A0.2, các bài ở Module 1 đến 3, thử thách cuối khoá).
- Viết **bảng tiêu chí chấm** (phân cấp, căn lề, khoảng trắng, màu và font, xuất file) và mức điểm.
- Quyết định bài nào mở khi nào (khoá theo tiến độ) và cách ôn tập.
- Giữ file kế hoạch Google Sheet (LEARNING MAP, BÀI HỌC NHỎ) khớp với những gì có trên Moodle.

### SME (Subject Matter Expert, chuyên gia nội dung)
- Bảo đảm kiến thức Canva và nguyên tắc thiết kế (phân cấp, căn lề, khoảng trắng, màu, font) **đúng**.
- Làm sản phẩm mẫu và file mẫu, trả lời câu hỏi của học viên về chuyên môn.
- Rà **kết quả AI nhận xét** với bài thật: AI chấm quá dễ hay quá khắt, khung đánh dấu có đúng chỗ không, để báo lại cho ID và dev chỉnh.

### UX/UI
- Thiết kế giao diện học viên: màu sắc, nút, bố cục trang, thanh bên, trạng thái chờ, thông báo lỗi.
- Bảo đảm các trang đồng bộ phong cách và dùng được trên điện thoại.
- Kiểm tra trang AI nhận xét: ô tải ảnh, nút Phóng to, cách hiện khung đánh dấu và thẻ tiêu chí.

---

## 3. Chỗ các vai chồng lấn (cần thống nhất)

| Việc | Ai quyết định | Ai thực hiện |
| --- | --- | --- |
| Tiêu chí AI chấm poster | ID và SME | Phát triển plugin đưa vào mã |
| Mức điểm 30/60/100% và độ khắt khe của AI | ID và SME | Phát triển plugin chỉnh |
| Giao diện trang AI | UX/UI | Phát triển plugin viết CSS/JS |
| Bật mở hết hay khoá theo tiến độ | ID | LMS Administrator đổi cài đặt |
| Chọn mô hình Gemini | LMS Administrator | LMS Administrator |
| Nội dung đề bài A0.1, A0.2 | ID và SME | LMS Administrator cập nhật trên Moodle |

**Rủi ro cụ thể:** nếu tiêu chí sai thì AI chấm sai dù mã đúng. Vì vậy mọi thay đổi tiêu chí phải có ID hoặc SME đồng ý, dev chỉ thực hiện.

---

## 4. Quy ước làm việc chung

- Repo công khai: **không đưa khoá API, mật khẩu, dữ liệu học viên** lên GitHub.
- Mỗi người làm trên nhánh riêng (ví dụ `thang/ai-cham-tren-landing`), gửi PR để người khác xem trước khi gộp vào `main`.
- Thay đổi ảnh hưởng học viên (tiêu chí, giao diện, cài đặt) cần báo đúng vai liên quan trước khi cài lên Moodle thật.
- Điểm AI chỉ để tham khảo, **không vào sổ điểm**. Điểm chính thức do giáo viên chấm.
