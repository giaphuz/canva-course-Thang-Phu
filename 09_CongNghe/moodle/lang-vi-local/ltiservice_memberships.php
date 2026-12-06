<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['allow'] = 'Sử dụng dịch vụ này để truy xuất thông tin của thành viên theo cài đặt quyền riêng tư';
$string['ltiservice_memberships'] = 'Tên IMS LTI và cung cấp vai trò';
$string['ltiservice_memberships_help'] = 'Cho phép công cụ truy xuất thông tin của thành viên từ khoá học bằng cách sử dụng Dịch vụ cung cấp vai trò và tên IMS LTI. Cài đặt quyền riêng tư sẽ được áp dụng. Đối với các yêu cầu ở cấp độ khoá học, những yêu cầu này sẽ dựa trên cài đặt cấu hình công cụ. Nếu bạn muốn luôn gửi những thông tin chi tiết như vậy, đừng giao quyền lựa chọn cho giáo viên. Yêu cầu cấp liên kết sẽ luôn sử dụng cài đặt quyền riêng tư áp dụng cho liên kết.';
$string['notallow'] = 'Không sử dụng dịch vụ này';
$string['pluginname'] = 'Dịch vụ LTI cung cấp tên và vai trò';
$string['privacy:metadata:email'] = 'Email của người dùng sử dụng LTI Consumer.';
$string['privacy:metadata:externalpurpose'] = 'Thông tin này được gửi đến nhà cung cấp LTI bên ngoài.';
$string['privacy:metadata:firstname'] = 'Tên của người dùng sử dụng LTI Consumer.';
$string['privacy:metadata:fullname'] = 'Tên đầy đủ của người dùng sử dụng LTI Consumer.';
$string['privacy:metadata:lastname'] = 'Họ của người dùng sử dụng LTI Consumer.';
$string['privacy:metadata:userid'] = 'ID của người dùng sử dụng LTI Consumer.';
$string['privacy:metadata:useridnumber'] = 'Số ID của người dùng sử dụng LTI Consumer';
