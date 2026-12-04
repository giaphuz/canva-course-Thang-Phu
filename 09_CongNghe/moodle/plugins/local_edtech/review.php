<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Ôn tập: các câu hỏi đã làm, hỏi lại đúng lúc sắp quên (kiểu Anki).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

$courseid = util::courseid();
$course = get_course($courseid);
require_login($course);
$isstudent = util::is_student((int) $USER->id);

$PAGE->set_url(new moodle_url('/local/edtech/review.php'));
$PAGE->set_pagelayout('incourse');
$PAGE->set_title('Ôn tập');
$PAGE->set_heading(format_string($course->fullname));

echo $OUTPUT->header();
echo html_writer::start_div('edtech-page edtech-reviewpage');
echo $OUTPUT->heading('Ôn tập', 2);

if (!$isstudent) {
    echo html_writer::div('Mục Ôn tập dành cho học viên: mỗi câu hỏi học viên đã làm sẽ được hỏi lại đúng lúc sắp quên.', 'edtech-section edtech-muted');
} else {
    $initial = \local_edtech\external\srs_next::payload((int) $USER->id);
    echo html_writer::tag('p', 'Câu hỏi bạn đã làm trong bài kiểm tra nhanh và trong video sẽ hỏi lại đúng lúc sắp quên. '
        . 'Chọn độ khó sau mỗi câu để ếch hẹn lần ôn tiếp theo. Ôn tập không cộng sao.', ['class' => 'edtech-muted']);
    echo '<section class="edtech-card edtech-review" data-region="edtech-review" data-initial="' . s(json_encode($initial, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP))
        . '" aria-labelledby="edtech-review-title">'
        . '<header class="edtech-card__head"><h3 id="edtech-review-title">Câu cần ôn</h3>'
        . '<span class="edtech-chip" data-region="edtech-due">' . (int) $initial['due'] . ' câu đến hạn</span></header>'
        . '<div class="edtech-review__body" data-region="edtech-review-body"><p class="edtech-muted">Đang tải câu hỏi…</p></div>'
        . '<p class="edtech-note">Rất khó nhắc lại sau 10 phút, Rất dễ sau 2 tuần. Câu càng dễ thì càng lâu mới hỏi lại.</p>'
        . '</section>';
}

echo html_writer::end_div();
echo $OUTPUT->footer();
