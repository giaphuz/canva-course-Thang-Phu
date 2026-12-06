<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addcomment'] = 'Thêm nhận xét';
$string['close'] = 'Đóng';
$string['comment'] = 'Bình luận';
$string['comment_added'] = 'Người dùng có ID \'{$a->userid}\' đã thêm nhận xét có ID \'{$a->objectid}\'
vào \'{$a->component}\' cho câu hỏi có ID \'{$a->itemid}\'.';
$string['comment_removed'] = 'Người dùng có ID \'{$a->userid}\' đã xoá nhận xét có ID \'{$a->objectid}\'
khỏi \'{$a->component}\' cho câu hỏi có ID \'{$a->itemid}\'.';
$string['commentdisabled'] = 'Bình luận hiện đang bị vô hiệu hoá trên trang web này. Vui lòng liên hệ với quản trị viên trang web của bạn.';
$string['commentheader'] = 'Nhận xét câu hỏi';
$string['commentplural'] = 'Bình luận';
$string['pluginname'] = 'Nhận xét câu hỏi';
$string['privacy:metadata:core_comment'] = 'Plugin ngân hàng câu hỏi bình luận câu hỏi cho phép người dùng bình luận về các câu hỏi.';
