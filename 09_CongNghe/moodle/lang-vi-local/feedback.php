<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['anonymous_entries'] = 'Mục ẩn danh ({$a})';
$string['append_new_items'] = 'Giữ các câu hỏi hiện có và thêm câu hỏi mới vào cuối';
$string['availableforallcourses'] = 'Có sẵn cho tất cả các khoá học';
$string['browseresponses'] = 'Duyệt phản hồi';
$string['cannotcreatepagebreak'] = 'Không thể thêm ngắt trang ở đầu và chỉ có thể thêm một ngắt trang ở cuối.';
$string['confirmdeleteentry'] = 'Bạn có chắc chắn muốn xoá mục này?';
$string['count_of_nums'] = 'Đếm số';
$string['coursetemplates'] = 'Mẫu khoá học';
$string['delete_entry'] = 'Xoá mục nhập';
$string['delete_old_items'] = 'Ghi đè các câu hỏi hiện có';
$string['depending'] = 'phụ thuộc';
$string['depending_help'] = 'Có thể hiển thị một mục tuỳ thuộc vào giá trị của một mục khác.<br />
<strong>Dưới đây là một ví dụ.</strong><br />
<ul>
<li>Đầu tiên, hãy tạo một mục mà một mục khác sẽ phụ thuộc vào.</li>
<li>Tiếp theo, thêm ngắt trang.</li>
<li>Sau đó, thêm các mục phụ thuộc vào giá trị của mục được tạo trước đó. Chọn mục từ danh sách có nhãn "Mục phụ thuộc" và viết giá trị bắt buộc vào hộp văn bản có nhãn "Giá trị phụ thuộc".</li>
</ul>
<strong>Cấu trúc mục sẽ trông như thế này.</strong>
<ol>
<li>Mục Hỏi: Bạn có ô tô không? A: có/không</li>
<li>Pagebreak</li>
<li>Mục Q: Xe của bạn màu gì?<br />
(mục này phụ thuộc vào mục 1 với giá trị = có)</li>
<li>Mục Q: Tại sao bạn không có ô tô?<br />
(mục này phụ thuộc vào mục 1 với giá trị = không)</li>
<li> ... các mục khác</li>
</ol>';
$string['dependitem'] = 'Mục phụ thuộc';
$string['do_not_analyse_empty_submits'] = 'Bỏ qua các lần gửi trống trong phân tích';
$string['duedate'] = 'Ngày đến hạn';
$string['feedback:edititems'] = 'Chỉnh sửa mục';
$string['feedback:mapcourse'] = 'Ánh xạ các khoá học tới phản hồi toàn cầu';
$string['feedbackupdated'] = 'Đã cập nhật phản hồi.';
$string['gotoallresponses'] = 'Đi đến tất cả các câu trả lời';
$string['handling_error'] = 'Đã xảy ra lỗi khi xử lý hành động của mô-đun phản hồi';
$string['indicator:cognitivedepth'] = 'Phản hồi nhận thức';
$string['indicator:cognitivedepth_help'] = 'Chỉ số này dựa trên mức độ nhận thức sâu sắc mà học sinh đạt được trong hoạt động Phản hồi.';
$string['indicator:cognitivedepthdef'] = 'Phản hồi nhận thức';
$string['indicator:cognitivedepthdef_help'] = 'Người tham gia đã đạt đến tỷ lệ phần trăm tương tác nhận thức do các hoạt động Phản hồi mang lại trong khoảng thời gian phân tích này (Cấp độ = Không xem, Xem, Gửi)';
$string['indicator:socialbreadth'] = 'Phản hồi xã hội';
$string['indicator:socialbreadth_help'] = 'Chỉ số này dựa trên phạm vi xã hội mà học sinh đạt được trong hoạt động Phản hồi.';
$string['indicator:socialbreadthdef'] = 'Phản hồi xã hội';
$string['indicator:socialbreadthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác xã hội do các hoạt động Phản hồi mang lại trong khoảng thời gian phân tích này (Cấp độ = Không tham gia, Người tham gia một mình, Người tham gia với người khác)';
$string['mapcourse'] = 'Phản hồi bản đồ cho các khoá học';
$string['mapcourse_help'] = 'Theo mặc định, các biểu mẫu phản hồi được tạo trên trang chủ của bạn có sẵn trên toàn trang web
và sẽ xuất hiện trong tất cả các khoá học sử dụng khối phản hồi. Bạn có thể buộc biểu mẫu phản hồi xuất hiện bằng cách biến nó thành một khối cố định hoặc giới hạn các khoá học mà biểu mẫu phản hồi sẽ xuất hiện bằng cách ánh xạ nó tới các khoá học cụ thể.';
$string['mapcourseinfo'] = 'Đây là phản hồi trên toàn trang web có sẵn cho tất cả các khoá học sử dụng khối phản hồi. Tuy nhiên, bạn có thể giới hạn các khoá học mà nó sẽ xuất hiện bằng cách ánh xạ chúng. Tìm kiếm khoá học và ánh xạ nó tới phản hồi này.';
$string['mapcoursenone'] = 'Không có khoá học nào được ánh xạ. Phản hồi có sẵn cho tất cả các khoá học';
$string['mapcourses'] = 'Phản hồi bản đồ cho các khoá học';
$string['mappedcourses'] = 'Các khoá học được ánh xạ';
$string['mappingchanged'] = 'Bản đồ khoá học đã được thay đổi';
$string['modulename_summary'] = 'Tạo khảo sát tuỳ chỉnh bằng cách sử dụng các loại câu hỏi khác nhau.';
$string['multichoiceoption'] = '<span class="weight">({$a->weight}) </span>{$a->name}';
$string['nextresponse'] = 'Phản hồi tiếp theo';
$string['no_handler'] = 'Không có trình xử lý hành động nào tồn tại cho';
$string['no_itemname'] = 'Không có tên mục';
$string['non_anonymous_entries'] = 'Các mục không ẩn danh ({$a})';
$string['numberoutofrange'] = 'Số ngoài phạm vi';
$string['numeric_range_from'] = 'Phạm vi từ';
$string['numeric_range_to'] = 'Phạm vi tới';
$string['page-mod-feedback-x'] = 'Bất kỳ trang mô-đun phản hồi nào';
$string['previewquestions'] = 'Xem trước câu hỏi';
$string['previewtemplate'] = 'Đang xem trước mẫu \'{$a}\'';
$string['prevresponse'] = 'Phản hồi trước đó';
$string['privacy:metadata:valuetmp'] = 'Bản ghi câu trả lời cho một câu hỏi trong quá trình gửi.';
$string['questionmoved'] = 'Đã chuyển câu hỏi';
$string['resetting_delete'] = 'Xoá câu trả lời';
$string['responded'] = 'Đã phản hồi';
$string['response_nr'] = 'Số phản hồi';
$string['responsetime'] = 'Thời gian phản hồi';
$string['selected_dump'] = 'Các chỉ mục đã chọn của biến $SESSION được kết xuất bên dưới:';
$string['sitetemplates'] = 'Mẫu trang web';
$string['textfield_size'] = 'Chiều rộng trường văn bản';
$string['whatfor'] = 'Bạn muốn áp dụng mẫu như thế nào?';
