<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['info'] = 'Yếu tố này cho phép việc KHÔNG phải là quản trị viên được tính là một yếu tố. Mục đích sử dụng của nó là để đảm bảo quản trị viên yêu cầu bảo mật chặt chẽ hơn, để người dùng thông thường nhận được trọng lượng miễn phí, trong khi quản trị viên phải sử dụng các yếu tố khác.';
$string['pluginname'] = 'Không phải quản trị viên';
$string['privacy:metadata'] = 'Plugin yếu tố không phải quản trị viên không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['settings:description'] = 'Tất cả người dùng ngoại trừ quản trị viên trang web đều nhận được điểm cho yếu tố này. Điều này cho phép bạn yêu cầu các yếu tố xác thực bổ sung cho quản trị viên trang web.';
$string['settings:shortdescription'] = 'Yêu cầu các yếu tố xác thực bổ sung cho quản trị viên.';
$string['settings:weight_help'] = 'Yếu tố này được dành cho người dùng thường xuyên, vì vậy quản trị viên phải có nhiều yếu tố hơn người dùng thông thường để vượt qua.';
$string['summarycondition'] = 'không phải là quản trị viên';
