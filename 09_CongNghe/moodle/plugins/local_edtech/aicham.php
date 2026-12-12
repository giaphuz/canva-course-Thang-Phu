<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * AI nhận xét bài nộp (Gemini). Học viên tải ảnh xuất từ Canva, nhận điểm tham khảo và gợi ý sửa.
 * Điểm này không vào sổ điểm; điểm chính thức do người chấm quyết định.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\aicham;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

require_login(null, false);
if (isguestuser()) {
    redirect(new moodle_url('/login/index.php'));
}
$courseid = util::courseid();
$context = context_course::instance($courseid);
if (!is_enrolled($context, $USER, '', true) && !has_capability('local/edtech:viewallboards', $context)) {
    throw new \moodle_exception('Bạn cần là học viên của khoá để dùng trang này.', 'local_edtech');
}

$PAGE->set_url(new moodle_url('/local/edtech/aicham.php'));
$PAGE->set_context($context);
$PAGE->set_pagelayout('standard');
$PAGE->set_title('AI nhận xét bài nộp');
$PAGE->set_heading('AI nhận xét bài nộp');

$enabled = (bool) get_config('local_edtech', 'aienabled') && (string) get_config('local_edtech', 'geminikey') !== '';
$kinds = aicham::kinds();
$result = null;
$error = '';
$kind = optional_param('kind', 'module', PARAM_ALPHA);

if ($enabled && data_submitted() && confirm_sesskey()) {
    try {
        if (!isset($kinds[$kind])) {
            throw new \moodle_exception('Loại bài không hợp lệ.', 'local_edtech');
        }
        if (!optional_param('consent', 0, PARAM_BOOL)) {
            throw new \moodle_exception('Bạn cần tích ô đồng ý gửi ảnh tới Google Gemini.', 'local_edtech');
        }
        $peruser = (int) get_config('local_edtech', 'aiperuser');
        $perday = (int) get_config('local_edtech', 'aiperday');
        if ($peruser > 0 && aicham::count_recent((int) $USER->id) >= $peruser) {
            throw new \moodle_exception('Bạn đã dùng hết ' . $peruser . ' lượt nhận xét trong 24 giờ. Hãy sửa bài rồi thử lại vào ngày mai, hoặc nhờ giáo viên chấm.', 'local_edtech');
        }
        if ($perday > 0 && aicham::count_recent() >= $perday) {
            throw new \moodle_exception('Hôm nay AI đã nhận xét đủ số bài cho phép. Hãy quay lại sau hoặc nhờ giáo viên chấm.', 'local_edtech');
        }
        $path = $_FILES['image']['tmp_name'] ?? '';
        if (empty($_FILES['image']) || ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($path)) {
            throw new \moodle_exception('Chưa chọn ảnh, hoặc ảnh tải lên không thành công (tối đa 4 MB).', 'local_edtech');
        }
        $bytes = file_get_contents($path);
        $model = (string) (get_config('local_edtech', 'geminimodel') ?: 'gemini-2.5-flash');
        // Ghi trước một dòng giữ chỗ để hai lần gửi đồng thời không vượt giới hạn; cập nhật sau khi có kết quả.
        $rec = (object) ['userid' => $USER->id, 'kind' => $kind, 'score' => 0, 'needsreview' => 1, 'model' => $model,
            'result' => null, 'timecreated' => time()];
        $rec->id = $DB->insert_record('local_edtech_aicham', $rec);
        try {
            $result = aicham::grade($kind, $bytes, (string) get_config('local_edtech', 'geminikey'), $model);
        } catch (\Throwable $e) {
            $DB->delete_records('local_edtech_aicham', ['id' => $rec->id]); // Lỗi hệ thống không tính vào lượt của học viên.
            throw $e;
        }
        $rec->score = $result['score'];
        $rec->needsreview = (int) $result['needsreview'];
        $rec->result = json_encode($result, JSON_UNESCAPED_UNICODE);
        $DB->update_record('local_edtech_aicham', $rec);
    } catch (\moodle_exception $e) {
        $error = $e->getMessage();
    }
}

echo $OUTPUT->header();
echo html_writer::tag('p', 'Nộp ảnh bài làm của bạn (xuất từ Canva) để AI nhận xét theo bảng tiêu chí, trước khi nộp cho giáo viên. '
    . 'Đây chỉ là <b>gợi ý để bạn tự sửa</b>: điểm AI không thay điểm của người chấm và không vào sổ điểm.');

