<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['configplugin'] = 'Cấu hình cho plugin tải lên';
$string['pluginname_help'] = 'Tải tệp lên Moodle';
$string['privacy:metadata'] = 'Plugin Tải lên kho lưu trữ tệp không lưu trữ hoặc truyền bất kỳ dữ liệu cá nhân nào.';
$string['upload:view'] = 'Sử dụng tính năng tải lên trong bộ chọn tệp';
$string['upload_error_cant_write'] = 'Không thể ghi tập tin vào đĩa.';
$string['upload_error_extension'] = 'Tiện ích mở rộng PHP đã dừng tải tệp lên.';
$string['upload_error_folders_not_supported'] = 'Nén thư mục thành tệp ZIP để tải lên.';
$string['upload_error_folders_not_supported_title'] = 'Không thể tải lên thư mục này';
$string['upload_error_form_size'] = 'Tệp đã tải lên vượt quá lệnh MAX_FILE_SIZE đã được chỉ định trong biểu mẫu HTML.';
$string['upload_error_ini_size'] = 'Tệp lớn hơn kích thước tối đa cho phép.';
$string['upload_error_invalid_file'] = 'Tệp \'{$a}\' trống hoặc là một thư mục. Để tải lên các thư mục, hãy nén chúng trước.';
$string['upload_error_no_file'] = 'Không có tập tin nào được tải lên.';
$string['upload_error_no_tmp_dir'] = 'PHP thiếu thư mục tạm thời.';
$string['upload_error_partial'] = 'Tệp đã tải lên chỉ được tải lên một phần.';
