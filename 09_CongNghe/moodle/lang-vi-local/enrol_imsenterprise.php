<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['allowunenrol'] = 'Cho phép dữ liệu IMS huỷ đăng ký học sinh và giáo viên';
$string['categoryseparator'] = 'Ký tự phân cách danh mục';
$string['categoryseparator_desc'] = 'Bắt buộc khi \'Cho phép số ID danh mục\' được bật. Ký tự để phân tách tên danh mục và số ID.';
$string['createnewcategories_desc'] = 'Nếu phần tử &lt;org&gt;&lt;orgunit&gt; có trong dữ liệu đến của khoá học, nội dung của nó sẽ được sử dụng để chỉ định danh mục nếu khoá học được tạo từ đầu. Plugin sẽ KHÔNG phân loại lại các khoá học hiện có.

 Nếu không có danh mục nào có tên mong muốn thì một danh mục ẩn sẽ được tạo.';
$string['createnewcourses_desc'] = 'Nếu được bật, plugin đăng ký IMS Enterprise có thể tạo các khoá học mới cho bất kỳ khoá học nào nó tìm thấy trong dữ liệu IMS nhưng không có trong cơ sở dữ liệu của Moodle. Mọi khoá học mới tạo ban đầu đều bị ẩn.';
$string['createnewusers_desc'] = 'Dữ liệu đăng ký IMS Enterprise thường mô tả một nhóm người dùng. Nếu được bật, tài khoản có thể được tạo cho bất kỳ người dùng nào không có trong cơ sở dữ liệu Moodle.

 Người dùng được tìm kiếm đầu tiên theo số ID của họ, sau đó theo tên người dùng Moodle của họ. Mật khẩu không được nhập bởi plugin IMS Enterprise. Nên sử dụng plugin xác thực để xác thực người dùng.';
$string['deleteusers_desc'] = 'Nếu được bật, dữ liệu đăng ký IMS Enterprise có thể chỉ định việc xoá tài khoản người dùng (nếu cờ "recstatus" được đặt thành 3, biểu thị việc xoá tài khoản). Theo tiêu chuẩn trong Moodle, bản ghi người dùng không thực sự bị xoá khỏi cơ sở dữ liệu của Moodle, nhưng một lá cờ được đặt để đánh dấu tài khoản là đã xoá.';
$string['disableenrolmentandremoveallroles'] = 'Đình chỉ đăng ký và xoá vai trò';
$string['disableenrolonly'] = 'Chỉ tạm dừng đăng ký';
$string['doitnow'] = 'thực hiện nhập IMS Enterprise ngay bây giờ';
$string['filelockedmail'] = 'Không thể xoá tệp văn bản bạn đang sử dụng để đăng ký dựa trên tệp IMS ({$a}) bằng quy trình cron.  Điều này thường có nghĩa là các quyền trên đó không đúng.  Vui lòng sửa các quyền để Moodle có thể xoá tệp, nếu không nó có thể được xử lý nhiều lần.';
$string['fixcasepersonalnames'] = 'Đổi tên cá nhân thành Title Case';
$string['fixcaseusernames'] = 'Thay đổi tên người dùng thành chữ thường';
$string['imsenterprise:config'] = 'Định cấu hình phiên bản đăng ký IMS Enterprise';
$string['imsrolesdescription'] = 'Đặc tả IMS Enterprise bao gồm 8 loại vai trò riêng biệt. Hãy chọn cách bạn muốn chúng được gán trong Moodle, bao gồm cả việc có nên bỏ qua chúng hay không.';
$string['logtolocation'] = 'Vị trí đầu ra của tệp nhật ký (để trống nếu không ghi nhật ký)';
$string['messageprovider:imsenterprise_enrolment'] = 'Tin nhắn đăng ký IMS Enterprise';
$string['noaction'] = 'Không có hành động';
$string['pluginname_desc'] = 'Phương pháp này sẽ liên tục kiểm tra và xử lý tệp văn bản có định dạng đặc biệt ở vị trí bạn chỉ định.  Tệp phải tuân theo các đặc tả IMS Enterprise chứa các phần tử XML cá nhân, nhóm và thành viên.';
$string['privacy:metadata'] = 'Plugin đăng ký tệp IMS Enterprise không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['removeenrolmentandallroles'] = 'Xoá đăng ký và vai trò';
$string['restricttarget_desc'] = 'Tệp dữ liệu IMS Enterprise có thể dành cho nhiều "mục tiêu" - các LMS khác nhau hoặc các hệ thống khác nhau trong trường học/đại học. Có thể chỉ định trong tệp Doanh nghiệp rằng dữ liệu dành cho một hoặc nhiều hệ thống đích được đặt tên bằng cách đặt tên chúng trong các thẻ <target> có trong thẻ <properties>.

 Nói chung bạn không cần lo lắng về vấn đề này. Để trống cài đặt và Moodle sẽ luôn xử lý tệp dữ liệu, bất kể mục tiêu có được chỉ định hay không. Nếu không, hãy điền tên chính xác sẽ xuất ra bên trong thẻ <target>.';
