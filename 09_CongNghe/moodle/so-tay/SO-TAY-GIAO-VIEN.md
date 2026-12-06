# Sổ tay Giáo viên: dạy và theo dõi học viên khoá Canva Thực Chiến

Dành cho giáo viên được admin gán vào khoá. Bạn quản khoá mình dạy: duyệt đơn vào khoá, sửa nội dung, theo dõi tiến độ, chấm bài nộp, trao huy hiệu. Bạn không cài plugin, không tạo hay xoá khoá, không đổi cài đặt cả site (những việc đó của admin).

## 1. Bạn làm được gì

| Việc | Giáo viên |
|---|---|
| Duyệt đơn vào khoá | Khoá mình dạy |
| Tạo mã lớp, chỉnh ngày nhận đơn, số chỗ | Khoá mình dạy |
| Sửa nội dung khoá | Khoá mình dạy |
| Xem điểm, tiến độ học viên | Khoá mình dạy |
| Trao huy hiệu "Thiết kế xuất sắc" | Có |
| Xem bảng xếp hạng | Có (không tính vào bảng) |
| Đổi cách duyệt đơn, cài đặt site, nhập danh sách bằng tệp | Không (nhờ admin) |

## 2. Có tài khoản giáo viên

1. Ở trang giới thiệu, bấm đăng ký, chọn vai trò **Giáo viên** (chỉ nhận Gmail).
2. Tài khoản chờ admin duyệt; trong lúc chờ bạn chỉ thấy trang "đang chờ duyệt".
3. Admin duyệt và gán bạn vào khoá. Từ đó khoá hiện trong Tổng quan của bạn.

## 3. Xem khoá như học viên thấy

Bấm ảnh đại diện → **Chuyển vai trò sang…** → Học viên. Làm thử một lượt (mở bài, xem video, làm bài kiểm tra) rồi chuyển lại vai trò của bạn. Nên làm trước khi mở lớp mới.

## 4. Duyệt đơn vào khoá

Mở **Xem thêm** trong khoá → **Đơn vào khoá** (`/local/edtech/requests.php`).

- Đầu trang: thẻ từng khoá cho biết số học viên, số chỗ, đơn đang chờ.
- Lọc theo khoá, trạng thái, nguồn biết khoá, hoặc gõ chữ (tên, Gmail, ghi chú như "lớp 11A2").
- Tick các đơn rồi **Duyệt đã chọn** hoặc **Từ chối đã chọn** (ô lời nhắn bên cạnh gửi kèm cho học viên). **Duyệt tất cả đang lọc** nhanh nhất khi đã lọc đúng nhóm.
- Duyệt bằng Excel: Tải Excel → điền cột **Duyệt** (CÓ để duyệt, KHÔNG để từ chối, để trống là bỏ qua) → Tải lên → xem trước → Áp dụng. Bạn chỉ áp dụng được đơn của khoá mình dạy. Tệp `.xls` đời cũ phải lưu lại thành `.xlsx`.
- Khoá đủ chỗ thì đơn tự vào danh sách chờ; tăng số chỗ rồi duyệt tiếp.

Học viên được duyệt vào học ngay và nhận thông báo cùng email. Đơn bị từ chối vẫn gửi lại được khi khoá còn nhận đơn.

**Mã lớp**: ở Cài đặt nhận đơn của khoá (`/local/edtech/coursecfg.php?id=<id khoá>`) bạn tạo mã cho từng lớp (tên gợi nhớ, giới hạn lượt dùng, tắt/bật). Tuỳ cách duyệt admin chọn, học viên nhập đúng mã khi đăng ký thì vào học ngay, hoặc bạn duyệt cả loạt theo mã lớp.

Mẹo: mỗi sáng lọc "Chờ duyệt" rồi duyệt theo nhóm. Có đơn mới thì chuông thông báo báo bạn; muốn nhận cả email, vào trang cá nhân → Tuỳ chọn → Tuỳ chọn thông báo → "Đơn vào khoá mới".

## 5. Theo dõi học viên

- Tiến độ và điểm: trong khoá, vào **Báo cáo → Hoàn thành hoạt động** để thấy ai xong bài nào, bài nào nhiều người dừng lại (bài đó thường quá dài hoặc hướng dẫn chưa rõ).
- Điểm: mục Điểm số của khoá cho thấy điểm từng học viên.
- Trang cá nhân của học viên cho thấy chuỗi, sao, huy hiệu, chứng nhận và lịch học 12 tuần.
- Học viên báo bài "Not available": do chưa xong bài trước. Khoá mở lần lượt, đây là thiết kế chứ không phải lỗi.
- Học viên không nhận được chứng nhận: thường vì chưa xác nhận Gmail. Nhắc họ bấm "Gửi lại thư" ở dải nhắc và xem cả mục Spam.

