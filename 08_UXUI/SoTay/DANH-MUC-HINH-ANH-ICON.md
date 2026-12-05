# Danh mục hình ảnh, icon, minh hoạ cần làm (khoá Canva · CLB EdTech Bách Khoa)

Lập ngày 06/12/2026, sau khi xem lại 5 nguồn: Storyset, Iconbuddy, 3dicons, 10015.io, Animista (ghi chú nguồn ở cuối file và ở sổ tay `SO-TAY-UXUI.md` §1.4, §1.5, §6i).
Nguyên tắc: **thừa hơn thiếu**, nhưng chia 3 mức để làm dần.

**Đã làm (06/12/2026):**
- Mục 2.1–2.10 và một phần 2.11–2.22: icon 3D thay emoji trong giao diện. Tệp nằm ở `06_TaiNguyenChung/Icon3D/` và `local_edtech/pix/i3d/`.
- Mục 3.1–3.5: bộ 16 huy hiệu v2, đã đưa vào Moodle. Bản "khoá" làm bằng CSS (ảnh xám + ổ khoá) nên không cần tệp riêng.

- **P1** · cần ngay cho giao diện đang chạy (đang dùng emoji hoặc ảnh tạm).
- **P2** · nên có trong đợt hoàn thiện khoá.
- **P3** · dự trù (truyền thông, khoá sau, tính năng sau).

---

## 0. Chính kiến trước khi làm

1. **Bỏ emoji làm icon trong giao diện.** Hiện giao diện dùng 🔥 ⭐ 🧠 📘 🏅 🛡️ 🏆 🔒 🎯 ⏱️ 🥇: mỗi máy (Windows, iPhone, Android) vẽ một kiểu, trông "tạm". Thay bằng **một bộ icon 3D thống nhất** cho phần thưởng (chuỗi, sao, khiên, huy hiệu, cúp) và **một bộ icon nét** cho giao diện.
2. **Chỉ một bộ icon nét cho toàn site.** Đề xuất **Phosphor** (MIT, có 6 kiểu Thin/Light/Regular/Bold/Fill/Duotone, nét tròn hợp Nunito và phong cách Duolingo). Không trộn với Tabler, Lucide, Material.
3. **Ếch Tếch là minh hoạ chính, Storyset chỉ là phụ.** Ếch là tài sản riêng, AI không sinh ra được, không vướng giấy phép. Storyset bản miễn phí **bắt buộc ghi credit** và **cấm cho người khác dùng lại**: chỉ đặt trên trang web để xem, không đưa vào file học viên tải về (slide, PDF, ZIP).
4. **Icon 3D lấy từ 3dicons (CC0)**, đổi màu về bảng EdTech bằng Editor của họ. Có sẵn đúng các thứ cần: Clock, Trophy, Rocket, Bulb, Calendar, Megaphone, Star, Mic, Chart, Flash, Shield, Notebook, Medal, Zoom, Lock, Gift, Crown, Flag, Cap, Folder, Thumb up/down.
5. **Màu cho mọi tài nguyên:** teal `#00C4CC` (chính), tím `#5A32FA` (phụ), vàng `#FFC800` (sao, huy hiệu), cam `#FF9600` (chuỗi), đỏ `#FF4B4B` (lỗi), xanh lá `#58CC02` (đúng, đã xong). Nền tối `#100F3E`. Ruby `#D50D38` chỉ dùng rất ít.
6. **Mỗi icon cần 2 trạng thái:** sáng (đã đạt) và khoá (xám 30%, có ổ khoá). Mỗi minh hoạ cần chạy được trên cả nền sáng và nền tối (viền trắng kiểu sticker giải quyết việc này).

---

## 1. Linh vật ếch Tếch (sticker, viền trắng, PNG/WebP nền trong)

Đang có 8 tư thế: hero, wave, cheer, back, letter, book, megaphone, magnifier.

