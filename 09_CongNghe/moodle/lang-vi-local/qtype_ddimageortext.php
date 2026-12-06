<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addmoredropzones'] = 'Khoảng trống cho {no} vùng thả nữa';
$string['addmoreimages'] = 'Khoảng trống cho {no} mục có thể kéo khác';
$string['answer'] = 'Trả lời';
$string['bgimage'] = 'Hình nền';
$string['blank'] = 'chỗ trống';
$string['correctansweris'] = 'Câu trả lời đúng là: {$a}';
$string['deletedchoice'] = '[Đã xoá lựa chọn]';
$string['draggableimage'] = 'Hình ảnh có thể kéo được';
$string['draggableitem'] = 'Mục có thể kéo được';
$string['draggableitemheader'] = 'Vật phẩm có thể kéo được {$a}';
$string['draggableitems'] = 'Các mục có thể kéo được';
$string['draggableitemtype'] = 'loại';
$string['draggableword'] = 'Văn bản có thể kéo';
$string['dropbackground'] = 'Hình nền để kéo điểm đánh dấu vào';
$string['dropzone'] = 'Vùng thả {$a}';
$string['dropzoneheader'] = 'Vùng thả';
$string['dropzonevisibility'] = 'Khả năng hiển thị vùng thả';
$string['dropzonevisibility_help'] = 'Vùng thả có nên trong suốt để chúng không che mất các phần của hình nền không? Các vật phẩm có thể kéo sẽ bám vào vùng thả gần đó.';
$string['dropzonevisibility_hideoption'] = 'Vùng thả trong suốt';
$string['dropzonevisibility_showoption'] = 'Hiển thị vùng thả';
$string['dropzonevisibilitydesc'] = 'Đường viền sẽ vẫn hiển thị khi chỉnh sửa câu hỏi để giúp thiết lập vùng thả.';
$string['formerror_disallowedtags'] = 'Chỉ cho phép thẻ "{$a}" trong văn bản có thể kéo này.';
$string['formerror_dragrequired'] = 'Bạn phải thêm ít nhất một mục có thể kéo vào câu hỏi này.';
$string['formerror_droprequired'] = 'Bạn phải xác định ít nhất một vùng thả câu hỏi này.';
$string['formerror_multipledraginstance'] = 'Bạn đã chọn hình ảnh này {$a} nhiều lần làm lựa chọn chính xác cho vùng thả nhưng nó không được đánh dấu là mục kéo không giới hạn.';
$string['formerror_multipledraginstance2'] = 'Bạn đã chọn hình ảnh này nhiều lần làm lựa chọn chính xác cho vùng thả nhưng nó không được đánh dấu là mục kéo không giới hạn.';
$string['formerror_noallowedtags'] = 'Thẻ HTML không được phép trong văn bản này vì đây là văn bản thay thế cho hình ảnh có thể kéo được.';
$string['formerror_nobgimage'] = 'Bạn cần chọn một hình ảnh để sử dụng làm nền cho vùng kéo và thả.';
$string['formerror_nofile'] = 'Bạn cần tải lên hoặc chọn một tập tin để sử dụng ở đây.';
$string['formerror_nofile3'] = 'Bạn cần chọn một tệp hình ảnh ở đây hoặc xoá nhãn liên quan và bỏ chọn hộp kiểm không giới hạn.';
$string['formerror_noimageselected'] = 'Bạn cần chọn mục kéo là lựa chọn chính xác cho vùng thả này.';
$string['formerror_notintxleft'] = 'Toạ độ x phải là số nguyên.';
$string['formerror_notintytop'] = 'Toạ độ y phải là số nguyên.';
$string['formerror_noxleft'] = 'Bạn phải cung cấp giá trị cho toạ độ x ở góc trên bên trái của vùng thả này. Bạn có thể kéo thả vùng thả phía trên để thiết lập toạ độ hoặc nhập thủ công tại đây.';
$string['formerror_noytop'] = 'Bạn phải cung cấp giá trị cho toạ độ y ở góc trên cùng bên trái của vùng thả này. Bạn có thể kéo thả vùng thả phía trên để thiết lập toạ độ hoặc nhập thủ công tại đây.';
$string['infinite'] = 'Không giới hạn';
$string['label'] = 'văn bản';
$string['nolabel'] = 'Không có văn bản nhãn';
$string['pleasedraganimagetoeachdropregion'] = 'Câu trả lời của bạn chưa đầy đủ; vui lòng kéo một mục vào từng khu vực thả.';
$string['pluginname'] = 'Kéo và thả vào hình ảnh';
$string['pluginname_help'] = 'Câu hỏi kéo và thả vào hình ảnh yêu cầu người trả lời kéo hình ảnh hoặc nhãn văn bản và thả chúng vào các vùng thả xác định trên hình nền. Các mục có thể kéo có thể được nhóm lại để tất cả các mục trong một nhóm cụ thể có màu giống như vùng thả. Các mục có thể kéo được đánh dấu là không giới hạn có thể được thả vào nhiều vùng.';
$string['pluginnameadding'] = 'Thêm tính năng kéo và thả vào hình ảnh';
$string['pluginnameediting'] = 'Chỉnh sửa kéo và thả vào hình ảnh';
$string['pluginnamesummary'] = 'Hình ảnh hoặc nhãn văn bản được kéo và thả vào vùng thả trên hình nền.

 Lưu ý: Người dùng khiếm thị không thể truy cập loại câu hỏi này.';
$string['previewareaheader'] = 'Xem trước';
$string['previewareamessage'] = 'Chọn hình nền, chỉ định các mục có thể kéo và xác định vùng thả trên hình nền mà chúng phải được kéo vào.';
$string['privacy:metadata'] = 'Kéo và thả vào plugin loại câu hỏi hình ảnh cho phép tác giả câu hỏi đặt các tuỳ chọn mặc định làm tuỳ chọn của người dùng.';
$string['privacy:preference:defaultmark'] = 'Dấu mặc định được đặt cho một câu hỏi nhất định.';
$string['privacy:preference:penalty'] = 'Hình phạt cho mỗi lần thử sai khi chạy câu hỏi bằng cách sử dụng hành vi \'Tương tác với nhiều lần thử\' hoặc \'Chế độ thích ứng\'.';
$string['privacy:preference:shuffleanswers'] = 'Liệu các câu trả lời có nên được tự động xáo trộn hay không.';
$string['refresh'] = 'Làm mới bản xem trước';
$string['shuffleimages'] = 'Xáo trộn các mục kéo mỗi lần thử câu hỏi';
$string['summarisechoice'] = '{$a->no}. {$a->text}';
$string['summarisechoiceno'] = 'Mục {$a}';
$string['summariseplace'] = '{$a->no}. {$a->text}';
$string['summariseplaceno'] = 'Vùng thả {$a}';
$string['xleft'] = 'trái';
$string['ytop'] = 'hàng đầu';
