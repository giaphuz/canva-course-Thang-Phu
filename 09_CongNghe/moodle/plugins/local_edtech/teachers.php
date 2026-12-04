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
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('local_edtech_teachers');
$context = context_system::instance();
require_capability('local/edtech:manage', $context);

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
echo $OUTPUT->heading('Duyệt giáo viên');
echo html_writer::tag('p', 'Người đăng ký chọn vai trò "Giáo viên" sẽ chờ ở đây. Duyệt: ghi danh làm giáo viên (có quyền sửa khoá). '
    . 'Từ chối: ghi danh làm học viên. Người dùng nhận thông báo và email.', ['class' => 'edtech-muted']);

$userfields = \core_user\fields::for_userpic()->get_sql('u', false, '', '', false)->selects;
$rows = $DB->get_records_sql("SELECT s.id AS sid, s.rolestatus, s.timecreated AS requested, $userfields
                                FROM {local_edtech_state} s JOIN {user} u ON u.id = s.userid
                               WHERE s.role = 'teacher' OR s.rolestatus = 'rejected'
                            ORDER BY CASE s.rolestatus WHEN 'pending' THEN 0 ELSE 1 END, s.timecreated DESC");
if (!$rows) {
    echo $OUTPUT->notification('Chưa có yêu cầu nào.', 'info');
} else {
    $table = new html_table();
    $table->head = ['Người đăng ký', 'Email', 'Ngày gửi', 'Trạng thái', ''];
    $labels = ['pending' => '⏳ Chờ duyệt', 'approved' => '✅ Đã duyệt', 'rejected' => '↩️ Chuyển thành học viên'];
    foreach ($rows as $r) {
        $buttons = '';
        if ($r->rolestatus === 'pending') {
            foreach (['approve' => 'Duyệt', 'reject' => 'Từ chối'] as $act => $label) {
                $buttons .= $OUTPUT->single_button(new moodle_url($PAGE->url, ['action' => $act, 'userid' => $r->id]), $label,
                    'post', ['primary' => $act === 'approve']);
            }
        }
        $table->data[] = [$OUTPUT->user_picture($r, ['size' => 35]) . ' ' . fullname($r), s($r->email),
            userdate($r->requested), $labels[$r->rolestatus] ?? s($r->rolestatus), $buttons];
    }
    echo html_writer::table($table);
}
echo $OUTPUT->footer();
