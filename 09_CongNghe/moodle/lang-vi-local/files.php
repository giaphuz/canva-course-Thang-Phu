<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['contenthash'] = 'Băm nội dung';
$string['eventfileaddedtodraftarea'] = 'Đã thêm tệp vào khu vực dự thảo';
$string['eventfiledeletedfromdraftarea'] = 'Tệp đã bị xoá khỏi khu vực dự thảo';
$string['privacy:metadata:core_userkey'] = 'Mã thông báo riêng được tạo và lưu trữ. Mã thông báo này có thể được sử dụng để truy cập các tệp Moodle mà không yêu cầu bạn đăng nhập.';
$string['privacy:metadata:file_conversion:usermodified'] = 'Người dùng đã bắt đầu chuyển đổi tập tin.';
$string['privacy:metadata:file_conversions'] = 'Bản ghi các chuyển đổi tệp được thực hiện bởi người dùng.';
$string['privacy:metadata:files'] = 'Bản ghi các tệp được người dùng tải lên hoặc chia sẻ';
$string['privacy:metadata:files:author'] = 'Tác giả của nội dung tập tin';
$string['privacy:metadata:files:contenthash'] = 'Băm nội dung của tập tin';
$string['privacy:metadata:files:filename'] = 'Tên của tệp trong vùng tệp của nó';
$string['privacy:metadata:files:filepath'] = 'Đường dẫn đến tệp trong vùng tệp của nó';
$string['privacy:metadata:files:filesize'] = 'Kích thước của tập tin';
$string['privacy:metadata:files:license'] = 'Giấy phép nội dung của tập tin';
$string['privacy:metadata:files:mimetype'] = 'Loại MIME của tệp';
$string['privacy:metadata:files:source'] = 'Nguồn của tập tin';
$string['privacy:metadata:files:timecreated'] = 'Thời điểm file được tạo';
$string['privacy:metadata:files:timemodified'] = 'Thời điểm tập tin được sửa đổi lần cuối';
$string['privacy:metadata:files:userid'] = 'Người dùng đã tạo tập tin';
$string['redactor'] = 'Biên tập tập tin';
$string['redactor:exifremover'] = 'Loại bỏ EXIF';
$string['redactor:exifremover:emptyremovetags'] = 'Xoá thẻ không được để trống!';
$string['redactor:exifremover:enabled'] = 'Bật tính năng xoá EXIF';
$string['redactor:exifremover:enabled_desc'] = 'Theo mặc định, EXIF ​​Remover chỉ hỗ trợ file JPG sử dụng PHP GD hoặc ExifTool nếu được định cấu hình.
Sử dụng PHP GD cho mục đích này có thể làm giảm chất lượng hình ảnh.

 Để nâng cao hiệu suất của EXIF ​​Remover, vui lòng định cấu hình cài đặt ExifTool bên dưới.

 Bạn có thể tìm thêm thông tin về cách cài đặt ExifTool tại {$a->link}';
$string['redactor:exifremover:failedprocessexiftool'] = 'Biên tập không thành công: không xử lý được tệp bằng ExifTool!';
$string['redactor:exifremover:failedprocessgd'] = 'Biên tập không thành công: không thể xử lý tệp bằng PHP gd!';
$string['redactor:exifremover:heading'] = 'ExifCông cụ';
$string['redactor:exifremover:mimetype'] = 'Các loại MIME được hỗ trợ';
$string['redactor:exifremover:mimetype_desc'] = 'Để thêm các loại MIME mới, hãy đảm bảo chúng được đưa vào <a href="./tool/filetypes/index.php">Loại tệp</a>.';
$string['redactor:exifremover:removetags'] = 'Thẻ EXIF ​​sẽ bị xoá';
$string['redactor:exifremover:removetags_desc'] = 'Các thẻ EXIF ​​cần loại bỏ.';
$string['redactor:exifremover:tag:all'] = 'Tất cả';
$string['redactor:exifremover:tag:gps'] = 'Chỉ có GPS';
$string['redactor:exifremover:tooldoesnotexist'] = 'Biên tập không thành công: ExifTool không tồn tại!';
$string['redactor:exifremover:toolpath'] = 'Đường dẫn đến ExifTool';
$string['redactor:exifremover:toolpath_desc'] = 'Để sử dụng ExifTool, vui lòng cung cấp đường dẫn đến tệp thực thi ExifTool.
Thông thường, trên hệ thống Unix/Linux, đường dẫn là /usr/bin/exiftool.';
