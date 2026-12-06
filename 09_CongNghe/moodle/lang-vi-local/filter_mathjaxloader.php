<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['additionaldelimiters_help'] = 'Bộ lọc MathJax phân tích văn bản cho các phương trình có trong các ký tự phân cách.

 Có thể thêm danh sách các ký tự phân cách được nhận dạng vào đây (ví dụ: AsciiMath sử dụng `). Dấu phân cách có thể chứa nhiều ký tự và nhiều dấu phân cách có thể được phân tách bằng dấu phẩy.';
$string['filtername'] = 'MathJax';
$string['httpsurl'] = 'URL MathJax';
$string['localinstall_help'] = 'Cấu hình MathJax mặc định sử dụng phiên bản CDN của MathJax, nhưng MathJax có thể được cài đặt cục bộ nếu được yêu cầu.

 Điều này có thể hữu ích để tiết kiệm băng thông hoặc do các hạn chế về proxy cục bộ.

 Để sử dụng bản cài đặt cục bộ của MathJax, trước tiên hãy tải xuống thư viện MathJax đầy đủ từ https://www.mathjax.org/. Sau đó cài đặt nó trên một máy chủ web. Cuối cùng, hãy cập nhật httpurl và/hoặc httpsurl cài đặt bộ lọc MathJax để trỏ đến URL MathJax.js cục bộ.';
$string['mathjaxsettings_desc'] = 'Cấu hình MathJax mặc định phải phù hợp với hầu hết người dùng, nhưng MathJax có cấu hình cao và bất kỳ tuỳ chọn cấu hình MathJax tiêu chuẩn nào cũng có thể được thêm vào đây dưới dạng JSON. Trường này phải trống hoặc chứa đối tượng JSON hợp lệ! Ví dụ: để bật AsciiMath và tính năng thu phóng, hãy đặt trường này thành:
<pre>
{
"loader": {"load": ["input/asciimath"]},
"options": {"menuOptions": {"settings": {"zoom": "DoubleClick"}}}
}
</pre>';
$string['privacy:metadata'] = 'Plugin MathJax không lưu trữ bất kỳ dữ liệu cá nhân nào.';
