<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['additionalskiptables'] = 'Bảng bỏ qua bổ sung';
$string['additionalskiptables_desc'] = 'Danh sách các bảng (được phân tách bằng dấu phẩy) cần được bỏ qua khi chạy tìm kiếm và thay thế cơ sở dữ liệu.';
$string['cannotfit'] = 'Việc thay thế dài hơn bản gốc và không được phép rút ngắn; không thể tiếp tục.';
$string['disclaimer'] = 'Tôi hiểu những rủi ro của hoạt động này';
$string['doit'] = 'Vâng, làm đi!';
$string['excludedtables'] = 'Một số bảng không được cập nhật như một phần của việc thay thế văn bản. Chúng bao gồm cấu hình, nhật ký, sự kiện và bảng phiên.';
$string['invalidcharacter'] = 'Đã tìm thấy các ký tự không hợp lệ trong văn bản tìm kiếm hoặc thay thế.';
$string['notifyfinished'] = '...hoàn thành';
$string['notifyrebuilding'] = 'Đang xây dựng lại bộ đệm khoá học...';
$string['notimplemented'] = 'Rất tiếc, tính năng này không được triển khai trong trình điều khiển cơ sở dữ liệu của bạn.';
$string['notsupported'] = 'Kịch bản này nên được coi là thử nghiệm. Không thể hoàn nguyên các thay đổi đã thực hiện, do đó, phải thực hiện sao lưu toàn bộ trước khi chạy tập lệnh!';
$string['pageheader'] = 'Tìm kiếm và thay thế văn bản trong toàn bộ cơ sở dữ liệu';
$string['pluginname'] = 'Tìm kiếm và thay thế cơ sở dữ liệu';
$string['privacy:metadata'] = 'Plugin tìm kiếm và thay thế cơ sở dữ liệu không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['replacewith'] = 'Thay thế bằng chuỗi này';
$string['replacewithhelp'] = 'URL máy chủ mới thường';
$string['searchwholedb'] = 'Tìm kiếm toàn bộ cơ sở dữ liệu cho';
$string['searchwholedbhelp'] = 'thường là URL máy chủ trước đó';
$string['shortenoversized'] = 'Rút ngắn kết quả nếu cần thiết';
