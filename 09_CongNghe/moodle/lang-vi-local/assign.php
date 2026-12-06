<?php
// Chỉnh câu chữ tiếng Việt của Moodle cho khoá Canva. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php.
defined('MOODLE_INTERNAL') || die();

$string['nosubmissionyet'] = 'Bạn chưa nộp bài';
$string['submissionstatus_'] = 'Chưa nộp';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['activityattachments'] = 'Tệp đính kèm hoạt động bài tập';
$string['activitydate:submissionsdue'] = 'Đến hạn:';
$string['activitydate:submissionsopen'] = 'Mở ra:';
$string['activitydate:submissionsopened'] = 'Đã mở:';
$string['activityeditor'] = 'Hướng dẫn hoạt động';
$string['activityeditor_help'] = 'Những hành động bạn muốn học sinh hoàn thành cho bài tập này. Điều này chỉ được hiển thị trên trang nộp bài khi học sinh chỉnh sửa và nộp bài tập của mình.';
$string['activityoverview'] = 'Bạn có nhiệm vụ cần quan tâm';
$string['addnewattempt_help'] = 'Thao tác này sẽ tạo một bài nộp trống mới để bạn làm việc.';
$string['addnewattemptfromprevious_help'] = 'Thao tác này sẽ sao chép nội dung của bài gửi trước đó của bạn sang bài gửi mới để bạn tiếp tục.';
$string['addnewgroupoverride'] = 'Thêm ghi đè nhóm';
$string['addnewuseroverride'] = 'Thêm ghi đè người dùng';
$string['addsubmission_help'] = 'Bạn chưa nộp hồ sơ.';
$string['allocatedmarker'] = 'Điểm đánh dấu được phân bổ';
$string['allocatedmarker_help'] = 'Điểm đánh dấu được phân bổ cho lần gửi này.';
$string['allowsubmissions'] = 'Cho phép người dùng tiếp tục gửi bài tập này.';
$string['allowsubmissionsfromdate_help'] = 'Nếu được bật, sinh viên sẽ không thể nộp bài trước ngày này. Nếu bị vô hiệu hoá, học sinh sẽ có thể bắt đầu gửi ngay.';
$string['allowsubmissionsshort'] = 'Cho phép thay đổi nội dung gửi';
$string['alwaysshowdescription'] = 'Luôn hiển thị mô tả';
$string['alwaysshowdescription_help'] = 'Nếu bị tắt, mô tả bài tập ở trên sẽ chỉ hiển thị với học sinh vào ngày "Cho phép nộp bài từ".';
$string['assign:addinstance'] = 'Thêm nhiệm vụ mới';
$string['assign:editothersubmission'] = 'Chỉnh sửa bài nộp của sinh viên khác';
$string['assign:exportownsubmission'] = 'Xuất bài nộp riêng';
$string['assign:grantextension'] = 'Gia hạn trợ cấp';
$string['assign:manageallocations'] = 'Quản lý điểm đánh dấu được phân bổ cho bài nộp';
$string['assign:managegrades'] = 'Đánh giá và công bố điểm';
$string['assign:managemarkedallocations'] = 'Quản lý các điểm đánh dấu được phân bổ cho các bài nộp sau khi họ đã đánh dấu';
$string['assign:manageoptionalallocations'] = 'Quản lý các điểm đánh dấu tuỳ chọn được phân bổ cho bài nộp';
$string['assign:manageoverrides'] = 'Quản lý ghi đè bài tập';
$string['assign:managerestrictedgrades'] = 'Quản lý các điểm bị hạn chế bởi nhiều yêu cầu chấm điểm';
$string['assign:receivegradernotifications'] = 'Nhận thông báo nộp bài của học sinh';
$string['assign:releasegrades'] = 'Công bố điểm';
$string['assign:revealidentities'] = 'Tiết lộ danh tính học sinh';
$string['assign:reviewgrades'] = 'Đánh giá điểm';
$string['assign:showhiddengrader'] = 'Xem danh tính của một học sinh ẩn';
$string['assign:viewblinddetails'] = 'Xem danh tính sinh viên khi bật tính năng gửi ẩn danh';
$string['assign:viewgrades'] = 'Xem điểm';
$string['assign:viewownsubmissionsummary'] = 'Xem tóm tắt nội dung gửi của riêng bạn';
$string['assignfeedback'] = 'Plugin phản hồi';
$string['assignfeedbackpluginname'] = 'Plugin phản hồi';
$string['assignmentduedigesthtml'] = '<p>Xin chào {$a->firstname},</p>
<p>Các bài tập sau sẽ đến hạn vào <strong>{$a->duedate}</strong>.</p>
{$a->digest}';
$string['assignmentduedigestitem'] = '<strong>{$a->assignmentname}</strong> tất nhiên là {$a->coursename}<br/>
<strong>Due: {$a->duetime}</strong><br/>
<a href="{$a->url}" aria-label="Đi tới {$a->assignmentname}">Đi tới đến hoạt động</a>';
$string['assignmentduedigestsms'] = 'Một hoặc nhiều nhiệm vụ phải hoàn thành trong 7 ngày. Đăng nhập để xem các bài tập sắp tới.';
$string['assignmentduedigestsubject'] = 'Bạn có bài tập phải nộp trong 7 ngày nữa';
$string['assignmentduesoonhtml'] = '<p>Xin chào {$a->firstname},</p>
<p>Bài tập <strong>{$a->assignmentname}</strong> tất nhiên {$a->coursename} sắp đến hạn.</p>
<p><strong>Hạn nộp: {$a->duedate}</strong></p>
<p><a href="{$a->url}">Đi tới hoạt động</a></p>';
$string['assignmentduesoonofflinehtml'] = '<p>Xin chào {$a->firstname},</p>
<p>Bài tập <strong>{$a->assignmentname}</strong> tất nhiên là {$a->coursename} sắp đến hạn.</p>
<p>Nếu bạn đã gửi tác phẩm của mình thì không cần phải làm gì thêm bắt buộc.</p>
<p><strong>Due: {$a->duedate}</strong></p>
<p><a href="{$a->url}">Đi tới hoạt động</a></p>';
$string['assignmentduesoonsms'] = 'Bài tập {$a->assignmentname} của bạn sẽ đến hạn vào {$a->duedate}: {$a->shortlink}';
$string['assignmentduesoonsubject'] = 'Đến hạn vào {$a->duedate}: {$a->assignmentname}';
$string['assignmentmail'] = '{$a->grader} đã đăng một số phản hồi về bài tập
nộp cho \'{$a->assignment}\'

 Bạn có thể thấy nó được đính kèm vào bài tập nộp của bạn:

 {$a->url}';
