<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addcriterion'] = 'Thêm tiêu chí';
$string['additionalfeedback'] = 'Phản hồi bổ sung';
$string['alwaysshowdefinition'] = 'Cho phép người dùng xem trước phiếu tự đánh giá (nếu không nó sẽ chỉ hiển thị sau khi chấm điểm)';
$string['backtoediting'] = 'Quay lại chỉnh sửa';
$string['confirmdeletecriterion'] = 'Bạn có chắc chắn muốn xoá tiêu chí này?';
$string['confirmdeletelevel'] = 'Bạn có chắc chắn muốn xoá cấp độ này không?';
$string['criterion'] = 'Tiêu chí {$a}';
$string['criterionaddlevel'] = 'Thêm cấp độ';
$string['criteriondelete'] = 'Xoá tiêu chí';
$string['criterionduplicate'] = 'Tiêu chí trùng lặp';
$string['criterionempty'] = 'Bấm để chỉnh sửa tiêu chí';
$string['criterionmovedown'] = 'Di chuyển xuống';
$string['criterionmoveup'] = 'Di chuyển lên';
$string['criterionremark'] = 'Nhận xét cho tiêu chí {$a->description}: {$a->remark}';
$string['definerubric'] = 'Xác định phiếu tự đánh giá';
$string['description'] = 'Mô tả';
$string['enableremarks'] = 'Cho phép người chấm thêm văn bản nhận xét cho từng tiêu chí';
$string['err_mintwolevels'] = 'Mỗi tiêu chí phải có ít nhất hai cấp độ';
$string['err_nocriteria'] = 'Phiếu tự đánh giá phải chứa ít nhất một tiêu chí';
$string['err_nodefinition'] = 'Định nghĩa cấp độ không được để trống';
$string['err_nodescription'] = 'Mô tả tiêu chí không được để trống';
$string['err_novariations'] = 'Các cấp độ tiêu chí không thể có cùng số điểm';
$string['err_scoreformat'] = 'Số điểm cho mỗi cấp độ phải là số hợp lệ';
$string['err_totalscore'] = 'Số điểm tối đa có thể có khi chấm điểm theo thang đánh giá phải lớn hơn 0';
$string['gradingof'] = '{$a} chấm điểm';
$string['level'] = 'Cấp {$a->definition}, {$a->score} điểm.';
$string['leveldefinition'] = 'Định nghĩa cấp độ {$a}';
$string['leveldelete'] = 'Xoá cấp độ {$a}';
$string['levelempty'] = 'Bấm để chỉnh sửa cấp độ';
$string['levelsgroup'] = 'Nhóm cấp độ';
$string['lockzeropoints'] = 'Tính điểm có điểm tối thiểu là điểm tối thiểu có thể đạt được cho phiếu tự đánh giá';
$string['lockzeropoints_help'] = 'Cài đặt này chỉ áp dụng nếu tổng số điểm tối thiểu cho mỗi tiêu chí lớn hơn 0. Nếu được đánh dấu, điểm tối thiểu của hoạt động sẽ là điểm tối thiểu có thể đạt được cho thang đánh giá. Nếu không được chọn, điểm tối thiểu có thể có cho thang đánh giá sẽ được ánh xạ tới điểm tối thiểu có sẵn cho hoạt động (là 0 trừ khi sử dụng thang điểm).';
$string['name'] = 'Tên';
$string['needregrademessage'] = 'Định nghĩa về phiếu tự đánh giá đã được thay đổi sau khi học sinh này được chấm điểm. Học sinh không thể nhìn thấy phiếu tự đánh giá này cho đến khi bạn kiểm tra phiếu tự đánh giá và cập nhật điểm.';
$string['notset'] = 'Chưa đặt';
$string['pluginname'] = 'Phiếu tự đánh giá';
$string['pointsvalue'] = '{$a} điểm';
$string['previewrubric'] = 'Xem trước phiếu tự đánh giá';
$string['privacy:metadata:criterionid'] = 'Mã định danh cho một tiêu chí cụ thể đang được xếp loại.';
$string['privacy:metadata:fillingssummary'] = 'Lưu trữ thông tin về điểm của người dùng được tạo bởi phiếu tự đánh giá.';
$string['privacy:metadata:instanceid'] = 'Mã định danh liên quan đến điểm trong một hoạt động.';
$string['privacy:metadata:levelid'] = 'Mức độ đạt được trong phiếu tự đánh giá.';
$string['privacy:metadata:remark'] = 'Các nhận xét liên quan đến tiêu chí phiếu tự đánh giá đang được đánh giá.';
$string['regrademessage1'] = 'Bạn sắp lưu các thay đổi đối với một phiếu tự đánh giá đã được sử dụng để chấm điểm. Vui lòng cho biết liệu các điểm hiện tại có cần được xem xét hay không. Nếu bạn đặt điều này thì phiếu tự đánh giá sẽ bị ẩn khỏi học sinh cho đến khi mục của họ được phân loại lại.';
$string['regrademessage5'] = 'Bạn sắp lưu những thay đổi quan trọng vào một phiếu tự đánh giá đã được sử dụng để chấm điểm. Giá trị sổ điểm sẽ không thay đổi, nhưng phiếu tự đánh giá sẽ bị ẩn đối với học sinh cho đến khi mục của họ được xếp loại lại.';
$string['regradeoption0'] = 'Không đánh dấu để đánh giá lại';
$string['regradeoption1'] = 'Đánh dấu để nâng cấp';
$string['restoredfromdraft'] = 'LƯU Ý: Lần chấm điểm cuối cùng của người này không được lưu đúng cách nên điểm nháp đã được khôi phục. Nếu bạn muốn huỷ những thay đổi này, hãy sử dụng nút \'Huỷ\' bên dưới.';
$string['rubric'] = 'Phiếu tự đánh giá';
$string['rubricmapping'] = 'Quy tắc ánh xạ điểm để xếp loại';
$string['rubricmappingexplained'] = 'Điểm tối thiểu có thể có cho phiếu tự đánh giá này là <b>{$a->minscore} điểm</b>. Nó sẽ được chuyển đổi thành điểm tối thiểu dành cho hoạt động này (là 0 trừ khi sử dụng thang điểm). Điểm tối đa <b>{$a->maxscore} điểm</b> sẽ được quy đổi thành điểm tối đa. Điểm trung gian sẽ được quy đổi tương ứng.

 Nếu sử dụng thang đo để chấm điểm, điểm sẽ được làm tròn và chuyển đổi thành các phần tử của thang đo như thể chúng là các số nguyên liên tiếp.

 Cách tính điểm này có thể được thay đổi bằng cách chỉnh sửa biểu mẫu và đánh dấu vào ô \'Tính điểm có điểm tối thiểu của điểm tối thiểu có thể đạt được cho phiếu tự đánh giá\'.';
