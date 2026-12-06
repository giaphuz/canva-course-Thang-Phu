<?php
// Cập nhật nội dung 3 mục đầu khoá cho khớp tính năng hiện tại, KHÔNG dựng lại cả khoá:
//   ② Hướng dẫn sử dụng khoá học và các tính năng (trang + dòng giới thiệu)
//   ③ Hướng dẫn học tập và lộ trình (trang)
//   ④ Chọn lộ trình học của bạn (dòng giới thiệu)
// Nội dung nằm trong build/content.php ($C['features'], $C['guide'], $C['path_intro']).
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe\moodle\build\cap_nhat_huong_dan.php
// Chạy lại không sao.

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once(__DIR__ . '/content.php');

$courseid = (int) $DB->get_field('course', 'id', ['shortname' => 'CANVA-EDTECH-01'], MUST_EXIST);

$setpage = function(string $prefix, string $html) use ($DB, $courseid) {
    $page = $DB->get_record_select('page', 'course = ? AND ' . $DB->sql_like('name', '?'), [$courseid, $prefix . '%'], '*', MUST_EXIST);
    $DB->update_record('page', (object) ['id' => $page->id, 'content' => $html, 'timemodified' => time(), 'revision' => $page->revision + 1]);
    mtrace("Đã cập nhật trang: {$page->name}");
};
$setpage('② ', edtech_fill_badges($C['features']));
$setpage('③ ', $C['guide']);

$setintro = function(string $table, string $prefix, string $html) use ($DB, $courseid) {
    $rec = $DB->get_record_select($table, 'course = ? AND ' . $DB->sql_like('name', '?'), [$courseid, $prefix . '%'], '*', MUST_EXIST);
    $DB->update_record($table, (object) ['id' => $rec->id, 'intro' => $html, 'timemodified' => time()]);
    mtrace("Đã cập nhật mô tả: {$rec->name}");
};
$setintro('page', '② ', $C['features_intro']);
$setintro('choice', '④ ', $C['path_intro']);
rebuild_course_cache($courseid, true);
mtrace('Xong.');
