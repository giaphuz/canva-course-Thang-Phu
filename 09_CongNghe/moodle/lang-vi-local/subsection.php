<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['cleandescriptionsdetail'] = 'Các trang và mô tả tiểu mục không còn được hỗ trợ trong Moodle 5.2.
<p>Trang web này có <strong>{$a->count} mô tả tiểu mục</strong> không còn hiển thị với người dùng nữa.</p>
<p>Bạn có thể chọn:
<ul>
<li><strong>Di chuyển các mô tả này sang vùng Văn bản và Phương tiện</strong>.<br/> Vùng Văn bản và phương tiện sẽ được hiển thị ở đầu mỗi phần phụ.<br/>{$a->migratelink}<br/><br/>
</li>
<li><strong>Xoá vĩnh viễn các mô tả này</strong>.<br/> Thao tác này sẽ xoá hoàn toàn các mô tả khỏi cơ sở dữ liệu.<br/>{$a->deletelink}
</li>
</ul>
</p>';
$string['deleteconfirmbutton'] = 'Xoá tất cả các mô tả';
$string['deleteconfirmtext'] = 'Thao tác này sẽ xoá vĩnh viễn {$a} mô tả tiểu mục khỏi cơ sở dữ liệu.<br/><br/>Bạn không thể hoàn tác thao tác này. Bạn có chắc chắn muốn xoá tất cả các mô tả?';
$string['deleteconfirmtitle'] = 'Xoá tất cả các mô tả tiểu mục?';
$string['deletelinktext'] = 'Xoá mô tả';
$string['descriptionsdeletedpending'] = 'Mô tả tiểu mục đang chờ xoá: <strong>{$a}</strong>';
$string['descriptionsdeletedsuccess'] = '<strong>Nhiệm vụ xoá cho tất cả các mô tả tiểu mục đã được tạo</strong>. Tác vụ này sẽ chạy ở chế độ nền và có thể mất vài phút.';
$string['descriptionsmigratedpending'] = 'Mô tả tiểu mục đang chờ di chuyển: <strong>{$a}</strong>';
$string['descriptionsmigratedsuccess'] = '<strong>Nhiệm vụ di chuyển cho tất cả các mô tả tiểu mục đã được tạo</strong>. Tác vụ này sẽ chạy ở chế độ nền và có thể mất vài phút.';
$string['invalidaction'] = 'Hành động được chỉ định không hợp lệ.';
$string['migrateconfirmbutton'] = 'Di chuyển tất cả các mô tả';
$string['migrateconfirmtext'] = 'Thao tác này sẽ di chuyển {$a} mô tả tiểu mục sang vùng Văn bản và Phương tiện.<br/><br/>Bạn không thể hoàn tác thao tác này. Bạn có chắc chắn muốn di chuyển tất cả các mô tả không?';
$string['migrateconfirmtitle'] = 'Di chuyển tất cả các mô tả tiểu mục?';
$string['migratelinktext'] = 'Di chuyển mô tả';
$string['modulename'] = 'tiểu mục';
$string['modulenameplural'] = 'Tiểu mục';
$string['pluginadministration'] = 'quản lý tiểu mục';
$string['pluginname'] = 'tiểu mục';
$string['privacy:metadata'] = 'Tiểu mục không lưu trữ bất kỳ dữ liệu cá nhân nào';
$string['quickcreatename'] = 'Tiểu mục mới';
$string['subsection:addinstance'] = 'Thêm tiểu mục';
$string['subsection:view'] = 'Xem tiểu mục';
$string['subsectionname'] = 'Tên';
