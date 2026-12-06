<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['activitytypes'] = 'Các loại hoạt động';
$string['automaticallypopulated'] = 'Tự động điền';
$string['crontaskname'] = 'Điền vào các trường tuỳ chỉnh số tự động';
$string['decimalplaces'] = 'số thập phân';
$string['defaultvalueconfigerror'] = 'Giá trị mặc định phải nằm trong khoảng tối thiểu và tối đa';
$string['display'] = 'Mẫu hiển thị';
$string['display_help'] = 'Cách hiển thị giá trị của trường. Sử dụng các phần giữ chỗ sau:

 * **{value}** - giá trị hiển thị ở định dạng chung (thả nổi với số thập phân được định cấu hình trong trường)
* **$ {value}** - giá tính bằng đô la
* **{value} giờ** - thời lượng tính bằng giờ';
$string['displayvalueconfigerror'] = 'Trình giữ chỗ không hợp lệ';
$string['displaywhenzero'] = 'Hiển thị khi bằng không';
$string['displaywhenzero_help'] = 'Cách hiển thị giá trị trường khi giá trị là "0". Ví dụ: trong trường hợp giá, bạn có thể hiển thị từ "Miễn phí" nhưng trong trường hợp thời lượng, bạn có thể muốn để trống vì điều đó có nghĩa là thời lượng không được ước tính.

 Để trống nếu bạn không muốn hiển thị bất cứ điều gì khi giá trị được đặt thành "0".';
$string['fieldtype'] = 'Loại trường';
$string['fieldtype_help'] = 'Chọn loại trường số sẽ được đặt. Một số tuỳ chọn yêu cầu nhập thủ công vào trang cài đặt khoá học, trong khi các tuỳ chọn khác sẽ tự động điền các giá trị, chẳng hạn như số lượng hoạt động được chỉ định trong một khoá học.';
$string['genericfield'] = 'Trường chung cho mọi dữ liệu số';
$string['headerdisplaysettings'] = 'Định dạng hiển thị';
$string['invalidprovider'] = 'Nhà cung cấp không chính xác';
$string['manualinput'] = 'Nhập thủ công';
$string['maximumvalue'] = 'Giá trị tối đa';
$string['maximumvalueerror'] = 'Giá trị phải nhỏ hơn hoặc bằng {$a}';
$string['minimumvalue'] = 'Giá trị tối thiểu';
$string['minimumvalueconfigerror'] = 'Giá trị tối thiểu phải nhỏ hơn giá trị tối đa';
$string['minimumvalueerror'] = 'Giá trị phải lớn hơn hoặc bằng {$a}';
$string['missingrequired'] = 'Thiếu ID phiên bản hoặc ID trường';
$string['nofactivities'] = 'Số hoạt động trong khoá học';
$string['pluginname'] = 'Số';
$string['privacy:metadata'] = 'Plugin trường tuỳ chỉnh số không lưu trữ bất kỳ dữ liệu cá nhân nào';
$string['specificsettings'] = 'Cài đặt trường số';
