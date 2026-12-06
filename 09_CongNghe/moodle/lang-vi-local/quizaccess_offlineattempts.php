<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['allowofflineattempts'] = 'Cho phép thử bài kiểm tra ngoại tuyến bằng ứng dụng di động';
$string['allowofflineattempts_help'] = 'Nếu được bật, người dùng ứng dụng dành cho thiết bị di động có thể tải xuống bài kiểm tra và làm bài kiểm tra ngoại tuyến.

 Lưu ý: Không thể thực hiện bài kiểm tra ngoại tuyến nếu nó có giới hạn thời gian hoặc yêu cầu địa chỉ mạng hoặc sử dụng bất kỳ hành vi câu hỏi nào ngoài phản hồi trì hoãn (có hoặc không có CBM) hoặc sử dụng điều hướng tuần tự.';
$string['confirmdatasaved'] = 'Tôi xác nhận rằng tôi không có bất kỳ tác phẩm nào chưa được lưu trên thiết bị di động.';
$string['mobileapp'] = 'Ứng dụng di động';
$string['offlineattemptserror'] = 'Không thể thực hiện bài kiểm tra ngoại tuyến nếu bài kiểm tra có giới hạn thời gian hoặc yêu cầu địa chỉ mạng hoặc sử dụng bất kỳ hành vi câu hỏi nào ngoài phản hồi trì hoãn (có hoặc không có CBM) hoặc sử dụng điều hướng tuần tự.';
$string['offlinedatamessage'] = 'Bạn đã thực hiện nỗ lực này bằng cách sử dụng thiết bị di động. Dữ liệu được lưu lần cuối vào trang web này {$a} trước.';
$string['pleaseconfirm'] = 'Vui lòng kiểm tra và xác nhận rằng bạn không có tác phẩm nào chưa được lưu.';
$string['pluginname'] = 'Quy tắc truy cập các lần thử ngoại tuyến';
$string['privacy:metadata'] = 'Plugin quy tắc truy cập bài kiểm tra ngoại tuyến không lưu trữ bất kỳ dữ liệu cá nhân nào.';
