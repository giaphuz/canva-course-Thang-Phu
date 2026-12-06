<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['privacy:metadata'] = 'Hệ thống con về quyền riêng tư không lưu trữ bất kỳ dữ liệu nào của riêng nó và được thiết kế để hoạt động như một kênh giữa các thành phần và giao diện dùng để mô tả, xuất và xoá dữ liệu của chúng.';
$string['trace:deletingapproved'] = 'Thực hiện xoá {$a->total} bối cảnh được phê duyệt ({$a->datetime})';
$string['trace:deletingapprovedusers'] = 'Thực hiện xoá người dùng trong {$a->total} thành phần được phê duyệt cho ngữ cảnh {$a->contextid} ({$a->datetime}).';
$string['trace:deletingcontext'] = 'Thực hiện xoá ngữ cảnh khỏi các thành phần {$a->total} ({$a->datetime})';
$string['trace:deletinguser'] = 'Thực hiện xoá người dùng khỏi các thành phần {$a->total} ({$a->datetime})';
$string['trace:exportingapproved'] = 'Thực hiện xuất chính cho các thành phần {$a->total} ({$a->datetime})';
$string['trace:exportingrelated'] = 'Thực hiện xuất liên quan cho các thành phần {$a->total} ({$a->datetime})';
$string['trace:fetchcomponents'] = 'Đang tìm nạp dữ liệu từ các thành phần {$a->total} ({$a->datetime})';
