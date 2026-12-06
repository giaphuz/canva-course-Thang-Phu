<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['clientid'] = 'ID khách hàng';
$string['noauthtoken'] = 'Chưa nhận được mã thông báo xác thực từ Google. Hãy đảm bảo bạn đang cho phép Moodle truy cập vào tài khoản Google của bạn';
$string['nooauthcredentials'] = 'Yêu cầu thông tin xác thực OAuth.';
$string['nooauthcredentials_help'] = 'Để sử dụng plugin danh mục đầu tư Google Drive, bạn phải định cấu hình thông tin xác thực OAuth trong cài đặt danh mục đầu tư.';
$string['nosessiontoken'] = 'Mã thông báo phiên không tồn tại để ngăn xuất sang Google.';
$string['oauthinfo'] = '<p>Để sử dụng plugin này, bạn phải đăng ký trang web của mình với Google, như được mô tả trong tài liệu <a href="{$a->docsurl}">Thiết lập Google OAuth 2.0</a>.</p><p>Là một phần của quy trình đăng ký, bạn sẽ cần nhập URL sau dưới dạng \'Chuyển hướng được uỷ quyền URI\':</p><p>{$a->callbackurl}</p><p>Sau khi đăng ký, bạn sẽ được cung cấp ID khách hàng và bí mật có thể được sử dụng để định cấu hình tất cả plugin Google Drive.</p>';
$string['pluginname'] = 'Google Drive';
$string['privacy:metadata'] = 'Plugin này gửi dữ liệu ra bên ngoài tới tài khoản Google được liên kết. Nó không lưu trữ dữ liệu cục bộ.';
$string['privacy:metadata:data'] = 'Dữ liệu cá nhân được truyền từ hệ thống con danh mục đầu tư.';
$string['secret'] = 'bí mật';
$string['sendfailed'] = 'Không thể chuyển tệp {$a} sang google';
