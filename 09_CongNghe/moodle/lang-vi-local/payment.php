<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['accountconfignote'] = 'Cổng thanh toán cho tài khoản này sẽ được cấu hình riêng';
$string['editpaymentaccount'] = 'Chỉnh sửa tài khoản thanh toán';
$string['feeincludesurcharge'] = '{$a->fee} (bao gồm phụ phí {$a->surcharge}% khi sử dụng hình thức thanh toán này)';
$string['gatewaycannotbeenabled'] = 'Không thể bật cổng thanh toán do cấu hình chưa hoàn chỉnh.';
$string['gatewaynotfound'] = 'Không tìm thấy cổng';
$string['gotomanageplugins'] = 'Bật và tắt cổng thanh toán cũng như đặt phụ phí qua {$a}.';
$string['gotopaymentaccounts'] = 'Tạo tài khoản thanh toán bằng bất kỳ cổng nào trong số này trong {$a}.';
$string['nocurrencysupported'] = 'Không hỗ trợ thanh toán bằng bất kỳ loại tiền tệ nào. Vui lòng đảm bảo rằng ít nhất một cổng thanh toán được bật.';
$string['nogateway'] = 'Không có cổng thanh toán nào có thể được sử dụng.';
$string['nogatewayselected'] = 'Đầu tiên bạn cần chọn cổng thanh toán.';
$string['paymentaccountsexplained'] = 'Tạo một hoặc nhiều tài khoản thanh toán cho trang web này. Mỗi tài khoản bao gồm cấu hình cho các cổng thanh toán có sẵn. Người định cấu hình thanh toán trên trang web (ví dụ: thanh toán khi đăng ký khoá học) sẽ có thể chọn từ các tài khoản có sẵn.';
$string['privacy:metadata:database:payments:gateway'] = 'Cổng thanh toán được sử dụng để thanh toán.';
$string['surcharge'] = 'Phụ phí (phần trăm)';
$string['surcharge_desc'] = 'Phụ phí là phần trăm bổ sung được tính cho người dùng chọn thanh toán bằng cổng thanh toán này.';
