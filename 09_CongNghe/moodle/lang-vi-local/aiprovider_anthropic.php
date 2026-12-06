<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['action:explain_text:endpoint'] = 'điểm cuối API';
$string['action:explain_text:model'] = 'mô hình AI';
$string['action:explain_text:model_help'] = 'Mô hình được sử dụng để giải thích văn bản được cung cấp.';
$string['action:explain_text:systeminstruction'] = 'Hướng dẫn hệ thống';
$string['action:explain_text:systeminstruction_help'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
$string['action:generate_text:endpoint'] = 'điểm cuối API';
$string['action:generate_text:model'] = 'mô hình AI';
$string['action:generate_text:model_help'] = 'Mô hình được sử dụng để tạo phản hồi văn bản.';
$string['action:generate_text:systeminstruction'] = 'Hướng dẫn hệ thống';
$string['action:generate_text:systeminstruction_help'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
$string['action:summarise_text:endpoint'] = 'điểm cuối API';
$string['action:summarise_text:model'] = 'mô hình AI';
$string['action:summarise_text:model_help'] = 'Mô hình được sử dụng để tóm tắt văn bản được cung cấp.';
$string['action:summarise_text:systeminstruction'] = 'Hướng dẫn hệ thống';
$string['action:summarise_text:systeminstruction_help'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
$string['apikey'] = 'Khoá API nhân loại';
$string['apikey_help'] = 'Nhận khoá từ <a href="https://console.anthropic.com/settings/keys" target="_blank">Khoá API của bảng điều khiển Anthropic</a>.';
$string['custom_model_name'] = 'Tên mẫu tuỳ chỉnh';
$string['custom_model_name_help'] = 'Tên của mô hình Claude sẽ sử dụng, chính xác như tên xuất hiện trong Anthropic API, ví dụ claude-sonnet-4-5-20250929. Sử dụng công cụ này để chọn một mô hình không có trong danh sách, chẳng hạn như mô hình được phát hành sau phiên bản Moodle LMS này. Các mẫu Claude mới hơn không còn chấp nhận cài đặt nhiệt độ nữa, vì vậy hãy để trống Nhiệt độ trừ khi bạn biết mẫu máy đó hỗ trợ cài đặt đó.';
$string['error:nocontent'] = 'API Anthropic không trả về nội dung văn bản nào có thể sử dụng được (lý do dừng: {$a}).';
$string['pluginname'] = 'Nhà cung cấp API Claude nhân loại';
$string['privacy:metadata:aiprovider_anthropic:externalpurpose'] = 'Thông tin này được gửi đến API Anthropic Claude để tạo phản hồi. Cài đặt tài khoản Anthropic của bạn có thể thay đổi cách Anthropic lưu trữ và lưu giữ dữ liệu này. Không có dữ liệu nào được lưu trữ trong Moodle LMS bởi plugin này.';
$string['privacy:metadata:aiprovider_anthropic:model'] = 'Mô hình được sử dụng để tạo ra phản hồi.';
$string['privacy:metadata:aiprovider_anthropic:prompttext'] = 'Người dùng đã nhập lời nhắc văn bản được sử dụng để tạo phản hồi.';
$string['privacy:metadata:aiprovider_anthropic:userid'] = 'Hàm băm một chiều của mã định danh trang web và id người dùng, được gửi để Anthropic có thể phát hiện và giảm thiểu hành vi lạm dụng. Nó không xác định được người dùng.';
$string['settings'] = 'Cài đặt mô hình';
$string['settings_max_tokens'] = 'Mã thông báo tối đa';
$string['settings_max_tokens_help'] = 'Số lượng mã thông báo tối đa cần tạo trong phản hồi. API Anthropic yêu cầu phải đặt giá trị này.';
$string['settings_temperature'] = 'Nhiệt độ';
$string['settings_temperature_help'] = 'Nhiệt độ kiểm soát mức độ ngẫu nhiên của đầu ra của mô hình. Giá trị thấp hơn (gần 0) làm cho đầu ra dễ dự đoán và tập trung hơn. Giá trị cao hơn (gần 1) làm cho đầu ra sáng tạo và đa dạng hơn.';
