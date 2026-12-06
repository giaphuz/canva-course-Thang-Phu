<?php
// Chỉnh câu chữ tiếng Việt của Moodle cho khoá Canva. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php.
defined('MOODLE_INTERNAL') || die();

$string['notcomplete'] = 'Chưa trả lời';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['disregardedwithoutpenalty'] = 'Bài nộp không hợp lệ và đã bị bỏ qua mà không bị phạt.';
$string['gradingdetails'] = 'Điểm cho bài nộp này: {$a->raw}/{$a->max}.';
$string['gradingdetailsadjustment'] = 'Tính cả những lần thử trước đó, kết quả này mang lại <strong>{$a->cur}/{$a->max}</strong>.';
$string['gradingdetailspenalty'] = 'Bài nộp này đã bị phạt {$a}.';
$string['gradingdetailspenaltytotal'] = 'Tổng số hình phạt cho đến nay: {$a}.';
$string['gradingdetailswithadjustment'] = 'Điểm cho bài nộp này: {$a->raw}/{$a->max}. Tính cả những lần thử trước đó, kết quả này mang lại <strong>{$a->cur}/{$a->max}</strong>.';
$string['gradingdetailswithadjustmentpenalty'] = 'Điểm cho bài nộp này: {$a->raw}/{$a->max}. Tính cả những lần thử trước đó, kết quả này mang lại <strong>{$a->cur}/{$a->max}</strong>. Bài nộp này đã bị phạt {$a->penalty}.';
$string['gradingdetailswithadjustmenttotalpenalty'] = 'Điểm cho bài nộp này: {$a->raw}/{$a->max}. Tính cả những lần thử trước đó, kết quả này mang lại <strong>{$a->cur}/{$a->max}</strong>. Bài nộp này đã bị phạt {$a->penalty}. Tổng số hình phạt cho đến nay: {$a->totalpenalty}.';
$string['gradingdetailswithpenalty'] = 'Điểm cho bài nộp này: {$a->raw}/{$a->max}. Bài nộp này đã bị phạt {$a->penalty}.';
$string['gradingdetailswithtotalpenalty'] = 'Điểm cho bài nộp này: {$a->raw}/{$a->max}. Bài nộp này đã bị phạt {$a->penalty}. Tổng số hình phạt cho đến nay: {$a->totalpenalty}.';
$string['pluginname'] = 'Chế độ thích ứng';
$string['privacy:metadata'] = 'Plugin hành vi câu hỏi ở chế độ Thích ứng không lưu trữ bất kỳ dữ liệu cá nhân nào.';
