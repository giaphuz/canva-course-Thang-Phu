<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['accuracy'] = 'Độ chính xác';
$string['accuracyandbonus'] = 'Độ chính xác + Tiền thưởng';
$string['assumingcertainty'] = 'Bạn đã không chọn một điều chắc chắn. Giả sử: {$a}.';
$string['averagecbmmark'] = 'Điểm CBM trung bình';
$string['basemark'] = 'Dấu cơ sở {$a}';
$string['breakdownbycertainty'] = 'Sự phá vỡ một cách chắc chắn';
$string['cbmbonus'] = 'tiền thưởng CBM';
$string['cbmgradeexplanation'] = 'Đối với CBM, điểm trên được hiển thị tương ứng với mức tối đa cho tất cả các câu đúng ở C=1.';
$string['cbmgrades'] = 'lớp CBM';
$string['cbmgrades_help'] = 'Với phương pháp Chấm điểm dựa trên sự chắc chắn (CBM), việc trả lời đúng mọi câu hỏi với C=1 (độ chắc chắn thấp) sẽ cho điểm 100%. Điểm có thể lên tới 300% nếu mọi câu hỏi đều đúng với C=3 (độ chắc chắn cao). Những quan niệm sai lầm (những câu trả lời sai một cách tự tin) sẽ có điểm thấp hơn nhiều so với những câu trả lời sai được thừa nhận là không chắc chắn. Điều này thậm chí có thể dẫn đến điểm tổng thể tiêu cực.

 **Độ chính xác** là % đúng, bỏ qua sự chắc chắn nhưng được tính theo điểm tối đa của mỗi câu hỏi. Việc phân biệt thành công các câu trả lời có độ tin cậy cao hơn và kém hơn sẽ mang lại điểm cao hơn so với việc chọn ra những câu trả lời có độ tin cậy giống nhau cho mỗi câu hỏi. Điều này được phản ánh trong **Tiền thưởng CBM**. **Độ chính xác** + **Tiền thưởng CBM** là thước đo kiến ​​thức tốt hơn **Độ chính xác**. Những quan niệm sai lầm có thể dẫn đến một phần thưởng tiêu cực, một lời cảnh báo để xem xét cẩn thận những gì đã biết và chưa biết.';
$string['cbmmark'] = 'Dấu CBM {$a}';
$string['certainty'] = 'Sự chắc chắn';
$string['certainty-1'] = 'Không có ý tưởng';
$string['certainty1'] = 'C=1 (Không chắc chắn: <67%)';
$string['certainty2'] = 'C=2 (Giữa: >67%)';
$string['certainty3'] = 'C=3 (Khá chắc chắn: >80%)';
$string['certainty_help'] = 'Việc chấm điểm dựa trên sự chắc chắn đòi hỏi bạn phải cho biết bạn nghĩ câu trả lời của mình đáng tin cậy đến mức nào. Các cấp độ hiện có là:

 Cấp độ chắc chắn | C=1 (Không chắc chắn) | C=2 (Giữa) | C=3 (Chắc chắn rồi)
------------------- | ------------ | --------- | ----------------
Đánh dấu nếu đúng |   1 |    2 |      3
Nếu sai thì đánh dấu |   0 |   -2 |     -6
Xác suất đúng |  <67%        | 67-80%    |    >80%

 Điểm tốt nhất đạt được bằng cách thừa nhận sự không chắc chắn. Ví dụ: nếu bạn cho rằng có nhiều hơn 1 trong 3 khả năng sai, bạn nên nhập C=1 và tránh nguy cơ bị điểm âm.
';
$string['certaintyshort-1'] = 'Không có ý tưởng';
$string['certaintyshort1'] = 'C=1';
$string['certaintyshort2'] = 'C=2';
$string['certaintyshort3'] = 'C=3';
$string['dontknow'] = 'không biết';
$string['foransweredquestions'] = 'Kết quả chỉ dành cho {$a} câu hỏi đã được trả lời';
$string['forentirequiz'] = 'Kết quả cho toàn bộ bài kiểm tra ({$a} câu hỏi)';
$string['howcertainareyou'] = 'Sự chắc chắn{$a->help}: {$a->choices}';
$string['judgementok'] = 'được rồi';
$string['judgementsummary'] = 'Câu trả lời: {$a->responses}. Độ chính xác: {$a->fraction}. (Phạm vi tối ưu {$a->idealrangelow} đến {$a->idealrangehigh}). Bạn đã {$a->judgement} sử dụng mức độ chắc chắn này.';
$string['noquestions'] = 'Không có phản hồi';
$string['overconfident'] = 'quá tự tin';
$string['pluginname'] = 'Trì hoãn phản hồi với CBM';
$string['privacy:metadata'] = 'Plugin Phản hồi hoãn lại với hành vi câu hỏi CBM không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['slightlyoverconfident'] = 'hơi quá tự tin';
$string['slightlyunderconfident'] = 'hơi thiếu tự tin';
$string['underconfident'] = 'thiếu tự tin';
$string['weightx'] = 'Trọng lượng {$a}';
