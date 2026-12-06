<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['auth_forgotpasswordrecaptcha'] = 'Bật reCAPTCHA khi quên mật khẩu';
$string['auth_forgotpasswordrecaptcha_desc'] = 'Thêm phần tử biểu mẫu xác nhận hình ảnh/âm thanh vào trang quên mật khẩu. Điều này làm giảm nguy cơ cố gắng quên mật khẩu một cách không chính đáng. Để biết thêm chi tiết, hãy xem <a href="https://www.google.com/recaptcha">Google reCAPTCHA</a>.';
$string['auth_loginpasswordtoggle'] = 'Chuyển đổi hiển thị mật khẩu';
$string['auth_loginpasswordtoggle_desc'] = 'Thêm biểu tượng vào trường mật khẩu trên màn hình đăng nhập cho phép người dùng hiển thị hoặc ẩn mật khẩu đã nhập của họ.';
$string['auth_loginrecaptcha'] = 'Kích hoạt reCAPTCHA để đăng nhập';
$string['auth_loginrecaptcha_desc'] = 'Thêm phần tử biểu mẫu xác nhận hình ảnh/âm thanh vào trang đăng nhập. Điều này làm giảm nguy cơ cố gắng đăng nhập không chính đáng. Để biết thêm chi tiết, hãy xem <a href="https://www.google.com/recaptcha">Google reCAPTCHA</a>.';
$string['auth_sync_suspended'] = 'Nếu được bật, thuộc tính bị treo sẽ được sử dụng để cập nhật trạng thái tạm dừng của tài khoản người dùng cục bộ.';
$string['auth_sync_suspended_key'] = 'Đồng bộ hoá trạng thái tạm dừng của người dùng cục bộ';
$string['cannotmapfield'] = 'Không thể ánh xạ trường "{$a->fieldname}" vì tên ngắn "{$a->shortname}" của trường quá dài. Để cho phép ánh xạ tên này, bạn cần giảm tên ngắn xuống còn {$a->charlimit} ký tự. <a href="{$a->link}">Chỉnh sửa trường hồ sơ người dùng</a>';
$string['privacy:metadata:userpref:forcepasswordchange'] = 'Cho biết liệu người dùng có nên thay đổi mật khẩu khi đăng nhập hay không';
$string['privacy:metadata:userpref:loginlockout'] = 'Tài khoản của người dùng có bị khoá do đăng nhập không thành công hay không và ngày tài khoản bị khoá';
$string['privacy:metadata:userpref:loginlockoutignored'] = 'Cho biết rằng tài khoản của người dùng sẽ không bao giờ bị khoá';
$string['privacy:metadata:userpref:loginlockoutsecret'] = 'Khi bị khoá, bí mật mà người dùng phải sử dụng để mở khoá tài khoản của mình';
$string['settingmigrationmismatch'] = 'Đã phát hiện các giá trị không khớp trong khi sửa tên cài đặt plugin! Plugin xác thực \'{$a->plugin}\' có cài đặt \'{$a->setting}\' được định cấu hình thành \'{$a->legacy}\' dưới tên cũ và \'{$a->current}\' dưới tên hiện tại. Giá trị sau đã được đặt là giá trị hợp lệ nhưng bạn nên kiểm tra và xác nhận rằng nó được mong đợi.';
$string['showloginform'] = 'Hiển thị form đăng nhập thủ công';
$string['showloginform_desc'] = 'Nếu tất cả người dùng trên trang web sử dụng phương thức xác thực như OAuth 2 không yêu cầu họ nhập tên người dùng và mật khẩu, bạn có thể ẩn biểu mẫu đăng nhập thủ công. Lưu ý người dùng có tài khoản thủ công sẽ không đăng nhập được.

 Nếu bạn ẩn biểu mẫu đăng nhập thủ công thì không đăng nhập được, bạn có thể hiển thị lại bằng dòng lệnh php admin/cli/cfg.php --name=showloginform --set=1';
