<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['auth_dbcannotconnect'] = 'Không thể kết nối với cơ sở dữ liệu bên ngoài.';
$string['auth_dbcannotreadtable'] = 'Không thể đọc bảng bên ngoài.';
$string['auth_dbcantconnect'] = 'Không thể kết nối với cơ sở dữ liệu xác thực được chỉ định...';
$string['auth_dbchangepasswordurl_key'] = 'URL thay đổi mật khẩu';
$string['auth_dbcolumnlist'] = 'Bảng bên ngoài chứa các cột sau:<br />{$a}';
$string['auth_dbdebugauthdb'] = 'Gỡ lỗi ADOdb';
$string['auth_dbdebugauthdbhelp'] = 'Gỡ lỗi kết nối ADOdb với cơ sở dữ liệu bên ngoài - sử dụng khi nhận được trang trống trong khi đăng nhập. Không phù hợp với nơi sản xuất.';
$string['auth_dbdeleteuser'] = 'Đã xoá người dùng {$a->name} id {$a->id}';
$string['auth_dbdeleteusererror'] = 'Lỗi xoá người dùng {$a}';
$string['auth_dbextencoding'] = 'Mã hoá db bên ngoài';
$string['auth_dbextencodinghelp'] = 'Mã hoá được sử dụng trong cơ sở dữ liệu bên ngoài';
$string['auth_dbfieldpass_key'] = 'Trường mật khẩu';
$string['auth_dbfielduser_key'] = 'Trường tên người dùng';
$string['auth_dbhost_key'] = 'Máy chủ';
$string['auth_dbinsertuser'] = 'Đã chèn người dùng {$a->name} id {$a->id}';
$string['auth_dbinsertuserduplicate'] = 'Lỗi khi chèn người dùng {$a->username} - người dùng có tên người dùng này đã được tạo thông qua plugin \'{$a->auth}\'.';
$string['auth_dbinsertusererror'] = 'Lỗi khi chèn người dùng {$a}';
$string['auth_dbname_key'] = 'Tên cơ sở dữ liệu';
$string['auth_dbnoexttable'] = 'Bảng bên ngoài không được chỉ định.';
$string['auth_dbnouserfield'] = 'Trường người dùng bên ngoài không được chỉ định.';
$string['auth_dbpass_key'] = 'Mật khẩu';
$string['auth_dbpasstype_key'] = 'Định dạng mật khẩu';
$string['auth_dbreviveduser'] = 'Người dùng đã được hồi sinh {$a->name} id {$a->id}';
$string['auth_dbrevivedusererror'] = 'Lỗi khi hồi sinh người dùng {$a}';
$string['auth_dbsaltedcrypt'] = 'Băm chuỗi một chiều mật mã';
$string['auth_dbsetupsql'] = 'Lệnh thiết lập SQL';
$string['auth_dbsetupsqlhelp'] = 'Lệnh SQL để thiết lập cơ sở dữ liệu đặc biệt, thường được sử dụng để thiết lập mã hoá giao tiếp - ví dụ cho MySQL và PostgreSQL: <em>SET NAMES \'utf8\'</em>';
$string['auth_dbsuspenduser'] = 'Người dùng bị treo {$a->name} id {$a->id}';
$string['auth_dbsuspendusererror'] = 'Lỗi đình chỉ người dùng {$a}';
$string['auth_dbsybasequoting'] = 'Sử dụng dấu ngoặc kép sybase';
$string['auth_dbsybasequotinghelp'] = 'Thoát trích dẫn đơn kiểu Sybase - cần thiết cho MS SQL và một số cơ sở dữ liệu khác. Không sử dụng cho MySQL!';
$string['auth_dbsyncuserstask'] = 'Đồng bộ hoá tác vụ người dùng';
$string['auth_dbtable_key'] = 'Bảng';
$string['auth_dbtableempty'] = 'Bảng bên ngoài trống.';
$string['auth_dbupdateerror'] = 'Lỗi cập nhật cơ sở dữ liệu bên ngoài.';
$string['auth_dbupdateusers'] = 'Cập nhật người dùng';
$string['auth_dbupdateusers_description'] = 'Cũng như việc chèn người dùng mới, hãy cập nhật người dùng hiện có.';
$string['auth_dbupdatinguser'] = 'Đang cập nhật người dùng {$a->name} id {$a->id}';
$string['auth_dbuser_key'] = 'Người dùng cơ sở dữ liệu';
$string['auth_dbuserstoadd'] = 'Mục người dùng cần thêm: {$a}';
$string['auth_dbuserstoremove'] = 'Các mục của người dùng cần xoá: {$a}';
$string['privacy:metadata'] = 'Plugin xác thực cơ sở dữ liệu bên ngoài không lưu trữ bất kỳ dữ liệu cá nhân nào.';
