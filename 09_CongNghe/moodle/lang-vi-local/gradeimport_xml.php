<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['errbadgrade'] = 'Lỗi - loại được cung cấp \'{$a->badgrade}\' không hợp lệ đối với người dùng có số ID \'{$a->useridnumber}\'.';
$string['errbadxmlformat'] = 'Lỗi - định dạng XML sai';
$string['errduplicategradeidnumber'] = 'Lỗi - có hai mục điểm có idnumber \'{$a}\' trong khoá học này. Điều này là không thể.';
$string['errduplicateidnumber'] = 'Lỗi - số id trùng lặp';
$string['errincorrectgradeidnumber'] = 'Lỗi - idnumber \'{$a}\' từ tệp nhập không khớp với bất kỳ mục lớp nào.';
$string['errincorrectidnumber'] = 'Lỗi - số id không chính xác';
$string['errincorrectuseridnumber'] = 'Lỗi - idnumber \'{$a}\' từ tệp nhập không khớp với bất kỳ người dùng nào.';
$string['error'] = 'Xảy ra lỗi';
$string['errorduringimport'] = 'Đã xảy ra lỗi khi cố gắng nhập: {$a}';
$string['fileurl'] = 'URL tệp từ xa';
$string['fileurl_help'] = 'Trường URL tệp từ xa dùng để tìm nạp dữ liệu từ máy chủ từ xa, chẳng hạn như hệ thống thông tin sinh viên.';
$string['importxml'] = 'Nhập XML';
$string['importxml_help'] = 'Điểm có thể được nhập qua tệp XML chứa số ID người dùng và số ID hoạt động. Để có được định dạng chính xác, trước tiên hãy xuất một số lớp sang tệp XML, sau đó xem tệp.';
$string['pluginname'] = 'tập tin XML';
$string['privacy:metadata'] = 'Các lớp nhập từ plugin XML không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['xml:publish'] = 'Xuất bản các điểm nhập từ XML';
$string['xml:view'] = 'Nhập điểm từ XML';
