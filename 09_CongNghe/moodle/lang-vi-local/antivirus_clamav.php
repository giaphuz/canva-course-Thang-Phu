<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['antivirusfailed'] = 'Hiện tại có vấn đề với quá trình quét AntiVirus. Tệp {$a->item} của bạn chưa được tải lên. Vui lòng thử lại sau.';
$string['clamfailureonupload'] = 'Về lỗi ClamAV';
$string['configclamactlikevirus'] = 'Xử lý các tập tin như virus';
$string['configclamdonothing'] = 'Xử lý các tập tin là OK';
$string['configclamfailureonupload'] = 'Nếu \'Xử lý tệp là OK\' được chọn, tệp sẽ được chuyển đến thư mục đích. Nếu chọn \'Từ chối tải lên, thử lại\', người dùng sẽ được nhắc thử lại sau. Nếu \'Xử lý các tệp như vi-rút\' được chọn, các tệp sẽ được chuyển vào khu vực cách ly hoặc bị xoá. Cảnh báo: Với tuỳ chọn này, nếu vì lý do nào đó, ngao không chạy được (thường là do pathtoclam không hợp lệ), thì TẤT CẢ các tệp đã tải lên sẽ được chuyển đến khu vực cách ly nhất định hoặc bị xoá.';
$string['configclamtryagain'] = 'Từ chối tải lên, thử lại';
$string['errorcantopensocket'] = 'Kết nối với ổ cắm tên miền Unix dẫn đến lỗi {$a}';
$string['errorclamavnoresponse'] = 'ClamAV không phản hồi; kiểm tra trạng thái chạy daemon.';
$string['errornounixsocketssupported'] = 'Vận chuyển ổ cắm tên miền Unix không được hỗ trợ trên hệ thống này. Vui lòng sử dụng tuỳ chọn dòng lệnh thay thế.';
$string['pathtoclam'] = 'Dòng lệnh';
$string['pathtoclamdesc'] = 'Nếu phương thức chạy được đặt thành "dòng lệnh", hãy nhập đường dẫn đến ClamAV tại đây. Trên Linux, đây sẽ là /usr/bin/clamscan hoặc /usr/bin/clamdscan.';
$string['pathtounixsocket'] = 'Ổ cắm tên miền Unix';
$string['pathtounixsocketdesc'] = 'Nếu phương thức chạy được đặt thành "Ổ cắm miền Unix", hãy nhập đường dẫn đến ổ cắm ClamAV Unix tại đây. Trên Debian Linux, đây sẽ là /var/run/clamav/clamd.ctl. Vui lòng đảm bảo rằng daemon Clamav có quyền truy cập đọc các tệp đã tải lên, cách dễ nhất để đảm bảo điều đó là thêm người dùng \'clamav\' vào nhóm máy chủ web của bạn (\'www-data\' trên Debian Linux).';
$string['pluginname'] = 'Phần mềm diệt virus ClamAV';
$string['privacy:metadata'] = 'Plugin chống vi-rút ClamAV không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['quarantinedir'] = 'Thư mục cách ly';
$string['runningmethod'] = 'Phương pháp chạy';
$string['runningmethodcommandline'] = 'Dòng lệnh';
$string['runningmethoddesc'] = 'Phương pháp chạy ClamAV. Dòng lệnh được sử dụng theo mặc định, tuy nhiên trên hệ thống Unix có thể đạt được hiệu suất tốt hơn bằng cách sử dụng các socket hệ thống.';
$string['runningmethodtcpsocket'] = 'Ổ cắm TCP';
$string['runningmethodunixsocket'] = 'Ổ cắm tên miền Unix';
$string['tcpsockethost'] = 'Tên máy chủ ổ cắm TCP';
$string['tcpsockethostdesc'] = 'Tên miền của máy chủ ClamAV';
$string['tcpsocketport'] = 'Cổng ổ cắm TCP';
$string['tcpsocketportdesc'] = 'Cổng sử dụng khi kết nối với ClamAV';
$string['tries'] = 'Nỗ lực quét';
$string['tries_desc'] = 'Số lần ClamAV thực hiện nếu có lỗi trong quá trình quét.';
$string['tries_notice'] = 'Quét Clamav đã thử {$a->tries} lần.
{$a->notice}';
