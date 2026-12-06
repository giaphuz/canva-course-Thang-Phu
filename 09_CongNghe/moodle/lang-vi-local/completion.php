<?php
// Chỉnh câu chữ tiếng Việt của Moodle cho khoá Canva. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php.
defined('MOODLE_INTERNAL') || die();

$string['studentsmust'] = 'Bạn cần';
$string['completionrequirements'] = 'Điều kiện hoàn thành:';
$string['detail_desc:receivegrade'] = 'Có điểm';
$string['detail_desc:receivepassgrade'] = 'Đạt điểm qua môn';
$string['completionusegrade_desc'] = 'Có điểm';
$string['failed'] = 'Chưa đạt';
$string['done'] = 'Xong';
$string['todo'] = 'Cần làm';
$string['completeactivity'] = 'Hoàn thành hoạt động này';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['achievingpassinggrade'] = 'Đạt điểm đậu';
$string['activitygradetopassnotset'] = 'Hoạt động này không có điểm hợp lệ để vượt qua. Nó có thể được đặt trong phần Lớp của cài đặt hoạt động.';
$string['addconditions'] = 'Thêm điều kiện';
$string['allconditions'] = 'Hoạt động được hoàn thành khi học sinh thực hiện được tất cả những điều sau:';
$string['bulkactivitycompletion'] = 'Hoàn thành hoạt động chỉnh sửa hàng loạt';
$string['bulkactivitydetail'] = 'Chọn các hoạt động bạn muốn chỉnh sửa hàng loạt.';
$string['bulkcompletiontracking'] = 'Theo dõi hoàn thành';
$string['checkactivity'] = 'Hộp kiểm cho hoạt động / tài nguyên: {$a}';
$string['completion-pass-override'] = 'Đã hoàn thành (đạt điểm đậu, đặt trước {$a})';
$string['completion_status'] = 'Trạng thái';
$string['completionanygrade_desc'] = 'Bất kỳ lớp nào';
$string['completionexpecteddesc'] = 'Dự kiến hoàn thành vào {$a}';
$string['completionpassgrade'] = 'Yêu cầu đạt điểm';
$string['completionpassgrade_desc'] = 'Đạt điểm';
$string['coursecompletedmessage'] = '<p>Xin chúc mừng!</p><p>Bạn đã hoàn thành khoá học <a href="{$a->courselink}">{$a->coursename}</a>.</p>';
$string['coursecompletionnavigation'] = 'Điều hướng đại học hoàn thành khoá học';
$string['coursecompletionsettings'] = 'Cài đặt hoàn thành khoá học';
$string['criteriasummary'] = '{$a->type}: {$a->summary}';
$string['daystakingcourse'] = 'Thời gian tham gia khoá học';
$string['daysuntilcompletion'] = 'Thời gian cho đến khi hoàn thành';
$string['defaultactivitycompletioncourse'] = 'Đây là những điều kiện hoàn thành mặc định cho các hoạt động trong khoá học này.';
$string['defaultactivitycompletionsite'] = 'Đây là những điều kiện hoàn thành mặc định cho các hoạt động trong tất cả các khoá học.';
$string['editconditions'] = 'Chỉnh sửa điều kiện';
$string['emptyconditionsinfo'] = 'Không có điều kiện hoàn thành nào được đặt ra cho hoạt động này.';
$string['emptyconditionswarning'] = 'Bạn phải thêm ít nhất một điều kiện hoàn thành.';
$string['eventdefaultcompletionupdated'] = 'Đã cập nhật mặc định cho việc hoàn thành hoạt động khoá học';
$string['incompatibleplugin'] = 'Hoạt động này không hỗ trợ cài đặt hoàn thành mặc định. Các điều kiện hoàn thành phải được đặt thủ công cho mỗi lần sử dụng.';
$string['modifybulkactions'] = 'Sửa đổi các hành động bạn muốn chỉnh sửa hàng loạt';
$string['privacy:metadata:reaggregate'] = 'Nếu việc hoàn thành khoá học được tổng hợp lại.';
$string['privacy:metadata:timecreated'] = 'Thời gian hoàn thành hoạt động được tạo';
$string['recognitionofpriorlearning'] = 'Công nhận việc học trước đây';
$string['showcompletionconditions'] = 'Hiển thị điều kiện hoàn thành hoạt động';
$string['showcompletionconditions_help'] = 'Hiển thị các điều kiện hoàn thành hoạt động trên trang khoá học.';
$string['timecompleted'] = 'Thời gian hoàn thành';
$string['usealternateselector'] = 'Sử dụng bộ chọn khoá học thay thế';
$string['youmust'] = 'Bạn phải';
