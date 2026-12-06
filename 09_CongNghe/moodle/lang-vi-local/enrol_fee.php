<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['assignrole'] = 'Gán vai trò';
$string['cost'] = 'Phí tuyển sinh';
$string['costerror'] = 'Phí đăng ký phải là một con số.';
$string['currency'] = 'Tiền tệ';
$string['defaultrole'] = 'Phân công vai trò mặc định';
$string['defaultrole_desc'] = 'Chọn vai trò để gán cho người dùng sau khi thanh toán.';
$string['enrolenddate'] = 'Ngày kết thúc';
$string['enrolenddate_help'] = 'Nếu được bật, người dùng chỉ có thể được đăng ký cho đến ngày này.';
$string['enrolenddaterror'] = 'Ngày kết thúc đăng ký không thể sớm hơn ngày bắt đầu.';
$string['enrolperiod'] = 'Thời gian tuyển sinh';
$string['enrolperiod_desc'] = 'Khoảng thời gian mặc định mà việc đăng ký có hiệu lực. Nếu được đặt thành 0, thời gian đăng ký sẽ không giới hạn theo mặc định.';
$string['enrolperiod_help'] = 'Khoảng thời gian đăng ký có hiệu lực, bắt đầu từ thời điểm người dùng đăng ký. Nếu bị vô hiệu hoá, thời gian đăng ký sẽ không giới hạn.';
$string['enrolstartdate'] = 'Ngày bắt đầu';
$string['enrolstartdate_help'] = 'Nếu được bật, người dùng chỉ có thể được đăng ký kể từ ngày này trở đi.';
$string['expiredaction'] = 'Hành động hết hạn đăng ký';
$string['expiredaction_help'] = 'Chọn hành động sẽ được thực hiện khi đăng ký của người dùng hết hạn. Xin lưu ý rằng một số dữ liệu và cài đặt người dùng sẽ bị xoá khi người dùng huỷ đăng ký.';
$string['fee:config'] = 'Định cấu hình đăng ký trên các trường hợp đăng ký thanh toán';
$string['fee:manage'] = 'Quản lý người dùng đã đăng ký';
$string['fee:unenrol'] = 'Huỷ đăng ký người dùng khỏi khoá học';
$string['fee:unenrolself'] = 'Tự huỷ đăng ký khỏi khoá học';
$string['instancedescription'] = 'Mô tả phiên bản';
$string['instancedescription_help'] = 'Mô tả chỉ được hiển thị trên trang \'Phương pháp đăng ký\' và không được hiển thị cho người dùng đăng ký khoá học.';
$string['nocost'] = 'Không mất phí khi đăng ký khoá học này!';
$string['paymentaccount'] = 'Tài khoản thanh toán';
$string['paymentaccount_help'] = 'Phí đăng ký sẽ được thanh toán vào tài khoản này.';
$string['pluginname'] = 'Đăng ký thanh toán';
$string['pluginname_desc'] = 'Việc đăng ký theo phương thức đăng ký thanh toán cho phép bạn thiết lập các khoá học yêu cầu thanh toán. Nếu học phí của bất kỳ khoá học nào được đặt bằng 0 thì sinh viên sẽ không phải trả phí đăng ký. Có một khoản phí trên toàn trang web mà bạn đặt ở đây làm mặc định cho toàn bộ trang web và sau đó là cài đặt khoá học mà bạn có thể đặt cho từng khoá học riêng lẻ. Phí khoá học sẽ cao hơn phí trang web.';
$string['privacy:metadata'] = 'Việc đăng ký trên plugin đăng ký thanh toán không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['processexpirationstask'] = 'Xử lý hết hạn đăng ký';
$string['purchasedescription'] = 'Đăng ký khoá học {$a}';
$string['sendpaymentbutton'] = 'Chọn loại thanh toán';
$string['status'] = 'Cho phép đăng ký đăng ký thanh toán';
$string['status_desc'] = 'Cho phép người dùng thanh toán để đăng ký một khoá học theo mặc định.';