| # | Tư thế / biểu cảm | Dùng ở đâu | Mức |
|---|---|---|---|
| 1.1 | Suy nghĩ (tay chống cằm, dấu ?) | Câu hỏi khó, "Bạn đang gặp khó khăn gì?", trạng thái chờ | P1 |
| 1.2 | Buồn / "Ối" (mồ hôi, tay ôm đầu) | Trả lời sai, lỗi trang, mất kết nối | P1 |
| 1.3 | Ngủ (zzz, gối) | Trang bảo trì, chuỗi bị đứt, ngoài giờ | P1 |
| 1.4 | Cầm cúp / ăn mừng có pháo giấy | Hoàn thành module, lên top bảng xếp hạng | P1 |
| 1.5 | Chỉ tay sang phải (giới thiệu) | Hướng dẫn lần đầu, onboarding, "bấm vào đây" | P1 |
| 1.6 | Cầm ngọn lửa | Thẻ chuỗi ngày học, nhắc giữ chuỗi | P1 |
| 1.7 | Cầm khiên | Thẻ bảo vệ chuỗi, đổi thẻ thành công | P2 |
| 1.8 | Ôm ngôi sao | Nhận sao, trả lời đúng lần đầu | P2 |
| 1.9 | Đeo tai nghe, xem laptop | Video bài học, trang "đang xem video" | P2 |
| 1.10 | Cầm bút, bảng kẹp giấy | Nộp sản phẩm, phiếu kỹ năng, khảo sát | P2 |
| 1.11 | Ngồi bàn làm việc với Canva (cầm bút cảm ứng) | Banner trang khoá, ảnh bìa | P2 |
| 1.12 | Giơ ngón cái | Nộp bài thành công, lưu thành công | P2 |
| 1.13 | Vẫy tay tạm biệt | Outro video, thông báo đăng xuất, rời khoá | P2 |
| 1.14 | Đội mũ tốt nghiệp, cầm chứng nhận | Trang hoàn thành khoá, chứng nhận | P2 |
| 1.15 | Cầm đồng hồ cát | Đơn đang chờ duyệt, danh sách chờ | P2 |
| 1.16 | Cầm loa nhỏ, nháy mắt (bí mật / mẹo) | Hộp "Mẹo nhanh" trong bài | P3 |
| 1.17 | Chuỗi khung hình nhảy (4–6 khung) | Hoạt ảnh đang tải, thay vòng xoay mặc định | P3 |
| 1.18 | Bộ biểu cảm khuôn mặt 12 kiểu (vui, buồn, ngạc nhiên, giận, yêu, ngại…) | Sticker phản hồi trong diễn đàn, Phòng tranh | P3 |
| 1.19 | Bản vẽ nét một màu (line art) của 6 tư thế chính | In ấn, áo, sticker vật lý, nền mờ | P3 |
| 1.20 | Bảng hướng dẫn nhân vật (tỉ lệ, màu, góc quay, những điều không làm) | Giữ ếch đồng nhất khi nhiều người vẽ | P2 |

Kích thước: gốc ≥ 1024 px, xuất 512 px PNG + WebP (≤ 60 KB), đặt trong `06_TaiNguyenChung/ThuongHieu/LinhVat/Sticker/` và `local_edtech/pix/frog/`.

---

## 2. Icon 3D cho phần thưởng và trạng thái (PNG 512, nền trong, 2 trạng thái sáng / khoá)

Thay toàn bộ emoji trong giao diện. Nguồn: 3dicons (CC0), đổi màu bằng Editor.

| # | Icon | Thay cho / dùng ở | Mức |
|---|---|---|---|
| 2.1 | Ngọn lửa (3 trạng thái: cháy, tắt, đóng băng) | 🔥 chuỗi ngày học, lịch chuỗi, bảng xếp hạng | P1 |
| 2.2 | Ngôi sao vàng | ⭐ số sao, phần thưởng câu đúng | P1 |
| 2.3 | Khiên (thẻ bảo vệ chuỗi; trạng thái có / trống) | 🛡️ ô thẻ bảo vệ | P1 |
| 2.4 | Huy chương 1, 2, 3 (vàng, bạc, đồng) | 🥇🥈🥉 bảng xếp hạng | P1 |
| 2.5 | Cúp | 🏆 kỷ lục, thử thách cuối khoá | P1 |
| 2.6 | Ổ khoá (đóng / mở) | 🔒 bài, phần, huy hiệu chưa mở | P1 |
| 2.7 | Não / bóng đèn | 🧠 ôn tập nhanh, "câu cần ôn" | P1 |
| 2.8 | Sách mở | 📘 hoạt động đã xong, tiến độ | P1 |
| 2.9 | Đồng hồ | ⏱️ phút học, thời lượng bài | P1 |
| 2.10 | Bia ngắm / mục tiêu | 🎯 điểm kiểm tra, mục tiêu ngày | P1 |
| 2.11 | Vương miện | Hạng 1, "Đại pháp sư" | P2 |
| 2.12 | Hộp quà | Phần thưởng hằng tháng cho top 5 | P2 |
| 2.13 | Tên lửa | Bắt đầu khoá, lên cấp | P2 |
| 2.14 | Lịch | Lịch học 12 tuần, hạn nộp | P2 |
| 2.15 | Biểu đồ | Hiệu suất học | P2 |
| 2.16 | Mũ tốt nghiệp | Hoàn thành khoá, chứng nhận | P2 |
| 2.17 | Cờ đích | Thử thách cuối khoá | P2 |
| 2.18 | Cái loa | Thông báo, tin mới | P2 |
| 2.19 | Tia sét | Học nhanh, ôn liên tục | P3 |
| 2.20 | Ngón cái lên / xuống | Đánh giá bài học | P3 |
| 2.21 | Kính lúp | Tìm kiếm, không có kết quả | P3 |
| 2.22 | Thư mục, tài liệu | Kho tài nguyên | P3 |

