<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Mục Quiz: gom các bài kiểm tra nhanh của khoá, có trạng thái và điểm. Khác mục Ôn tập (hỏi lại câu đã làm).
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

$PAGE->set_url(new moodle_url('/local/edtech/quizzes.php'));
$PAGE->set_pagelayout('incourse');
$PAGE->set_title('Quiz');
$PAGE->set_heading(format_string($course->fullname));

$modinfo = get_fast_modinfo($course, $USER->id);
$grades = $DB->get_records_menu('quiz_grades', ['userid' => $USER->id], '', 'quiz, grade');
$finished = $DB->get_records_sql_menu(
    "SELECT quiz, COUNT(1) FROM {quiz_attempts} WHERE userid = ? AND state = 'finished' GROUP BY quiz", [$USER->id]);
$running = $DB->get_records_sql_menu(
    "SELECT quiz, COUNT(1) FROM {quiz_attempts} WHERE userid = ? AND state = 'inprogress' GROUP BY quiz", [$USER->id]);

$rows = [];
$done = 0;
$quizcms = $modinfo->get_instances_of('quiz');
usort($quizcms, fn($a, $b) => strnatcmp($a->name, $b->name));
foreach ($quizcms as $cm) {
    if ($cm->deletioninprogress || !$cm->is_visible_on_course_page()) {
        continue;
    }
    $quiz = $DB->get_record('quiz', ['id' => $cm->instance], 'id, grade');
    $locked = !$cm->uservisible;
    $tries = (int) ($finished[$cm->instance] ?? 0);
    $state = 'new';
    if ($locked) {
        $state = 'lock';
    } else if ($tries > 0) {
        $state = 'done';
        $done++;
    } else if (!empty($running[$cm->instance])) {
        $state = 'run';
    }
    $section = $modinfo->get_section_info($cm->sectionnum);
    $score = '';
    if ($state === 'done' && isset($grades[$cm->instance]) && $quiz && (float) $quiz->grade > 0) {
        $score = format_float((float) $grades[$cm->instance], 1, true, true) . '<small>/' . format_float((float) $quiz->grade, 0) . '</small>';
    }
    $rows[] = [
        'name' => format_string($cm->name),
        'where' => $section ? format_string(get_section_name($course, $section)) : '',
        'url' => $locked ? '' : $cm->url->out(false),
        'state' => $state,
        'score' => $score,
        'tries' => $tries,
    ];
}

$tags = ['new' => 'Chưa làm', 'run' => 'Đang làm', 'done' => 'Đã làm', 'lock' => 'Chưa mở'];
$icon = fn(string $n) => '<svg class="ea-i" aria-hidden="true"><use href="#edt-i-' . $n . '"/></svg>';

echo $OUTPUT->header();
echo html_writer::start_div('edtech-page ea-quizpage');
echo html_writer::tag('h2', 'Quiz');
echo html_writer::tag('p', $rows
    ? 'Các bài kiểm tra nhanh của khoá: ' . $done . '/' . count($rows) . ' bài đã làm. Câu bạn làm ở đây sẽ được hỏi lại trong mục Ôn tập.'
    : 'Khoá chưa có bài kiểm tra nào.', ['class' => 'edtech-muted']);

echo html_writer::start_div('ea-quiz');
foreach ($rows as $r) {
    $tone = $r['state'] === 'done' ? 'green' : ($r['state'] === 'lock' ? 'blue' : 'pink');
    $tile = '<span class="ea-tile ea-tone-' . $tone . '">' . $icon($r['state'] === 'lock' ? 'lock' : ($r['state'] === 'done' ? 'check' : 'list-checks')) . '</span>';
    $txt = '<span class="ea-quiz__txt"><small>' . s($r['where']) . '</small><strong>' . s($r['name']) . '</strong></span>';
    $score = '<span class="ea-quiz__score">' . $r['score'] . '</span>';
    $tag = '<span class="ea-quiz__tag' . ($r['state'] === 'done' ? ' is-done' : '') . ($r['state'] === 'lock' ? ' is-lock' : '') . '">' . $tags[$r['state']] . '</span>';
    $inner = $tile . $txt . $score . $tag;
    echo $r['url'] === ''
        ? html_writer::div($inner, 'ea-quiz__row is-locked')
        : html_writer::link($r['url'], $inner, ['class' => 'ea-quiz__row']);
}
echo html_writer::end_div();
echo html_writer::end_div();
echo $OUTPUT->footer();
