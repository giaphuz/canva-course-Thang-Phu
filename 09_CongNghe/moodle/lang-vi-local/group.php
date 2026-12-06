<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['csvdelimiter'] = 'Dấu phân cách CSV';
$string['disablemessagingaction'] = 'Tắt tính năng nhắn tin';
$string['editusersgroupsa'] = 'Chỉnh sửa nhóm cho "{$a}"';
$string['enablemessaging'] = 'Nhắn tin nhóm';
$string['enablemessaging_help'] = 'Nếu được bật, các thành viên trong nhóm có thể gửi tin nhắn cho những người khác trong nhóm của họ thông qua ngăn nhắn tin.';
$string['enablemessagingaction'] = 'Bật tính năng nhắn tin';
$string['encoding'] = 'Mã hoá';
$string['erroraddtogroup'] = 'Giá trị không hợp lệ cho addtogroup. Nó phải là 0 nếu không có chế độ nhóm hoặc 1 nếu tạo một nhóm mới.';
$string['erroraddtogroupgroupname'] = 'Bạn không thể chỉ định tên nhóm khi addtogroup được đặt.';
$string['evenallocation'] = 'Lưu ý: Để giữ cho việc phân bổ nhóm được đồng đều, số lượng thành viên thực tế của mỗi nhóm khác với số lượng bạn đã chỉ định.';
$string['eventgroupinggroupassigned'] = 'Nhóm được chỉ định vào nhóm';
$string['eventgroupinggroupunassigned'] = 'Đã bỏ chỉ định nhóm khỏi nhóm';
$string['exportgroupsgroupings'] = 'Tải xuống các nhóm và nhóm dưới dạng';
$string['groupingsonly'] = 'Chỉ nhóm';
$string['groupmemberdesc'] = 'Vai trò tiêu chuẩn cho một thành viên của một nhóm.';
$string['groupmode_groupsseparate_help'] = 'Học sinh được chia thành các nhóm và chỉ có thể xem bài làm của nhóm mình.';
$string['groupmode_groupsvisible_help'] = 'Học sinh được chia thành các nhóm nhưng có thể xem bài làm của các nhóm khác.';
$string['groupsgroupings'] = 'Nhóm & nhóm';
$string['groupsinselectedgrouping'] = 'Các nhóm trong:';
$string['includeonlyactiveenrol'] = 'Chỉ bao gồm các đăng ký đang hoạt động';
$string['includeonlyactiveenrol_help'] = 'Nếu được bật, người dùng bị đình chỉ sẽ không được đưa vào nhóm.';
$string['javascriptrequired'] = 'Trang này yêu cầu bật JavaScript.';
$string['manageactions'] = 'Quản lý';
$string['memberofgroup'] = 'Thành viên nhóm của: {$a}';
$string['messagingdisabled'] = 'Đã tắt thành công tính năng nhắn tin trong {$a} nhóm';
$string['messagingenabled'] = 'Đã bật thành công tính năng nhắn tin trong {$a} nhóm';
$string['mygroups'] = 'Nhóm của tôi';
$string['nogroup'] = 'Không có nhóm';
$string['nogroupsassigned'] = 'Không có nhóm nào được chỉ định';
$string['nonparticipation'] = 'Không tham gia';
$string['notingroup'] = 'Bỏ qua người dùng trong nhóm';
$string['notingrouplist'] = 'Không ở trong nhóm';
$string['othergroups'] = 'Các nhóm khác';
$string['participation'] = 'Hiển thị nhóm trong menu thả xuống cho các hoạt động ở chế độ nhóm';
$string['participation_help'] = 'Các thành viên trong nhóm có thể chọn nhóm này cho các hoạt động ở chế độ nhóm riêng biệt hoặc hiển thị không? (Chỉ áp dụng nếu thành viên nhóm được hiển thị hoặc chỉ hiển thị với các thành viên.)';
$string['participationshort'] = 'Sự tham gia';
$string['privacy:metadata:core_message'] = 'Các cuộc trò chuyện nhóm';
$string['privacy:metadata:groups'] = 'Một bản ghi thành viên nhóm.';
$string['privacy:metadata:groups:groupid'] = 'ID của nhóm.';
$string['privacy:metadata:groups:timeadded'] = 'Dấu thời gian cho biết thời điểm người dùng được thêm vào nhóm.';
$string['privacy:metadata:groups:userid'] = 'ID của người dùng được liên kết với nhóm';
$string['removegroupfromselectedgrouping'] = 'Xoá nhóm khỏi nhóm';
$string['removeselectedusers'] = 'Xoá người dùng đã chọn';
$string['selectfromgroup'] = 'Chọn thành viên từ nhóm';
$string['selectfromgrouping'] = 'Chọn thành viên từ nhóm';
$string['visibility'] = 'Khả năng hiển thị thành viên nhóm';
$string['visibility_help'] = '* Hiển thị - tất cả những người tham gia khoá học có thể xem ai trong nhóm
* Chỉ hiển thị với các thành viên - những người tham gia khoá học không ở trong nhóm không thể xem nhóm hoặc các thành viên của nhóm
* Chỉ xem thành viên của chính mình - người dùng có thể thấy họ ở trong nhóm nhưng không thể xem các thành viên khác trong nhóm
* Ẩn - chỉ giáo viên mới có thể xem nhóm và các thành viên của nhóm

 Người dùng có khả năng xem nhóm ẩn luôn có thể xem thành viên nhóm.

 Lưu ý rằng bạn không thể thay đổi cài đặt này nếu nhóm có thành viên.';
$string['visibilityall'] = 'Hiển thị';
$string['visibilitymembers'] = 'Chỉ hiển thị với thành viên';
$string['visibilitynone'] = 'Ẩn';
$string['visibilityown'] = 'Chỉ nhìn thấy tư cách thành viên của riêng mình';
$string['visibilityshort'] = 'Khả năng hiển thị';
$string['withselected'] = 'Với lựa chọn';
