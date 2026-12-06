<?php
// Huy hiệu trao tay của khoá (ví dụ "Thiết kế xuất sắc"): cho vai trò Giáo viên (editingteacher) được trao.
// Giáo viên của site ở vai trò editingteacher (xem vai_tro.php), còn điều kiện cũ chỉ cho "Giáo viên không sửa bài"
// nên thực tế chỉ admin trao được. Chạy lại nhiều lần được.
//
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe\moodle\build\huy_hieu_trao_tay.php

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->libdir . '/badgeslib.php');

$courseid = \local_edtech\local\util::courseid();
$roleid = (int) $DB->get_field('role', 'id', ['shortname' => 'editingteacher'], MUST_EXIST);
$sql = "SELECT c.id, b.name FROM {badge_criteria} c JOIN {badge} b ON b.id = c.badgeid
         WHERE b.courseid = ? AND c.criteriatype = ?";
$done = 0;
foreach ($DB->get_records_sql($sql, [$courseid, BADGE_CRITERIA_TYPE_MANUAL]) as $crit) {
    $name = 'role_' . $roleid;
    if (!$DB->record_exists('badge_criteria_param', ['critid' => $crit->id, 'name' => $name])) {
        $DB->insert_record('badge_criteria_param', (object) ['critid' => $crit->id, 'name' => $name, 'value' => $roleid]);
        mtrace("+ Giáo viên được trao: {$crit->name}");
        $done++;
    }
}
mtrace("Xong: cập nhật $done huy hiệu trao tay.");
