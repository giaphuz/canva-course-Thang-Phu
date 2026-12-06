<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Bảng xếp hạng: bảng tháng này, tháng trước (một bảng chung cho mọi lộ trình) và Bảng vàng kỷ lục chuỗi.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\leaderboard;
use local_edtech\local\points;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

$courseid = util::courseid();
$course = get_course($courseid);
require_login($course);
$view = optional_param('view', 'month', PARAM_ALPHA);
if (!in_array($view, ['month', 'prev', 'fame'], true)) {
    $view = 'month';
}

$PAGE->set_url(new moodle_url('/local/edtech/leaderboard.php', $view === 'month' ? [] : ['view' => $view]));
$PAGE->set_pagelayout('incourse');
$PAGE->set_title('Bảng xếp hạng');
$PAGE->set_heading(format_string($course->fullname));

$offset = $view === 'prev' ? -1 : 0;
$monthstart = points::month_start($offset);
$tabs = [];
foreach (['month' => 'Tháng ' . points::month_label(points::month_start()),
        'prev' => 'Tháng ' . points::month_label(points::month_start(-1)), 'fame' => 'Bảng vàng'] as $key => $label) {
    $tabs[] = ['label' => $label, 'active' => $key === $view,
        'url' => (new moodle_url('/local/edtech/leaderboard.php', $key === 'month' ? [] : ['view' => $key]))->out(false)];
}

$data = [
    'title' => 'Bảng xếp hạng',
    'tabs' => $tabs,
    'isfame' => $view === 'fame',
    'isprev' => $view === 'prev',
    'monthlabel' => points::month_label($monthstart),
    'pts' => ['day' => points::value('day'), 'star' => points::value('star') * util::stars_per_correct(),
        'lesson' => points::value('lesson'), 'module' => points::value('module'), 'course' => points::value('course'),
        'best' => points::value('best'), 'retry' => points::value('retry'), 'freemin' => util::setting('freeminutes', 5), 'improvedmin' => util::setting('improvedmin', 50)],
    'podium' => [],
    'rest' => [],
    'fame' => [],
    'me' => null,
];

$picture = fn($row, $size) => $OUTPUT->user_picture($row, ['size' => $size, 'link' => false, 'alttext' => false,
    'class' => 'edt-lbp__pic']);

if ($view === 'fame') {
    foreach (leaderboard::hall_of_fame(10, $courseid) as $row) {
        $data['fame'][] = ['rank' => (int) $row->rank, 'name' => fullname($row), 'pic' => $picture($row, 64),
            'best' => (int) $row->beststreak, 'streak' => (int) $row->streak, 'isme' => (int) $row->id === (int) $USER->id,
            'place' => ['1' => 'gold', '2' => 'silver', '3' => 'bronze'][(string) $row->rank] ?? ''];
    }
    $data['fameempty'] = empty($data['fame']);
} else {
    $rows = leaderboard::month($offset, $courseid);
    $data['empty'] = !$rows;
    foreach ($rows as $row) {
        $isme = (int) $row->id === (int) $USER->id;
        $item = [
            'rank' => (int) $row->rank,
            'name' => fullname($row),
            'pic' => $picture($row, 100),
            'points' => (int) $row->pts,
            'streak' => (int) $row->streak,
            'path' => $row->path ? util::paths()[$row->path]['short'] ?? '' : '',
            'isme' => $isme,
            'place' => ['1' => 'gold', '2' => 'silver', '3' => 'bronze'][(string) $row->rank] ?? '',
        ];
        if ($isme) {
            $data['me'] = ['rank' => $item['rank'], 'points' => $item['points'], 'total' => count($rows),
                'top' => $item['rank'] <= 5];
        }
        if ($row->rank <= 3) {
            $data['podium'][] = $item;
        } else {
            $data['rest'][] = $item;
        }
    }
    // Bục: hạng 2 bên trái, hạng 1 ở giữa, hạng 3 bên phải.
    usort($data['podium'], fn($a, $b) => [2 => 0, 1 => 1, 3 => 2][$a['rank']] <=> [2 => 0, 1 => 1, 3 => 2][$b['rank']]);
    if (!$data['isprev'] && util::is_student((int) $USER->id, $courseid)) {
        $b = points::breakdown((int) $USER->id, $monthstart, points::month_start(1));
        $data['mine'] = ['day' => $b['day'], 'star' => $b['star'], 'lesson' => $b['lesson']];
        if (!$data['me']) {
            $data['nome'] = true;
        }
    }
}
$data['haspodium'] = !empty($data['podium']);
$data['hasrest'] = !empty($data['rest']);
$data['hasme'] = $data['me'] !== null;

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_edtech/leaderboard_page', $data);
echo $OUTPUT->footer();
