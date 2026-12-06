<?php
// Việt hoá chuỗi tiếng Anh còn sót. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php --lang.
defined('MOODLE_INTERNAL') || die();

$string['completiondetail:items'] = 'Tích xong {$a} mục';
$string['completiondetail:percent'] = 'Tích xong {$a}% các mục';
$string['percentcompleteall'] = 'Tất cả các mục';
$string['percentcomplete'] = 'Các mục bắt buộc';
$string['modulename'] = 'Phiếu tự kiểm tra';
$string['pluginname'] = 'Phiếu tự kiểm tra';

// Câu đã có trên máy giaphuz (build/vi_local_strings.php), gộp vào để deploy.py không ghi đè mất.
$string['or'] = 'HOẶC';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addcomments'] = 'Thêm nhận xét';
$string['additem'] = 'Thêm';
$string['additemalt'] = 'Thêm một mục mới vào danh sách';
$string['additemhere'] = 'Chèn mục mới sau mục này';
$string['addownitems'] = 'Thêm các mục của riêng bạn';
$string['addownitems-stop'] = 'Dừng thêm các mục của riêng bạn';
$string['allowmodulelinks'] = 'Cho phép liên kết mô-đun';
$string['anygrade'] = 'bất kỳ';
$string['anygrouping'] = 'Bất kỳ nhóm nào';
$string['autopopulate'] = 'Hiển thị các mô-đun khoá học trong danh sách kiểm tra';
$string['autopopulate_help'] = 'Điều này sẽ tự động thêm danh sách tất cả các tài nguyên và hoạt động trong khoá học hiện tại vào danh sách kiểm tra.<br />
Danh sách này sẽ được cập nhật với bất kỳ thay đổi nào trong khoá học, bất cứ khi nào bạn truy cập trang \'Chỉnh sửa\' để xem danh sách kiểm tra.<br />
Các mục có thể bị ẩn khỏi danh sách bằng cách nhấp vào biểu tượng \'ẩn\' bên cạnh chúng.<br />
Để xoá các mục tự động khỏi danh sách, thay đổi tuỳ chọn này trở lại thành \'Không\', sau đó nhấp vào \'Xoá các mục mô-đun khoá học\' trên trang \'Chỉnh sửa\'.';
$string['autoupdate'] = 'Kiểm tra khi mô-đun hoàn thành';
$string['autoupdate2'] = 'Kiểm tra khi các khoá học hoặc mô-đun hoàn thành';
$string['autoupdate2_help'] = 'Điều này sẽ tự động đánh dấu các mục trong danh sách kiểm tra của bạn khi bạn hoàn thành hoạt động có liên quan trong khoá học.<br />
Nếu tính năng theo dõi hoàn thành được bật cho một hoạt động cụ thể, thao tác đó sẽ được sử dụng để đánh dấu mục trong danh sách.<br>
Mặt khác, \'hoàn thành\' một hoạt động sẽ khác nhau tuỳ theo hoạt động - \'xem\' tài nguyên, \'gửi\' bài kiểm tra hoặc bài tập, \'đăng\' lên diễn đàn hoặc tham gia với một trò chuyện, v.v. (để biết chi tiết chính xác nguyên nhân khiến một hoạt động được đánh dấu là \'hoàn thành\', hãy yêu cầu quản trị viên trang web của bạn xem trong tệp \'mod/checklist/classes/local/autoupdate.php\')<br>
Nếu một mục được liên kết với một khoá học và khoá học đó đã bật tính năng hoàn thành cho khoá học đó thì mục đó sẽ được cập nhật khi khoá học đó được đánh dấu là hoàn thành.';
$string['autoupdate_help'] = 'Điều này sẽ tự động đánh dấu các mục trong danh sách kiểm tra của bạn khi bạn hoàn thành hoạt động có liên quan trong khoá học.<br />
Nếu tính năng theo dõi hoàn thành được bật cho một hoạt động cụ thể, thao tác đó sẽ được sử dụng để đánh dấu mục trong danh sách.<br>
Mặt khác, \'hoàn thành\' một hoạt động sẽ khác nhau tuỳ theo hoạt động - \'xem\' tài nguyên, \'gửi\' bài kiểm tra hoặc bài tập, \'đăng\' lên diễn đàn hoặc tham gia với một trò chuyện, v.v. (để biết chi tiết chính xác nguyên nhân khiến một hoạt động được đánh dấu là \'hoàn thành\', hãy yêu cầu quản trị viên trang web của bạn xem trong tệp \'mod/checklist/classes/local/autoupdate.php\')<br>';
$string['autoupdatenote'] = 'Dấu \'học sinh\' được cập nhật tự động - sẽ không có bản cập nhật nào được hiển thị cho danh sách kiểm tra \'Chỉ dành cho giáo viên\'';
$string['autoupdatewarning_both'] = 'Có những mục trong danh sách này sẽ được cập nhật tự động (khi học sinh hoàn thành hoạt động liên quan). Tuy nhiên, vì đây là danh sách kiểm tra dành cho \'học sinh và giáo viên\' nên thanh tiến trình sẽ không cập nhật cho đến khi giáo viên đồng ý với số điểm đưa ra.';
$string['autoupdatewarning_student'] = 'Có những mục trong danh sách này sẽ được cập nhật tự động (khi học sinh hoàn thành hoạt động liên quan).';
$string['autoupdatewarning_teacher'] = 'Có những mục trong danh sách này sẽ được cập nhật tự động (khi học sinh hoàn thành hoạt động liên quan).';
$string['calendardescription'] = 'Sự kiện này đã được thêm vào danh sách kiểm tra: {$a}';
$string['canceledititem'] = 'Huỷ bỏ';
$string['changetextcolour'] = 'Màu văn bản tiếp theo';
$string['checkeditemsdeleted'] = 'Đã xoá các mục đã chọn';
$string['checklist'] = 'danh sách kiểm tra';
$string['checklist:addinstance'] = 'Thêm danh sách kiểm tra mới';
$string['checklist:edit'] = 'Tạo và chỉnh sửa danh sách kiểm tra';
$string['checklist:emailoncomplete'] = 'Nhận email hoàn thành';
$string['checklist:preview'] = 'Xem trước danh sách kiểm tra';
$string['checklist:updatelocked'] = 'Cập nhật dấu danh sách kiểm tra bị khoá';
$string['checklist:updateother'] = 'Cập nhật điểm kiểm tra của học sinh';
$string['checklist:updateown'] = 'Cập nhật điểm danh sách kiểm tra của bạn';
$string['checklist:viewmenteereports'] = 'Xem tiến độ của người được cố vấn (chỉ)';
$string['checklist:viewreports'] = 'Xem sự tiến bộ của học sinh';
$string['checklistautoupdate'] = 'Cho phép danh sách kiểm tra tự động cập nhật';
$string['checklistfor'] = 'Danh sách kiểm tra cho';
$string['checklistintro'] = 'Giới thiệu';
$string['checklistsettings'] = 'Cài đặt';
$string['checks'] = 'Dấu kiểm';
$string['choosecourse'] = 'Chọn khoá học...';
$string['commenton'] = 'Bình luận về {$a}';
$string['comments'] = 'Bình luận';
$string['completionpercent'] = 'Số lượng nội dung cần kiểm tra:';
$string['completionpercentgroup'] = 'Yêu cầu kiểm tra';
$string['completionpercentgroup_help'] = 'Nếu \'phần trăm các mục\' được chọn thì người dùng phải đánh dấu ít nhất tỷ lệ phần trăm được chỉ định của các mục trong danh sách kiểm tra để được coi là \'hoàn thành\'. Nếu \'mục\' được chọn thì người dùng phải đánh dấu ít nhất nhiều mục riêng lẻ trong danh sách. Lưu ý nếu bạn chỉ định số mục ở đây lớn hơn số mục trong danh sách kiểm tra thì mục đó sẽ không bao giờ được đánh dấu là hoàn thành.';
$string['configchecklistautoupdate'] = 'Trước khi cho phép điều này, bạn phải thực hiện một số thay đổi đối với mã Moodle cốt lõi, vui lòng xem mod/checklist/README.txt để biết chi tiết';
$string['configshowcompletemymoodle'] = 'Nếu không chọn mục này thì Danh sách kiểm tra đã hoàn thành sẽ bị ẩn khỏi trang \'Moodle của tôi\'';
$string['configshowmymoodle'] = 'Nếu bỏ chọn mục này thì các hoạt động trong Danh sách kiểm tra (có thanh tiến trình) sẽ không còn xuất hiện trên trang \'Moodle của tôi\' nữa';
$string['configshowupdateablemymoodle'] = 'Nếu điều này được chọn thì chỉ những Danh sách kiểm tra có thể cập nhật mới được hiển thị từ trang \'Moodle của tôi\'';
$string['confirmdeleteitem'] = 'Bạn có chắc chắn muốn xoá vĩnh viễn mục danh sách kiểm tra này không?';
$string['deleteitem'] = 'Xoá mục này';
$string['duedatesoncalendar'] = 'Thêm ngày đến hạn vào lịch';
$string['edit'] = 'Chỉnh sửa danh sách kiểm tra';
$string['editchecks'] = 'Chỉnh sửa séc';
$string['editdatesstart'] = 'Chỉnh sửa ngày';
$string['editdatesstop'] = 'Dừng chỉnh sửa ngày';
$string['edititem'] = 'Chỉnh sửa mục này';
$string['emailoncomplete'] = 'Gửi email khi danh sách kiểm tra hoàn tất:';
$string['emailoncomplete_help'] = 'Khi một danh sách kiểm tra hoàn tất, một email thông báo có thể được gửi: tới học viên đã hoàn thành nó, tới tất cả giáo viên trong khoá học hoặc tới cả hai.<br />
Quản trị viên có thể kiểm soát ai nhận được email này bằng cách sử dụng khả năng \'mod:checklist/emailoncomplete\' - theo mặc định tất cả giáo viên và giáo viên không chỉnh sửa đều có khả năng này.
Vì mục đích này, danh sách kiểm tra được coi là \'hoàn thành\' sau khi tất cả các mục đã được đánh dấu - điều này không tính đến bất kỳ tỷ lệ phần trăm hoàn thành nào được xác định trong cài đặt \'Hoàn thành hoạt động\'.';
$string['emailoncompletebody'] = 'Người dùng {$a->user} đã hoàn thành danh sách kiểm tra \'{$a->checklist}\' trong khoá học \'{$a->coursename}\'
Xem danh sách kiểm tra tại đây:';
$string['emailoncompletebodyown'] = 'Bạn đã hoàn thành danh sách kiểm tra \'{$a->checklist}\' trong khoá học \'{$a->coursename}\'
Xem danh sách kiểm tra tại đây:';
$string['emailoncompletesubject'] = 'Người dùng {$a->user} đã hoàn thành danh sách kiểm tra \'{$a->checklist}\'';
$string['emailoncompletesubjectown'] = 'Bạn đã hoàn thành danh sách kiểm tra \'{$a->checklist}\'';
$string['enterurl'] = 'Nhập địa chỉ ...';
$string['errorchecklistitemnotvalid'] = 'Id mục danh sách kiểm tra không thuộc mô-đun khoá học này!';
$string['eventchecklistcomplete'] = 'Danh sách kiểm tra đã hoàn tất';
$string['eventchecklistupdated'] = 'Đã cập nhật danh sách kiểm tra';
$string['eventeditpageviewed'] = 'Chỉnh sửa trang đã xem';
$string['eventreportviewed'] = 'Đã xem báo cáo';
$string['eventstudentchecksupdated'] = 'Đã cập nhật kiểm tra của sinh viên';
$string['eventteacherchecksupdated'] = 'Đã cập nhật kiểm tra của giáo viên';
$string['export'] = 'Xuất khẩu các mặt hàng';
$string['forceupdate'] = 'Cập nhật kiểm tra cho tất cả các mục tự động';
$string['gradetocomplete'] = 'Lớp cần hoàn thành:';
$string['grouping'] = 'Hiển thị để nhóm';
$string['guestsno'] = 'Bạn không có quyền xem danh sách kiểm tra này';
$string['headingitem'] = 'Mục này là một tiêu đề - nó sẽ không có hộp kiểm bên cạnh';
$string['import'] = 'Nhập khẩu các mặt hàng';
$string['importfile'] = 'Chọn tệp để nhập';
$string['importfromcourse'] = 'Toàn bộ khoá học';
$string['importfromsection'] = 'Phần hiện tại';
$string['indentitem'] = 'Mục thụt lề';
$string['itemcomplete'] = 'Đã hoàn thành';
$string['items'] = 'Các mục trong danh sách kiểm tra';
$string['itemstype'] = 'Mặt hàng';
$string['linkcourses'] = 'Cho phép liên kết các mục với khoá học';
$string['linkcourses_desc'] = 'Khi được bật, các mục trong danh sách kiểm tra có thể được liên kết với các khoá học trong Moodle - được đánh dấu là hoàn thành khi khoá học liên quan được hoàn thành. Việc bật tính năng này có thể có một số tác động về hiệu suất khi chỉnh sửa các mục trong danh sách kiểm tra trên các trang web có số lượng lớn khoá học.';
$string['linkto'] = 'Liên kết tới';
$string['linktocourse'] = 'Khoá học liên quan đến mục này';
$string['linktomodule'] = 'Hoạt động liên quan đến mục này';
$string['linktourl'] = 'Liên kết được liên kết với mục này';
$string['lockteachermarks'] = 'Khoá điểm giáo viên';
$string['lockteachermarks_help'] = 'Khi cài đặt này được bật, sau khi giáo viên đã lưu dấu \'Có\', họ sẽ không thể thay đổi cài đặt đó. Người dùng có khả năng \'mod/checklist:updatelocked\' vẫn có thể thay đổi nhãn hiệu.';
$string['lockteachermarkswarning'] = 'Lưu ý: Khi bạn đã lưu các dấu này, bạn sẽ không thể thay đổi bất kỳ dấu \'Có\' nào';
$string['missinguser'] = 'Người dùng không tồn tại';
$string['modulename_help'] = '###### Các tính năng chính
- Tạo danh sách kiểm tra, danh sách việc cần làm hoặc danh sách nhiệm vụ cho học sinh
- Theo dõi tiến độ của học sinh khi đánh dấu vào các mục
- Thụt lề các mục và đánh dấu chúng là tuỳ chọn
- Học sinh có thể thêm các mục và ghi chú riêng tư vào danh sách kiểm tra của mình
- Hiển thị tiến trình một cách trực quan bằng thanh tiến trình và xuất sang sổ điểm

 ###### Cách sử dụng
