<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['action:manage'] = 'Quản lý số điện thoại di động';
$string['action:revoke'] = 'Xoá số điện thoại di động';
$string['addnumber'] = 'Số điện thoại di động';
$string['clientnotfound'] = 'Không tìm thấy ứng dụng khách dịch vụ AWS. Khách hàng phải có đầy đủ tên lớp, ví dụ: \\Aws\\S3\\S3Client.';
$string['editphonenumber'] = 'Chỉnh sửa số điện thoại';
$string['editphonenumberinfo'] = 'Nếu bạn không nhận được mã hoặc nhập sai số, vui lòng chỉnh sửa số đó và thử lại.';
$string['error:emptyverification'] = 'Mã trống. Hãy thử lại.';
$string['error:wrongphonenumber'] = 'Số điện thoại bạn cung cấp không có định dạng hợp lệ.';
$string['error:wrongverification'] = 'Mã sai. Hãy thử lại.';
$string['errorawsconection'] = 'Lỗi kết nối với máy chủ AWS: {$a}';
$string['errorsmssent'] = 'Lỗi gửi tin nhắn SMS chứa mã xác minh của bạn.';
$string['event:smssent'] = 'Đã gửi tin nhắn SMS.';
$string['event:smssentdescription'] = 'Người dùng có ID {$a->userid} đã được gửi mã xác minh qua SMS. Thông tin: {$a->debuginfo}';
$string['info'] = 'Có mã xác minh được gửi đến số điện thoại di động bạn chọn.';
$string['logindesc'] = 'Để giữ an toàn cho tài khoản của bạn, chúng tôi cần kiểm tra xem đó có thực sự là bạn hay không. Chúng tôi đã gửi mã tới <strong>{$a}</strong>. Vui lòng nhập mã bên dưới để tiếp tục.';
$string['loginoption'] = 'Nhận mã qua SMS';
$string['loginskip'] = 'Tôi không nhận được mã';
$string['loginsubmit'] = 'Tiếp tục';
$string['logintitle'] = 'Nhập mã xác minh được gửi tới điện thoại di động của bạn';
$string['managefactor'] = 'Quản lý tin nhắn SMS';
$string['managefactorbutton'] = 'Quản lý';
$string['manageinfo'] = 'Bạn đang sử dụng \'{$a}\' để xác thực.';
$string['notification:smsgatewaymigration'] = 'Cài đặt SMS đã được di chuyển';
$string['notification:smsgatewaymigrationinfo'] = 'Một hệ thống con SMS mới hiện có sẵn để quản lý và định cấu hình tất cả các chức năng liên quan đến SMS. Cấu hình SMS hiện tại của bạn đã được di chuyển sang trang <a href="{$a}">Cổng SMS</a>.';
$string['phonehelp'] = 'Nhập số điện thoại di động của bạn (bao gồm mã quốc gia) để nhận mã xác minh.';
$string['pluginname'] = 'tin nhắn SMS';
$string['privacy:metadata'] = 'Plugin yếu tố SMS không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['revokefactorconfirmation'] = 'Xoá tin nhắn \'{$a}\'?';
$string['settings:aws'] = 'AWS SNS';
$string['settings:aws:key'] = 'Chìa khoá';
$string['settings:aws:key_help'] = 'Thông tin xác thực khoá API của Amazon.';
$string['settings:aws:region'] = 'Vùng';
$string['settings:aws:region_help'] = 'Khu vực cổng API của Amazon.';
$string['settings:aws:secret'] = 'bí mật';
$string['settings:aws:secret_help'] = 'Thông tin xác thực bí mật API của Amazon.';
$string['settings:aws:usecredchain'] = 'Tìm thông tin xác thực AWS bằng chuỗi nhà cung cấp thông tin xác thực mặc định';
$string['settings:countrycode'] = 'Mã số quốc gia';
$string['settings:countrycode_help'] = 'Mã gọi điện không có dấu + ở đầu làm mặc định nếu người dùng không nhập số quốc tế có tiền tố +.

 Xem liên kết này để biết danh sách mã gọi: {$a}';
$string['settings:duration'] = 'Thời hạn hiệu lực';
$string['settings:duration_help'] = 'Khoảng thời gian mà mã có hiệu lực.';
$string['settings:gateway'] = 'Cổng SMS';
$string['settings:gateway_help'] = 'Nhà cung cấp SMS bạn muốn gửi tin nhắn qua';
$string['settings:heading'] = 'Người dùng sẽ nhận được mã xác minh gồm 6 chữ số qua SMS mà họ phải nhập để hoàn tất quá trình đăng nhập. Người dùng sẽ cần phải đăng ký số điện thoại di động của mình trước tiên.';
$string['settings:setupdesc'] = 'Để sử dụng SMS làm yếu tố xác thực, trước tiên bạn cần <a href="{$a}">thiết lập cổng SMS</a>.';
$string['settings:shortdescription'] = 'Yêu cầu người dùng nhập mã nhận được qua SMS trong quá trình đăng nhập.';
$string['settings:smsgateway'] = 'Cổng SMS';
$string['settings:smsgateway_help'] = 'Chọn một cổng từ danh sách hoặc <a href="{$a}">tạo một cổng mới</a>.';
$string['setupfactor'] = 'Thiết lập tin nhắn SMS';
$string['setupfactorbutton'] = 'thiết lập';
$string['setupsubmitcode'] = 'Lưu';
$string['setupsubmitphone'] = 'Gửi mã';
$string['smsstring'] = '{$a->code} là {$a->fullname} mã bảo mật một lần của bạn.

 @{$a->url} #{$a->code}';
$string['summarycondition'] = 'Sử dụng mã bảo mật một lần qua SMS';
