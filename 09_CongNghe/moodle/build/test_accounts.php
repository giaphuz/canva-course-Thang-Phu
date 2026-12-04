<?php
// Tạo/cập nhật tài khoản kiểm thử cho bản demo (chỉ dùng trên máy này). Mật khẩu đọc từ biến môi trường,
// lưu trong 09_CongNghe/moodle/.env (không đưa lên GitHub).
//
//   set EDTECH_TEST_STUDENT_PASS=...   (hoặc đọc từ .env)
//   php build/test_accounts.php [--reset]   --reset: xoá tiến độ của hv_demo để thử lại từ đầu như người mới
//
// Tài khoản: hv_demo (học viên mới, ghi danh khoá 5).

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->libdir . '/enrollib.php');

$pass = getenv('EDTECH_TEST_STUDENT_PASS');
if (!$pass) {
    cli_error('Thiếu EDTECH_TEST_STUDENT_PASS');
}
$courseid = 5;
$user = $DB->get_record('user', ['username' => 'hv_demo', 'deleted' => 0]);
if (!$user) {
    $id = user_create_user((object) [
        'username' => 'hv_demo', 'auth' => 'manual', 'confirmed' => 1, 'mnethostid' => $CFG->mnet_localhost_id,
        'firstname' => 'Minh', 'lastname' => 'Học viên Demo', 'email' => 'hv_demo@example.com', 'lang' => 'vi',
        'password' => $pass, 'description' => 'Tài khoản kiểm thử bản demo.',
    ], true, false);
    $user = core_user::get_user($id);
    mtrace('Đã tạo hv_demo');
} else {
    update_internal_user_password($user, $pass);
    mtrace('Đã đặt lại mật khẩu hv_demo');
}
$instance = $DB->get_record('enrol', ['courseid' => $courseid, 'enrol' => 'manual'], '*', MUST_EXIST);
$role = $DB->get_record('role', ['shortname' => 'student']);
enrol_get_plugin('manual')->enrol_user($instance, $user->id, $role->id);

if (in_array('--reset', $argv)) {
    \core\session\manager::set_user(get_admin());
    $course = get_course($courseid);
    $DB->delete_records('course_modules_completion', ['userid' => $user->id]);
    $DB->delete_records('course_modules_viewed', ['userid' => $user->id]);
    foreach (['local_edtech_state', 'local_edtech_day', 'local_edtech_srs', 'local_edtech_stars'] as $t) {
        $DB->delete_records($t, ['userid' => $user->id]);
    }
    $DB->delete_records('feedback_completed', ['userid' => $user->id]);
    $DB->delete_records_select('choice_answers', 'userid = ?', [$user->id]);
    $DB->delete_records('interactivevideo_completion', ['userid' => $user->id]);
    $DB->delete_records('badge_issued', ['userid' => $user->id]);
    unset_user_preference('local_edtech_toasts', $user);
    \cache_helper::purge_by_event('changesincompletion');
    rebuild_course_cache($courseid, true);
    mtrace('Đã xoá tiến độ của hv_demo');
}
mtrace('Xong: hv_demo (id ' . $user->id . ')');
