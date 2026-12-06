<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['actions'] = 'hành động';
$string['countrycode'] = 'Mã quốc gia mặc định';
$string['countrycode_help'] = 'Mã quốc gia sẽ được thêm vào số điện thoại nếu người dùng không nhập mã quốc gia của mình. Nhập số không có ký hiệu \'+\' ở đầu.';
$string['createnewgateway'] = 'Tạo cổng SMS mới';
$string['delete_sms_gateway'] = 'Xoá cổng SMS';
$string['delete_sms_gateway_confirmation'] = 'Thao tác này sẽ xoá cổng SMS {$a->gateway}.';
$string['edit_sms_gateway'] = 'Chỉnh sửa {$a->gateway} Cổng SMS';
$string['gateway'] = 'Cổng vào';
$string['gateway_name'] = 'Tên cổng';
$string['manage_sms_gateways'] = 'Quản lý cổng SMS';
$string['phonenumbernotvalid'] = 'Định dạng số điện thoại không được nhận dạng: {$a->message}';
$string['privacy:metadata:sms_messages'] = 'Lưu trữ tin nhắn được gửi qua SMS';
$string['privacy:metadata:sms_messages:content'] = 'Văn bản tin nhắn';
$string['privacy:metadata:sms_messages:id'] = 'ID của tin nhắn';
$string['privacy:metadata:sms_messages:recipient'] = 'Số điện thoại mà tin nhắn đã được gửi đến';
$string['privacy:metadata:sms_messages:recipientuserid'] = 'Người dùng mà tin nhắn được gửi đến, nếu biết';
$string['privacy:metadata:sms_messages:status'] = 'Trạng thái của tin nhắn';
$string['privacy:metadata:sms_messages:timecreated'] = 'Thời điểm tin nhắn được tạo';
$string['privacy:sms:sensitive_not_shown'] = 'Nội dung của tin nhắn này không được lưu trữ vì nó được đánh dấu là chứa nội dung nhạy cảm.';
$string['select_sms_gateways'] = 'Nhà cung cấp cổng SMS';
$string['sms'] = 'tin nhắn SMS';
$string['sms_gateway_delete_failed'] = 'Không thể xoá cổng SMS {$a->gateway}. Cổng này đang được sử dụng hoặc có vấn đề về cơ sở dữ liệu. Kiểm tra xem cổng có đang hoạt động hay không hoặc liên hệ với quản trị viên cơ sở dữ liệu của bạn để được trợ giúp.';
$string['sms_gateway_deleted'] = '{$a->gateway} Đã xoá cổng SMS';
$string['sms_gateway_disable_failed'] = 'Không thể tắt cổng SMS. Cổng này đang được sử dụng hoặc có vấn đề về cơ sở dữ liệu. Kiểm tra xem cổng có đang hoạt động hay không hoặc liên hệ với quản trị viên cơ sở dữ liệu của bạn để được trợ giúp.';
$string['sms_gateways'] = 'Cổng SMS';
$string['sms_gateways_info'] = 'Tạo và quản lý các cổng SMS để gửi tin nhắn SMS từ trang web của bạn.';
$string['status:gateway_failed'] = 'Cổng không gửi được tin nhắn';
$string['status:gateway_not_available'] = 'Cổng không có sẵn để gửi tin nhắn';
$string['status:gateway_queued'] = 'Tin nhắn được xếp hàng đợi để được gửi bởi cổng';
$string['status:gateway_rejected'] = 'Cổng đã từ chối tin nhắn';
$string['status:gateway_sent'] = 'Tin nhắn đã được gửi bởi cổng';
$string['status:message_over_size'] = 'Tin nhắn quá lớn để được gửi bởi cổng';
$string['status:unknown'] = 'Không thể xác định trạng thái của tin nhắn';
