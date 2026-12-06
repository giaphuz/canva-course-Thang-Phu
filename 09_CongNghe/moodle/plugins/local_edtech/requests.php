<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Đơn vào khoá: admin xem mọi khoá, giáo viên chỉ xem khoá mình dạy.
 *
 * Duyệt từng đơn, duyệt / từ chối các đơn đã chọn, duyệt tất cả đơn đang lọc, hoặc tải Excel về điền cột "Duyệt" rồi tải lên.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\requests;

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');

require_login(null, false);
// Khai báo ngữ cảnh trước khi định dạng tên khoá (format_string cần ngữ cảnh trang).
$PAGE->set_context(context_system::instance());

$courses = requests::approver_courses();
if (!$courses) {
    throw new moodle_exception('nopermissions', 'error', '', 'duyệt đơn vào khoá');
}
$courseids = array_keys($courses);

$filters = [
    'courseid' => optional_param('courseid', 0, PARAM_INT),
    'status' => optional_param('status', requests::PENDING, PARAM_INT),
    'source' => optional_param('source', '', PARAM_ALPHA),
    'code' => requests::normalize_code(optional_param('code', '', PARAM_TEXT)),
    'q' => trim(optional_param('q', '', PARAM_TEXT)),
];
if ($filters['courseid'] && !isset($courses[$filters['courseid']])) {
    $filters['courseid'] = 0;
}
$action = optional_param('action', '', PARAM_ALPHA);

$baseurl = new moodle_url('/local/edtech/requests.php', array_filter($filters, fn($v) => $v !== '' && $v !== 0)
    + ($filters['status'] === 0 ? [] : ['status' => $filters['status']]));
$PAGE->set_url($baseurl);
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('incourse');
$PAGE->requires->css(new moodle_url('/local/edtech/manage.css', ['v' => filemtime(__DIR__ . '/manage.css')]));
$PAGE->set_title('Đơn vào khoá');
$PAGE->set_heading('Đơn vào khoá');
$PAGE->add_body_class('edtech-requests-page');

/**
 * Câu báo kết quả duyệt.
 *
 * @param array $a
 * @param array $r
 * @return string
 */
function local_edtech_requests_summary(array $a, array $r = []): string {
    $parts = [];
    if (!empty($a['approved'])) {
        $parts[] = "đã duyệt {$a['approved']} đơn";
    }
    if (!empty($a['waitlist'])) {
        $parts[] = "{$a['waitlist']} đơn vào danh sách chờ vì khoá hết chỗ";
    }
    if (!empty($r['rejected'])) {
        $parts[] = "đã từ chối {$r['rejected']} đơn";
    }
    $skipped = ($a['skipped'] ?? 0) + ($r['skipped'] ?? 0);
    if ($skipped) {
        $parts[] = "bỏ qua {$skipped} đơn (đã xử lý trước đó hoặc không thuộc khoá của bạn)";
    }
    if (!$parts) {
        return 'Không có đơn nào được thay đổi.';
    }
    $text = implode(', ', $parts);
    return \core_text::strtoupper(\core_text::substr($text, 0, 1)) . \core_text::substr($text, 1) . '.';
}

// ------------------------------------------------------------------ xử lý thao tác
if ($action === 'export') {
    $rows = requests::search($filters, $courseids);
    requests::export_xlsx($rows, 'don-vao-khoa-' . date('Ymd-Hi') . '.xlsx');
    die();
}

if ($action !== '' && $action !== 'export') {
    require_sesskey();
}

if ($action === 'approve' || $action === 'reject') {
    $ids = optional_param_array('ids', [], PARAM_INT);
    if (!$ids) {
        redirect($baseurl, 'Bạn chưa chọn đơn nào.', null, \core\output\notification::NOTIFY_WARNING);
    }
    if ($action === 'approve') {
        $msg = local_edtech_requests_summary(requests::approve($ids, (int) $USER->id));
    } else {
        $msg = local_edtech_requests_summary([], requests::reject($ids, (int) $USER->id, optional_param('reason', '', PARAM_TEXT)));
    }
    redirect($baseurl, $msg, null, \core\output\notification::NOTIFY_SUCCESS);
}

