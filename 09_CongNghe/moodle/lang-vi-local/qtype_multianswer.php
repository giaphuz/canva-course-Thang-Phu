<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['confirmquestionsaveasedited'] = 'Tôi xác nhận rằng tôi muốn câu hỏi được lưu dưới dạng đã chỉnh sửa';
$string['confirmsave'] = 'Xác nhận rồi lưu {$a}';
$string['correctanswer'] = 'Câu trả lời đúng';
$string['correctanswerandfeedback'] = 'Câu trả lời đúng và phản hồi';
$string['corruptedquestion'] = 'Câu hỏi này bị hỏng và chứa các câu hỏi phụ không có trong hệ thống của bạn.';
$string['decodeverifyquestiontext'] = 'Giải mã và xác minh văn bản câu hỏi';
$string['invalidmultianswerquestion'] = 'Câu hỏi chứa câu trả lời được nhúng không hợp lệ (Cloze) ({$a}).';
$string['layout'] = 'Bố cục';
$string['layouthorizontal'] = 'Hàng nút radio nằm ngang';
$string['layoutmultiple_horizontal'] = 'Hàng hộp kiểm ngang';
$string['layoutmultiple_vertical'] = 'Cột hộp kiểm dọc';
$string['layoutselectinline'] = 'Menu thả xuống nội dòng trong văn bản';
$string['layoutundefined'] = 'Bố cục không xác định';
$string['layoutvertical'] = 'Cột dọc của các nút radio';
$string['missingsubquestion'] = 'Câu hỏi phụ này bị thiếu trong hệ thống của bạn và không thể hiển thị.';
$string['multichoicex'] = 'Nhiều lựa chọn {$a}';
$string['nooptionsforsubquestion'] = 'Không thể nhận được các tuỳ chọn cho phần câu hỏi # {$a->sub} (câu hỏi->id={$a->id})';
$string['noquestions'] = 'Câu hỏi Cloze(nhiều câu trả lời) "<strong>{$a}</strong>" không chứa bất kỳ câu hỏi nào';
$string['pleaseananswerallparts'] = 'Hãy trả lời tất cả các phần của câu hỏi.';
$string['pluginname'] = 'Câu trả lời được nhúng (Cloze)';
$string['pluginname_help'] = 'Các câu hỏi có câu trả lời nhúng (Cloze) bao gồm một đoạn văn bản có các câu hỏi như câu hỏi trắc nghiệm và câu trả lời ngắn được nhúng bên trong.';
$string['pluginnameadding'] = 'Thêm câu hỏi có câu trả lời nhúng (Cloze)';
$string['pluginnameediting'] = 'Chỉnh sửa câu hỏi có câu trả lời nhúng (Cloze)';
$string['pluginnamesummary'] = 'Các câu hỏi loại này rất linh hoạt nhưng chỉ có thể được tạo bằng cách nhập văn bản chứa các mã đặc biệt tạo ra các câu hỏi trắc nghiệm, câu trả lời ngắn và câu hỏi số được nhúng.';
$string['privacy:metadata'] = 'Plugin loại câu hỏi Câu trả lời nhúng (Cloze) không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['qtypenotrecognized'] = 'Loại câu hỏi {$a} không được công nhận';
$string['questiondefinition'] = 'Định nghĩa câu hỏi';
$string['questiondeleted'] = 'Đã xoá câu hỏi';
$string['questioninquiz'] = '

 <ul>
<li>thêm hoặc xoá câu hỏi, </li>
<li>thay đổi thứ tự câu hỏi trong văn bản,</li>
<li>thay đổi loại câu hỏi (số, câu trả lời ngắn, trắc nghiệm). </li></ul>
';
$string['questionnotfound'] = 'Không tìm thấy câu hỏi của phần câu hỏi #{$a}';
$string['questionsadded'] = 'Đã thêm câu hỏi';
$string['questionsaveasedited'] = 'Câu hỏi sẽ được lưu dưới dạng đã chỉnh sửa';
$string['questionsless'] = '{$a} (các) câu hỏi ít hơn câu hỏi có nhiều câu trả lời được lưu trữ trong cơ sở dữ liệu';
$string['questionsmissing'] = 'Nội dung câu hỏi phải bao gồm ít nhất một câu trả lời được nhúng.';
$string['questionsmore'] = '{$a} câu hỏi nhiều hơn câu hỏi có nhiều câu trả lời được lưu trữ trong cơ sở dữ liệu';
$string['questiontypechanged'] = 'Loại câu hỏi đã thay đổi';
$string['questiontypechangedcomment'] = 'Ít nhất một loại câu hỏi đã được thay đổi.<br />Bạn có thêm, xoá hoặc di chuyển câu hỏi không?<br />Hãy xem tiếp.';
$string['questionusedinquiz'] = 'Câu hỏi này được sử dụng trong {$a->nb_of_quiz} câu hỏi, tổng số lần thử : {$a->nb_of_attempts} ';
$string['regradeissuenumsubquestionschanged'] = 'Số lượng câu hỏi phụ được nhúng trong câu hỏi đã thay đổi.';
$string['storedqtype'] = 'Loại câu hỏi được lưu trữ {$a}';
$string['subqresponse'] = 'phần {$a->i}: {$a->response}';
$string['unknownquestiontypeofsubquestion'] = 'Loại câu hỏi không xác định: {$a->type} của phần câu hỏi # {$a->sub}';
$string['warningquestionmodified'] = '<b>CẢNH BÁO</b>';
$string['youshouldnot'] = '<b>BẠN KHÔNG NÊN</b>';
