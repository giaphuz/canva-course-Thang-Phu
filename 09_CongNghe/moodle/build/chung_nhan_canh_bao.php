<?php
// Thêm dòng lưu ý "sản phẩm kết thúc học phần, không phải khoá học chính thức" vào mọi mẫu chứng nhận (PDF) của khoá,
// (thư gửi kèm đã có lưu ý trong email_chung_nhan.php). Chạy lại bao nhiêu lần cũng được.
//   C:\wamp64\bin\php\php8.3.28\php.exe -d max_input_vars=5000 09_CongNghe\moodle\build\chung_nhan_canh_bao.php

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');

$name = 'Lưu ý sản phẩm học phần';
$line1 = 'Sản phẩm kết thúc học phần môn E-learning, không phải khoá học chính thức của CLB EdTech Bách Khoa.';
$line2 = 'Logo CLB được dùng khi đã xin phép. Thông tin trên chứng nhận sẽ bị xoá khi kết thúc học phần.';
$hasbvp = file_exists($CFG->dataroot . '/fonts/bevietnampro.php');
$font = $hasbvp ? 'bevietnampro' : 'freesans';

$courseid = (int) $DB->get_field('course', 'id', ['shortname' => 'CANVA-EDTECH-01'], MUST_EXIST);
foreach ($DB->get_records('customcert', ['course' => $courseid]) as $c) {
    foreach ($DB->get_records('customcert_pages', ['templateid' => $c->templateid]) as $page) {
        $DB->delete_records('customcert_elements', ['pageid' => $page->id, 'name' => $name]);
        $seq = 1 + (int) $DB->get_field_sql('SELECT MAX(sequence) FROM {customcert_elements} WHERE pageid = ?', [$page->id]);
        $first = $DB->get_record_sql('SELECT * FROM {customcert_elements} WHERE pageid = ? AND element = ? ORDER BY id', [$page->id, 'bgimage'], IGNORE_MULTIPLE);
        // Mẫu có ảnh nền (Module 0): căn trái cùng lề tên; mẫu có viền: căn giữa.
        $left = (bool) $first;
        foreach ([[$line1, $left ? 187.5 : 194.5], [$line2, $left ? 191.5 : 198.5]] as [$text, $y]) {
            $DB->insert_record('customcert_elements', (object) [
                'pageid' => $page->id, 'element' => 'text', 'name' => $name,
                'data' => json_encode(['text' => $text, 'font' => $font, 'fontsize' => 7, 'colour' => '#5A5A72',
                    'width' => $left ? 225 : 270], JSON_UNESCAPED_UNICODE),
                'posx' => $left ? 26 : 148, 'posy' => $y, 'refpoint' => $left ? 0 : 1, 'alignment' => $left ? 'L' : 'C',
                'sequence' => $seq++, 'timecreated' => time(), 'timemodified' => time()]);
        }
        mtrace("Đã thêm lưu ý vào {$c->name} (trang {$page->id})");
    }
}

mtrace('Xong.');