---

## 3. Huy hiệu khoá học (16 cái, PNG 512 + bản khoá xám)

Huy hiệu hiện có là bản tạm sinh bằng `09_CongNghe/tools/badge.html`. Cần một bộ đồng nhất, cùng phong cách 3D, mỗi cái có biểu tượng riêng của bài.

| # | Nhóm | Số lượng | Ghi chú | Mức |
|---|---|---|---|---|
| 3.1 | Sao bạc · theo bài (0.1, 0.2, 1.1–1.4, 2.1, 2.2, 3.1, 3.2) | 10 | Khung sao bạc + biểu tượng sản phẩm của bài (thiệp, poster, slide, CV, infographic…) | P1 |
| 3.2 | Huy hiệu vàng · theo module (M0–M3) | 4 | Khung khiên vàng + tên module, ếch đội vương miện nhỏ | P1 |
| 3.3 | Hoàn thành khoá học | 1 | Khung tròn teal–tím, mũ tốt nghiệp | P1 |
| 3.4 | Thiết kế xuất sắc | 1 | Khung vàng + ruby, sao 5 cánh | P1 |
| 3.5 | Bản "khoá" của cả 16 (xám, mờ 30%, ổ khoá) | 16 | Dùng ở trang huy hiệu | P1 |
| 3.6 | Huy hiệu chuỗi (7, 30, 100 ngày) | 3 | Khi muốn thêm huy hiệu thói quen | P3 |
| 3.7 | Huy hiệu cấp độ: Tập sự → Pháp sư → Đại pháp sư | 3 | Theo sổ tay §6, gắn với XP nếu bật lại | P3 |
| 3.8 | Huy hiệu cộng đồng (góp ý hay, khoe sản phẩm, trả lời giúp bạn) | 3 | Diễn đàn, Phòng tranh | P3 |
| 3.9 | Ảnh chia sẻ huy hiệu 1080×1080 ("Mình vừa đạt…") | 1 mẫu | Học viên khoe lên mạng xã hội | P3 |

---

## 4. Icon loại hoạt động (SVG, Phosphor Duotone, đặt trong ô màu bo 10px)

Thay icon đơn sắc mặc định của Moodle trong lộ trình, mục lục, trang huy hiệu.

| # | Loại | Màu ô | Icon Phosphor gợi ý | Mức |
|---|---|---|---|---|
| 4.1 | Video tương tác | Teal | `play-circle` | P1 |
| 4.2 | Bài đọc (page, book) | Xanh dương | `book-open-text` | P1 |
| 4.3 | Kiểm tra nhanh (quiz) | Tím | `question` / `exam` | P1 |
| 4.4 | Nộp sản phẩm (assign) | Cam | `upload-simple` / `paint-brush` | P1 |
| 4.5 | Phiếu kỹ năng (checklist) | Cam nhạt | `list-checks` | P1 |
| 4.6 | Tương tác SCORM | Vàng | `cursor-click` | P1 |
| 4.7 | Trò chơi H5P | Vàng | `game-controller` | P1 |
| 4.8 | Chứng nhận | Xanh lá | `certificate` | P1 |
| 4.9 | Khảo sát (feedback) | Hồng | `chat-circle-dots` | P1 |
| 4.10 | Lựa chọn (choice) | Hồng | `signpost` | P1 |
| 4.11 | Diễn đàn | Đỏ nhạt | `chats-circle` | P1 |
| 4.12 | Phòng tranh (diễn đàn khoe sản phẩm) | Tím nhạt | `images-square` | P2 |
| 4.13 | Từ điển (glossary) | Xanh dương | `translate` | P2 |
| 4.14 | Liên kết ngoài | Xám | `arrow-square-out` | P2 |
| 4.15 | Tài nguyên tải về | Xám | `download-simple` | P2 |

