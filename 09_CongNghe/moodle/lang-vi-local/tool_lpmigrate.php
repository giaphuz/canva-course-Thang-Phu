<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['allowedcourses'] = 'Các khoá học được phép';
$string['allowedcourses_help'] = 'Chọn các khoá học sẽ được di chuyển sang khuôn khổ mới. Nếu không có khoá học nào được chỉ định thì tất cả các khoá học sẽ được di chuyển.';
$string['continuetoframeworks'] = 'Tiếp tục với khuôn khổ';
$string['coursecompetencymigrations'] = 'Di chuyển năng lực khoá học';
$string['coursemodulecompetencymigrations'] = 'Hoạt động khoá học và di chuyển năng lực tài nguyên';
$string['coursemodulesfound'] = 'Các hoạt động hoặc tài nguyên khoá học được tìm thấy';
$string['coursesfound'] = 'Các khoá học được tìm thấy';
$string['coursestartdate'] = 'Ngày bắt đầu khoá học';
$string['coursestartdate_help'] = 'Nếu được bật, các khoá học có ngày bắt đầu trước ngày được chỉ định sẽ không được di chuyển.';
$string['disallowedcourses'] = 'Các khoá học không được phép';
$string['disallowedcourses_help'] = 'Chọn bất kỳ khoá học nào KHÔNG được chuyển sang khuôn khổ mới.';
$string['errorcannotmigratetosameframework'] = 'Không thể di chuyển từ và đến cùng một khung.';
$string['errorcouldnotmapcompetenciesinframework'] = 'Không thể ánh xạ tới bất kỳ năng lực nào trong khuôn khổ này.';
$string['errors'] = 'Lỗi';
$string['errorwhilemigratingcoursecompetencywithexception'] = 'Lỗi khi di chuyển năng lực khoá học: {$a}';
$string['errorwhilemigratingmodulecompetencywithexception'] = 'Lỗi khi di chuyển hoạt động hoặc năng lực tài nguyên: {$a}';
$string['excludethese'] = 'Loại trừ những thứ này';
$string['explanation'] = 'Công cụ này có thể được sử dụng để cập nhật khung năng lực lên phiên bản mới hơn. Nó tìm kiếm năng lực trong các khoá học và hoạt động bằng cách sử dụng khung cũ hơn và cập nhật các liên kết để trỏ đến khung mới.

 Không nên chỉnh sửa trực tiếp bộ năng lực cũ vì điều này sẽ thay đổi tất cả các năng lực đã được trao trong kế hoạch học tập của người dùng.

 Thông thường, bạn sẽ nhập phiên bản mới của khung, ẩn khung cũ, sau đó sử dụng công cụ này để di chuyển các khoá học mới sang khung mới.';
$string['findingcoursecompetencies'] = 'Tìm kiếm năng lực khoá học';
$string['findingmodulecompetencies'] = 'Tìm kiếm hoạt động và năng lực nguồn lực';
$string['frameworks'] = 'Khung';
$string['limittothese'] = 'Giới hạn ở những thứ này';
$string['lpmigrate:frameworksmigrate'] = 'Di chuyển khung';
$string['migrateframeworks'] = 'Di chuyển khung';
$string['migratefrom'] = 'Di chuyển từ';
$string['migratefrom_help'] = 'Chọn khung cũ hơn hiện đang được sử dụng.';
$string['migratemore'] = 'Di chuyển nhiều hơn';
$string['migrateto'] = 'Di chuyển đến';
$string['migrateto_help'] = 'Chọn phiên bản mới hơn của khung. Chỉ có thể chọn một khung không bị ẩn.';
$string['migratingcourses'] = 'Di chuyển các khoá học';
$string['missingmappings'] = 'Thiếu ánh xạ';
$string['performmigration'] = 'Thực hiện di chuyển';
$string['pluginname'] = 'Công cụ di chuyển năng lực';
$string['privacy:metadata'] = 'Plugin công cụ di chuyển Năng lực không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['results'] = 'Kết quả';
$string['startdatefrom'] = 'Ngày bắt đầu từ';
$string['unmappedin'] = 'Chưa được ánh xạ trong {$a}';
$string['warningcouldnotremovecoursecompetency'] = 'Năng lực của khoá học không thể bị loại bỏ.';
$string['warningcouldnotremovemodulecompetency'] = 'Không thể loại bỏ năng lực hoạt động hoặc nguồn lực.';
$string['warningdestinationcoursecompetencyalreadyexists'] = 'Năng lực của khoá học đích đã tồn tại.';
$string['warningdestinationmodulecompetencyalreadyexists'] = 'Hoạt động đích hoặc năng lực nguồn lực đã tồn tại.';
$string['warnings'] = 'Cảnh báo';
