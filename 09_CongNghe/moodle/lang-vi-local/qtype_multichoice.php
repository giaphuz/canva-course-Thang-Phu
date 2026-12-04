<?php
// Chỉnh câu chữ tiếng Việt của Moodle cho khoá Canva. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php.
defined('MOODLE_INTERNAL') || die();

$string['clearchoice'] = 'Bỏ lựa chọn';

// Câu đã có trên máy giaphuz (build/vi_local_strings.php), gộp vào để deploy.py không ghi đè mất.
$string['correctansweris'] = 'Đáp án đúng là: {$a}';
