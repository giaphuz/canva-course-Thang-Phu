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
require_once(__DIR__ . '/manage_lib.php');

[$course, $context] = edt_manage_setup('/local/edtech/feedbacks.php', 'Hộp thư góp ý');
require_capability('local/edtech:manage', context_system::instance());

$done = optional_param('done', 0, PARAM_INT);
if ($done && confirm_sesskey()) {
    $DB->set_field('local_edtech_feedback', 'status', 'done', ['id' => $done]);
    redirect($PAGE->url);
}

echo $OUTPUT->header();
$rows = $DB->get_records('local_edtech_feedback', null, 'status ASC, timecreated DESC', '*', 0, 200);
$new = count(array_filter($rows, fn($r) => $r->status === 'new'));
echo edt_manage_head('Hộp thư góp ý', $new . ' thư mới. Thư mới nằm trên cùng; bấm "Đã xử lý" khi xong.');
$labels = ['gopy' => ['Góp ý', ''], 'trogiup' => ['Cần trợ giúp', 'warn'], 'baoloi' => ['Báo lỗi', 'bad']];
if (!$rows) {
    echo '<p class="mg__empty">Chưa có thư nào.</p>';
}
foreach ($rows as $r) {
    $who = 'Khách' . ($r->email ? ' · ' . s($r->email) : '');
    if ($r->userid && ($u = core_user::get_user($r->userid))) {
        $who = s(fullname($u)) . ' · ' . s($u->email);
    }
    [$lab, $cls] = $labels[$r->kind] ?? [s($r->kind), ''];
    echo '<div class="mg__card" style="' . ($r->status === 'new' ? 'border-color:#3a55bd' : 'opacity:.7') . '">'
        . '<span class="mg__chip ' . $cls . '">' . s($lab) . '</span> <small>' . userdate($r->timecreated, '%d/%m/%Y %H:%M') . ' · ' . $who . '</small>'
        . '<p style="margin:8px 0">' . nl2br(s($r->message)) . '</p>';
    if ($r->pageurl) {
        echo '<a class="mg__b" href="' . s($r->pageurl) . '">Mở trang đó</a> ';
    }
    echo $r->status === 'new'
        ? '<a class="mg__b pri" href="' . s((new moodle_url($PAGE->url, ['done' => $r->id, 'sesskey' => sesskey()]))->out(false)) . '">Đã xử lý</a>'
        : '<span class="mg__chip ok">Đã xử lý</span>';
    echo '</div>';
}
echo '</div>';
echo $OUTPUT->footer();
