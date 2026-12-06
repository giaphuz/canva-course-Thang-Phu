<?php
// Việt hoá chuỗi tiếng Anh còn sót ở lịch trên Bảng điều khiển.
// Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php --lang.
defined('MOODLE_INTERNAL') || die();

$string['fullcalendar'] = 'Xem lịch đầy đủ';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['calendarexporturl'] = 'URL lịch';
$string['calendarurlcopiedtoclipboard'] = 'Đã sao chép URL lịch vào bảng nhớ tạm';
$string['confirmeventseriesdelete'] = 'Sự kiện "{$a->name}" là một phần của chuỗi sự kiện. Bạn muốn xoá chỉ sự kiện này hay tất cả sự kiện {$a->count} trong chuỗi?';
$string['confirmsubscriptiondelete'] = 'Bạn có chắc chắn muốn xoá đăng ký lịch "{$a}" không?';
$string['copycalendarurl'] = 'Sao chép URL lịch';
$string['copyurl'] = 'Sao chép URL';
$string['coursecalendarlink'] = 'Lịch học';
$string['datepicker'] = 'Bộ chọn ngày';
$string['errorhasuntilandcount'] = 'UNTIL hoặc COUNT có thể xuất hiện trong quy tắc lặp lại, nhưng UNTIL và COUNT KHÔNG PHẢI xuất hiện trong cùng một quy tắc lặp lại.';
$string['errorinvalidbydayprefix'] = 'Các giá trị số nguyên trước quy tắc BYDAY chỉ có thể xuất hiện cho quy tắc lặp lại HÀNG THÁNG hoặc HÀNG NĂM.';
$string['errorinvalidbydaysuffix'] = 'Các giá trị hợp lệ cho các phần ngày trong tuần của quy tắc BYDAY là MO, TU, WE, TH, FR, SA và SU';
$string['errorinvalidinterval'] = 'Giá trị cho quy tắc INTERVAL phải là số nguyên dương.';
$string['errormustbeusedwithotherbyrule'] = 'Quy tắc BYSETPOS chỉ được sử dụng cùng với một phần quy tắc BYxxx khác.';
$string['eventendtimewrapped'] = '{$a} (Thời gian kết thúc)';
$string['eventnamelocation'] = '{$a->name} vị trí: {$a->location}';
$string['eventsubscriptioncreated'] = 'Đã tạo đăng ký lịch';
$string['eventsubscriptiondeleted'] = 'Đã xoá đăng ký lịch';
$string['eventsubscriptioneditwarning'] = 'Sự kiện lịch này là một phần của đăng ký.  Mọi thay đổi bạn thực hiện đối với sự kiện này sẽ bị mất nếu đăng ký bị xoá.';
$string['eventsubscriptionupdated'] = 'Đã cập nhật đăng ký lịch';
$string['importcalendarexternal'] = 'Nhập lịch bên ngoài?';
$string['monthnextwithname'] = 'Tháng tiếp theo: {$a}';
$string['monthprevwithname'] = 'Tháng trước: {$a}';
$string['moreevents'] = '{$a} thêm';
$string['newmonthannouncement'] = 'Lịch hiện được đặt thành {$a}.';
$string['nocalendarsubscriptionsimportexternal'] = 'Chưa có đăng ký lịch nào. <a href="{$a}">Nhập lịch bên ngoài</a>';
$string['preferences_available'] = 'Sở thích cá nhân của bạn';
$string['privacy:metadata:calendar:event_subscriptions'] = 'Thành phần Lịch có thể lưu trữ chi tiết đăng ký lịch của người dùng trong hệ thống con cốt lõi.';
$string['privacy:metadata:calendar:event_subscriptions:eventtype'] = 'Loại sự kiện của đăng ký lịch.';
$string['privacy:metadata:calendar:event_subscriptions:name'] = 'Tên của đăng ký lịch.';
$string['privacy:metadata:calendar:event_subscriptions:url'] = 'Url của đăng ký lịch.';
$string['privacy:metadata:calendar:preferences:calendar_savedflt'] = 'Loại sự kiện lịch được định cấu hình sẽ hiển thị tuỳ chọn của người dùng.';
$string['requiresaction'] = '{$a} yêu cầu hành động';
$string['timerelativetoday'] = 'Hôm nay, {$a}';
$string['timerelativetomorrow'] = 'Ngày mai, {$a}';
$string['timerelativeyesterday'] = 'Hôm qua, {$a}';
$string['yoursubscriptions'] = 'Lịch đã nhập';
