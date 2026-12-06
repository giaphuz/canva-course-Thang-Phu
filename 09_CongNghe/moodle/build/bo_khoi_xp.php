<?php
// Bỏ khối Level up XP và khối Tiến độ hoàn thành khỏi khoá Canva: thay bằng ô "Cấp độ và tiến độ" của block_edtech
// (cấp độ tính từ tổng điểm của bảng xếp hạng). Plugin vẫn cài, thêm lại khối được trong chế độ chỉnh sửa. Chạy lại được.
//
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe\moodle\build\bo_khoi_xp.php

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->libdir . '/blocklib.php');

$context = context_course::instance(\local_edtech\local\util::courseid());
$n = 0;
foreach (['xp', 'completion_progress'] as $name) {
    foreach ($DB->get_records('block_instances', ['blockname' => $name, 'parentcontextid' => $context->id]) as $bi) {
        blocks_delete_instance($bi);
        mtrace("- Bỏ khối $name #{$bi->id}");
        $n++;
    }
}
mtrace("Xong: bỏ $n khối.");
