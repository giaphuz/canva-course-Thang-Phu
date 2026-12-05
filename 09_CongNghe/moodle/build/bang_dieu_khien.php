<?php
// Bảng điều khiển: chỉ dùng khối gốc "Tổng quan về khoá học" của Moodle (hiện khoá mà tài khoản đã được ghi danh).
// Chạy lại nhiều lần được.
//
//   php 09_CongNghe/moodle/build/bang_dieu_khien.php
//
// Việc script làm:
//  1. Gỡ khối "Khoá học" (block_course_list) khỏi Bảng điều khiển mặc định nếu có, rồi đặt lại Bảng điều khiển của mọi
//     người theo mặc định (giống nút "Reset Dashboard for all users" của Moodle).
//  2. Ghi danh mọi admin của site làm "Giáo viên" (editingteacher) ở các khoá của CLB (khoá chính + khoá trong mục
//     Các khoá của CLB). Khối "Tổng quan về khoá học" chỉ hiện khoá đã ghi danh, nên đây là cách để admin thấy và mở
//     nhanh các khoá mình quản lý. Khoá tạo sau này: chạy lại script (hoặc tự ghi danh ở Người tham gia của khoá).
//  3. Gom khoá thử về chung danh mục với khoá chính và xoá danh mục trống (giữ trang "Tất cả khoá học" gọn).

define('CLI_SCRIPT', true);
$moodledir = getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle';
require($moodledir . '/config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/my/lib.php');
require_once($CFG->libdir . '/enrollib.php');

use local_edtech\local\requests;

\core\session\manager::set_user(get_admin());
$main = $DB->get_record('course', ['id' => \local_edtech\local\util::courseid()], '*', MUST_EXIST);

// 1. Gỡ khối "Khoá học" khỏi Bảng điều khiển mặc định.
$page = $DB->get_record('my_pages', ['userid' => null, 'name' => MY_PAGE_DEFAULT, 'private' => MY_PAGE_PRIVATE], '*', MUST_EXIST);
$sys = context_system::instance();
$blocks = $DB->get_records('block_instances', ['blockname' => 'course_list', 'parentcontextid' => $sys->id,
    'pagetypepattern' => 'my-index', 'subpagepattern' => $page->id]);
foreach ($blocks as $b) {
    blocks_delete_instance($b);
}
if ($blocks) {
    echo "Gỡ khối \"Khoá học\" khỏi Bảng điều khiển mặc định.\n";
}
my_reset_page_for_all_users(MY_PAGE_PRIVATE, 'my-index');
echo "Đặt lại Bảng điều khiển của mọi người theo mặc định.\n";

// 2. Admin làm Giáo viên ở các khoá của CLB.
$teacher = $DB->get_field('role', 'id', ['shortname' => 'editingteacher'], MUST_EXIST);
$courseids = array_unique(array_merge([(int) $main->id], array_map('intval', $DB->get_fieldset_select('local_edtech_coursecfg', 'courseid', '1 = 1'))));
$plugin = enrol_get_plugin('manual');
foreach (get_admins() as $admin) {
    // Bỏ tài khoản kiểm thử (kt_*): admin được ghi danh sẽ hiện là "Giáo viên" ở trang tìm khoá và danh sách khoá.
    if (strpos($admin->username, 'kt_') === 0) {
        continue;
    }
    foreach ($courseids as $cid) {
        if (!$DB->record_exists('course', ['id' => $cid])) {
            continue;
        }
        $ctx = context_course::instance($cid);
        if (is_enrolled($ctx, $admin->id) && user_has_role_assignment($admin->id, $teacher, $ctx->id)) {
            continue;
        }
        $plugin->enrol_user(requests::manual_instance($cid), $admin->id, $teacher);
        echo "Ghi danh {$admin->username} làm Giáo viên: " . format_string(get_course($cid)->fullname) . "\n";
    }
}

// 3. Danh mục gọn: khoá thử về chung danh mục với khoá chính, xoá danh mục trống.
$demo = $DB->get_records_select('course', $DB->sql_like('shortname', '?'), ['DEMO-CANVA-%'], '', 'id, category');
$move = array_keys(array_filter($demo, fn($c) => (int) $c->category !== (int) $main->category));
if ($move) {
    move_courses($move, $main->category);
    echo 'Chuyển ' . count($move) . " khoá thử về danh mục của khoá chính.\n";
}
set_config('defaultrequestcategory', $main->category);
foreach (\core_course_category::top()->get_children(['onlyvisible' => false]) as $c) {
    if ((int) $c->id !== (int) $main->category && !$c->get_courses_count() && !$c->get_children_count()) {
        $name = $c->name;
        $c->delete_full(false);
        echo "Xoá danh mục trống: {$name}\n";
    }
}
echo "Xong.\n";
