<?php
// Dữ liệu minh hoạ để QUAY MÀN HÌNH video "② Hướng dẫn sử dụng khoá học và các tính năng":
// tạo học viên tạm "Minh Anh" (đã học xong bài 0.1, chuỗi 7 ngày, cấp Thợ Canva...) và 6 bạn cùng bảng xếp hạng có tên Việt, rồi xoá sạch.
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe\tools\video_muc2_data.php tao  <tệp ghi mật khẩu>
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe\tools\video_muc2_data.php xoa
// Không gửi thư (ghi thẳng vào CSDL, không qua sự kiện duyệt đơn / cấp huy hiệu). Tài khoản email dạng example.com.
define('CLI_SCRIPT', true);
require('C:/wamp64/www/moodle/config.php');
require_once($CFG->dirroot . '/user/lib.php');
use local_edtech\local\points;
use local_edtech\local\state;
use local_edtech\local\util;

$mode = $argv[1] ?? '';
$cid = util::courseid();
\core\session\manager::set_user(get_admin());

$wipe = function() use ($DB) {
    foreach ($DB->get_records_select('user', "username LIKE 'vd\\_%' AND deleted = 0") as $u) {
        foreach ($DB->get_tables() as $t) {
            if (strpos($t, 'local_edtech_') === 0 && $DB->get_manager()->field_exists($t, 'userid')) {
                $DB->delete_records($t, ['userid' => $u->id]);
            }
        }
        $DB->delete_records('badge_issued', ['userid' => $u->id]);
        delete_user($u);
    }
};
$wipe();
if ($mode !== 'tao') {
    echo "đã xoá dữ liệu minh hoạ\n";
    return;
}

$mk = function(string $username, string $first, string $last) use ($CFG, $cid) {
    $pw = 'Vd!' . bin2hex(random_bytes(4)) . 'Aa1';
    $id = user_create_user((object) ['username' => $username, 'password' => $pw, 'firstname' => $first, 'lastname' => $last,
        'email' => "$username@example.com", 'auth' => 'manual', 'confirmed' => 1, 'mnethostid' => $CFG->mnet_localhost_id, 'lang' => 'vi'], true, false);
    enrol_get_plugin('manual')->enrol_user(\local_edtech\local\requests::manual_instance($cid), $id, 5);
    return [$id, $pw];
};
$xp = function(int $uid, int $total) {
    // XP rải bằng các dòng "sao" (mỗi câu đúng 10 XP) trong tháng này.
    $n = intdiv($total, 10);
    for ($i = 0; $i < $n; $i++) {
        points::award($uid, 'star', 9000 + $i, 10, time() - ($i % 20) * 3600);
    }
};

// Bạn cùng bảng (tên Việt; XP tháng này).
$rivals = [['Ngọc', 'Lan', 480, 11], ['Quốc', 'Bảo', 420, 8], ['Thu', 'Hà', 360, 5], ['Khánh', 'Linh', 290, 3], ['Đức', 'Minh', 240, 2], ['Mai', 'Phương', 200, 1]];
foreach ($rivals as $i => [$f, $l, $pts, $streak]) {
    [$id] = $mk('vd_b' . ($i + 1), $f, $l);
    $xp($id, $pts);
    $st = state::get($id);
    $st->path = '3m';
    $st->streak = $streak;
    $st->beststreak = $streak;
    $st->lastday = util::daykey();
    state::save($st);
}

// Học viên chính: Minh Anh.
[$me, $pw] = $mk('vd_minhanh', 'Minh', 'Anh');
$done = [121, 189, 119, 190, 124, 192, 126, 127, 176, 128, 193, 130];
foreach ($done as $cm) {
    $DB->insert_record('course_modules_completion', (object) ['coursemoduleid' => $cm, 'userid' => $me, 'completionstate' => 1, 'timemodified' => time()]);
}
$xp($me, 240);
points::award($me, 'lesson', 1, 50);
$today = util::daykey();
for ($d = 0; $d < 7; $d++) {
    $day = util::dayshift($today, -$d);
    $DB->insert_record('local_edtech_day', (object) ['userid' => $me, 'day' => $day, 'seconds' => 720, 'earned' => 1, 'frozen' => 0, 'lastbeat' => time()]);
    points::award($me, 'day', $day, 5);
}
// Lịch học 12 tuần: thêm vài ngày rải rác.
foreach ([10, 11, 13, 14, 17, 19, 22, 25, 26, 30, 33, 40, 41, 47, 52, 60] as $back) {
    $DB->insert_record('local_edtech_day', (object) ['userid' => $me, 'day' => util::dayshift($today, -$back), 'seconds' => 600, 'earned' => 1, 'frozen' => 0, 'lastbeat' => 0]);
}
$st = state::get($me);
$st->path = '3m';
$st->stars = 140;
$st->freezes = 1;
$st->streak = 7;
$st->beststreak = 7;
$st->lastday = $today;
state::save($st);
$DB->insert_record('local_edtech_stars', (object) ['userid' => $me, 'amount' => 240, 'reason' => 'minhhoa', 'refid' => 1, 'timecreated' => time() - 86400]);
$DB->insert_record('local_edtech_stars', (object) ['userid' => $me, 'amount' => -100, 'reason' => 'freeze', 'refid' => 1, 'timecreated' => time() - 3600]);

// Thẻ ôn tập đến hạn (3 câu trong ngân hàng ôn tập).
$qids = $DB->get_fieldset_sql("SELECT qv.questionid FROM {question_bank_entries} qbe JOIN {question_versions} qv ON qv.questionbankentryid = qbe.id
                                WHERE qbe.idnumber LIKE 'ivq-%' ORDER BY qv.questionid", [], 0, 4);
foreach ($qids as $q) {
    $DB->insert_record('local_edtech_srs', (object) ['userid' => $me, 'questionid' => $q, 'ease' => 2.5, 'ivl' => 1440, 'due' => time() - 600, 'reps' => 1,
        'lapses' => 0, 'lastreview' => time() - 90000, 'timecreated' => time() - 90000]);
}
// Huy hiệu (ghi thẳng, không gửi thư): sao bạc bài 0.1, chuỗi 7 ngày.
foreach (['Sao bạc · Bài 0.1%', 'Chuỗi 7 ngày học'] as $like) {
    $b = $DB->get_record_select('badge', 'courseid = ? AND status IN (1, 3) AND ' . $DB->sql_like('name', '?'), [$cid, $like], 'id', IGNORE_MULTIPLE);
    if ($b) {
        $DB->insert_record('badge_issued', (object) ['badgeid' => $b->id, 'userid' => $me, 'uniquehash' => sha1(random_bytes(8)), 'dateissued' => time(), 'visible' => 1]);
    }
}
file_put_contents($argv[2], $pw);
echo "đã tạo học viên vd_minhanh và 6 bạn cùng bảng\n";
