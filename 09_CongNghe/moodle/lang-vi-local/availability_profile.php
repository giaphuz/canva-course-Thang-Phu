<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['conditiontitle'] = 'Trường hồ sơ người dùng';
$string['description'] = 'Kiểm soát quyền truy cập dựa trên các trường trong hồ sơ của học sinh.';
$string['error_selectfield'] = 'Bạn phải chọn một trường hồ sơ.';
$string['error_setvalue'] = 'Bạn phải gõ một giá trị.';
$string['label_operator'] = 'Phương pháp so sánh';
$string['label_value'] = 'Giá trị để so sánh';
$string['missing'] = '(Thiếu trường: {$a})';
$string['op_isnotempty'] = 'không trống';
$string['pluginname'] = 'Hạn chế theo hồ sơ';
$string['privacy:metadata'] = 'Plugin Hạn chế theo hồ sơ không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['requires_contains'] = '<strong>{$a->field}</strong> của bạn chứa <strong>{$a->value}</strong>';
$string['requires_doesnotcontain'] = '<strong>{$a->field}</strong> của bạn không chứa <strong>{$a->value}</strong>';
$string['requires_endswith'] = '<strong>{$a->field}</strong> của bạn kết thúc bằng <strong>{$a->value}</strong>';
$string['requires_isempty'] = '<strong>{$a->field}</strong> của bạn trống';
$string['requires_isequalto'] = '<strong>{$a->field}</strong> của bạn là <strong>{$a->value}</strong>';
$string['requires_isnotempty'] = '<strong>{$a->field}</strong> của bạn không trống';
$string['requires_notendswith'] = '<strong>{$a->field}</strong> của bạn không kết thúc bằng <strong>{$a->value}</strong>';
$string['requires_notisequalto'] = '<strong>{$a->field}</strong> của bạn không phải là <strong>{$a->value}</strong>';
$string['requires_notstartswith'] = '<strong>{$a->field}</strong> của bạn không bắt đầu bằng <strong>{$a->value}</strong>';
$string['requires_startswith'] = '<strong>{$a->field}</strong> của bạn bắt đầu bằng <strong>{$a->value}</strong>';
$string['title'] = 'Hồ sơ người dùng';
