<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Hiệu suất học: số liệu tóm tắt và biểu đồ của một học viên trong khoá.
 *
 * Biểu đồ dùng thư viện biểu đồ có sẵn của Moodle (core\chart_*, vẽ bằng Chart.js), không nhúng thư viện ngoài.
 * Dữ liệu: thời gian học theo ngày (local_edtech_day), hoàn thành hoạt động và điểm (Moodle), sao (local_edtech_stars),
 * thẻ ôn tập (local_edtech_srs).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use core\chart_bar;
use core\chart_line;
use core\chart_pie;
use core\chart_series;
use local_edtech\local\assistant;
use local_edtech\local\state;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->libdir . '/gradelib.php');

$courseid = util::courseid();
$course = get_course($courseid);
require_login($course);
$context = context_course::instance($courseid);
$userid = optional_param('id', $USER->id, PARAM_INT);
if ($userid != $USER->id) {
    require_capability('local/edtech:viewallboards', $context);
}
$user = core_user::get_user($userid, '*', MUST_EXIST);

$PAGE->set_url(new moodle_url('/local/edtech/hieusuat.php', $userid != $USER->id ? ['id' => $userid] : []));
$PAGE->set_pagelayout('incourse');
$PAGE->set_title('Hiệu suất học · ' . fullname($user));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->navbar->add('Hiệu suất học');

$teal = '#00C4CC';
$violet = '#5A32FA';
$gray = '#CFD6DE';
$flame = '#FF9600';

// ---------------------------------------------------------------------------------------------- Số liệu
$st = state::get($userid);
$sum = state::summary($st);
$hero = assistant::hero($course, $user);

// Thời gian học 14 ngày gần nhất (phút).
$days = [];
$labels = [];
for ($i = 13; $i >= 0; $i--) {
    $t = strtotime("-{$i} days", time());
    $days[(int) date('Ymd', $t)] = 0;
    $labels[] = userdate($t, '%d/%m');
}
[$insql, $inparams] = $DB->get_in_or_equal(array_keys($days));
foreach ($DB->get_records_select('local_edtech_day', "userid = ? AND day $insql", array_merge([$userid], $inparams), '',
        'day, seconds') as $d) {
    $days[(int) $d->day] = (int) round($d->seconds / 60);
}
$minutes = array_values($days);
$week = array_sum(array_slice($minutes, 7));
$lastweek = array_sum(array_slice($minutes, 0, 7));
$activedays = count(array_filter(array_slice($minutes, 7)));

// Điểm kiểm tra nhanh: của bạn so với trung bình lớp (%).
$quizlabels = [];
$mine = [];
$avg = [];
$items = grade_item::fetch_all(['courseid' => $courseid, 'itemtype' => 'mod', 'itemmodule' => 'quiz']) ?: [];
uasort($items, fn($a, $b) => $a->sortorder <=> $b->sortorder);
foreach ($items as $gi) {
    $max = (float) $gi->grademax ?: 1;
    $g = $DB->get_field('grade_grades', 'finalgrade', ['itemid' => $gi->id, 'userid' => $userid]);
    $classavg = $DB->get_field_sql('SELECT AVG(finalgrade) FROM {grade_grades} WHERE itemid = ? AND finalgrade IS NOT NULL',
        [$gi->id]);
    if ($g === false || $g === null) {
        continue; // Chỉ vẽ bài bạn đã làm.
    }
    $quizlabels[] = preg_replace('/\s+·.*$/u', '', format_string($gi->itemname));
    $mine[] = (int) round(100 * $g / $max);
    $avg[] = $classavg !== null && $classavg !== false ? (int) round(100 * $classavg / $max) : 0;
}
$quizavg = $mine ? (int) round(array_sum($mine) / count($mine)) : null;

// Hoạt động đã hoàn thành theo loại.
$completion = new completion_info($course);
$bytype = [];
foreach (get_fast_modinfo($course, $userid)->get_cms() as $cm) {
    if (!$cm->is_visible_on_course_page() || $completion->is_enabled($cm) == COMPLETION_TRACKING_NONE) {
        continue;
    }
    $state = $completion->get_data($cm, false, $userid)->completionstate;
    if (in_array($state, [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS])) {
        $label = assistant::TYPES[$cm->modname][0] ?? get_string('modulename', $cm->modname);
        $bytype[$label] = ($bytype[$label] ?? 0) + 1;
    }
}
arsort($bytype);

