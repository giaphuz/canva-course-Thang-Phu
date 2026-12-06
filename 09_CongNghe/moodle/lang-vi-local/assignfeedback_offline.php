<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['confirmimport'] = 'Xác nhận nhập điểm';
$string['default'] = 'Được bật theo mặc định';
$string['default_help'] = 'Nếu được đặt, việc chấm điểm ngoại tuyến bằng bảng tính sẽ được bật theo mặc định cho tất cả bài tập mới.';
$string['downloadgrades'] = 'Tải bảng chấm điểm';
$string['enabled'] = 'Bảng chấm điểm ngoại tuyến';
$string['enabled_help'] = 'Nếu được bật, giáo viên sẽ có thể tải xuống và tải lên trang tính có điểm của học sinh khi chấm bài tập.';
$string['feedbackupdate'] = 'Đặt trường "{$a->field}" cho "{$a->student}" thành "{$a->text}"';
$string['gradelockedingradebook'] = 'Điểm đã bị khoá trong sổ điểm trong {$a}';
$string['graderecentlymodified'] = 'Điểm đã được sửa đổi trong Moodle gần đây hơn so với trong bảng chấm điểm cho {$a}';
$string['gradesfile'] = 'Bảng chấm điểm (định dạng csv)';
$string['gradesfile_help'] = 'Bảng chấm điểm với các lớp sửa đổi. Tệp này phải là tệp CSV có mã hoá UTF-8 được tải xuống từ bài tập, có các cột cho điểm và mã nhận dạng của học sinh.';
$string['gradeupdate'] = 'Đặt điểm cho {$a->student} thành {$a->grade}';
$string['ignoremodified'] = 'Cho phép cập nhật các bản ghi đã được sửa đổi gần đây trong Moodle hơn là trong bảng tính.';
$string['ignoremodified_help'] = 'Khi bảng tính chấm điểm được tải xuống từ Moodle, nó sẽ chứa ngày sửa đổi cuối cùng cho mỗi lớp. Nếu bất kỳ điểm nào được cập nhật trong Moodle sau khi bảng tính này được tải xuống, theo mặc định Moodle sẽ từ chối ghi đè thông tin cập nhật này khi nhập điểm. Bằng cách chọn tuỳ chọn này, Moodle sẽ vô hiệu hoá kiểm tra an toàn này và có thể nhiều điểm đánh dấu sẽ ghi đè lên điểm của nhau.';
$string['importgrades'] = 'Xác nhận những thay đổi trong bảng chấm điểm';
$string['invalidgradeimport'] = 'Moodle không thể đọc bảng tính đã tải lên. Hãy đảm bảo rằng nó được lưu ở định dạng giá trị được phân tách bằng dấu phẩy (.csv) và thử lại.';
$string['markupdate'] = 'Đặt dấu cho {$a->student} thành {$a->mark}';
$string['nochanges'] = 'Không tìm thấy điểm sửa đổi nào trong bảng tính đã tải lên';
$string['offlinegradingworksheet'] = 'Lớp';
$string['pluginname'] = 'Bảng chấm điểm ngoại tuyến';
$string['privacy:nullproviderreason'] = 'Plugin này không có cơ sở dữ liệu để lưu trữ thông tin người dùng. Nó chỉ sử dụng API trong mod_sign để giúp hiển thị giao diện chấm điểm.';
$string['processgrades'] = 'Nhập điểm';
$string['skiprecord'] = 'Bỏ qua bản ghi';
$string['updatedgrades'] = 'Đã cập nhật điểm <strong>{$a->gradeupdatescount}</strong>, điểm <strong>{$a->markupdatescount}</strong> và <strong>{$a->feedbackupdatescount}</strong> trường hợp phản hồi.';
$string['updaterecord'] = 'Cập nhật bản ghi';
$string['uploadgrades'] = 'Tải lên bảng chấm điểm';
