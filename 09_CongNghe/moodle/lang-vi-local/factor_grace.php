<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['info'] = 'Cho phép đăng nhập mà không cần yếu tố khác trong một khoảng thời gian nhất định.';
$string['pluginname'] = 'Thời gian ân hạn';
$string['preferences'] = 'Tuỳ chọn người dùng';
$string['privacy:metadata'] = 'Plugin yếu tố thời gian ân hạn không lưu trữ bất kỳ dữ liệu cá nhân nào';
$string['redirectsetup'] = 'Bạn phải hoàn tất thiết lập cho xác thực đa yếu tố trước khi có thể tiếp tục.';
$string['revokeexpiredfactors'] = 'Thu hồi các yếu tố thời gian gia hạn đã hết hạn';
$string['settings:customwarning'] = 'Nội dung biểu ngữ cảnh báo';
$string['settings:customwarning_help'] = 'Thêm nội dung vào đây để thay thế thông báo cảnh báo gia hạn bằng nội dung HTML tuỳ chỉnh. Việc thêm {timeremaining} vào văn bản sẽ thay thế nó bằng thời gian gia hạn hiện tại cho người dùng và {setuplink} sẽ thay thế bằng URL của trang thiết lập cho người dùng.';
$string['settings:description'] = 'Cho phép người dùng đăng nhập mà không cần MFA trong một khoảng thời gian nhất định, cho họ thời gian để thiết lập các yếu tố xác thực. Sau khi hết thời gian gia hạn, người dùng phải sử dụng MFA để đăng nhập.';
$string['settings:forcesetup'] = 'Thiết lập hệ số lực';
$string['settings:forcesetup_help'] = 'Buộc người dùng đến trang tuỳ chọn để thiết lập xác thực đa yếu tố khi hết thời gian gia hạn. Nếu bỏ chọn, người dùng sẽ không thể xác thực khi hết thời gian gia hạn.';
$string['settings:graceperiod'] = 'Thời gian ân hạn';
$string['settings:graceperiod_help'] = 'Khoảng thời gian người dùng có thể truy cập trang web mà không cần cấu hình và kích hoạt các yếu tố.';
$string['settings:ignorelist'] = 'Yếu tố bị bỏ qua';
$string['settings:ignorelist_help'] = 'Thời gian gia hạn sẽ không tính điểm nếu có những yếu tố khác mà người dùng có thể sử dụng để xác thực bằng xác thực đa yếu tố. Mọi yếu tố ở đây sẽ không được tính vào thời gian ân hạn khi quyết định có cho điểm hay không. Điều này có thể cho phép thời gian gia hạn cho phép xác thực nếu một yếu tố khác như email có vấn đề về cấu hình hoặc hệ thống.';
$string['settings:shortdescription'] = 'Cho phép người dùng đăng nhập mà không cần MFA trong một khoảng thời gian nhất định, giúp họ có thời gian thiết lập các yếu tố xác thực.';
$string['setupfactors'] = 'Bạn hiện đang trong thời gian gia hạn và có thể không có đủ yếu tố được thiết lập để đăng nhập sau khi thời gian gia hạn hết hạn. Đi tới {$a->url} để kiểm tra trạng thái xác thực của bạn và thiết lập thêm các yếu tố xác thực. Thời gian gia hạn của bạn sẽ hết hạn sau {$a->time}.';
$string['summarycondition'] = 'đang trong thời gian gia hạn';
