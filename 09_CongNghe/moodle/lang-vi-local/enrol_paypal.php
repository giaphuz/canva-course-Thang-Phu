<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['paypal:config'] = 'Định cấu hình phiên bản đăng ký PayPal';
$string['paypal:unenrolself'] = 'Tự huỷ đăng ký khỏi khoá học';
$string['pluginname_desc'] = 'Mô-đun PayPal cho phép bạn thiết lập các khoá học trả phí.  Nếu chi phí cho bất kỳ khoá học nào bằng 0 thì sinh viên không phải trả tiền đầu vào.  Có một mức chi phí trên toàn trang web mà bạn đặt ở đây làm mặc định cho toàn bộ trang web và sau đó là cài đặt khoá học mà bạn có thể đặt cho từng khoá học riêng lẻ. Chi phí khoá học sẽ cao hơn chi phí trang web.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:business'] = 'Địa chỉ email hoặc ID tài khoản PayPal của người nhận thanh toán (nghĩa là người bán).';
$string['privacy:metadata:enrol_paypal:enrol_paypal:instanceid'] = 'ID của trường hợp đăng ký trong khoá học.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:memo'] = 'Ghi chú được người mua nhập vào trường ghi chú thanh toán trên trang web PayPal.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:parent_txn_id'] = 'Trong trường hợp hoàn tiền, đảo ngược hoặc huỷ đảo ngược, đây sẽ là ID giao dịch của giao dịch ban đầu.';
$string['privacy:metadata:enrol_paypal:enrol_paypal:payment_type'] = 'Xác định xem khoản thanh toán được thanh toán bằng eCheck (echeck) hay được thanh toán bằng số dư PayPal, thẻ tín dụng hoặc chuyển khoản tức thì (tức thời).';
$string['privacy:metadata:enrol_paypal:enrol_paypal:reason_code'] = 'Lý do tại sao trạng thái thanh toán là Đã đảo ngược, Đã hoàn tiền, Đã huỷ_Đảo ngược hoặc Bị từ chối (nếu trạng thái là một trong số đó).';
$string['privacy:metadata:enrol_paypal:enrol_paypal:receiver_email'] = 'Địa chỉ email chính của người nhận thanh toán (nghĩa là người bán).';
$string['privacy:metadata:enrol_paypal:enrol_paypal:receiver_id'] = 'ID tài khoản PayPal duy nhất của người nhận thanh toán (tức là người bán).';
$string['privacy:metadata:enrol_paypal:enrol_paypal:txn_id'] = 'Mã số nhận dạng giao dịch ban đầu của người bán đối với khoản thanh toán từ người mua mà trường hợp đó đã được đăng ký';
$string['privacy:metadata:enrol_paypal:paypal_com:custom'] = 'Một chuỗi được phân tách bằng dấu gạch nối chứa ID của người dùng (người mua), ID của khoá học, ID của phiên bản đăng ký.';
