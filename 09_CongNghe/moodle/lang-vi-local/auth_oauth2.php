<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['accountexists'] = 'Một người dùng đã tồn tại trên trang web này với tên người dùng này. Nếu đây là tài khoản của bạn, hãy đăng nhập bằng cách nhập tên người dùng và mật khẩu của bạn và thêm nó làm thông tin đăng nhập được liên kết thông qua trang tuỳ chọn của bạn.';
$string['alreadylinked'] = 'Tài khoản bên ngoài này đã được liên kết với một tài khoản trên trang web này';
$string['auth_oauth2description'] = 'Xác thực dựa trên tiêu chuẩn OAuth 2';
$string['auth_oauth2settings'] = 'Cài đặt xác thực OAuth 2.';
$string['confirmaccountemail'] = 'Xin chào {$a->firstname},

 Một tài khoản mới đã được yêu cầu tại \'{$a->sitename}\' bằng địa chỉ email của bạn.

 Để xác nhận tài khoản mới của bạn, vui lòng nhấp vào liên kết bên dưới:

 <a href="{$a->link}">Xác nhận tài khoản của bạn</a>


Nếu bạn cần trợ giúp, vui lòng liên hệ với quản trị viên trang web.
{$a->admin}

 Nếu bạn không làm điều này, người khác có thể đang cố xâm phạm tài khoản của bạn
Vui lòng liên hệ với quản trị viên trang web ngay lập tức.';
$string['confirmaccountemailsubject'] = '{$a}: xác nhận tài khoản';
$string['confirmationinvalid'] = 'Liên kết xác nhận không hợp lệ hoặc đã hết hạn. Vui lòng bắt đầu lại quá trình đăng nhập để tạo email xác nhận mới.';
$string['confirmationpending'] = 'Tài khoản này đang chờ xác nhận email.';
$string['confirmlinkedloginemail'] = 'Xin chào {$a->firstname},

 Một yêu cầu đã được thực hiện để liên kết {$a->issuername} thông tin đăng nhập
{$a->linkedemail} với tài khoản của bạn tại \'{$a->sitename}\'
bằng địa chỉ email của bạn.

 Để xác nhận yêu cầu này và liên kết các thông tin đăng nhập này, vui lòng nhấp vào liên kết bên dưới:

 <a href="{$a->link}">Liên kết các tài khoản của bạn</a>


Nếu bạn cần trợ giúp, vui lòng liên hệ với quản trị viên trang web.
{$a->admin}

 Nếu bạn không làm điều này, người khác có thể đang cố xâm phạm tài khoản của bạn.
