<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['info'] = 'Kiểm tra loại xác thực được sử dụng để đăng nhập dưới dạng yếu tố MFA.';
$string['pluginname'] = 'Loại xác thực';
$string['privacy:metadata'] = 'Plugin yếu tố loại xác thực không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['settings:description'] = 'Tự động xác minh người dùng dựa trên loại xác thực của họ.';
$string['settings:goodauth'] = 'Các loại xác thực yếu tố';
$string['settings:goodauth_help'] = 'Chọn tất cả các loại xác thực sẽ đạt được điểm từ yếu tố này. Các loại xác thực khác sẽ không được coi là không thành công trong MFA nhưng sẽ không đạt được điểm trọng số của yếu tố này.';
$string['settings:shortdescription'] = 'Cho phép người dùng bỏ qua các bước xác thực bổ sung dựa trên loại xác thực của họ.';
$string['summarycondition'] = 'có loại xác thực là {$a}';