$string['assignmentmailhtml'] = '<p>{$a->grader} đã đăng một số phản hồi về việc gửi bài tập của bạn cho \'{$a->assignment}\'.</p>
<p>Bạn có thể thấy phản hồi này được thêm vào <a href="{$a->url}">nộp bài tập</a>.</p> của bạn';
$string['assignmentmailsmall'] = '{$a->grader} đã đăng một số phản hồi về bài tập
của bạn gửi cho \'{$a->assignment}\' Bạn có thể thấy phản hồi đó được thêm vào bài nộp của bạn';
$string['assignmentoverduehtml'] = '<p>Xin chào {$a->firstname},</p>
<p><strong>{$a->assignmentname}</strong> tất nhiên {$a->coursename} đến hạn vào <strong>{$a->duedate}</strong>.</p>
<p>Bạn vẫn có thể gửi bài tập của mình nhưng bài nộp của bạn sẽ bị đánh dấu là nộp muộn.</p>
<p><a href="{$a->url}">Đi tới hoạt động</a></p>';
$string['assignmentoverduehtmlcutoffsnippet'] = '<strong>bởi {$a->cutoffdate}</strong>';
$string['assignmentoverduesms'] = 'Bài tập {$a->assignmentname} của bạn đã quá hạn vào {$a->duedate}: {$a->shortlink}';
$string['assignmentoverduesubject'] = 'Quá hạn: {$a->assignmentname}';
$string['assignmentplugins'] = 'Plugin bài tập';
$string['assignmentsperpage'] = 'Bài tập trên mỗi trang';
$string['assignsubmission'] = 'Plugin gửi';
$string['assignsubmissionpluginname'] = 'Plugin gửi';
$string['attemptheading'] = 'Cố gắng {$a->attemptnumber}: {$a->submissionsummary}';
$string['attemptreopenmethod_automatic'] = 'Tự động';
$string['attemptreopenmethod_automatic_help'] = 'Sau mỗi lần thử, lần tiếp theo sẽ được cấp tự động sau khi chấm điểm.';
$string['attemptreopenmethod_help'] = 'Cài đặt này kiểm soát cách học sinh được phép thực hiện bài tập này. Đối với mỗi lần thử, điểm và phản hồi sẽ được lưu lại và giáo viên cũng như học sinh có thể xem được. Các tuỳ chọn là:

 * Thủ công - Sau mỗi lần thử, bạn có thể cấp lần tiếp theo thông qua trang Bài gửi hoặc trang Trình chấm.
