<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['confirm_indexall'] = 'Bạn có chắc chắn muốn cập nhật nội dung được lập chỉ mục ngay bây giờ không? Nếu một lượng lớn nội dung cần lập chỉ mục thì việc này có thể mất nhiều thời gian. Đối với các máy chủ trực tiếp, thông thường bạn nên để việc lập chỉ mục cho tác vụ theo lịch trình \'Lập chỉ mục tìm kiếm toàn cầu\'.';
$string['content:courserole'] = '{$a->role} trong {$a->course}';
$string['enginenotfound'] = 'Không tìm thấy động cơ {$a}.';
$string['enginenotinstalled'] = 'Động cơ {$a} chưa được cài đặt.';
$string['globalsearch'] = 'Tìm kiếm toàn cầu';
$string['gradualreindex'] = 'Lập chỉ mục lại dần dần {$a}';
$string['gradualreindex_queued'] = 'Lập chỉ mục lại đã được yêu cầu cho bối cảnh {$a->name} ({$a->count}). Việc lập chỉ mục này sẽ được thực hiện bởi tác vụ theo lịch trình "Lập chỉ mục tìm kiếm toàn cầu".';
$string['indexwhendisabledfullnotice'] = 'Lập chỉ mục hiện không được phép khi tìm kiếm bị tắt. Để bật tính năng này, vui lòng xem cài đặt <a href="{$a->url}">searchindexwhendisabled</a>.';
$string['matchingfile'] = 'Khớp từ tệp <span class="filename">{$a}</span>';
$string['optimize'] = 'Tối ưu hoá';
$string['performsearch'] = 'Thực hiện tìm kiếm';
$string['privacy:metadata'] = 'Hệ thống con tìm kiếm không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['queryerror'] = 'Công cụ tìm kiếm không thể phân tích cú pháp truy vấn bạn cung cấp: {$a}';
$string['queueheading'] = 'Hàng đợi lập chỉ mục bổ sung ({$a} mục)';
$string['schemanotupdated'] = 'Lược đồ tìm kiếm đã lỗi thời.';
$string['schemaversionunknown'] = 'Công cụ tìm kiếm không biết về phiên bản lược đồ hiện tại.';
$string['search:course_teacher'] = 'Giáo viên khoá học';
$string['search:customfield'] = 'Các trường tuỳ chỉnh của khoá học';
$string['searchsetupdescription'] = 'Các bước sau đây giúp bạn thiết lập tìm kiếm toàn cầu Moodle.';
$string['sitewidesearch'] = 'Tìm kiếm trên toàn trang web';
$string['topresults'] = 'Kết quả hàng đầu';
$string['viewresultincontext'] = 'Xem kết quả này trong ngữ cảnh';
$string['whichmodulestosearch?'] = 'Những mô-đun để tìm kiếm?';