$string['rubricnotcompleted'] = 'Vui lòng chọn một cái gì đó cho mỗi tiêu chí';
$string['rubricoptions'] = 'Tuỳ chọn phiếu tự đánh giá';
$string['rubricstatus'] = 'Tình trạng phiếu tự đánh giá hiện tại';
$string['save'] = 'Lưu';
$string['saverubric'] = 'Lưu phiếu tự đánh giá và chuẩn bị sẵn sàng';
$string['saverubricdraft'] = 'Lưu dưới dạng bản nháp';
$string['scoreinputforlevel'] = 'Điểm đầu vào cho cấp độ {$a}';
$string['scorepostfix'] = '{$a} điểm';
$string['showdescriptionstudent'] = 'Hiển thị mô tả phiếu tự đánh giá cho những người đang được chấm điểm';
$string['showdescriptionteacher'] = 'Hiển thị mô tả phiếu tự đánh giá trong quá trình đánh giá';
$string['showremarksstudent'] = 'Hiển thị nhận xét cho những người được chấm điểm';
$string['showscorestudent'] = 'Hiển thị điểm cho từng cấp độ cho những người được chấm điểm';
$string['showscoreteacher'] = 'Hiển thị điểm cho từng cấp độ trong quá trình đánh giá';
$string['sortlevelsasc'] = 'Sắp xếp thứ tự theo cấp độ:';
$string['sortlevelsasc0'] = 'Giảm dần theo số điểm';
$string['sortlevelsasc1'] = 'Tăng dần theo số điểm';
$string['zerolevelsabsent'] = 'Cảnh báo: Điểm tối thiểu có thể có cho phiếu tự đánh giá này không phải là 0; điều này có thể dẫn đến điểm số không mong muốn cho hoạt động này. Để tránh điều này, mỗi tiêu chí phải có một mức 0 điểm.<br>
Cảnh báo này có thể bị bỏ qua nếu thang đo được sử dụng để chấm điểm và các mức tối thiểu trong thang đánh giá tương ứng với giá trị tối thiểu của thang đo.';
