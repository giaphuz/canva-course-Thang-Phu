<?php
// Khoá Canva chỉ dùng 3 vai trò: Admin (quản trị site), Giáo viên, Học viên. Chạy lại nhiều lần được.
//
//   php 09_CongNghe/moodle/build/vai_tro.php
//
// Việc script làm:
//  1. Ai đang là "Giáo viên trợ giảng" (teacher) trong khoá, hoặc "Người quản lý" (manager) / "Giáo viên biên soạn"
//     (coursecreator) ở danh mục chứa khoá hay cấp hệ thống, được chuyển thành "Giáo viên" (editingteacher) của khoá.
//  2. Giáo viên chỉ gán / ghi đè quyền / chuyển sang xem thử với vai trò Học viên (không tạo thêm giáo viên hay
//     vai trò khác). Thêm hoặc duyệt giáo viên là việc của Admin (trang Duyệt giáo viên).
//  3. Các vai trò khác của Moodle (Người quản lý, Trợ giảng, Giáo viên biên soạn) vẫn còn trong hệ thống nhưng
//     không ai giữ. Không xoá, vì Moodle cần chúng cho một số cài đặt mặc định.
//  Khách vãng lai, Thành viên xác thực, Người dùng trên trang chủ là vai trò nền của Moodle, không hiện với người dùng.

define('CLI_SCRIPT', true);
$moodledir = getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle';
require($moodledir . '/config.php');
require_once($CFG->libdir . '/accesslib.php');

\core\session\manager::set_user(get_admin());
$shortname = getenv('EDTECH_COURSE') ?: 'CANVA-EDTECH-01';
$course = $DB->get_record('course', ['shortname' => $shortname], '*', MUST_EXIST);
$coursectx = context_course::instance($course->id);
$catctx = context_coursecat::instance($course->category);
$sysctx = context_system::instance();

$roles = $DB->get_records_menu('role', null, '', 'shortname, id');
$teacher = (int) $roles['editingteacher'];
$student = (int) $roles['student'];

// 1. Gộp các vai trò thừa thành Giáo viên của khoá.
$manual = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'manual'], '*', MUST_EXIST);
$plugin = enrol_get_plugin('manual');
$moved = 0;
foreach (['teacher' => [$coursectx->id], 'manager' => [$catctx->id, $sysctx->id], 'coursecreator' => [$catctx->id, $sysctx->id]]
        as $old => $contextids) {
    if (empty($roles[$old])) {
        continue;
    }
    [$insql, $params] = $DB->get_in_or_equal($contextids);
    $params[] = $roles[$old];
    foreach ($DB->get_records_select('role_assignments', "contextid $insql AND roleid = ?", $params) as $ra) {
        if (is_siteadmin($ra->userid)) {
            continue;
        }
        if (!is_enrolled($coursectx, $ra->userid)) {
            $plugin->enrol_user($manual, $ra->userid, $teacher);
        }
        role_assign($teacher, $ra->userid, $coursectx->id);
        role_unassign($ra->roleid, $ra->userid, $ra->contextid, $ra->component, $ra->itemid);
        $moved++;
    }
}
echo "• Chuyển thành Giáo viên: $moved lượt gán vai trò\n";

// 2. Giáo viên chỉ được gán / ghi đè / chuyển sang vai trò Học viên.
foreach (['role_allow_assign' => 'allowassign', 'role_allow_override' => 'allowoverride', 'role_allow_switch' => 'allowswitch']
        as $table => $field) {
    $DB->delete_records_select($table, "roleid = ? AND $field <> ?", [$teacher, $student]);
    if (!$DB->record_exists($table, ['roleid' => $teacher, $field => $student])) {
        $DB->insert_record($table, (object) ['roleid' => $teacher, $field => $student]);
    }
}
echo "• Giáo viên chỉ gán được vai trò Học viên\n";

accesslib_clear_all_caches(true);
\cache_helper::purge_all();
echo "Xong. Vai trò đang dùng: Admin (" . count(explode(',', $CFG->siteadmins)) . " người), Giáo viên ("
    . count(get_role_users($teacher, $coursectx)) . "), Học viên (" . count(get_role_users($student, $coursectx)) . ").\n";
