# Video mục ② "Hướng dẫn sử dụng khoá học và các tính năng"

Video làm bằng mã, giống hai video bài 0.1 và 0.2: đoạn intro Canva (lấy nguyên từ video bài 0.2) → thẻ tiêu đề →
nội dung và mục tiêu → các cảnh có giọng đọc, ảnh quay màn hình khoá học thật → tổng kết → thẻ "Bài tiếp theo".
Kết quả: `04_VideoHoanChinh/MV/V0_HuongDanSuDungKhoaHoc_v1.mp4` (1920×1080, 30 fps).

| Tệp | Việc |
|---|---|
| `video_muc2.json` | Kịch bản: lời đọc (`say`), từng hình (`shots`), vòng đánh dấu, bảng; `cue` là cụm chữ khiến hình đổi đúng lúc người đọc nhắc tới |
| `video_muc2_data.php` | Tạo học viên minh hoạ "Minh Anh" và 6 bạn cùng bảng (tên Việt) để quay; `xoa` xoá sạch |
| `video_quay.js` | Quay màn hình khoá học bằng Chrome không giao diện (đăng nhập học viên minh hoạ) |
| `video_muc2_tts.py` | Giọng đọc nữ Microsoft HoaiMy (gói `edge-tts`), một tệp mp3 mỗi cảnh |
| `video_muc2_kiemtra_giong.py` | Nghe lại bằng Whisper: báo chỗ đọc sai và ghi mốc từng chữ cho `cue` |
| `video_muc2_slide.html` | Khung slide (thanh tiêu đề gradient, thẻ nền xanh nhạt, chân trang EDTECH BK) |
| `video_muc2.js` | Chụp slide, dựng bằng ffmpeg, ghép thành video |

## Làm lại
```powershell
$S = "<thư mục tạm>"
php 09_CongNghe/tools/video_muc2_data.php tao "$S/mk.txt"
node 09_CongNghe/tools/video_quay.js "$S/shots" "$S/mk.txt"          # xong thì: php video_muc2_data.php xoa
python 09_CongNghe/tools/video_muc2_tts.py 09_CongNghe/tools/video_muc2.json "$S/work"
python 09_CongNghe/tools/video_muc2_kiemtra_giong.py 09_CongNghe/tools/video_muc2.json "$S/work"
node 09_CongNghe/tools/video_muc2.js "$S/work" "$S/shots"           # thêm --only D02,D03 để xem thử vài cảnh, --force để chụp lại slide
```
Lưu ý: khi sửa tính năng khoá học, quay lại ảnh màn hình (`video_quay.js`) và sửa lời đọc trong `video_muc2.json`.
