<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Duyệt người đăng ký làm giáo viên.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\state;

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');

[$course, $context] = edt_manage_setup('/local/edtech/teachers.php', 'Duyệt giáo viên');
require_capability('local/edtech:manage', context_system::instance());

$action = optional_param('action', '', PARAM_ALPHA);
$userid = optional_param('userid', 0, PARAM_INT);
if ($action && $userid && confirm_sesskey()) {
    $st = state::get($userid);
    $user = core_user::get_user($userid, '*', MUST_EXIST);
    if ($action === 'approve') {
        $st->role = 'teacher';
        $st->rolestatus = 'approved';
        state::save($st);
        \local_edtech\observer::enrol($userid, 'teacher');
        $text = 'Yêu cầu làm giáo viên của bạn đã được duyệt. Bạn đã có quyền giáo viên trong khoá Canva.';
    } else {
        $st->role = 'student';
        $st->rolestatus = 'rejected';
        state::save($st);
        \local_edtech\observer::enrol($userid, 'student');
        $text = 'Yêu cầu làm giáo viên chưa được duyệt lần này. Bạn đã được ghi danh vào khoá với vai trò học viên.';
    }
    $url = new moodle_url('/course/view.php', ['id' => \local_edtech\local\util::courseid()]);
    $message = new \core\message\message();
    $message->component = 'local_edtech';
    $message->name = 'teacherdecision';
    $message->userfrom = core_user::get_noreply_user();
    $message->userto = $user;
    $message->subject = 'Kết quả duyệt vai trò giáo viên';
    $message->fullmessage = $text . ' ' . $url->out(false);
    $message->fullmessageformat = FORMAT_PLAIN;
    $message->fullmessagehtml = '<p>' . s($text) . '</p><p><a href="' . $url->out() . '">Vào khoá học</a></p>';
    $message->smallmessage = $text;
    $message->notification = 1;
    $message->contexturl = $url->out(false);
    $message->contexturlname = 'Khoá học Canva';
    message_send($message);
    redirect($PAGE->url, $action === 'approve' ? 'Đã duyệt ' . fullname($user) . ' làm giáo viên.' : 'Đã chuyển ' . fullname($user) . ' thành học viên.');
}

echo $OUTPUT->header();
echo edt_manage_head('Duyệt giáo viên', 'Người đăng ký chọn vai trò "Giáo viên" chờ ở đây. <b>Duyệt</b>: ghi danh làm giáo viên (có quyền sửa khoá). <b>Từ chối</b>: ghi danh làm học viên. Họ nhận thông báo và email.');

$rows = $DB->get_records_sql("SELECT s.id AS sid, s.rolestatus, s.timecreated AS requested, u.id, u.firstname, u.lastname, u.firstnamephonetic, u.lastnamephonetic,
                                     u.middlename, u.alternatename, u.email, u.picture, u.imagealt
                                FROM {local_edtech_state} s JOIN {user} u ON u.id = s.userid
                               WHERE s.role = 'teacher' OR s.rolestatus = 'rejected'
                            ORDER BY CASE s.rolestatus WHEN 'pending' THEN 0 ELSE 1 END, s.timecreated DESC");
$labels = ['pending' => ['Chờ duyệt', 'warn'], 'approved' => ['Đã duyệt', 'ok'], 'rejected' => ['Đã chuyển thành học viên', '']];
if (!$rows) {
    echo '<p class="mg__empty">Chưa có yêu cầu nào.</p>';
}
echo '<div class="mg__list">';
foreach ($rows as $r) {
    $pic = new user_picture($r);
    $pic->size = 100;
    [$lab, $cls] = $labels[$r->rolestatus] ?? [$r->rolestatus, ''];
    echo '<div class="mg__row mg__row--t"><img src="' . s($pic->get_url($PAGE)->out(false)) . '" alt="" width="44" height="44">'
        . '<span class="mg__who"><strong>' . s(fullname($r)) . '</strong><small>' . s($r->email) . '</small></span>'
        . '<span class="mg__last">' . userdate($r->requested, '%d/%m/%Y') . '</span>'
        . '<span><span class="mg__chip ' . $cls . '">' . s($lab) . '</span></span><span>';
    if ($r->rolestatus === 'pending') {
        foreach (['approve' => ['Duyệt', 'pri'], 'reject' => ['Từ chối', 'dan']] as $act => [$label, $c]) {
            echo '<a class="mg__b ' . $c . '" href="' . s((new moodle_url($PAGE->url, ['action' => $act, 'userid' => $r->id, 'sesskey' => sesskey()]))->out(false)) . '">' . $label . '</a> ';
        }
    }
    echo '</span></div>';
}
echo '</div></div>';
echo $OUTPUT->footer();
