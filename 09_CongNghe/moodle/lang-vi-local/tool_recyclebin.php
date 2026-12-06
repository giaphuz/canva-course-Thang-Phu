<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['alertdeleted'] = '\'{$a->name}\' đã bị xoá.';
$string['alertemptied'] = 'Thùng rác đã được dọn sạch.';
$string['alertrestored'] = '\'{$a->name}\' đã được khôi phục.';
$string['autohide'] = 'Tự động ẩn';
$string['autohide_desc'] = 'Tự động ẩn liên kết thùng rác khi thùng trống.';
$string['categorybinenable'] = 'Bật thùng rác danh mục';
$string['categorybinexpiry'] = 'Khoá học trọn đời';
$string['categorybinexpiry_desc'] = 'Khoá học đã xoá sẽ tồn tại trong thùng rác bao lâu?';
$string['coursebinenable'] = 'Kích hoạt thùng rác khoá học';
$string['coursebinexpiry'] = 'Tuổi thọ của sản phẩm';
$string['coursebinexpiry_desc'] = 'Một mục đã xoá sẽ tồn tại trong thùng rác bao lâu?';
$string['datedeleted'] = 'Ngày xoá';
$string['deleteall'] = 'Xoá tất cả';
$string['deleteallconfirm'] = 'Bạn có chắc chắn muốn xoá tất cả các mục khỏi thùng rác không?';
$string['deleteconfirm'] = 'Bạn có chắc chắn muốn xoá mục đã chọn khỏi thùng rác không?';
$string['deleteexpirywarning'] = 'Nội dung sẽ bị xoá vĩnh viễn sau {$a}.';
$string['eventitemcreated'] = 'Mục đã được tạo';
$string['eventitemcreated_desc'] = 'Mục được tạo bằng ID {$a->objectid}.';
$string['eventitemdeleted'] = 'Mục đã bị xoá';
$string['eventitemdeleted_desc'] = 'Mục có ID {$a->objectid} đã bị xoá.';
$string['eventitemrestored'] = 'Đã khôi phục mục';
$string['eventitemrestored_desc'] = 'Mục có ID {$a->objectid} được khôi phục.';
$string['invalidcontext'] = 'Ngữ cảnh được cung cấp không hợp lệ.';
$string['noitemsinbin'] = 'Không có mục nào trong thùng rác.';
$string['notenabled'] = 'Rất tiếc, thùng rác đã bị quản trị viên vô hiệu hoá.';
$string['pluginname'] = 'Thùng rác';
$string['privacy:metadata'] = 'Plugin Thùng rác không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['recyclebin:deleteitems'] = 'Xoá các mục trong thùng rác';
$string['recyclebin:restoreitems'] = 'Khôi phục các mục trong thùng rác';
$string['recyclebin:viewitems'] = 'Xem các mục trong thùng rác';
$string['taskcleanupcategorybin'] = 'Danh mục dọn dẹp thùng rác';
$string['taskcleanupcoursebin'] = 'Khoá học dọn dẹp thùng rác';
