<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['clidriverlist'] = 'Trình điều khiển cơ sở dữ liệu có sẵn để di chuyển';
$string['cliheading'] = 'Di chuyển cơ sở dữ liệu - đảm bảo không ai truy cập vào máy chủ trong quá trình di chuyển!';
$string['climigrationnotice'] = 'Đang di chuyển cơ sở dữ liệu, vui lòng đợi cho đến khi quá trình di chuyển hoàn tất và quản trị viên máy chủ cập nhật cấu hình cũng như xoá tệp $CFG->dataroot/climaintenance.html.';
$string['convertinglogdisplay'] = 'Chuyển đổi hành động hiển thị nhật ký';
$string['dbexport'] = 'Xuất cơ sở dữ liệu';
$string['dbtransfer'] = 'Di chuyển cơ sở dữ liệu';
$string['enablemaintenance'] = 'Kích hoạt chế độ bảo trì';
$string['enablemaintenance_help'] = 'Tuỳ chọn này bật chế độ bảo trì trong và sau khi di chuyển cơ sở dữ liệu, nó ngăn chặn quyền truy cập của tất cả người dùng cho đến khi quá trình di chuyển hoàn tất. Xin lưu ý rằng quản trị viên phải xoá thủ công tệp $CFG->dataroot/climaintenance.html sau khi cập nhật cài đặt config.php để tiếp tục hoạt động bình thường.';
$string['exportdata'] = 'Xuất dữ liệu';
$string['notargetconectexception'] = 'Không thể kết nối cơ sở dữ liệu đích, xin lỗi.';
$string['options'] = 'Tuỳ chọn';
$string['pluginname'] = 'Chuyển cơ sở dữ liệu';
$string['privacy:metadata'] = 'Plugin chuyển cơ sở dữ liệu không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['targetdatabase'] = 'Cơ sở dữ liệu mục tiêu';
$string['targetdatabasenotempty'] = 'Cơ sở dữ liệu đích không được chứa bất kỳ bảng nào có tiền tố nhất định!';
$string['transferdata'] = 'Truyền dữ liệu';
$string['transferdbintro'] = 'Tập lệnh này sẽ chuyển toàn bộ nội dung của cơ sở dữ liệu này sang máy chủ cơ sở dữ liệu khác. Nó thường được sử dụng để di chuyển dữ liệu sang loại cơ sở dữ liệu khác nhau.';
$string['transferdbtoserver'] = 'Chuyển cơ sở dữ liệu Moodle này sang máy chủ khác';
$string['transferringdbto'] = 'Đang chuyển cơ sở dữ liệu {$a->dbtypefrom} này sang cơ sở dữ liệu {$a->dbtype} "{$a->dbname}" trên "{$a->dbhost}"';
