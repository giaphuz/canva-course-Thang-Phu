<?php
// Đưa video bài học bản thật lên khoá (thay bản DEMO) mà không mất tiến độ của học viên:
//   - thay tệp MP4, thời lượng; dựng lại mục lục theo mốc cảnh trong bài soạn;
//   - câu hỏi trong video: giữ nguyên mã (tiến độ, sao, thẻ ôn vẫn còn), dời tới mốc mới, thay nội dung gói H5P
//     và bản sao trong ngân hàng câu hỏi (Ôn tập nhanh);
//   - lời thoại + phụ đề (WebVTT có mốc từng chữ).
// Chuẩn bị (xem đầu từng tệp):
//   python 09_CongNghe/tools/video_whisper.py    <mp4> <words.json>
//   python 09_CongNghe/tools/video_transcript.py <bài soạn.docx> <words.json> <mp4> <vtt> <json>
//
//   C:\wamp64\bin\php\php8.3.28\php.exe -d max_input_vars=5000 09_CongNghe\moodle\build\video_bai.php 01

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->libdir . '/filelib.php');

$VIDEOS = [
    '01' => [
        'idnumber' => 'edtech_iv_01', 'base' => '04_VideoHoanChinh/M00/B0.1_ThaoTacNen_v1',
        'chapters' => [
            'D01' => 'Mở đầu: tấm thiệp cuối bài', 'D02' => 'Sáu bước thực hiện', 'D03' => 'Bước 1 · Tìm mẫu',
            'D04' => 'Làm quen giao diện', 'D05' => 'Bước 2 · Thay chữ và ảnh', 'D08' => 'Bước 3 · Sắp xếp lớp, khóa nền',
            'D12' => 'Bước 4 · Thước kẻ và đường căn', 'D14' => 'Bước 5 · Nhóm và phím tắt', 'D15' => 'Bước 6 · Tải PNG và PDF',
            'D17' => 'Lỗi thường gặp', 'D18' => 'Tự kiểm tra', 'D19' => 'Tổng kết',
        ],
    ],
];

$vid = $argv[1] ?? '';
if (!isset($VIDEOS[$vid])) {
    cli_error('Dùng: video_bai.php ' . implode('|', array_keys($VIDEOS)));
}
$v = $VIDEOS[$vid];
\core\session\manager::set_user(get_admin());
$root = realpath(__DIR__ . '/../../..');
$base = "$root/{$v['base']}";
$meta = json_decode(file_get_contents("$base.json"), true);
$vtt = file_get_contents("$base.vtt");
$cm = $DB->get_record('course_modules', ['idnumber' => $v['idnumber']], '*', MUST_EXIST);
$iv = $DB->get_record('interactivevideo', ['id' => $cm->instance], '*', MUST_EXIST);
$mctx = context_module::instance($cm->id);
$coursectx = context_course::instance($cm->course);
$fs = get_file_storage();
$now = time();

// 1. Tệp video.
$fs->delete_area_files($mctx->id, 'mod_interactivevideo', 'video', 0);
$fs->create_file_from_pathname(['contextid' => $mctx->id, 'component' => 'mod_interactivevideo', 'filearea' => 'video',
    'itemid' => 0, 'filepath' => '/', 'filename' => basename("$base.mp4")], "$base.mp4");
$DB->update_record('interactivevideo', (object) ['id' => $iv->id, 'starttime' => 0, 'endtime' => $meta['duration'],
    'timemodified' => $now]);
mtrace('Video: ' . basename("$base.mp4") . ' (' . gmdate('i:s', (int) $meta['duration']) . ')');

