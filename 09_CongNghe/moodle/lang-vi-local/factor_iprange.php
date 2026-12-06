<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['allowedipsempty'] = 'Hiện tại sẽ không có ai vượt qua được yếu tố này! Bạn có thể thêm địa chỉ IP của riêng mình (<i>{$a->ip}</i>)';
$string['allowedipshasmyip'] = 'IP của bạn (<i>{$a->ip}</i>) có trong danh sách và bạn sẽ vượt qua yếu tố này.';
$string['allowedipshasntmyip'] = 'IP của bạn (<i>{$a->ip}</i>) không có trong danh sách và bạn sẽ không vượt qua được yếu tố này.';
$string['pluginname'] = 'dải IP';
$string['privacy:metadata'] = 'Plugin yếu tố phạm vi IP không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['settings:description'] = 'Bật xác minh người dùng tự động bằng địa chỉ IP. Điều này không yêu cầu người dùng thiết lập và có thể cung cấp thông tin đăng nhập an toàn, liền mạch trên các mạng đáng tin cậy.';
$string['settings:safeips'] = 'Dải IP an toàn';
$string['settings:safeips_help'] = 'Nhập danh sách các địa chỉ IP hoặc mạng con sẽ được tính là hệ số vượt qua. Nếu trống không ai sẽ vượt qua yếu tố này. {$a->info} {$a->syntax}';
$string['settings:shortdescription'] = 'Sử dụng địa chỉ IP để tự động xác minh danh tính của người dùng.';
$string['summarycondition'] = 'đang ở trên một mạng bảo mật';