- Tổ chức các nhiệm vụ khoá học và theo dõi việc hoàn thành
- Giúp học viên quản lý bài tập và thời hạn
- Thêm các nhiệm vụ tuỳ chọn để có thêm tín chỉ hoặc bồi dưỡng
- Nhập các hoạt động khoá học và tự động kiểm tra khi đã hoàn thành
- Sử dụng nhận xét và ghi chú để có phản hồi cá nhân hoá
';
$string['modulename_summary'] = 'Danh sách kiểm tra/danh sách việc cần làm/danh sách nhiệm vụ để học sinh thực hiện';
$string['modulenameplural'] = 'Danh sách kiểm tra';
$string['moveitemdown'] = 'Di chuyển mục xuống';
$string['moveitemup'] = 'Di chuyển mục lên';
$string['noitems'] = 'Không có mục nào trong danh sách kiểm tra';
$string['onlyenrolled'] = 'Chỉ người dùng đang hoạt động';
$string['onlyenrolleddesc'] = 'Khi được chọn, chỉ những người dùng có đăng ký hiện hoạt mới được hiển thị trong danh sách kiểm tra (bỏ chọn để quay lại hành vi cũ)';
$string['openlinkinnewwindow'] = 'Mở trong cửa sổ mới?';
$string['optionalhide'] = 'Ẩn các mục tuỳ chọn';
$string['optionalitem'] = 'Mục này là tuỳ chọn';
$string['optionalshow'] = 'Hiển thị các mục tuỳ chọn';
$string['percent'] = 'Phần trăm các mặt hàng';
$string['pluginadministration'] = 'Quản lý danh sách kiểm tra';
$string['preview'] = 'Xem trước';
$string['privacy:metadata:checklist_check'] = 'Thông tin về những mục trong danh sách kiểm tra đã được người dùng đánh dấu (hoặc được giáo viên đánh dấu cho người dùng) trong một danh sách kiểm tra nhất định';
$string['privacy:metadata:checklist_check:item'] = 'ID của mục danh sách kiểm tra đã được đánh dấu';
$string['privacy:metadata:checklist_check:teacherid'] = 'ID của giáo viên cập nhật lần cuối trạng thái của mục này';
$string['privacy:metadata:checklist_check:teachermark'] = 'Trạng thái được phân bổ cho mục này, cho người dùng, bởi giáo viên';
$string['privacy:metadata:checklist_check:teachertimestamp'] = 'Thời điểm giáo viên phân bổ trạng thái lần cuối cho mục này';
$string['privacy:metadata:checklist_check:userid'] = 'ID của người dùng đã đánh dấu mục này (hoặc, nếu được giáo viên đánh dấu, người dùng đã đánh dấu mục đó)';
$string['privacy:metadata:checklist_check:usertimestamp'] = 'Thời điểm người dùng đánh dấu lần cuối mục này (0 nếu mục này hiện không được đánh dấu)';
$string['privacy:metadata:checklist_comment'] = 'Thông tin về nhận xét của giáo viên về tiến bộ của người dùng đối với danh sách kiểm tra nhất định';
$string['privacy:metadata:checklist_comment:commentby'] = 'ID của người dùng (giáo viên) đã đưa ra nhận xét này';
$string['privacy:metadata:checklist_comment:itemid'] = 'ID của mục danh sách kiểm tra mà nhận xét liên quan đến';
$string['privacy:metadata:checklist_comment:text'] = 'Văn bản của bình luận';
$string['privacy:metadata:checklist_comment:userid'] = 'ID của người dùng (sinh viên) mà bình luận này liên quan đến';
$string['privacy:metadata:checklist_comment_student'] = 'Nhận xét của học sinh về một danh sách kiểm tra nhất định';
$string['privacy:metadata:checklist_comment_student:itemid'] = 'ID của mục danh sách kiểm tra mà nhận xét liên quan đến';
$string['privacy:metadata:checklist_comment_student:text'] = 'Văn bản của bình luận';
$string['privacy:metadata:checklist_comment_student:usermodified'] = 'ID của người dùng (sinh viên) đã đưa ra nhận xét này';
$string['privacy:metadata:checklist_comp_notification'] = 'Theo dõi những người dùng nào đã hoàn thành tất cả các mục trong danh sách kiểm tra của họ để email không bị gửi đi nữa';
$string['privacy:metadata:checklist_comp_notification:checklistid'] = 'ID của danh sách kiểm tra';
$string['privacy:metadata:checklist_comp_notification:iscomplete'] = '1 đã hoàn thành và 0 chưa hoàn thành';
$string['privacy:metadata:checklist_comp_notification:userid'] = 'ID của người dùng đã hoàn thành danh sách kiểm tra';
$string['privacy:metadata:checklist_item'] = 'Thông tin về các mục riêng tư mà người dùng đã thêm vào danh sách kiểm tra nhất định';
$string['privacy:metadata:checklist_item:checklist'] = 'ID của danh sách kiểm tra mục riêng tư này đã được thêm vào';
$string['privacy:metadata:checklist_item:displaytext'] = 'Nội dung của mục danh sách kiểm tra riêng tư';
$string['privacy:metadata:checklist_item:userid'] = 'ID của người dùng đã tạo mục riêng tư này (0 cho các mục do giáo viên tạo và hiển thị cho tất cả người dùng)';
$string['progress'] = 'Tiến độ';
$string['removeauto'] = 'Xoá các mục mô-đun khoá học';
$string['report'] = 'Xem tiến trình';
$string['reporttablesummary'] = 'Bảng hiển thị các mục trong danh sách kiểm tra mà mỗi học sinh đã hoàn thành';
$string['requireditem'] = 'Mục này là bắt buộc - nó phải được hoàn thành';
$string['resetchecklistprogress'] = 'Đặt lại tiến trình danh sách kiểm tra và các mục người dùng';
$string['savechecks'] = 'Lưu';
$string['showcolorchooser'] = 'Trình chọn màu hiển thị';
$string['showcolorchooserdesc'] = 'Hiển thị bộ chọn màu của các thành phần danh sách trong edit.php';
$string['showcompletemymoodle'] = 'Hiển thị Danh sách kiểm tra đã hoàn thành trên trang \'Moodle của tôi\'';
$string['showfulldetails'] = 'Hiển thị đầy đủ chi tiết';
$string['showhidechecked'] = 'Hiển thị/ẩn các mục đã chọn';
$string['showmymoodle'] = 'Hiển thị danh sách kiểm tra trên trang \'Moodle của tôi\'';
$string['showprogressbars'] = 'Hiển thị thanh tiến trình';
$string['showupdateablemymoodle'] = 'Chỉ hiển thị Danh sách kiểm tra có thể cập nhật trên trang \'Moodle của tôi\'';
$string['student_comment_created'] = 'Đã tạo nhận xét của sinh viên';
$string['student_comment_updated'] = 'Đã cập nhật nhận xét của sinh viên';
$string['student_comment_updated_desc'] = 'Người dùng có id {$a->userid} đã cập nhật nhận xét trong danh sách kiểm tra với id mô-đun khoá học {$a->cmid} để có văn bản \'{$a->commenttext}\'';
$string['studentcomments'] = 'Người dùng có thể thêm nhận xét của riêng mình vào các mục trong danh sách kiểm tra';
$string['teacheralongsidecheck'] = 'Học sinh và giáo viên';
$string['teachercomments'] = 'Giáo viên có thể thêm ý kiến';
$string['teacherdate'] = 'Ngày giáo viên cập nhật mục này lần cuối';
$string['teacheredit'] = 'Cập nhật bởi';
$string['teacherid'] = 'Giáo viên cập nhật điểm này lần cuối';
$string['teachermarkno'] = 'Giáo viên nói rằng bạn CHƯA hoàn thành việc này';
$string['teachermarkundecided'] = 'Giáo viên chưa chấm điểm này';
$string['teachermarkyes'] = 'Giáo viên nói rằng bạn đã hoàn thành việc này';
$string['teachernoteditcheck'] = 'Chỉ dành cho sinh viên';
$string['teacheroverwritecheck'] = 'Chỉ có giáo viên';
$string['theme'] = 'Chủ đề hiển thị danh sách kiểm tra';
$string['togglecolumn'] = 'Chuyển đổi cột';
$string['toggledates'] = 'Chuyển đổi tên và ngày';
$string['togglerow'] = 'Chuyển đổi hàng';
$string['unindentitem'] = 'Mục không thụt lề';
$string['update_student_comment_failed'] = 'Không thể cập nhật nhận xét của sinh viên';
$string['updatecompletescore'] = 'Lưu điểm hoàn thành';
$string['updateitem'] = 'cập nhật';
$string['userdate'] = 'Ngày người dùng cập nhật mục này lần cuối';
$string['useritemsallowed'] = 'Người dùng có thể thêm các mục của riêng mình';
$string['useritemsdeleted'] = 'Các mục của người dùng đã bị xoá';
$string['view'] = 'Xem danh sách kiểm tra';
$string['viewall'] = 'Xem tất cả sinh viên';
$string['viewallcancel'] = 'Huỷ bỏ';
$string['viewallsave'] = 'Lưu';
$string['viewsinglereport'] = 'Xem tiến trình của người dùng này';
$string['viewsingleupdate'] = 'Cập nhật tiến trình cho người dùng này';
$string['yesnooverride'] = 'Có, không thể ghi đè';
$string['yesoverride'] = 'Có, có thể ghi đè';
