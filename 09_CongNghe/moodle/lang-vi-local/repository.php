<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['cachecleared'] = 'Các tập tin được lưu trong bộ nhớ đệm sẽ bị xoá';
$string['cannotunzipextractfileerror'] = 'Không thể giải nén tệp này vì không thể đọc được một hoặc nhiều tệp trong đó.';
$string['filenametoolong'] = 'Tên tệp, bao gồm cả phần mở rộng của nó, không được dài hơn {$a} ký tự.';
$string['filenametoolongtitle'] = 'Tên tệp quá dài';
$string['invalidfiletypetitle'] = 'Loại tệp không được chấp nhận';
$string['invalidfiletypewithaccepted'] = 'Tệp \'{$a->filename}\' không phải là loại tệp được chấp nhận. Các loại tệp được chấp nhận là: {$a->acceptedfiletypes}';
$string['makefilecontrolledlink'] = 'Tạo liên kết kiểm soát quyền truy cập vào tệp';
$string['manageinstances'] = 'Quản lý phiên bản';
$string['originalextensionchange'] = 'Việc thay đổi phần mở rộng tệp từ \'.{$a->originalextension}\' thành \'.{$a->newextension}\' có thể dẫn đến không thể mở được tệp.';
$string['originalextensionremove'] = 'Phần mở rộng tệp gốc đã bị xoá do thay đổi tên tệp. Xoá phần mở rộng ".{$a}" có thể dẫn đến tệp không thể mở được.';
$string['privacy:metadata:repository'] = 'Thành phần Kho lưu trữ lưu trữ các loại kho lưu trữ trong hệ thống con cốt lõi.';
$string['privacy:metadata:repository_instances'] = 'Thành phần plugin Kho lưu trữ lưu trữ dữ liệu phiên bản kho lưu trữ của người dùng trong hệ thống con cốt lõi.';
$string['privacy:metadata:repository_instances:name'] = 'Tên tuỳ chỉnh của phiên bản kho lưu trữ.';
$string['privacy:metadata:repository_instances:password'] = 'Mật khẩu tuỳ chọn được định cấu hình cho phiên bản kho lưu trữ.';
$string['privacy:metadata:repository_instances:timecreated'] = 'Ngày/giờ tạo phiên bản kho lưu trữ.';
$string['privacy:metadata:repository_instances:timemodified'] = 'Ngày/giờ sửa đổi phiên bản kho lưu trữ.';
$string['privacy:metadata:repository_instances:typeid'] = 'Loại ID của phiên bản kho lưu trữ.';
$string['privacy:metadata:repository_instances:userid'] = 'ID của người dùng sở hữu phiên bản kho lưu trữ.';
$string['privacy:metadata:repository_instances:username'] = 'Tên người dùng tuỳ chọn được định cấu hình cho phiên bản kho lưu trữ.';
$string['updatefileextensiontitle'] = 'Đổi tên tập tin?';
$string['updateinvalidfiletype'] = 'Bạn không thể thay đổi phần mở rộng tệp thành \'.{$a->fileextension}\' Các loại tệp được chấp nhận là: {$a->acceptedfiletypes}';
$string['uploaderror'] = 'Lỗi tải tập tin lên';
$string['wrongcontext'] = 'Bạn không thể truy cập vào bối cảnh này';
