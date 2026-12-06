<?php
// Chỉnh câu chữ tiếng Việt của Moodle cho khoá Canva. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php.
defined('MOODLE_INTERNAL') || die();

$string['clearchoice'] = 'Bỏ lựa chọn';

// Câu đã có trên máy giaphuz (build/vi_local_strings.php), gộp vào để deploy.py không ghi đè mất.
$string['correctansweris'] = 'Đáp án đúng là: {$a}';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['answerhowmany'] = 'Một hay nhiều câu trả lời?';
$string['answerhowmany_desc'] = 'Mặc định nên là một phản hồi (tức là các nút radio) hay nhiều phản hồi (tức là các hộp kiểm).';
$string['answernumbering'] = 'Đánh số các lựa chọn?';
$string['answernumbering123'] = '1., 2., 3., ...';
$string['answernumberingABCD'] = 'A., B., C., ...';
$string['answernumberingIIII'] = 'I., II., III., ...';
$string['answernumbering_desc'] = 'Kiểu đánh số mặc định.';
$string['answernumberingabc'] = 'a., b., c., ...';
$string['answernumberingiii'] = 'i., ii., iii., ...';
$string['answernumberingnone'] = 'Không đánh số';
$string['answersingleno'] = 'Cho phép nhiều câu trả lời';
$string['answersingleyes'] = 'Chỉ một câu trả lời';
$string['choiceno'] = 'Lựa chọn {$a}';
$string['choices'] = 'Lựa chọn có sẵn';
$string['clozeaid'] = 'Nhập từ còn thiếu';
$string['correctanswersare'] = 'Các câu trả lời đúng là: {$a}';
$string['correctfeedback'] = 'Đối với bất kỳ câu trả lời đúng';
$string['deletedchoice'] = 'Lựa chọn này đã bị xoá sau khi nỗ lực được bắt đầu.';
$string['errfractionsaddwrong'] = 'Điểm tích cực mà bạn đã chọn không cộng lại bằng 100%<br />Thay vào đó, chúng cộng lại bằng {$a}%';
$string['errfractionsnomax'] = 'Một trong các lựa chọn phải là 100% để có thể<br />có thể đạt điểm tối đa cho câu hỏi này.';
$string['errgradesetanswerblank'] = 'Đã đặt điểm nhưng Câu trả lời lại trống';
$string['feedback'] = 'Phản hồi';
$string['fillouttwochoices'] = 'Bạn phải điền vào ít nhất hai lựa chọn. Các lựa chọn để trống sẽ không được sử dụng.';
$string['fractionsaddwrong'] = 'Điểm tích cực mà bạn đã chọn không cộng lại bằng 100%<br />Thay vào đó, chúng cộng lại bằng {$a}%<br />Bạn có muốn quay lại và sửa câu hỏi này không?';
$string['fractionsnomax'] = 'Một trong các lựa chọn phải là 100% để<br />có thể đạt điểm tối đa cho câu hỏi này.<br />Bạn có muốn quay lại và sửa câu hỏi này không?';
$string['incorrectfeedback'] = 'Đối với bất kỳ phản hồi không chính xác';
$string['notenoughanswers'] = 'Loại câu hỏi này yêu cầu ít nhất {$a} lựa chọn';
$string['overallcorrectfeedback'] = 'Phản hồi cho bất kỳ câu trả lời đúng';
$string['overallfeedback'] = 'Phản hồi tổng thể';
$string['overallincorrectfeedback'] = 'Phản hồi cho bất kỳ phản hồi không chính xác';
$string['overallpartiallycorrectfeedback'] = 'Phản hồi cho bất kỳ phản hồi nào đúng một phần';
$string['partiallycorrectfeedback'] = 'Đối với bất kỳ phản hồi đúng một phần nào';
$string['pleaseselectananswer'] = 'Hãy chọn một câu trả lời.';
$string['pleaseselectatleastoneanswer'] = 'Vui lòng chọn ít nhất một câu trả lời.';
$string['pluginname_help'] = 'Để trả lời một câu hỏi (có thể bao gồm một hình ảnh), người trả lời sẽ chọn từ nhiều câu trả lời. Một câu hỏi trắc nghiệm có thể có một hoặc nhiều đáp án đúng.';
$string['pluginnameadding'] = 'Thêm câu hỏi trắc nghiệm';
$string['pluginnameediting'] = 'Chỉnh sửa câu hỏi trắc nghiệm';
$string['pluginnamesummary'] = 'Cho phép lựa chọn một hoặc nhiều phản hồi từ danh sách được xác định trước.';
$string['privacy:metadata'] = 'Plugin loại câu hỏi trắc nghiệm cho phép tác giả câu hỏi đặt các tuỳ chọn mặc định làm tuỳ chọn của người dùng.';
$string['privacy:preference:answernumbering'] = 'Nên sử dụng kiểu đánh số nào (\'1, 2, 3, ...\', \'a, b, c, ...\', v.v.).';
$string['privacy:preference:defaultmark'] = 'Dấu mặc định được đặt cho một câu hỏi nhất định.';
$string['privacy:preference:penalty'] = 'Hình phạt cho mỗi lần thử sai khi chạy câu hỏi bằng cách sử dụng hành vi \'Tương tác với nhiều lần thử\' hoặc \'Chế độ thích ứng\'.';
$string['privacy:preference:showstandardinstruction'] = 'Hướng dẫn tiêu chuẩn có được hiển thị hay không.';
$string['privacy:preference:shuffleanswers'] = 'Liệu các câu trả lời có nên được tự động xáo trộn hay không.';
$string['privacy:preference:single'] = 'Câu trả lời là một câu trả lời có nút radio hay nhiều câu trả lời có hộp kiểm.';
$string['regradeissuenumchoiceschanged'] = 'Số lượng lựa chọn trong câu hỏi đã thay đổi.';
$string['selectmulti'] = 'Chọn một hoặc nhiều:';
$string['selectone'] = 'Chọn một:';
$string['showstandardinstruction'] = 'Hiển thị hướng dẫn tiêu chuẩn';
$string['showstandardinstruction_desc'] = 'Hiển thị hướng dẫn "Chọn một:" hay "Chọn một hoặc nhiều:" trước câu trả lời trắc nghiệm.';
$string['showstandardinstruction_help'] = 'Hiển thị hướng dẫn \'Chọn một:\' hay \'Chọn một hoặc nhiều:\' trước các câu trả lời trắc nghiệm. Ngoài ra, bạn có thể bao gồm các hướng dẫn trong văn bản câu hỏi.';
$string['shuffleanswers'] = 'Xáo trộn các lựa chọn?';
$string['shuffleanswers_desc'] = 'Theo mặc định, các tuỳ chọn có nên được xáo trộn ngẫu nhiên cho mỗi lần thử hay không.';
$string['shuffleanswers_help'] = 'Nếu được bật, thứ tự các câu trả lời sẽ được xáo trộn ngẫu nhiên cho mỗi lần thử, miễn là "Xáo trộn trong câu hỏi" trong cài đặt hoạt động cũng được bật.';
$string['singleanswer'] = 'Chọn một câu trả lời.';
$string['toomanyselected'] = 'Bạn đã chọn quá nhiều lựa chọn.';
