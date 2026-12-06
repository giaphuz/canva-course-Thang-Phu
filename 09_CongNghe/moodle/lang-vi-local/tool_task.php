<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['actions'] = 'hành động';
$string['adhoc'] = 'đặc biệt';
$string['adhocempty'] = 'Hàng đợi nhiệm vụ đặc biệt trống';
$string['adhocqueueold'] = 'Tác vụ cũ nhất chưa được xử lý là {$a->age}, lớn hơn {$a->max}';
$string['adhocqueuesize'] = 'Hàng đợi nhiệm vụ đặc biệt có {$a} nhiệm vụ';
$string['adhoctaskid'] = 'ID nhiệm vụ đặc biệt: {$a}';
$string['adhoctaskrun'] = 'Đã bắt đầu chạy tác vụ đặc biệt';
$string['adhoctasks'] = 'Nhiệm vụ đặc biệt';
$string['adhoctasksdue'] = 'Nhiệm vụ đột xuất đến hạn';
$string['adhoctasksfailed'] = 'Nhiệm vụ đặc biệt không thành công';
$string['adhoctasksfuture'] = 'Nhiệm vụ đặc biệt trong tương lai';
$string['adhoctasksrunning'] = 'Nhiệm vụ đặc biệt đang chạy';
$string['asap'] = '<abbr title="As soon as possible">Càng sớm càng tốt</abbr>';
$string['backtoadhoctasks'] = 'Quay lại nhiệm vụ đặc biệt';
$string['backtoscheduledtasks'] = 'Quay lại nhiệm vụ đã lên lịch';
$string['blocking'] = 'Chặn';
$string['cannotfindthepathtothecli'] = 'Không thể tìm thấy đường dẫn đến tệp thực thi PHP CLI nên việc thực thi tác vụ bị huỷ bỏ. Đặt cài đặt \'Đường dẫn đến PHP CLI\' trong Đường dẫn quản trị trang web/Máy chủ/Hệ thống.';
$string['checkadhocqueue'] = 'Hàng đợi nhiệm vụ đặc biệt';
$string['checkcronrunning'] = 'Cron đang chạy';
$string['checklongrunningtaskcount'] = 'Nhiệm vụ chạy dài: {$a}';
$string['checklongrunningtasks'] = 'Nhiệm vụ chạy dài';
$string['checkmaxfaildelay'] = 'Độ trễ thất bại tối đa của nhiệm vụ';
$string['classname'] = 'Tên lớp';
$string['clearfaildelay_confirm'] = 'Bạn có chắc chắn muốn xoá độ trễ không thành công cho tác vụ \'{$a}\' không? Sau khi xoá độ trễ, tác vụ sẽ chạy theo lịch trình bình thường.';
$string['component'] = 'thành phần';
$string['confirmdeletetaskwithid'] = 'Bạn có chắc chắn muốn xoá tác vụ có ID {$a->id} không?';
$string['corecomponent'] = 'Cốt lõi';
$string['crondisabled'] = 'Cron bị vô hiệu hoá. Sẽ không có nhiệm vụ mới nào được bắt đầu. Hệ thống sẽ không hoạt động bình thường cho đến khi được kích hoạt lại.';
$string['cronok'] = 'Cron đang chạy thường xuyên';
$string['default'] = 'Mặc định';
$string['defaultx'] = 'Mặc định: {$a}';
$string['deleteadhoctask'] = 'Xoá nhiệm vụ đặc biệt {$a}';
$string['disabled'] = 'Đã tắt';
$string['disabled_help'] = 'Các tác vụ theo lịch trình bị vô hiệu hoá không được thực thi từ cron, tuy nhiên chúng vẫn có thể được thực thi thủ công thông qua công cụ Giao diện dòng lệnh (CLI).';
$string['edittaskschedule'] = 'Chỉnh sửa lịch trình nhiệm vụ: {$a}';
$string['enablerunnow'] = 'Cho phép \'Chạy ngay\' đối với các tác vụ đã lên lịch';
$string['enablerunnow_desc'] = 'Cho phép quản trị viên chạy một tác vụ theo lịch trình ngay lập tức, thay vì đợi tác vụ đó chạy theo lịch trình. Tính năng này yêu cầu phải đặt \'Đường dẫn đến PHP CLI\' (pathtophp) trong Đường dẫn hệ thống. Tác vụ chạy trên máy chủ web, vì vậy bạn có thể muốn tắt tính năng này để tránh các vấn đề tiềm ẩn về hiệu suất.';
$string['faildelay'] = 'Độ trễ thất bại';
$string['failed'] = 'thất bại';
$string['fromcomponent'] = 'Từ thành phần: {$a}';
$string['hostname'] = 'Tên máy chủ';
$string['lastcronstart'] = 'Thời gian kể từ lần chạy cron cuối cùng: {$a}';
$string['lastruntime'] = 'Lần chạy cuối cùng';
$string['lastupdated'] = 'Cập nhật lần cuối {$a}.';
$string['nextruntime'] = 'Lần chạy tiếp theo';
$string['noclassname'] = 'Tên lớp không được chỉ định';
$string['notasks'] = 'Không có nhiệm vụ nào để chạy';
$string['payload'] = 'Tải trọng';
$string['pid'] = 'PID';
$string['plugindisabled'] = 'Đã tắt plugin';
$string['pluginname'] = 'Cấu hình tác vụ theo lịch trình';
$string['privacy:metadata'] = 'Plugin cấu hình tác vụ theo lịch trình không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['resettasktodefaults'] = 'Đặt lại lịch trình nhiệm vụ về mặc định';
$string['resettasktodefaults_help'] = 'Thao tác này sẽ loại bỏ mọi thay đổi cục bộ và hoàn nguyên lịch trình cho tác vụ này về cài đặt ban đầu.';
$string['run_adhoctasks'] = 'Chạy các nhiệm vụ đặc biệt';
$string['runadhoc'] = 'Chạy các nhiệm vụ đặc biệt ngay bây giờ?';
$string['runadhoc_confirm'] = 'Nhiệm vụ sẽ chạy trên máy chủ web và có thể mất một chút thời gian để hoàn thành.';
$string['runadhoctask'] = 'Chạy ID tác vụ \'{$a->task}\' {$a->taskid}';
$string['runadhoctasks'] = 'Chạy tất cả nhiệm vụ \'{$a}\'';
$string['runadhoctasksfailed'] = 'Chạy các tác vụ \'{$a}\' không thành công';
$string['runagain'] = 'Chạy lại';
$string['runasap'] = 'Chạy càng sớm càng tốt';
$string['runasap_confirm'] = 'Bạn có chắc chắn muốn chạy tác vụ này \'{$a}\' càng sớm càng tốt không? Tác vụ sẽ chạy qua cron vào thời gian có sẵn tiếp theo.';
$string['runasaperrorrunning'] = 'Tác vụ \'{$a}\' này đã chạy và không thể lên lịch để chạy càng sớm càng tốt.';
$string['runasapsuccess'] = 'Tác vụ \'{$a}\' này đã được lên lịch để chạy càng sớm càng tốt.';
$string['runclassname'] = 'Chạy tất cả';
$string['runclassnamedueonly'] = 'Chỉ chạy đến hạn';
$string['runclassnamefailedonly'] = 'Chạy đều thất bại';
$string['running'] = 'Đang chạy';
$string['runningalltasks'] = 'Chạy tất cả các nhiệm vụ';
$string['runningfailedtasks'] = 'Chạy các tác vụ thất bại';
$string['runningtasks'] = 'Nhiệm vụ đang chạy';
$string['runnow'] = 'Chạy ngay bây giờ';
$string['runnow_confirm'] = 'Bạn có chắc chắn muốn chạy tác vụ \'{$a}\' này ngay bây giờ không? Tác vụ sẽ chạy trên máy chủ web và có thể mất một chút thời gian để hoàn thành.';
$string['runpattern'] = 'Mẫu chạy';
$string['scheduled'] = 'Đã lên lịch';
$string['scheduledtaskchangesdisabled'] = 'Việc sửa đổi danh sách các tác vụ theo lịch trình đã bị ngăn chặn trong cấu hình Moodle';
$string['scheduledtasks'] = 'Nhiệm vụ theo lịch trình';
$string['showall'] = 'Hiển thị tất cả';
$string['showfailedonly'] = 'Chỉ hiển thị thất bại';
$string['showsummary'] = 'Hiển thị tóm tắt nhiệm vụ đặc biệt';
$string['slowtask'] = 'Tác vụ đã chạy lâu hơn {$a}';
$string['started'] = 'Đã bắt đầu';
$string['taskage'] = 'Thời gian chạy';
$string['taskdetails'] = 'Tác vụ đang chạy trong hơn {$a->time} (tối đa {$a->maxtime}): {$a->count}';
$string['taskdisabled'] = 'Tác vụ bị vô hiệu hoá';
$string['taskfailures'] = '{$a} (các) nhiệm vụ không thành công';
$string['taskid'] = 'ID nhiệm vụ';
$string['tasklogs'] = 'Nhật ký tác vụ';
$string['tasknofailures'] = 'Không có nhiệm vụ nào thất bại';
$string['taskrunningtime'] = 'Nhiệm vụ đã chạy trong {$a}';
$string['taskscheduleday'] = 'ngày';
$string['taskscheduleday_help'] = 'Trường ngày trong tháng cho lịch trình nhiệm vụ. Trường sử dụng định dạng tương tự như unix cron. Một số ví dụ là:

 * <strong>*</strong> Hàng ngày
