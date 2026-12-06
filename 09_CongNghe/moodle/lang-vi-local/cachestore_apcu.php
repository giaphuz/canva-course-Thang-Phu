<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['clusternotice'] = 'Xin lưu ý rằng APCu chỉ là lựa chọn phù hợp cho các trang web nút đơn hoặc bộ đệm có thể được lưu trữ cục bộ.
Để biết thêm thông tin, hãy xem tài liệu về bộ nhớ đệm của người dùng <a href="{$a}">APC</a>.';
$string['notice'] = 'thông báo';
$string['pluginname'] = 'Bộ đệm người dùng APC (APCu)';
$string['prefix'] = 'Tiền tố';
$string['prefix_help'] = 'Tiền tố trên được sử dụng cho tất cả các khoá được lưu trữ trong phiên bản cửa hàng APC này. Theo mặc định, tiền tố cơ sở dữ liệu được sử dụng.';
$string['prefixinvalid'] = 'Tiền tố bạn đã chọn không hợp lệ. Bạn chỉ có thể sử dụng a-z A-Z 0-9-_.';
$string['prefixnotunique'] = 'Tiền tố bạn đã chọn không phải là duy nhất. Vui lòng chọn một tiền tố duy nhất.';
$string['privacy:metadata'] = 'Plugin bộ đệm người dùng APC (APCu) lưu trữ dữ liệu nhanh chóng như một phần của chức năng bộ nhớ đệm nhưng dữ liệu này thường xuyên bị xoá và không được gửi ra bên ngoài theo bất kỳ cách nào.';
$string['testperformance'] = 'Kiểm tra hiệu suất';
$string['testperformance_desc'] = 'Nếu được bật, hiệu suất APCu sẽ được đưa vào khi xem trang Hiệu suất kiểm tra. Không nên kích hoạt tính năng này trên một trang web sản xuất.';
