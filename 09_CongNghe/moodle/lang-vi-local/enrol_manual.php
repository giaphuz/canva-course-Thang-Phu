<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addtogroup'] = 'Thêm vào nhóm';
$string['managemanualenrolements'] = 'Quản lý đăng ký thủ công';
$string['manual:config'] = 'Định cấu hình phiên bản đăng ký thủ công';
$string['manual:unenrolself'] = 'Tự huỷ đăng ký khỏi khoá học';
$string['showgroups'] = 'Hiển thị nhóm';
$string['wscannotenrol'] = 'Phiên bản plugin không thể đăng ký người dùng vào khoá học theo cách thủ công id = {$a->courseid}';
$string['wsnoinstance'] = 'Phiên bản plugin đăng ký thủ công không tồn tại hoặc bị vô hiệu hoá đối với khoá học (id = {$a->courseid})';
