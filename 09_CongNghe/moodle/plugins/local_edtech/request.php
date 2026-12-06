<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Đơn vào khoá của học viên: xem trạng thái (chờ duyệt, danh sách chờ, chưa được duyệt), sửa ghi chú / mã lớp, huỷ đơn,
 * hoặc gửi đơn mới. Học viên đã vào khoá thì chuyển thẳng vào học.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\requests;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

require_login(null, false);
if (isguestuser()) {
    redirect(new moodle_url('/local/edtech/index.php', ['auth' => 'login']));
}
$courseid = util::courseid();
$url = new moodle_url('/local/edtech/request.php');
$courseurl = new moodle_url('/course/view.php', ['id' => $courseid]);

if (data_submitted() && confirm_sesskey()) {
    if (optional_param('action', 'submit', PARAM_ALPHA) === 'cancel') {
        $ok = requests::cancel((int) $USER->id, required_param('requestid', PARAM_INT));
        redirect($url, $ok ? 'Đã huỷ đơn.' : 'Không huỷ được đơn này.', null,
            $ok ? \core\output\notification::NOTIFY_SUCCESS : \core\output\notification::NOTIFY_WARNING);
    }
    $res = requests::submit((int) $USER->id, $courseid, optional_param('source', '', PARAM_ALPHA),
        optional_param('note', '', PARAM_TEXT), true, optional_param('code', '', PARAM_TEXT));
    redirect($url, $res['message'], null, $res['ok'] ? \core\output\notification::NOTIFY_SUCCESS : \core\output\notification::NOTIFY_WARNING);
}

$state = requests::user_state((int) $USER->id, $courseid);
if ($state['state'] === 'enrolled') {
    redirect($courseurl);
}
$req = $state['request'];
$cfg = requests::config($courseid);
$window = requests::window($cfg);

$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Đơn vào khoá');
$PAGE->set_heading('Khoá học Canva');

$btn = fn($u, $label, $ghost = false) => html_writer::link($u, $label, ['class' => 'edtech-btn ' . ($ghost ? 'edtech-btn--ghost' : 'edtech-btn--primary')]);
$logout = $btn(new moodle_url('/login/logout.php', ['sesskey' => sesskey()]), 'Đăng xuất', true);
$field = function (string $label, string $input) {
    return html_writer::tag('label', html_writer::span($label) . $input, ['class' => 'edtech-field']);
};
$sourceopts = html_writer::tag('option', 'Chọn một mục', ['value' => '']);
foreach (requests::SOURCES as $k => $v) {
    $sourceopts .= html_writer::tag('option', $v, ['value' => $k] + ($req && $req->source === $k ? ['selected' => 'selected'] : []));
}
$form = function (string $submit) use ($req, $field, $sourceopts, $url): string {
    $f = html_writer::start_tag('form', ['method' => 'post', 'action' => $url->out(false), 'class' => 'edtech-deleteform']);
    $f .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
    $f .= $field('Bạn biết khoá qua đâu?', html_writer::tag('select', $sourceopts, ['name' => 'source']));
    $f .= $field('Ghi chú cho người duyệt', html_writer::empty_tag('input', ['type' => 'text', 'name' => 'note', 'maxlength' => 200,
        'value' => $req->note ?? '', 'placeholder' => 'Ví dụ: học sinh cô Lan, lớp 11A2']));
    $f .= $field('Mã lớp (nếu có)', html_writer::empty_tag('input', ['type' => 'text', 'name' => 'code', 'maxlength' => 40,
        'value' => $req->code ?? '', 'autocomplete' => 'off', 'placeholder' => 'Ví dụ: COABC']));
    $f .= html_writer::div(html_writer::tag('button', $submit, ['type' => 'submit', 'class' => 'edtech-btn edtech-btn--primary']), 'edtech-actions');
    return $f . html_writer::end_tag('form');
};

$box = [];
if (in_array($state['state'], ['pending', 'waitlist'], true)) {
    $wait = $state['state'] === 'waitlist';
    $box[] = html_writer::empty_tag('img', ['src' => util::frog_url('letter'), 'alt' => '']);
    $box[] = html_writer::tag('h2', $wait ? 'Bạn đang trong danh sách chờ' : 'Đơn của bạn đang chờ duyệt');
    $box[] = html_writer::tag('p', ($wait ? 'Khoá đã đủ chỗ, đơn của bạn sẽ được xét khi có chỗ. ' : 'Ếch Tếch đã báo cho người duyệt. ')
        . 'Được duyệt, bạn nhận thông báo và email tại <b>' . s($USER->email) . '</b> rồi vào học ngay.');
    $box[] = html_writer::tag('p', 'Có mã lớp từ thầy cô hoặc CLB? Nhập vào đây, khoá tự duyệt theo mã thì bạn vào học luôn.', ['class' => 'edtech-muted']);
    $box[] = $form('Cập nhật đơn');
    $cancel = html_writer::start_tag('form', ['method' => 'post', 'action' => $url->out(false)])
        . html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()])
        . html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'action', 'value' => 'cancel'])
        . html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'requestid', 'value' => (int) $req->id])
        . html_writer::tag('button', 'Huỷ đơn', ['type' => 'submit', 'class' => 'edtech-btn edtech-btn--danger-ghost'])
        . html_writer::end_tag('form');
    $box[] = html_writer::div($cancel . ' ' . $logout, 'edtech-actions');
} else if ($state['state'] === 'rejected') {
    $box[] = html_writer::empty_tag('img', ['src' => util::frog_url('back'), 'alt' => '']);
    $box[] = html_writer::tag('h2', 'Đơn chưa được duyệt lần này');
    $box[] = html_writer::tag('p', $req->reason !== '' ? 'Lời nhắn: ' . s($req->reason) : 'Bạn có thể gửi lại đơn kèm ghi chú hoặc mã lớp.');
    $box[] = $window === 'open' ? $form('Gửi lại đơn') : html_writer::tag('p', 'Hiện khoá chưa nhận đơn mới.', ['class' => 'edtech-muted']);
    $box[] = html_writer::div($logout, 'edtech-actions');
} else {
    $closed = ['off' => 'Khoá đang tạm đóng nhận đơn.', 'notyet' => 'Khoá chưa mở nhận đơn.', 'ended' => 'Khoá đã hết hạn nhận đơn.'];
    $box[] = html_writer::empty_tag('img', ['src' => util::frog_url('wave'), 'alt' => '']);
    $box[] = html_writer::tag('h2', 'Gửi đơn vào khoá Canva');
    $box[] = $window === 'open' ? $form('Gửi đơn') : html_writer::tag('p', $closed[$window] ?? '');
    $box[] = html_writer::div($logout, 'edtech-actions');
}

echo $OUTPUT->header();
echo html_writer::div(implode('', $box), 'edtech-center edtech-delete');
echo $OUTPUT->footer();
