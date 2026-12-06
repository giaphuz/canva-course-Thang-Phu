<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['classname'] = 'Tên lớp';
$string['component'] = 'thành phần';
$string['configmessageinboundhost'] = 'Địa chỉ của máy chủ mà Moodle sẽ kiểm tra thư. Để chỉ định cổng không mặc định, hãy sử dụng [server]:[port], ví dụ: mail.example.com:993. Nếu cổng không được chỉ định thì cổng mặc định cho loại máy chủ thư sẽ được sử dụng.';
$string['defaultexpiration'] = 'Thời gian hết hạn của địa chỉ mặc định';
$string['defaultexpiration_help'] = 'Khi một địa chỉ email được tạo bởi trình xử lý, nó có thể được đặt thành tự động hết hạn sau một khoảng thời gian để không thể sử dụng được nữa. Đó là khuyến khích để thiết lập một thời hạn sử dụng.';
$string['description'] = 'Mô tả';
$string['domain'] = 'Tên miền email';
$string['edit'] = 'Chỉnh sửa';
$string['edithandler'] = 'Chỉnh sửa cài đặt cho trình xử lý {$a}';
$string['editinghandler'] = 'Đang chỉnh sửa {$a}';
$string['enabled'] = 'Đã bật';
$string['fixedenabled_help'] = 'Bạn không thể thay đổi trạng thái của trình xử lý này. Điều này có thể là do trình xử lý khác được yêu cầu bởi các trình xử lý khác.';
$string['fixedvalidateaddress'] = 'Xác thực địa chỉ người gửi';
$string['fixedvalidateaddress_help'] = 'Bạn không thể thay đổi xác thực địa chỉ cho trình xử lý này. Điều này có thể là do trình xử lý yêu cầu một cài đặt cụ thể.';
$string['handlerdisabled'] = 'Trình xử lý email mà bạn cố gắng liên hệ đã bị vô hiệu hoá. Không thể xử lý tin nhắn vào lúc này.';
$string['incomingmailconfiguration'] = 'Cấu hình thư đến';
$string['incomingmailserversettings'] = 'Cài đặt máy chủ thư đến';
$string['incomingmailserversettings_desc'] = 'Moodle có khả năng kết nối với các máy chủ IMAP được cấu hình phù hợp. Bạn có thể chỉ định cài đặt được sử dụng để kết nối với máy chủ IMAP của mình tại đây.';
$string['invalid_recipient_handler'] = 'Nếu nhận được thư hợp lệ nhưng không thể xác thực người gửi, thư sẽ được lưu trữ trên máy chủ email và người dùng sẽ được liên hệ bằng địa chỉ email trong hồ sơ người dùng của họ. Người dùng có cơ hội trả lời để xác nhận tính xác thực của tin nhắn gốc.

 Trình xử lý này xử lý các câu trả lời đó.

 Không thể tắt xác minh người gửi của trình xử lý này vì người dùng có thể trả lời từ một địa chỉ email không chính xác nếu cấu hình ứng dụng email khách của họ không chính xác.';