// Sao tích luỹ theo tuần (8 tuần).
$weeks = [];
$weeklabels = [];
$start = strtotime('monday this week', time());
$running = (int) $DB->get_field_sql('SELECT COALESCE(SUM(amount), 0) FROM {local_edtech_stars} WHERE userid = ? AND timecreated < ?',
    [$userid, $start - 7 * 86400 * 7]);
for ($w = 7; $w >= 0; $w--) {
    $from = $start - $w * 7 * 86400;
    $running += (int) $DB->get_field_sql('SELECT COALESCE(SUM(amount), 0) FROM {local_edtech_stars}
        WHERE userid = ? AND timecreated >= ? AND timecreated < ?', [$userid, $from, $from + 7 * 86400]);
    $weeks[] = max(0, $running);
    $weeklabels[] = userdate($from, '%d/%m');
}

// Thẻ ôn tập theo mức nhớ.
$srs = ['Mới' => 0, 'Đang học' => 0, 'Đã nhớ' => 0, 'Nhớ lâu' => 0];
foreach ($DB->get_records('local_edtech_srs', ['userid' => $userid], '', 'id, reps, ivl') as $c) {
    if ((int) $c->reps === 0) {
        $srs['Mới']++;
    } else if ($c->ivl < 1440) {
        $srs['Đang học']++;
    } else if ($c->ivl < 21 * 1440) {
        $srs['Đã nhớ']++;
    } else {
        $srs['Nhớ lâu']++;
    }
}

// ---------------------------------------------------------------------------------------------- Biểu đồ
// Cài đặt chung cho Chart.js: phải nạp TRƯỚC khi vẽ biểu đồ (render_chart thêm mã vẽ vào trang).
// Chữ trên biểu đồ theo chế độ sáng / tối (Chart.js mặc định chữ xám #666, khó đọc trên nền tối).
$PAGE->requires->js_amd_inline("require(['core/chartjs'], function(Chart) {
    var dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    Chart.defaults.color = dark ? '#d0cfe8' : '#4b4b4b';
    Chart.defaults.borderColor = dark ? 'rgba(255,255,255,.08)' : 'rgba(0,0,0,.06)';
    Chart.defaults.font.family = 'Nunito, system-ui, sans-serif';
    Chart.defaults.font.weight = 600;
    Chart.defaults.maintainAspectRatio = false;
    Chart.defaults.plugins.legend.labels.boxWidth = 12;
});");
$render = fn($chart) => $OUTPUT->render_chart($chart, false);

// 1. Thời gian học mỗi ngày + mục tiêu.
$c1 = new chart_bar();
$s = new chart_series('Phút học', $minutes);
$s->set_color($teal);
$c1->add_series($s);
if ($sum['needminutes'] > 0) {
    $goal = new chart_series('Mục tiêu', array_fill(0, 14, $sum['needminutes']));
    $goal->set_type(chart_series::TYPE_LINE);
    $goal->set_color($flame);
    $c1->add_series($goal);
}
$c1->set_labels($labels);
$c1->get_yaxis(0, true)->set_min(0);
$c1->set_legend_options(['display' => $sum['needminutes'] > 0, 'position' => 'bottom']);

// 2. Tiến độ theo phần (cột %, trục 0–100).
$c2 = new chart_bar();
$plabels = [];
$pvalues = [];
foreach ($hero['map'] as $m) {
    $plabels[] = $m['kicker'] === 'Bắt đầu' ? 'Mở đầu' : (strpos($m['kicker'], 'Module') === 0
        ? 'M' . substr($m['kicker'], -1) : (strpos($m['title'], 'Thử thách') === 0 ? 'Thử thách' : 'Ngoài bài'));
    $pvalues[] = $m['percent'];
}
$s = new chart_series('% hoàn thành', $pvalues);
$s->set_colors(array_map(fn($v) => $v >= 100 ? '#58CC02' : $teal, $pvalues));
$c2->add_series($s);
$c2->set_labels($plabels);
$c2->get_yaxis(0, true)->set_min(0);
$c2->get_yaxis(0, true)->set_max(100);
$c2->set_legend_options(['display' => false]);

// 3. Điểm kiểm tra nhanh: bạn và trung bình lớp.
$c3 = null;
if ($mine) {
    $c3 = new chart_bar();
    $a = new chart_series('Bạn', $mine);
    $a->set_color($violet);
    $b = new chart_series('Trung bình lớp', $avg);
    $b->set_color($gray);
    $c3->add_series($a);
    $c3->add_series($b);
    $c3->set_labels($quizlabels);
    $c3->get_yaxis(0, true)->set_min(0);
    $c3->get_yaxis(0, true)->set_max(100);
    $c3->set_legend_options(['position' => 'bottom']);
}

