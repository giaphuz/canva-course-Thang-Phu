<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['invalidxml'] = 'Tệp XML không hợp lệ - cần có chuỗi (sử dụng CDATA?)';
$string['pluginname'] = 'Định dạng XML của Moodle';
$string['pluginname_help'] = 'Đây là định dạng dành riêng cho Moodle để nhập và xuất câu hỏi.';
$string['privacy:metadata'] = 'Plugin định dạng câu hỏi XML không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['truefalseimporterror'] = '<b>Cảnh báo</b>: Không thể nhập đúng câu hỏi đúng/sai \'{$a->questiontext}\'. Không rõ câu trả lời đúng là đúng hay sai. Câu hỏi đã được nhập với giả định rằng câu trả lời là \'{$a->answer}\'. Nếu điều này không chính xác, bạn sẽ cần phải chỉnh sửa câu hỏi.';
$string['unsupportedexport'] = 'Loại câu hỏi {$a} không được xuất XML hỗ trợ';
$string['xmlimportnoname'] = 'Thiếu tên câu hỏi trong tệp XML';
$string['xmlimportnoquestion'] = 'Thiếu văn bản câu hỏi trong tệp XML';
$string['xmltypeunsupported'] = 'Loại câu hỏi {$a} không được hỗ trợ bởi tính năng nhập XML';
