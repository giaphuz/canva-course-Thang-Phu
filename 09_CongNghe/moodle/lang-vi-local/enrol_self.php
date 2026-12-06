<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['enroledas'] = '{$a->enrol} là \'{$a->role}\'';
$string['enrolkeyrequired'] = 'Một chìa khoá đăng ký sẽ được yêu cầu.';
$string['enrolstartdate_help'] = 'Nếu được bật, người dùng chỉ có thể tự đăng ký từ ngày này trở đi.';
$string['expiryinactivemessageenrolledbody'] = 'Xin chào {$a->user},

 Việc đăng ký khoá học {$a->course} của bạn sẽ hết hạn vào {$a->timeend} vì bạn chưa truy cập khoá học đó trong {$a->inactivetime} ngày qua.

 Để duy trì hoạt động đăng ký của bạn, hãy đăng nhập và truy cập <a href="{$a->url}">{$a->course}</a> trước {$a->timeend}.';
$string['expiryinactivemessageenrolledsubject'] = 'Việc đăng ký của bạn sắp hết hạn: {$a->course}';
$string['passwordmatchesgroupkey'] = 'Khoá đăng ký này đã được sử dụng làm khoá đăng ký nhóm.';
$string['pluginname_desc'] = 'Plugin tự đăng ký cho phép người dùng chọn khoá học nào họ muốn tham gia. Các khoá học có thể được bảo vệ bằng khoá đăng ký. Việc đăng ký nội bộ được thực hiện thông qua plugin đăng ký thủ công phải được kích hoạt trong cùng một khoá học.';
$string['self:config'] = 'Định cấu hình phiên bản tự đăng ký';
$string['self:holdkey'] = 'Xuất hiện với tư cách là người giữ khoá tự đăng ký';
$string['status_help'] = 'Nếu được đặt thành Không, bất kỳ người tham gia hiện tại nào đã đăng ký tham gia khoá học sẽ không còn quyền truy cập.';
