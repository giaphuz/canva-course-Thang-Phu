<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['event:token_created'] = 'Đã tạo mã thông báo MFA.';
$string['form:trust'] = 'Tin tưởng thiết bị này trong {$a}.';
$string['pluginname'] = 'Tin tưởng thiết bị này';
$string['privacy:metadata'] = 'Plugin Tin cậy yếu tố thiết bị này không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['settings:description'] = 'Cho phép người dùng bỏ qua xác thực bổ sung trên các thiết bị được đánh dấu là đáng tin cậy sau lần xác thực đầu tiên.';
$string['settings:expireovernight'] = 'Hết hạn niềm tin qua đêm';
$string['settings:expireovernight_help'] = 'Điều này buộc mã thông báo hết hạn qua đêm, ngăn chặn sự gián đoạn giữa trưa cho người dùng. Thay vào đó, họ sẽ được yêu cầu xác thực đa yếu tố vào đầu một ngày sau khi hết hạn.';
$string['settings:expiry'] = 'Thời hạn tin cậy';
$string['settings:expiry_help'] = 'Khoảng thời gian mà một thiết bị được tin cậy trước khi yêu cầu xác thực đa yếu tố mới.';
$string['settings:shortdescription'] = 'Cho phép người dùng bỏ qua xác thực trên các thiết bị được đánh dấu là đáng tin cậy. Cần kết hợp với các yếu tố khác.';
$string['summarycondition'] = 'người dùng trước đây đã tin cậy thiết bị này';
$string['tokenstoredindevice'] = 'Người dùng có ID {$a->userid} có mã thông báo xác thực đa yếu tố được lưu trữ trên thiết bị của họ. <br> Thông tin: {$a->string}.';
