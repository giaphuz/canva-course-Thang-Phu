<?php
// Việt hoá chuỗi tiếng Anh còn sót ở khối "Khoá học có gắn sao".
// Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php --lang.
defined('MOODLE_INTERNAL') || die();

$string['nocourses'] = 'Chưa có khoá nào gắn sao';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['displaycategories'] = 'Hiển thị danh mục';
$string['displaycategories_help'] = 'Hiển thị danh mục khoá học trên các mục khối khoá học được gắn dấu sao.';
$string['privacy:metadata'] = 'Khối khoá học được gắn dấu sao không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['starredcourses:myaddinstance'] = 'Thêm khối khoá học được gắn dấu sao mới vào Trang tổng quan';
