<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['action:manage'] = 'Quản lý khoá bảo mật';
$string['action:revoke'] = 'Xoá khoá bảo mật';
$string['authenticator:ble'] = 'BLE';
$string['authenticator:hybrid'] = 'lai';
$string['authenticator:internal'] = 'nội bộ';
$string['authenticator:nfc'] = 'NFC';
$string['authenticator:usb'] = 'USB';
$string['authenticatorname'] = 'Tên khoá bảo mật';
$string['error'] = 'Không thể xác thực';
$string['error:alreadyregistered'] = 'Bí mật khoá bảo mật này đã được đăng ký.';
$string['info'] = 'Sử dụng khoá bảo mật vật lý hoặc máy quét dấu vân tay.';
$string['logindesc'] = 'Để giữ an toàn cho tài khoản của bạn, chúng tôi cần kiểm tra xem đó có thực sự là bạn hay không. Nhấp vào tiếp tục sử dụng khoá bảo mật của bạn.';
$string['loginoption'] = 'Xác minh qua khoá bảo mật';
$string['loginskip'] = 'Tôi không có khoá bảo mật';
$string['loginsubmit'] = 'Tiếp tục';
$string['logintitle'] = 'Xác minh đó là bạn bằng khoá bảo mật';
$string['managefactor'] = 'Quản lý khoá bảo mật';
$string['managefactorbutton'] = 'Quản lý';
$string['manageinfo'] = 'Bạn đang sử dụng \'{$a}\' để xác thực.';
$string['pluginname'] = 'Khoá bảo mật';
$string['privacy:metadata'] = 'Plugin yếu tố khoá bảo mật không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['register'] = 'Đăng ký khoá bảo mật';
$string['registererror'] = 'Không thể đăng ký khoá bảo mật: {$a}';
$string['registersuccess'] = 'Đã đăng ký khoá bảo mật.';
$string['replacefactor'] = 'Thay thế khoá bảo mật';
$string['replacefactorconfirmation'] = 'Thay thế khoá bảo mật \'{$a}\'?';
$string['revokefactorconfirmation'] = 'Xoá khoá bảo mật \'{$a}\'?';
$string['settings:authenticatortypes'] = 'Các loại xác thực';
$string['settings:authenticatortypes_help'] = 'Chuyển đổi một số loại xác thực nhất định';
$string['settings:description'] = '<p>Người dùng xác thực bằng khoá bảo mật vật lý, chẳng hạn như mã thông báo USB hoặc NFC hoặc phương pháp sinh trắc học như dấu vân tay. Trong quá trình đăng nhập, họ phải sử dụng khoá bảo mật của mình để xác minh danh tính.</p>
<p>Người dùng sẽ cần thiết lập khoá bảo mật của riêng mình trước.</p>';
$string['settings:shortdescription'] = 'Yêu cầu người dùng sử dụng khoá bảo mật, như mã thông báo USB hoặc NFC hoặc phương pháp sinh trắc học trong khi đăng nhập.';
$string['settings:userverification'] = 'Xác minh người dùng';
$string['settings:userverification_help'] = 'Phục vụ để đảm bảo người xác thực thực tế là người mà họ nói. Xác minh người dùng có thể có nhiều hình thức khác nhau, chẳng hạn như mật khẩu, mã PIN, dấu vân tay, v.v.';
$string['setupfactor'] = 'Thiết lập khoá bảo mật';
$string['setupfactor:instructionsregistersecuritykey'] = '2. Đăng ký khoá bảo mật.';
$string['setupfactor:instructionssecuritykeyname'] = '1. Đặt tên cho chìa khoá của bạn.';
$string['setupfactor:intro'] = 'Khoá bảo mật là một thiết bị vật lý mà bạn có thể sử dụng để xác thực chính mình. Khoá bảo mật có thể là mã thông báo USB, thiết bị Bluetooth hoặc máy quét dấu vân tay tích hợp trong sự kiện trên điện thoại hoặc máy tính của bạn.';
$string['setupfactor:securitykeyinfo'] = 'Điều này giúp bạn xác định khoá bảo mật nào bạn đang sử dụng.';
$string['setupfactorbutton'] = 'thiết lập';
$string['setupfactorbuttonadditional'] = 'Thêm khoá bảo mật';
$string['summarycondition'] = 'sử dụng trình xác thực được hỗ trợ WebAuthn';
$string['userverification:discouraged'] = 'Không nên sử dụng xác minh người dùng, chẳng hạn như để giảm thiểu sự tương tác của người dùng';
$string['userverification:preferred'] = 'Ưu tiên xác minh người dùng, xác thực sẽ không thất bại nếu thiếu xác minh người dùng';
$string['userverification:required'] = 'Cần phải xác minh người dùng (ví dụ: bằng mã pin). Xác thực không thành công nếu khoá không có xác minh người dùng';
