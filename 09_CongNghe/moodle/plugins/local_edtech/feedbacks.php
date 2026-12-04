<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Hộp thư góp ý (gửi từ nút "Góp ý" ở góc màn hình).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('local_edtech_feedbacks');
require_capability('local/edtech:manage', context_system::instance());

$done = optional_param('done', 0, PARAM_INT);
if ($done && confirm_sesskey()) {
    $DB->set_field('local_edtech_feedback', 'status', 'done', ['id' => $done]);
    redirect($PAGE->url);
}

echo $OUTPUT->header();
echo $OUTPUT->heading('Hộp thư góp ý');
$labels = ['gopy' => '💬 Góp ý', 'trogiup' => '🆘 Cần trợ giúp', 'baoloi' => '🐞 Báo lỗi'];
$rows = $DB->get_records('local_edtech_feedback', null, 'status ASC, timecreated DESC', '*', 0, 200);
if (!$rows) {
    echo $OUTPUT->notification('Chưa có thư nào.', 'info');
} else {
    $table = new html_table();
    $table->head = ['Thời gian', 'Loại', 'Người gửi', 'Nội dung', 'Trang', ''];
    foreach ($rows as $r) {
        $who = 'Khách' . ($r->email ? ' · ' . s($r->email) : '');
        if ($r->userid && ($u = core_user::get_user($r->userid))) {
            $who = html_writer::link(new moodle_url('/user/profile.php', ['id' => $u->id]), fullname($u)) . ' · ' . s($u->email);
        }
        $action = $r->status === 'new'
            ? $OUTPUT->single_button(new moodle_url($PAGE->url, ['done' => $r->id]), 'Đánh dấu đã xử lý', 'post')
            : '✅ Đã xử lý';
        $table->data[] = [userdate($r->timecreated, get_string('strftimedatetimeshort', 'langconfig')), $labels[$r->kind] ?? s($r->kind),
            $who, nl2br(s($r->message)), $r->pageurl ? html_writer::link($r->pageurl, 'Mở trang') : '', $action];
    }
    echo html_writer::table($table);
}
echo $OUTPUT->footer();
