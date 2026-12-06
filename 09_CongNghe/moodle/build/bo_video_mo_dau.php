<?php
// Bỏ mục "⑤ Video mở đầu khoá học" khỏi khoá Canva, giữ nguyên 2 diễn đàn (Hỏi đáp, Phòng tranh):
//  - bài ⑥ Tự kiểm tra đầu vào đổi điều kiện mở từ "xong video" sang "xong ④ Chọn lộ trình", đánh lại số thành ⑤;
//  - dòng giới thiệu các bước ở nhãn chào mừng bỏ bước video và đánh lại số;
//  - xoá hoạt động video (vào thùng rác khoá học, khôi phục được trong 7 ngày).
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe\moodle\build\bo_video_mo_dau.php
// Chạy lại không sao (không còn gì để làm thì báo "đã bỏ trước đó").

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->dirroot . '/course/lib.php');
\core\session\manager::set_user(get_admin());

$courseid = (int) $DB->get_field('course', 'id', ['shortname' => 'CANVA-EDTECH-01'], MUST_EXIST);
$video = $DB->get_record('course_modules', ['course' => $courseid, 'idnumber' => 'edtech_iv_v1']);
$tkdv = $DB->get_record('course_modules', ['course' => $courseid, 'idnumber' => 'edtech_tkdv'])
    ?: $DB->get_record_sql("SELECT cm.* FROM {course_modules} cm JOIN {modules} m ON m.id = cm.module AND m.name = 'scorm'
                             JOIN {scorm} s ON s.id = cm.instance WHERE cm.course = ? AND s.reference = 'scorm_tkdv.zip'", [$courseid], IGNORE_MULTIPLE);
$path = $DB->get_record_sql("SELECT cm.* FROM {course_modules} cm JOIN {modules} m ON m.id = cm.module AND m.name = 'choice'
                              WHERE cm.course = ? ORDER BY cm.id", [$courseid], IGNORE_MULTIPLE);
if (!$video) {
    mtrace('Video mở đầu đã bỏ trước đó.');
}

// 1. Bài tự kiểm tra: mở sau khi xong bước chọn lộ trình; đánh số lại.
if ($tkdv && $path) {
    $avail = json_encode(['op' => '&', 'c' => [['type' => 'completion', 'cm' => (int) $path->id, 'e' => 1]], 'showc' => [true]]);
    $DB->set_field('course_modules', 'availability', $avail, ['id' => $tkdv->id]);
    $DB->set_field('scorm', 'name', '⑤ Bài tự kiểm tra đầu vào: bạn đang ở mức nào?', ['id' => $tkdv->instance]);
    mtrace('Bài tự kiểm tra: điều kiện mở = xong ④, đã đổi tên thành ⑤.');
}

// 2. Nhãn chào mừng: bỏ bước video.
foreach ($DB->get_records('label', ['course' => $courseid]) as $label) {
    $new = str_replace('<span>⑤ Xem video mở đầu</span><span>⑥ Tự kiểm tra đầu vào</span>', '<span>⑤ Tự kiểm tra đầu vào</span>', $label->intro);
    if ($new !== $label->intro) {
        $DB->set_field('label', 'intro', $new, ['id' => $label->id]);
        mtrace('Nhãn chào mừng: đã sửa dòng các bước.');
    }
}

// 3. Xoá hoạt động video (vào thùng rác khoá học).
if ($video) {
    course_delete_module((int) $video->id);
    mtrace('Đã xoá hoạt động video mở đầu (còn trong thùng rác khoá học).');
}
rebuild_course_cache($courseid, true);
mtrace('Xong.');
