<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['database:config'] = 'Định cấu hình phiên bản đăng ký cơ sở dữ liệu';
$string['dbencoding'] = 'Mã hoá cơ sở dữ liệu';
$string['dbsetupsql_desc'] = 'Lệnh SQL để thiết lập cơ sở dữ liệu đặc biệt, thường được sử dụng để thiết lập mã hoá giao tiếp - ví dụ cho MySQL và PostgreSQL: <em>SET NAMES \'utf8\'</em>';
$string['dbsybasequoting_desc'] = 'Thoát trích dẫn đơn kiểu Sybase - cần thiết cho MS SQL và một số cơ sở dữ liệu khác. Không sử dụng cho MySQL!';
$string['dbtype'] = 'Trình điều khiển cơ sở dữ liệu';
$string['dbtype_desc'] = 'Tên trình điều khiển cơ sở dữ liệu ADOdb, loại công cụ cơ sở dữ liệu bên ngoài.';
$string['defaultrole_desc'] = 'Vai trò sẽ được chỉ định theo mặc định nếu không có vai trò nào khác được chỉ định trong bảng bên ngoài.';
$string['localcategoryfield'] = 'Trường danh mục địa phương';
$string['localcoursefield'] = 'Lĩnh vực khoá học địa phương';
$string['localrolefield'] = 'Trường vai trò địa phương';
$string['localuserfield'] = 'Trường người dùng cục bộ';
$string['newcourseenddate'] = 'Trường ngày kết thúc khoá học mới';
$string['newcourseenddate_desc'] = 'Chỉ định ngày ở định dạng yyyy-mm-dd hoặc thời gian Unix hoặc để trống để ngày kết thúc khoá học được tính từ thời lượng khoá học đã định cấu hình.';
$string['newcoursestartdate'] = 'Trường ngày bắt đầu khoá học mới';
$string['newcoursestartdate_desc'] = 'Chỉ định ngày ở định dạng yyyy-mm-dd hoặc thời gian Unix hoặc để trống để ngày bắt đầu khoá học được đặt thành ngày hiện tại.';
$string['newcoursetable'] = 'Bảng khoá học mới từ xa';
$string['pluginname_desc'] = 'Bạn có thể sử dụng cơ sở dữ liệu bên ngoài (gần như bất kỳ loại nào) để kiểm soát việc đăng ký của mình. Giả sử cơ sở dữ liệu bên ngoài của bạn chứa ít nhất một trường chứa ID khoá học và một trường chứa ID người dùng. Chúng được so sánh với các trường bạn chọn trong bảng người dùng và khoá học cục bộ.';
$string['privacy:metadata'] = 'Plugin đăng ký cơ sở dữ liệu bên ngoài không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['remotecoursefield'] = 'Trường khoá học từ xa';
$string['remotecoursefield_desc'] = 'Tên của trường trong bảng từ xa mà chúng ta đang sử dụng để khớp với các mục trong bảng khoá học.';
$string['remoteenroltable'] = 'Bảng đăng ký người dùng từ xa';
$string['remoteenroltable_desc'] = 'Chỉ định tên của bảng chứa danh sách đăng ký người dùng. Trống có nghĩa là không đồng bộ hoá đăng ký người dùng.';
$string['remoteotheruserfield'] = 'Trường người dùng khác từ xa';
$string['remoteotheruserfield_desc'] = 'Tên của trường trong bảng từ xa mà chúng tôi đang sử dụng để gắn cờ các nhiệm vụ vai trò "Người dùng khác".';
$string['remoterolefield'] = 'Trường vai trò từ xa';
$string['remoterolefield_desc'] = 'Tên của trường trong bảng từ xa mà chúng ta đang sử dụng để khớp với các mục trong bảng vai trò.';
$string['remoteuserfield'] = 'Trường người dùng từ xa';
$string['remoteuserfield_desc'] = 'Tên của trường trong bảng từ xa mà chúng ta đang sử dụng để khớp với các mục trong bảng người dùng.';
$string['settingsheaderlocal'] = 'Ánh xạ trường địa phương';
$string['settingsheaderremote'] = 'Đồng bộ hoá đăng ký từ xa';
$string['syncenrolmentstask'] = 'Đồng bộ hoá nhiệm vụ tuyển sinh cơ sở dữ liệu bên ngoài';
