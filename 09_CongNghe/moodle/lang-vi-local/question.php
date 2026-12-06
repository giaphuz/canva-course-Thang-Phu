<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['alwayslatest'] = 'Luôn mới nhất';
$string['answerx'] = 'Trả lời {$a}';
$string['banksincourse'] = 'Ngân hàng câu hỏi trong khoá học này';
$string['cannotcreate'] = 'Không thể tạo mục mới trong bảng question_attempts';
$string['cannotregradedifferentqtype'] = 'Không thể xếp hạng lại với một câu hỏi thuộc loại khác.';
$string['changepublishstatuscat'] = '<a href="{$a->caturl}">Danh mục "{$a->name}"</a> trong khoá học "{$a->coursename}" sẽ có trạng thái chia sẻ thay đổi từ {$a->changefrom} thành {$a->changeto}.';
$string['coursenamebankname'] = '{$a->coursename} - {$a->bankname}';
$string['courserestore'] = 'Khôi phục khoá học';
$string['createdefault'] = 'Tạo ngân hàng câu hỏi mặc định';
$string['cwrqpfsinfo'] = '<p>Trong quá trình nâng cấp lên Moodle 1.9, chúng tôi sẽ tách các danh mục câu hỏi thành
bối cảnh khác nhau. Một số danh mục câu hỏi và câu hỏi trên trang web của bạn sẽ phải thay đổi trạng thái chia sẻ 
. Điều này là cần thiết trong trường hợp hiếm hoi khi một hoặc nhiều câu hỏi \'ngẫu nhiên\' trong bài kiểm tra được thiết lập để chọn từ hỗn hợp các danh mục
được chia sẻ và không được chia sẻ (như trường hợp trên trang web này). Điều này xảy ra khi một câu hỏi \'ngẫu nhiên\' được đặt để chọn
từ các danh mục phụ và một hoặc nhiều danh mục phụ có trạng thái chia sẻ khác với danh mục chính trong đó
câu hỏi ngẫu nhiên được tạo.</p>
<p>Các danh mục câu hỏi sau đây, từ đó các câu hỏi \'ngẫu nhiên\' trong danh mục chính chọn câu hỏi,
sẽ có trạng thái chia sẻ của chúng thay đổi thành trạng thái chia sẻ tương tự như danh mục với câu hỏi \'ngẫu nhiên\' trong
về việc nâng cấp lên Moodle 1.9. Các danh mục sau sẽ có trạng thái chia sẻ thay đổi. Các câu hỏi
bị ảnh hưởng sẽ tiếp tục có tác dụng trong tất cả các câu đố hiện có cho đến khi bạn xoá chúng khỏi các câu đố này.</p>';
$string['defaultbank'] = '{$a->coursename} ngân hàng câu hỏi khoá học';
$string['defaultcreated'] = 'Đã tạo ngân hàng câu hỏi mặc định.';
$string['deletequestiontitle'] = 'Xoá câu hỏi?';
$string['deletequestiontitle_plural'] = 'Xoá câu hỏi?';
$string['deleteselectedquestioncheck'] = 'Thao tác này sẽ xoá các phiên bản đã chọn của câu hỏi sau:<br /><br />{$a}';
$string['deleteversiontitle'] = 'Xoá phiên bản đã chọn?';
$string['deleteversiontitle_plural'] = 'Xoá các phiên bản đã chọn?';
$string['disabledbanks'] = 'Tất cả các loại mô-đun ngân hàng câu hỏi đều bị vô hiệu hoá.';
$string['erroraccessingcontext'] = 'Không thể truy cập ngữ cảnh';
$string['erroritemappearsmorethanoncewithdifferentweight'] = 'Câu hỏi ({$a}) xuất hiện nhiều lần với trọng số khác nhau ở các vị trí khác nhau của bài kiểm tra. Điều này hiện không được báo cáo thống kê hỗ trợ và có thể khiến số liệu thống kê cho câu hỏi này không đáng tin cậy.';
$string['eventqbankdisabled'] = 'Đã tắt plugin ngân hàng câu hỏi';
$string['eventqbankenabled'] = 'Đã bật plugin ngân hàng câu hỏi';
$string['fieldinquestion'] = '{$a->fieldname} {$a->questionindentifier}';
$string['fieldinquestionpre'] = '{$a->questionindentifier} {$a->fieldname}';
$string['filterbytags'] = 'Lọc theo thẻ...';
$string['importwrongfileencoding'] = 'Tệp bạn đã chọn không sử dụng mã hoá ký tự UTF-8. Tệp {$a} phải sử dụng UTF-8.';
$string['invalidcategory'] = 'Danh mục không hợp lệ được cung cấp cho chế độ xem ngân hàng câu hỏi này.';
$string['invalidcategoryeditq'] = 'Danh mục không hợp lệ được cung cấp cho chế độ xem ngân hàng câu hỏi này. Hãy yêu cầu quản trị viên của bạn thử chạy tập lệnh question/cli/fix_set_references_category_context.php.';
$string['invalidgradequestion'] = 'Điểm ({$a->grades}) không khớp với các lựa chọn điểm - câu hỏi \'{$a->question}\' bị bỏ qua.';
$string['invalidquestiontype'] = 'Loại câu hỏi không hợp lệ: {$a}';
$string['linkedfiledoesntexist'] = 'Tệp được liên kết {$a} không tồn tại';
$string['missingcapability'] = 'Bạn phải có khả năng cho phép sử dụng hoặc quản lý câu hỏi, ví dụ: {$a}.';
$string['missingoption'] = 'Câu hỏi cloze {$a} thiếu các tuỳ chọn';
$string['moveqtoanothercontext'] = 'Chuyển câu hỏi sang bối cảnh khác.';
$string['nobankpermissions'] = 'Bạn không có quyền truy cập vào bất kỳ ngân hàng câu hỏi nào trong khoá học này.';
$string['nobanks'] = 'Khoá học này chưa có ngân hàng câu hỏi chia sẻ nào.';
$string['noconditionspecified'] = 'Vui lòng chỉ định một điều kiện';
$string['nopermissionedit'] = 'Bạn không có quyền chỉnh sửa câu hỏi từ đây.';
$string['noquestionbanks'] = 'Không tìm thấy plugin ngân hàng câu hỏi.';
$string['novirtualquestiontype'] = 'Không có loại câu hỏi ảo cho loại câu hỏi {$a}';
$string['otherbanks'] = 'Các hoạt động khác có câu hỏi';
$string['otherbanksdesc'] = 'Các câu hỏi trong ngân hàng câu hỏi của các hoạt động này không được sử dụng ở nơi khác.';
$string['otherquestionbank'] = 'Tất cả ngân hàng câu hỏi';
$string['otherquestionbankstoomany'] = 'Hơn {$a} kết quả. Bạn cần phải tinh chỉnh tìm kiếm của bạn.';
$string['previewbank'] = 'Xem trước ngân hàng câu hỏi được chia sẻ';
$string['privacy:metadata:database:question:questiontext'] = 'Văn bản câu hỏi.';
$string['privacy:metadata:database:question_attempt_step_data'] = 'Các bước thử câu hỏi có thể có dữ liệu bổ sung cụ thể cho bước đó. Dữ liệu được lưu trữ trong bảng step_data.';
$string['privacy:metadata:database:question_attempt_step_data:name'] = 'Tên của mục dữ liệu.';
$string['privacy:metadata:database:question_attempt_step_data:value'] = 'Giá trị của mục dữ liệu.';
$string['privacy:metadata:database:question_attempt_steps'] = 'Mỗi lần thử câu hỏi có một số bước để chỉ ra các giai đoạn khác nhau từ khi bắt đầu đến khi hoàn thành cho đến khi chấm điểm. Bảng này lưu trữ thông tin cho từng bước này.';
$string['privacy:metadata:database:question_attempt_steps:fraction'] = 'Điểm được trao cho lần thử câu hỏi này được tính theo giá trị trên 1.';
$string['privacy:metadata:database:question_attempt_steps:state'] = 'Trạng thái của bước thử câu hỏi này ở cuối quá trình chuyển đổi bước.';
$string['privacy:metadata:database:question_attempt_steps:timecreated'] = 'Ngày và giờ bắt đầu quá trình chuyển đổi bước này.';
$string['privacy:metadata:database:question_attempt_steps:userid'] = 'Người dùng đã thực hiện chuyển đổi bước.';
$string['privacy:metadata:database:question_attempts'] = 'Thông tin về nỗ lực trả lời một câu hỏi cụ thể.';
$string['privacy:metadata:database:question_attempts:flagged'] = 'Dấu hiệu cho thấy người dùng đã gắn cờ câu hỏi này trong lần thử.';
$string['privacy:metadata:database:question_bank_entries'] = 'Thông tin chi tiết về một mục nhập ngân hàng câu hỏi cụ thể.';
$string['privacy:metadata:database:question_bank_entries:ownerid'] = 'Người sở hữu mục nhập ngân hàng câu hỏi.';
$string['privacy:metadata:link:qbehaviour'] = 'Hệ thống con Câu hỏi sử dụng loại plugin Hành vi Câu hỏi.';
$string['privacy:metadata:link:qformat'] = 'Hệ thống con Câu hỏi sử dụng loại plugin Định dạng Câu hỏi cho mục đích nhập và xuất câu hỏi ở các định dạng khác nhau.';
$string['privacy:metadata:link:qtype'] = 'Hệ thống con Câu hỏi tương tác với loại plugin Loại Câu hỏi chứa các loại câu hỏi khác nhau.';
$string['qbanknotfound'] = 'Plugin ngân hàng câu hỏi \'{$a}\' không tồn tại hoặc không được công nhận.';
$string['question_version'] = 'Phiên bản câu hỏi';
$string['question_versionshort'] = 'v{$a}';
$string['questionaffected'] = '<a href="{$a->qurl}">Câu hỏi "{$a->name}" ({$a->qtype})</a> nằm trong danh mục câu hỏi này nhưng cũng đang được sử dụng trong <a href="{$a->qurl}">bài kiểm tra "{$a->quizname}"</a> trong khoá học khác "{$a->coursename}".';
$string['questionbank_plural'] = 'Ngân hàng câu hỏi';
$string['questionbanknavigation'] = 'Ngân hàng câu hỏi điều hướng cấp ba';
$string['questioncount'] = 'Câu hỏi: {$a}';
$string['questiondefaultssave'] = 'Lưu các tuỳ chọn câu hỏi làm mặc định tuỳ chọn của người dùng';
$string['questiondefaultssave_desc'] = 'Liệu các tuỳ chọn câu hỏi như \'Dấu mặc định\', \'Một hoặc nhiều câu trả lời?\' v.v. nên được lưu làm tuỳ chọn của người dùng khi gửi biểu mẫu câu hỏi chỉnh sửa, để sử dụng làm mặc định vào lần tiếp theo người dùng truy cập vào biểu mẫu.';
$string['questionediting'] = 'Chỉnh sửa câu hỏi';
$string['questionediting_desc'] = 'Các cài đặt này áp dụng để chỉnh sửa biểu mẫu câu hỏi.';
$string['questionloaderror'] = 'Không thể tải các tuỳ chọn câu hỏi.';
$string['questionnameandquestionversion'] = '{$a->name} v{$a->version}';
$string['quizquestionbank'] = 'Ngân hàng câu hỏi trắc nghiệm này';
$string['recentlyviewedquestionbanks'] = 'Ngân hàng câu hỏi được xem gần đây';
$string['restoremultipletopcats'] = 'Tệp sao lưu chứa nhiều danh mục câu hỏi cấp cao nhất cho ngữ cảnh {$a}.';
$string['shortversioninfo'] = 'v{$a->version} (của {$a->latestversion})';
$string['shortversioninfolatest'] = 'v{$a->version} (mới nhất)';
$string['showquestiontext_full'] = 'Có, với hình ảnh, phương tiện, v.v.';
$string['showquestiontext_off'] = 'Không';
$string['showquestiontext_plain'] = 'Có, chỉ văn bản';
$string['switchbank'] = 'Chuyển đổi ngân hàng';
$string['switchergoback'] = 'Quay lại';
$string['switchersearchbyname'] = 'Tìm kiếm theo tên...';
$string['switcherselectbank'] = 'Chọn ngân hàng câu hỏi';
$string['systembank'] = 'Hệ thống ngân hàng câu hỏi chia sẻ';
$string['systembankdescription'] = 'Ngân hàng câu hỏi này được tạo tự động khi trang web được nâng cấp.';
$string['topfor'] = 'Hàng đầu với giá {$a}';
$string['upgradeproblemunknowncategory'] = 'Đã phát hiện sự cố khi nâng cấp danh mục câu hỏi. Danh mục {$a->id} đề cập đến cha mẹ {$a->parent}, không tồn tại. Phụ huynh đã thay đổi để khắc phục sự cố.';
$string['version_selection'] = 'Phiên bản {$a->version}';
$string['versioninfo'] = 'Phiên bản {$a->version} (của {$a->latestversion})';
$string['versioninfolatest'] = 'Phiên bản {$a->version} (mới nhất)';
$string['versioninfolatestshort'] = 'v{$a} (mới nhất)';
$string['wrongprefix'] = 'Tiền tố tên được định dạng sai {$a}';
