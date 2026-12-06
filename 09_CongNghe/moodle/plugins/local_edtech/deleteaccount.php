<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * "Xoá tài khoản của tôi": học viên / giáo viên gửi yêu cầu xoá dữ liệu cá nhân, admin duyệt.
 *
 * Dùng công cụ Quyền riêng tư có sẵn của Moodle (tool_dataprivacy): yêu cầu được gửi cho admin (hoặc cán bộ
 * bảo vệ dữ liệu nếu có), admin duyệt ở /admin/tool/dataprivacy/datarequests.php, rồi tác vụ định kỳ xoá dữ liệu.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\util;
use local_edtech\task\approve_delete_requests;
use tool_dataprivacy\api;

require_once(__DIR__ . '/../../config.php');

require_login(null, false);
if (isguestuser()) {
    redirect(new moodle_url('/local/edtech/index.php', ['auth' => 'login']));
}

$url = new moodle_url('/local/edtech/deleteaccount.php');
$profile = new moodle_url('/local/edtech/profile.php');
$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Xoá tài khoản');
$PAGE->set_heading('Trang cá nhân và thành tích');

$cancreate = api::can_create_data_deletion_request_for_self();
$ongoing = api::has_ongoing_request($USER->id, api::DATAREQUEST_TYPE_DELETE);
$days = approve_delete_requests::delay_days();
// Ngày dự kiến xoá: lúc gửi yêu cầu + số ngày chờ (tác vụ chạy mỗi giờ).
$when = '';
if ($ongoing) {
    $created = $DB->get_field_sql("SELECT MAX(timecreated) FROM {tool_dataprivacy_request}
                                    WHERE userid = ? AND requestedby = userid AND type = ? AND status = ?",
        [$USER->id, api::DATAREQUEST_TYPE_DELETE, api::DATAREQUEST_STATUS_AWAITING_APPROVAL]);
    if ($created) {
        $when = userdate((int) $created + $days * DAYSECS, '%H:%M, %d/%m/%Y');
    }
}

if ($cancreate && !$ongoing && data_submitted() && confirm_sesskey()) {
    if (!optional_param('hieu', 0, PARAM_BOOL)) {
        redirect($url, 'Hãy tích ô "Mình hiểu..." để gửi yêu cầu.', null, \core\output\notification::NOTIFY_WARNING);
    }
    $reason = trim(preg_replace('/\s+/u', ' ', optional_param('lydo', '', PARAM_TEXT)));
    // Ghi lại tiến độ lúc gửi: sau khi xoá, những số liệu này mất hẳn (xem ở trang Học viên rời khoá).
    $course = get_course(util::courseid());
    $pct = \core_completion\progress::get_course_progress_percentage($course, $USER->id);
    $minutes = \local_edtech\local\state::total_minutes((int) $USER->id);
    $joined = max(1, (int) ceil((time() - (int) $USER->timecreated) / DAYSECS));
    $comments = 'Yêu cầu từ nút "Xoá tài khoản của tôi" trong khoá Canva.'
        . ($reason !== '' ? ' | Lý do: ' . str_replace('|', '/', $reason) : '')
        . ' | Tiến độ lúc gửi: ' . ($pct === null ? 0 : (int) round($pct)) . "% khoá, {$minutes} phút học, tham gia {$joined} ngày";
    try {
        api::create_data_request($USER->id, api::DATAREQUEST_TYPE_DELETE, core_text::substr($comments, 0, 1000));
        redirect($url, "Đã gửi yêu cầu. Tài khoản sẽ tự xoá sau {$days} ngày; trong thời gian đó bạn huỷ được.", null,
            \core\output\notification::NOTIFY_SUCCESS);
    } catch (\Throwable $e) {
        redirect($url, 'Chưa gửi được yêu cầu: ' . s($e->getMessage()), null, \core\output\notification::NOTIFY_ERROR);
    }
}

echo $OUTPUT->header();
$box = [];
$box[] = html_writer::empty_tag('img', ['src' => util::frog_url($ongoing ? 'letter' : 'back'), 'alt' => '']);

