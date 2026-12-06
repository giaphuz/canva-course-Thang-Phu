<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['action:explain_text:endpoint'] = 'điểm cuối API';
$string['action:explain_text:model'] = 'Mô hình giải thích văn bản';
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
$string['apikey'] = 'Khoá API DeepSeek';
$string['apikey_help'] = 'Nhận khoá từ <a href="https://platform.deepseek.com/api_keys" target="_blank">Khoá API DeepSeek</a> của bạn.';
$string['custom_model_name'] = 'Tên mẫu tuỳ chỉnh';
$string['extraparams'] = 'Thông số bổ sung';
$string['extraparams_help'] = 'Các thông số bổ sung có thể được cấu hình ở đây. Chúng tôi hỗ trợ định dạng JSON. Ví dụ:
<pre>
{
"nhiệt độ": 0,5,
"max_tokens": 100
}
</pre>';
$string['invalidjson'] = 'Chuỗi JSON không hợp lệ';
$string['pluginname'] = 'Nhà cung cấp API DeepSeek';
$string['privacy:metadata'] = 'Plugin nhà cung cấp API DeepSeek không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['privacy:metadata:aiprovider_deepseek:externalpurpose'] = 'Thông tin này được gửi đến API DeepSeek để tạo phản hồi. Cài đặt tài khoản DeepSeek của bạn có thể thay đổi cách DeepSeek lưu trữ và lưu giữ dữ liệu này. Không có dữ liệu người dùng nào được gửi rõ ràng tới DeepSeek hoặc được lưu trữ trong Moodle LMS bằng plugin này.';
$string['privacy:metadata:aiprovider_deepseek:model'] = 'Mô hình được sử dụng để tạo ra phản hồi.';
$string['privacy:metadata:aiprovider_deepseek:prompttext'] = 'Người dùng đã nhập lời nhắc văn bản được sử dụng để tạo phản hồi.';
$string['settings'] = 'Cài đặt';
$string['settings_frequency_penalty'] = 'tần suất_hình phạt';
$string['settings_frequency_penalty_help'] = 'Số từ -2,0 đến 2,0. Các giá trị dương sẽ xử phạt các mã thông báo mới dựa trên tần suất hiện có của chúng trong văn bản cho đến nay, làm giảm khả năng mô hình lặp lại nguyên văn cùng một dòng.';
$string['settings_help'] = 'Điều chỉnh cài đặt bên dưới để tuỳ chỉnh cách gửi yêu cầu tới DeepSeek.';
$string['settings_logprobs'] = 'logprob';
$string['settings_logprobs_help'] = 'Có trả về xác suất nhật ký của mã thông báo đầu ra hay không. Nếu đúng, trả về xác suất nhật ký của từng mã thông báo đầu ra được trả về trong nội dung thông báo.';
$string['settings_logprobs_label'] = 'Kích hoạt';
$string['settings_max_tokens'] = 'max_tokens';
$string['settings_max_tokens_help'] = 'Số nguyên từ 1 đến 8192. Số lượng mã thông báo tối đa có thể được tạo khi hoàn tất trò chuyện. Tổng chiều dài của mã thông báo đầu vào và mã thông báo được tạo bị giới hạn bởi độ dài ngữ cảnh của mô hình. Nếu max_tokens không được chỉ định thì giá trị mặc định 4096 sẽ được sử dụng.';
$string['settings_presence_penalty'] = 'sự hiện diện_hình phạt';
$string['settings_presence_penalty_help'] = 'Số từ -2,0 đến 2,0. Các giá trị tích cực sẽ phạt các mã thông báo mới dựa trên việc chúng có xuất hiện trong văn bản cho đến nay hay không, làm tăng khả năng mô hình nói về các chủ đề mới.';
$string['settings_temperature'] = 'nhiệt độ';
$string['settings_temperature_help'] = 'Nên sử dụng nhiệt độ lấy mẫu nào, trong khoảng từ 0 đến 2. Các giá trị cao hơn như 0,8 sẽ làm cho đầu ra ngẫu nhiên hơn, trong khi các giá trị thấp hơn như 0,2 sẽ làm cho đầu ra tập trung và mang tính quyết định hơn. Chúng tôi thường khuyên bạn nên thay đổi cái này hoặc top_p nhưng không nên thay đổi cả hai.';
$string['settings_top_logprobs'] = 'top_logprobs';
$string['settings_top_logprobs_help'] = 'Một số nguyên từ 0 đến 20 chỉ định số lượng mã thông báo có khả năng trả về cao nhất tại mỗi vị trí mã thông báo, mỗi vị trí có xác suất nhật ký liên quan. logprobs phải được đặt thành true nếu tham số này được sử dụng.';
$string['settings_top_p'] = 'đầu_p';
$string['settings_top_p_help'] = 'Một giải pháp thay thế cho việc lấy mẫu bằng nhiệt độ, được gọi là lấy mẫu hạt nhân, trong đó mô hình xem xét kết quả của các mã thông báo có khối lượng xác suất top_p. Vì vậy, 0,1 có nghĩa là chỉ các mã thông báo có khối lượng xác suất 10% cao nhất mới được xem xét. Chúng tôi thường khuyên bạn nên thay đổi điều này hoặc nhiệt độ nhưng không nên thay đổi cả hai.';
