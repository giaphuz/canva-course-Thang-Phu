<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Trang cá nhân và thành tích: chuỗi, sao, thẻ bảo vệ, lịch học, huy hiệu, chứng nhận, hạng.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\assistant;
use local_edtech\local\leaderboard;
use local_edtech\local\srs;
use local_edtech\local\state;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/badgeslib.php');
require_once($CFG->libdir . '/completionlib.php');

require_login();
$userid = optional_param('id', $USER->id, PARAM_INT);
$courseid = util::courseid();
$course = get_course($courseid);
$coursecontext = context_course::instance($courseid);
if ($userid != $USER->id) {
    require_capability('local/edtech:viewallboards', $coursecontext);
}
$user = core_user::get_user($userid, '*', MUST_EXIST);

$PAGE->set_url(new moodle_url('/local/edtech/profile.php', ['id' => $userid]));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Trang cá nhân · ' . fullname($user));
$PAGE->set_heading('Trang cá nhân và thành tích');

$st = state::get($userid);
$sum = state::summary($st);
$rank = $st->path ? leaderboard::rank_of($userid, $st->path, $courseid) : 0;
// Cùng cách tính với trang Tổng quan (số hoạt động đã xong / số hoạt động có theo dõi), để hai trang không lệch nhau.
$progress = assistant::hero($course, $user)['percent'];

// Vai trò hiện trên hồ sơ.
if (is_siteadmin($userid)) {
    $rolelabel = 'Quản trị viên';
} else if (has_capability('moodle/course:update', $coursecontext, $userid)) {
    $rolelabel = 'Giáo viên';
} else if ($st->role === 'teacher' && $st->rolestatus === 'pending') {
    $rolelabel = 'Giáo viên (chờ duyệt)';
} else {
    $rolelabel = 'Học viên';
}

// Huy hiệu của khoá: đã nhận có màu, chưa nhận để xám.
$issued = $DB->get_records_sql_menu('SELECT badgeid, dateissued FROM {badge_issued} WHERE userid = ?', [$userid]);
$badges = [];
foreach ($DB->get_records_select('badge', 'courseid = ? AND status IN (1, 3)', [$courseid], 'name ASC') as $b) {
    $badges[] = [
        'name' => format_string($b->name),
        'image' => moodle_url::make_pluginfile_url($coursecontext->id, 'badges', 'badgeimage', $b->id, '/', 'f1', false)->out(false),
        'earned' => isset($issued[$b->id]),
        'date' => isset($issued[$b->id]) ? userdate($issued[$b->id], get_string('strftimedatefullshort', 'langconfig')) : 'Chưa nhận',
    ];
}
usort($badges, fn($a, $b) => (int) $b['earned'] <=> (int) $a['earned']);

// Chứng nhận đã cấp.
$certs = [];
if ($DB->get_manager()->table_exists('customcert_issues')) {
    $sql = "SELECT ci.id, ci.code, ci.timecreated, c.name, cm.id AS cmid
              FROM {customcert_issues} ci
              JOIN {customcert} c ON c.id = ci.customcertid
              JOIN {modules} m ON m.name = 'customcert'
              JOIN {course_modules} cm ON cm.instance = c.id AND cm.module = m.id
             WHERE ci.userid = ? AND c.course = ?";
    foreach ($DB->get_records_sql($sql, [$userid, $courseid]) as $c) {
        $certs[] = ['name' => format_string($c->name), 'code' => $c->code,
            'date' => userdate($c->timecreated, get_string('strftimedatefullshort', 'langconfig')),
            'url' => (new moodle_url('/mod/customcert/view.php', ['id' => $c->cmid, 'downloadown' => 1]))->out(false)];
    }
}

// Cấp độ (Level Up XP) nếu có.
$level = null;
if ($DB->get_manager()->table_exists('block_xp')) {
    $xp = $DB->get_record('block_xp', ['courseid' => $courseid, 'userid' => $userid]);
    if ($xp) {
        $level = ['lvl' => (int) $xp->lvl, 'xp' => (int) $xp->xp];
    }
}

$data = [
    'avatar' => $OUTPUT->user_picture($user, ['size' => 192, 'link' => false]),
    'name' => fullname($user),
    'email' => $userid == $USER->id ? $user->email : '',
    'since' => userdate($user->timecreated, get_string('strftimedatefullshort', 'langconfig')),
    'pathlabel' => $sum['pathlabel'],
    'frog' => util::frog_url($sum['streak'] >= 3 ? 'cheer' : 'wave'),
    'editurl' => (new moodle_url('/local/edtech/edituser.php', ['id' => $userid]))->out(false),
    'isme' => $userid == $USER->id,
    'summary' => $sum,
    'progress' => $progress === null ? 0 : (int) round($progress),
    'rank' => $rank,
    'hasrank' => $rank > 0,
    'totalminutes' => state::total_minutes($userid),
    'reviewurl' => (new moodle_url('/local/edtech/review.php'))->out(false),
    'cards' => srs::total($userid),
    'due' => srs::due_count($userid),
    'calendar' => state::calendar($userid, 12),
    'badges' => $badges,
    'hasbadges' => !empty($badges),
    'earnedbadges' => count(array_filter($badges, fn($b) => $b['earned'])),
    'certs' => $certs,
    'hascerts' => !empty($certs),
    'level' => $level,
    'haslevel' => $level !== null,
    'rolelabel' => $rolelabel,
    'courseurl' => (new moodle_url('/course/view.php', ['id' => $courseid]))->out(false),
    'logouturl' => (new moodle_url('/login/logout.php', ['sesskey' => sesskey()]))->out(false),
    'boardurl' => (new moodle_url('/local/edtech/leaderboard.php'))->out(false),
    // Nút "Xoá tài khoản của tôi": chỉ chủ tài khoản thấy, không hiện với quản trị viên.
    'candelete' => $userid == $USER->id && !is_siteadmin(),
    'deleteurl' => (new moodle_url('/local/edtech/deleteaccount.php'))->out(false),
    'deletedays' => \local_edtech\task\approve_delete_requests::delay_days(),
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_edtech/profile', $data);
echo $OUTPUT->footer();
