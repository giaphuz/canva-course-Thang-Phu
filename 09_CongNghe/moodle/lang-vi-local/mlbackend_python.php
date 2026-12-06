<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['errornoconfigdata'] = 'Cấu hình máy chủ chưa hoàn tất.';
$string['errorserver'] = 'Lỗi máy chủ {$a}';
$string['host'] = 'Máy chủ';
$string['hostdesc'] = 'Máy chủ';
$string['packageinstalledshouldbe'] = 'Gói Python moodlemlbackend nên được cập nhật. Phiên bản bắt buộc là "{$a->required}" và phiên bản đã cài đặt là "{$a->installed}".';
$string['packageinstalledtoohigh'] = 'Gói Python moodlemlbackend không tương thích với phiên bản Moodle này. Phiên bản bắt buộc là "{$a->required}" trở lên miễn là nó tương thích với API. Phiên bản đã cài đặt "{$a->installed}" quá cao.';
$string['password'] = 'Mật khẩu';
$string['passworddesc'] = 'Chuỗi ký tự được sử dụng làm mật khẩu để liên lạc giữa máy chủ Moodle và máy chủ Python.';
$string['pluginname'] = 'Chương trình phụ trợ học máy Python';
$string['port'] = 'Cảng';
$string['portdesc'] = 'Cảng';
$string['privacy:metadata'] = 'Plugin phụ trợ học máy Python không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['pythonpackagenotinstalled'] = 'Gói Python moodlemlbackend chưa được cài đặt hoặc có vấn đề với nó. Vui lòng thực thi "{$a}" từ giao diện dòng lệnh để biết thêm thông tin.';
$string['pythonpathnotdefined'] = 'Đường dẫn đến tệp nhị phân Python thực thi của bạn chưa được xác định. Vui lòng truy cập "{$a}" để thiết lập.';
$string['secure'] = 'Sử dụng HTTPS';
$string['securedesc'] = 'Nên sử dụng HTTP hay HTTPS.';
$string['serversettingsinfo'] = 'Nếu \'Sử dụng máy chủ\' được bật, cài đặt máy chủ sẽ được hiển thị.';
$string['tensorboardinfo'] = 'Khởi chạy TensorBoard từ dòng lệnh bằng cách nhập tensorboard --logdir=\'{$a}\' vào máy chủ web của bạn.';
$string['username'] = 'Tên người dùng';
$string['usernamedesc'] = 'Chuỗi ký tự được sử dụng làm tên người dùng để liên lạc giữa máy chủ Moodle và máy chủ Python.';
$string['useserver'] = 'Sử dụng máy chủ';
$string['useserverdesc'] = 'Gói Python phụ trợ máy học không được cài đặt trên máy chủ web mà trên một máy chủ khác.';
