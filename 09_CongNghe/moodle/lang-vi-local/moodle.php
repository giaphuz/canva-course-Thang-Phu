<?php
// Chỉnh câu chữ tiếng Việt của Moodle cho khoá Canva. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php.
defined('MOODLE_INTERNAL') || die();

$string['myhome'] = 'Bảng điều khiển';
$string['showmore'] = 'Xem thêm';
$string['showless'] = 'Thu gọn';
$string['coursetitle'] = 'Khoá: {$a->course}';
$string['coursesectiontitle'] = 'Khoá: {$a->course}, {$a->sectionname}: {$a->sectiontitle}';

// Câu đã có trên máy giaphuz (build/vi_local_strings.php), gộp vào để deploy.py không ghi đè mất.
$string['loginenterpassword'] = 'Nhập mật khẩu';
$string['loginenterusernameoremail'] = 'Nhập tên tài khoản hoặc email';
$string['loginforgotpassword'] = 'Quên mật khẩu?';
$string['loginseparatoror'] = 'HOẶC';
$string['statusdone'] = 'Đã xong';
$string['administrationsite'] = 'Quản trị';
