<?php
// Gán idnumber cho các hoạt động còn thiếu trong khoá Canva, để build_course.php tìm hoạt động theo idnumber thay vì id cứng.
// Chỉ cần chạy MỘT LẦN trên máy dựng khoá gốc (đã chạy 04/12/2026); idnumber đi theo file .mbz sang máy khác.
// Chạy lại không sao: chỉ gán khi hoạt động thuộc đúng khoá và còn trống idnumber.
//
//   php 09_CongNghe/moodle/build/assign_cm_idnumbers.php

define('CLI_SCRIPT', true);
$moodledir = getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle';
require($moodledir . '/config.php');

$shortname = getenv('EDTECH_COURSE') ?: 'CANVA-EDTECH-01';
$course = $DB->get_record('course', ['shortname' => $shortname], '*', MUST_EXIST);

// id hoạt động trên máy gốc => idnumber. (Các hoạt động khác đã có idnumber từ trước: GUIDE, P0.1, Q0.1, A0.1, CL0.1, ...)
$map = [
    118 => 'WELCOME', 125 => 'L0.1', 129 => 'L0.2', 134 => 'L1.1', 138 => 'L1.2', 142 => 'L1.3', 146 => 'L1.4',
    150 => 'L2.1', 154 => 'L2.2', 158 => 'L3.1', 162 => 'L3.2', 174 => 'HELP_CANVA', 187 => 'CERT_FINAL', 188 => 'CERT_EXCELLENT',
];
$set = 0;
foreach ($map as $cmid => $idnumber) {
    $cm = $DB->get_record('course_modules', ['id' => $cmid, 'course' => $course->id, 'deletioninprogress' => 0]);
    if (!$cm || (string) $cm->idnumber !== '' || $DB->record_exists('course_modules', ['course' => $course->id, 'idnumber' => $idnumber])) {
        continue;
    }
    $DB->set_field('course_modules', 'idnumber', $idnumber, ['id' => $cm->id]);
    $set++;
}
rebuild_course_cache($course->id, true);
echo "Đã gán $set idnumber cho khoá $course->shortname (id $course->id).\n";
