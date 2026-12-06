<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['both'] = 'Nội bộ và bên ngoài';
$string['cannotconnect'] = 'Người dùng không thể được xác thực. Vui lòng đăng nhập và sau đó tải tập tin lên.';
$string['chooseissuer'] = 'Tổ chức phát hành';
$string['chooseissuer_help'] = 'Để thêm nhà phát hành mới, hãy truy cập Dịch vụ Quản trị trang web / Máy chủ / OAuth 2.';
$string['configplugin'] = 'Cấu hình kho lưu trữ Nextcloud';
$string['configuration_exception'] = 'Đã xảy ra lỗi trong cấu hình của ứng dụng khách OAuth 2: {$a}';
$string['contactadminwith'] = 'Không thể thực hiện hành động được yêu cầu. Nếu điều này xảy ra nhiều lần, vui lòng liên hệ với quản trị viên trang web kèm theo thông tin bổ sung sau:<br>"<i>{$a}</i>".';
$string['couldnotmove'] = 'Không thể di chuyển tệp được yêu cầu trong thư mục {$a}.';
$string['defaultreturntype'] = 'Kiểu trả về mặc định';
$string['endpointnotdefined'] = 'Điểm cuối {$a} không được xác định.';
$string['external'] = 'Bên ngoài (chỉ các liên kết được lưu trữ trong Moodle)';
$string['externalpubliclinkwarning'] = 'Cảnh báo: Tập tin này sẽ được công khai.';
$string['filenotaccessed'] = 'Không thể truy cập tập tin được yêu cầu. Vui lòng kiểm tra xem bạn đã chọn tệp hợp lệ chưa và bạn đã được xác thực bằng đúng tài khoản hay chưa.';
$string['fileoptions'] = 'Bạn có thể định cấu hình các loại và giá trị mặc định cho tệp trả về tại đây. Lưu ý tất cả các file được liên kết ra bên ngoài sẽ được cập nhật để chủ sở hữu là tài khoản hệ thống Moodle.';
$string['foldername'] = 'Tên thư mục được tạo trong không gian riêng tư của người dùng Nextcloud chứa tất cả các liên kết được kiểm soát quyền truy cập.';
$string['foldername_help'] = 'Để đảm bảo người dùng tìm thấy các tệp được chia sẻ với họ, các tệp chia sẻ sẽ được lưu vào một thư mục cụ thể.

 Cài đặt này xác định tên của thư mục. Nên chọn một tên gắn liền với phiên bản Moodle của bạn.';
$string['internal'] = 'Nội bộ (tệp được lưu trữ trong Moodle)';
$string['invalidresponse'] = 'Phản hồi của máy chủ không hợp lệ.';
$string['issuervalidation_invalid'] = 'Hiện tại, nhà phát hành {$a} đang hoạt động, tuy nhiên nó không triển khai tất cả các điểm cuối cần thiết. Kho lưu trữ sẽ không hoạt động.';
$string['issuervalidation_valid'] = 'Hiện tại nhà phát hành {$a} đang hoạt động.';
$string['issuervalidation_without'] = 'Bạn chưa chọn máy chủ Nextcloud làm nhà phát hành OAuth 2.';
$string['nextcloud'] = 'Nextcloud';
$string['nextcloud:view'] = 'Xem Nextcloud';
$string['no_right_issuers'] = 'Không có nhà phát hành hiện tại nào triển khai tất cả các điểm cuối bắt buộc. Vui lòng đăng ký một tổ chức phát hành thích hợp.';
$string['noclientconnection'] = 'Không thể kết nối máy khách OAuth.';
$string['notauthorized'] = 'Bạn không được phép thực hiện yêu cầu này. Hãy đảm bảo bạn được xác thực bằng đúng tài khoản.';
$string['oauth2serviceslink'] = '<a href="{$a}" title="Link to OAuth 2 services configuration">OAuth 2 cấu hình dịch vụ</a>';
$string['pathnotcreated'] = 'Không thể tạo đường dẫn thư mục {$a} trong tài khoản hệ thống.';
$string['pluginname'] = 'Nextcloud';
$string['pluginname_help'] = 'Kho lưu trữ Nextcloud';
$string['privacy:metadata'] = 'Plugin kho lưu trữ Nextcloud không lưu trữ bất kỳ dữ liệu cá nhân nào cũng như không truyền dữ liệu người dùng đến hệ thống từ xa.';
$string['request_exception'] = 'Yêu cầu tới {$a->instance} không thành công. {$a->errormessage}';
$string['requestnotexecuted'] = 'Yêu cầu không thể được thực hiện. Nếu điều này xảy ra nhiều lần, vui lòng liên hệ với quản trị viên trang web.';
$string['right_issuers'] = 'Các tổ chức phát hành sau đây triển khai các điểm cuối bắt buộc: <br> {$a}';
$string['supportedreturntypes'] = 'Các tập tin được hỗ trợ';
