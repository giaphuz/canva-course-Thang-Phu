<?php
// Việt hoá phần người học nhìn thấy của "Hoạt động H5P". Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php --lang.
defined('MOODLE_INTERNAL') || die();

$string['viewattempts'] = 'Xem các lần làm ({$a})';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['answer_noanswer'] = 'không có';
$string['attempted'] = 'Những học sinh đã cố gắng';
$string['attempts_report_header_label'] = 'Số lần thử ({$a})';
$string['averageattempts'] = 'Số lần cố gắng trung bình của mỗi học sinh';
$string['contenttype'] = 'loại H5P';
$string['displayembed'] = 'Nút nhúng';
$string['enablesavestate'] = 'Lưu trạng thái';
$string['enablesavestate_help'] = 'Tự động lưu trạng thái hiện tại của người dùng. Người dùng có thể quay lại sau và tiếp tục nơi họ đã dừng lại.';
$string['gotoallattempts'] = 'Đi tới tất cả các lần thử';
$string['modulename_summary'] = 'Tạo hoặc tải lên nội dung tương tác Gói HTML5 (H5P), như hoạt động kéo và thả, thẻ ghi nhớ hoặc video tương tác.';
$string['privacy:metadata:xapisummary'] = 'Hoạt động H5P chứa thông tin liên quan đến trạng thái nội dung xAPI được người dùng lưu trữ.';
$string['savestatefreq'] = 'Lưu tần số trạng thái';
$string['savestatefreq_help'] = 'Tần suất (tính bằng giây) mà trạng thái hiện tại của người dùng được lưu.';
$string['search:activity'] = 'H5P - thông tin hoạt động';
$string['statement_received'] = 'đã nhận được câu lệnh xAPI';
$string['totalattempts'] = 'Tổng số lần thử';
$string['trackingdisabled'] = 'Theo dõi nỗ lực không được kích hoạt cho hoạt động này.';
$string['trackingdisabled_enable'] = 'Theo dõi nỗ lực không được kích hoạt cho hoạt động này. Bạn có thể kích hoạt nó trong <a href="{$a}">Settings</a>.';
$string['unknowntype'] = 'Loại H5P không xác định';
