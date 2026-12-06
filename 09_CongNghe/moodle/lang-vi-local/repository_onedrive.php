<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['access'] = 'Truy cập';
$string['both'] = 'Nội bộ và bên ngoài';
$string['cachedef_folder'] = 'ID tệp OneDrive cho các thư mục trong tài khoản hệ thống';
$string['configplugin'] = 'Định cấu hình plugin OneDrive';
$string['confirmimportskydrive'] = 'Bạn có chắc chắn muốn nhập tất cả các tệp từ kho lưu trữ Microsoft SkyDrive sang kho lưu trữ Microsoft OneDrive không? Kho lưu trữ Microsoft OneDrive phải được cấu hình và hoạt động để các tệp đã nhập tiếp tục hoạt động như trước. Cảnh báo: Hành động này không thể hoàn tác được!';
$string['defaultreturntype'] = 'Kiểu trả về mặc định';
$string['external'] = 'Bên ngoài (chỉ các liên kết được lưu trữ trong Moodle)';
$string['fileoptions'] = 'Bạn có thể định cấu hình các loại và giá trị mặc định cho tệp trả về tại đây. Lưu ý tất cả các file được liên kết ra bên ngoài sẽ được cập nhật để chủ sở hữu là tài khoản hệ thống Moodle.';
$string['importskydrivefiles'] = 'Nhập tệp từ kho lưu trữ Microsoft SkyDrive';
$string['internal'] = 'Nội bộ (tệp được lưu trữ trong Moodle)';
$string['issuer'] = 'Dịch vụ OAuth 2';
$string['issuer_help'] = 'Chọn dịch vụ OAuth 2 được đặt cấu hình để giao tiếp với API OneDrive. Nếu dịch vụ chưa tồn tại, bạn sẽ cần tạo nó.';
$string['mysitenotfound'] = 'Bạn chưa bao giờ đăng nhập vào OneDrive trước đây. Bạn phải đăng nhập vào OneDrive ít nhất một lần trước khi có thể sử dụng nó với Moodle.';
$string['oauth2serviceslink'] = '<a href="{$a}" title="Link to OAuth 2 services configuration">OAuth 2 cấu hình dịch vụ</a>';
$string['onedrive:view'] = 'Xem kho lưu trữ OneDrive';
$string['owner'] = 'Sở hữu bởi: {$a}';
$string['pluginname'] = 'Microsoft OneDrive';
$string['privacy:metadata:repository_onedrive'] = 'Kho lưu trữ Microsoft OneDrive lưu trữ các cấp quyền truy cập tạm thời và truyền dữ liệu người dùng từ Moodle đến hệ thống từ xa.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:itemid'] = 'Microsoft OneDrive có ID mục cấp quyền truy cập tạm thời.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:permissionid'] = 'ID cấp quyền truy cập tạm thời của Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:timecreated'] = 'Ngày/giờ tạo quyền truy cập tạm thời của Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:timemodified'] = 'Ngày/giờ sửa đổi cấp quyền truy cập tạm thời của Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:repository_onedrive_access:usermodified'] = 'ID của người dùng sửa đổi quyền truy cập tạm thời của Microsoft OneDrive.';
$string['privacy:metadata:repository_onedrive:searchtext'] = 'Truy vấn văn bản tìm kiếm của người dùng kho lưu trữ Microsoft OneDrive.';
$string['removetempaccesstask'] = 'Xoá quyền truy cập ghi tạm thời khỏi các liên kết được kiểm soát';
$string['searchfor'] = 'Tìm kiếm {$a}';
$string['servicenotenabled'] = 'Quyền truy cập chưa được định cấu hình.';
$string['skydrivefilesexist'] = 'Kho lưu trữ Microsoft SkyDrive đã được kích hoạt nhưng nó không được dùng nữa. Hãy đảm bảo bạn di chuyển các tệp từ SkyDrive sang kho lưu trữ OneDrive càng sớm càng tốt. Trong Moodle 4.4 điều đó sẽ không còn có thể thực hiện được nữa.';
$string['skydrivefilesimported'] = 'Tất cả các tệp đã được nhập từ kho lưu trữ Microsoft SkyDrive.';
$string['skydrivefilesnotimported'] = 'Không thể nhập một số tệp từ kho lưu trữ Microsoft SkyDrive.';
$string['supportedreturntypes'] = 'Các tập tin được hỗ trợ';
