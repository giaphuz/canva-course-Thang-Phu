<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['insufficientoptions'] = 'Không có đủ lựa chọn cho câu hỏi này, do đó nó không có trong bài kiểm tra này. Hãy thông báo cho giáo viên của bạn.';
$string['nosaincategory'] = 'Không có câu hỏi có câu trả lời ngắn nào trong danh mục bạn đã chọn \'{$a->catname}\'. Chọn một danh mục khác, đặt một số câu hỏi trong danh mục này.';
$string['notenoughsaincategory'] = 'Chỉ có/chỉ có {$a->nosaquestions} câu hỏi trả lời ngắn trong danh mục mà bạn đã chọn \'{$a->catname}\'. Chọn một danh mục khác, đặt thêm một số câu hỏi trong danh mục này hoặc giảm số lượng câu hỏi bạn đã chọn.';
$string['pluginname'] = 'Kết hợp câu trả lời ngắn ngẫu nhiên';
$string['pluginname_help'] = 'Từ góc độ sinh viên, đây giống như một câu hỏi phù hợp. Điểm khác biệt là danh sách tên hoặc câu (câu hỏi) để so khớp được lấy ngẫu nhiên từ các câu hỏi trả lời ngắn trong danh mục hiện tại. Phải có đủ các câu hỏi trả lời ngắn chưa được sử dụng trong danh mục, nếu không sẽ hiển thị thông báo lỗi.';
$string['pluginnameadding'] = 'Thêm câu hỏi khớp câu trả lời ngắn ngẫu nhiên';
$string['pluginnameediting'] = 'Chỉnh sửa câu hỏi khớp câu trả lời ngắn ngẫu nhiên';
$string['pluginnamesummary'] = 'Giống như câu hỏi So khớp nhưng được tạo ngẫu nhiên từ các câu hỏi có câu trả lời ngắn trong một danh mục cụ thể.';
$string['privacy:metadata'] = 'Plugin loại câu hỏi khớp câu trả lời ngắn ngẫu nhiên không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['randomsamatch'] = 'Kết hợp câu trả lời ngắn ngẫu nhiên';
$string['randomsamatchintro'] = 'Đối với mỗi câu hỏi sau đây, hãy chọn câu trả lời phù hợp từ trình đơn.';
$string['randomsamatchnumber'] = 'Số câu hỏi lựa chọn';
$string['subcats'] = 'Bao gồm các danh mục phụ';
$string['subcats_help'] = 'Nếu được chọn, các câu hỏi cũng sẽ được chọn từ các danh mục phụ.';
