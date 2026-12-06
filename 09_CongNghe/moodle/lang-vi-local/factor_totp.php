<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['action:manage'] = 'Quản lý trình xác thực mật khẩu một lần (TOTP) dựa trên thời gian';
$string['action:revoke'] = 'Xoá trình xác thực mật khẩu một lần (TOTP) dựa trên thời gian';
$string['devicename'] = 'Nhãn thiết bị';
$string['devicename_help'] = 'Đây là thiết bị bạn đã cài đặt ứng dụng xác thực. Bạn có thể thiết lập nhiều thiết bị để nhãn này giúp theo dõi những thiết bị nào đang được sử dụng. Bạn nên thiết lập mỗi thiết bị một mã duy nhất để có thể thu hồi riêng.';
$string['devicenameexample'] = 'ví dụ: "iPhone 11 cơ quan"';
$string['error:alreadyregistered'] = 'Bí mật mật khẩu một lần (TOTP) dựa trên thời gian này đã được đăng ký.';
$string['error:codealreadyused'] = 'Mã này đã được sử dụng để xác thực. Vui lòng đợi mã mới được tạo và thử lại.';
$string['error:futurecode'] = 'Mã này không hợp lệ. Vui lòng xác minh thời gian trên thiết bị xác thực của bạn là chính xác và thử lại.
Thời gian hệ thống hiện tại là {$a}.';
$string['error:oldcode'] = 'Mã này quá cũ. Vui lòng xác minh thời gian trên thiết bị xác thực của bạn là chính xác và thử lại.
Thời gian hệ thống hiện tại là {$a}.';
$string['error:wrongverification'] = 'Mã xác minh không chính xác.';
$string['factorsetup'] = 'Thiết lập ứng dụng';
$string['info'] = 'Tạo mã xác minh bằng ứng dụng xác thực.';
$string['logindesc'] = 'Để giữ an toàn cho tài khoản của bạn, chúng tôi cần kiểm tra xem đó có thực sự là bạn hay không. Nhấp vào tiếp tục sử dụng <strong>ứng dụng xác thực</strong> của bạn.';
$string['loginoption'] = 'Nhận mã qua ứng dụng xác thực';
$string['loginskip'] = 'Tôi không có thiết bị của mình';
$string['loginsubmit'] = 'Tiếp tục';
$string['logintitle'] = 'Xác minh đó là bạn bằng ứng dụng di động';
$string['managefactor'] = 'Quản lý ứng dụng xác thực';
$string['managefactorbutton'] = 'Quản lý';
$string['manageinfo'] = 'Bạn đang sử dụng \'{$a}\' để xác thực.';
$string['pluginname'] = 'Ứng dụng xác thực';
$string['privacy:metadata'] = 'Plugin yếu tố ứng dụng Authenticator không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['replacefactor'] = 'Thay thế ứng dụng xác thực';
$string['replacefactorconfirmation'] = 'Thay thế ứng dụng xác thực \'{$a}\'?';
$string['revokefactorconfirmation'] = 'Xoá ứng dụng xác thực \'{$a}\'?';
$string['settings:description'] = 'Người dùng sẽ cần cài đặt ứng dụng xác thực trên thiết bị di động của họ để tạo mã mà họ phải nhập trong khi đăng nhập.';
$string['settings:shortdescription'] = 'Yêu cầu người dùng nhập mã từ ứng dụng xác thực trên thiết bị của họ trong khi đăng nhập.';
$string['settings:totplink'] = 'Hiển thị liên kết thiết lập ứng dụng dành cho thiết bị di động';
$string['settings:totplink_help'] = 'Nếu được bật, người dùng sẽ thấy tuỳ chọn thiết lập thứ 3 với liên kết otpauth:// trực tiếp';
$string['settings:window'] = 'Cửa sổ xác minh TOTP';
$string['settings:window_help'] = 'Cửa sổ TOTP hoạt động như thời gian trôi đi và chỉ định mỗi mã có hiệu lực trong bao lâu.
Khoảng thời gian giữa các mã mới được tạo là 30 giây.
Nếu cửa sổ là 15 (mặc định) và dấu thời gian hiện tại là 147682209 thì OTP được kiểm tra nằm trong khoảng 147682194 (147682209 - 15), 147682209 và 147682224 (147682209 + 15).
Cửa sổ phải thấp hơn 30. Do đó, bài kiểm tra này bao gồm OTP trước đó nhưng không bao gồm OTP tiếp theo.
Bạn có thể đặt giá trị này thành giá trị cao hơn (tối đa 29) như một giải pháp thay thế nếu đồng hồ trên thiết bị của người dùng của bạn thường hơi sai.';
$string['setupfactor'] = 'Thiết lập ứng dụng xác thực';
$string['setupfactor:account'] = 'Tài khoản:';
$string['setupfactor:devicename'] = 'Tên thiết bị';
$string['setupfactor:devicenameinfo'] = 'Điều này giúp bạn xác định thiết bị nào nhận được mã xác minh.';
$string['setupfactor:enter'] = 'Nhập chi tiết theo cách thủ công';
$string['setupfactor:instructionsdevicename'] = '1. Đặt tên cho thiết bị của bạn.';
$string['setupfactor:instructionsscan'] = '2. Quét mã QR bằng ứng dụng xác thực của bạn.';
$string['setupfactor:instructionsverification'] = '3. Nhập mã xác minh.';
$string['setupfactor:intro'] = 'Để thiết lập phương pháp này, bạn cần có thiết bị có ứng dụng xác thực. Nếu bạn không có ứng dụng, bạn có thể tải xuống một ứng dụng. Ví dụ: <a href="https://2fas.com/" target="_blank">2FAS Auth</a>, <a href="https://freeotp.github.io/" target="_blank">FreeOTP</a>, Google Authenticator, Microsoft Authenticator hoặc Twilio Authy.';
$string['setupfactor:key'] = 'Khoá bí mật: ';
$string['setupfactor:link'] = 'Hoặc nhập chi tiết theo cách thủ công.';
$string['setupfactor:link_help'] = 'Nếu bạn đang sử dụng thiết bị di động và đã cài đặt ứng dụng xác thực thì liên kết này có thể hoạt động. Lưu ý rằng việc sử dụng TOTP trên cùng thiết bị khi bạn đăng nhập có thể làm suy yếu lợi ích của MFA.';
$string['setupfactor:linklabel'] = 'Mở ứng dụng đã được cài đặt trên thiết bị này';
$string['setupfactor:mode'] = 'Chế độ:';
$string['setupfactor:mode:timebased'] = 'Dựa trên thời gian';
$string['setupfactor:scanwithapp'] = 'Quét mã QR bằng ứng dụng xác thực bạn đã chọn.';
$string['setupfactor:verificationcode'] = 'Mã xác minh';
$string['setupfactorbutton'] = 'thiết lập';
$string['summarycondition'] = 'sử dụng ứng dụng TOTP';
$string['systimeformat'] = '%l:%M:%S %P %Z';
$string['verificationcode'] = 'Nhập mã xác minh gồm 6 chữ số của bạn';
$string['verificationcode_help'] = 'Mở ứng dụng xác thực của bạn như Google Authenticator và tìm mã gồm 6 chữ số khớp với trang web và tên người dùng này';
