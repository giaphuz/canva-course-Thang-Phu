<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['capability:cannotpassfactor'] = 'Phải sử dụng yếu tố khác trong MFA để xác thực';
$string['pluginname'] = 'Khả năng của người dùng';
$string['privacy:metadata'] = 'Plugin hệ số khả năng người dùng không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['settings:adminpasses'] = 'Quản trị viên trang web có thể vượt qua yếu tố này';
$string['settings:adminpasses_help'] = 'Theo mặc định, quản trị viên vượt qua tất cả các cuộc kiểm tra khả năng, bao gồm cả cuộc kiểm tra sử dụng \'yếu tố/khả năng:cannotpassfactor\', nghĩa là họ sẽ không đạt được yếu tố này.
Nếu được chọn thì tất cả quản trị viên trang sẽ vượt qua yếu tố này nếu họ không có khả năng này từ vai trò khác.
Nếu quản trị viên trang không kiểm tra sẽ không đạt được yếu tố này.';
$string['settings:description'] = '<p>Sử dụng hệ số khả năng/khả năng:cannotpassfactor để chỉ định người dùng nào phải sử dụng hệ số khác để xác thực.</p>
<p>Cho phép khả năng này đối với các vai trò đã chọn trong <a href="roles/manage.php">Xác định vai trò</a>.</p>';
$string['settings:shortdescription'] = 'Chỉ định người dùng nào phải sử dụng các yếu tố khác để xác thực. Phải kết hợp với các yếu tố khác.';
$string['summarycondition'] = 'KHÔNG có khả năng \'yếu tố/khả năng:cannotpassfactor\' trong bất kỳ vai trò nào kể cả quản trị viên trang web.';
