<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['pluginname'] = 'Nhóm thuần tập';
$string['privacy:metadata'] = 'Plugin yếu tố đoàn hệ không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['settings:cohort'] = 'Nhóm thuần tập không vượt qua';
$string['settings:cohort_help'] = 'Chọn các nhóm thuần tập sẽ không vượt qua được yếu tố này. Điều này cho phép bạn buộc các nhóm thuần tập này sử dụng các yếu tố khác để xác thực.';
$string['settings:description'] = '<p>Chọn nhóm người dùng phải sử dụng các yếu tố bổ sung để xác thực. Nếu yếu tố này không được thiết lập, theo mặc định, tất cả các nhóm sẽ được yêu cầu sử dụng các yếu tố bổ sung.</p>
<p>Yếu tố này yêu cầu tạo một nhóm.</p>';
$string['settings:shortdescription'] = 'Chỉ định nhóm người dùng nào phải sử dụng các yếu tố khác để xác thực. Phải kết hợp với các yếu tố khác.';
$string['summarycondition'] = 'KHÔNG có bất kỳ nhóm thuần tập nào sau đây được chỉ định trong bất kỳ bối cảnh nào: {$a}';
