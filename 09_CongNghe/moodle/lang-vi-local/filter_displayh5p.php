<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['allowedsourceslist'] = 'Nguồn được phép';
$string['allowedsourceslistdesc'] = 'Danh sách các URL mà người dùng có thể nhúng nội dung H5P. Nếu không có URL nào được chỉ định thì tất cả các URL sẽ vẫn ở dạng liên kết và không được hiển thị dưới dạng nội dung H5P được nhúng.

 \'[id]\' là phần giữ chỗ cho ID nội dung H5P trong nguồn bên ngoài.
Ví dụ:

 - H5P.com: https://[xxxxxx].h5p.com/content/[id]
- Wordpress: http://myserver/wp-admin/admin-ajax.php?action=h5p_embed&id=[id]';
$string['filtername'] = 'Hiển thị H5P';
$string['privacy:metadata'] = 'Bộ lọc H5P hiển thị không lưu trữ bất kỳ dữ liệu cá nhân nào.';