if (!$enabled) {
    echo $OUTPUT->notification('Tính năng AI nhận xét chưa được bật. Hãy nhờ quản trị viên bật trong Quản trị › Plugin › Khoá Canva.', 'info');
    echo $OUTPUT->footer();
    exit;
}
if ($error !== '') {
    echo $OUTPUT->notification(s($error), 'error');
}

if ($result) {
    $title = 'Điểm tham khảo: ' . $result['score'] . '/100 · ' . s($kinds[$kind]);
    echo html_writer::tag('h3', $title);
    if ($result['needsreview']) {
        echo $OUTPUT->notification('Cần người chấm xem lại: ' . s($result['reason']) . '.', 'warning');
    }
    if ($result['note'] !== '') {
        echo html_writer::tag('p', s($result['note']));
    }
    $table = new html_table();
    $table->head = ['Tiêu chí', 'Điểm', 'AI thấy gì', 'Nên sửa'];
    foreach ($result['criteria'] as $c) {
        $learn = ($c['level'] < 3 && $c['relearn']) ? html_writer::tag('small', ' (ôn lại: ' . s($c['relearn']) . ')', ['class' => 'text-muted']) : '';
        $table->data[] = [s($c['name']), $c['points'] . '/' . $c['max'], s($c['evidence']), s($c['suggestion']) . $learn];
    }
    echo html_writer::table($table);
    echo html_writer::tag('p', 'AI có thể nhận xét sai. Hãy xem như ý kiến của một người bạn nhìn thoáng qua, và đối chiếu với bảng tiêu chí và bài giảng.',
        ['class' => 'text-muted']);
    echo html_writer::tag('hr', '');
}

$left = max(0, (int) get_config('local_edtech', 'aiperuser') - aicham::count_recent((int) $USER->id));
echo html_writer::start_tag('form', ['method' => 'post', 'enctype' => 'multipart/form-data', 'action' => $PAGE->url->out(false)]);
echo html_writer::empty_tag('input', ['type' => 'hidden', 'name' => 'sesskey', 'value' => sesskey()]);
echo html_writer::div(html_writer::tag('label', 'Loại bài', ['for' => 'kind']) . ' ' .
    html_writer::select($kinds, 'kind', $kind, false, ['id' => 'kind']), 'mb-3');
echo html_writer::div(html_writer::tag('label', 'Ảnh PNG, JPG hoặc WebP, tối đa 4 MB, cạnh ngắn từ 400px', ['for' => 'image']) . '<br>' .
    html_writer::empty_tag('input', ['type' => 'file', 'name' => 'image', 'id' => 'image', 'accept' => 'image/png,image/jpeg,image/webp', 'required' => 'required']), 'mb-3');
echo html_writer::div(html_writer::empty_tag('input', ['type' => 'checkbox', 'name' => 'consent', 'value' => 1, 'id' => 'consent', 'required' => 'required']) . ' ' .
    html_writer::tag('label', 'Tôi hiểu ảnh này sẽ được gửi tới Google Gemini (gói miễn phí). Google có thể dùng nội dung gửi qua gói này để cải thiện sản phẩm và có thể có người đọc duyệt. '
    . 'Tôi không gửi ảnh có thông tin cá nhân hay bí mật (tên, email, số điện thoại, CCCD).', ['for' => 'consent']), 'mb-3');
echo html_writer::tag('p', 'Bạn còn ' . $left . ' lượt trong 24 giờ.', ['class' => 'text-muted']);
echo html_writer::empty_tag('input', ['type' => 'submit', 'class' => 'btn btn-primary', 'value' => 'Nhờ AI nhận xét']);
echo html_writer::end_tag('form');

// Giáo viên: các bài AI đánh dấu cần xem lại.
if (has_capability('local/edtech:viewallboards', $context)) {
    $rows = $DB->get_records_sql('SELECT a.*, u.firstname, u.lastname FROM {local_edtech_aicham} a JOIN {user} u ON u.id = a.userid
        WHERE a.result IS NOT NULL ORDER BY a.timecreated DESC', [], 0, 30);
    echo html_writer::tag('h3', 'Lượt chấm gần đây (giáo viên xem)', ['class' => 'mt-4']);
    $t = new html_table();
    $t->head = ['Thời gian', 'Học viên', 'Loại bài', 'Điểm AI (tham khảo)', 'Xem lại?'];
    foreach ($rows as $r) {
        $t->data[] = [userdate($r->timecreated, get_string('strftimedatetimeshort', 'langconfig')), fullname($r), s($kinds[$r->kind] ?? $r->kind),
            $r->score, $r->needsreview ? 'Có' : ''];
    }
    echo $rows ? html_writer::table($t) : html_writer::tag('p', 'Chưa có lượt nào.');
}
echo $OUTPUT->footer();
