<?php
// Tạo 3 khoá thử (để thử vai trò Giáo viên / Admin ở phần duyệt đơn vào khoá). Chạy lại nhiều lần được.
//
//   php 09_CongNghe/moodle/build/khoa_thu.php
//
// Việc script làm:
//  1. Danh mục "Khoá thử nghiệm" + 3 khoá: "Canva nâng cao", "Canva kết hợp ChatGPT", "Canva full tính năng".
//     Cả 3 hiện ở mục "Các khoá của CLB" (học viên cũng thấy), gắn nhãn "Khoá thử", phải gửi đơn và chờ duyệt.
//       - Canva nâng cao:          đang nhận đơn, tối đa 5 chỗ, hạn 30 ngày   (thử hết chỗ -> danh sách chờ)
//       - Canva kết hợp ChatGPT:   đang nhận đơn, không giới hạn
//       - Canva full tính năng:    mở nhận đơn sau 7 ngày                     (thử "chưa mở")
//  2. Giáo viên thử: kt_giaovien1 dạy "Canva nâng cao", kt_giaovien2 dạy "Canva kết hợp ChatGPT"
//     (mỗi người chỉ thấy và duyệt đơn khoá mình). Mật khẩu các tài khoản kt_* nằm trong 09_CongNghe/moodle/.env.
//  3. Vài đơn mẫu từ kt_hocvien1..4 để thử lọc "cô Lan", duyệt hàng loạt và duyệt bằng Excel.
//  Không đụng tới khoá Canva chính và học viên thật.

define('CLI_SCRIPT', true);
$moodledir = getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle';
require($moodledir . '/config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->libdir . '/enrollib.php');

use local_edtech\local\requests;

$CFG->noemailever = true; // Đơn mẫu không gửi thư thật.
\core\session\manager::set_user(get_admin());

// ------------------------------------------------------------------ danh mục
$cat = $DB->get_record('course_categories', ['idnumber' => 'edtech-khoa-thu']);
if (!$cat) {
    $cat = \core_course_category::create(['name' => 'Khoá thử nghiệm', 'idnumber' => 'edtech-khoa-thu',
        'description' => 'Các khoá ảo để thử vai trò Giáo viên / Admin khi duyệt đơn vào khoá.'])->get_db_record();
    echo "Tạo danh mục: Khoá thử nghiệm\n";
}

$day = DAYSECS;
$today = usergetmidnight(time());
$courses = [
    'DEMO-CANVA-NANGCAO' => [
        'fullname' => 'Canva nâng cao: nhận diện thương hiệu và bộ mẫu',
        'summary' => 'Dựng bộ nhận diện cho một CLB: logo chữ, bảng màu, bộ mẫu bài đăng và slide dùng chung. Dành cho bạn đã xong khoá Canva Thực Chiến.',
        'cfg' => ['acceptrequests' => 1, 'timeopen' => 0, 'timeclose' => $today + 30 * $day + $day - 1, 'maxstudents' => 5],
        'teacher' => 'kt_giaovien1',
    ],
    'DEMO-CANVA-CHATGPT' => [
        'fullname' => 'Canva kết hợp ChatGPT: lên ý tưởng và viết nội dung nhanh',
        'summary' => 'Dùng ChatGPT để lên dàn ý, viết tiêu đề và lời dẫn, rồi đưa vào Canva bằng Bulk Create. Kèm bộ câu lệnh mẫu cho bài đăng CLB.',
        'cfg' => ['acceptrequests' => 1, 'timeopen' => 0, 'timeclose' => 0, 'maxstudents' => 0],
        'teacher' => 'kt_giaovien2',
    ],
    'DEMO-CANVA-FULL' => [
        'fullname' => 'Canva full tính năng: từ A đến Z',
        'summary' => 'Đi qua mọi công cụ của Canva: Magic Studio, video, website, whiteboard, in ấn. Học theo tính năng, mỗi buổi một nhóm công cụ.',
        'cfg' => ['acceptrequests' => 1, 'timeopen' => $today + 7 * $day, 'timeclose' => 0, 'maxstudents' => 30],
        'teacher' => '',
    ],
];

$teacherrole = $DB->get_field('role', 'id', ['shortname' => 'editingteacher'], MUST_EXIST);
$ids = [];
foreach ($courses as $short => $def) {
    $course = $DB->get_record('course', ['shortname' => $short]);
    if (!$course) {
        $course = create_course((object) [
            'category' => $cat->id, 'shortname' => $short, 'fullname' => $def['fullname'],
            'summary' => '<p>' . s($def['summary']) . '</p>', 'summaryformat' => FORMAT_HTML,
            'format' => 'topics', 'numsections' => 3, 'visible' => 1, 'startdate' => $today, 'enablecompletion' => 1,
        ]);
        echo "Tạo khoá: {$def['fullname']}\n";
    } else {
        $DB->update_record('course', (object) ['id' => $course->id, 'fullname' => $def['fullname'],
            'summary' => '<p>' . s($def['summary']) . '</p>', 'summaryformat' => FORMAT_HTML, 'visible' => 1]);
        echo "Cập nhật khoá: {$def['fullname']}\n";
    }
    $ids[$short] = (int) $course->id;

    // Chỉ vào được qua đơn: tắt tự ghi danh và khách, giữ ghi danh thủ công (dùng khi duyệt).
    $DB->set_field('enrol', 'status', ENROL_INSTANCE_DISABLED, ['courseid' => $course->id, 'enrol' => 'self']);
    $DB->set_field('enrol', 'status', ENROL_INSTANCE_DISABLED, ['courseid' => $course->id, 'enrol' => 'guest']);
    $manual = requests::manual_instance((int) $course->id);

    requests::save_config((int) $course->id, $def['cfg'] + ['incatalog' => 1, 'isdemo' => 1]);

    if ($def['teacher'] && ($t = $DB->get_record('user', ['username' => $def['teacher'], 'deleted' => 0]))) {
        enrol_get_plugin('manual')->enrol_user($manual, $t->id, $teacherrole);
        echo "  Giáo viên: {$def['teacher']}\n";
    }
}

// ------------------------------------------------------------------ đơn mẫu
$samples = [
    ['kt_hocvien1', 'DEMO-CANVA-NANGCAO', 'teacher', 'Học sinh cô Lan, lớp 11A2'],
    ['kt_hocvien2', 'DEMO-CANVA-NANGCAO', 'post', ''],
    ['kt_hocvien3', 'DEMO-CANVA-NANGCAO', 'teacher', 'hs cô Lan'],
    ['kt_hocvien4', 'DEMO-CANVA-CHATGPT', 'friend', 'Bạn Minh giới thiệu'],
    ['kt_hocvien1', 'DEMO-CANVA-CHATGPT', 'teacher', 'Học sinh cô Lan'],
];
foreach ($samples as [$username, $short, $source, $note]) {
    $u = $DB->get_record('user', ['username' => $username, 'deleted' => 0]);
    if (!$u) {
        continue;
    }
    $res = requests::submit((int) $u->id, $ids[$short], $source, $note, false);
    echo "  Đơn mẫu {$username} -> {$short}: {$res['message']}\n";
}

// Khoá chính cũng nằm trong danh sách khoá (đứng đầu).
requests::save_config(\local_edtech\local\util::courseid(), ['incatalog' => 1]);


echo "Xong.\n";
