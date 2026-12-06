<?php
// Chỉnh câu chữ tiếng Việt của Moodle cho khoá Canva. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php.
defined('MOODLE_INTERNAL') || die();

$string['requires_incomplete'] = 'Bạn chưa hoàn thành <strong>{$a}</strong>';
$string['requires_complete'] = 'Bạn đã hoàn thành <strong>{$a}</strong>';
$string['requires_complete_pass'] = 'Bạn đã hoàn thành và đạt <strong>{$a}</strong>';
$string['requires_complete_fail'] = 'Bạn đã hoàn thành nhưng chưa đạt <strong>{$a}</strong>';
$string['requires_not_complete_pass'] = 'Bạn chưa hoàn thành hoặc chưa đạt <strong>{$a}</strong>';
$string['requires_not_complete_fail'] = 'Bạn chưa hoàn thành hoặc đã đạt <strong>{$a}</strong>';
$string['requires_previous_complete'] = 'Bạn đã hoàn thành <strong>hoạt động trước đó</strong>';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['cachedef_previous_cache'] = 'Thông tin phụ thuộc hoạt động trước đó';
$string['description'] = 'Yêu cầu học sinh hoàn thành (hoặc không hoàn thành) một hoạt động khác.';
$string['error_selectcmid'] = 'Bạn phải chọn một hoạt động cho điều kiện hoàn thành.';
$string['error_selectcmidpassfail'] = 'Bạn phải chọn một hoạt động có bộ điều kiện hoàn thành "Yêu cầu điểm".';
$string['label_cm'] = 'Hoạt động hoặc tài nguyên';
$string['label_completion'] = 'Trạng thái hoàn thành bắt buộc';
$string['missing'] = '(Thiếu hoạt động)';
$string['option_previous'] = 'Hoạt động trước đó đã hoàn thành';
$string['pluginname'] = 'Hạn chế bằng cách hoàn thành hoạt động';
$string['privacy:metadata'] = 'Plugin Hạn chế theo hoạt động hoàn thành không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['requires_previous_complete_fail'] = 'Hoạt động <strong>trước đó đã hoàn thành</strong> đã hoàn tất và không thành công';
$string['requires_previous_complete_pass'] = 'Hoạt động <strong>trước đó đã hoàn thành</strong> đã hoàn thành và được thông qua';
$string['requires_previous_incomplete'] = 'Hoạt động <strong>trước đó đã hoàn thành</strong> chưa hoàn thành';
$string['requires_previous_not_complete_fail'] = 'Hoạt động <strong>trước đó đã hoàn thành</strong> chưa hoàn thành và không thành công';
$string['requires_previous_not_complete_pass'] = 'Hoạt động <strong>trước đó đã hoàn thành</strong> chưa hoàn thành và đã được thông qua';
$string['title'] = 'Hoàn thành hoạt động';