if (!$cancreate) {
    $box[] = html_writer::tag('h2', 'Tài khoản này không tự xoá được');
    $box[] = html_writer::tag('p', is_siteadmin()
        ? 'Đây là tài khoản quản trị. Muốn xoá, nhờ một quản trị viên khác xoá ở trang Danh sách người dùng.'
        : 'Bạn chưa có quyền gửi yêu cầu xoá. Hãy gửi email cho ban tổ chức để được hỗ trợ.');
    $box[] = html_writer::div(html_writer::link($profile, 'Về trang cá nhân', ['class' => 'edtech-btn edtech-btn--ghost']),
        'edtech-actions');
} else if ($ongoing) {
    $box[] = html_writer::tag('h2', 'Tài khoản sẽ tự xoá' . ($when ? ' vào ' . $when : " sau {$days} ngày"));
    $box[] = html_writer::tag('p', 'Bạn đã gửi yêu cầu xoá tài khoản. Đến hạn, toàn bộ dữ liệu của bạn trong khoá học sẽ bị xoá '
        . 'và không khôi phục được. Trước lúc đó, bạn vẫn học bình thường.');
    $box[] = html_writer::tag('p', 'Đổi ý? Mở danh sách yêu cầu của bạn và bấm <b>Huỷ</b> ở yêu cầu xoá <b>trước hạn</b>.',
        ['class' => 'edtech-muted']);
    $box[] = html_writer::div(
        html_writer::link(new moodle_url('/admin/tool/dataprivacy/mydatarequests.php'), 'Xem / huỷ yêu cầu',
            ['class' => 'edtech-btn edtech-btn--ghost']) . ' ' .
        html_writer::link($profile, 'Về trang cá nhân', ['class' => 'edtech-btn edtech-btn--primary']),
        'edtech-actions');
} else {
    $box[] = html_writer::tag('h2', 'Xoá tài khoản của bạn?');
    $box[] = html_writer::tag('p', "Ếch Tếch buồn lắm, nhưng bạn có quyền xoá dữ liệu của mình. Gửi yêu cầu xong, sau <b>{$days} ngày</b> "
        . 'những thứ sau sẽ <b>bị xoá vĩnh viễn, không khôi phục được</b>:');
    $box[] = html_writer::alist([
        'Tài khoản và thông tin cá nhân (họ tên, Gmail ' . s($USER->email) . ')',
        'Tiến độ học, câu trả lời, bài nộp và điểm',
        'Sao, chuỗi ngày học, huy hiệu, thứ hạng',
        'Chứng nhận đã nhận (tải PDF về trước nếu muốn giữ)',
    ], ['class' => 'edtech-deletelist']);
    $form = html_writer::start_tag('form', ['method' => 'post', 'action' => $url->out(false), 'class' => 'edtech-deleteform']);
    $form .= html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
    $form .= html_writer::tag('label', 'Lý do (không bắt buộc, giúp CLB làm khoá tốt hơn)', ['for' => 'edtech-lydo']);
    $form .= html_writer::tag('textarea', '', ['id' => 'edtech-lydo', 'name' => 'lydo', 'rows' => 2, 'maxlength' => 500]);
    $form .= html_writer::tag('label', html_writer::empty_tag('input', ['type' => 'checkbox', 'name' => 'hieu', 'value' => 1,
        'required' => 'required']) . ' Mình hiểu dữ liệu sẽ bị xoá vĩnh viễn.', ['class' => 'edtech-deleteform__check']);
    $form .= html_writer::div(
        html_writer::link($profile, 'Không, giữ tài khoản', ['class' => 'edtech-btn edtech-btn--primary']) . ' ' .
        html_writer::tag('button', 'Gửi yêu cầu xoá', ['type' => 'submit', 'class' => 'edtech-btn edtech-btn--danger']),
        'edtech-actions');
    $form .= html_writer::end_tag('form');
    $box[] = $form;
    $box[] = html_writer::tag('p', "Có {$days} ngày chờ để tránh xoá nhầm: trong thời gian đó bạn vẫn học bình thường và huỷ được yêu cầu.",
        ['class' => 'edtech-muted']);
}
echo html_writer::div(implode('', $box), 'edtech-center edtech-delete');
echo $OUTPUT->footer();