// 4. Đã làm gì (vòng).
$c4 = null;
if ($bytype) {
    $c4 = new chart_pie();
    $c4->set_doughnut(true);
    $s = new chart_series('Hoạt động', array_values($bytype));
    $s->set_colors(array_slice(['#00C4CC', '#1CB0F6', '#5A32FA', '#FF9600', '#FFC800', '#58CC02', '#FF4B4B', '#AFAFAF'], 0,
        count($bytype)));
    $c4->add_series($s);
    $c4->set_labels(array_keys($bytype));
    $c4->set_legend_options(['position' => 'right']);
}

// 5. Sao tích luỹ.
$c5 = new chart_line();
$c5->set_smooth(true);
$s = new chart_series('Sao', $weeks);
$s->set_color('#FFC800');
$s->set_fill(true);
$c5->add_series($s);
$c5->set_labels($weeklabels);
$c5->get_yaxis(0, true)->set_min(0);
$c5->set_legend_options(['display' => false]);

// 6. Thẻ ôn tập.
$c6 = null;
if (array_sum($srs)) {
    $c6 = new chart_pie();
    $c6->set_doughnut(true);
    $s = new chart_series('Thẻ', array_values($srs));
    $s->set_colors(['#CFD6DE', '#FF9600', '#00C4CC', '#58CC02']);
    $c6->add_series($s);
    $c6->set_labels(array_keys($srs));
    $c6->set_legend_options(['position' => 'right']);
}



$trend = $lastweek > 0 ? (int) round(100 * ($week - $lastweek) / $lastweek) : null;
$data = [
    'name' => $user->firstname,
    'other' => $userid != $USER->id ? fullname($user) : '',
    'tiles' => [
        ['icon' => 'lua', 'tone' => 'flame', 'value' => $sum['streak'], 'unit' => 'ngày', 'label' => 'Chuỗi hiện tại',
            'sub' => 'Kỷ lục ' . $sum['beststreak'] . ' ngày'],
        ['icon' => 'dong-ho', 'tone' => 'teal', 'value' => $week, 'unit' => 'phút', 'label' => '7 ngày qua',
            'sub' => $trend === null ? $activedays . '/7 ngày có học' : ($trend >= 0 ? '▲ ' : '▼ ') . abs($trend) . '% so với tuần trước',
            'up' => $trend !== null && $trend >= 0, 'down' => $trend !== null && $trend < 0],
        ['icon' => 'so-tay', 'tone' => 'violet', 'value' => $hero['percent'], 'unit' => '%', 'label' => 'Tiến độ khoá',
            'sub' => $hero['done'] . '/' . $hero['total'] . ' hoạt động'],
        ['icon' => 'muc-tieu', 'tone' => 'gold', 'value' => $quizavg === null ? '–' : $quizavg, 'unit' => $quizavg === null ? '' : '%',
            'label' => 'Điểm kiểm tra TB', 'sub' => count($mine) . ' bài đã làm'],
    ],
    'charts' => array_values(array_filter([
        ['title' => 'Thời gian học 14 ngày qua', 'note' => 'Phút học mỗi ngày' . ($sum['needminutes'] ? '; đường cam là mục tiêu.' : '.'),
            'html' => $render($c1), 'wide' => true],
        ['title' => 'Tiến độ theo phần', 'note' => 'Phần xanh lá là đã xong.', 'html' => $render($c2)],
        ['title' => 'Bạn đã làm những gì', 'note' => 'Hoạt động đã hoàn thành, theo loại.',
            'html' => $c4 ? $render($c4) : '', 'empty' => !$c4, 'emptytext' => 'Hoàn thành hoạt động đầu tiên để thấy biểu đồ.'],
        ['title' => 'Điểm kiểm tra nhanh', 'note' => 'Điểm của bạn so với trung bình lớp (%).',
            'html' => $c3 ? $render($c3) : '', 'empty' => !$c3, 'emptytext' => 'Làm bài kiểm tra nhanh đầu tiên để so điểm.', 'wide' => true],
        ['title' => 'Sao tích luỹ', 'note' => 'Theo tuần, 8 tuần gần nhất.', 'html' => $render($c5)],
        ['title' => 'Thẻ ôn tập', 'note' => 'Mức nhớ các câu hỏi bạn đang ôn.',
            'html' => $c6 ? $render($c6) : '', 'empty' => !$c6, 'emptytext' => 'Câu hỏi từ bài kiểm tra nhanh sẽ vào đây để ôn.'],
    ])),
    'frog' => util::frog_url('magnifier'),
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_edtech/hieusuat', $data);
echo $OUTPUT->footer();
