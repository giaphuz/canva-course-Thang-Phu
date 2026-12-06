<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['acohortroleassignmentssaved'] = '{$a} việc phân công vai trò trong nhóm đã được lưu.';
$string['assign'] = 'Chỉ định';
$string['assignroletocohort'] = 'Chỉ định vai trò trong bối cảnh người dùng cho tất cả các thành viên trong nhóm';
$string['backgroundsync'] = 'Lưu ý: Việc phân công vai trò nhóm mới sẽ không có hiệu lực ngay lập tức. Những thay đổi về phân công vai trò sẽ được thực hiện bởi một tác vụ đã lên lịch.';
$string['cohortroleassignmentnotremoved'] = 'Việc phân công vai trò trong nhóm thuần tập không bị xoá.';
$string['cohortroleassignmentremoved'] = 'Việc phân công vai trò trong nhóm đã bị xoá.';
$string['cohortroles'] = 'Vai trò nhóm';
$string['existingcohortroles'] = 'Phân công vai trò nhóm hiện có';
$string['managecohortroles'] = 'Chỉ định vai trò của người dùng cho nhóm thuần tập';
$string['noassignableroles'] = 'Hiện tại không có vai trò nào có thể được chỉ định trong ngữ cảnh người dùng. <a href="../../roles/manage.php">Quản lý vai trò</a>';
$string['nocohortroleassignmentssaved'] = 'Không có sự phân công vai trò trong nhóm nào được lưu.';
$string['onecohortroleassignmentsaved'] = 'Một nhiệm vụ phân công vai trò trong nhóm đã được lưu.';
$string['pluginname'] = 'Quản lý vai trò nhóm';
$string['privacy:metadata:tool_cohortroles'] = 'Plugin quản lý vai trò nhóm thuần tập lưu trữ ánh xạ vai trò nhóm thuần tập của người dùng.';
$string['privacy:metadata:tool_cohortroles:cohortid'] = 'ID của nhóm thuần tập';
$string['privacy:metadata:tool_cohortroles:id'] = 'ID của bản ghi ánh xạ vai trò nhóm';
$string['privacy:metadata:tool_cohortroles:roleid'] = 'ID của vai trò';
$string['privacy:metadata:tool_cohortroles:timecreated'] = 'Thời điểm ánh xạ vai trò nhóm được tạo';
$string['privacy:metadata:tool_cohortroles:timemodified'] = 'Thời điểm ánh xạ vai trò của nhóm được sửa đổi';
$string['privacy:metadata:tool_cohortroles:userid'] = 'ID của người dùng';
$string['privacy:metadata:tool_cohortroles:usermodified'] = 'ID của người dùng sửa đổi lần cuối ánh xạ vai trò nhóm';
$string['removecohortroleassignment'] = 'Xoá sự phân công vai trò trong nhóm';
$string['removecohortroleassignmentconfirm'] = 'Bạn có chắc chắn muốn xoá sự phân công vai trò trong nhóm thuần tập này không? Vai trò này sẽ bị xoá đối với người dùng này trong tất cả các ngữ cảnh của người dùng khác.';
$string['selectcohorts'] = 'Chọn nhóm thuần tập';
$string['selectrole'] = 'Chọn vai trò';
$string['selectusers'] = 'Chọn người dùng để gán vai trò';
$string['taskname'] = 'Đồng bộ hoá việc phân công vai trò trong nhóm';
$string['thisuserroles'] = 'Các vai trò được chỉ định liên quan đến người dùng này';