$string['settingsummarydescription'] = 'Là trường tuỳ chọn, hãy chọn \'Để trống\' nếu bạn không muốn chỉ định tóm tắt khoá học';
$string['sourcedidfallback'] = 'Sử dụng \'sourcedid\' cho userid của người dùng nếu không tìm thấy trường \'userid\'';
$string['sourcedidfallback_desc'] = 'Trong dữ liệu IMS, trường <sourcedid> biểu thị mã ID cố định của một người được sử dụng trong hệ thống nguồn. Trường <userid> là một trường riêng biệt phải chứa mã ID được người dùng sử dụng khi đăng nhập. Trong nhiều trường hợp, hai mã này có thể giống nhau - nhưng không phải lúc nào cũng vậy.

 Một số hệ thống thông tin học sinh không xuất ra trường <userid>. Nếu đúng như vậy, bạn nên bật cài đặt này để cho phép sử dụng <sourcedid> làm ID người dùng Moodle. Nếu không, hãy tắt cài đặt này.';
$string['truncatecoursecodes'] = 'Cắt bớt mã khoá học theo độ dài này';
$string['truncatecoursecodes_desc'] = 'Trong một số trường hợp, bạn có thể có mã khoá học mà bạn muốn cắt bớt theo độ dài xác định trước khi xử lý. Nếu vậy, hãy nhập số ký tự vào ô này. Nếu không, hãy để trống ô này và sẽ không xảy ra hiện tượng cắt bớt.';
$string['unenrolaction'] = 'Hành động huỷ đăng ký';
$string['unenrolaction_desc'] = 'Hành động cần thực hiện khi người dùng huỷ đăng ký khoá học (chỉ áp dụng khi bật cài đặt huỷ đăng ký ở trên).';
$string['updatecourses_desc'] = 'Nếu được bật, plugin đăng ký IMS Enterprise có thể cập nhật tên đầy đủ và tên ngắn của khoá học (nếu cờ "recstatus" được đặt thành 2, biểu thị một bản cập nhật).';
$string['updateusers_desc'] = 'Nếu được bật, dữ liệu đăng ký IMS Enterprise có thể chỉ định các thay đổi đối với tài khoản người dùng (nếu cờ "recstatus" được đặt thành 2, biểu thị một bản cập nhật).';
$string['usecapitafix_desc'] = 'Hệ thống dữ liệu sinh viên do Capita sản xuất được phát hiện có một lỗi nhỏ trong đầu ra XML của nó. Nếu bạn đang sử dụng Capita, bạn nên bật cài đặt này - nếu không hãy bỏ chọn cài đặt này.';
$string['zeroisnotruncation'] = '0 biểu thị không cắt ngắn';
