<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Học viên rời khoá: ai đã tự bấm "Xoá tài khoản của tôi", lý do, tiến độ lúc rời và trạng thái.
 *
 * Đọc từ yêu cầu xoá dữ liệu của Moodle (tool_dataprivacy) do chính người dùng gửi. Moodle giữ lại họ tên và Gmail cũ
 * (trong tên đăng nhập dạng "gmail.dãysố") sau khi xoá, nên vẫn biết ai đã rời đi.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\task\approve_delete_requests;

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('local_edtech_leavers');

$days = approve_delete_requests::delay_days();
$sql = "SELECT r.id, r.status, r.timecreated, r.timemodified, r.comments, u.id AS userid, u.deleted, u.firstname, u.lastname,
               u.username, u.email
          FROM {tool_dataprivacy_request} r
          JOIN {user} u ON u.id = r.userid
         WHERE r.type = 2 AND r.requestedby = r.userid
      ORDER BY r.timecreated DESC";
$rows = $DB->get_records_sql($sql);

/** Gmail lúc còn tài khoản: tài khoản đã xoá thì lấy từ tên đăng nhập "gmail.dãysố". */
$gmail = function (stdClass $r): string {
    if (!$r->deleted) {
        return $r->email;
    }
    return preg_replace('/\.\d{9,}$/', '', $r->username);
};
/** Tách lý do và tiến độ đã ghi lúc gửi (deleteaccount.php). */
$parse = function (string $comments): array {
    $out = ['reason' => '', 'progress' => ''];
    if (preg_match('/Lý do:\s*(.+?)(?:\s*\|\s*Tiến độ|$)/su', $comments, $m)) {
        $out['reason'] = trim($m[1]);
    }
    if (preg_match('/Tiến độ lúc gửi:\s*([^|]+)/u', $comments, $m)) {
        $out['progress'] = trim($m[1]);
    }
    return $out;
};
$labels = [
    0 => ['Đang chờ', 'warning'], 1 => ['Đang chờ', 'warning'], 2 => ['Chờ hết hạn', 'warning'], 3 => ['Đã duyệt, sắp xoá', 'info'],
    4 => ['Đang xoá', 'info'], 5 => ['Đã xoá', 'secondary'], 10 => ['Đã xoá', 'secondary'],
    6 => ['Đã huỷ, ở lại học', 'success'], 7 => ['Admin từ chối', 'success'], 9 => ['Hết hạn', 'secondary'],
];

// Thống kê theo tháng (không tính người đã huỷ / bị từ chối).
$bymonth = [];
$active = 0;
foreach ($rows as $r) {
    if (in_array((int) $r->status, [6, 7], true)) {
        continue;
    }
    $key = userdate($r->timecreated, '%m/%Y');
    $bymonth[$key] = ($bymonth[$key] ?? 0) + 1;
    if (in_array((int) $r->status, [0, 1, 2], true)) {
        $active++;
    }
}

echo $OUTPUT->header();
echo $OUTPUT->heading('Học viên rời khoá');
echo html_writer::tag('p', "Người tự bấm <b>Xoá tài khoản của tôi</b>. Tài khoản tự xoá sau <b>{$days} ngày</b>; trong thời gian đó họ "
    . 'huỷ được, bạn duyệt sớm hoặc từ chối được ở trang '
    . html_writer::link(new moodle_url('/admin/tool/dataprivacy/datarequests.php'), 'Yêu cầu dữ liệu') . '.', ['class' => 'text-muted']);

$cards = html_writer::div(html_writer::tag('b', count($rows)) . html_writer::tag('small', 'yêu cầu tất cả'), 'edtech-leavers__card');
$cards .= html_writer::div(html_writer::tag('b', $active) . html_writer::tag('small', 'đang chờ xoá'), 'edtech-leavers__card');
foreach (array_slice($bymonth, 0, 4, true) as $month => $n) {
    $cards .= html_writer::div(html_writer::tag('b', $n) . html_writer::tag('small', 'rời khoá tháng ' . $month), 'edtech-leavers__card');
}
echo html_writer::div($cards, 'edtech-leavers__cards');

if (!$rows) {
    echo $OUTPUT->notification('Chưa có học viên nào tự xoá tài khoản.', 'info');
} else {
    $table = new html_table();
    $table->attributes['class'] = 'generaltable edtech-leavers';
    $table->head = ['Học viên', 'Ngày gửi', 'Xoá lúc', 'Tiến độ lúc gửi', 'Lý do rời khoá', 'Trạng thái'];
    foreach ($rows as $r) {
        $info = $parse((string) $r->comments);
        [$label, $tone] = $labels[(int) $r->status] ?? ['Khác', 'secondary'];
        $due = in_array((int) $r->status, [0, 1, 2], true) ? userdate($r->timecreated + $days * DAYSECS, '%H:%M %d/%m/%Y')
            : (in_array((int) $r->status, [4, 5, 10], true) ? userdate($r->timemodified, '%d/%m/%Y') : '–');
        $name = s(trim($r->firstname . ' ' . $r->lastname)) . html_writer::tag('div', s($gmail($r)), ['class' => 'small text-muted']);
        $table->data[] = [
            $name,
            userdate($r->timecreated, '%d/%m/%Y'),
            $due,
            $info['progress'] !== '' ? s($info['progress']) : html_writer::span('–', 'text-muted'),
            $info['reason'] !== '' ? s($info['reason']) : html_writer::span('Không ghi', 'text-muted'),
            html_writer::span($label, "badge bg-{$tone}" . ($tone === 'warning' ? ' text-dark' : '')),
        ];
    }
    echo html_writer::table($table);
}
echo $OUTPUT->footer();
