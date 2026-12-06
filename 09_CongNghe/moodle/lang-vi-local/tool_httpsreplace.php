<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['complete'] = 'Đã hoàn thành';
$string['count'] = 'Số lượng mục nội dung được nhúng';
$string['disclaimer'] = 'Tôi hiểu những rủi ro của hoạt động này';
$string['doclink'] = 'Công cụ chuyển đổi HTTPS';
$string['doit'] = 'Thực hiện chuyển đổi';
$string['domain'] = 'Miền có vấn đề';
$string['domainexplain'] = 'Khi một trang web được chuyển từ HTTP sang HTTPS, tất cả nội dung HTTP được nhúng sẽ ngừng hoạt động. Công cụ này cho phép bạn tự động chuyển đổi nội dung HTTP sang HTTPS.

 Trước khi thực hiện chuyển đổi, nội dung sẽ được quét để tìm bất kỳ URL nào có thể không hoạt động sau khi chuyển đổi. Bạn có thể muốn kiểm tra xem mỗi trang đều có sẵn HTTPS hoặc tìm các tài nguyên thay thế.';
$string['domainexplainhelp'] = 'Những miền này được tìm thấy trong nội dung của bạn nhưng có vẻ như không hỗ trợ nội dung HTTPS. Sau khi chuyển sang HTTPS, nội dung được bao gồm từ các trang này sẽ không còn hiển thị trong Moodle đối với người dùng có trình duyệt hiện đại an toàn. Có thể các trang web này tạm thời hoặc vĩnh viễn không khả dụng và sẽ không hoạt động với cài đặt bảo mật. Chỉ tiếp tục sau khi xem xét các kết quả này và xác định xem nội dung được lưu trữ bên ngoài này có cần thiết hay không. Lưu ý: Nội dung này sẽ không còn hoạt động khi chuyển sang HTTPS.';
$string['httpwarning'] = 'Phiên bản này vẫn đang chạy trên HTTP. Bạn vẫn có thể chạy công cụ này và nội dung bên ngoài sẽ được thay đổi thành HTTPS nhưng nội dung bên trong sẽ vẫn ở dạng HTTP. Bạn sẽ cần chạy lại tập lệnh này sau khi chuyển sang HTTPS để chuyển đổi nội dung nội bộ.';
$string['notimplemented'] = 'Rất tiếc, tính năng này không được triển khai trong trình điều khiển cơ sở dữ liệu của bạn.';
$string['oktoprocede'] = 'Quá trình quét không tìm thấy vấn đề gì với nội dung của bạn. Bạn có thể tiến hành nâng cấp bất kỳ nội dung HTTP nào để sử dụng HTTPS.';
$string['pageheader'] = 'Nâng cấp URL nội dung được lưu trữ bên ngoài lên HTTPS';
$string['pluginname'] = 'Công cụ chuyển đổi HTTPS';
$string['privacy:metadata'] = 'Plugin công cụ chuyển đổi HTTPS không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['replacing'] = 'Đang thay thế nội dung HTTP bằng HTTPS...';
$string['searching'] = 'Đang tìm kiếm {$a}';
$string['takeabackupwarning'] = 'Cảnh báo: Sau khi chạy công cụ này, các thay đổi không thể hoàn nguyên. Bạn nên thực hiện sao lưu trang web trước khi tiếp tục, vì có một rủi ro nhỏ là nội dung sai sẽ bị thay thế.';
$string['toolintro'] = 'Nếu bạn dự định chuyển đổi trang web của mình sang HTTPS, bạn có thể sử dụng công cụ chuyển đổi <a href="{$a}">HTTPS</a> để chuyển đổi nội dung được nhúng của mình sang HTTPS.';
