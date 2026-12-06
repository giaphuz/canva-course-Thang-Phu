<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['buffersize'] = 'Kích thước bộ đệm';
$string['buffersize_help'] = 'Số lượng mục nhật ký được chèn vào trong một thao tác cơ sở dữ liệu hàng loạt, giúp cải thiện hiệu suất.';
$string['conectexception'] = 'Không thể kết nối với cơ sở dữ liệu.';
$string['create'] = 'Tạo';
$string['databasecollation'] = 'Đối chiếu cơ sở dữ liệu';
$string['databasehandlesoptions'] = 'Tuỳ chọn xử lý cơ sở dữ liệu';
$string['databasehandlesoptions_help'] = 'Cơ sở dữ liệu từ xa có xử lý các tuỳ chọn riêng của nó không.';
$string['databasepersist'] = 'Kết nối cơ sở dữ liệu liên tục';
$string['databaseschema'] = 'Lược đồ cơ sở dữ liệu';
$string['databasesettings'] = 'Cài đặt cơ sở dữ liệu';
$string['databasesettings_help'] = 'Chi tiết kết nối cho cơ sở dữ liệu nhật ký bên ngoài: {$a}';
$string['databasetable'] = 'Bảng cơ sở dữ liệu';
$string['databasetable_help'] = 'Tên của bảng nơi nhật ký sẽ được lưu trữ. Bảng này phải có cấu trúc giống với cấu trúc được sử dụng bởi logstore_standard (mdl_logstore_standard_log).';
$string['filters'] = 'Lọc nhật ký';
$string['filters_help'] = 'Bật bộ lọc loại trừ một số hành động được ghi lại.';
$string['includeactions'] = 'Bao gồm các hành động thuộc loại này';
$string['includelevels'] = 'Bao gồm các hành động với các trình độ học vấn này';
$string['jsonformat'] = 'định dạng JSON';
$string['jsonformat_desc'] = 'Sử dụng định dạng JSON tiêu chuẩn thay vì dữ liệu được tuần tự hoá PHP trong trường cơ sở dữ liệu \'khác\'.';
$string['logguests'] = 'Ghi lại hành động của khách';
$string['other'] = 'Khác';
$string['participating'] = 'Tham gia';
$string['pluginname'] = 'Nhật ký cơ sở dữ liệu bên ngoài';
$string['pluginname_desc'] = 'Một plugin nhật ký lưu trữ các mục nhật ký trong bảng cơ sở dữ liệu bên ngoài.';
$string['privacy:metadata:log'] = 'Tập hợp các sự kiện trong quá khứ';
$string['privacy:metadata:log:anonymous'] = 'Liệu sự kiện có được gắn cờ là ẩn danh hay không';
$string['privacy:metadata:log:eventname'] = 'Tên sự kiện';
$string['privacy:metadata:log:ip'] = 'Địa chỉ IP được sử dụng tại thời điểm xảy ra sự kiện';
$string['privacy:metadata:log:origin'] = 'Nguồn gốc của sự kiện';
$string['privacy:metadata:log:other'] = 'Thông tin bổ sung về sự kiện';
$string['privacy:metadata:log:realuserid'] = 'ID của người dùng thực đằng sau sự kiện khi giả mạo người dùng.';
$string['privacy:metadata:log:relateduserid'] = 'ID của người dùng liên quan đến sự kiện này';
$string['privacy:metadata:log:timecreated'] = 'Thời điểm xảy ra sự việc';
$string['privacy:metadata:log:userid'] = 'ID của người dùng đã kích hoạt sự kiện này';
$string['read'] = 'Đọc';
$string['tablenotfound'] = 'Không tìm thấy bảng được chỉ định';
$string['teaching'] = 'Giảng dạy';
$string['testingsettings'] = 'Đang kiểm tra cài đặt cơ sở dữ liệu...';
$string['testsettings'] = 'Kiểm tra kết nối';
$string['update'] = 'cập nhật';
