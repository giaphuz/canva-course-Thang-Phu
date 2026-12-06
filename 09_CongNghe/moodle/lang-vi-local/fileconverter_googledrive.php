<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['disabled'] = 'Đã tắt';
$string['issuer'] = 'Dịch vụ OAuth 2';
$string['issuer_help'] = 'Dịch vụ OAuth 2 được sử dụng để truy cập Google Drive.';
$string['pluginname'] = 'Google Drive';
$string['privacy:metadata:fileconverter_googledrive:externalpurpose'] = 'Thông tin này được gửi tới API Google Drive để tệp được chuyển đổi sang định dạng thay thế. Tệp được lưu tạm thời trên Google Drive và sẽ bị xoá sau khi quá trình chuyển đổi hoàn tất.';
$string['privacy:metadata:fileconverter_googledrive:filecontent'] = 'Nội dung của tập tin.';
$string['privacy:metadata:fileconverter_googledrive:filemimetype'] = 'Loại MIME của tệp.';
$string['privacy:metadata:fileconverter_googledrive:params'] = 'Các tham số truy vấn được chuyển tới API Google Drive.';
$string['test_conversion'] = 'Kiểm tra chuyển đổi tài liệu';
$string['test_conversionnotready'] = 'Bộ chuyển đổi tài liệu này không được cấu hình đúng cách.';
$string['test_conversionready'] = 'Bộ chuyển đổi tài liệu này được cấu hình đúng.';
$string['test_converter'] = 'Kiểm tra bộ chuyển đổi này có hoạt động tốt không.';
$string['test_issuerinvalid'] = 'Dịch vụ OAuth trong cài đặt trình chuyển đổi tài liệu được đặt thành giá trị không hợp lệ.';
$string['test_issuernotconnected'] = 'Dịch vụ OAuth được đặt trong cài đặt trình chuyển đổi tài liệu không được kết nối với tài khoản hệ thống.';
$string['test_issuernotenabled'] = 'Dịch vụ OAuth được đặt trong cài đặt trình chuyển đổi tài liệu chưa được bật.';
$string['test_issuernotset'] = 'Dịch vụ OAuth cần được đặt trong cài đặt trình chuyển đổi tài liệu.';
