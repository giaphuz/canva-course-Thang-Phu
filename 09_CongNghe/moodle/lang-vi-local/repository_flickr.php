<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['apikey'] = 'Khoá API';
$string['callbackurl'] = 'URL gọi lại';
$string['callbackurltext'] = '<ol>
<li>Truy cập lại <a href="http://www.flickr.com/services/api/keys/">Khoá API Flickr</a>.</li>
<li>Đảm bảo bạn đặt URL gọi lại cho khoá Flickr này là <strong>{$a}</strong></li></ol>';
$string['callbackwarning'] = '<ol>
<li>Nhận <a href="http://www.flickr.com/services/api/keys/">Khoá API Flickr và Bí mật</a> từ Flickr cho trang Moodle này.</li>
<li>Nhập các chi tiết đó tại đây, sau đó nhấp vào Lưu rồi nhấp vào Cài đặt để quay lại trang này.  Bạn sẽ thấy rằng Moodle đã tạo URL gọi lại cho bạn.</li>
<li>Chỉnh sửa lại chi tiết khoá <a href="http://www.flickr.com/services/api/keys/">Flickr</a> của bạn và đặt URL gọi lại.</li></ol>';
$string['configplugin'] = 'Cấu hình Flickr';
$string['emailaddress'] = 'Địa chỉ email';
$string['flickr:view'] = 'Xem kho lưu trữ Flickr';
$string['invalidemail'] = 'Địa chỉ email không hợp lệ cho Flickr';
$string['notitle'] = 'không có tiêu đề';
$string['nullphotolist'] = 'Không có ảnh trong tài khoản này';
$string['pluginname'] = 'Flickr';
$string['pluginname_help'] = 'Kho lưu trữ trên Flickr.com';
$string['privacy:metadata:repository_flickr'] = 'Plugin kho lưu trữ Flickr lưu trữ tuỳ chọn của người dùng và truyền dữ liệu người dùng từ Moodle đến hệ thống từ xa.';
$string['privacy:metadata:repository_flickr:preference:repository_flickr_access_token'] = 'Tuỳ chọn mã thông báo OAuth của kho lưu trữ Flickr.';
$string['privacy:metadata:repository_flickr:preference:repository_flickr_access_token_secret'] = 'Tuỳ chọn bí mật OAuth của kho lưu trữ Flickr; điều này được loại trừ khỏi việc xuất dữ liệu về quyền riêng tư.';
$string['privacy:metadata:repository_flickr:text'] = 'Truy vấn văn bản tìm kiếm của người dùng kho lưu trữ Flickr.';
$string['remember'] = 'nhớ tôi';
$string['secret'] = 'bí mật';
$string['username'] = 'Email tài khoản Flickr';
