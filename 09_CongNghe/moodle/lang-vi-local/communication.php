<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['communication'] = 'Truyền thông';
$string['communicationdisabled'] = 'Giao tiếp bị vô hiệu hoá.';
$string['communicationgrouproomnameformat'] = '{$a->groupname} ({$a->baseroomname})';
$string['communicationprovidernotfound'] = 'Nhà cung cấp dịch vụ liên lạc \'{$a}\' không tồn tại hoặc không được công nhận.';
$string['communicationroomname'] = 'Tên phòng';
$string['communicationroomnameinfo'] = 'Nếu trường này được để trống, tên khoá học sẽ được dùng làm tên phòng.';
$string['communicationroompending'] = 'Phòng {$a} của bạn sẽ sớm sẵn sàng.';
$string['communicationroomready'] = 'Phòng {$a} của bạn đã sẵn sàng.';
$string['managecommunicationproviders'] = 'Quản lý nhà cung cấp truyền thông';
$string['nocommunicationinstance'] = 'Không tìm thấy trường hợp giao tiếp nào.';
$string['nocommunicationprovider'] = 'Không tìm thấy nhà cung cấp dịch vụ liên lạc nào.';
$string['nocommunicationselected'] = 'không có';
$string['privacy:metadata:communication_user'] = 'Bảng người dùng giao tiếp lưu trữ ID người dùng và ID giao tiếp để ánh xạ nhà cung cấp dịch vụ giao tiếp.';
$string['privacy:metadata:communication_user:commid'] = 'ID giao tiếp để ánh xạ người dùng';
$string['privacy:metadata:communication_user:synced'] = 'Người dùng có được đồng bộ hoá với nhà cung cấp hay không';
$string['privacy:metadata:communication_user:userid'] = 'ID người dùng để ánh xạ nhà cung cấp dịch vụ liên lạc cho người dùng';
$string['selectcommunicationprovider'] = 'nhà cung cấp';
$string['selectcommunicationprovider_help'] = 'Công cụ có sẵn để trò chuyện và các phương thức giao tiếp liên quan.';
$string['synchroniseproviders'] = 'Đồng bộ hoá các nhà cung cấp truyền thông';
