<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['batchoperationconfirmuploadfiles'] = 'Tải lên một hoặc nhiều tệp phản hồi cho tất cả người dùng đã chọn?';
$string['batchoperationuploadfiles'] = 'Tải lên phản hồi';
$string['batchuploadfiles'] = 'Tải lên tệp phản hồi cho nhiều người dùng';
$string['batchuploadfilesforusers'] = 'Gửi tệp phản hồi tới {$a} người dùng đã chọn.';
$string['configmaxbytes'] = 'Kích thước tập tin tối đa';
$string['confirmuploadzip'] = 'Xác nhận tải lên zip';
$string['countfiles'] = '{$a} tập tin';
$string['default'] = 'Được bật theo mặc định';
$string['default_help'] = 'Nếu được đặt, phương thức phản hồi này sẽ được bật theo mặc định cho tất cả các bài tập mới.';
$string['enabled'] = 'Gửi phản hồi';
$string['enabled_help'] = 'Nếu được bật, giáo viên sẽ có thể tải lên các tệp có phản hồi khi chấm bài tập. Những tệp này có thể, nhưng không giới hạn, các bài nộp của học sinh đã được đánh dấu, các tài liệu có nhận xét hoặc phản hồi bằng âm thanh bằng giọng nói.';
$string['eventfeedback_downloaded'] = 'Đã tải xuống tệp phản hồi';
$string['feedbackfileadded'] = 'Tệp phản hồi mới "{$a->filename}" dành cho học sinh "{$a->student}"';
$string['feedbackfileupdated'] = 'Tệp phản hồi đã sửa đổi "{$a->filename}" cho học sinh "{$a->student}"';
$string['feedbackzip'] = 'Tệp zip chứa các tệp phản hồi';
$string['feedbackzip_help'] = 'Tệp zip chứa danh sách tệp phản hồi của một hoặc nhiều học sinh. Các tệp phản hồi sẽ được gán cho sinh viên dựa trên ID người dùng, phần thứ hai của mỗi tên tệp sẽ nằm ngay sau tên đầy đủ của người dùng. Quy ước đặt tên này được sử dụng khi tải xuống bài gửi để bạn có thể tải xuống tất cả bài gửi, thêm nhận xét vào một số tệp, sau đó nén lại và tải lên tất cả các tệp. Các tập tin không có thay đổi sẽ bị bỏ qua.';
$string['file'] = 'Tệp phản hồi';
$string['filesadded'] = 'Đã thêm tệp phản hồi: {$a}';
$string['filesupdated'] = 'Cập nhật file phản hồi: {$a}';
$string['importfeedbackfiles'] = 'Nhập (các) tệp phản hồi';
$string['markerfile'] = 'Tệp đánh dấu ({$a})';
$string['markernumberfile'] = 'Tập tin đánh dấu {$a}';
$string['maxbytes'] = 'Kích thước tập tin tối đa';
$string['maxfiles'] = 'Số lượng tệp được tải lên tối đa';
$string['maximumsize'] = 'Kích thước tập tin tối đa';
$string['moreusers'] = '{$a} thêm...';
$string['nochanges'] = 'Không có thay đổi';
$string['overallfiles'] = 'Tệp phản hồi tổng thể';
$string['privacy:metadata:filepurpose'] = 'File phản hồi của giáo viên dành cho học sinh.';
$string['privacy:path'] = 'Tệp phản hồi';
$string['selectedusers'] = 'Người dùng đã chọn';
$string['uploadfiles'] = 'Gửi file phản hồi';
$string['uploadzip'] = 'Tải lên tệp phản hồi ở dạng zip';
$string['uploadzipsummary'] = 'Tệp phản hồi được nhập từ zip';
$string['userswithnewfeedback'] = 'Người dùng có phản hồi cập nhật: {$a}';