$string['invalid_recipient_handler_name'] = 'Trình xử lý người gửi không hợp lệ';
$string['invalidrecipientdescription'] = 'Không thể xác thực thư "{$a->subject}" vì nó được gửi từ địa chỉ email khác với địa chỉ trong hồ sơ người dùng của bạn. Để tin nhắn được xác thực, bạn cần trả lời tin nhắn này.';
$string['invalidrecipientdescriptionhtml'] = 'Không thể xác thực thư "{$a->subject}" vì nó được gửi từ địa chỉ email khác với địa chỉ trong hồ sơ người dùng của bạn. Để tin nhắn được xác thực, bạn cần trả lời tin nhắn này.';
$string['invalidrecipientfinal'] = 'Thông báo "{$a->subject}" không thể được xác thực. Vui lòng kiểm tra xem bạn có đang gửi thư từ cùng địa chỉ email như trong hồ sơ của bạn hay không.';
$string['mailbox'] = 'Tên hộp thư';
$string['mailboxconfiguration'] = 'Cấu hình hộp thư';
$string['mailboxdescription'] = '[hộp thư]+địa chỉ phụ@[tên miền]';
$string['mailsettings'] = 'Cài đặt thư';
$string['message_handlers'] = 'Trình xử lý tin nhắn';
$string['messageinbound'] = 'Tin nhắn gửi đến';
$string['messageinboundenabled'] = 'Bật xử lý thư đến';
$string['messageinboundenabled_desc'] = 'Việc xử lý thư đến phải được bật để gửi thư với thông tin thích hợp.';
$string['messageinboundgeneralconfiguration'] = 'Cấu hình chung';
$string['messageinboundgeneralconfiguration_desc'] = 'Xử lý thư đến cho phép bạn nhận và xử lý email trong Moodle. Điều này có các ứng dụng như gửi email trả lời cho các bài đăng trên diễn đàn hoặc thêm tệp vào tệp riêng tư của người dùng.';
$string['messageinboundhost'] = 'Máy chủ thư đến';
$string['messageinboundhostoauth_help'] = 'Dịch vụ OAuth 2 được sử dụng để truy cập máy chủ IMAP, sử dụng xác thực XOAUTH2. Nếu dịch vụ chưa tồn tại, bạn sẽ cần tạo nó.';
$string['messageinboundhostpass'] = 'Mật khẩu';
$string['messageinboundhostpass_desc'] = 'Đây là mật khẩu mà nhà cung cấp dịch vụ của bạn sẽ cung cấp để đăng nhập vào tài khoản email của bạn.';
$string['messageinboundhostssl'] = 'Sử dụng SSL';
$string['messageinboundhostssl_desc'] = 'Một số máy chủ thư hỗ trợ mức độ bảo mật bổ sung bằng cách mã hoá thông tin liên lạc giữa Moodle và máy chủ của bạn. Chúng tôi khuyên bạn nên sử dụng mã hoá SSL này nếu máy chủ của bạn hỗ trợ nó.';
$string['messageinboundhosttype'] = 'Loại máy chủ';
$string['messageinboundhostuser'] = 'Tên người dùng';
$string['messageinboundhostuser_desc'] = 'Đây là tên người dùng mà nhà cung cấp dịch vụ của bạn sẽ cung cấp để đăng nhập vào tài khoản email của bạn.';
$string['messageinboundmailboxconfiguration_desc'] = 'Khi tin nhắn được gửi đi, chúng sẽ có định dạng address+data@example.com. Để tạo địa chỉ từ Moodle một cách đáng tin cậy, vui lòng chỉ định địa chỉ mà bạn thường sử dụng trước dấu @ và tên miền sau dấu @ một cách riêng biệt. Ví dụ: tên Hộp thư trong ví dụ sẽ là "địa chỉ" và tên miền E-mail sẽ là "example.com". Bạn nên sử dụng một tài khoản e-mail chuyên dụng cho mục đích này.';
$string['messageprocessingerror'] = 'Gần đây bạn đã gửi email "{$a->subject}" nhưng rất tiếc email đó không thể xử lý được.

 Chi tiết lỗi được hiển thị bên dưới.

 {$a->error}';
$string['messageprocessingerrorhtml'] = '<p>Gần đây bạn đã gửi email "{$a->subject}" nhưng rất tiếc email đó không thể xử lý được.</p>
<p>Chi tiết về lỗi được hiển thị bên dưới.</p>
<p>{$a->error}</p>';
$string['messageprocessingfailed'] = 'Không thể xử lý email "{$a->subject}". Lỗi như sau: "{$a->message}".';
$string['messageprocessingfailedunknown'] = 'Không thể xử lý email "{$a->subject}". Hãy liên hệ với quản trị viên của bạn để biết thêm thông tin.';
$string['messageprocessingsuccess'] = '{$a->plain}

 Nếu bạn không muốn nhận những thông báo này trong tương lai, bạn có thể chỉnh sửa tuỳ chọn nhắn tin cá nhân của mình bằng cách mở {$a->messagepreferencesurl} trong trình duyệt của mình.';
