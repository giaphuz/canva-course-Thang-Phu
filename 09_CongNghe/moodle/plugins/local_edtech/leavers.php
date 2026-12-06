<?php
// Học viên rời khoá: ai đã tự bấm "Xoá tài khoản của tôi", lý do, tiến độ lúc rời và trạng thái.
// Đọc từ yêu cầu xoá dữ liệu của Moodle (tool_dataprivacy) do chính người dùng gửi. Moodle giữ lại họ tên và tên đăng nhập
// dạng "gmail.dãysố" sau khi xoá, nên vẫn biết ai đã rời đi.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');

[$course, $context] = edt_manage_setup('/local/edtech/leavers.php', 'Học viên rời khoá', true);

$days = \local_edtech\task\approve_delete_requests::delay_days();
$sql = "SELECT r.id, r.status, r.timecreated, r.timemodified, r.comments, u.id AS userid, u.deleted, u.firstname, u.lastname,
               u.username, u.email
          FROM {tool_dataprivacy_request} r
          JOIN {user} u ON u.id = r.userid
         WHERE r.type = 2 AND r.requestedby = r.userid
      ORDER BY r.timecreated DESC";
$rows = $DB->get_records_sql($sql);

$gmail = function (stdClass $r): string {
    return $r->deleted ? preg_replace('/\.\d{9,}$/', '', $r->username) : $r->email;
};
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
    0 => ['Đang chờ', 'warn'], 1 => ['Đang chờ', 'warn'], 2 => ['Chờ hết hạn', 'warn'], 3 => ['Đã duyệt, sắp xoá', ''],
    4 => ['Đang xoá', ''], 5 => ['Đã xoá', ''], 10 => ['Đã xoá', ''],
    6 => ['Đã huỷ, ở lại học', 'ok'], 7 => ['Admin từ chối', 'ok'], 9 => ['Hết hạn', ''],
];
$active = 0;
$left = 0;
foreach ($rows as $r) {
    $active += in_array((int) $r->status, [0, 1, 2], true) ? 1 : 0;
    $left += in_array((int) $r->status, [3, 4, 5, 10], true) ? 1 : 0;
}

echo $OUTPUT->header();
echo edt_manage_head('Học viên rời khoá', 'Người tự bấm <b>Xoá tài khoản của tôi</b>. Tài khoản tự xoá sau <b>' . $days . ' ngày</b>; trong thời gian đó họ huỷ được, '
    . 'bạn duyệt sớm hoặc từ chối được ở ' . html_writer::link(new moodle_url('/admin/tool/dataprivacy/datarequests.php'), 'Yêu cầu dữ liệu') . '.');
echo '<p><span class="mg__chip warn">' . $active . ' đang chờ xoá</span> <span class="mg__chip">' . $left . ' đã rời khoá</span></p>';
if (!$rows) {
    echo '<p class="mg__empty">Chưa có học viên nào tự xoá tài khoản.</p>';
} else {
    echo '<table class="mg__t"><tr><th>Học viên</th><th>Ngày gửi</th><th>Xoá lúc</th><th>Tiến độ lúc gửi</th><th>Lý do</th><th>Trạng thái</th></tr>';
    foreach ($rows as $r) {
        $info = $parse((string) $r->comments);
        [$label, $tone] = $labels[(int) $r->status] ?? ['Khác', ''];
        $due = in_array((int) $r->status, [0, 1, 2], true) ? userdate($r->timecreated + $days * DAYSECS, '%H:%M %d/%m/%Y')
            : (in_array((int) $r->status, [4, 5, 10], true) ? userdate($r->timemodified, '%d/%m/%Y') : '–');
        echo '<tr><td>' . s(trim($r->firstname . ' ' . $r->lastname)) . '<br><small>' . s($gmail($r)) . '</small></td>'
            . '<td>' . userdate($r->timecreated, '%d/%m/%Y') . '</td><td>' . $due . '</td>'
            . '<td>' . ($info['progress'] !== '' ? s($info['progress']) : '–') . '</td>'
            . '<td>' . ($info['reason'] !== '' ? s($info['reason']) : '<small>Không ghi</small>') . '</td>'
            . '<td><span class="mg__chip ' . $tone . '">' . $label . '</span></td></tr>';
    }
    echo '</table>';
}
echo '</div>';
echo $OUTPUT->footer();