---

## 5. Icon giao diện (SVG nét, Phosphor Regular/Bold, 20–24 px, kế thừa màu chữ)

| # | Nhóm | Icon | Mức |
|---|---|---|---|
| 5.1 | Điều hướng | Trang chủ, Bảng điều khiển, Tổng quan khoá, Mục lục, Đóng/mở cột, Tìm kiếm | P2 |
| 5.2 | Tài khoản | Người dùng, Cài đặt, Đăng xuất, Thông báo (chuông), Tin nhắn | P2 |
| 5.3 | Trạng thái | Đúng (check), Sai (x), Thông tin (i), Cảnh báo (!), Khoá, Mở khoá, Đang tải | P1 |
| 5.4 | Học tập | Bắt đầu học (play), Tiếp theo / Trước (mũi tên), Ôn tập, Phát lại, Tốc độ phát, Phụ đề, Toàn màn hình | P2 |
| 5.5 | Thao tác | Tải xuống, Chia sẻ, Sao chép, Sửa, Xoá, Lọc, Sắp xếp, Mở rộng / Thu gọn | P2 |
| 5.6 | Cài đặt riêng của khoá | Âm thanh bật/tắt, Nhạc nền, Giọng ếch, Cỡ chữ, Giảm chuyển động, Chế độ tối/sáng | P2 |
| 5.7 | Nhóm 4C của bài (Kết nối · Khái niệm · Thực hành · Kết luận) | 4 icon cùng nét, dùng trên slide và trang đọc | P2 |
| 5.8 | Góp ý / báo lỗi (nút nổi) | Ếch nhỏ hoặc bong bóng chat | P2 |

---

## 6. Minh hoạ trạng thái trống, lỗi, hệ thống (ếch + đạo cụ, 320–480 px, WebP)

| # | Màn hình | Gợi ý hình | Mức |
|---|---|---|---|
| 6.1 | Chưa có huy hiệu | Ếch nhìn kệ trống | P1 |
| 6.2 | Chưa có câu ôn tập | Ếch ôm não, dấu tick | P1 |
| 6.3 | Chưa chọn lộ trình | Ếch đứng ở ngã ba biển chỉ đường | P1 |
| 6.4 | Không tìm thấy kết quả | Ếch cầm kính lúp, dấu ? | P1 |
| 6.5 | Trang 404 | Ếch lạc đường cầm bản đồ ngược | P1 |
| 6.6 | Không có quyền xem (403) | Ếch đứng trước cửa khoá | P1 |
| 6.7 | Bảo trì | Ếch ngủ / cầm cờ lê | P1 |
| 6.8 | Mất kết nối, lỗi máy chủ | Ếch buồn, dây cắm rút ra | P2 |
| 6.9 | Đơn đang chờ duyệt | Ếch cầm đồng hồ cát | P2 |
| 6.10 | Đơn bị từ chối / danh sách chờ | Ếch an ủi, ghế chờ | P2 |
| 6.11 | Chưa có bài nộp, Phòng tranh trống | Ếch cầm khung tranh trống | P2 |
| 6.12 | Diễn đàn chưa có bài | Ếch cầm micro | P2 |
| 6.13 | Chưa có dữ liệu biểu đồ | Ếch cầm biểu đồ trống | P2 |
| 6.14 | Hoàn thành khoá | Ếch đội mũ tốt nghiệp + pháo giấy | P2 |
| 6.15 | Đăng ký thành công, kiểm tra email | Ếch cầm phong bì | P2 |

---

## 7. Ảnh bìa, banner, thumbnail

