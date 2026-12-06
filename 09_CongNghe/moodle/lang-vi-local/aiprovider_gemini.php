<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['action:explain_text:endpoint'] = 'điểm cuối API';
$string['action:explain_text:model'] = 'mô hình AI';
$string['action:explain_text:model_help'] = 'Mô hình được sử dụng để giải thích văn bản được cung cấp.';
$string['action:explain_text:systeminstruction'] = 'Hướng dẫn hệ thống';
$string['action:explain_text:systeminstruction_help'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
$string['action:generate_image:endpoint'] = 'điểm cuối API';
$string['action:generate_image:model'] = 'mô hình AI';
$string['action:generate_image:model_help'] = 'Mô hình được sử dụng để tạo hình ảnh từ lời nhắc của người dùng.';
$string['action:generate_image:systeminstruction'] = 'Hướng dẫn hệ thống';
$string['action:generate_image:systeminstruction_help'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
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
$string['apikey'] = 'Khoá API Song Tử';
$string['apikey_help'] = 'Nhận khoá từ <a href="https://aistudio.google.com/apikey" target="_blank">Khoá API Google AI Studio</a>.';
$string['custom_model_name'] = 'Tên mẫu tuỳ chỉnh';
$string['extraparams'] = 'Thông số bổ sung';
$string['extraparams_help'] = 'Các thông số bổ sung có thể được cấu hình ở đây. Chúng tôi hỗ trợ định dạng JSON. Ví dụ:
<pre>
{
"nhiệt độ": 0,5,
"max_output_tokens": 100
}
</pre>';
$string['getallmodels_error'] = 'Bạn cần chèn khoá API trước.';
$string['invalidjson'] = 'Chuỗi JSON không hợp lệ';
$string['pluginname'] = 'Nhà cung cấp API Gemini';
$string['privacy:metadata'] = 'Plugin nhà cung cấp API Gemini không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['privacy:metadata:aiprovider_gemini:externalpurpose'] = 'Thông tin này được gửi đến API Gemini để tạo phản hồi. Cài đặt tài khoản Gemini của bạn có thể thay đổi cách Gemini lưu trữ và lưu giữ dữ liệu này. Không có dữ liệu người dùng nào được gửi rõ ràng tới Gemini hoặc được lưu trữ trong Moodle LMS bằng plugin này.';
$string['privacy:metadata:aiprovider_gemini:model'] = 'Mô hình được sử dụng để tạo ra phản hồi.';
$string['privacy:metadata:aiprovider_gemini:numberimages'] = 'Khi tạo hình ảnh số lượng hình ảnh được sử dụng trong phản hồi.';
$string['privacy:metadata:aiprovider_gemini:prompttext'] = 'Người dùng đã nhập lời nhắc văn bản được sử dụng để tạo phản hồi.';
$string['privacy:metadata:aiprovider_gemini:responseformat'] = 'Khi tạo hình ảnh, định dạng của phản hồi.';
$string['settings'] = 'Cài đặt';
$string['settings_help'] = 'Điều chỉnh cài đặt bên dưới để tuỳ chỉnh cách gửi yêu cầu đến Song Tử.';
$string['settings_max_output_tokens'] = 'Mã thông báo tối đa';
$string['settings_max_output_tokens_help'] = 'Số lượng mã thông báo tối đa được sử dụng trong văn bản được tạo.';
$string['settings_stop_sequences'] = 'Dừng trình tự';
$string['settings_stop_sequences_help'] = 'Chỉ định một hoặc nhiều chuỗi ký tự (được phân tách bằng dấu phẩy) trong đó mô hình sẽ ngừng tạo văn bản.';
$string['settings_temperature'] = 'Nhiệt độ';
$string['settings_temperature_help'] = 'Nhiệt độ ảnh hưởng đến việc đầu ra mang tính ngẫu nhiên và sáng tạo hơn hay dễ dự đoán hơn. Việc tăng nhiệt độ sẽ khiến mô hình trả lời sáng tạo hơn. Cài đặt này hoạt động cùng với các tuỳ chọn khác như top p và top k để tạo đầu ra.';
$string['settings_top_k'] = 'Top k';
$string['settings_top_k_help'] = 'Giảm khả năng tạo ra những điều vô nghĩa. Giá trị cao hơn (ví dụ: 100) sẽ đưa ra câu trả lời đa dạng hơn, trong khi giá trị thấp hơn (ví dụ: 10) sẽ mang tính thận trọng hơn.';
$string['settings_top_p'] = 'Top p';
$string['settings_top_p_help'] = 'Top p (lấy mẫu hạt nhân) xác định số lượng từ có thể xem xét. Giá trị cao (ví dụ: 0,9) có nghĩa là mô hình xem xét nhiều từ hơn, điều này làm cho văn bản được tạo ra đa dạng hơn.';