$string['messageprocessingsuccesshtml'] = '{$a->html}
<p>Nếu bạn không muốn nhận những thông báo này trong tương lai, bạn có thể <a href="{$a->messagepreferencesurl}">chỉnh sửa tuỳ chọn nhắn tin cá nhân của mình</a>.</p>';
$string['messageprovider:invalidrecipienthandler'] = 'Tin nhắn để xác nhận rằng tin nhắn gửi đến đến từ bạn';
$string['messageprovider:messageprocessingerror'] = 'Cảnh báo khi không thể xử lý tin nhắn gửi đến';
$string['messageprovider:messageprocessingsuccess'] = 'Xác nhận tin nhắn đã được xử lý thành công';
$string['name'] = 'Tên';
$string['noencryption'] = 'Tắt - Không mã hoá';
$string['noexpiry'] = 'Không hết hạn';
$string['oldmessagenotfound'] = 'Bạn đã cố gắng xác thực thư theo cách thủ công nhưng không thể tìm thấy thư. Điều này có thể là do nó đã được xử lý hoặc do tin nhắn đã hết hạn.';
$string['oneday'] = 'Một ngày';
$string['onehour'] = 'Một giờ';
$string['oneweek'] = 'Một tuần';
$string['oneyear'] = 'một năm';
$string['pluginname'] = 'Cấu hình tin nhắn gửi đến';
$string['privacy:metadata:coreuserkey'] = 'Khoá của người dùng để xác thực email đã nhận';
$string['privacy:metadata:messagelist'] = 'Danh sách các số nhận dạng tin nhắn không được xác thực và cần được uỷ quyền thêm';
$string['privacy:metadata:messagelist:address'] = 'Địa chỉ nơi email được gửi';
$string['privacy:metadata:messagelist:messageid'] = 'ID tin nhắn';
$string['privacy:metadata:messagelist:timecreated'] = 'Thời điểm lập kỷ lục';
$string['privacy:metadata:messagelist:userid'] = 'ID của người dùng cần phê duyệt tin nhắn';
$string['replysubjectprefix'] = 'Lại:';
$string['requirevalidation'] = 'Xác thực địa chỉ người gửi';
$string['ssl'] = 'SSL (Phiên bản SSL tự động phát hiện)';
$string['sslv2'] = 'SSLv2 (Bắt buộc phiên bản SSL 2)';
$string['sslv3'] = 'SSLv3 (Buộc SSL Phiên bản 3)';
$string['taskcleanup'] = 'Dọn dẹp email đến chưa được xác minh';
$string['taskpickup'] = 'Nhận email đến';
$string['tls'] = 'Bảo mật lớp vận chuyển (TLS) (TLS; bắt đầu thông qua đàm phán cấp giao thức qua kênh không được mã hoá; cách KHUYẾN NGHỊ để bắt đầu kết nối an toàn)';
$string['tlsv1'] = 'Bảo mật lớp vận chuyển (TLS) v1 (kết nối trực tiếp tới máy chủ TLS phiên bản 1.x)';
$string['validateaddress'] = 'Xác thực địa chỉ email người gửi';
$string['validateaddress_help'] = 'Khi nhận được thư từ người dùng, Moodle cố gắng xác thực thư bằng cách so sánh địa chỉ email của người gửi với địa chỉ email trong hồ sơ người dùng của họ.

 Nếu người gửi không khớp thì người dùng sẽ nhận được thông báo để xác nhận rằng họ thực sự đã gửi email.

 Nếu cài đặt này bị tắt thì địa chỉ email của người gửi hoàn toàn không được kiểm tra.';
