<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['customwelcomemessage_help'] = 'Các định dạng được chấp nhận: Văn bản thuần tuý hoặc định dạng Moodle-auto. Thẻ HTML và thẻ đa lang cũng được chấp nhận, cũng như các phần giữ chỗ sau:
<ul>
<li>Tên khoá học {$a->coursename}</li>
<li>Liên kết đến trang khoá học {$a->courselink}</li>
<li>Ngày bắt đầu khoá học {$a->coursestartdate}</li>
<li>Liên kết tới trang hồ sơ của người dùng {$a->profileurl}</li>
<li>Email người dùng {$a->email}</li>
<li>Tên đầy đủ của người dùng {$a->fullname}</li>
<li>Tên người dùng {$a->firstname}</li>
<li>Họ người dùng {$a->lastname}</li>
<li>Vai trò khoá học của người dùng {$a->courserole}</li>
</ul>';
$string['customwelcomemessageplaceholder'] = 'Xin chào {$a->firstname}, bạn đã đăng ký khoá học {$a->coursename}.';
$string['enrolment'] = 'tuyển sinh';
$string['enrolment_delete_scope_desc'] = 'Cho phép huỷ đăng ký người dùng khỏi khoá học, xoá phương thức đăng ký và xoá phân công vai trò.';
$string['enrolment_delete_scope_summary'] = 'Xoá đăng ký khoá học';
$string['enrolment_read_scope_desc'] = 'Cho phép truy cập chỉ đọc để truy xuất danh sách người dùng đã đăng ký, phương thức đăng ký đang hoạt động, phân công vai trò và trạng thái đăng ký.';
$string['enrolment_read_scope_summary'] = 'Xem thông tin tuyển sinh khoá học';
$string['enrolment_write_scope_desc'] = 'Cho phép truy cập để đăng ký người dùng vào các khoá học, thay đổi phương thức đăng ký và thay đổi phân công vai trò.';
$string['enrolment_write_scope_summary'] = 'Quản lý tuyển sinh';
$string['enrolmentexpired'] = 'Đăng ký đã hết hạn';
$string['eventenrolinstancecreated'] = 'Đã tạo phiên bản đăng ký';
$string['eventenrolinstancedeleted'] = 'Đã xoá phiên bản đăng ký';
$string['eventenrolinstanceupdated'] = 'Đã cập nhật phiên bản đăng ký';
$string['futureenrolment'] = 'Đăng ký chưa bắt đầu';
$string['participationnotcurrent'] = 'Không hiện tại';
$string['plugindisabled'] = '{$a} plugin đăng ký bị tắt';
$string['privacy:metadata:user_enrolments:enrolid'] = 'Phiên bản của plugin đăng ký';
$string['privacy:metadata:user_enrolments:tableexplanation'] = 'Plugin đăng ký cốt lõi lưu trữ người dùng đã đăng ký.';
$string['sendcoursewelcomemessage'] = 'Gửi tin nhắn chào mừng khoá học';
$string['sendcoursewelcomemessage_help'] = 'Khi đăng ký một người dùng hoặc nhóm thuần tập vào khoá học, họ có thể nhận được email thông báo chào mừng. Nếu được gửi từ người liên hệ của khoá học (theo mặc định là giáo viên) và có nhiều người dùng có vai trò này thì email sẽ được gửi từ người dùng đầu tiên được chỉ định vai trò đó.';
$string['sendfromkeyholder'] = 'Từ người giữ chìa khoá';
$string['timereaggregated'] = 'Thời gian được tổng hợp lại';