| # | Thứ cần làm | Kích thước | Mức |
|---|---|---|---|
| 7.1 | Ảnh bìa khoá chính (trang chủ, bảng điều khiển) | 1280×720 | P1 |
| 7.2 | Ảnh bìa 3 khoá demo (Canva full tính năng, Canva + ChatGPT, Canva nâng cao) | 1280×720 | P1 |
| 7.3 | Ảnh nền banner trang khoá (thay gradient trơn, có lớp minh hoạ nhẹ phía phải) | 2400×800 | P2 |
| 7.4 | Banner từng phần (Mở đầu, M0–M3, Thử thách, Tài nguyên) | 1600×400 | P2 |
| 7.5 | Thumbnail bài học (đã có 15, cần bản WebP nhẹ cho web) | 1280×720 → WebP 640 | P2 |
| 7.6 | Ảnh chia sẻ (Open Graph) cho trang giới thiệu, trang khoá | 1200×630 | P1 |
| 7.7 | Banner trang Tổng quan khoá học | 2400×800 | P2 |
| 7.8 | Ảnh đầu thư email (chào mừng, duyệt đơn, nhắc chuỗi, chúc mừng top 5) | 1200×300 | P2 |
| 7.9 | Ảnh đại diện mặc định cho học viên chưa có ảnh (ếch nhiều màu) | 256×256, 6 màu | P3 |

---

## 8. Thương hiệu và kỹ thuật web

| # | Thứ cần làm | Kích thước | Mức |
|---|---|---|---|
| 8.1 | Bộ favicon đủ cỡ (16, 32, 48 ICO; 180 Apple; 192 + 512 PNG; bản maskable) | nhiều cỡ | P1 |
| 8.2 | Logo bản nền tối (chữ trắng) và bản một màu | SVG + PNG | P1 |
| 8.3 | Logo thu gọn (chỉ biểu tượng) cho thanh trên cùng trên điện thoại | SVG | P2 |
| 8.4 | Màn chờ khi mở từ màn hình chính (PWA splash) | 1242×2688 | P3 |
| 8.5 | Mẫu chứng nhận bản tiếng Anh, bản module 1–3 | A4 ngang | P2 |
| 8.6 | Hoạ tiết nền (pattern) EdTech nhẹ cho in ấn, slide chương | SVG | P3 |

---

## 9. Nội dung bài học (người làm bài dùng, chừa sẵn khung)

| # | Thứ cần làm | Mức |
|---|---|---|
| 9.1 | Khung ảnh chụp màn hình Canva có chú thích (mũi tên, vòng tròn tím, số thứ tự) | P2 |
| 9.2 | Khung "Đúng / Chưa đúng" (so sánh trước và sau) cho 4 nguyên tắc nhìn | P2 |
| 9.3 | Khung thiết bị (điện thoại, laptop, máy chiếu) để trình bày sản phẩm học viên | P2 |
| 9.4 | Bộ ví dụ poster, slide, CV, infographic mẫu (trước / sau) cho mỗi bài | P2 |
| 9.5 | Thẻ "Mẹo nhanh", "Lỗi thường gặp", "Phím tắt" (khung có icon) | P2 |
| 9.6 | Sơ đồ lộ trình khoá (1 trang) để in hoặc đặt trong bài Mở đầu | P3 |

---

## 10. Hiệu ứng chuyển động (CSS, tham khảo Animista; luôn tắt khi bật "Giảm chuyển động")

| # | Khoảnh khắc | Hiệu ứng (tên Animista) | Mức |
|---|---|---|---|
| 10.1 | Trả lời đúng | `bounce-in-top` + nhãn xanh `scale-in-center` | P1 |
| 10.2 | Trả lời sai | `shake-horizontal` (1 lần, 0.4s) | P1 |
| 10.3 | Nhận sao | `scale-in-center` + `puff-out-center` ngôi sao nhỏ bay lên | P2 |
| 10.4 | Mở khoá huy hiệu | `flip-in-ver-right` + ánh sáng quét chéo | P2 |
| 10.5 | Ngọn lửa chuỗi | `flicker-1` nhẹ, lặp chậm | P2 |
| 10.6 | Ếch đứng chờ | `bounce-top` nhỏ, lặp 6s | P2 |
| 10.7 | Thẻ xuất hiện khi vào trang | `fade-in-bottom` theo lượt (stagger 60ms) | P2 |
| 10.8 | Nút cần chú ý (Bắt đầu học lần đầu) | `pulsate-bck` 2 lần rồi dừng | P2 |
| 10.9 | Lên hạng / hoàn thành module | Pháo giấy (đã có) + `slide-in-elliptic-top-fwd` cho thẻ chúc mừng | P3 |
| 10.10 | Đang tải | Ếch nhảy (1.17) thay vòng xoay | P3 |

---

## 11. Truyền thông (dự trù)

