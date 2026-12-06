<?php
// Sửa điều kiện hoàn thành khoá và chứng nhận (phát hiện khi rà soát 2026-12-06):
//  - "Nộp thử thách cuối khoá" đang để hoàn thành tự động nhưng không có quy tắc nào, nên không bao giờ xong:
//    hoàn thành khoá, huy hiệu "Hoàn thành khoá học" và chứng nhận không ai nhận được.
//    Nay: hoàn thành khi bài được chấm từ 70 điểm trở lên (đúng như thể lệ "từ 70 điểm: hoàn thành khoá").
//  - Chứng nhận "hoàn thành" cần xong thử thách cuối (từ 70); chứng nhận "xuất sắc" cần từ 85 điểm.
//    Trước đây cả hai chỉ cần nộp xong Bài 3.2, không xét điểm.
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe\moodle\build\sua_dieu_kien_chung_nhan.php
// Chạy lại không sao.

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->libdir . '/gradelib.php');

$courseid = (int) $DB->get_field('course', 'id', ['shortname' => 'CANVA-EDTECH-01'], MUST_EXIST);

// Bài nộp thử thách cuối khoá: assign có điểm tối đa 100, điểm qua 70.
$challenge = $DB->get_record_sql("SELECT cm.id, cm.instance FROM {course_modules} cm JOIN {modules} m ON m.id = cm.module AND m.name = 'assign'
                                   JOIN {assign} a ON a.id = cm.instance
                                  WHERE cm.course = ? AND a.name LIKE ?", [$courseid, 'Nộp thử thách%'], MUST_EXIST);
$gi = $DB->get_record('grade_items', ['itemmodule' => 'assign', 'iteminstance' => $challenge->instance, 'itemnumber' => 0], '*', MUST_EXIST);

$DB->update_record('course_modules', (object) ['id' => $challenge->id, 'completion' => COMPLETION_TRACKING_AUTOMATIC,
    'completiongradeitemnumber' => 0, 'completionpassgrade' => 1, 'completionview' => 0, 'timemodified' => time()]);
mtrace("Thử thách cuối khoá (cm{$challenge->id}): hoàn thành khi đạt từ " . (float) $gi->gradepass . " điểm.");

$certs = $DB->get_records('customcert', ['course' => $courseid]);
foreach ($certs as $c) {
    $cm = get_coursemodule_from_instance('customcert', $c->id, $courseid, false, MUST_EXIST);
    $old = json_decode((string) $cm->availability, true);
    if (!$old || strpos($c->name, 'Module 0') !== false) {
        continue;
    }
    $conds = [];
    foreach ($old['c'] as $cond) {
        if (($cond['type'] ?? '') === 'date' || ($cond['type'] ?? '') === 'profile') {
            $conds[] = $cond;
        }
    }
    if (strpos($c->name, 'xuất sắc') !== false) {
        $conds[] = ['type' => 'grade', 'id' => (int) $gi->id, 'min' => 85];
    } else {
        $conds[] = ['type' => 'completion', 'cm' => (int) $challenge->id, 'e' => 1];
    }
    $new = ['op' => '&', 'c' => $conds, 'showc' => array_fill(0, count($conds), true)];
    $DB->set_field('course_modules', 'availability', json_encode($new), ['id' => $cm->id]);
    mtrace("Chứng nhận \"{$c->name}\": điều kiện mở = " . implode(' + ', array_map(fn($x) => $x['type'] . (isset($x['min']) ? '>=' . $x['min'] : ''), $conds)));
}
rebuild_course_cache($courseid, true);
mtrace('Xong.');
