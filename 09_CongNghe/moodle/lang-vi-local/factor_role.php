<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['pluginname'] = 'Vai trò';
$string['privacy:metadata'] = 'Plugin Yếu tố vai trò không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['settings:description'] = 'Chọn các vai trò phải sử dụng các yếu tố bổ sung để xác thực. Nếu yếu tố này không được bật, tất cả các vai trò sẽ được yêu cầu sử dụng yếu tố bổ sung.';
$string['settings:roles'] = 'Vai trò không vượt qua';
$string['settings:roles_help'] = 'Chọn các vai trò sẽ không vượt qua được yếu tố này. Điều này cho phép bạn buộc các vai trò này sử dụng các yếu tố khác để xác thực.';
$string['settings:shortdescription'] = 'Chỉ định người dùng nào phải sử dụng các yếu tố khác để xác thực, dựa trên vai trò của họ. Phải kết hợp với các yếu tố khác.';
$string['summarycondition'] = 'KHÔNG được giao bất kỳ vai trò nào sau đây trong bất kỳ bối cảnh nào: {$a}';