// 2. Mục lục: bắt đầu sớm 0,3 giây so với câu đầu của cảnh; cảnh đầu tính từ 0 (gồm phần mở).
$DB->delete_records('interactivevideo_items', ['annotationid' => $iv->id, 'type' => 'chapter']);
$first = true;
foreach ($v['chapters'] as $scene => $title) {
    $t = $first ? 0.1 : max(0.1, $meta['scenes'][$scene] - 0.3);
    $first = false;
    $DB->insert_record('interactivevideo_items', (object) [
        'courseid' => $cm->course, 'cmid' => $cm->id, 'annotationid' => $iv->id, 'contextid' => $mctx->id,
        'timestamp' => round($t, 2), 'title' => $title, 'xp' => 0, 'displayoptions' => 'popup', 'type' => 'chapter',
        'hascompletion' => 0, 'completiontracking' => 'none', 'timecreated' => $now, 'timemodified' => $now,
        'advanced' => json_encode(['visiblebeforecompleted' => 1, 'visibleaftercompleted' => 1, 'clickablebeforecompleted' => 1,
            'clickableaftercompleted' => 1]),
    ]);
    mtrace(sprintf('  mục lục %s %s', gmdate('i:s', (int) $t), $title));
}

// 3. Câu hỏi: hiện ngay trước cảnh 'at' (cảnh vừa dạy vừa kết thúc).
require_once(__DIR__ . '/h5p_mc.php');
$cb = new \core_contentbank\contentbank();
$data = require(__DIR__ . '/cau_hoi_video_data.php');
foreach ($data[$vid] as $q) {
    $title = 'Câu hỏi video ' . $q['name'];
    $content = $DB->get_record('contentbank_content', ['contextid' => $coursectx->id, 'name' => $title], '*', MUST_EXIST);
    $t = round($meta['scenes'][$q['at']] - 0.4, 2);
    $DB->set_field('interactivevideo_items', 'timestamp', $t, ['annotationid' => $iv->id, 'contentid' => $content->id]);
    $DB->set_field('interactivevideo_items', 'title', 'Câu hỏi: ' . $q['name'], ['annotationid' => $iv->id, 'contentid' => $content->id]);
    // Gói H5P mới (cùng mã nội dung).
    $tmp = make_request_directory() . '/q.h5p';
    edtech_make_h5p_mc($tmp, $q['name'], $q['q'], $q['a']);
    $draft = file_get_unused_draft_itemid();
    $file = $fs->create_file_from_pathname(['contextid' => context_user::instance($USER->id)->id, 'component' => 'user',
        'filearea' => 'draft', 'itemid' => $draft, 'filepath' => '/', 'filename' => 'q.h5p'], $tmp);
    $cb->get_content_from_id($content->id)->import_file($file);
    // Bản sao trong ngân hàng câu hỏi (Ôn tập nhanh): cập nhật chữ câu hỏi và 4 đáp án theo thứ tự.
    $qid = $DB->get_field_sql("SELECT qv.questionid FROM {question_bank_entries} qbe
        JOIN {question_versions} qv ON qv.questionbankentryid = qbe.id
       WHERE qbe.idnumber = ? ORDER BY qv.version DESC", ['ivq-' . $content->id], IGNORE_MULTIPLE);
    if ($qid) {
        $DB->set_field('question', 'questiontext', '<p>' . s($q['q']) . '</p>', ['id' => $qid]);
        $answers = array_values($DB->get_records('question_answers', ['question' => $qid], 'id'));
        foreach ($q['a'] as $k => [$text, $right, $feedback]) {
            if (isset($answers[$k])) {
                $DB->update_record('question_answers', (object) ['id' => $answers[$k]->id, 'answer' => '<p>' . s($text) . '</p>',
                    'fraction' => $right ? 1 : 0, 'feedback' => $feedback !== '' ? '<p>' . s($feedback) . '</p>' : '']);
            }
        }
        question_bank::notify_question_edited($qid);
    }
    mtrace(sprintf('  câu hỏi %s %s', gmdate('i:s', (int) $t), $q['name']));
}
cache::make('mod_interactivevideo', 'iv_items_by_cmid')->delete($iv->id);

// 4. Lời thoại và phụ đề.
\local_edtech\local\transcript::save($cm->id, $vtt);
mtrace('Lời thoại: ' . count(\local_edtech\local\transcript::parse($vtt)) . ' câu');
rebuild_course_cache($cm->course, true);
mtrace('Xong.');