* <strong>*/2</strong> Ngày thứ 2 hàng tuần
* <strong>1</strong> Ngày đầu tiên hàng tháng
* <strong>1,15</strong> Ngày 1 và 15 hàng tháng';
$string['taskscheduledayofweek'] = 'Ngày trong tuần';
$string['taskscheduledayofweek_help'] = 'Trường ngày trong tuần cho lịch trình nhiệm vụ. Trường sử dụng định dạng tương tự như unix cron. Một số ví dụ là:

 * <strong>*</strong> Hàng ngày
* <strong>0</strong> Chủ Nhật hàng tuần
* <strong>6</strong> Thứ Bảy hàng tuần
* <strong>1,5</strong> Thứ Hai và Thứ Sáu hàng tuần';
$string['taskschedulehour'] = 'Giờ';
$string['taskschedulehour_help'] = 'Trường giờ cho lịch trình nhiệm vụ. Trường sử dụng định dạng tương tự như unix cron. Một số ví dụ là:

 * <strong>*</strong> Mỗi giờ
* <strong>*/2</strong> Cứ 2 giờ một lần
* <strong>2-10</strong> Mỗi giờ từ 2 giờ sáng đến 10 giờ sáng (bao gồm)
* <strong>2,6,9</strong> 2 giờ sáng, 6 giờ sáng và 9 giờ sáng';
$string['taskscheduleminute'] = 'Phút';
$string['taskscheduleminute_help'] = 'Trường phút cho lịch trình nhiệm vụ. Trường sử dụng định dạng tương tự như unix cron. Một số ví dụ là:

 * <strong>*</strong> Mỗi phút
* <strong>*/5</strong> Cứ sau 5 phút
* <strong>2-10</strong> Mỗi phút từ 2 đến 10 giờ (đã bao gồm)
* <strong>2,6,9</strong> 2, 6 và 9 phút quá giờ';
$string['taskschedulemonth'] = 'Tháng';
$string['taskschedulemonth_help'] = 'Trường tháng cho lịch trình nhiệm vụ. Trường sử dụng định dạng tương tự như unix cron. Một số ví dụ là:

 * <strong>*</strong> Hàng tháng
* <strong>*/2</strong> Hàng tháng thứ hai
* <strong>1</strong> Tháng 1 hàng năm
* <strong>1,5</strong> Tháng 1 và tháng 5 hàng năm';
$string['viewlogs'] = 'Xem nhật ký của {$a}';