if ($action === 'approveall') {
    // Duyệt mọi đơn đang chờ / danh sách chờ khớp bộ lọc hiện tại.
    $ids = array_keys(array_filter(requests::search($filters, $courseids),
        fn($r) => in_array((int) $r->status, [requests::PENDING, requests::WAITLIST], true)));
    $msg = local_edtech_requests_summary(requests::approve($ids, (int) $USER->id));
    redirect($baseurl, $msg, null, \core\output\notification::NOTIFY_SUCCESS);
}

if ($action === 'approvecode') {
    // Duyệt cả loạt các đơn chờ có cùng mã lớp (ví dụ: học sinh cô ABC).
    $reg = $DB->get_record('local_edtech_regcode', ['id' => required_param('codeid', PARAM_INT)]);
    if (!$reg || !requests::can_approve((int) $reg->courseid)) {
        redirect($baseurl, 'Không tìm thấy mã này trong các khoá của bạn.', null, \core\output\notification::NOTIFY_WARNING);
    }
    $found = requests::search(['courseid' => (int) $reg->courseid, 'code' => $reg->code, 'status' => -1], [(int) $reg->courseid]);
    $ids = array_keys(array_filter($found, fn($r) => in_array((int) $r->status, [requests::PENDING, requests::WAITLIST], true)));
    if (!$ids) {
        redirect($baseurl, 'Mã ' . $reg->code . ' chưa có đơn nào đang chờ.', null, \core\output\notification::NOTIFY_INFO);
    }
    redirect($baseurl, 'Mã ' . $reg->code . ': ' . local_edtech_requests_summary(requests::approve($ids, (int) $USER->id)), null,
        \core\output\notification::NOTIFY_SUCCESS);
}

if ($action === 'upload') {
    $file = $_FILES['decisions'] ?? null;
    if (!$file || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        redirect($baseurl, 'Chưa chọn file.', null, \core\output\notification::NOTIFY_WARNING);
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        redirect($baseurl, 'File quá lớn (tối đa 5 MB).', null, \core\output\notification::NOTIFY_ERROR);
    }
    $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['xlsx', 'csv', 'ods'], true)) {
        redirect($baseurl, 'Chỉ nhận file Excel (.xlsx), .csv hoặc .ods. Tệp .xls (Excel cũ): mở bằng Excel rồi Lưu thành .xlsx.', null, \core\output\notification::NOTIFY_ERROR);
    }
    $tmp = make_request_directory() . '/upload.' . $ext;
    move_uploaded_file($file['tmp_name'], $tmp);
    $parsed = requests::parse_decisions($tmp);
    if ($parsed['error']) {
        redirect($baseurl, $parsed['error'], null, \core\output\notification::NOTIFY_ERROR);
    }
    if (!$parsed['rows']) {
        redirect($baseurl, 'File không có dòng nào điền cột "Duyệt" (CÓ / KHÔNG).', null, \core\output\notification::NOTIFY_WARNING);
    }
    $token = random_string(16);
    $SESSION->edtech_import = ['token' => $token, 'rows' => $parsed['rows'], 'file' => clean_filename((string) $file['name'])];
    redirect(new moodle_url($baseurl, ['action' => 'preview', 'token' => $token, 'sesskey' => sesskey()]));
}

if ($action === 'applyimport') {
    $import = $SESSION->edtech_import ?? null;
    if (!$import || $import['token'] !== required_param('token', PARAM_ALPHANUM)) {
        redirect($baseurl, 'Bản xem trước đã hết hạn, bạn tải file lên lại nhé.', null, \core\output\notification::NOTIFY_WARNING);
    }
    unset($SESSION->edtech_import);
    $approve = $reject = [];
    foreach ($import['rows'] as $id => $d) {
        if ($d['decision'] === 'approve') {
            $approve[] = (int) $id;
        } else {
            $reject[(string) $d['reason']][] = (int) $id;
        }
    }
    $a = requests::approve($approve, (int) $USER->id);
    $r = ['rejected' => 0, 'skipped' => 0];
    foreach ($reject as $reason => $ids) {
        $one = requests::reject($ids, (int) $USER->id, (string) $reason);
        $r['rejected'] += $one['rejected'];
        $r['skipped'] += $one['skipped'];
    }
    redirect($baseurl, 'Đã áp dụng file Excel: ' . local_edtech_requests_summary($a, $r), null,
        \core\output\notification::NOTIFY_SUCCESS);
}

