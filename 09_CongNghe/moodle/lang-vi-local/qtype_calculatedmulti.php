<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['answeroptions'] = 'Tuỳ chọn lựa chọn';
$string['answeroptions_help'] = 'Công thức lựa chọn được đề xuất là ...<strong>{={x}+..}</strong>...';
$string['pluginname'] = 'nhiều lựa chọn được tính toán';
$string['pluginname_help'] = 'Các câu hỏi trắc nghiệm được tính toán giống như các câu hỏi trắc nghiệm mà trong các thành phần lựa chọn của chúng có thể bao gồm các kết quả công thức số bằng cách sử dụng các ký tự đại diện trong dấu ngoặc nhọn được thay thế bằng các giá trị riêng lẻ khi thực hiện bài kiểm tra. Ví dụ: nếu câu hỏi "Diện tích hình chữ nhật có chiều dài {l} và chiều rộng {w} là bao nhiêu?" một trong các lựa chọn là {={l}*{w}} (trong đó * biểu thị phép nhân). ';
$string['pluginnameadding'] = 'Thêm câu hỏi trắc nghiệm được tính toán';
$string['pluginnameediting'] = 'Chỉnh sửa câu hỏi trắc nghiệm được tính toán';
$string['pluginnamesummary'] = 'Các câu hỏi trắc nghiệm được tính toán giống như các câu hỏi trắc nghiệm có các yếu tố lựa chọn có thể bao gồm kết quả công thức từ các giá trị số được chọn ngẫu nhiên từ một bộ khi thực hiện bài kiểm tra.';
$string['privacy:metadata'] = 'Plugin loại câu hỏi trắc nghiệm được tính toán không lưu trữ bất kỳ dữ liệu cá nhân nào.';
