<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addmorechoiceblanks'] = 'Khoảng trống để có thêm {no} lựa chọn';
$string['answer'] = 'Trả lời';
$string['blanknumber'] = 'Trống {$a}';
$string['choices'] = 'Lựa chọn';
$string['choicex'] = 'Lựa chọn [[{no}]]';
$string['combinedcontrolnamegapselect'] = 'trình đơn thả xuống';
$string['combinedcontrolnamegapselectplural'] = 'menu thả xuống';
$string['correctansweris'] = 'Câu trả lời đúng là: {$a}';
$string['errorblankchoice'] = 'Vui lòng kiểm tra các lựa chọn: Lựa chọn {$a} trống.';
$string['errormissingchoice'] = 'Vui lòng kiểm tra nội dung câu hỏi: {$a} không được tìm thấy trong các lựa chọn! Chỉ những số có câu trả lời lựa chọn được chỉ định mới được phép sử dụng làm phần giữ chỗ.';
$string['errornoslots'] = 'Văn bản câu hỏi phải chứa các phần giữ chỗ như [[1]] để hiển thị vị trí của các từ còn thiếu.';
$string['errorquestiontextblank'] = 'Bạn phải nhập một số văn bản câu hỏi.';
$string['group'] = 'Nhóm';
$string['pleaseputananswerineachbox'] = 'Hãy điền câu trả lời vào mỗi ô.';
$string['pluginname'] = 'Chọn từ còn thiếu';
$string['pluginname_help'] = 'Câu hỏi chọn từ còn thiếu yêu cầu người trả lời chọn câu trả lời đúng từ menu thả xuống. [[1]], [[2]], [[3]], ... được dùng làm phần giữ chỗ trong văn bản câu hỏi, với các câu trả lời đúng được chỉ định lần lượt là các câu trả lời lựa chọn 1, 2, 3, .... Các câu trả lời lựa chọn bổ sung có thể được thêm vào để làm cho câu hỏi khó hơn. Các câu trả lời lựa chọn có thể được nhóm lại để hạn chế các câu trả lời có sẵn trong mỗi menu thả xuống.';
$string['pluginnameadding'] = 'Thêm một câu hỏi chọn từ còn thiếu';
$string['pluginnameediting'] = 'Chỉnh sửa câu hỏi chọn từ còn thiếu';
$string['pluginnamesummary'] = 'Các từ còn thiếu trong nội dung câu hỏi sẽ được điền bằng cách sử dụng menu thả xuống.';
$string['privacy:metadata'] = 'Plugin loại câu hỏi chọn từ còn thiếu cho phép tác giả câu hỏi đặt các tuỳ chọn mặc định làm tuỳ chọn của người dùng.';
$string['privacy:preference:defaultmark'] = 'Dấu mặc định được đặt cho một câu hỏi nhất định.';
$string['privacy:preference:penalty'] = 'Hình phạt cho mỗi lần thử sai khi chạy câu hỏi bằng cách sử dụng hành vi \'Tương tác với nhiều lần thử\' hoặc \'Chế độ thích ứng\'.';
$string['privacy:preference:shuffleanswers'] = 'Liệu các câu trả lời có nên được tự động xáo trộn hay không.';
$string['regradeissuenumchoiceschanged'] = 'Số lựa chọn trong nhóm {$a} đã thay đổi.';
$string['regradeissuenumgroupsschanged'] = 'Số lượng các nhóm lựa chọn đã thay đổi.';
$string['shuffle'] = 'Trộn bài';
$string['tagsnotallowed'] = '{$a->tag} không được phép. (Chỉ cho phép {$a->allowed}.)';
$string['tagsnotallowedatall'] = '{$a->tag} không được phép. (Không cho phép HTML ở đây.)';
