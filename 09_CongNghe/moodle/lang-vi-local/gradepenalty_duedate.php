<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addrule'] = 'Thêm quy tắc';
$string['deleteallrules'] = 'Xoá tất cả các quy tắc';
$string['duedate:manage'] = 'Quyền quản lý các quy tắc xử phạt';
$string['duedaterule'] = 'Luật phạt đền';
$string['editduedaterule'] = 'Chỉnh sửa quy tắc phạt';
$string['error_overdueby_abovevalue'] = 'Số tiền quá hạn phải lớn hơn số tiền theo quy định trên ({$a}).';
$string['error_overdueby_maxvalue'] = 'Số tiền quá hạn không được lớn hơn {$a}.';
$string['error_overdueby_minvalue'] = 'Số tiền quá hạn phải lớn hơn hoặc bằng {$a}.';
$string['error_penalty_abovevalue'] = 'Hình phạt phải lớn hơn hình phạt cho quy tắc trên ({$a}%).';
$string['error_penalty_maxvalue'] = 'Mức phạt không được lớn hơn {$a}%.';
$string['error_penalty_minvalue'] = 'Hình phạt phải lớn hơn hoặc bằng {$a}%.';
$string['existingrule'] = 'Quy tắc hiện có';
$string['finalpenaltyrule'] = 'Quy tắc phạt cuối cùng';
$string['finalpenaltyrule_help'] = 'Quy tắc hình phạt cuối cùng chỉ định hình phạt được áp dụng cho những bài nộp quá hạn lâu hơn bất kỳ quy tắc hình phạt nào khác.';
$string['insertrule'] = 'Chèn bên dưới';
$string['overdueby'] = 'Quá hạn';
$string['overdueby_help'] = 'Thời gian tính bằng giây sau ngày đến hạn mà hình phạt sẽ được áp dụng.';
$string['overdueby_label'] = 'Quá hạn:';
$string['overdueby_lastrow'] = '&gt; {$a}';
$string['overdueby_onerow'] = 'Tất cả các bài nộp muộn';
$string['overdueby_row'] = '&le; {$a}';
$string['penalty'] = 'Hình phạt';
$string['penalty_help'] = 'Hình phạt tính theo phần trăm sẽ được áp dụng cho việc nộp muộn.';
$string['penalty_label'] = 'Hình phạt:';
$string['penaltyrule'] = 'Luật phạt đền';
$string['penaltyrule_group'] = 'Quy tắc phạt đền {no}';
$string['penaltyrule_inherited'] = 'Các quy tắc phạt trong ngữ cảnh này được kế thừa từ ngữ cảnh gốc. Nhấp vào Chỉnh sửa để ghi đè các giá trị.';
$string['penaltyrule_not_inherited'] = 'Nhấp vào Chỉnh sửa để thay đổi hoặc thêm quy tắc.';
$string['penaltyrule_overridden'] = 'Các quy tắc hình phạt được ghi đè. Nhấp vào Đặt lại để xoá các quy tắc bị ghi đè. Điều này sẽ xoá tất cả các quy tắc nếu không có quy tắc nào trong ngữ cảnh gốc.';
$string['pluginname'] = 'Mức phạt nộp muộn';
$string['privacy:metadata:gradepenalty_duedate_rule'] = 'Bảng ngày hết hạn phạt điểm';
$string['privacy:metadata:gradepenalty_duedate_rule:usermodified'] = 'Người dùng đã sửa đổi quy tắc';
$string['resetconfirm'] = 'Điều này sẽ loại bỏ tất cả các quy tắc trong bối cảnh này. Bạn có chắc chắn muốn tiếp tục không?';
