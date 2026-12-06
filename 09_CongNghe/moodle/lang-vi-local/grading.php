<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['error:gradingunavailable'] = 'Phương pháp chấm điểm nâng cao không được đặt chính xác. Vui lòng kiểm tra toàn bộ tuỳ chọn chấm điểm diễn đàn trong phần cài đặt diễn đàn.';
$string['error:notinrange'] = 'Đã cung cấp điểm không hợp lệ \'{$a->grade}\'. Điểm phải nằm trong khoảng từ 0 đến {$a->maxgrade}.';
$string['privacy:metadata:grading_definitions'] = 'Thông tin cơ bản về biểu mẫu chấm điểm nâng cao được xác định trong khu vực có thể phân loại.';
$string['privacy:metadata:grading_definitions:areaid'] = 'ID khu vực nơi biểu mẫu chấm điểm nâng cao được xác định.';
$string['privacy:metadata:grading_definitions:copiedfromid'] = 'ID định nghĩa chấm điểm từ nơi nó được sao chép.';
$string['privacy:metadata:grading_definitions:description'] = 'Mô tả phương pháp phân loại nâng cao.';
$string['privacy:metadata:grading_definitions:method'] = 'Phương pháp phân loại chịu trách nhiệm về định nghĩa.';
$string['privacy:metadata:grading_definitions:name'] = 'Tên của định nghĩa chấm điểm nâng cao.';
$string['privacy:metadata:grading_definitions:options'] = 'Một số cài đặt của định nghĩa chấm điểm này.';
$string['privacy:metadata:grading_definitions:status'] = 'Trạng thái của định nghĩa phân loại nâng cao này.';
$string['privacy:metadata:grading_definitions:timecopied'] = 'Thời điểm định nghĩa chấm điểm được sao chép.';
$string['privacy:metadata:grading_definitions:timecreated'] = 'Thời điểm định nghĩa chấm điểm được tạo.';
$string['privacy:metadata:grading_definitions:timemodified'] = 'Thời điểm định nghĩa chấm điểm được sửa đổi lần cuối.';
$string['privacy:metadata:grading_definitions:usercreated'] = 'ID của người dùng đã tạo định nghĩa chấm điểm.';
$string['privacy:metadata:grading_definitions:usermodified'] = 'ID của người dùng sửa đổi định nghĩa chấm điểm lần cuối.';
$string['privacy:metadata:grading_instances'] = 'Hồ sơ đánh giá cho một mục có thể phân loại được đánh giá bởi một người xếp hạng.';
$string['privacy:metadata:grading_instances:feedback'] = 'Phản hồi được đưa ra bởi người dùng.';
$string['privacy:metadata:grading_instances:feedbackformat'] = 'Định dạng văn bản của phản hồi do người dùng đưa ra.';
$string['privacy:metadata:grading_instances:raterid'] = 'ID của người dùng đã xếp hạng phiên bản chấm điểm.';
$string['privacy:metadata:grading_instances:rawgrade'] = 'Điểm cho ví dụ chấm điểm.';
$string['privacy:metadata:grading_instances:status'] = 'Trạng thái của phiên bản chấm điểm này.';
$string['privacy:metadata:grading_instances:timemodified'] = 'Thời điểm phiên bản chấm điểm được sửa đổi lần cuối.';
$string['privacy:metadata:gradingformpluginsummary'] = 'Dữ liệu cho phương pháp phân loại.';
