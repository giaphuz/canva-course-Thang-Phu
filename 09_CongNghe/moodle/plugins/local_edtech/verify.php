<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Xác nhận Gmail: mở từ link trong thư (không cần đăng nhập), hoặc gửi lại thư (cần đăng nhập).
 *
 *   /local/edtech/verify.php?u=<id>&t=<mã>          xác nhận
 *   /local/edtech/verify.php?action=resend&sesskey=  gửi lại thư
 *   /local/edtech/verify.php                         xem trạng thái
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\util;
use local_edtech\local\verify;

// phpcs:disable moodle.Files.RequireLogin.Missing -- Link trong thư mở được cả khi chưa đăng nhập.
require_once(__DIR__ . '/../../config.php');

$userid = optional_param('u', 0, PARAM_INT);
$token = optional_param('t', '', PARAM_ALPHANUM);
$action = optional_param('action', '', PARAM_ALPHA);
$loggedin = isloggedin() && !isguestuser();
$courseurl = new moodle_url('/course/view.php', ['id' => util::courseid()]);
$back = new moodle_url(optional_param('return', '', PARAM_LOCALURL) ?: $courseurl);

$PAGE->set_url(new moodle_url('/local/edtech/verify.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout($loggedin ? 'standard' : 'login');
$PAGE->set_title('Xác nhận Gmail');
$PAGE->set_heading('Khoá học Canva');

// Gửi lại thư.
if ($action === 'resend') {
    require_login(null, false);
    require_sesskey();
    if (verify::is_verified((int) $USER->id)) {
        redirect($back, 'Gmail của bạn đã được xác nhận rồi.', null, \core\output\notification::NOTIFY_SUCCESS);
    }
    if ($wait = verify::wait((int) $USER->id)) {
        redirect($back, "Vừa gửi thư rồi. Đợi {$wait} giây nữa hãy gửi lại, và xem cả mục Spam / Quảng cáo nhé.", null,
            \core\output\notification::NOTIFY_WARNING);
    }
    $ok = verify::send(core_user::get_user($USER->id));
    redirect($back, $ok ? 'Đã gửi lại thư xác nhận tới ' . s($USER->email) . '. Mở Gmail (xem cả mục Spam) và bấm nút Xác nhận.'
        : 'Chưa gửi được thư. Thử lại sau ít phút, hoặc bấm Góp ý để báo ban tổ chức.', null,
        $ok ? \core\output\notification::NOTIFY_SUCCESS : \core\output\notification::NOTIFY_ERROR);
}

// Bấm link trong thư.
$result = null;
if ($userid && $token !== '') {
    $user = core_user::get_user($userid, '*', IGNORE_MISSING);
    $result = ($user && !$user->deleted) ? verify::confirm($userid, $token) : 'invalid';
    if ($result === '' && $loggedin && (int) $USER->id === $userid) {
        redirect($courseurl, 'Đã xác nhận Gmail! Chứng nhận và quà sẽ được gửi về ' . s($USER->email) . '.', null,
            \core\output\notification::NOTIFY_SUCCESS);
    }
} else if (!$loggedin) {
    redirect(new moodle_url('/local/edtech/index.php', ['auth' => 'login']));
}

$resend = $loggedin ? new moodle_url('/local/edtech/verify.php', ['action' => 'resend', 'sesskey' => sesskey()]) : null;
$login = new moodle_url('/local/edtech/index.php', ['auth' => 'login']);
$btn = fn($url, $label, $ghost = false) => html_writer::link($url, $label, ['class' => 'edtech-btn ' . ($ghost ? 'edtech-btn--ghost' : 'edtech-btn--primary')]);

if ($result === '') {
    $frog = 'cheer';
    $title = 'Đã xác nhận Gmail!';
    $body = 'Cảm ơn bạn. Từ giờ chứng nhận và quà top 5 sẽ được gửi về Gmail này.';
    $actions = $loggedin ? $btn($courseurl, 'Vào học tiếp') : $btn($login, 'Đăng nhập để học tiếp');
} else if ($result === 'expired' || $result === 'invalid') {
    $frog = 'letter';
    $title = $result === 'expired' ? 'Link xác nhận đã hết hạn' : 'Link xác nhận không đúng';
    $body = $result === 'expired'
        ? 'Link chỉ dùng được trong ' . verify::DAYS . ' ngày. Bấm Gửi lại thư để nhận link mới.'
        : 'Có thể bạn đã bấm link trong một thư cũ (mỗi lần gửi lại, link cũ hết dùng được). Mở thư mới nhất, hoặc gửi lại thư.';
    $actions = $loggedin ? $btn($resend, 'Gửi lại thư') . ' ' . $btn($courseurl, 'Vào học', true)
        : $btn($login, 'Đăng nhập để gửi lại thư');
} else if (verify::is_verified((int) $USER->id)) {
    $frog = 'cheer';
    $title = 'Gmail của bạn đã được xác nhận';
    $body = 'Chứng nhận và quà top 5 sẽ được gửi về <b>' . s($USER->email) . '</b>.';
    $actions = $btn($courseurl, 'Vào học');
} else {
    $frog = 'letter';
    $title = 'Kiểm tra Gmail của bạn';
    $body = 'Ếch Tếch đã gửi thư xác nhận tới <b>' . s($USER->email) . '</b>. Mở thư và bấm <b>Xác nhận Gmail</b>. '
        . 'Không thấy thư? Xem mục Spam hoặc Quảng cáo, rồi bấm Gửi lại thư.';
    $actions = $btn($resend, 'Gửi lại thư') . ' ' . $btn($courseurl, 'Vào học', true);
}

echo $OUTPUT->header();
echo html_writer::div(
    html_writer::empty_tag('img', ['src' => util::frog_url($frog), 'alt' => '']) .
    html_writer::tag('h2', $title) .
    html_writer::tag('p', $body) .
    html_writer::div($actions, 'edtech-actions'),
    'edtech-center');
echo $OUTPUT->footer();
