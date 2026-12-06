<?php
// Thay ảnh 16 huy hiệu của khoá Canva bằng bộ v2 (12/2026) trong 06_TaiNguyenChung/HuyHieu/v2/.
// Chỉ đổi ẢNH; tên, mô tả, điều kiện và người đã nhận giữ nguyên.
//
//   node 09_CongNghe/tools/render_assets.js --badges2      (vẽ lại ảnh, khi đổi thiết kế)
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe/moodle/build/huy_hieu_v2.php

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->libdir . '/badgeslib.php');

$courseid = 5;
$dir = realpath(__DIR__ . '/../../../06_TaiNguyenChung/HuyHieu/v2');
if (!$dir) {
    cli_error('Chưa có ảnh: chạy node 09_CongNghe/tools/render_assets.js --badges2 trước.');
}

$done = 0;
foreach ($DB->get_records('badge', ['courseid' => $courseid], 'id') as $b) {
    if (preg_match('/^Sao bạc\s+·\s+Bài\s+(\d\.\d)/u', $b->name, $m)) {
        $file = 'bac-' . $m[1];
    } else if (preg_match('/Module\s+(\d)/u', $b->name, $m) && strpos($b->name, 'Huy hiệu vàng') === 0) {
        $file = 'vang-M' . $m[1];
    } else if (stripos($b->name, 'xuất sắc') !== false) {
        $file = 'xuat-sac';
    } else if (stripos($b->name, 'Hoàn thành') !== false) {
        $file = 'hoan-thanh';
    } else {
        mtrace("Bỏ qua: {$b->name}");
        continue;
    }
    $path = $dir . DIRECTORY_SEPARATOR . $file . '.png';
    if (!is_file($path)) {
        mtrace("Thiếu ảnh {$file}.png cho {$b->name}");
        continue;
    }
    // Moodle xoá tệp ảnh sau khi nạp: đưa bản sao tạm, giữ ảnh gốc.
    $tmp = make_request_directory() . '/' . $file . '.png';
    copy($path, $tmp);
    badges_process_badge_image(new badge($b->id), $tmp);
    mtrace("{$file}.png → {$b->name}");
    $done++;
}
mtrace("Đã thay ảnh {$done} huy hiệu.");
