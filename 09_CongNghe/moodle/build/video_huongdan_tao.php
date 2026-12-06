<?php
// Tạo hoạt động "② Video hướng dẫn sử dụng khoá học" (video tương tác) ngay sau trang ② ở mục "Mở đầu khoá học".
// Chỉ tạo khung (video tạm, ảnh bìa, cài đặt giống video bài 0.1 và 0.2); phần còn lại do video_bai.php làm:
//   C:\wamp64\bin\php\php8.3.28\php.exe -d max_input_vars=5000 09_CongNghe\moodle\build\video_huongdan_tao.php
//   C:\wamp64\bin\php\php8.3.28\php.exe -d max_input_vars=5000 09_CongNghe\moodle\build\video_bai.php hd
//   C:\wamp64\bin\php\php8.3.28\php.exe -d max_input_vars=5000 09_CongNghe\moodle\build\cau_hoi_video_on_tap.php
// Chạy lại không sao (đã có hoạt động thì bỏ qua).

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/modlib.php');
require_once($CFG->libdir . '/filelib.php');
\core\session\manager::set_user(get_admin());

$courseid = (int) $DB->get_field('course', 'id', ['shortname' => 'CANVA-EDTECH-01'], MUST_EXIST);
$root = realpath(__DIR__ . '/../../..');
$base = "$root/04_VideoHoanChinh/MV/V0_HuongDanSuDungKhoaHoc_v1";
$exist = $DB->get_record('course_modules', ['course' => $courseid, 'idnumber' => 'edtech_iv_hd', 'deletioninprogress' => 0]);
if ($exist && getenv('HD_MOVE') !== '1') {
    mtrace('Hoạt động đã có.');
    return;
}
$meta = json_decode(file_get_contents("$base.json"), true);
$draft = function(string $path) use ($USER) {
    $itemid = file_get_unused_draft_itemid();
    get_file_storage()->create_file_from_pathname(['contextid' => context_user::instance($USER->id)->id, 'component' => 'user',
        'filearea' => 'draft', 'itemid' => $itemid, 'filepath' => '/', 'filename' => basename($path)], $path);
    return $itemid;
};
$intro = '<p>Video 6 phút: tham quan màn hình học, video tương tác và phụ đề, sao và XP, ôn tập nhanh, chuỗi ngày học, '
    . 'bảng xếp hạng, huy hiệu, chứng nhận và nơi nhờ giúp đỡ. Có 3 câu hỏi trong video.</p>';
$mi = $exist ? (object) ['coursemodule' => $exist->id] : create_module((object) [
    'modulename' => 'interactivevideo', 'course' => $courseid, 'section' => 0, 'visible' => 1,
    'name' => '② Video hướng dẫn: sử dụng khoá học và các tính năng', 'introeditor' => ['text' => $intro, 'format' => FORMAT_HTML,
        'itemid' => file_get_unused_draft_itemid()], 'intro' => $intro, 'introformat' => FORMAT_HTML, 'cmidnumber' => 'edtech_iv_hd',
    'source' => 'file', 'video' => $draft("$base.mp4"), 'videourl' => '', 'type' => 'html5video',
    'starttime' => 0, 'endtime' => (float) $meta['duration'], 'grade' => 100, 'displayasstartscreen' => 0,
    'endscreentext' => ['text' => '<p>Xong video! Quay lại khoá học và bấm Tiếp tục học nhé.</p>', 'format' => FORMAT_HTML,
        'itemid' => file_get_unused_draft_itemid()],
    'usecustomposterimage' => 1, 'posterimagefile' => $draft("$root/06_TaiNguyenChung/Thumbnail/V0_HuongDanSuDung_Thumbnail_v1.png"),
    'showposterimage' => 1, 'showname' => 1, 'showprogressbar' => 1, 'showcompletionrequirements' => 1, 'aligncenter' => 1,
    'usefixedratio' => 1, 'cardsize' => 'large', 'darkmode' => 0,
    'completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionpercentage' => 100, 'extendedcompletion' => '{}',
]);
// Đặt ngay sau trang ② (cm "② Hướng dẫn sử dụng khoá học...").
$guide = $DB->get_record_sql("SELECT cm.id FROM {course_modules} cm JOIN {modules} m ON m.id = cm.module AND m.name = 'page'
                               JOIN {page} p ON p.id = cm.instance WHERE cm.course = ? AND " . $DB->sql_like('p.name', '?'),
    [$courseid, '② %'], IGNORE_MULTIPLE);
if ($guide) {
    $seq = array_map('intval', explode(',', $DB->get_field('course_sections', 'sequence', ['course' => $courseid, 'section' => 0])));
    $pos = array_search((int) $guide->id, $seq);
    $next = $seq[$pos + 1] ?? 0;
    if ($next && $next !== (int) $mi->coursemodule) {
        \core_courseformat\formatactions::cm($courseid)->move_before((int) $mi->coursemodule, $next);
    }
}
// Khoá giống các bài khác: mở khi đã xong trang ② (video chỉ để xem thêm, không chặn mục ③).
if ($guide) {
    $DB->set_field('course_modules', 'availability', json_encode(['op' => '&',
        'c' => [['type' => 'completion', 'cm' => (int) $guide->id, 'e' => 1]], 'showc' => [true]]), ['id' => (int) $mi->coursemodule]);
}
rebuild_course_cache($courseid, true);
mtrace('Đã tạo hoạt động cm' . $mi->coursemodule . ' sau trang ②.');
