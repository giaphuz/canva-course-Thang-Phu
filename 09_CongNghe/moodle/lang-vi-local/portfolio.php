<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['activeexport'] = 'Giải quyết việc xuất đang hoạt động';
$string['alreadyalt'] = 'Đã xuất - vui lòng nhấp vào đây để giải quyết việc chuyển giao này';
$string['alreadyexporting'] = 'Bạn đã xuất danh mục đầu tư đang hoạt động trong phiên này. Trước khi tiếp tục, bạn phải hoàn tất việc xuất này hoặc huỷ nó.  Bạn có muốn tiếp tục nó không? (Không sẽ huỷ nó)';
$string['exportexceptionnoexporter'] = 'Một portfolio_export_Exception được đưa ra với một phiên hoạt động nhưng không có đối tượng nhà xuất khẩu';
$string['intro'] = 'Nội dung bạn đã tạo, chẳng hạn như bài tập gửi, bài đăng trên diễn đàn và mục blog, có thể được xuất sang danh mục hoặc tải xuống.<br>
Bất kỳ danh mục nào bạn không muốn sử dụng có thể bị ẩn để không được liệt kê dưới dạng tuỳ chọn xuất nội dung sang.';
$string['nouploaddirectory'] = 'Không thể tạo thư mục tạm thời để đóng gói dữ liệu của bạn vào';
$string['privacy:metadata'] = 'Hệ thống con danh mục đầu tư hoạt động như một kênh, chuyển các yêu cầu từ plugin đến các plugin danh mục đầu tư khác nhau.';
$string['privacy:metadata:instancesummary'] = 'Lưu trữ dữ liệu về các trường hợp và sở thích của danh mục đầu tư.';
$string['privacy:metadata:name'] = 'Tên tuỳ chọn';
$string['privacy:metadata:portfolio_log'] = 'Nhật ký chuyển danh mục đầu tư (dùng để kiểm tra trùng lặp sau này)';
$string['privacy:metadata:portfolio_log:caller_class'] = 'Tên của lớp được sử dụng để tạo chuyển khoản';
$string['privacy:metadata:portfolio_log:caller_component'] = 'Tên thành phần chịu trách nhiệm xuất khẩu';
$string['privacy:metadata:portfolio_log:time'] = 'Thời gian chuyển (trong trường hợp chuyển hàng đợi, đây là thời điểm chuyển thực tế được thực hiện, không phải thời điểm người dùng bắt đầu chuyển)';
$string['privacy:metadata:portfolio_tempdata'] = 'Lưu trữ dữ liệu tạm thời để xuất danh mục đầu tư.';
$string['privacy:metadata:portfolio_tempdata:instance'] = 'Phiên bản plugin danh mục đầu tư đang được sử dụng';
$string['privacy:metadata:portfolio_tempdata:userid'] = 'Người dùng thực hiện xuất';
$string['privacy:metadata:value'] = 'Giá trị ưu tiên';
$string['privacy:path'] = 'Các trường hợp danh mục đầu tư';
