<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['discrimination_index'] = 'Cần kiểm tra?';
$string['discrimination_index_help'] = 'Một câu hỏi được chỉ định là có khả năng cần kiểm tra dựa trên số liệu thống kê câu hỏi. Ví dụ: nếu học sinh đạt điểm thấp trong câu hỏi nhưng đạt điểm cao trong toàn bộ bài kiểm tra hoặc điểm cao trong câu hỏi nhưng lại đạt điểm thấp trong toàn bộ bài kiểm tra thì có thể có vấn đề với câu hỏi, chẳng hạn như câu trả lời sai được coi là đúng. Tuy nhiên, số liệu thống kê không phải là không thể sai lầm; đây chỉ là gợi ý rằng câu hỏi nên được kiểm tra.';
$string['discriminative_efficiency'] = 'Hiệu quả phân biệt';
$string['discriminative_efficiency_help'] = 'Hiệu quả phân biệt đối xử là ước tính thống kê về mức độ câu hỏi đánh giá học sinh, giá trị càng cao thì càng tốt. Giá trị đặc biệt thấp có thể cho thấy câu hỏi có vấn đề. Một câu hỏi rất khó hoặc dễ (với chỉ số cơ sở gần 0% hoặc 100%) cũng có thể dẫn đến giá trị thấp.';
$string['emptyvalue'] = '-';
$string['facility_index'] = 'Chỉ số cơ sở vật chất';
$string['facility_index_help'] = 'Chỉ số cơ sở cho biết điểm trung bình (dưới dạng phần trăm) đạt được đối với câu hỏi (tất cả các phiên bản) trong tất cả các câu hỏi mà câu hỏi đã được thử. Giá trị cao hơn thường cho biết câu hỏi dễ hơn.';
$string['likely'] = 'Có khả năng';
$string['na'] = 'không áp dụng';
$string['pluginname'] = 'Thống kê câu hỏi';
$string['privacy:metadata'] = 'Plugin ngân hàng câu hỏi thống kê câu hỏi không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['unlikely'] = 'khó xảy ra';
$string['verylikely'] = 'Rất có thể';
