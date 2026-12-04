<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Sửa lời thoại (WebVTT) của các video tương tác trong khoá.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\transcript;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

$courseid = util::courseid();
$course = get_course($courseid);
require_login($course);
$context = context_course::instance($courseid);
require_capability('local/edtech:viewallboards', $context);

$cmid = optional_param('cmid', 0, PARAM_INT);
$PAGE->set_url(new moodle_url('/local/edtech/transcripts.php', $cmid ? ['cmid' => $cmid] : []));
$PAGE->set_pagelayout('incourse');
$PAGE->set_title('Lời thoại video');
$PAGE->set_heading(format_string($course->fullname));

$modinfo = get_fast_modinfo($course);
if ($cmid) {
    $cm = $modinfo->get_cm($cmid);
    require_capability('local/edtech:edittranscript', context_module::instance($cm->id));
    if (($vtt = optional_param('vtt', null, PARAM_RAW)) !== null && confirm_sesskey()) {
        $vtt = trim(str_replace("\r\n", "\n", $vtt));
        if (!str_starts_with($vtt, 'WEBVTT')) {
            $vtt = "WEBVTT\n\n" . $vtt;
        }
        transcript::save($cm->id, $vtt);
        redirect(new moodle_url('/local/edtech/transcripts.php'), 'Đã lưu lời thoại cho ' . format_string($cm->name) . ' ('
            . count(transcript::parse($vtt)) . ' câu).');
    }
    $current = (string) $DB->get_field('local_edtech_transcript', 'vtt', ['cmid' => $cm->id]);
    echo $OUTPUT->header();
    echo $OUTPUT->heading('Lời thoại: ' . format_string($cm->name), 3);
    echo html_writer::tag('p', 'Dán nội dung file .vtt (WebVTT). Mỗi câu gồm dòng thời gian "00:00:05.000 --> 00:00:11.000" và lời thoại ngay dưới. '
        . 'Lời thoại hiện ở khung bên phải video; bấm một câu để tua tới đoạn đó.', ['class' => 'edtech-muted']);
    echo html_writer::start_tag('form', ['method' => 'post', 'action' => $PAGE->url->out(false)]);
    echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
    echo html_writer::tag('textarea', s($current), ['name' => 'vtt', 'rows' => 22, 'class' => 'form-control', 'style' => 'font-family: monospace']);
    echo html_writer::tag('button', 'Lưu lời thoại', ['type' => 'submit', 'class' => 'btn btn-primary mt-3']);
    echo ' ' . html_writer::link(new moodle_url('/local/edtech/transcripts.php'), 'Huỷ', ['class' => 'btn btn-secondary mt-3']);
    echo html_writer::end_tag('form');
    echo $OUTPUT->footer();
    exit;
}

echo $OUTPUT->header();
echo $OUTPUT->heading('Lời thoại video', 2);
$table = new html_table();
$table->head = ['Video', 'Số câu thoại', ''];
foreach ($modinfo->get_instances_of('interactivevideo') as $cm) {
    $vtt = (string) $DB->get_field('local_edtech_transcript', 'vtt', ['cmid' => $cm->id]);
    $table->data[] = [html_writer::link($cm->url, format_string($cm->name)), $vtt ? count(transcript::parse($vtt)) : 'Chưa có',
        html_writer::link(new moodle_url('/local/edtech/transcripts.php', ['cmid' => $cm->id]), 'Sửa', ['class' => 'btn btn-secondary btn-sm'])];
}
echo html_writer::table($table);
echo $OUTPUT->footer();
