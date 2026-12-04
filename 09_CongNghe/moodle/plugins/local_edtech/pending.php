<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Trang chờ duyệt cho người đăng ký làm giáo viên.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\state;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

require_login(null, false);
$st = state::get((int) $USER->id);
if (!($st->role === 'teacher' && $st->rolestatus === 'pending')) {
    redirect(new moodle_url('/course/view.php', ['id' => util::courseid()]));
}

$PAGE->set_url(new moodle_url('/local/edtech/pending.php'));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Đang chờ duyệt');
$PAGE->set_heading('Khoá học Canva');

echo $OUTPUT->header();
echo html_writer::div(
    html_writer::empty_tag('img', ['src' => util::frog_url('letter'), 'alt' => '']) .
    html_writer::tag('h2', 'Yêu cầu làm giáo viên đang chờ duyệt') .
    html_writer::tag('p', 'Ếch Tếch đã báo cho ban quản trị. Khi được duyệt, bạn nhận thông báo và email tại <b>' . s($USER->email) . '</b>, '
        . 'sau đó vào khoá với quyền giáo viên.') .
    html_writer::tag('p', 'Có câu hỏi? Bấm nút <b>Góp ý</b> ở góc dưới bên phải.', ['class' => 'edtech-muted']) .
    html_writer::link(new moodle_url('/login/logout.php', ['sesskey' => sesskey()]), 'Đăng xuất', ['class' => 'edtech-btn edtech-btn--ghost']),
    'edtech-center');
echo $OUTPUT->footer();
