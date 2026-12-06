<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['categoryadded'] = 'Đã thêm danh mục.';
$string['categoryconverted'] = 'Danh mục đã được chuyển đổi thành công sang các trường tuỳ chỉnh được chia sẻ';
$string['conversionerror'] = 'Không thể chuyển đổi sang các trường tuỳ chỉnh được chia sẻ';
$string['convertcategory'] = 'Chuyển đổi sang chia sẻ';
$string['convertcategoryconfirm'] = 'Bạn có chắc chắn muốn chuyển đổi danh mục này và tất cả các trường của nó thành các trường tuỳ chỉnh được chia sẻ không? Điều này sẽ cung cấp các trường này cho tất cả các thực thể hỗ trợ trường tuỳ chỉnh, chẳng hạn như khoá học, nhóm, nhóm thuần tập, v.v. <br/><br/>Sau khi chuyển đổi, danh mục chia sẻ sẽ được bật theo mặc định nhưng có thể tắt theo cách thủ công. </br><br/>Không thể hoàn tác hành động này.';
$string['convertcategorytitle'] = 'Chuyển đổi sang các trường tuỳ chỉnh được chia sẻ?';
$string['createnewcustomfield'] = 'Thêm trường';
$string['customfield'] = 'Trường tuỳ chỉnh';
$string['customfielddata'] = 'Dữ liệu trường tuỳ chỉnh';
$string['customfields'] = 'Trường tuỳ chỉnh';
$string['deletecategory'] = 'Xoá danh mục trường tuỳ chỉnh: {$a}';
$string['deletefield'] = 'Xoá trường tuỳ chỉnh: {$a}';
$string['description_help'] = 'Mô tả được hiển thị ở dạng bên dưới trường.';
$string['editfield'] = 'Chỉnh sửa trường tuỳ chỉnh: {$a}';
$string['eventcategorycreated'] = 'Đã tạo danh mục trường tuỳ chỉnh';
$string['eventcategorydeleted'] = 'Đã xoá danh mục trường tuỳ chỉnh';
$string['eventcategoryupdated'] = 'Đã cập nhật danh mục trường tuỳ chỉnh';
$string['eventfieldcreated'] = 'Đã tạo trường tuỳ chỉnh';
$string['eventfielddeleted'] = 'Đã xoá trường tuỳ chỉnh';
$string['eventfieldupdated'] = 'Đã cập nhật trường tuỳ chỉnh';
$string['eventsharedcategoryusagedisabled'] = 'Việc sử dụng danh mục chia sẻ đã bị vô hiệu hoá';
$string['eventsharedcategoryusageenabled'] = 'Đã bật sử dụng danh mục chia sẻ';
$string['isfieldrequired_help'] = 'Trường bắt buộc là trường phải được điền giá trị trước khi gửi biểu mẫu.';
$string['nocategories'] = 'Không có trường và danh mục tuỳ chỉnh.';
$string['privacy:metadata:customfield_data'] = 'Biểu thị dữ liệu trường tuỳ chỉnh được lưu vào ngữ cảnh';
$string['privacy:metadata:customfield_data:charvalue'] = 'Giá trị dữ liệu khi nó là một ký tự';
$string['privacy:metadata:customfield_data:decvalue'] = 'Giá trị dữ liệu, khi nó là số thập phân ';
$string['privacy:metadata:customfield_data:fieldid'] = 'ID định nghĩa trường';
$string['privacy:metadata:customfield_data:intvalue'] = 'Giá trị dữ liệu, khi nó là số nguyên';
$string['privacy:metadata:customfield_data:shortcharvalue'] = 'Giá trị dữ liệu khi nó là một ký tự ngắn';
$string['privacy:metadata:customfield_data:value'] = 'Giá trị dữ liệu, khi nó là văn bản';
$string['privacy:metadata:customfield_data:valuetrust'] = 'Cờ tin cậy của giá trị khi nó là văn bản';
$string['privacy:metadata:customfield_shared'] = 'Biểu thị trường tuỳ chỉnh được chia sẻ được lưu vào ngữ cảnh';
$string['privacy:metadata:customfield_shared:area'] = 'Khu vực trường chia sẻ được liên kết với';
$string['privacy:metadata:customfield_shared:categoryid'] = 'ID của danh mục mà trường chia sẻ thuộc về';
$string['privacy:metadata:customfield_shared:component'] = 'Thành phần mà trường chia sẻ được liên kết với';
$string['privacy:metadata:customfield_shared:itemid'] = 'ID của mục mà trường chia sẻ được liên kết với';
$string['privacy:metadata:filepurpose'] = 'Tệp đính kèm với dữ liệu trường tuỳ chỉnh';
$string['sharedcategoryhelptext'] = 'Khi được bật, các trường tuỳ chỉnh trong danh mục này sẽ được sử dụng';
$string['sharedcustomfieldalreadyexists'] = 'Một hoặc nhiều tên ngắn trong danh mục này đã tồn tại dưới dạng trường tuỳ chỉnh chung. Để tiếp tục chuyển đổi, vui lòng đổi tên các trường xung đột trong danh mục này hoặc sửa đổi các trường tuỳ chỉnh được chia sẻ hiện có.';
$string['sharedcustomfields'] = 'Các trường tuỳ chỉnh được chia sẻ';
$string['specificsettings'] = 'Cài đặt cụ thể';
$string['unknownhandler'] = 'Không thể tìm thấy trình xử lý cho các trường tuỳ chỉnh cho thành phần {$a->component} và khu vực {$a->area}.';
