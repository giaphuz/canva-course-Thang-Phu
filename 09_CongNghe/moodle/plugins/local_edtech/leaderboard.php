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

// Dữ liệu cho giao diện: bục vinh danh top 3 + danh sách từ hạng 4.
$data = [
    'title' => 'Bảng xếp hạng',
    'pathlabel' => $path ? util::path_label($path) : '',
    'tabs' => [],
    'nopath' => !$path,
    'choiceurl' => '',
    'podium' => [],
    'rest' => [],
    'hasrest' => false,
    'empty' => false,
    'me' => null,
];
if ($canall) {
    foreach (util::paths() as $key => $def) {
        $data['tabs'][] = ['label' => $def['label'], 'active' => $key === $path,
            'url' => (new moodle_url('/local/edtech/leaderboard.php', ['path' => $key]))->out(false)];
    }
}
$data['hastabs'] = !empty($data['tabs']);
if (!$path) {
    $choice = \local_edtech\local\hub::path_choice_url($courseid);
    $data['choiceurl'] = $choice;
} else {
    $rows = leaderboard::rows($path, $courseid);
    $data['empty'] = !$rows;
    $data['count'] = count($rows);
    foreach ($rows as $row) {
        $isme = (int) $row->id === (int) $USER->id;
        $item = [
            'rank' => (int) $row->rank,
            'name' => fullname($row),
            'pic' => $OUTPUT->user_picture($row, ['size' => 100, 'link' => false, 'alttext' => false, 'class' => 'edt-lbp__pic']),
            'streak' => (int) $row->streak,
            'best' => (int) $row->beststreak,
            'freezes' => (int) $row->freezesused,
            'badges' => (int) $row->badges,
            'isme' => $isme,
            'place' => ['1' => 'gold', '2' => 'silver', '3' => 'bronze'][(string) $row->rank] ?? '',
        ];
        if ($isme) {
            $data['me'] = ['rank' => $item['rank'], 'streak' => $item['streak'], 'total' => count($rows),
                'top' => $item['rank'] <= 3];
        }
        if ($row->rank <= 3) {
            $data['podium'][] = $item;
        } else {
            $data['rest'][] = $item;
        }
    }
    // Bục: hạng 2 bên trái, hạng 1 ở giữa, hạng 3 bên phải.
    usort($data['podium'], fn($a, $b) => [2 => 0, 1 => 1, 3 => 2][$a['rank']] <=> [2 => 0, 1 => 1, 3 => 2][$b['rank']]);
    $data['hasrest'] = !empty($data['rest']);
    $data['haspodium'] = !empty($data['podium']);
}
$data['hasme'] = $data['me'] !== null;

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_edtech/leaderboard_page', $data);
echo $OUTPUT->footer();
