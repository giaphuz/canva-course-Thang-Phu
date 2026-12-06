<?php
// Đưa câu hỏi trong video tương tác vào Ôn tập nhanh: tạo bản sao mỗi câu (trắc nghiệm một đáp án) trong ngân hàng câu hỏi
// chung của khoá, idnumber = "ivq-<mã nội dung H5P>" để local_edtech\local\stars tìm ra khi học viên trả lời trong video.
// Chạy lại nhiều lần được (câu đã có thì bỏ qua). Chạy sau build_course.php (cần gói H5P của câu hỏi đã có):
//
//   C:\wamp64\bin\php\php8.3.28\php.exe -d max_input_vars=5000 09_CongNghe\moodle\build\cau_hoi_video_on_tap.php

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/format.php');
require_once($CFG->dirroot . '/question/format/gift/format.php');

use core_question\local\bank\question_bank_helper;

\core\session\manager::set_user(get_admin());
$course = get_course(\local_edtech\local\util::courseid());
$cm = question_bank_helper::get_default_open_instance_system_type($course, true);
$context = context_module::instance($cm->id);
$category = question_get_default_category($context->id, true);
$coursectx = context_course::instance($course->id);

$esc = fn(string $s): string => addcslashes($s, '~=#{}:');
$made = 0;
foreach (require(__DIR__ . '/cau_hoi_video_data.php') as $list) {
    foreach ($list as $q) {
        $title = 'Câu hỏi video ' . $q['name'];
        $contentid = $DB->get_field('contentbank_content', 'id', ['contextid' => $coursectx->id, 'name' => $title]);
        if (!$contentid) {
            mtrace("Thiếu gói H5P '$title' (chạy build_course.php trước), bỏ qua.");
            continue;
        }
        $idnumber = 'ivq-' . $contentid;
        if ($DB->record_exists('question_bank_entries', ['questioncategoryid' => $category->id, 'idnumber' => $idnumber])) {
            continue;
        }
        $gift = '::' . $esc($title) . '::' . $esc($q['q']) . " {\n";
        foreach ($q['a'] as [$text, $right, $feedback]) {
            $gift .= ($right ? '=' : '~') . $esc($text) . ($feedback !== '' ? '#' . $esc($feedback) : '') . "\n";
        }
        $gift .= "}\n";
        $file = make_request_directory() . '/q.gift';
        file_put_contents($file, $gift);

        $format = new qformat_gift();
        $format->setCategory($category);
        $format->setContexts([$context]);
        $format->setCourse($course);
        $format->setFilename($file);
        $format->setRealfilename('q.gift');
        $format->setMatchgrades('error');
        $format->setCatfromfile(false);
        $format->setContextfromfile(false);
        $format->setStoponerror(true);
        ob_start();
        $ok = $format->importpreprocess() && $format->importprocess() && $format->importpostprocess();
        $log = ob_get_clean();
        if (!$ok || empty($format->questionids)) {
            mtrace("Lỗi nhập '$title':\n" . strip_tags($log));
            continue;
        }
        $entry = $DB->get_field('question_versions', 'questionbankentryid', ['questionid' => reset($format->questionids)]);
        $DB->set_field('question_bank_entries', 'idnumber', $idnumber, ['id' => $entry]);
        mtrace("+ $title ($idnumber)");
        $made++;
    }
}
mtrace("Xong: tạo $made câu trong ngân hàng '" . format_string($category->name) . "'.");

// Ghi bù thẻ ôn cho người đã trả lời câu hỏi trong video từ trước (thẻ đã có thì giữ nguyên lịch ôn).
$synced = 0;
$cms = $DB->get_records_sql("SELECT cm.id, cm.instance FROM {course_modules} cm JOIN {modules} m ON m.id = cm.module
                              WHERE m.name = 'interactivevideo' AND cm.course = ?", [$course->id]);
foreach ($cms as $ivcm) {
    $users = $DB->get_fieldset_select('interactivevideo_completion', 'DISTINCT userid', 'cmid IN (?, ?)', [$ivcm->instance, $ivcm->id]);
    foreach ($users as $userid) {
        \local_edtech\local\stars::sync_video_questions((int) $userid, (int) $ivcm->id);
        $synced++;
    }
}
mtrace("Đã ghi bù thẻ ôn từ câu hỏi video: $synced lượt (người × video).");
