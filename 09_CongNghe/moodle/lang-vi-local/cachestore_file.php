<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['asyncpurge'] = 'Thư mục thanh lọc không đồng bộ';
$string['asyncpurge_help'] = 'Nếu được bật, thư mục mới sẽ được tạo bằng bản sửa đổi bộ đệm và thư mục cũ sẽ bị xoá không đồng bộ thông qua tác vụ đã lên lịch.';
$string['lockwait'] = 'Thời gian chờ khoá tối đa';
$string['lockwait_help'] = 'Khoảng thời gian tối đa tính bằng giây để chờ khoá độc quyền trước khi đọc hoặc ghi khoá bộ đệm. Điều này chỉ được sử dụng cho các định nghĩa bộ đệm có yêu cầu khoá đọc hoặc ghi.';
$string['privacy:metadata'] = 'Plugin kho lưu trữ bộ đệm tệp lưu trữ dữ liệu nhanh chóng như một phần của chức năng bộ đệm nhưng dữ liệu này thường xuyên bị xoá.';
$string['serializer_igbinary'] = 'Bộ nối tiếp Igbinary';
$string['serializer_php'] = 'Trình tuần tự hoá PHP mặc định';
$string['task_asyncpurge'] = 'Lọc không đồng bộ tập tin lưu trữ các thư mục sửa đổi bộ đệm cũ';
$string['useserializer'] = 'Sử dụng trình tuần tự hoá';
$string['useserializer_help'] = 'Trình tuần tự hoá được sử dụng để tuần tự hoá. Bộ tuần tự hoá igbinary, nếu có, có thể giảm yêu cầu lưu trữ cho các bộ đệm lớn. Điều này chỉ được hỗ trợ khi tiện ích mở rộng igbinary được tải.';
