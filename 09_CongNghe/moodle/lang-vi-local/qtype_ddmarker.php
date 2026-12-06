<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addmoreitems'] = 'Khoảng trống cho {no} điểm đánh dấu nữa';
$string['alttext'] = 'Văn bản thay thế';
$string['answer'] = 'Trả lời';
$string['bgimage'] = 'Hình nền';
$string['clearwrongparts'] = 'Di chuyển các điểm đánh dấu được đặt không chính xác trở lại vị trí bắt đầu mặc định bên dưới hình ảnh';
$string['coords'] = 'toạ độ';
$string['correctansweris'] = 'Câu trả lời đúng là: {$a}';
$string['draggableimage'] = 'Hình ảnh có thể kéo được';
$string['draggableitem'] = 'Mục có thể kéo được';
$string['draggableitemheader'] = 'Vật phẩm có thể kéo được {$a}';
$string['draggableitemtype'] = 'loại';
$string['draggableword'] = 'Văn bản có thể kéo';
$string['dropbackground'] = 'Hình nền để kéo điểm đánh dấu vào';
$string['dropzone'] = 'Vùng thả {$a}';
$string['dropzoneheader'] = 'Vùng thả';
$string['dropzones'] = 'Vùng thả';
$string['dropzones_help'] = 'Vùng thả có thể được xác định theo toạ độ hoặc được kéo vào vị trí trong bản xem trước ở trên.

 Đầu tiên, chọn một hình dạng (hình tròn, hình chữ nhật hoặc đa giác) sẽ thêm hình dạng vùng thả mới vào phía trên bên trái của bản xem trước. Có thể hữu ích nếu bạn thu nhỏ phần Điểm đánh dấu để bạn có thể xem bản xem trước trong khi chỉnh sửa Vùng thả.

 Việc chỉnh sửa hình bắt đầu bằng một cú nhấp chuột vào hình đó trong bản xem trước để hiển thị các bộ điều khiển chỉnh sửa. Bạn có thể di chuyển hình bằng núm điều khiển ở giữa hoặc điều chỉnh kích thước của hình bằng núm điều khiển đỉnh.

 Chỉ dành cho đa giác, giữ nút điều khiển (nút lệnh trên máy Mac) trong khi nhấp vào tay cầm đỉnh sẽ thêm một đỉnh mới vào đa giác. Hãy giữ hình dạng đa giác càng đơn giản càng tốt, không có đường chéo.

 Để biết thông tin, ba hình sử dụng toạ độ theo cách này:

 * Vòng tròn: center_x, center_y; bán kính<br />ví dụ: <code>80,100;50</code>
* Hình chữ nhật: top_left_x, top_left_y; chiều rộng, chiều cao<br />ví dụ: <code>20,60;80,40</code>
* Đa giác: x1, y1; x2, y2; ...; xn, yn<br />ví dụ: <code>20,60;100,60;20,100</code>

 Việc chọn văn bản Marker sẽ thêm văn bản đó vào hình dạng trong bản xem trước.';
