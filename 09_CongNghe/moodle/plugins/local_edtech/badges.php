<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Huy hiệu của khoá, phía học viên: đã nhận (có màu) và chưa đạt (xám, có ổ khoá), chia theo bài / module / cuối khoá.
 *
 * Trang "Các huy hiệu" gốc của Moodle (badges/view.php) là bảng tiêu chí dài, học viên dễ tưởng đó là huy hiệu mình
 * đang có. Học viên được chuyển sang trang này; giáo viên vẫn dùng trang gốc để quản lý.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

$courseid = optional_param('course', util::courseid(), PARAM_INT);
$course = get_course($courseid);
require_login($course);
$context = context_course::instance($courseid);

$PAGE->set_url(new moodle_url('/local/edtech/badges.php', ['course' => $courseid]));
$PAGE->set_pagelayout('incourse');
$PAGE->set_title('Huy hiệu · ' . format_string($course->shortname));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->navbar->add('Huy hiệu');

$issued = $DB->get_records_sql(
    'SELECT badgeid, dateissued, uniquehash FROM {badge_issued} WHERE userid = ?', [$USER->id]);

$groups = [
    'module' => ['title' => 'Huy hiệu vàng · theo module', 'hint' => 'Xong cả module', 'items' => []],
    'lesson' => ['title' => 'Sao bạc · theo bài', 'hint' => 'Xong một bài', 'items' => []],
    'final' => ['title' => 'Cuối khoá', 'hint' => 'Thử thách cuối khoá', 'items' => []],
];
$total = 0;
$earned = 0;
foreach ($DB->get_records_select('badge', 'courseid = ? AND status IN (1, 3)', [$courseid], 'id ASC') as $b) {
    $name = format_string($b->name, true, ['context' => $context]);
    if (strpos($name, 'Sao bạc') === 0) {
        $key = 'lesson';
    } else if (strpos($name, 'Huy hiệu vàng') === 0) {
        $key = 'module';
    } else {
        $key = 'final';
    }
    // Tên ngắn: bỏ phần "Sao bạc · " / "Huy hiệu vàng · " vì đã có ở tiêu đề nhóm.
    $short = preg_replace('/^(Sao bạc|Huy hiệu vàng)\s+·\s+/u', '', $name);
    // Cách đạt: câu đầu của mô tả, bỏ phần giải thích trong ngoặc.
    $how = trim(preg_replace('/\s*\(.*$/u', '', strtok(strip_tags(format_text($b->description, FORMAT_HTML)), '.')));
    $got = $issued[$b->id] ?? null;
    $total++;
    if ($got) {
        $earned++;
    }
    $groups[$key]['items'][] = [
        'name' => $short,
        'how' => $how,
        'image' => moodle_url::make_pluginfile_url($context->id, 'badges', 'badgeimage', $b->id, '/', 'f1', false)->out(false) . '?v=2',
        'earned' => (bool) $got,
        'date' => $got ? userdate($got->dateissued, get_string('strftimedatefullshort', 'langconfig')) : '',
        'url' => $got ? (new moodle_url('/badges/badge.php', ['hash' => $got->uniquehash]))->out(false) : '',
    ];
}
$out = [];
foreach ($groups as $g) {
    if ($g['items']) {
        $g['count'] = count(array_filter($g['items'], fn($i) => $i['earned']));
        $g['total'] = count($g['items']);
        $out[] = $g;
    }
}

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_edtech/badges', [
    'earned' => $earned,
    'total' => $total,
    'percent' => $total ? (int) round(100 * $earned / $total) : 0,
    'none' => $earned === 0,
    'groups' => $out,
    'frog' => util::frog_url($earned ? 'cheer' : 'magnifier'),
    'courseurl' => (new moodle_url('/course/view.php', ['id' => $courseid]))->out(false),
]);
echo $OUTPUT->footer();