Hãy liên hệ ngay với quản trị viên trang web.';
$string['confirmlinkedloginemailsubject'] = '{$a}: xác nhận đăng nhập được liên kết';
$string['createaccountswarning'] = 'Plugin xác thực này cho phép người dùng tạo tài khoản trên trang web của bạn. Bạn có thể muốn bật cài đặt "authpreventaccountcreation" nếu bạn sử dụng plugin này.';
$string['createnewlinkedlogin'] = 'Liên kết tài khoản mới ({$a})';
$string['deleteexpiredconfirmtokens'] = 'Xoá mã thông báo xác nhận đã hết hạn';
$string['emailconfirmlink'] = 'Liên kết các tài khoản của bạn';
$string['emailconfirmlinksent'] = '<p>Đã tìm thấy một tài khoản hiện có với địa chỉ email này nhưng nó chưa được liên kết.</p>
<p>Các tài khoản phải được liên kết trước khi bạn có thể đăng nhập.</p>
<p>Một email đáng lẽ phải được gửi đến địa chỉ của bạn tại <b>{$a}</b>.</p>
<p>Nó chứa các hướng dẫn dễ dàng để liên kết các tài khoản của bạn.</p>
<p>Nếu bạn gặp bất kỳ khó khăn nào, hãy liên hệ với quản trị viên trang web.</p>';
$string['emailpasswordchangeinfo'] = 'Xin chào {$a->firstname},

 Ai đó (có thể là bạn) đã yêu cầu mật khẩu mới cho tài khoản của bạn trên \'{$a->sitename}\'.

 Tuy nhiên mật khẩu của bạn không thể đặt lại được vì bạn đang sử dụng tài khoản của mình trên một trang khác để đăng nhập.

 Vui lòng đăng nhập như trước, sử dụng liên kết trên trang đăng nhập.
{$a->admin}';
$string['info'] = 'Tài khoản bên ngoài';
$string['issuer'] = 'Dịch vụ OAuth 2';
$string['issuernologin'] = 'Nhà phát hành này không thể được sử dụng để đăng nhập.';
$string['key'] = 'Chìa khoá';
$string['linkedlogins'] = 'Thông tin đăng nhập được liên kết';
$string['linkedloginshelp'] = 'Trợ giúp với thông tin đăng nhập được liên kết';
$string['loggedin'] = 'Người dùng đã xác thực thành công với nhà cung cấp.';
$string['loginerror_authenticationfailed'] = 'Quá trình xác thực không thành công.';
$string['loginerror_cannotcreateaccounts'] = 'Không thể tìm thấy tài khoản có địa chỉ email của bạn.';
$string['loginerror_invaliddomain'] = 'Địa chỉ email không được phép tại trang web này.';
$string['loginerror_nouserinfo'] = 'Không có thông tin người dùng được trả lại. Dịch vụ OAuth 2 có thể được định cấu hình không chính xác.';
$string['loginerror_userincomplete'] = 'Thông tin người dùng được trả về không chứa tên người dùng và địa chỉ email. Dịch vụ OAuth 2 có thể được định cấu hình không chính xác.';
$string['noconfiguredidps'] = 'Không có nhà cung cấp OAuth 2 nào được định cấu hình.';
$string['noissuersavailable'] = 'Không có dịch vụ OAuth 2 nào được định cấu hình cho phép bạn liên kết các tài khoản đăng nhập.';
$string['notenabled'] = 'Rất tiếc, plugin xác thực OAuth 2 chưa được bật';
$string['notloggedindebug'] = 'Nỗ lực đăng nhập không thành công. Lý do: {$a}';
$string['notwhileloggedinas'] = 'Không thể quản lý thông tin đăng nhập được liên kết khi đăng nhập với tư cách người dùng khác.';
$string['oauth2:managelinkedlogins'] = 'Quản lý tài khoản đăng nhập được liên kết của riêng';
$string['plugindescription'] = 'Plugin xác thực này hiển thị danh sách các nhà cung cấp danh tính được định cấu hình trên trang đăng nhập. Việc chọn nhà cung cấp danh tính cho phép người dùng đăng nhập bằng thông tin đăng nhập của họ từ nhà cung cấp OAuth 2.';
$string['pluginname'] = 'OAuth 2';
$string['privacy:metadata:auth_oauth2'] = 'Xác thực OAuth 2';
$string['privacy:metadata:auth_oauth2:authsubsystem'] = 'Plugin này được kết nối với hệ thống con xác thực.';
$string['privacy:metadata:auth_oauth2:confirmtoken'] = 'Mã thông báo xác nhận.';
$string['privacy:metadata:auth_oauth2:confirmtokenexpires'] = 'Dấu thời gian khi mã thông báo xác nhận hết hạn.';
$string['privacy:metadata:auth_oauth2:email'] = 'Email bên ngoài ánh xạ tới tài khoản này.';
$string['privacy:metadata:auth_oauth2:issuerid'] = 'ID của nhà phát hành OAuth 2 cho thông tin đăng nhập OAuth 2 này';
$string['privacy:metadata:auth_oauth2:tableexplanation'] = 'Tài khoản OAuth 2 được liên kết với tài khoản Moodle của người dùng.';
$string['privacy:metadata:auth_oauth2:timecreated'] = 'Dấu thời gian khi tài khoản người dùng được liên kết với thông tin đăng nhập OAuth 2.';
$string['privacy:metadata:auth_oauth2:timemodified'] = 'Dấu thời gian khi bản ghi này được sửa đổi.';
$string['privacy:metadata:auth_oauth2:userid'] = 'ID của tài khoản người dùng được liên kết với thông tin đăng nhập OAuth 2.';
$string['privacy:metadata:auth_oauth2:usermodified'] = 'ID của người dùng đã sửa đổi tài khoản này.';
$string['privacy:metadata:auth_oauth2:username'] = 'Tên người dùng bên ngoài ánh xạ tới tài khoản này.';
$string['testidplogin'] = 'Kiểm tra đăng nhập với:';
$string['userinfo'] = 'Dữ liệu người dùng từ nhà cung cấp:';
$string['value'] = 'Giá trị';
