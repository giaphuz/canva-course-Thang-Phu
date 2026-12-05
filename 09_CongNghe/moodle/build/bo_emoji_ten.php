<?php
// Bỏ emoji ở đầu tên hoạt động và tên phần của khoá Canva (vd. "🎮 Trò chơi…" → "Trò chơi…").
// Giao diện đã có icon theo loại hoạt động, emoji trong tên hiện khác nhau trên mỗi máy và làm rối mục lục.
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe/moodle/build/bo_emoji_ten.php

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');

$courseid = 5;
$re = '/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{2B50}\x{FE0F}\x{200D}]+\s*/u';
$n = 0;
foreach (get_fast_modinfo($courseid)->get_cms() as $cm) {
    $new = trim(preg_replace($re, '', $cm->name));
    if ($new === $cm->name || $new === '') {
        continue;
    }
    $DB->set_field($cm->modname, 'name', $new, ['id' => $cm->instance]);
    $DB->set_field('grade_items', 'itemname', $new,
        ['courseid' => $courseid, 'itemtype' => 'mod', 'itemmodule' => $cm->modname, 'iteminstance' => $cm->instance]);
    mtrace("{$cm->name} → {$new}");
    $n++;
}
foreach ($DB->get_records('course_sections', ['course' => $courseid]) as $s) {
    if ($s->name && ($new = trim(preg_replace($re, '', $s->name))) !== $s->name && $new !== '') {
        $DB->set_field('course_sections', 'name', $new, ['id' => $s->id]);
        mtrace("{$s->name} → {$new}");
        $n++;
    }
}
rebuild_course_cache($courseid, true);
mtrace("Đã sửa {$n} tên.");
