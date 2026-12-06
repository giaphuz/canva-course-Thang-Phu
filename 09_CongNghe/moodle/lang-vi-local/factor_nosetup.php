<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['deleteunusablefactors'] = 'Xoá các yếu tố MFA tuỳ chọn không sử dụng được';
$string['info'] = 'Yếu tố này sẽ vượt qua nếu người dùng không thiết lập các yếu tố khác.';
$string['pluginname'] = 'MFA tuỳ chọn';
$string['privacy:metadata'] = 'Plugin MFA tuỳ chọn không lưu trữ bất kỳ dữ liệu cá nhân nào';
$string['settings:description'] = 'Cho phép người dùng chưa thiết lập bất kỳ yếu tố xác thực nào khác bỏ qua MFA cho đến khi thêm yếu tố xác thực khác.';
$string['settings:shortdescription'] = 'Cho phép người dùng bỏ qua MFA nếu chưa thiết lập bất kỳ yếu tố xác thực nào khác.';
$string['summarycondition'] = 'không có yếu tố nào khác được thiết lập';
