<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['check_backup'] = 'Sao lưu tự động';
$string['check_backup_comment_disable'] = 'Hiệu suất có thể bị ảnh hưởng trong quá trình sao lưu. Nếu được bật, các bản sao lưu sẽ được lên lịch vào thời gian thấp điểm.';
$string['check_backup_comment_enable'] = 'Hiệu suất có thể bị ảnh hưởng trong quá trình sao lưu. Việc sao lưu nên được lên lịch vào thời gian thấp điểm.';
$string['check_backup_details'] = 'Việc bật sao lưu tự động sẽ tự động tạo bản lưu trữ của tất cả các khoá học trên máy chủ vào thời điểm bạn chỉ định.<p>Trong quá trình này, nó sẽ tiêu tốn nhiều tài nguyên máy chủ hơn và có thể ảnh hưởng đến hiệu suất.</p>';
$string['check_cachejs_comment_disable'] = 'Nếu được bật, hiệu suất tải trang sẽ được cải thiện.';
$string['check_cachejs_comment_enable'] = 'Nếu bị tắt, trang có thể tải chậm.';
$string['check_cachejs_details'] = 'Bộ nhớ đệm và nén Javascript cải thiện đáng kể hiệu suất tải trang. Nó được khuyến khích mạnh mẽ cho các trang web sản xuất.';
$string['check_dbschema_errors'] = 'Lược đồ cơ sở dữ liệu không được căn chỉnh.';
$string['check_dbschema_name'] = 'Kiểm tra lược đồ cơ sở dữ liệu';
$string['check_dbschema_ok'] = 'Lược đồ cơ sở dữ liệu là chính xác.';
$string['check_debugmsg_comment_developer'] = 'Nếu được đặt thành giá trị khác với DEVELOPER, hiệu suất có thể được cải thiện đôi chút.';
$string['check_debugmsg_comment_nodeveloper'] = 'Nếu được đặt thành PHÁT TRIỂN, hiệu suất có thể bị ảnh hưởng đôi chút.';
$string['check_debugmsg_details'] = 'Hiếm khi có bất kỳ lợi thế nào khi lên cấp Nhà phát triển, trừ khi được nhà phát triển yêu cầu.<p>Khi bạn đã nhận được thông báo lỗi và sao chép và dán nó vào đâu đó, RẤT KHUYẾN NGHỊ hãy chuyển Gỡ lỗi về KHÔNG. Thông báo gỡ lỗi có thể cung cấp manh mối cho tin tặc về cách thiết lập trang web của bạn và có thể ảnh hưởng đến hiệu suất.</p>';
$string['check_enablestats_comment_disable'] = 'Hiệu suất có thể bị ảnh hưởng bởi việc xử lý số liệu thống kê. Nếu được bật, cài đặt thống kê phải được đặt một cách thận trọng.';
$string['check_enablestats_comment_enable'] = 'Hiệu suất có thể bị ảnh hưởng bởi việc xử lý số liệu thống kê. Cài đặt thống kê nên được thiết lập một cách thận trọng.';
$string['check_enablestats_details'] = 'Việc kích hoạt tính năng này sẽ xử lý nhật ký trong cronjob và thu thập một số số liệu thống kê. Tuỳ thuộc vào lượng lưu lượng truy cập trên trang web của bạn, quá trình này có thể mất một lúc.<p>Trong quá trình này, nó sẽ tiêu tốn nhiều tài nguyên máy chủ hơn và có thể ảnh hưởng đến hiệu suất.</p>';
$string['check_themedesignermode_comment_disable'] = 'Nếu được bật, hình ảnh và biểu định kiểu sẽ không được lưu vào bộ đệm, dẫn đến giảm hiệu suất đáng kể.';
$string['check_themedesignermode_comment_enable'] = 'Nếu bị tắt, hình ảnh và biểu định kiểu sẽ được lưu vào bộ đệm, dẫn đến cải thiện hiệu suất đáng kể.';
$string['check_themedesignermode_details'] = 'Đây thường là nguyên nhân khiến các trang Moodle chạy chậm. <p>Trung bình có thể cần ít nhất gấp đôi lượng CPU để chạy một trang Moodle khi bật chế độ thiết kế chủ đề.</p>';
$string['comments'] = 'Bình luận';
$string['disabled'] = 'Đã tắt';
$string['edit'] = 'Chỉnh sửa';
$string['enabled'] = 'Đã bật';
$string['issue'] = 'vấn đề';
$string['morehelp'] = 'thêm trợ giúp';
$string['performance:view'] = 'Xem báo cáo hiệu suất';
$string['performancereportdesc'] = 'Báo cáo này liệt kê các vấn đề có thể ảnh hưởng đến hiệu suất của trang web {$a}';
$string['pluginname'] = 'Tổng quan về hiệu suất';
$string['privacy:metadata'] = 'Plugin tổng quan về hiệu suất không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['value'] = 'Giá trị';
