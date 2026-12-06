<?php
// Việt hoá chuỗi tiếng Anh còn sót ở khối "Mục truy cập gần đây" trên Bảng điều khiển.
// Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php --lang.
defined('MOODLE_INTERNAL') || die();

$string['moreitems'] = 'Xem thêm';
$string['noitems'] = 'Chưa có mục nào gần đây';
$string['pluginname'] = 'Mục truy cập gần đây';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['privacy:metadata:block_recentlyaccesseditemstablesummary'] = 'Khối các mục được truy cập gần đây lưu trữ thông tin về các mục mà người dùng đã truy cập gần đây';
$string['privacy:metadata:cmid'] = 'ID của hoạt động hoặc tài nguyên';
$string['privacy:metadata:courseid'] = 'Tất nhiên mục này thuộc về';
$string['privacy:metadata:timeaccess'] = 'Thời điểm người dùng truy cập mục này lần cuối';
$string['privacy:metadata:userid'] = 'ID của người dùng đã truy cập mục';
$string['privacy:recentlyaccesseditemspath'] = 'Các mục được truy cập gần đây';
$string['recentlyaccesseditems:myaddinstance'] = 'Thêm khối mục mới được truy cập gần đây vào Bảng điều khiển';
