<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Chọn vai trò cho người đăng nhập lần đầu bằng Google (không đi qua form đăng ký).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\state;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

require_login(null, false);
if (isguestuser()) {
    redirect(new moodle_url('/login/index.php'));
}
$role = optional_param('role', '', PARAM_ALPHA);
if ($role && confirm_sesskey()) {
    \local_edtech\observer::apply_role((int) $USER->id, $role === 'teacher' ? 'teacher' : 'student');
    redirect($role === 'teacher' ? new moodle_url('/local/edtech/pending.php')
        : new moodle_url('/course/view.php', ['id' => util::courseid()]));
}
$st = state::get((int) $USER->id);
if (!empty($st->role)) {
    redirect(new moodle_url('/course/view.php', ['id' => util::courseid()]));
}

$PAGE->set_url(new moodle_url('/local/edtech/onboarding.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Chào mừng bạn');
$PAGE->set_heading('Khoá học Canva');

$card = function(string $value, string $icon, string $title, string $text) use ($OUTPUT) {
    $url = new moodle_url('/local/edtech/onboarding.php', ['role' => $value, 'sesskey' => sesskey()]);
    return html_writer::link($url, html_writer::span($icon, 'edtech-role__icon') . html_writer::tag('b', $title) . html_writer::tag('small', $text),
        ['class' => 'edtech-role', 'role' => 'button']);
};

echo $OUTPUT->header();
echo html_writer::div(
    html_writer::empty_tag('img', ['src' => util::frog_url('wave'), 'alt' => '']) .
    html_writer::tag('h2', 'Chào ' . s($USER->firstname) . '! Bạn tham gia với vai trò nào?') .
    html_writer::tag('p', 'Chọn một lần, sau này ban quản trị có thể đổi giúp bạn.', ['class' => 'edtech-muted']) .
    html_writer::div(
        $card('student', '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>', 'Học viên', 'Gửi đơn vào khoá, học khi được duyệt.') .
        $card('teacher', '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>', 'Giáo viên', 'Gửi yêu cầu, ban quản trị duyệt rồi mới dạy được.'),
        'edtech-roles'),
    'edtech-center');
echo $OUTPUT->footer();
