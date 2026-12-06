<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['alwaysgs'] = 'Sử dụng dịch vụ này để đồng bộ hoá điểm và quản lý cột ';
$string['grade_synchronization'] = 'Dịch vụ phân công và chấm điểm IMS LTI';
$string['grade_synchronization_help'] = 'Có nên sử dụng Dịch vụ phân công và chấm điểm IMS LTI để đồng bộ hoá điểm thay vì dịch vụ Kết quả cơ bản hay không.

 * **Không sử dụng dịch vụ này** - Các tính năng và cấu hình Kết quả cơ bản sẽ được sử dụng
* **Chỉ sử dụng dịch vụ này để đồng bộ hoá điểm** - Dịch vụ sẽ điền điểm vào một cột sổ điểm đã có sẵn nhưng sẽ không thể tạo cột mới
* **Sử dụng dịch vụ này để đồng bộ hoá điểm và quản lý cột** - Dịch vụ sẽ có thể tạo và cập nhật các cột sổ điểm và quản lý điểm.';
$string['ltiservice_gradebookservices'] = 'Dịch vụ phân công và chấm điểm IMS LTI';
$string['modulename'] = 'Lớp LTI';
$string['nevergs'] = 'Không sử dụng dịch vụ này';
$string['partialgs'] = 'Chỉ sử dụng dịch vụ này để đồng bộ điểm';
$string['pluginname'] = 'Dịch vụ phân công và chấm điểm LTI';
$string['privacy:metadata:externalpurpose'] = 'Thông tin này được gửi đến nhà cung cấp LTI bên ngoài.';
$string['privacy:metadata:feedback'] = 'Phản hồi mà người dùng nhận được về hoạt động LTI này.';
$string['privacy:metadata:grade'] = 'Điểm mà người dùng nhận được trong Moodle cho hoạt động LTI này.';
$string['privacy:metadata:maxgrade'] = 'Điểm tối đa có thể đạt được cho hoạt động LTI này.';
$string['privacy:metadata:timemodified'] = 'Lần cuối cùng lớp được cập nhật';
$string['privacy:metadata:userid'] = 'ID của người dùng sử dụng LTI Consumer.';
$string['taskcleanup'] = 'Dọn dẹp bảng Dịch vụ Lớp và Bài tập LTI';
