<?php
// Cài đặt giao diện trang khoá Canva (đợt "gọn gàng", 12/2026):
//   - Ẩn khối Level Up XP ("Cấp độ thiết kế") trên trang khoá và trang từng phần: cột phải đã có chuỗi ngày, sao, huy hiệu, bảng xếp hạng,
//     thêm khối XP là hai hệ điểm song song, học viên rối. Plugin vẫn cài, XP vẫn tính ngầm, bật lại được.
//
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe/moodle/build/giao_dien.php          (ẩn)
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe/moodle/build/giao_dien.php --hien   (hiện lại)
//
// Cách làm giống bấm "Ẩn khối" trong chế độ chỉnh sửa (bảng block_positions của Moodle).

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');

$courseid = 5;
$show = in_array('--hien', $argv ?? [], true);
$course = get_course($courseid);
$context = context_course::instance($courseid);
$pagetypes = ['course-view-' . $course->format, 'course-view-section-' . $course->format];

$blocks = $DB->get_records('block_instances', ['blockname' => 'xp', 'parentcontextid' => $context->id]);
foreach ($blocks as $b) {
  foreach ($pagetypes as $pagetype) {
    $pos = $DB->get_record('block_positions', ['blockinstanceid' => $b->id, 'contextid' => $context->id,
        'pagetype' => $pagetype, 'subpage' => '']);
    if ($pos) {
        $DB->set_field('block_positions', 'visible', $show ? 1 : 0, ['id' => $pos->id]);
    } else {
        $DB->insert_record('block_positions', ['blockinstanceid' => $b->id, 'contextid' => $context->id,
            'pagetype' => $pagetype, 'subpage' => '', 'visible' => $show ? 1 : 0,
            'region' => $b->defaultregion, 'weight' => $b->defaultweight]);
    }
    mtrace(($show ? 'Hiện' : 'Ẩn') . " khối XP #{$b->id} trên {$pagetype}.");
  }
}
if (!$blocks) {
    mtrace('Khoá không có khối XP.');
}

// Tắt tính năng "Năng lực" (competencies) của Moodle: khoá không dùng, chỉ để lại mục "Năng lực" trống trong menu
// "Xem thêm" và "Kế hoạch học tập" trong hồ sơ. Bật lại: Quản trị trang › Năng lực › Cài đặt năng lực › Bật.
set_config('enabled', $show ? 1 : 0, 'core_competency');
mtrace(($show ? 'Bật' : 'Tắt') . ' tính năng Năng lực.');

// Học viên không xem được "Danh sách thành viên" của khoá (tên, email, lần truy cập của người khác).
// Ghi đè quyền moodle/course:viewparticipants cho vai trò Học viên ngay trong khoá (cách chuẩn của Moodle:
// Khoá học › Danh sách thành viên › Quyền). Giáo viên, admin không đổi. Bảng xếp hạng vẫn hiện tên theo thiết kế.
$studentrole = $DB->get_field('role', 'id', ['shortname' => 'student'], MUST_EXIST);
assign_capability('moodle/course:viewparticipants', $show ? CAP_INHERIT : CAP_PREVENT, $studentrole, $context->id, true);
$context->mark_dirty();
mtrace(($show ? 'Cho' : 'Không cho') . ' học viên xem danh sách thành viên khoá.');
