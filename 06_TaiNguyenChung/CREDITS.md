# Nguồn và giấy phép tài nguyên hình ảnh

Mỗi tài nguyên lấy từ bên ngoài ghi một dòng: tên, nguồn, giấy phép, đã sửa gì. Xem quy ước ở `08_UXUI/SoTay/DANH-MUC-HINH-ANH-ICON.md` §12.

## Icon 3D (`Icon3D/`, bản web ở `09_CongNghe/moodle/plugins/local_edtech/pix/i3d/`)

Nguồn: **3dicons** (https://3dicons.co), bộ v1, kiểu "color", góc "dynamic". Giấy phép **CC0**: dùng thương mại tự do, không bắt buộc ghi nguồn. Ghi ở đây để biết gốc.
Tải ngày 06/12/2026, ảnh xem trước 400×400 nền trắng (`Icon3D/goc/`).

Đã sửa:
- Tách nền trắng thành trong suốt: chỉ xoá vùng trắng nối với mép ảnh, viền mềm bằng color-to-alpha. Script: `09_CongNghe/tools/tachnen_icon3d.py`.
- Cắt sát, xuất PNG 256 px và WebP 128 px.
- `sao` (Star): đổi màu đỏ cam sang vàng `#FFC800` bằng gradient map.
- `cup` (Trophy): đổi bạc sang vàng bằng gradient map.

| Tệp | Icon gốc trên 3dicons |
|---|---|
| lua | Fire |
| sao | Star (đã đổi màu) |
| khien | Shield |
| huy-chuong | Medal |
| cup | Trophy (đã đổi màu) |
| khoa | Lock |
| bong-den | Bulb |
| so-tay | Notebook |
| dong-ho | Clock |
| muc-tieu | Target |
| vuong-mien | Crown |
| qua | Gift |
| ten-lua | Rocket |
| lich | Calender |
| bieu-do | Chart |
| co-dich | Flag |
| loa | Megaphone |
| dau-tick | Tick |
| bong-tuyet | Snowflake |
| kinh-lup | Zoom |
| ruy-bang | Ribbon |
| but | Pencil |
| buc-anh | Picture |
| chu | Text |
| tep-moi | File new |
| may-tinh | Computer |
| tep-chu | File text |
| bang-mau | Color palette |
| co-ve | Painting brush |

## Huy hiệu v2 (`HuyHieu/v2/`)
Tự thiết kế (`09_CongNghe/tools/badge_v2.html`, xuất bằng `node render_assets.js --badges2`). Biểu tượng giữa lấy từ bộ icon 3D ở trên (CC0) và sticker ếch Tếch.
Đưa vào Moodle bằng `09_CongNghe/moodle/build/huy_hieu_v2.php`.

## Linh vật ếch Tếch
Tài sản riêng của CLB EdTech Bách Khoa (`ThuongHieu/LinhVat/`).
