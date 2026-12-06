<?php
// Việt hoá chuỗi tiếng Anh còn sót ở khối "Mốc thời gian" trên Bảng điều khiển.
// Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php --lang.
defined('MOODLE_INTERNAL') || die();

$string['all'] = 'Tất cả';
$string['ariadayfilter'] = 'Lọc mốc thời gian theo ngày';
$string['ariadayfilterbutton'] = '{$a}: lọc mốc thời gian theo ngày';
$string['ariadayfilteroption'] = 'Lọc theo {$a}';
$string['ariaeventlistitem'] = 'Hoạt động {$a->name} trong {$a->course} đến hạn vào {$a->date}';
$string['ariaviewselector'] = 'Sắp xếp các mục trong mốc thời gian';
$string['ariaviewselectorbutton'] = '{$a}: sắp xếp các mục trong mốc thời gian';
$string['ariaviewselectoroption'] = 'Sắp xếp theo {$a}';
$string['duedate'] = 'Hạn nộp';
$string['moreactivities'] = 'Xem thêm hoạt động';
$string['morecourses'] = 'Xem thêm khoá học';
$string['nocoursesinprogress'] = 'Chưa có khoá đang học';
$string['noevents'] = 'Không có hoạt động nào cần làm';
$string['next30days'] = '30 ngày tới';
$string['next7days'] = '7 ngày tới';
$string['next3months'] = '3 tháng tới';
$string['next6months'] = '6 tháng tới';
$string['overdue'] = 'Quá hạn';
$string['searchevents'] = 'Tìm theo loại hoạt động hoặc tên';
$string['sortbycourses'] = 'Sắp xếp theo khoá học';
$string['sortbydates'] = 'Sắp xếp theo ngày';
$string['timeline'] = 'Mốc thời gian';
$string['viewcourse'] = 'Xem khoá học';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['privacy:metadata:timelinefilterpreference'] = 'Tuỳ chọn bộ lọc ngày của người dùng cho khối dòng thời gian.';
$string['privacy:metadata:timelinelimitpreference'] = 'Tuỳ chọn giới hạn trang của người dùng cho khối dòng thời gian.';
$string['privacy:metadata:timelinesortpreference'] = 'Tuỳ chọn sắp xếp của người dùng cho khối dòng thời gian.';
$string['timeline:myaddinstance'] = 'Thêm khối dòng thời gian mới vào Bảng điều khiển';
