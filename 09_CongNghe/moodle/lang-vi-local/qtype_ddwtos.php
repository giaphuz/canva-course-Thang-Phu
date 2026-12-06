<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addmorechoiceblanks'] = 'Khoảng trống để có thêm {no} lựa chọn';
$string['answer'] = 'Trả lời';
$string['blank'] = 'chỗ trống';
$string['blanknumber'] = 'Trống {$a}';
$string['choicesacceptedtext'] = 'Viết câu trả lời để kéo vào chỗ trống. Bạn có thể đưa thêm đáp án để tăng độ khó. <br/>
Định dạng văn bản được chấp nhận: &lt;sub&gt;, &lt;sup&gt;, &lt;b&gt;, &lt;i&gt;, &lt;em&gt;, &lt;strong&gt;. TeX cũng được chấp nhận, sử dụng $$ ở đầu và cuối.';
$string['correctansweris'] = 'Câu trả lời đúng là: {$a}';
$string['errorlimitedchoice'] = 'Lựa chọn [[{$a}]] đã được sử dụng nhiều lần mà không được đặt thành "Không giới hạn". Vui lòng kiểm tra lại câu hỏi này.';
$string['infinite'] = 'Không giới hạn';
$string['pleaseputananswerineachbox'] = 'Hãy điền câu trả lời vào mỗi ô.';
$string['pluginname'] = 'Kéo và thả vào văn bản';
$string['pluginname_help'] = 'Câu hỏi kéo thả vào văn bản yêu cầu người trả lời kéo từ hoặc cụm từ vào đúng chỗ trống trong văn bản câu hỏi. [[1]], [[2]], [[3]], ... được dùng làm phần giữ chỗ trong văn bản câu hỏi, với các câu trả lời đúng được chỉ định lần lượt là các câu trả lời lựa chọn 1, 2, 3, .... Các câu trả lời lựa chọn có thể được nhóm lại để tất cả các câu trả lời trong một nhóm cụ thể được tô màu giống như các khoảng trống dành cho chúng trong văn bản câu hỏi. Các câu trả lời lựa chọn được đánh dấu là không giới hạn có thể được sử dụng ở nhiều chỗ trống.';
$string['pluginnameadding'] = 'Thêm thao tác kéo và thả vào văn bản';
$string['pluginnameediting'] = 'Chỉnh sửa thao tác kéo và thả vào văn bản';
$string['pluginnamesummary'] = 'Các từ còn thiếu trong nội dung câu hỏi sẽ được điền bằng cách kéo và thả.';
$string['privacy:metadata'] = 'Plugin loại câu hỏi kéo và thả vào văn bản cho phép tác giả câu hỏi đặt các tuỳ chọn mặc định làm tuỳ chọn của người dùng.';
$string['privacy:preference:defaultmark'] = 'Dấu mặc định được đặt cho một câu hỏi nhất định.';
$string['privacy:preference:penalty'] = 'Hình phạt cho mỗi lần thử sai khi chạy câu hỏi bằng cách sử dụng hành vi \'Tương tác với nhiều lần thử\' hoặc \'Chế độ thích ứng\'.';
$string['privacy:preference:shuffleanswers'] = 'Liệu các câu trả lời có nên được tự động xáo trộn hay không.';
