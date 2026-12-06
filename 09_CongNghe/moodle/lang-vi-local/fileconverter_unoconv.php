<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['pathtounoconv'] = 'Đường dẫn đến trình chuyển đổi tài liệu unoconv';
$string['pathtounoconv_help'] = 'Đường dẫn đến trình chuyển đổi tài liệu unoconv. Đây là một tệp thực thi có khả năng chuyển đổi giữa các định dạng tài liệu được LibreOffice hỗ trợ. Đây là tuỳ chọn, nhưng nếu được chỉ định, Moodle sẽ sử dụng nó để tự động chuyển đổi giữa các định dạng tài liệu. Điều này được sử dụng để hỗ trợ nhiều loại tệp đầu vào hơn cho tính năng PDF chú thích bài tập.';
$string['pluginname'] = 'Unoconv';
$string['privacy:metadata'] = 'Plugin chuyển đổi tài liệu Unoconv không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['test_unoconv'] = 'Kiểm tra đường dẫn không chuyển đổi';
$string['test_unoconvdoesnotexist'] = 'Đường dẫn unoconv không trỏ đến chương trình unoconv. Vui lòng xem lại cài đặt đường dẫn của bạn.';
$string['test_unoconvdownload'] = 'Tải xuống tệp thử nghiệm pdf đã chuyển đổi.';
$string['test_unoconvempty'] = 'Đường dẫn unoconv chưa được đặt. Vui lòng xem lại cài đặt đường dẫn của bạn.';
$string['test_unoconvisdir'] = 'Đường dẫn unoconv trỏ đến một thư mục, vui lòng đưa chương trình unoconv vào đường dẫn bạn chỉ định';
$string['test_unoconvnotestfile'] = 'Thiếu tài liệu kiểm tra cần chuyển đổi sang PDF.';
$string['test_unoconvnotexecutable'] = 'Đường dẫn unoconv trỏ đến một tệp không thể thực thi được';
$string['test_unoconvok'] = 'Đường dẫn unoconv dường như được cấu hình đúng.';
$string['test_unoconvversionnotsupported'] = 'Phiên bản unoconv bạn đã cài đặt không được hỗ trợ.';
