<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Bảng xếp hạng đầy đủ. Học viên chỉ xem bảng của lộ trình mình; giáo viên xem được cả 4 bảng.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\leaderboard;
use local_edtech\local\state;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

$courseid = util::courseid();
$course = get_course($courseid);
require_login($course);
$context = context_course::instance($courseid);
$canall = has_capability('local/edtech:viewallboards', $context);
$st = state::get((int) $USER->id);
$path = $canall ? optional_param('path', $st->path ?: '1m', PARAM_ALPHANUM) : $st->path;
if (!array_key_exists((string) $path, util::paths())) {
    $path = '';
}

$PAGE->set_url(new moodle_url('/local/edtech/leaderboard.php', $canall ? ['path' => $path] : []));
$PAGE->set_pagelayout('incourse');
$PAGE->set_title('Bảng xếp hạng');
$PAGE->set_heading(format_string($course->fullname));

echo $OUTPUT->header();
echo html_writer::start_div('edtech-page');
echo $OUTPUT->heading('Bảng xếp hạng ' . ($path ? util::path_label($path) : ''), 2);
echo html_writer::tag('p', 'Xếp theo chuỗi ngày học dài nhất. Bằng nhau thì ai dùng ít thẻ bảo vệ hơn đứng trên, rồi tới nhiều huy hiệu hơn, cuối cùng theo tên A → Z. '
    . 'Ngày 1 hằng tháng, top 5 mỗi bảng nhận thư chúc mừng và phần thưởng qua email.', ['class' => 'edtech-muted']);

if ($canall) {
    $links = [];
    foreach (util::paths() as $key => $def) {
        $links[] = html_writer::link(new moodle_url('/local/edtech/leaderboard.php', ['path' => $key]), $def['label'],
            ['class' => 'edtech-btn ' . ($key === $path ? 'edtech-btn--primary' : 'edtech-btn--ghost')]);
    }
    echo html_writer::div(implode(' ', $links), 'my-3 d-flex flex-wrap gap-2');
}

if (!$path) {
    $choice = \local_edtech\local\hub::path_choice_url($courseid);
    echo html_writer::div(html_writer::tag('p', 'Bạn chưa chọn lộ trình nên chưa có bảng xếp hạng.')
        . ($choice ? html_writer::link($choice, 'Chọn lộ trình', ['class' => 'edtech-btn edtech-btn--primary']) : ''), 'edtech-section');
} else {
    $rows = leaderboard::rows($path, $courseid);
    if (!$rows) {
        echo html_writer::div('Chưa có ai trong bảng này.', 'edtech-section edtech-muted');
    } else {
        $table = html_writer::start_tag('table', ['class' => 'edtech-table']);
        $table .= html_writer::tag('thead', html_writer::tag('tr', implode('', array_map(fn($h) => html_writer::tag('th', $h),
            ['Hạng', 'Học viên', 'Chuỗi', 'Kỷ lục', 'Thẻ đã dùng', 'Huy hiệu']))));
        $table .= html_writer::start_tag('tbody');
        foreach ($rows as $row) {
            $medal = in_array((int) $row->rank, [1, 2, 3], true)
                ? '<svg class="edtech-i edtech-i--medal edtech-i--rank' . (int) $row->rank . '" role="img" aria-label="Hạng ' . (int) $row->rank . '"><use href="#edt-i-medal"/></svg>'
                : $row->rank;
            $table .= html_writer::tag('tr',
                html_writer::tag('td', $medal) .
                html_writer::tag('td', $OUTPUT->user_picture($row, ['size' => 35, 'link' => false]) . ' ' . fullname($row)) .
                html_writer::tag('td', '<svg class="edtech-i" aria-hidden="true"><use href="#edt-i-flame"/></svg> ' . (int) $row->streak) .
                html_writer::tag('td', (int) $row->beststreak) .
                html_writer::tag('td', (int) $row->freezesused) .
                html_writer::tag('td', (int) $row->badges),
                ['class' => (int) $row->id === (int) $USER->id ? 'is-me' : '']);
        }
        $table .= html_writer::end_tag('tbody') . html_writer::end_tag('table');
        echo html_writer::div($table, 'edtech-section');
    }
}
echo html_writer::end_div();
echo $OUTPUT->footer();
