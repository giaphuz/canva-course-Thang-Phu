<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['allowvariables'] = 'Cho phép biến URL';
$string['allowvariables_desc'] = 'Cho phép thêm các biến vào URL. Các biến cho phép bạn chuyển thông tin nội bộ, chẳng hạn như tên người dùng, dưới dạng một phần của URL. Hãy nhận biết những rủi ro tiềm ẩn về quyền riêng tư khi sử dụng tính năng này.';
$string['chooseavariable'] = 'Chọn một biến...';
$string['configframesize'] = 'Khi một trang web hoặc tệp đã tải lên được hiển thị trong một khung, giá trị này là chiều cao (tính bằng pixel) của khung trên cùng (chứa điều hướng).';
$string['configrolesinparams'] = 'Tên vai trò tuỳ chỉnh (từ cài đặt khoá học) có sẵn dưới dạng biến cho tham số URL không?';
$string['configsecretphrase'] = 'Cụm từ bí mật này được sử dụng để tạo ra giá trị mã được mã hoá có thể được gửi đến một số máy chủ dưới dạng tham số.  Mã được mã hoá được tạo bởi giá trị md5 của địa chỉ IP người dùng hiện tại được nối với cụm từ bí mật của bạn. tức là code = md5(IP.secretphrase). Xin lưu ý rằng điều này không đáng tin cậy vì địa chỉ IP có thể thay đổi và thường được chia sẻ bởi các máy tính khác nhau.';
$string['displayselect_help'] = 'Cài đặt này cùng với loại tệp URL và liệu trình duyệt có cho phép nhúng hay không sẽ xác định cách hiển thị URL. Các tuỳ chọn có thể bao gồm:

 * Tự động - Tuỳ chọn hiển thị tốt nhất cho URL được chọn tự động
* Nhúng - URL được hiển thị trong trang bên dưới thanh điều hướng cùng với mô tả URL và bất kỳ khối nào
* Mở - Chỉ URL được hiển thị trong cửa sổ trình duyệt
* Trong cửa sổ bật lên - URL được hiển thị trong cửa sổ trình duyệt mới không có menu hoặc thanh địa chỉ
* Trong khung - URL được hiển thị trong khung bên dưới thanh điều hướng và mô tả URL
* Cửa sổ mới - URL được hiển thị trong cửa sổ trình duyệt mới với các menu và thanh địa chỉ';
$string['indicator:cognitivedepth'] = 'nhận thức URL';
$string['indicator:cognitivedepth_help'] = 'Chỉ số này dựa trên mức độ nhận thức sâu sắc mà học sinh đạt được trong một tài nguyên URL.';
$string['indicator:cognitivedepthdef'] = 'nhận thức URL';
$string['indicator:cognitivedepthdef_help'] = 'Người tham gia đã đạt đến tỷ lệ phần trăm tương tác nhận thức do tài nguyên URL cung cấp trong khoảng thời gian phân tích này (Cấp độ = Không có lượt xem, Lượt xem)';
$string['indicator:socialbreadth'] = 'URL xã hội';
$string['indicator:socialbreadth_help'] = 'Chỉ báo này dựa trên phạm vi xã hội mà sinh viên tiếp cận được trong một tài nguyên URL.';
$string['indicator:socialbreadthdef'] = 'URL xã hội';
$string['indicator:socialbreadthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác trên mạng xã hội do tài nguyên URL cung cấp trong khoảng thời gian phân tích này (Cấp độ = Không tham gia, Chỉ có người tham gia)';
$string['modulename_help'] = '#### Các tính năng chính
* Liên kết tới bất kỳ nội dung trực tuyến nào

 #### Cách sử dụng
* Liên kết tới một bài viết trực tuyến
* Liên kết tới video được lưu trữ trên nền tảng bên ngoài';
$string['modulename_summary'] = 'Thêm liên kết đến một trang web bên ngoài hoặc tệp trực tuyến.';
$string['name'] = 'Tên';
$string['name_help'] = 'Điều này sẽ đóng vai trò là văn bản liên kết cho URL.

 Nhập văn bản có ý nghĩa mô tả chính xác mục đích của URL.

 Tránh dùng từ "liên kết". Điều này sẽ giúp người dùng trình đọc màn hình khi trình đọc màn hình thông báo các liên kết (ví dụ: "Moodle.org, liên kết") do đó không cần đưa từ "liên kết" vào trường tên.';
$string['parameterinfo'] = '&amp;tham số=biến';
$string['parametersheader'] = 'biến URL';
$string['parametersheader_help'] = 'Phần này cho phép bạn chuyển thông tin nội bộ như một phần của URL. Điều này hữu ích nếu URL là một trang web tương tác có tham số và bạn muốn chuyển một cái gì đó như tên của người dùng hiện tại chẳng hạn. Nhập tên tham số của URL vào hộp văn bản sau đó chọn biến trang web tương ứng.';
$string['rolesinparams'] = 'Tên vai trò dưới dạng biến URL';
$string['serverurl'] = 'URL máy chủ';
