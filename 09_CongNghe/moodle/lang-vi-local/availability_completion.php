<?php
// Chỉnh câu chữ tiếng Việt của Moodle cho khoá Canva. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php.
defined('MOODLE_INTERNAL') || die();

$string['requires_incomplete'] = 'Bạn chưa hoàn thành <strong>{$a}</strong>';
$string['requires_complete'] = 'Bạn đã hoàn thành <strong>{$a}</strong>';
$string['requires_complete_pass'] = 'Bạn đã hoàn thành và đạt <strong>{$a}</strong>';
$string['requires_complete_fail'] = 'Bạn đã hoàn thành nhưng chưa đạt <strong>{$a}</strong>';
$string['requires_not_complete_pass'] = 'Bạn chưa hoàn thành hoặc chưa đạt <strong>{$a}</strong>';
$string['requires_not_complete_fail'] = 'Bạn chưa hoàn thành hoặc đã đạt <strong>{$a}</strong>';
$string['requires_previous_complete'] = 'Bạn đã hoàn thành <strong>hoạt động trước đó</strong>';