$sourceoptions = ['' => 'Mọi nguồn'] + requests::SOURCES;
$statusoptions = [requests::PENDING => 'Chờ duyệt', requests::WAITLIST => 'Danh sách chờ', requests::APPROVED => 'Đã duyệt',
    requests::REJECTED => 'Từ chối', requests::CANCELLED => 'Đã huỷ', -1 => 'Tất cả'];
$statusclass = [requests::PENDING => 'pending', requests::WAITLIST => 'wait', requests::APPROVED => 'ok',
    requests::REJECTED => 'no', requests::CANCELLED => 'off'];

echo $OUTPUT->header();

// ------------------------------------------------------------------ xem trước file Excel
if ($action === 'preview') {
    $import = $SESSION->edtech_import ?? null;
    if (!$import || $import['token'] !== required_param('token', PARAM_ALPHANUM)) {
        echo $OUTPUT->notification('Bản xem trước đã hết hạn, bạn tải file lên lại nhé.', 'warning');
        echo html_writer::link($baseurl, '← Về danh sách đơn', ['class' => 'edtech-btn edtech-btn--ghost']);
        echo $OUTPUT->footer();
        die();
    }
    $ids = array_map('intval', array_keys($import['rows']));
    [$in, $params] = $DB->get_in_or_equal($ids);
    $recs = $DB->get_records_sql("SELECT r.*, u.firstname, u.lastname, u.email, c.fullname AS coursename
                                    FROM {local_edtech_request} r
                                    JOIN {user} u ON u.id = r.userid
                                    JOIN {course} c ON c.id = r.courseid
                                   WHERE r.id $in", $params);
    $count = ['approve' => 0, 'reject' => 0, 'skip' => 0];
    $rows = '';
    foreach ($import['rows'] as $id => $d) {
        $rec = $recs[$id] ?? null;
        $problem = '';
        if (!$rec) {
            $problem = 'Không tìm thấy mã đơn này';
        } else if (!requests::can_approve((int) $rec->courseid)) {
            $problem = 'Không thuộc khoá bạn dạy';
        } else if ($d['decision'] === 'approve' && !in_array((int) $rec->status, [requests::PENDING, requests::WAITLIST, requests::REJECTED], true)) {
            $problem = 'Đơn đã ' . \core_text::strtolower(requests::STATUS[(int) $rec->status]);
        } else if ($d['decision'] === 'reject' && !in_array((int) $rec->status, [requests::PENDING, requests::WAITLIST], true)) {
            $problem = 'Đơn đã ' . \core_text::strtolower(requests::STATUS[(int) $rec->status]);
        }
        $count[$problem ? 'skip' : $d['decision']]++;
        $label = $problem ? '<span class="edt-req__chip edt-req__chip--off">Bỏ qua</span>'
            : ($d['decision'] === 'approve' ? '<span class="edt-req__chip edt-req__chip--ok">Duyệt</span>'
            : '<span class="edt-req__chip edt-req__chip--no">Từ chối</span>');
        $rows .= '<tr' . ($problem ? ' class="is-skip"' : '') . '><td>' . (int) $id . '</td><td>' . $label . '</td><td>'
            . ($rec ? s(trim($rec->lastname . ' ' . $rec->firstname)) . '<small>' . s($rec->email) . '</small>' : '—') . '</td><td>'
            . ($rec ? format_string($rec->coursename) : '—') . '</td><td>'
            . s($problem ?: ($d['decision'] === 'reject' && $d['reason'] !== '' ? 'Lời nhắn: ' . $d['reason'] : '')) . '</td></tr>';
    }
    echo '<div class="edt-req">';
    echo html_writer::tag('p', 'File <b>' . s($import['file']) . '</b>: kiểm tra lại trước khi áp dụng. Học viên được duyệt sẽ vào khoá ngay '
        . 'và nhận thông báo; khoá hết chỗ thì đơn chuyển vào danh sách chờ.', ['class' => 'edt-req__lead']);
    echo '<div class="edt-req__stats">'
        . '<div><b>' . $count['approve'] . '</b><small>sẽ duyệt</small></div>'
        . '<div><b>' . $count['reject'] . '</b><small>sẽ từ chối</small></div>'
        . '<div><b>' . $count['skip'] . '</b><small>bỏ qua</small></div></div>';
    echo '<div class="edt-req__tablewrap"><table class="generaltable edt-req__table"><thead><tr><th>Mã đơn</th><th>Quyết định</th>'
        . '<th>Học viên</th><th>Khoá</th><th>Ghi chú</th></tr></thead><tbody>' . $rows . '</tbody></table></div>';
    echo '<form method="post" action="' . $baseurl->out(false) . '" class="edt-req__actions">'
        . '<input type="hidden" name="sesskey" value="' . sesskey() . '">'
        . '<input type="hidden" name="action" value="applyimport">'
        . '<input type="hidden" name="token" value="' . s($import['token']) . '">'
        . '<button class="edtech-btn edtech-btn--primary" type="submit"' . ($count['approve'] + $count['reject'] ? '' : ' disabled') . '>Áp dụng '
        . ($count['approve'] + $count['reject']) . ' quyết định</button> '
        . html_writer::link($baseurl, 'Huỷ', ['class' => 'edtech-btn edtech-btn--ghost']) . '</form>';
    echo '</div>';
    echo $OUTPUT->footer();
    die();
}

// ------------------------------------------------------------------ trang chính
echo '<div class="edt-req">';
echo html_writer::tag('p', is_siteadmin()
    ? 'Học viên mới gửi đơn khi đăng ký hoặc ở mục <b>Các khoá của CLB</b> trên trang Tổng quan khoá học. Duyệt xong là học viên vào khoá ngay.'
    : 'Đơn vào các khoá bạn dạy. Duyệt xong là học viên vào khoá ngay.', ['class' => 'edt-req__lead']);

// Thẻ từng khoá: số học viên / số chỗ, tình trạng nhận đơn, số đơn chờ.
$windowlabel = ['open' => 'Đang nhận đơn', 'notyet' => 'Chưa mở nhận đơn', 'ended' => 'Hết hạn nhận đơn', 'off' => 'Đã đóng nhận đơn'];
echo '<div class="edt-req__courses">';
foreach ($courses as $cid => $name) {
    $cfg = requests::config($cid);
    $n = requests::count_students($cid);
    $pending = requests::count_pending([$cid]);
    $w = requests::window($cfg);
    $seat = $cfg->maxstudents ? "$n / {$cfg->maxstudents} chỗ" : "$n học viên";
    $when = [];
    if ($cfg->timeopen) {
        $when[] = 'từ ' . userdate($cfg->timeopen, '%d/%m/%Y');
    }
    if ($cfg->timeclose) {
        $when[] = 'đến ' . userdate($cfg->timeclose, '%d/%m/%Y');
    }
    $filterurl = new moodle_url('/local/edtech/requests.php', ['courseid' => $cid]);
    echo '<div class="edt-req__course' . ($filters['courseid'] === $cid ? ' is-active' : '') . '">'
        . '<a class="edt-req__cname" href="' . $filterurl->out() . '">' . $name . '</a>'
        . ($cfg->isdemo ? '<span class="edt-req__chip edt-req__chip--demo">Khoá thử</span>' : '')
        . '<div class="edt-req__cmeta"><span class="edt-req__chip edt-req__chip--' . ($w === 'open' ? 'ok' : 'off') . '">' . $windowlabel[$w] . '</span>'
        . '<span class="edt-req__chip edt-req__chip--' . (($cfg->approvalmode ?? 'manual') === 'manual' ? 'pending' : 'ok') . '">'
        . requests::MODES[$cfg->approvalmode ?? 'manual'] . '</span>'
        . '<span>' . $seat . '</span>' . ($when ? '<span>' . implode(' ', $when) . '</span>' : '') . '</div>'
        . '<div class="edt-req__cfoot"><a href="' . $filterurl->out() . '"><b>' . $pending . '</b> đơn chờ</a>'
        . '<a href="' . (new moodle_url('/local/edtech/coursecfg.php', ['id' => $cid]))->out() . '">Cài đặt nhận đơn</a></div></div>';
}
echo '</div>';

// Bộ lọc.
$codeoptions = ['' => 'Mọi mã'];
$codesbycourse = [];
foreach ($filters['courseid'] ? [$filters['courseid'] => $courses[$filters['courseid']]] : $courses as $cid => $cname) {
    foreach (requests::codes((int) $cid) as $c) {
        $codesbycourse[] = $c;
        $codeoptions[$c->code] = $c->code . ($c->label !== '' ? ' · ' . $c->label : '') . (count($courses) > 1 && !$filters['courseid'] ? ' (' . $cname . ')' : '');
    }
}
if ($filters['code'] !== '' && !isset($codeoptions[$filters['code']])) {
    $codeoptions[$filters['code']] = $filters['code'];
}
$sel = function(string $name, array $opts, $cur): string {
    $o = '';
    foreach ($opts as $k => $v) {
        $o .= '<option value="' . s($k) . '"' . ((string) $k === (string) $cur ? ' selected' : '') . '>' . s($v) . '</option>';
    }
    return '<select name="' . $name . '" class="form-select">' . $o . '</select>';
};
echo '<form method="get" action="' . (new moodle_url('/local/edtech/requests.php'))->out() . '" class="edt-req__filters">'
    . '<label><span>Khoá</span>' . $sel('courseid', [0 => 'Mọi khoá của bạn'] + $courses, $filters['courseid']) . '</label>'
    . '<label><span>Trạng thái</span>' . $sel('status', $statusoptions, $filters['status']) . '</label>'
    . '<label><span>Biết khoá qua</span>' . $sel('source', $sourceoptions, $filters['source']) . '</label>'
    . '<label><span>Mã lớp</span>' . $sel('code', $codeoptions, $filters['code']) . '</label>'
    . '<label class="edt-req__q"><span>Tìm tên, Gmail hoặc ghi chú</span><input type="search" name="q" class="form-control" value="'
    . s($filters['q']) . '" placeholder="Ví dụ: cô Lan"></label>'
    . '<button class="edtech-btn edtech-btn--primary" type="submit">Lọc</button></form>';

$rows = requests::search($filters, $courseids);
$open = array_filter($rows, fn($r) => in_array((int) $r->status, [requests::PENDING, requests::WAITLIST], true));

// Duyệt hàng loạt theo mã lớp.
$pendingcodes = array_filter($codesbycourse, fn($c) => $c->pending > 0);
if ($pendingcodes) {
    $opts = '';
    foreach ($pendingcodes as $c) {
        $opts .= '<option value="' . (int) $c->id . '">' . s($c->code . ($c->label !== '' ? ' · ' . $c->label : '') . ' (' . $c->pending . ' đơn chờ)') . '</option>';
    }
    echo '<form method="post" action="' . $baseurl->out(false) . '" class="edt-req__bycode" '
        . 'onsubmit="return confirm(\'Duyệt tất cả đơn đang chờ của mã này?\')">'
        . '<input type="hidden" name="sesskey" value="' . sesskey() . '"><input type="hidden" name="action" value="approvecode">'
        . '<span><b>Duyệt hàng loạt theo mã lớp</b><br><small>Chọn mã, mọi đơn đang chờ có mã đó được duyệt cùng lúc (ví dụ: học sinh cô ABC).</small></span>'
        . '<select name="codeid" class="form-select">' . $opts . '</select>'
        . '<button class="edtech-btn edtech-btn--primary" type="submit">Duyệt theo mã</button></form>';
}

// Excel: tải về theo bộ lọc, điền cột Duyệt, tải lên.
$exporturl = new moodle_url($baseurl, ['action' => 'export']);
echo '<div class="edt-req__excel">'
    . '<div><b>Duyệt nhanh bằng Excel</b><small>1. Tải danh sách theo bộ lọc. 2. Điền cột <b>Duyệt</b>: CÓ hoặc KHÔNG (để trống là bỏ qua). '
    . '3. Tải file lên, xem trước rồi áp dụng.</small></div>'
    . html_writer::link($exporturl, '⬇ Tải Excel (' . count($rows) . ' đơn)', ['class' => 'edtech-btn edtech-btn--ghost'])
    . '<form method="post" enctype="multipart/form-data" action="' . $baseurl->out(false) . '" class="edt-req__upload">'
    . '<input type="hidden" name="sesskey" value="' . sesskey() . '"><input type="hidden" name="action" value="upload">'
    . '<input type="file" name="decisions" accept=".xlsx,.csv,.ods" required class="form-control">'
    . '<button class="edtech-btn edtech-btn--primary" type="submit">Tải lên và xem trước</button></form></div>';

if (!$rows) {
    echo '<div class="edt-req__empty">Không có đơn nào khớp bộ lọc.</div>';
} else {
    echo '<form method="post" action="' . $baseurl->out(false) . '" id="edt-req-form">'
        . '<input type="hidden" name="sesskey" value="' . sesskey() . '">';
    echo '<div class="edt-req__tablewrap"><table class="generaltable edt-req__table"><thead><tr>'
        . '<th><input type="checkbox" id="edt-req-all" aria-label="Chọn tất cả"></th><th>Học viên</th><th>Khoá</th><th>Biết khoá qua</th>'
        . '<th>Mã lớp</th><th>Ghi chú</th><th>Ngày gửi</th><th>Trạng thái</th></tr></thead><tbody>';
    foreach ($rows as $r) {
        $st = (int) $r->status;
        $canact = in_array($st, [requests::PENDING, requests::WAITLIST, requests::REJECTED], true);
        echo '<tr><td>' . ($canact ? '<input type="checkbox" name="ids[]" value="' . (int) $r->id . '" aria-label="Chọn đơn ' . (int) $r->id . '">' : '')
            . '</td><td><b>' . s(trim($r->lastname . ' ' . $r->firstname)) . '</b><small>' . s($r->email) . '</small></td>'
            . '<td>' . format_string($r->coursename) . '</td>'
            . '<td>' . s(requests::SOURCES[$r->source] ?? '—') . '</td>'
            . '<td>' . ($r->code !== '' ? '<b>' . s($r->code) . '</b>' : '<span class="text-muted">—</span>') . '</td>'
            . '<td class="edt-req__note">' . ($r->note !== null && $r->note !== '' ? s($r->note) : '<span class="text-muted">—</span>') . '</td>'
            . '<td>' . userdate((int) $r->timecreated, '%d/%m/%Y<br>%H:%M') . '</td>'
            . '<td><span class="edt-req__chip edt-req__chip--' . $statusclass[$st] . '">' . requests::STATUS[$st] . '</span>'
            . ($r->auto ? '<small>Tự duyệt</small>' : '')
            . ($st === requests::REJECTED && $r->reason !== '' ? '<small>' . s($r->reason) . '</small>' : '') . '</td></tr>';
    }
    echo '</tbody></table></div>';
    echo '<div class="edt-req__actions">'
        . '<button class="edtech-btn edtech-btn--primary" type="submit" name="action" value="approve">✓ Duyệt đã chọn</button>'
        . '<input type="text" name="reason" class="form-control" maxlength="250" placeholder="Lời nhắn khi từ chối (không bắt buộc)">'
        . '<button class="edtech-btn edtech-btn--ghost edt-req__no" type="submit" name="action" value="reject">✕ Từ chối đã chọn</button>'
        . '</div></form>';
    if ($open) {
        echo '<form method="post" action="' . $baseurl->out(false) . '" class="edt-req__all" '
            . 'onsubmit="return confirm(\'Duyệt tất cả ' . count($open) . ' đơn đang lọc?\')">'
            . '<input type="hidden" name="sesskey" value="' . sesskey() . '"><input type="hidden" name="action" value="approveall">'
            . '<span>Bộ lọc đang có <b>' . count($open) . '</b> đơn chưa duyệt.</span>'
            . '<button class="edtech-btn edtech-btn--soft" type="submit">Duyệt tất cả ' . count($open) . ' đơn đang lọc</button></form>';
    }
}
echo '</div>';
echo '<script>(function(){var a=document.getElementById("edt-req-all");if(!a)return;a.addEventListener("change",function(){'
    . 'document.querySelectorAll("#edt-req-form input[name=\'ids[]\']").forEach(function(c){c.checked=a.checked;});});})();</script>';
echo $OUTPUT->footer();
