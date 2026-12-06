<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['answer'] = 'Trả lời {$a}';
$string['availablechoices'] = 'Lựa chọn có sẵn';
$string['blanksforxmorequestions'] = 'Khoảng trống cho {no} câu hỏi nữa';
$string['correctansweris'] = 'Câu trả lời đúng là: {$a}';
$string['deletedchoice'] = '[Đã xoá lựa chọn]';
$string['deletedsubquestion'] = 'Phần câu hỏi này đã bị xoá sau khi thử nghiệm được bắt đầu.';
$string['filloutthreeqsandtwoas'] = 'Bạn phải cung cấp ít nhất hai câu hỏi và ba câu trả lời. Bạn có thể cung cấp thêm câu trả lời sai bằng cách đưa ra câu trả lời có câu hỏi trống. Những bài viết có cả câu hỏi và câu trả lời đều trống sẽ bị bỏ qua.';
$string['nomatchinganswer'] = 'Bạn phải chỉ định câu trả lời phù hợp với câu hỏi \'{$a}\'.';
$string['nomatchinganswerforq'] = 'Bạn phải chỉ định một câu trả lời cho câu hỏi này.';
$string['notenoughqsandas'] = 'Bạn phải cung cấp ít nhất {$a->q} câu hỏi và {$a->a} câu trả lời.';
$string['notenoughquestions'] = 'Bạn phải cung cấp ít nhất {$a} cặp câu hỏi và câu trả lời.';
$string['pleaseananswerallparts'] = 'Hãy trả lời tất cả các phần của câu hỏi.';
$string['pluginname'] = 'Kết hợp';
$string['pluginname_help'] = 'Câu hỏi so khớp yêu cầu người trả lời phải khớp chính xác danh sách tên hoặc câu phát biểu (câu hỏi) với danh sách tên hoặc câu phát biểu khác (câu trả lời).';
$string['pluginnameadding'] = 'Thêm câu hỏi phù hợp';
$string['pluginnameediting'] = 'Chỉnh sửa câu hỏi So khớp';
$string['pluginnamesummary'] = 'Câu trả lời cho mỗi câu hỏi phụ phải được chọn từ danh sách các khả năng.';
$string['privacy:metadata'] = 'Plugin loại câu hỏi phù hợp cho phép tác giả câu hỏi đặt các tuỳ chọn mặc định làm tuỳ chọn của người dùng.';
$string['privacy:preference:defaultmark'] = 'Dấu mặc định được đặt cho một câu hỏi nhất định.';
$string['privacy:preference:penalty'] = 'Hình phạt cho mỗi lần thử sai khi chạy câu hỏi bằng cách sử dụng hành vi \'Tương tác với nhiều lần thử\' hoặc \'Chế độ thích ứng\'.';
$string['privacy:preference:shuffleanswers'] = 'Liệu các câu trả lời có nên được tự động xáo trộn hay không.';
$string['regradeissuenumchoiceschanged'] = 'Số lượng lựa chọn đã thay đổi.';
$string['regradeissuenumstemschanged'] = 'Số lượng câu hỏi phụ đã thay đổi.';
$string['shuffle'] = 'Trộn bài';
$string['shuffle_help'] = 'Nếu được bật, thứ tự các câu hỏi sẽ được xáo trộn ngẫu nhiên cho mỗi lần thử, miễn là tính năng "Xáo trộn trong các câu hỏi" trong cài đặt hoạt động cũng được bật. Trong câu hỏi phù hợp, chỉ những câu hỏi bị ảnh hưởng bởi tham số này. Các lựa chọn trả lời sẽ luôn được xáo trộn.';
