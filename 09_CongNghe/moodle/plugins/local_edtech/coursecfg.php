<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Cài đặt nhận đơn của một khoá: bật/tắt, thời gian mở - đóng, số chỗ, hiện ở mục "Các khoá của CLB".
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\requests;

require_once(__DIR__ . '/../../config.php');

$courseid = required_param('id', PARAM_INT);
$course = get_course($courseid);
require_login(null, false);
if (!requests::can_approve($courseid)) {
    throw new moodle_exception('nopermissions', 'error', '', 'cài đặt nhận đơn của khoá này');
}

$url = new moodle_url('/local/edtech/coursecfg.php', ['id' => $courseid]);
$back = new moodle_url('/local/edtech/requests.php', ['courseid' => $courseid]);
$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Cài đặt nhận đơn');
$PAGE->set_heading('Cài đặt nhận đơn');
$PAGE->add_body_class('edtech-requests-page');

/**
 * Ngày dạng yyyy-mm-dd thành dấu thời gian (đầu ngày hoặc cuối ngày, giờ của người dùng).
 *
 * @param string $date
 * @param bool $endofday
 * @return int
 */
function local_edtech_cfg_date(string $date, bool $endofday): int {
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) {
        return 0;
    }
    return make_timestamp((int) $m[1], (int) $m[2], (int) $m[3], $endofday ? 23 : 0, $endofday ? 59 : 0, $endofday ? 59 : 0);
}

if (data_submitted() && confirm_sesskey()) {
    $open = local_edtech_cfg_date(optional_param('timeopen', '', PARAM_RAW_TRIMMED), false);
    $close = local_edtech_cfg_date(optional_param('timeclose', '', PARAM_RAW_TRIMMED), true);
    if ($open && $close && $close < $open) {
        redirect($url, 'Ngày đóng phải sau ngày mở.', null, \core\output\notification::NOTIFY_ERROR);
    }
    $values = [
        'acceptrequests' => optional_param('acceptrequests', 0, PARAM_BOOL),
        'incatalog' => optional_param('incatalog', 0, PARAM_BOOL),
        'timeopen' => $open,
        'timeclose' => $close,
        'maxstudents' => max(0, optional_param('maxstudents', 0, PARAM_INT)),
    ];
    if (is_siteadmin()) {
        $values['isdemo'] = optional_param('isdemo', 0, PARAM_BOOL);
    }
    requests::save_config($courseid, $values);
    redirect($back, 'Đã lưu cài đặt nhận đơn của khoá.', null, \core\output\notification::NOTIFY_SUCCESS);
}

$cfg = requests::config($courseid);
if (!$cfg->id) {
    // Khoá chưa có cài đặt: gợi ý bật nhận đơn và hiện ở danh sách.
    $cfg->incatalog = 1;
    $cfg->acceptrequests = 1;
}
$n = requests::count_students($courseid);
// Không bỏ số 0 ở ngày (ô chọn ngày cần đúng dạng yyyy-mm-dd).
$d = fn($t) => $t ? userdate($t, '%Y-%m-%d', 99, false) : '';
$check = fn($name, $on, $label, $hint) => '<label class="edt-cfg__check"><input type="checkbox" name="' . $name . '" value="1"'
    . ($on ? ' checked' : '') . '><span><b>' . $label . '</b><small>' . $hint . '</small></span></label>';

echo $OUTPUT->header();
echo '<div class="edt-req edt-cfg">';
echo html_writer::tag('p', 'Khoá <b>' . format_string($course->fullname) . '</b> đang có <b>' . $n . '</b> học viên.', ['class' => 'edt-req__lead']);
echo '<form method="post" action="' . $url->out(false) . '" class="edt-cfg__form">'
    . '<input type="hidden" name="sesskey" value="' . sesskey() . '">'
    . $check('acceptrequests', $cfg->acceptrequests, 'Nhận đơn vào khoá', 'Tắt để tạm đóng: học viên vẫn thấy khoá nhưng không gửi đơn được.')
    . '<div class="edt-cfg__row">'
    . '<label class="edt-cfg__field"><span>Mở nhận đơn từ ngày</span><input type="date" name="timeopen" class="form-control" value="' . $d($cfg->timeopen) . '"><small>Để trống: mở ngay.</small></label>'
    . '<label class="edt-cfg__field"><span>Đến hết ngày</span><input type="date" name="timeclose" class="form-control" value="' . $d($cfg->timeclose) . '"><small>Để trống: không hạn.</small></label>'
    . '</div>'
    . '<label class="edt-cfg__field"><span>Số chỗ tối đa</span><input type="number" min="0" step="1" name="maxstudents" class="form-control" value="' . (int) $cfg->maxstudents . '">'
    . '<small>0 là không giới hạn. Đủ chỗ thì đơn mới tự vào <b>danh sách chờ</b>; tăng số chỗ rồi duyệt tiếp danh sách chờ.</small></label>'
    . $check('incatalog', $cfg->incatalog, 'Hiện ở mục "Các khoá của CLB"', 'Học viên thấy khoá này trên trang Tổng quan khoá học.')
    . (is_siteadmin() ? $check('isdemo', $cfg->isdemo, 'Đánh dấu là khoá thử', 'Hiện nhãn "Khoá thử" để học viên biết khoá đang thử nghiệm.') : '')
    . '<div class="edt-req__actions"><button class="edtech-btn edtech-btn--primary" type="submit">Lưu cài đặt</button> '
    . html_writer::link($back, 'Huỷ', ['class' => 'edtech-btn edtech-btn--ghost']) . '</div>'
    . '</form></div>';
echo $OUTPUT->footer();
