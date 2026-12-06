<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['cachelimit'] = 'Giới hạn bộ nhớ đệm';
$string['cachelimit_info'] = 'Nhập kích thước tối đa của tệp (tính bằng byte) sẽ được lưu vào bộ đệm trên máy chủ cho các bí danh/phím tắt Dropbox. Các tệp được lưu trong bộ nhớ cache sẽ được cung cấp khi nguồn không còn nữa. Giá trị trống hoặc bộ nhớ đệm trung bình bằng 0 của tất cả các tệp bất kể kích thước.';
$string['configplugin'] = 'Cấu hình Dropbox';
$string['crontask'] = 'Xử lý nền cho kho lưu trữ Dropbox';
$string['dropbox'] = 'Dropbox';
$string['dropbox:view'] = 'Xem thư mục Dropbox';
$string['issuer'] = 'Dịch vụ OAuth 2';
$string['issuer_help'] = 'Chọn dịch vụ OAuth 2 được định cấu hình để giao tiếp với API Dropbox. Nếu dịch vụ chưa tồn tại, bạn sẽ cần tạo nó.';
$string['logoutdesc'] = '(Đăng xuất khi bạn sử dụng xong Dropbox)';
$string['notitle'] = 'không có tiêu đề';
$string['oauth2redirecturi'] = 'URI chuyển hướng OAuth 2';
$string['pluginname'] = 'Dropbox';
$string['privacy:metadata:repository_dropbox'] = 'Plugin kho lưu trữ Dropbox không lưu trữ bất kỳ dữ liệu cá nhân nào nhưng truyền dữ liệu người dùng từ Moodle đến hệ thống từ xa.';
$string['privacy:metadata:repository_dropbox:query'] = 'Truy vấn văn bản tìm kiếm của người dùng kho lưu trữ Dropbox.';
$string['remember'] = 'nhớ tôi';
