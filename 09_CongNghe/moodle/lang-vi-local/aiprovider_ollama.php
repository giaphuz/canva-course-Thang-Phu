<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['action:explain_text:model'] = 'Mô hình giải thích văn bản';
$string['action:explain_text:model_help'] = 'Mô hình được sử dụng để giải thích văn bản được cung cấp.';
$string['action:explain_text:systeminstruction'] = 'Hướng dẫn hệ thống';
$string['action:explain_text:systeminstruction_help'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
$string['action:generate_text:model'] = 'Mô hình tạo văn bản';
$string['action:generate_text:model_help'] = 'Mô hình được sử dụng để tạo phản hồi văn bản.';
$string['action:generate_text:systeminstruction'] = 'Hướng dẫn hệ thống';
$string['action:generate_text:systeminstruction_help'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
$string['action:summarise_text:model'] = 'Mô hình tóm tắt văn bản';
$string['action:summarise_text:model_help'] = 'Mô hình được sử dụng để tóm tắt văn bản được cung cấp.';
$string['action:summarise_text:systeminstruction'] = 'Hướng dẫn hệ thống';
$string['action:summarise_text:systeminstruction_help'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
$string['custom_model_name'] = 'Tên mẫu tuỳ chỉnh';
$string['enablebasicauth'] = 'Kích hoạt xác thực cơ bản';
$string['enablebasicauth_help'] = 'Bật xác thực cơ bản cho nhà cung cấp API Ollama.';
$string['endpoint'] = 'điểm cuối API';
$string['endpoint_help'] = 'Điểm cuối API cho máy chủ API Ollama.';
$string['extraparams'] = 'Thông số bổ sung';
$string['extraparams_help'] = 'Các thông số bổ sung có thể được cấu hình ở đây. Chúng tôi hỗ trợ định dạng JSON. Ví dụ:
<pre>
{
"nhiệt độ": 0,5,
"max_tokens": 100
}
</pre>';
$string['invalidjson'] = 'Chuỗi JSON không hợp lệ';
$string['password'] = 'Mật khẩu';
$string['password_help'] = 'Mật khẩu được sử dụng để xác thực cơ bản.';
$string['pluginname'] = 'Nhà cung cấp API Ollama';
$string['privacy:metadata'] = 'Plugin nhà cung cấp API Ollama không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['privacy:metadata:aiprovider_ollama:externalpurpose'] = 'Thông tin này được gửi đến API Ollama để tạo phản hồi. Cài đặt tài khoản Ollama của bạn có thể thay đổi cách Ollama lưu trữ và lưu giữ dữ liệu này. Không có dữ liệu người dùng nào được gửi rõ ràng tới Ollama hoặc được lưu trữ trong Moodle LMS bằng plugin này.';
$string['privacy:metadata:aiprovider_ollama:model'] = 'Mô hình được sử dụng để tạo ra phản hồi.';
$string['privacy:metadata:aiprovider_ollama:prompttext'] = 'Người dùng đã nhập lời nhắc văn bản được sử dụng để tạo phản hồi.';
$string['settings'] = 'Cài đặt';
$string['settings_help'] = 'Điều chỉnh cài đặt bên dưới để tuỳ chỉnh cách gửi yêu cầu tới Ollama.';
$string['settings_mirostat'] = 'Máy điều hoà nhiệt độ';
$string['settings_mirostat_help'] = 'Mirostat là một thuật toán giải mã văn bản thần kinh để kiểm soát sự bối rối. 0 = bị vô hiệu hoá, 1 = Mirostat, 2 = Mirostat 2.0. (Mặc định: 0)';
$string['settings_seed'] = 'hạt giống';
$string['settings_seed_help'] = 'Đặt hạt giống số ngẫu nhiên để sử dụng cho thế hệ. Đặt giá trị này thành một số cụ thể sẽ khiến mô hình tạo ra cùng một văn bản cho cùng một lời nhắc. (Mặc định: 0)';
$string['settings_temperature'] = 'nhiệt độ';
$string['settings_temperature_help'] = 'Nhiệt độ ảnh hưởng đến việc đầu ra mang tính ngẫu nhiên và sáng tạo hơn hay dễ dự đoán hơn. Việc tăng nhiệt độ sẽ khiến mô hình trả lời sáng tạo hơn. (Mặc định: 0,8)';
$string['settings_top_k'] = 'đầu_k';
$string['settings_top_k_help'] = 'Giảm khả năng tạo ra những điều vô nghĩa. Giá trị cao hơn (ví dụ: 100) sẽ đưa ra câu trả lời đa dạng hơn, trong khi giá trị thấp hơn (ví dụ: 10) sẽ mang tính thận trọng hơn. (Mặc định: 40)';
$string['settings_top_p'] = 'đầu_p';
$string['settings_top_p_help'] = 'Hoạt động cùng với top-k. Giá trị cao hơn (ví dụ: 0,95) sẽ dẫn đến văn bản đa dạng hơn, trong khi giá trị thấp hơn (ví dụ: 0,5) sẽ tạo ra văn bản tập trung và thận trọng hơn. (Mặc định: 0,9)';
$string['username'] = 'Tên người dùng';
$string['username_help'] = 'Tên người dùng được sử dụng để xác thực cơ bản.';
