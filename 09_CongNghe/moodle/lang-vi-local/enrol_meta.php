<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['enrolmetasynctask'] = 'Nhiệm vụ đồng bộ hoá đăng ký meta';
$string['meta:config'] = 'Định cấu hình phiên bản đăng ký meta';
$string['meta:selectaslinked'] = 'Chọn khoá học dưới dạng liên kết meta';
$string['nosyncroleids_desc'] = 'Chọn bất kỳ vai trò nào không được đồng bộ hoá giữa khoá học nguồn và khoá học đích.';
$string['pluginname'] = 'Liên kết meta khoá học';
$string['pluginname_desc'] = 'Liên kết meta khoá học đồng bộ hoá việc đăng ký và vai trò từ khoá học nguồn đến khoá học đích.';
$string['privacy:metadata:core_group'] = 'Plugin đăng ký liên kết meta khoá học có thể tạo nhóm mới hoặc sử dụng nhóm hiện có để thêm người tham gia từ khoá học nguồn.';
$string['samemetacourse'] = 'Bạn không thể thêm liên kết meta vào cùng một khoá học.';
$string['unknownmetacourse'] = 'Tên viết tắt của khoá học meta không xác định';
$string['wscannotcreategroup'] = 'Không có quyền tạo nhóm trong khoá học được liên kết id = {$a}.';
$string['wsinvalidcourse'] = 'ID khoá học = {$a} không tồn tại hoặc bạn không có quyền thêm liên kết meta khoá học.';
$string['wsinvalidmetacourse'] = 'ID khoá học meta = {$a} không tồn tại hoặc bạn không có quyền thêm phiên bản đăng ký.';
$string['wsnoinstancesspecified'] = 'Không có trường hợp nào được chỉ định';
