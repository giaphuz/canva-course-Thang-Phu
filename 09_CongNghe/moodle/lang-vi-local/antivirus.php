<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['antiviruscommonsettings'] = 'Cài đặt chống vi-rút phổ biến';
$string['dataerrordesc'] = 'Đã xảy ra lỗi quét dữ liệu.';
$string['dataerrorname'] = 'Lỗi quét dữ liệu';
$string['emailadditionalinfo'] = 'Các chi tiết bổ sung được trả về từ công cụ vi-rút: ';
$string['emailcontenthash'] = 'Băm nội dung: ';
$string['enablequarantine_help'] = 'Nếu được bật, mọi tệp được phát hiện là vi-rút sẽ được đặt trong thư mục cách ly ([dataroot]/{$a}) để kiểm tra sau. Việc tải lên Moodle sẽ thất bại. Nếu bạn đã cài đặt bất kỳ chương trình quét vi-rút cấp hệ thống tệp nào, thì thư mục cách ly phải được loại trừ khỏi quá trình kiểm tra chống vi-rút để tránh phát hiện các tệp đã cách ly.';
$string['fileerrordesc'] = 'Đã xảy ra lỗi quét tệp.';
$string['fileerrorname'] = 'Lỗi quét tập tin';
$string['notifylevel'] = 'Mức độ thông báo';
$string['notifylevel_help'] = 'Các cấp độ thông tin khác nhau mà bạn muốn được thông báo';
$string['notifylevelerror'] = 'Đã phát hiện các mối đe doạ và lỗi máy quét';
$string['notifylevelfound'] = 'Chỉ các mối đe doạ được phát hiện';
$string['threshold'] = 'Ngưỡng kiểm tra trạng thái';
$string['threshold_desc'] = 'Khoảng thời gian lùi lại để kiểm tra các kết quả trước đó để tìm lỗi, v.v. như đã báo cáo trong {$a}.';