$string['followingarewrong'] = 'Điểm đánh dấu đặt sai khu vực: {$a}.';
$string['followingarewrongandhighlighted'] = 'Điểm đánh dấu được đặt không chính xác: {$a}. Các điểm đánh dấu được đánh dấu hiện được hiển thị với vị trí chính xác. Nhấp vào điểm đánh dấu để đánh dấu khu vực được phép.';
$string['formerror_dragrequired'] = 'Bạn phải thêm ít nhất một điểm đánh dấu vào câu hỏi này.';
$string['formerror_droprequired'] = 'Bạn phải xác định ít nhất một vùng thả câu hỏi này.';
$string['formerror_nobgimage'] = 'Bạn cần chọn một hình ảnh để sử dụng làm nền cho vùng kéo và thả.';
$string['formerror_noitemselected'] = 'Bạn đã chỉ định vùng thả nhưng chưa chọn điểm đánh dấu phải được kéo vào vùng đó.';
$string['formerror_nosemicolons'] = 'Không có dấu chấm phẩy trong chuỗi toạ độ của bạn. Toạ độ của bạn cho {$a->shape} phải được biểu thị dưới dạng - {$a->coordsstring}.';
$string['formerror_onlysometagsallowed'] = 'Chỉ cho phép gắn thẻ "{$a}" trong nhãn cho điểm đánh dấu.';
$string['formerror_onlyusewholepositivenumbers'] = 'Vui lòng chỉ sử dụng số nguyên dương để chỉ định toạ độ x, y và/hoặc chiều rộng và chiều cao của hình. Toạ độ của bạn cho {$a->shape} phải được biểu thị dưới dạng - {$a->coordsstring}.';
$string['formerror_polygonmusthaveatleastthreepoints'] = 'Đối với hình dạng đa giác, bạn cần chỉ định ít nhất 3 điểm. Toạ độ của bạn cho {$a->shape} phải được biểu thị dưới dạng - {$a->coordsstring}.';
$string['formerror_repeatedpoint'] = 'Bạn đã nhập cùng toạ độ hai lần. Mỗi điểm phải là duy nhất. Toạ độ của bạn cho {$a->shape} phải được biểu thị dưới dạng - {$a->coordsstring}.';
$string['formerror_shapeoutsideboundsofbgimage'] = 'Hình dạng bạn đã xác định nằm ngoài giới hạn của hình nền.';
$string['formerror_toomanysemicolons'] = 'Có quá nhiều phần được phân tách bằng dấu chấm phẩy trong toạ độ bạn đã chỉ định. Toạ độ của bạn cho {$a->shape} phải được biểu thị dưới dạng - {$a->coordsstring}.';
$string['formerror_unrecognisedwidthheightpart'] = 'Không thể nhận dạng được chiều rộng và chiều cao mà bạn đã chỉ định. Toạ độ của bạn cho {$a->shape} phải được biểu thị dưới dạng - {$a->coordsstring}.';
$string['formerror_unrecognisedxypart'] = 'Toạ độ x, y mà bạn đã chỉ định không thể nhận dạng được. Toạ độ của bạn cho {$a->shape} phải được biểu thị dưới dạng - {$a->coordsstring}.';
$string['infinite'] = 'vô hạn';
$string['marker'] = 'điểm đánh dấu';
$string['marker_n'] = 'Điểm đánh dấu {không}';
$string['markers'] = 'Điểm đánh dấu';
$string['nolabel'] = 'Không có văn bản nhãn';
$string['noofdrags'] = 'Số';
$string['pleasedragatleastonemarker'] = 'Câu trả lời của bạn chưa đầy đủ; bạn phải đặt ít nhất một điểm đánh dấu trên hình ảnh.';
$string['pluginname'] = 'Kéo và thả điểm đánh dấu';
$string['pluginname_help'] = 'Các điểm đánh dấu kéo và thả yêu cầu người trả lời kéo nhãn văn bản và thả chúng vào các vùng thả xác định trên hình nền.';
$string['pluginnameadding'] = 'Thêm điểm đánh dấu kéo và thả';
$string['pluginnameediting'] = 'Chỉnh sửa điểm đánh dấu kéo và thả';
$string['pluginnamesummary'] = 'Điểm đánh dấu được kéo và thả vào hình nền.

 Lưu ý: Người dùng khiếm thị không thể truy cập loại câu hỏi này.';
$string['previewareaheader'] = 'Xem trước';
$string['previewareamessage'] = 'Chọn tệp hình nền, nhập nhãn văn bản cho điểm đánh dấu và xác định vùng thả trên hình nền mà chúng phải được kéo vào.';
$string['privacy:metadata'] = 'Plugin loại câu hỏi kéo và thả đánh dấu cho phép tác giả câu hỏi đặt các tuỳ chọn mặc định làm tuỳ chọn của người dùng.';
$string['privacy:preference:defaultmark'] = 'Dấu mặc định được đặt cho một câu hỏi nhất định.';
$string['privacy:preference:penalty'] = 'Hình phạt cho mỗi lần thử sai khi chạy câu hỏi bằng cách sử dụng hành vi \'Tương tác với nhiều lần thử\' hoặc \'Chế độ thích ứng\'.';
$string['privacy:preference:shuffleanswers'] = 'Liệu các câu trả lời có nên được tự động xáo trộn hay không.';
$string['refresh'] = 'Làm mới bản xem trước';
$string['shape'] = 'hình dạng';
$string['shape_circle'] = 'vòng tròn';
$string['shape_circle_coords'] = 'x,y;r (trong đó x,y là toạ độ tâm đường tròn và r là bán kính)';
$string['shape_circle_lowercase'] = 'vòng tròn';
$string['shape_polygon'] = 'Đa giác';
$string['shape_polygon_coords'] = 'x1,y1;x2,y2;x3,y3;x4,y4... (trong đó x1, y1 là toạ độ của đỉnh đầu tiên, x2, y2 là toạ độ của đỉnh thứ hai, v.v. Không cần lặp lại toạ độ cho đỉnh đầu tiên để đóng đa giác.)';
$string['shape_polygon_lowercase'] = 'đa giác';
$string['shape_rectangle'] = 'Hình chữ nhật';
$string['shape_rectangle_coords'] = 'x,y;w,h (trong đó x,y là toạ độ của góc trên bên trái của hình chữ nhật và w và h là chiều rộng và chiều cao của hình chữ nhật)';
$string['shape_rectangle_lowercase'] = 'hình chữ nhật';
$string['showmisplaced'] = 'Đánh dấu các vùng thả chưa được đánh dấu chính xác';
$string['shuffleimages'] = 'Xáo trộn các mục kéo mỗi lần thử câu hỏi';
$string['stateincorrectlyplaced'] = 'Nêu rõ những điểm đánh dấu nào được đặt không chính xác';
$string['summariseplace'] = '{$a->no}. {$a->text}';
$string['summariseplaceno'] = 'Vùng thả {$a}';
$string['ytop'] = 'hàng đầu';
