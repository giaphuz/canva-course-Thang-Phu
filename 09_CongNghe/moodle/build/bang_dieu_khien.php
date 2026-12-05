<?php
// Bảng điều khiển hiện các khoá của CLB bằng khối có sẵn của Moodle "Khoá học" (block_course_list). Chạy lại nhiều lần được.
//
//   php 09_CongNghe/moodle/build/bang_dieu_khien.php
//
// Vì sao phải gom danh mục: khối "Khoá học" liệt kê thẳng tên từng khoá chỉ khi site có đúng 1 danh mục nhìn thấy được;
// có từ 2 danh mục trở lên thì nó chỉ hiện tên danh mục. Nên script:
//  1. Chuyển 3 khoá thử (DEMO-CANVA-*) về cùng danh mục với khoá Canva chính, xoá danh mục "Khoá thử nghiệm" nếu đã trống
//     (khoá thử vẫn có nhãn "Khoá thử" ở mục Các khoá của CLB).
//  2. Xoá danh mục trống khác (ví dụ "Danh mục 1" có sẵn khi cài), để cả admin cũng chỉ thấy 1 danh mục.
//  3. Thêm khối "Khoá học" vào đầu cột giữa của Bảng điều khiển mặc định, rồi đặt lại Bảng điều khiển của mọi người
//     theo mặc định (giống nút "Reset Dashboard for all users" của Moodle).
//     Người chưa vào khoá nào thấy danh sách mọi khoá; bấm vào khoá chưa được duyệt sẽ tới mục gửi đơn.
//     Người đã vào khoá thấy "Các khoá học của tôi" + link "Tất cả khoá học".

define('CLI_SCRIPT', true);
$moodledir = getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle';
require($moodledir . '/config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/my/lib.php');

\core\session\manager::set_user(get_admin());

$main = $DB->get_record('course', ['id' => \local_edtech\local\util::courseid()], '*', MUST_EXIST);

// 1. Khoá thử về chung danh mục với khoá chính.
$demo = $DB->get_records_select('course', $DB->sql_like('shortname', '?'), ['DEMO-CANVA-%'], '', 'id, shortname, category');
$move = array_keys(array_filter($demo, fn($c) => (int) $c->category !== (int) $main->category));
if ($move) {
    move_courses($move, $main->category);
    echo 'Chuyển ' . count($move) . " khoá thử về danh mục của khoá chính.\n";
}
if ($cat = $DB->get_record('course_categories', ['idnumber' => 'edtech-khoa-thu'])) {
    $c = \core_course_category::get($cat->id);
    if (!$c->get_courses_count() && !$c->get_children_count()) {
        $c->delete_full(false);
        echo "Xoá danh mục trống: Khoá thử nghiệm\n";
    }
}

// 2. Xoá danh mục trống khác ở cấp cao nhất. (Ẩn là chưa đủ: admin vẫn thấy danh mục ẩn, khối "Khoá học" lại chỉ hiện
//    tên danh mục.) Danh mục nhận "yêu cầu tạo khoá" mặc định chuyển sang danh mục của khoá chính.
set_config('defaultrequestcategory', $main->category);
foreach (\core_course_category::top()->get_children(['onlyvisible' => false]) as $c) {
    if ((int) $c->id !== (int) $main->category && !$c->get_courses_count() && !$c->get_children_count()) {
        $name = $c->name;
        $c->delete_full(false);
        echo "Xoá danh mục trống: {$name}\n";
    }
}

// 3. Khối "Khoá học" ở đầu cột giữa Bảng điều khiển mặc định.
$page = $DB->get_record('my_pages', ['userid' => null, 'name' => MY_PAGE_DEFAULT, 'private' => MY_PAGE_PRIVATE], '*', MUST_EXIST);
$sys = context_system::instance();
if (!$DB->record_exists('block_instances', ['blockname' => 'course_list', 'parentcontextid' => $sys->id,
        'pagetypepattern' => 'my-index', 'subpagepattern' => $page->id])) {
    $DB->insert_record('block_instances', (object) [
        'blockname' => 'course_list', 'parentcontextid' => $sys->id, 'showinsubcontexts' => 0, 'requiredbytheme' => 0,
        'pagetypepattern' => 'my-index', 'subpagepattern' => $page->id, 'defaultregion' => 'content', 'defaultweight' => -10,
        'configdata' => '', 'timecreated' => time(), 'timemodified' => time(),
    ]);
    echo "Thêm khối \"Khoá học\" vào Bảng điều khiển mặc định.\n";
}
my_reset_page_for_all_users(MY_PAGE_PRIVATE, 'my-index');
echo "Đặt lại Bảng điều khiển của mọi người theo mặc định.\n";
echo "Xong.\n";