| # | Thứ cần làm | Kích thước | Mức |
|---|---|---|---|
| 11.1 | Ảnh bìa fanpage CLB | 1640×624 | P3 |
| 11.2 | Mẫu bài đăng tuyển học viên, khai giảng | 1080×1350 | P3 |
| 11.3 | Mẫu story (khoe huy hiệu, top tuần) | 1080×1920 | P3 |
| 11.4 | Bộ sticker ếch in (cắt khuôn) | A5 | P3 |

---

## 12. Quy ước khi làm

- **Tên file:** `nhom-ten-trangthai.ext`, viết thường không dấu, ví dụ `icon3d-lua-chay.png`, `icon3d-lua-tat.png`, `frog-suy-nghi.webp`, `badge-bai-1-2-khoa.png`.
- **Định dạng:** icon nét SVG; icon 3D và sticker PNG 512 + WebP; ảnh bìa WebP ≤ 150 KB; minh hoạ trạng thái WebP ≤ 60 KB.
- **Thư mục:** gốc ở `06_TaiNguyenChung/` (theo nhóm: `Icon3D/`, `IconNet/`, `MinhHoa/`, `HuyHieu/`, `Banner/`), bản dùng trên web chép vào `09_CongNghe/moodle/plugins/local_edtech/pix/`.
- **Giấy phép:** ghi mọi nguồn vào `06_TaiNguyenChung/CREDITS.md` (tên, link, giấy phép, đã sửa gì). Storyset bắt buộc dòng credit ở chân trang có dùng hình.
- **Kiểm tra:** xem trên nền sáng và nền tối, ở 24 px và 96 px; icon khoá phải phân biệt được với icon sáng khi in đen trắng.

---

## 13. Ghi chú từ 5 nguồn (xem lại 06/12/2026)

| Nguồn | Dùng cho mục | Điều cần nhớ |
|---|---|---|
| **3dicons** (3dicons.co) | 2, 3 | Hơn 1.500 bản render, khoảng 200 icon, mã nguồn mở, có Editor đổi màu, góc nhìn và trộn icon. Bản miễn phí giấy phép CC0 (thương mại, không cần ghi nguồn); bản Pro / ảnh xuất từ Editor Pro cần đọc lại điều khoản. Danh sách hay tải: Clock, Computer, Trophy, Rocket, Bulb, Calendar, Megaphone, Star, Mic, Mobile, Wallet, Chart, Flash, Link, Shield, Notebook, Medal, Zoom, Lock, Gift, Crown, Flag, Cap, Folder, Thumb up/down. |
| **Iconbuddy** (iconbuddy.com) | 4, 5 | Công cụ tìm trong hơn 300.000 icon mã nguồn mở của khoảng 200 bộ (Phosphor, Tabler, Lucide, Material Symbols, Fluent Emoji, Solar, Huge Icons…). Giấy phép theo bộ gốc: MIT/Apache tự do, CC BY phải ghi nguồn. Có plugin Figma, VS Code, Chrome. Bản Pro trọn đời 89 USD (không cần). |
| **Storyset** (storyset.com) | 6, 7 (phụ) | Nhóm Education có: Test, College, Graduation, School, Student, Teacher, Back to school, Maths, E-learning, Classroom. Đổi màu theo HEX, animate, xuất SVG/PNG/GIF/MP4. Điều khoản: miễn phí khi **ghi credit Storyset**; bỏ credit cần Flaticon Premium; **không được cho bên thứ ba dùng lại** (không đưa file cho học viên tải). |
| **10015.io** | 7, 8, kỹ thuật | 46 công cụ ảnh (cắt, đổi cỡ, nén ảnh tới KB, đổi SVG sang PNG, đổi nét SVG thành vùng tô, tách màu từ ảnh, tạo blob/pattern SVG), 12 công cụ CSS (gradient, bóng, loader, hình dạng), 6 công cụ màu, tìm cặp Google Fonts. Dùng để xử lý, không lấy làm nguồn hình. |
| **Animista** (animista.net) | 10 | 6 nhóm: Basic, Entrances, Exits, Text, Attention (vibrate, flicker, shake, jello, wobble, bounce, pulsate, blink), Background. Chỉnh thời lượng, kiểu chuyển (có easeOutBack), độ trễ, số lần lặp; xuất class + keyframes. Giấy phép FreeBSD, dùng thương mại được. Chỉ animate `transform` và `opacity`. |
