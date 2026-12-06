<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['crontask'] = 'Xử lý nền để phân bổ theo lịch trình';
$string['currentstatus'] = 'Tình trạng hiện tại';
$string['currentstatusexecution'] = 'Trạng thái';
$string['currentstatusexecution1'] = 'Được thực hiện vào {$a->datetime}';
$string['currentstatusexecution2'] = 'Sẽ được thực hiện lại vào {$a->datetime}';
$string['currentstatusexecution3'] = 'Sẽ được thực thi vào {$a->datetime}';
$string['currentstatusexecution4'] = 'Đang chờ thực thi';
$string['currentstatusnext'] = 'Thực hiện tiếp theo';
$string['currentstatusnext_help'] = 'Trong một số trường hợp, việc phân bổ được lên lịch để được thực hiện lại tự động ngay cả khi nó đã được thực hiện. Điều này có thể xảy ra nếu thời hạn nộp hồ sơ bị kéo dài chẳng hạn.';
$string['currentstatusreset'] = 'Đặt lại';
$string['currentstatusreset_help'] = 'Việc lưu biểu mẫu với hộp kiểm này được đánh dấu sẽ dẫn đến việc đặt lại trạng thái hiện tại. Tất cả thông tin về lần thực thi trước đó sẽ bị xoá để việc phân bổ có thể được thực hiện lại (nếu được bật ở trên).';
$string['currentstatusresetinfo'] = 'Chọn hộp và lưu biểu mẫu để đặt lại kết quả thực hiện';
$string['currentstatusresult'] = 'Kết quả thực hiện gần đây';
$string['enablescheduled'] = 'Bật phân bổ theo lịch trình';
$string['enablescheduledinfo'] = 'Tự động phân bổ bài nộp vào cuối giai đoạn nộp bài';
$string['pluginname'] = 'Phân bổ theo lịch trình';
$string['privacy:metadata'] = 'Plugin phân bổ theo lịch trình không lưu trữ bất kỳ dữ liệu cá nhân nào. Dữ liệu cá nhân thực tế về người sẽ đánh giá ai được lưu trữ bởi chính mô-đun Hội thảo và chúng là cơ sở để xuất chi tiết đánh giá.';
$string['randomallocationsettings'] = 'Cài đặt phân bổ';
$string['randomallocationsettings_help'] = 'Các tham số cho phương pháp phân bổ ngẫu nhiên được xác định ở đây. Chúng sẽ được plugin phân bổ ngẫu nhiên sử dụng để phân bổ các bài gửi thực tế.';
$string['resultdisabled'] = 'Phân bổ theo lịch trình đã bị vô hiệu hoá';
$string['resultenabled'] = 'Đã bật phân bổ theo lịch trình';
$string['resultexecuted'] = 'thành công';
$string['resultfailed'] = 'Không thể tự động phân bổ bài nộp';
$string['resultfailedconfig'] = 'Phân bổ theo lịch trình bị định cấu hình sai';
$string['resultfaileddeadline'] = 'Hội thảo không xác định thời hạn nộp bài';
$string['resultfailedphase'] = 'Hội thảo chưa trong giai đoạn nộp hồ sơ';
$string['resultvoid'] = 'Không có bài nộp nào được phân bổ';
$string['resultvoiddeadline'] = 'Chưa hết hạn nộp hồ sơ';
$string['resultvoidexecuted'] = 'Việc phân bổ đã được thực hiện';
$string['scheduledallocationsettings'] = 'Cài đặt phân bổ theo lịch trình';
$string['scheduledallocationsettings_help'] = 'Nếu được bật, phương thức phân bổ theo lịch trình sẽ tự động phân bổ bài gửi để đánh giá vào cuối giai đoạn gửi. Sự kết thúc của giai đoạn có thể được xác định trong cài đặt hội thảo \'Thời hạn nộp bài\'.

 Trong nội bộ, phương pháp phân bổ ngẫu nhiên được thực thi với các tham số được xác định trước trong biểu mẫu này. Điều đó có nghĩa là việc phân bổ theo lịch trình hoạt động giống như thể giáo viên tự thực hiện việc phân bổ ngẫu nhiên vào cuối giai đoạn nộp bài bằng cách sử dụng cài đặt phân bổ bên dưới.

 Lưu ý rằng việc phân bổ theo lịch trình sẽ *không* được thực hiện nếu bạn chuyển hội thảo sang giai đoạn đánh giá theo cách thủ công trước thời hạn nộp bài. Bạn phải tự mình phân bổ các bài nộp trong trường hợp đó. Phương pháp phân bổ theo lịch trình đặc biệt hữu ích khi được sử dụng cùng với tính năng chuyển pha tự động.';
$string['setup'] = 'Thiết lập phân bổ theo lịch trình';
