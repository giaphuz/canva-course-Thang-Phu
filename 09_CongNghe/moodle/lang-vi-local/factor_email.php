<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['email:accident'] = 'Nếu bạn không yêu cầu email, hãy nhấp vào tiếp tục để vô hiệu hoá nỗ lực đăng nhập. Nếu bạn vô tình nhấp vào liên kết, hãy nhấp vào huỷ và sẽ không có hành động nào được thực hiện.';
$string['email:browseragent'] = 'Chi tiết trình duyệt cho yêu cầu này là: \'{$a}\'';
$string['email:geoinfo'] = 'Yêu cầu này dường như bắt nguồn từ khoảng:';
$string['email:greeting'] = 'Xin chào {$a} &#128075;';
$string['email:ipinfo'] = 'Chi tiết yêu cầu đăng nhập:';
$string['email:link'] = 'liên kết xác minh';
$string['email:loginlink'] = 'Hoặc, nếu bạn đang sử dụng cùng một thiết bị, hãy sử dụng {$a} này.';
$string['email:message'] = 'Đây là mã xác minh của bạn cho {$a->sitename} ({$a->siteurl}).';
$string['email:originatingip'] = 'Yêu cầu đăng nhập này được thực hiện từ \'{$a}\'';
$string['email:revokelink'] = 'Nếu đây không phải là bạn, bạn có thể {$a}.';
$string['email:revokesuccess'] = 'Mã này đã được thu hồi thành công. Tất cả các phiên của người dùng này đã kết thúc.
Email sẽ không thể được sử dụng làm yếu tố cho đến khi bảo mật tài khoản được xác minh.';
$string['email:stoploginlink'] = 'dừng nỗ lực đăng nhập này';
$string['email:subject'] = 'Đây là mã xác minh của bạn';
$string['email:uadescription'] = 'Nhận dạng trình duyệt cho yêu cầu này:';
$string['email:validity'] = 'Mã chỉ có thể được sử dụng một lần và có giá trị trong {$a}.';
$string['error:badcode'] = 'Mã không được tìm thấy. Đây có thể là một liên kết cũ, một mã mới có thể đã được gửi qua email hoặc nỗ lực đăng nhập bằng mã này đã thành công.';
$string['error:parameters'] = 'Thông số trang không chính xác.';
$string['error:wrongverification'] = 'Mã sai. Hãy thử lại.';
$string['event:unauthemail'] = 'Đã nhận được email trái phép';
$string['info'] = 'Bạn đang sử dụng email {$a} để xác thực. Điều này đã được thiết lập bởi quản trị viên trang web của bạn.';
$string['logindesc'] = 'Để giữ an toàn cho tài khoản của bạn, chúng tôi cần kiểm tra xem đó có thực sự là bạn hay không. Chúng tôi đã gửi mã tới <strong>{$a}</strong>. Vui lòng nhập mã bên dưới để tiếp tục.';
$string['loginoption'] = 'Nhận mã qua email';
$string['loginskip'] = 'Tôi không nhận được mã';
$string['loginsubmit'] = 'Tiếp tục';
$string['logintitle'] = 'Xác minh đó là bạn qua email';
$string['managefactor'] = 'Quản lý email';
$string['manageinfo'] = '\'{$a}\' đang được sử dụng để xác thực. Điều này đã được thiết lập bởi quản trị viên của bạn.';
$string['pluginname'] = 'Email';
$string['privacy:metadata'] = 'Plugin yếu tố Email không lưu trữ bất kỳ dữ liệu cá nhân nào';
$string['settings:description'] = 'Người dùng sẽ nhận được mã xác minh gồm 6 chữ số qua email mà họ phải nhập để hoàn tất quá trình đăng nhập.';
$string['settings:duration'] = 'Thời hạn hiệu lực';
$string['settings:duration_help'] = 'Khoảng thời gian mà mã có hiệu lực.';
$string['settings:shortdescription'] = 'Yêu cầu người dùng nhập mã nhận được qua email trong quá trình đăng nhập.';
$string['settings:suspend'] = 'Đình chỉ các tài khoản trái phép';
$string['settings:suspend_help'] = 'Chọn tuỳ chọn này để tạm ngưng tài khoản người dùng nếu nhận được xác minh email trái phép.';
$string['setupfactor'] = 'Thiết lập email';
$string['summarycondition'] = 'có thiết lập email hợp lệ';
$string['unauthemail'] = 'Email trái phép';
$string['unauthloginattempt'] = 'Người dùng có ID {$a->userid} đã cố gắng đăng nhập trái phép bằng cách sử dụng xác minh email từ
IP {$a->ip} với tác nhân trình duyệt {$a->useragent}.';
$string['verificationcode'] = 'Nhập mã xác minh để xác nhận';
$string['verificationcode_help'] = 'Mã xác minh đã được gửi đến email của bạn.';
