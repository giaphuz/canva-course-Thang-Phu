<?php
// Chỉnh câu chữ tiếng Việt của Moodle cho khoá Canva. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php.
defined('MOODLE_INTERNAL') || die();

$string['attemptquiz'] = 'Làm bài kiểm tra';
$string['attemptquiznow'] = 'Làm bài ngay';
$string['continueattemptquiz'] = 'Làm tiếp bài đang dở';
$string['reattemptquiz'] = 'Làm lại bài kiểm tra';
$string['summaryofattemptscaption'] = 'Tóm tắt lần làm {$a}';
$string['summaryofattempts'] = 'Tóm tắt các lần làm trước';
$string['finishattemptdots'] = 'Nộp bài…';
$string['submitallandfinish'] = 'Nộp tất cả và kết thúc';
$string['finishreview'] = 'Xem xong';
$string['questionname'] = 'Câu hỏi';
$string['quizquestion'] = 'Câu hỏi';
$string['previewquizstart'] = 'Xem thử bài kiểm tra';
$string['previewquiznow'] = 'Xem thử bài kiểm tra ngay';

// Câu đã có trên máy giaphuz (build/vi_local_strings.php), gộp vào để deploy.py không ghi đè mất.
$string['attemptsubmitted'] = 'Đã nộp bài.';
$string['submission_confirmation'] = 'Nộp tất cả câu trả lời và kết thúc?';
$string['submission_confirmation_unanswered'] = 'Số câu chưa trả lời: {$a}';