* Tự động - Sau mỗi lần thử, lần tiếp theo sẽ tự động được cấp sau khi chấm điểm.
* Tự động cho đến khi đạt - Sau mỗi lần thi, lần thi tiếp theo sẽ tự động được cấp sau khi chấm điểm, cho đến khi học sinh đạt điểm đậu.';
$string['attemptreopenmethod_manual_help'] = 'Sau mỗi lần thử, bạn có thể cấp lần tiếp theo thông qua trang Bài gửi hoặc trang Trình chấm.';
$string['attemptreopenmethod_none'] = 'không bao giờ';
$string['attemptreopenmethod_untilpass_help'] = 'Sau mỗi lần thi, lần thi tiếp theo sẽ được cấp tự động sau khi chấm điểm, cho đến khi học sinh đạt được điểm đậu.';
$string['availability'] = 'sẵn có';
$string['back'] = 'Quay lại';
$string['backtoassignment'] = 'Quay lại bài tập';
$string['batchoperationaddattempt'] = 'Cấp nỗ lực';
$string['batchoperationconfirmaddattempt'] = 'Cho phép một lần thử khác đối với các bài gửi đã chọn?';
$string['batchoperationconfirmdownloadselected'] = 'Tải xuống các bài nộp đã chọn?';
$string['batchoperationconfirmgrantextension'] = 'Cấp một phần mở rộng cho tất cả các bài nộp đã chọn?';
$string['batchoperationconfirmlock'] = 'Khoá tất cả bài gửi đã chọn?';
$string['batchoperationconfirmremovesubmission'] = 'Xoá bài gửi đã chọn?';
$string['batchoperationconfirmreverttodraft'] = 'Hoàn nguyên các bài gửi đã chọn về bản nháp?';
$string['batchoperationconfirmsetmarkingallocation'] = 'Đặt phân bổ đánh dấu cho tất cả các bài nộp đã chọn?';
$string['batchoperationconfirmsetmarkingworkflowstate'] = 'Đặt trạng thái đánh dấu quy trình công việc cho tất cả các bài nộp đã chọn?';
$string['batchoperationconfirmunlock'] = 'Mở khoá tất cả các bài gửi đã chọn?';
$string['batchoperationdownloadselected'] = 'Tải xuống';
$string['batchoperationgrantextension'] = 'Gia hạn';
$string['batchoperationlock'] = 'Khoá';
$string['batchoperationremovesubmission'] = 'Xoá';
$string['batchoperationreverttodraft'] = 'Hoàn nguyên về bản nháp';
$string['batchoperationsdescription'] = 'Với sự lựa chọn...';
$string['batchoperationsetmarkingallocation'] = 'Phân bổ điểm đánh dấu';
$string['batchoperationsetmarkingworkflowstate'] = 'Thay đổi trạng thái đánh dấu';
$string['batchoperationunlock'] = 'Mở khoá';
$string['batchsetallocatedmarker'] = 'Đặt điểm đánh dấu được phân bổ cho {$a} người dùng đã chọn.';
$string['batchsetmarkingworkflowstateforusers'] = 'Đặt trạng thái đánh dấu quy trình công việc cho {$a} người dùng đã chọn.';
$string['blindmarking'] = 'Bài gửi ẩn danh';
$string['blindmarkingnogradewarning'] = 'Việc gửi ẩn danh được kích hoạt cho hoạt động này. Điểm sẽ không được thêm vào sổ điểm cho đến khi danh tính học sinh được tiết lộ thông qua menu "Hành động".';
$string['bulkactionsselection'] = 'Lựa chọn hành động hàng loạt';
$string['cachedef_overrides'] = 'Thông tin ghi đè của người dùng và nhóm';
$string['calendarextension'] = '{$a} sắp đến hạn (gia hạn)';
$string['caneditsubmission'] = 'Bạn có thể chỉnh sửa nội dung gửi của mình và gửi sau khi hết thời hạn, nhưng nó sẽ bị đánh dấu là muộn.';
$string['changeallocatedmarkersaftergrade'] = 'Một số người dùng được chọn đã đồng ý điểm có thể được cập nhật nếu điểm đánh dấu được phân bổ thay đổi.';
$string['confirmstart'] = 'Bạn có {$a} để hoàn thành nhiệm vụ này. Khi bạn bắt đầu, đồng hồ sẽ bắt đầu đếm ngược và không thể tạm dừng.';
$string['conversionexception'] = 'Không thể chuyển đổi bài tập. Ngoại lệ là: {$a}.';
$string['couldnotcreatenewassignmentinstance'] = 'Không thể tạo phiên bản bài tập mới.';
$string['couldnotfindassignmenttoupgrade'] = 'Không thể tìm thấy phiên bản nhiệm vụ cũ để nâng cấp.';
$string['crontask'] = 'Xử lý nền cho mô-đun bài tập';
$string['cutoffdate'] = 'Ngày kết thúc';
$string['cutoffdatecolon'] = 'Ngày hết hạn: {$a}';
$string['cutoffdatefromdatevalidation'] = 'Ngày hết hạn không được sớm hơn ngày cho phép nộp hồ sơ.';
$string['cutoffdatevalidation'] = 'Ngày hết hạn không thể sớm hơn ngày đáo hạn.';
$string['defaultgradescale'] = 'thang điểm';
$string['defaultgradescale_help'] = 'Thang điểm mặc định cho bài tập mới. Chỉ có cân tiêu chuẩn mới có sẵn.';
$string['defaultgradetype'] = 'Loại lớp';
$string['defaultgradetype_help'] = 'Loại điểm mặc định cho bài tập mới.';
$string['download all submissions'] = 'Tải xuống tất cả các bài nộp trong một tệp zip.';
$string['downloadasfolders_help'] = 'Bài tập nộp có thể được tải xuống trong các thư mục. Sau đó, mỗi lần gửi sẽ được đặt trong một thư mục riêng, với cấu trúc thư mục được giữ nguyên cho mọi thư mục con và các tệp không được đổi tên.';
$string['duedate_help'] = 'Đây là lúc nhiệm vụ đến hạn. Các bài nộp vẫn sẽ được phép nộp sau ngày này, nhưng bất kỳ bài tập nào nộp sau ngày này sẽ bị đánh dấu là nộp muộn. Đặt ngày hết hạn bài tập để ngăn việc nộp bài sau một ngày nhất định.';
$string['duedateaftersubmissionvalidation'] = 'Ngày đến hạn phải sau ngày cho phép nộp hồ sơ.';
$string['duedatevalidation'] = 'Ngày đến hạn không được sớm hơn ngày cho phép nộp hồ sơ.';
$string['duplicateoverride'] = 'Ghi đè trùng lặp';
$string['editaction'] = 'Hành động...';
$string['editoverride'] = 'Chỉnh sửa ghi đè';
$string['enableoptionalmarker'] = 'Bật điểm đánh dấu tuỳ chọn';
$string['enableoptionalmarkeraftergraded'] = 'Việc kích hoạt điểm đánh dấu tuỳ chọn mới sẽ xoá điểm hiện tại.';
$string['enabletimelimit'] = 'Bật bài tập theo thời gian';
$string['enabletimelimit_help'] = 'Nếu được bật, bạn có thể đặt giới hạn thời gian trên trang cài đặt bài tập.';
$string['errorgradechangessaveddetail'] = 'Những thay đổi về điểm và phản hồi chưa được lưu.';
$string['errorrecordmodified'] = 'Điểm không được lưu vì ai đó đã sửa đổi một hoặc nhiều bản ghi gần đây hơn so với thời điểm bạn tải trang.';
$string['eventagreedgradecalculated'] = 'Đã tính điểm đồng ý';
$string['eventbatchsetmarkerallocationviewed'] = 'Phân bổ điểm đánh dấu tập hợp đã xem';
$string['eventbatchsetworkflowstateviewed'] = 'Đã xem trạng thái quy trình làm việc của tập hợp hàng loạt.';
$string['eventextensiongranted'] = 'Một phần mở rộng đã được cấp.';
$string['eventmarkeradded'] = 'Điểm đánh dấu được phân bổ';
$string['eventmarkerenabledupdated'] = 'Đã cập nhật trạng thái bật điểm đánh dấu';
$string['eventmarkerremoved'] = 'Điểm đánh dấu chưa được phân bổ';
$string['eventmarkerupdated'] = 'Điểm đánh dấu được phân bổ đã được cập nhật.';
$string['eventoverridecreated'] = 'Đã tạo ghi đè bài tập';
$string['eventoverridedeleted'] = 'Đã xoá ghi đè bài tập';
$string['eventoverrideupdated'] = 'Đã cập nhật ghi đè bài tập';
$string['eventremovesubmissionformviewed'] = 'Xoá xác nhận gửi đã xem.';
$string['eventrevealidentitiesconfirmationpageviewed'] = 'Tiết lộ trang xác nhận danh tính đã xem.';
$string['eventsubmissionconfirmationformviewed'] = 'Đã xem mẫu xác nhận gửi.';
$string['eventsubmissionformviewed'] = 'Mẫu gửi đã được xem.';
$string['eventsubmissionmarked'] = 'Bài nộp đã được đánh dấu.';
$string['eventsubmissionremoved'] = 'Đã xoá bài gửi.';
$string['eventsubmissionviewed'] = 'Đã xem bài nộp.';
$string['eventworkflowstateupdated'] = 'Trạng thái của quy trình làm việc đã được cập nhật.';
$string['extensionduedatecurrent'] = 'Ngày đến hạn gia hạn hiện tại';
$string['extensionduedatenone'] = 'không có';
$string['extensionduedaterange'] = 'Khác nhau giữa {$a->earliest} và {$a->latest}';
$string['extensionduedatewithout'] = 'Người dùng không có tiện ích mở rộng hiện tại: {$a}';
$string['extensionnotafterfromdate'] = 'Ngày gia hạn phải sau ngày cho phép gửi từ ngày';
$string['feedbackavailableanonsms'] = 'Phản hồi mới về \'{$a->assignment}\' trong \'{$a->coursefullname}\'. Đăng nhập để xem';
$string['feedbackavailablesms'] = 'Phản hồi mới về \'{$a->assignment}\' trong \'{$a->coursefullname}\'. Đăng nhập để xem';
$string['filterall'] = 'Tất cả';
$string['filtergraded'] = 'Đã chấm điểm';
$string['filtergrantedextension'] = 'Đã cấp gia hạn';
$string['gradeactions'] = 'Hành động chấm điểm';
$string['gradebreakdown'] = 'Phân tích điểm';
$string['gradedfollowupsubmit'] = 'Đã chấm điểm - gửi lại';
$string['gradelocked'] = 'Điểm này bị khoá hoặc ghi đè trong sổ điểm.';
$string['gradeoutof'] = 'Điểm ra khỏi {$a}';
$string['gradepenalty'] = 'Mức phạt';
$string['gradepenalty_help'] = 'Nếu được bật, hình phạt sẽ được áp dụng cho các bài tập được gửi sau ngày đáo hạn.';
$string['gradersubmissionupdatedsms'] = '{$a->username} đã cập nhật bài nộp của họ cho bài tập \'{$a->assignment}\' trong \'{$a->coursefullname}\'. Đăng nhập để xem';
$string['gradestudent'] = 'Học sinh lớp: (id={$a->id}, họ tên={$a->fullname}). ';
$string['gradingduedate'] = 'Nhắc tôi chấm điểm';
$string['gradingduedate_help'] = 'Ngày dự kiến hoàn thành việc đánh dấu bài nộp. Ngày này được dùng để ưu tiên thông báo trên trang tổng quan cho giáo viên.';
$string['gradingdueduedatevalidation'] = 'Nhắc tôi chấm điểm theo ngày không được sớm hơn ngày đến hạn.';
$string['gradingduefromdatevalidation'] = 'Nhắc tôi chấm điểm theo ngày không được sớm hơn ngày cho phép nộp bài.';
$string['gradingrestricted'] = 'Việc chấm điểm bị hạn chế cho đến khi tất cả các điểm chấm đã hoàn thành việc chấm điểm.';
$string['grantextension'] = 'Gia hạn trợ cấp';
$string['grantextensionforusers'] = 'Gia hạn trợ cấp cho {$a} sinh viên';
$string['groupoverrides'] = 'Ghi đè nhóm';
$string['groupoverridesdeleted'] = 'Đã xoá ghi đè nhóm';
$string['inactiveoverridehelp'] = '* Ghi đè này không hoạt động vì quyền truy cập của người dùng vào hoạt động bị hạn chế. Điều này có thể do sự phân công nhóm hoặc vai trò, các hạn chế truy cập khác hoặc hoạt động bị ẩn.';
$string['includesuspendedparticipants'] = 'Bao gồm những người tham gia bị đình chỉ';
$string['indicator:cognitivedepth'] = 'Bài tập nhận thức';
$string['indicator:cognitivedepth_help'] = 'Chỉ số này dựa trên mức độ nhận thức sâu sắc mà học sinh đạt được trong một hoạt động được giao.';
$string['indicator:cognitivedepthdef'] = 'Bài tập nhận thức';
$string['indicator:cognitivedepthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác nhận thức do các hoạt động Bài tập mang lại trong khoảng thời gian phân tích này (Cấp độ = Không xem, Xem, Gửi, Xem phản hồi, Nhận xét về phản hồi, Gửi lại sau khi xem phản hồi)';
$string['indicator:socialbreadth'] = 'Bài tập xã hội';
$string['indicator:socialbreadth_help'] = 'Chỉ số này dựa trên phạm vi xã hội mà học sinh đạt được trong một hoạt động được giao.';
$string['indicator:socialbreadthdef'] = 'Bài tập xã hội';
$string['indicator:socialbreadthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác xã hội do các hoạt động Nhiệm vụ mang lại trong khoảng thời gian phân tích này (Cấp độ = Không tham gia, Người tham gia một mình, Người tham gia với người khác)';
$string['introattachments_help'] = 'Có thể thêm các tệp bổ sung để sử dụng trong bài tập, chẳng hạn như mẫu câu trả lời.';
$string['invalidfloatforgrade'] = 'Không thể hiểu được điểm được cung cấp: {$a}';
$string['invalidgroupid'] = 'ID nhóm không hợp lệ';
$string['invalidmarkerallocation:notenoughmarkers'] = 'Không có đủ điểm đánh dấu ({$a->markers}) để đáp ứng số lượng yêu cầu cho bài tập này ({$a->requested}).';
$string['invalidoverrideid'] = 'Id ghi đè không hợp lệ';
$string['invaliduserid'] = 'ID người dùng không hợp lệ';
$string['markactions'] = 'Đánh dấu hành động';
$string['markallocatedsubmissions'] = 'Đánh dấu các bài nộp được phân bổ';
$string['markerallocations'] = 'Phân bổ điểm đánh dấu';
$string['markercount'] = 'Số lượng điểm đánh dấu cần thiết';
$string['markercount_help'] = 'Số lượng điểm đánh dấu cần thiết cho bài tập. Điều này không bao gồm các điểm đánh dấu tuỳ chọn.';
$string['markercountdecreasevalidation'] = 'Không thể giảm số lượng điểm đánh dấu cần thiết vì nó sẽ loại bỏ các điểm đánh dấu được phân bổ.';
$string['markernumber'] = 'Điểm đánh dấu {$a}';
$string['markgradeaverage'] = 'Điểm trung bình';
$string['markgradeaverage_help'] = 'Tính điểm trung bình của tất cả các điểm đã cho.';
$string['markgrademanual'] = 'Hướng dẫn sử dụng';
$string['markgrademanual_help'] = 'Không tính toán; chỉ nhập thủ công.';
$string['markgrademaximum'] = 'Điểm tối đa';
$string['markgrademaximum_help'] = 'Sử dụng điểm cao nhất trong tất cả các điểm được đưa ra.';
$string['markingallocation'] = 'Sử dụng phân bổ đánh dấu';
$string['markingallocation_help'] = 'Nếu được bật cùng với quy trình chấm điểm, điểm đánh dấu có thể được phân bổ cho các học sinh cụ thể.';
$string['markinganonymous'] = 'Cho phép tiết lộ một phần điểm trong khi đánh dấu ẩn danh';
$string['markinganonymous_help'] = 'Nếu được bật cùng với quy trình đánh dấu và gửi ẩn danh, nó sẽ cho phép công bố một phần điểm trong khi đánh dấu ẩn danh.';
$string['markinginprogresswarning'] = 'Bạn có điểm đã được nhập nhưng chưa được đặt là "Đánh dấu đã hoàn thành". Chỉ các điểm ở trạng thái này mới đủ điều kiện để tính điểm.';
$string['markingstate'] = 'Trạng thái đánh dấu';
$string['markingworkflow'] = 'Sử dụng quy trình đánh dấu';
$string['markingworkflow_help'] = 'Nếu được bật, điểm sẽ trải qua một loạt các giai đoạn của quy trình làm việc trước khi được công bố cho học sinh. Điều này cho phép thực hiện nhiều vòng chấm điểm và cho phép công bố điểm cho tất cả học sinh cùng một lúc.';
$string['markingworkflowstate'] = 'Đánh dấu trạng thái quy trình làm việc';
$string['markingworkflowstate_help'] = 'Các trạng thái quy trình làm việc có thể có có thể bao gồm (tuỳ thuộc vào quyền của bạn):

 * Chưa được đánh dấu - điểm đánh dấu chưa bắt đầu
* Đang đánh dấu - điểm đánh dấu đã bắt đầu nhưng chưa kết thúc
* Đánh dấu đã hoàn thành - điểm đánh dấu đã kết thúc nhưng có thể cần quay lại để kiểm tra/sửa chữa
* Đang xem xét - việc chấm điểm hiện do giáo viên phụ trách kiểm tra chất lượng
* Sẵn sàng công bố - giáo viên phụ trách hài lòng với việc chấm điểm nhưng có thể đợi trước khi cho học sinh truy cập vào điểm
* Được công bố - học sinh có thể truy cập điểm/phản hồi';
$string['markingworkflowstateinmarking'] = 'Trong việc đánh dấu';
$string['markingworkflowstatereadyforreview'] = 'Đánh dấu hoàn thành';
$string['marknoun'] = 'Đánh dấu';
$string['markoutof'] = 'Đánh dấu ra khỏi {$a}';
$string['markoutof_help'] = 'Nhập điểm cho bài nộp của học sinh tại đây. Bạn có thể bao gồm số thập phân.';
$string['marks'] = 'Điểm';
$string['markverb'] = 'Đánh dấu';
$string['maxattempts_help'] = 'Số lần nộp bài tối đa mà một học sinh có thể thực hiện. Sau khi đạt đến con số này, bài nộp không thể được mở lại nữa.';
$string['maxmarkercount'] = 'Giới hạn điểm đánh dấu yêu cầu tối đa';
$string['maxmarkercount_help'] = 'Số lượng điểm đánh dấu bắt buộc tối đa có thể được chọn cho một bài tập.';
$string['maxoptionalmarkercount'] = 'Giới hạn đánh dấu tuỳ chọn tối đa';
$string['maxoptionalmarkercount_help'] = 'Số lượng điểm đánh dấu tuỳ chọn tối đa có thể được chọn cho một bài tập.';
$string['maxperpage_help'] = 'Số lượng bài tập tối đa mà người chấm có thể hiển thị trên trang chấm bài tập. Cài đặt này rất hữu ích trong việc tránh hết thời gian chờ cho các khoá học có số lượng lớn người tham gia.';
$string['messageprovider:assign_due_digest'] = 'Bài tập đến hạn trong thông báo 7 ngày';
$string['messageprovider:assign_due_soon'] = 'Thông báo bài tập sắp đến hạn';
$string['messageprovider:assign_overdue'] = 'Thông báo bài tập quá hạn';
$string['modulename_help'] = '#### Các tính năng chính
* Cung cấp hướng dẫn và yêu cầu cho bài tập
* Cho phép học sinh gửi bất kỳ loại tệp nào hoặc nhập trực tiếp vào trình soạn thảo văn bản trực tuyến
* Quản lý thời hạn và kiểm soát xem các bài nộp muộn có được chấp nhận hay không
* Sử dụng phiếu tự đánh giá hoặc hướng dẫn chấm điểm để cho điểm và phản hồi
* Học sinh có thể nộp cá nhân hoặc theo nhóm

 #### Cách sử dụng
* Thu thập các bài tiểu luận hoặc bài tập để phản hồi và chấm điểm
* Đặt nhiệm vụ nhóm trong đó học sinh gửi một bài thuyết trình được chia sẻ
* Ghi lại và chấm điểm bài làm ngoại tuyến, chẳng hạn như buổi biểu diễn trong lớp hoặc các chuyến đi thực tế';
$string['modulename_summary'] = 'Thu thập các bài nộp của sinh viên như bài tiểu luận, báo cáo hoặc dự án và cung cấp phản hồi và điểm số.';
$string['moreusers'] = '{$a} thêm...';
$string['multimarkmethod'] = 'Tính điểm';
$string['multimarkmethod_help'] = 'Cách tính điểm khi có nhiều điểm';
$string['multimarkrounding'] = 'Làm tròn';
$string['multimarkrounding:down'] = 'Làm tròn xuống';
$string['multimarkrounding:down_help'] = 'Điểm trung bình sẽ được làm tròn xuống số nguyên gần nhất.';
$string['multimarkrounding:natural'] = 'Làm tròn tự nhiên';
$string['multimarkrounding:natural_help'] = 'Điểm trung bình sẽ được làm tròn lên hoặc xuống một cách tự nhiên đến số nguyên gần nhất.';
$string['multimarkrounding:none'] = 'Không làm tròn';
$string['multimarkrounding:none_help'] = 'Điểm trung bình sẽ không được làm tròn.';
$string['multimarkrounding:up'] = 'làm tròn lên';
$string['multimarkrounding:up_help'] = 'Điểm trung bình sẽ được làm tròn đến số nguyên gần nhất.';
$string['multimarkrounding_help'] = 'Làm tròn lên, làm tròn xuống, tự nhiên hay không làm tròn khi tính điểm trung bình';
$string['multimarkupdate'] = 'Cập nhật điểm đã thống nhất';
$string['multimarkupdate:clear'] = 'Xoá điểm đã đồng ý';
$string['multimarkupdate:clear_help'] = 'Xoá điểm đã thoả thuận cho tất cả các lần thử mới nhất.';
$string['multimarkupdate:none'] = 'Giữ điểm đã thống nhất hiện tại';
$string['multimarkupdate:none_help'] = 'Giữ nguyên các điểm đã thống nhất hiện tại cho đến khi việc phân bổ điểm hoặc điểm đánh dấu được cập nhật.';
$string['multimarkupdate:recalculate'] = 'Tính lại điểm đã thống nhất';
$string['multimarkupdate:recalculate_help'] = 'Tính lại điểm đã thoả thuận cho tất cả các lần thử mới nhất bằng cách sử dụng chiến lược đã chọn.';
$string['multimarkupdatecalculatevalidation'] = 'Bạn phải chọn có cập nhật các điểm đã thống nhất hiện có hay không khi thay đổi nhiều cài đặt tính điểm.';
$string['multimarkupdateenable'] = 'Một số điểm đã được trao. Nếu bạn muốn kích hoạt tính năng đánh dấu nhiều lần, bạn phải chọn cách xử lý những điểm này theo điểm đã thống nhất.';
$string['multimarkupdatemarkervalidation'] = 'Bạn phải chọn có cập nhật các điểm đã thống nhất hiện có hay không khi tăng số lượng điểm đánh dấu bắt buộc.';
$string['multimarkupdatemessage'] = 'Một số điểm đã được thống nhất đã được xác định. Nếu bạn muốn thay đổi phương pháp tính toán hoặc tăng yêu cầu về điểm, bạn phải chọn cách cập nhật điểm đã thống nhất hiện có.';
$string['nextuser'] = 'Người dùng tiếp theo';
$string['nogroupoverrides'] = 'Hiện tại không có ghi đè nhóm nào.';
$string['nomoresubmissionsaccepted'] = 'Chỉ được phép đối với những người tham gia đã được gia hạn';
$string['nooverridedata'] = 'Bạn phải ghi đè ít nhất một trong các cài đặt bài tập.';
$string['notifystudents'] = 'Thông báo cho sinh viên';
$string['nouseroverrides'] = 'Hiện tại không có ghi đè người dùng.';
$string['numberofsubmissionsneedgradinglabel'] = 'Cần chấm điểm: {$a}';
$string['opensubmissionexists'] = 'Việc gửi bài tập mở đã tồn tại.';
$string['optionalmarkercount'] = 'Số lượng điểm đánh dấu tuỳ chọn';
$string['optionalmarkercount_help'] = 'Số lượng điểm đánh dấu tuỳ chọn cho bài tập.';
$string['optionalmarkercountdecreasevalidation'] = 'Không thể giảm số lượng điểm đánh dấu tuỳ chọn vì nó sẽ loại bỏ các điểm đánh dấu được phân bổ hoặc kích hoạt.';
$string['override'] = 'ghi đè';
$string['overridecannotsetboth'] = 'Không thể đặt cả userid và groupid';
$string['overridechangegroupid'] = 'Không thể thay đổi ID nhóm của ghi đè hiện tại';
$string['overridechangeuserid'] = 'Không thể thay đổi ID người dùng của ghi đè hiện có';
$string['overridedeletegroupsure'] = 'Bạn có chắc chắn muốn xoá phần ghi đè cho nhóm {$a} không?';
$string['overridedeleteusersure'] = 'Bạn có chắc chắn muốn xoá ghi đè cho người dùng {$a} không?';
$string['overridegroup'] = 'Ghi đè nhóm';
$string['overridemustseteitheruserorgroup'] = 'Ghi đè phải chỉ định người dùng hoặc nhóm';
$string['overridereason'] = 'Lý do ghi đè';
$string['overridereason_help'] = 'Tuỳ chọn ghi lại lý do ghi đè này.';
$string['overriderecalculatepenalty'] = 'Tính lại hình phạt cho (những) người dùng trong phần ghi đè';
$string['overrides'] = 'Ghi đè';
$string['overrideuser'] = 'Ghi đè người dùng';
$string['overrideusereventname'] = '{$a->assign} - Ghi đè';
$string['page-mod-assign-view'] = 'Trang chính của mô-đun bài tập và trang nộp bài';
$string['page-mod-assign-x'] = 'Bất kỳ trang mô-đun bài tập nào';
$string['penaltyduedatechangemessage'] = 'Một số điểm đã được trao. Để thay đổi ngày đến hạn, tắt/bật hình phạt, trước tiên bạn phải chọn có tính lại điểm hiện có hay không.';
$string['previoususer'] = 'Người dùng trước';
$string['privacy:blindmarkingidentifier'] = 'Mã định danh được sử dụng để gửi ẩn danh';
$string['privacy:metadata:assignallocatedmarker'] = 'Lưu trữ ánh xạ giữa các điểm đánh dấu được phân bổ và bài tập của học sinh';
$string['privacy:metadata:assigndownloadasfolders'] = 'Tuỳ chọn của người dùng về việc có nên tải nhiều tệp gửi vào thư mục hay không';
$string['privacy:metadata:assignfilter'] = 'Các tuỳ chọn bộ lọc như \'Đã gửi\', \'Chưa gửi\', \'Yêu cầu chấm điểm\' và \'Được gia hạn\'';
$string['privacy:metadata:assignmark'] = 'Lưu trữ dấu hiệu người dùng cho bài tập';
$string['privacy:metadata:assignmarkerfilter'] = 'Lọc tóm tắt bài tập theo điểm đánh dấu được chỉ định.';
$string['privacy:metadata:assignoverrides'] = 'Lưu trữ thông tin ghi đè cho bài tập';
$string['privacy:metadata:assignoverrides:reason'] = 'Ghi chú tuỳ chọn ghi lại lý do ghi đè bài tập.';
$string['privacy:metadata:assignquickgrading'] = 'Ưu tiên về việc có sử dụng phân loại nhanh hay không.';
$string['privacy:metadata:assignuserflags'] = 'Lưu trữ dữ liệu meta người dùng như ngày gia hạn';
$string['privacy:metadata:assignusermapping'] = 'Ánh xạ cho các bài gửi ẩn danh';
$string['privacy:metadata:assignworkflowfilter'] = 'Lọc theo các giai đoạn quy trình công việc khác nhau.';
$string['privacy:metadata:grade'] = 'Điểm số cho việc nộp bài tập này. Có thể được xác định bằng thang đo/biểu mẫu nâng cao, v.v. nhưng sẽ luôn được chuyển đổi về số dấu phẩy động.';
$string['privacy:metadata:latest'] = 'Đơn giản hoá rất nhiều các truy vấn chỉ muốn biết thông tin về lần thử mới nhất.';
$string['privacy:metadata:markerenabled'] = 'Liệu điểm đánh dấu tuỳ chọn có được bật hay không';
$string['privacy:metadata:markeroptional'] = 'Điểm đánh dấu được phân bổ có phải là tuỳ chọn hay không';
$string['privacy:metadata:timestarted'] = 'Time started';
$string['quickgrading_help'] = 'Chấm điểm nhanh cho phép bạn chấm điểm (và kết quả học tập) trực tiếp trong bảng bài nộp. Việc chấm điểm nhanh không tương thích với việc chấm điểm nâng cao và không được khuyến khích khi có nhiều điểm đánh dấu.';
$string['recordid'] = 'Mã định danh';
$string['removeallgroupoverrides'] = 'All group overrides';
$string['removealluseroverrides'] = 'All user overrides';
$string['removesubmissionconfirmforstudentwithtimelimit'] = 'Bạn có chắc chắn muốn xoá nội dung gửi cho {$a} không? Xin lưu ý rằng điều này sẽ không đặt lại giới hạn thời gian của học sinh. Bạn có thể cho thêm thời gian bằng cách thêm ghi đè người dùng giới hạn thời gian.';
$string['removesubmissionconfirmwithtimelimit'] = 'Bạn có chắc chắn muốn xoá nội dung gửi của mình không? Xin lưu ý rằng điều này sẽ không thiết lập lại giới hạn thời gian của bạn.';
$string['reopenuntilpassincompatiblewithblindmarking'] = 'Mở lại cho đến khi tuỳ chọn vượt qua không tương thích với bài nộp ẩn danh, vì điểm không được công bố vào sổ điểm cho đến khi danh tính học sinh được tiết lộ.';
$string['resizelayout'] = 'Resize layout';
$string['reverttodraftforgroup'] = 'Hoàn nguyên bài gửi về bản nháp cho nhóm {$a}.';
$string['saveoverrideandstay'] = 'Lưu và nhập ghi đè khác';
$string['search:activity'] = 'Bài tập - thông tin hoạt động';
$string['sendnotificationduedatesoon'] = 'Thông báo cho người dùng về ngày đến hạn của bài tập';
$string['sendnotificationduedigest'] = 'Thông báo cho người dùng về các nhiệm vụ phải thực hiện trong 7 ngày';
$string['sendnotificationoverdue'] = 'Thông báo cho người dùng về nhiệm vụ đã quá hạn';
$string['sendstudentnotifications_help'] = 'Đánh dấu vào ô này để gửi thông báo về điểm hoặc phản hồi cập nhật. Nếu bài tập sử dụng quy trình chấm điểm hoặc điểm bị ẩn trong báo cáo của học sinh thì thông báo sẽ không được gửi cho đến khi điểm được công bố.';
$string['sendstudentnotificationsdefault_help'] = 'Khi chấm điểm cho từng học sinh, theo mặc định có nên đánh dấu \'Thông báo cho học sinh\' không?';
$string['setmarkerallocationforlog'] = 'Đặt phân bổ đánh dấu : (id={$a->id}, fullname={$a->fullname}, marker={$a->marker}). ';
$string['setmarkingallocation'] = 'Set allocated marker';
$string['setmarkingworkflowstate'] = 'Đặt trạng thái quy trình đánh dấu';
$string['setmarkingworkflowstateforlog'] = 'Đặt trạng thái quy trình đánh dấu: (id={$a->id}, fullname={$a->fullname}, state={$a->state}). ';
$string['studentnotificationworkflowstateerror'] = 'Trạng thái đánh dấu quy trình công việc phải là \'Đã phát hành\' để thông báo cho học viên.';
$string['submissionactions'] = 'Submission actions';
$string['submissionattachments'] = 'Chỉ hiển thị các tập tin trong khi gửi';
$string['submissionattachments_help'] = 'Đánh dấu vào ô để chỉ hiển thị các tập tin trên trang gửi. Nếu không, các tập tin sẽ được hiển thị trên cả trang bài tập và bài nộp.';
$string['submissioncontains'] = 'Nội dung gửi của bạn chứa:';
$string['submissioncopiedsms'] = 'Bạn đã sao chép bài gửi trước đó của mình cho \'{$a->assignment}\' trong \'{$a->coursefullname}\'. Đăng nhập để xem';
$string['submissionnotopen'] = 'Bài tập này không được mở để nộp bài';
$string['submissionreceiptcontains'] = 'Nội dung đã gửi ({$a->total} mục):';
$string['submissionreceiptothersms'] = 'Đã gửi bài cho \'{$a->assignment}\' trong \'{$a->coursefullname}\'. Đăng nhập để xem trạng thái gửi của bạn';
$string['submissionreceiptsms'] = 'Bạn đã gửi \'{$a->assignment}\' trong \'{$a->coursefullname}\'. Đăng nhập để xem trạng thái gửi';
$string['submissionstatementdefault'] = 'Bài gửi này là tác phẩm của riêng tôi, ngoại trừ trường hợp tôi đã thừa nhận việc sử dụng tác phẩm của người khác.';
$string['submissionstatementrequired'] = 'Bạn phải đồng ý với tuyên bố này trước khi bạn có thể gửi.';
$string['submissionstatementteamsubmissionallsubmit'] = 'Tuyên bố gửi nhóm trong đó tất cả các thành viên trong nhóm gửi';
$string['submissionstatementteamsubmissionallsubmitdefault'] = 'Bài gửi này là tác phẩm của riêng tôi với tư cách là thành viên nhóm, ngoại trừ trường hợp tôi đã thừa nhận việc sử dụng tác phẩm của người khác.';
$string['submissionstatementteamsubmissiondefault'] = 'Bài nộp này là tác phẩm của nhóm tôi, ngoại trừ trường hợp chúng tôi đã thừa nhận việc sử dụng tác phẩm của người khác.';
$string['submittedovertime'] = 'Bài tập đã được gửi {$a} quá thời hạn';
$string['submittedundertime'] = 'Bài tập đã được gửi {$a} trong thời hạn';
$string['subpagetitle'] = '{$a->contextname} - {$a->subpage}';
$string['timelimit_help'] = 'Nếu được bật, giới hạn thời gian sẽ được nêu trên trang bài tập và đồng hồ đếm ngược sẽ hiển thị trong khi làm bài tập.';
$string['timelimitnotenabled'] = 'Giới hạn thời gian không được kích hoạt cho bài tập.';
$string['timelimitpassed'] = 'Thời hạn đã hết';
$string['togglezoom'] = 'Zoom in/out of region';
$string['upgradenotimplemented'] = 'Nâng cấp không được triển khai trong plugin ({$a->type} {$a->subtype})';
$string['userextensiondate'] = 'Gia hạn được cấp cho đến: {$a}';
$string['usermark'] = 'User mark';
$string['validmarkingworkflowstates'] = 'Đánh dấu trạng thái quy trình làm việc hợp lệ';
$string['viewbatchmarkingallocation'] = 'Xem trang phân bổ đánh dấu tập lô.';
$string['viewbatchsetmarkingworkflowstate'] = 'Xem trang trạng thái quy trình làm việc đánh dấu tập hợp lô.';
$string['viewgrader'] = 'Xem người chấm điểm';
$string['viewownsubmissionform'] = 'Xem trang gửi bài tập riêng.';
$string['workflowcontext'] = 'Workflow context';
$string['workflowcontext_help_grade'] = 'Áp dụng trạng thái quy trình làm việc cho điểm tổng thể của bài nộp.';
$string['workflowcontext_help_mark'] = 'Áp dụng trạng thái quy trình công việc cho điểm đánh dấu của bạn, nơi bạn là điểm đánh dấu được phân bổ.';
$string['workflowfilter'] = 'Bộ lọc quy trình làm việc';
$string['xofy'] = '{$a->x} của {$a->y}';