## 6. Chấm bài và trao huy hiệu

- Mỗi bài có: video hoặc trang học → bài kiểm tra nhanh → danh sách tự chấm → nộp sản phẩm Canva. Bài nộp chấm ở hoạt động Bài tập tương ứng.
- Thử thách cuối khoá là một infographic tự chọn: từ 70/100 điểm nhận chứng nhận, từ 85 là xuất sắc.
- **Trao huy hiệu "Thiết kế xuất sắc"** (cộng 100 XP cho học viên): trong khoá vào Huy hiệu → chọn huy hiệu → Người nhận → Trao huy hiệu.
- Các huy hiệu khác (Sao bạc, Huy hiệu vàng, chuỗi ngày học…) Moodle tự trao khi đủ điều kiện.

## 7. Sửa nội dung khoá

1. Gạt **Chế độ chỉnh sửa** (góc trên bên phải).
2. Cuối mục muốn thêm: + Thêm nội dung → Hoạt động hoặc tài nguyên.
3. Điền tên và nội dung; ở Điều kiện hoàn thành chọn khi nào coi là xong; ở Hạn chế truy cập chọn mở khi hoạt động trước đã xong.
4. Lưu, tắt chế độ chỉnh sửa, chuyển sang vai trò Học viên để xem thử.

Trước khi sửa lớn hãy nhờ admin sao lưu khoá. Xoá nhầm hoạt động có bài nộp là mất bài nộp của học viên (Moodle giữ tạm vài ngày trong Thùng rác của khoá).

## 8. Hiểu trò chơi hoá để giải thích cho học viên

- **Lộ trình** (chọn ở hoạt động ④): 1 tháng (25 phút mỗi ngày), 3 tháng (10 phút), 6 tháng (5 phút), Tự do (5 phút). Đổi lộ trình có hiệu lực từ hôm sau, 7 ngày được đổi một lần.
- **Chuỗi ngày học**: học đủ một nửa số phút mục tiêu trong ngày là giữ chuỗi. Thẻ bảo vệ (100 sao một thẻ, giữ tối đa 2) tự dùng khi lỡ một ngày.
- **Sao và XP**: trả lời đúng ngay lần đầu mới có sao và XP; làm lại không cộng sao. XP không bao giờ bị trừ.
- **Ôn tập nhanh**: câu đã làm quay lại đúng lúc sắp quên; học viên chọn Lại (10 phút), Khó (1 ngày), Được (3 ngày), Dễ (5 ngày).
- **Bảng xếp hạng**: một bảng chung xếp theo XP trong tháng, ngày 1 về 0. Top 5 và người tiến bộ nhất được chúc mừng bằng thư.
- **Cấp độ** (tính từ tổng XP): Tập sự, Học việc, Thợ Canva, Thợ lành nghề, Nhà thiết kế, Chuyên gia, Bậc thầy Canva.
- Học viên xem lại toàn bộ cách dùng ở video hướng dẫn và trang "② Hướng dẫn sử dụng khoá học và các tính năng" trong mục Mở đầu khoá học.

## 9. Việc hằng ngày, hằng tuần

- Hằng ngày: duyệt đơn mới; trả lời diễn đàn Hỏi đáp (câu quá 24 giờ chưa ai trả lời là dễ làm học viên bỏ khoá); xem chuông thông báo.
- Hằng tuần: xem báo cáo Hoàn thành hoạt động để biết bài nào cần sửa; khen sản phẩm tốt ở Phòng tranh để mở không khí; thử một lượt với vai trò Học viên.
- Tuần đầu của mỗi lớp mới là lúc học viên bỏ nhiều nhất: trả lời thật nhanh.

## 10. Cần nhờ admin khi nào

Đổi cách duyệt đơn (duyệt tay, tự duyệt, tự duyệt theo mã), nhập danh sách lớp bằng tệp, tạo khoá mới, đổi luật sao và chuỗi, gán thêm giáo viên, khôi phục khoá bị xoá nhầm, hoặc khi thấy lỗi lạ (chụp màn hình kèm link và giờ xảy ra).
