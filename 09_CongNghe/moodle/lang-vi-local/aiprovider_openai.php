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
$string['action:generate_image:model_desc'] = 'Mô hình được sử dụng để tạo hình ảnh từ lời nhắc của người dùng.';
$string['action:generate_image:model_help'] = 'Mô hình được sử dụng để tạo hình ảnh từ lời nhắc của người dùng.';
$string['action:generate_text:endpoint'] = 'điểm cuối API';
$string['action:generate_text:model'] = 'mô hình AI';
$string['action:generate_text:model_desc'] = 'Mô hình được sử dụng để tạo phản hồi văn bản.';
$string['action:generate_text:model_help'] = 'Mô hình được sử dụng để tạo phản hồi văn bản.';
$string['action:generate_text:systeminstruction'] = 'Hướng dẫn hệ thống';
$string['action:generate_text:systeminstruction_desc'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
$string['action:generate_text:systeminstruction_help'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
$string['action:summarise_text:endpoint'] = 'điểm cuối API';
$string['action:summarise_text:model'] = 'mô hình AI';
$string['action:summarise_text:model_desc'] = 'Mô hình được sử dụng để tóm tắt văn bản được cung cấp.';
$string['action:summarise_text:model_help'] = 'Mô hình được sử dụng để tóm tắt văn bản được cung cấp.';
$string['action:summarise_text:systeminstruction'] = 'Hướng dẫn hệ thống';
$string['action:summarise_text:systeminstruction_desc'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
$string['action:summarise_text:systeminstruction_help'] = 'Hướng dẫn này được gửi đến mô hình AI cùng với lời nhắc của người dùng. Việc chỉnh sửa hướng dẫn này không được khuyến khích trừ khi thực sự cần thiết.';
$string['apikey'] = 'Khoá API OpenAI';
$string['apikey_desc'] = 'Nhận khoá từ <a href="https://platform.openai.com/account/api-keys">Khoá API nền tảng OpenAI</a>.';
$string['apikey_help'] = 'Nhận khoá từ <a href="https://platform.openai.com/account/api-keys" target="_blank">Khoá API OpenAI</a> của bạn.';
$string['custom_model_name'] = 'Tên mẫu tuỳ chỉnh';
$string['enableglobalratelimit'] = 'Đặt giới hạn tốc độ trên toàn trang web';
$string['enableglobalratelimit_desc'] = 'Giới hạn số lượng yêu cầu mà nhà cung cấp API OpenAI có thể nhận được trên toàn bộ trang web mỗi giờ.';
$string['enableuserratelimit'] = 'Đặt giới hạn tỷ lệ người dùng';
$string['enableuserratelimit_desc'] = 'Giới hạn số lượng yêu cầu mà mỗi người dùng có thể thực hiện với nhà cung cấp API OpenAI mỗi giờ.';
$string['extraparams'] = 'Thông số bổ sung';
$string['extraparams_help'] = 'Các thông số bổ sung có thể được cấu hình ở đây. Chúng tôi hỗ trợ định dạng JSON. Ví dụ:
<pre>
{
"nhiệt độ": 0,5,
"max_completion_tokens": 100
}
</pre>';
$string['globalratelimit'] = 'Số lượng yêu cầu trên toàn trang web tối đa';
$string['globalratelimit_desc'] = 'Số lượng yêu cầu trên toàn trang web được phép mỗi giờ.';
$string['invalidjson'] = 'Chuỗi JSON không hợp lệ';
$string['orgid'] = 'ID tổ chức OpenAI';
$string['orgid_desc'] = 'Nhận ID tổ chức OpenAI từ <a href="https://platform.openai.com/account/org-settings">tài khoản Nền tảng OpenAI</a> của bạn.';
$string['orgid_help'] = 'Nhận ID tổ chức OpenAI từ <a href="https://platform.openai.com/account/org-settings" target="_blank">Tài khoản OpenAI</a> của bạn.';
$string['pluginname'] = 'Nhà cung cấp API OpenAI';
$string['privacy:metadata'] = 'Plugin nhà cung cấp API OpenAI không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['privacy:metadata:aiprovider_openai:externalpurpose'] = 'Thông tin này được gửi đến API OpenAI để tạo phản hồi. Cài đặt tài khoản OpenAI của bạn có thể thay đổi cách OpenAI lưu trữ và lưu giữ dữ liệu này. Không có dữ liệu người dùng nào được gửi rõ ràng tới OpenAI hoặc được lưu trữ trong Moodle LMS bằng plugin này.';
$string['privacy:metadata:aiprovider_openai:model'] = 'Mô hình được sử dụng để tạo ra phản hồi.';
$string['privacy:metadata:aiprovider_openai:numberimages'] = 'Khi tạo hình ảnh số lượng hình ảnh được sử dụng trong phản hồi.';
$string['privacy:metadata:aiprovider_openai:prompttext'] = 'Người dùng đã nhập lời nhắc văn bản được sử dụng để tạo phản hồi.';
$string['privacy:metadata:aiprovider_openai:responseformat'] = 'Định dạng của phản hồi. Khi tạo hình ảnh.';
$string['settings'] = 'Cài đặt';
$string['settings_frequency_penalty'] = 'tần suất_hình phạt';
$string['settings_frequency_penalty_help'] = 'Hình phạt tần số điều chỉnh tần suất lặp lại các từ. Hình phạt càng cao thì văn bản được tạo ra càng ít lặp lại.';
$string['settings_help'] = 'Điều chỉnh các cài đặt bên dưới để tuỳ chỉnh cách gửi yêu cầu tới OpenAI.';
$string['settings_max_completion_tokens'] = 'max_completion_tokens';
$string['settings_max_completion_tokens_help'] = 'Số lượng mã thông báo tối đa được sử dụng trong văn bản được tạo.';
$string['settings_max_tokens'] = 'max_tokens';
$string['settings_max_tokens_help'] = 'Số lượng mã thông báo tối đa được sử dụng trong văn bản được tạo.';
$string['settings_presence_penalty'] = 'sự hiện diện_hình phạt';
$string['settings_presence_penalty_help'] = 'Hình phạt hiện diện khuyến khích mô hình sử dụng các từ mới bằng cách tăng khả năng chọn những từ mà nó chưa từng sử dụng trước đây. Giá trị cao hơn làm cho văn bản được tạo đa dạng hơn, trong khi giá trị thấp hơn cho phép lặp lại nhiều hơn.';
$string['settings_top_p'] = 'đầu_p';
$string['settings_top_p_help'] = 'top_p (lấy mẫu hạt nhân) xác định số lượng từ có thể xem xét. Giá trị cao (ví dụ: 0,9) có nghĩa là mô hình xem xét nhiều từ hơn, điều này làm cho văn bản được tạo ra đa dạng hơn.';
$string['userratelimit'] = 'Số lượng yêu cầu tối đa cho mỗi người dùng';
$string['userratelimit_desc'] = 'Số lượng yêu cầu được phép mỗi giờ, mỗi người dùng.';
