<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['cachedef_serverversions'] = 'Thông tin phiên bản máy chủ ma trận cho các máy chủ đang chạy';
$string['matrix:moderator'] = 'Người điều hành ma trận';
$string['matrixaccesstoken'] = 'Mã thông báo truy cập';
$string['matrixaccesstoken_desc'] = 'Mã thông báo truy cập cho tài khoản sẽ thực hiện các hành động trên máy chủ gia đình.';
$string['matrixelementurl'] = 'URL web phần tử';
$string['matrixhomeservername'] = 'Tên máy chủ gia đình';
$string['matrixhomeservername_desc'] = 'Phần sau <code>@user:</code> trong ID ma trận của bạn (ví dụ: <code>example.com</code> trong <code>@user:example.com</code>)';
$string['matrixhomeserverurl'] = 'URL máy chủ gia đình';
$string['matrixhomeserverurl_desc'] = 'URL máy chủ để kết nối và tạo tài khoản, ví dụ: https://matrix.example.com.';
$string['matrixinvalidcharacter'] = 'Nhân vật không được phép';
$string['matrixroomtopic'] = 'Chủ đề phòng';
$string['matrixroomtopic_help'] = 'Một mô tả ngắn gọn về mục đích sử dụng của căn phòng này.';
$string['matrixuserid'] = 'ID người dùng ma trận';
$string['matrixuserprefix'] = 'Tiền tố người dùng';
$string['matrixuserprefix_desc'] = 'Tiền tố cho tên người dùng dạng số (ví dụ: \'12345\' trở thành \'user12345\'). Xem tài liệu <a href="https://spec.matrix.org/latest/appendices/#user-identifiers" target="_blank">Mã định danh người dùng đặc tả ma trận</a> để biết các ký tự được phép.';
$string['pluginname'] = 'Ma trận';
$string['privacy:metadata'] = 'Plugin giao tiếp Matrix không lưu trữ bất kỳ dữ liệu cá nhân nào.';
