# Tệp mẫu: nhập danh sách học viên và tạo khoá từ khoá mẫu

Cả hai đều là **tính năng gốc của Moodle** (bài thực hành P1). Mở tệp `.csv` bằng Excel, sửa, rồi **Lưu dưới dạng → CSV UTF-8 (phân tách bằng dấu phẩy)** để giữ dấu tiếng Việt.

---

## 1. Nhập danh sách học viên — `nhap-hoc-vien.csv`

Dùng khi một giáo viên gửi danh sách lớp (ví dụ "học sinh cô Lan, lớp 11A2"): tạo tài khoản, cho vào khoá và vào **nhóm của lớp đó** trong một lần, **không cần duyệt đơn**.

| Cột | Điền gì | Bắt buộc |
|---|---|---|
| `username` | Gmail viết thường (khoá này dùng Gmail làm tên đăng nhập) | Có |
| `email` | Gmail, giống cột username | Có |
| `lastname` | Họ và tên đệm, ví dụ `Nguyễn Văn` | Có |
| `firstname` | Tên, ví dụ `An` | Có |
| `profile_field_vaitro` | `Học viên` (để trang hồ sơ hiện đúng vai trò) | Nên có |
| `course1` | Tên rút gọn của khoá, ví dụ `CANVA-EDTECH-01` | Có, để vào khoá |
| `role1` | `student` | Có |
| `group1` | Tên nhóm, ví dụ `Lớp cô Lan 11A2` (chưa có thì Moodle tự tạo) | Không |

**Cách làm:**
1. Xoá 2 dòng ví dụ (`vidu...@example.invalid`), thêm học viên thật, mỗi người một dòng.
2. Vào **Quản trị trang → Người dùng → Tài khoản → Nhập danh sách thành viên**
   (`/admin/tool/uploaduser/index.php`), chọn tệp, dấu phân cách **`,`**, bảng mã **UTF-8**, bấm nút tải lên.
3. Trang xem trước:
   - **Kiểu tải lên:** "Add new only, skip existing users" (chỉ thêm mới, bỏ qua người đã có).
   - **Mật khẩu thành viên mới:** "Create password if needed and send via email" (Moodle tự tạo mật khẩu và gửi thư ở lần chạy cron kế tiếp, khoảng 1 phút).
4. Bấm nút tải lên ở cuối trang, xem bảng kết quả (dòng lỗi được ghi rõ), bấm **Tiếp tục**.

(Một số chữ trên trang này Moodle chưa dịch tiếng Việt nên còn tiếng Anh, mình ghi đúng như trên màn hình.)

**Cần biết:**
- Người được nhập **vào học ngay**, không tạo đơn chờ duyệt. Họ vẫn thấy dải nhắc **xác nhận Gmail** (bấm "Gửi lại thư" để nhận link). Chứng nhận chỉ mở khi đã xác nhận Gmail.
- Gmail đã có tài khoản thì dòng đó bị bỏ qua (không tạo trùng). Muốn cho người đã có tài khoản vào thêm khoá / nhóm: chọn kiểu "Add new and update existing users".
- Nhóm lớp **không ảnh hưởng** 4 nhóm lộ trình học và bảng xếp hạng.
- Giáo viên xem học sinh của lớp mình: trong khoá → **Danh sách thành viên** → lọc theo **Nhóm**.
- Mỗi lần nhập nhiều người thì Moodle gửi nhiều thư mật khẩu: nhớ giới hạn khoảng 500 thư mỗi ngày của Gmail cá nhân.

---

## 2. Tạo khoá mới từ khoá mẫu — `tao-khoa-tu-mau.csv`

Tạo khoá mới có **sẵn toàn bộ khung của khoá Canva** (mục lục, bài, bài kiểm tra, điều kiện mở bài, chứng nhận…) rồi chỉ việc thay nội dung.
Moodle chép **nội dung**, không chép học viên, điểm, huy hiệu.

| Cột | Điền gì |
|---|---|
| `shortname` | Tên rút gọn, không trùng, ví dụ `CANVA-NANGCAO-01` |
| `fullname` | Tên đầy đủ hiện cho học viên |
| `category_idnumber` | `EDTECH-HUST` (danh mục CLB EdTech Bách Khoa) |
| `summary` | Mô tả ngắn. Có dấu phẩy thì để trong ngoặc kép `"..."` |
| `startdate` | Ngày bắt đầu, dạng `2027-01-05` |
| `numsections`, `newsitems` | Để `0` (khoá mới bắt đầu trống, không thừa mục và diễn đàn Thông báo) |
| `templatecourse` | Khoá làm mẫu: `CANVA-EDTECH-01` |

**Cách làm:**
1. Sửa dòng ví dụ (mỗi khoá một dòng).
2. **Quản trị trang → Khoá học → Tải các bài học lên** (tên tiếng Việt của Moodle cho "Upload courses", `/admin/tool/uploadcourse/index.php`), chọn tệp, dấu phân cách `,`.
3. **Upload mode:** "Create new courses only, skip existing ones" → **Preview** → **Upload courses**.

**Sau khi tạo khoá (để khoá chạy giống các khoá khác của CLB):**
- Ghi danh giáo viên phụ trách: trong khoá → **Danh sách thành viên → Ghi danh người dùng** → vai trò Giáo viên.
- Cho khoá hiện ở mục **Các khoá của CLB** và nhận đơn: mở `/local/edtech/coursecfg.php?id=<id khoá>` (id ở cuối link `course/view.php?id=...`), tick "Nhận đơn vào khoá", đặt ngày và số chỗ.
- Admin muốn thấy khoá ở Bảng điều khiển: chạy lại `php 09_CongNghe/moodle/build/bang_dieu_khien.php` (hoặc tự ghi danh mình làm Giáo viên).
- Chuỗi ngày học, sao, bảng xếp hạng, ếch Tếch hiện chỉ chạy ở khoá Canva chính.

Đã thử ngày 05/12/2026: tạo khoá từ mẫu mất khoảng 8 giây, ra đúng 76 hoạt động và 17 mục như khoá gốc.
