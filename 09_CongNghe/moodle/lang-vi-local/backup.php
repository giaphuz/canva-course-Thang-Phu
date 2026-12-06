<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['asyncbadexecution'] = 'Thực thi bộ điều khiển sao lưu không tốt. Nó là {$a} và phải là 2.';
$string['automateddeletedays'] = 'Xoá các bản sao lưu cũ hơn';
$string['backupautoactivitiesdescription'] = 'Đặt mặc định để bao gồm các hoạt động trong bản sao lưu. Để thùng rác hoạt động, cài đặt này phải được bật.';
$string['backupfile'] = 'Tệp sao lưu';
$string['backupthenrestore'] = 'Sao lưu hoàn tất. Bắt đầu khôi phục.';
$string['config_keep_groups_and_groupings'] = 'Theo mặc định, giữ nguyên các nhóm và nhóm hiện tại.';
$string['config_overwrite_course_startdate'] = 'Theo mặc định, ghi đè ngày bắt đầu khoá học bằng ngày bắt đầu từ tệp sao lưu. Điều này yêu cầu phải kiểm tra "Ghi đè cấu hình khoá học" và người dùng hiện tại có khả năng cuộn ngày khoá học khi khôi phục (moodle/restore:rolldates)';
$string['configgeneralcompetencies'] = 'Đặt mặc định để bao gồm các năng lực trong bản sao lưu.';
$string['configgeneralcontentbankcontent'] = 'Đặt mặc định để đưa nội dung ngân hàng nội dung vào bản sao lưu.';
$string['configgeneralcustomfield'] = 'Đặt mặc định để bao gồm các trường tuỳ chỉnh trong bản sao lưu.';
$string['configgeneralpermissions'] = 'Nếu được bật, quyền vai trò sẽ được nhập. Điều này có thể ghi đè các quyền hiện có đối với người dùng đã đăng ký.';
$string['configgeneralxapistate'] = 'Đặt mặc định để đưa trạng thái của người dùng vào nội dung, chẳng hạn như hoạt động H5P trong bản sao lưu.';
$string['configlegacyfiles'] = 'Đặt mặc định để bao gồm các tệp khoá học cũ vào bản sao lưu. Các tệp khoá học kế thừa là từ các phiên bản Moodle trước 2.0.';
$string['configrestorecontentbankcontent'] = 'Đặt mặc định để khôi phục nội dung ngân hàng nội dung.';
$string['configrestorecustomfield'] = 'Đặt mặc định để khôi phục các trường tuỳ chỉnh.';
$string['configrestoregroups'] = 'Đặt mặc định cho việc khôi phục các nhóm và nhóm nếu chúng được đưa vào bản sao lưu.';
$string['configrestorepermissions'] = 'Nếu được bật, các quyền của vai trò sẽ được khôi phục. Điều này có thể ghi đè các quyền hiện có đối với người dùng đã đăng ký.';
$string['configrestorexapistate'] = 'Đặt mặc định để khôi phục trạng thái của người dùng trong nội dung như hoạt động H5P.';
$string['copyfieldnotfound'] = 'Không tìm thấy dữ liệu trường bắt buộc cho (các) trường: {$a}';
$string['copyformfail'] = 'AJAX gửi biểu mẫu sao chép khoá học không thành công.';
$string['copyop'] = 'Hoạt động hiện tại';
$string['defaultbackupfilenameactivity'] = 'Tên tệp mặc định sao lưu hoạt động';
$string['defaultbackupfilenameactivity_desc'] = 'Ngữ cảnh bổ sung để sao lưu hoạt động:
<ul>
<li><code>activity.name</code> - chuỗi - tên hoạt động</li>
<li><code>activity.modname</code> - số nguyên - tên mô-đun</li>
</ul>
';
$string['defaultbackupfilenamecourse'] = 'Tên tệp mặc định sao lưu khoá học';
$string['defaultbackupfilenamecourse_desc'] = 'Ngữ cảnh bổ sung cho bản sao lưu khoá học:
<ul>
<li><code>course.shortname</code> - chuỗi - tên ngắn khoá học</li>
<li><code>course.fullname</code> - chuỗi - tên đầy đủ khoá học</li>
<li><code>course.startdate</code> - chuỗi - ngày bắt đầu khoá học ở định dạng được chỉ định bởi <code>backupnameformat</code> chuỗi lang</li>
<li><code>course.endddate</code> - chuỗi - ngày kết thúc khoá học ở định dạng được chỉ định bởi <code>backupnameformat</code> chuỗi lang</li>
</ul>
';
$string['defaultbackupfilenamesection'] = 'Phần sao lưu tên file mặc định';
$string['defaultbackupfilenamesection_desc'] = 'Ngữ cảnh bổ sung cho bản sao lưu phần:
<ul>
<li><code>section.name</code> - chuỗi - tên phần</li>
<li><code>section.section</code> - số nguyên - số phần</li>
</ul>
';
$string['defaultbackupfilenamesettings'] = 'Tên tập tin sao lưu mặc định';
$string['defaultbackupfilenamesettings_help'] = 'Các mẫu ria mép được đánh giá để cung cấp tên tệp mặc định cho bản sao lưu.
Mỗi mẫu sao lưu đều có sẵn ngữ cảnh sau:
<ul>
<li><code>format</code> - chuỗi - định dạng sao lưu, thường là moodle2</li>
<li><code>type</code> - chuỗi - một trong khoá học, phần hoặc hoạt động</li>
<li><code>id</code> - số nguyên - ID cơ sở dữ liệu của mục</li>
<li><code>useidonly</code> - bool - nếu bản sao lưu được tạo mà không có <code>backup_shortname</code> đã bật cấu hình</li>
<li><code>date</code> - chuỗi - ngày ở định dạng được chỉ định bởi <code>backupnameformat</code> chuỗi lang</li>
<li><code>users</code> - bool - nếu bao gồm dữ liệu người dùng</li>
<li><code>ẩn danh</code> - bool - nếu dữ liệu người dùng được ẩn danh</li>
<li><code>files</code> - bool - nếu bao gồm các tệp</li>
</ul>
Ngoài mỗi giá trị giữ chỗ được chỉ định, bạn cũng có thể sử dụng trình trợ giúp {{#str}} để thêm chuỗi lang. Phần mở rộng .mbz luôn được thêm vào. Tên tệp được cắt ngắn còn 251 ký tự.';
$string['enableasyncbackup_help'] = 'Nếu được bật, các hoạt động sao lưu và khôi phục sẽ được thực hiện không đồng bộ. Điều này mang lại trải nghiệm người dùng tốt hơn cho phép người dùng thực hiện các thao tác khác trong khi quá trình sao lưu hoặc khôi phục đang diễn ra. Điều này không ảnh hưởng tới hoạt động xuất nhập khẩu.';
$string['error_delegate_section_not_found'] = 'Thiếu mô-đun khoá học biểu mẫu phần đại biểu (ID {$a}). Phần này sẽ không được sao lưu.';
$string['extractingbackupfileto'] = 'Đang giải nén file sao lưu vào: {$a}';
$string['generalcontentbankcontent'] = 'Bao gồm nội dung ngân hàng nội dung';
$string['generalcustomfield'] = 'Bao gồm các trường tuỳ chỉnh';
$string['generallegacyfiles'] = 'Bao gồm các tệp khoá học cũ';
$string['generalpermissions'] = 'Bao gồm ghi đè quyền';
$string['generalxapistate'] = 'Đưa trạng thái của người dùng vào nội dung, chẳng hạn như hoạt động H5P';
$string['importfromccmidtocourse'] = 'Nhập từ cmid:{$a->srccmid} vào khoá học:{$a->dstcourseid}';
$string['importfromcoursetocourse'] = 'Nhập từ khoá học:{$a->srccourseid} vào khoá học:{$a->dstcourseid}';
$string['importgeneralduplicateadminallowed'] = 'Cho phép giải quyết xung đột của quản trị viên';
$string['includeuserinfo_instance'] = 'Bao gồm {$a} dữ liệu người dùng';
$string['keptroles'] = 'Bao gồm đăng ký vai trò';
$string['managefiles_activity'] = 'Quản lý sao lưu hoạt động';
$string['managefiles_automated'] = 'Quản lý sao lưu tự động';
$string['managefiles_backup'] = 'Quản lý bản sao lưu riêng tư';
$string['managefiles_course'] = 'Quản lý sao lưu khoá học';
$string['mergerestoredefaults'] = 'Khôi phục mặc định khi sáp nhập vào khoá học khác';
$string['pendingasyncdetail'] = 'Sao lưu không đồng bộ chỉ cho phép người dùng có một bản sao lưu đang chờ xử lý cho một tài nguyên tại một thời điểm. <br/> Không thể xếp hàng đợi nhiều bản sao lưu không đồng bộ của cùng một tài nguyên vì điều này có thể dẫn đến nhiều bản sao lưu có cùng nội dung.';
$string['pendingasyncerror'] = 'Đang chờ sao lưu cho tài nguyên này';
$string['privacy:metadata:backup:detailsofarchive'] = 'Kho lưu trữ này có thể chứa nhiều dữ liệu người dùng khác nhau liên quan đến một khoá học, chẳng hạn như điểm số, số lượt đăng ký của người dùng và dữ liệu hoạt động.';
$string['privacy:metadata:backup:externalpurpose'] = 'Mục đích của kho lưu trữ này là lưu trữ thông tin liên quan đến khoá học, thông tin này có thể được khôi phục trong tương lai.';
$string['privacy:metadata:backup_controllers'] = 'Danh sách các hoạt động sao lưu';
$string['privacy:metadata:backup_controllers:operation'] = 'Hoạt động đã được thực hiện, ví dụ. khôi phục.';
$string['privacy:metadata:backup_controllers:type'] = 'Loại mục đang được vận hành, ví dụ. hoạt động.';
$string['replacerestoredefaults'] = 'Khôi phục mặc định khi khôi phục vào khoá học khác xoá nội dung';
$string['restoredcourseid'] = 'ID khoá học đã được khôi phục: {$a}';
$string['restorenofilesbackuparea'] = 'Chưa có tập tin sao lưu nào.';
$string['restorenofilesbackuparea_activity'] = 'Chưa có tập tin sao lưu nào cho hoạt động này.';
$string['restorenofilesbackuparea_automated'] = 'Chưa có tập tin sao lưu tự động nào.';
$string['restorenofilesbackuparea_backup'] = 'Bạn chưa có tập tin sao lưu riêng tư nào.';
$string['restorenofilesbackuparea_course'] = 'Chưa có tập tin sao lưu nào cho khoá học này.';
$string['rootsettingcompetencies'] = 'Bao gồm năng lực';
$string['rootsettingcontentbankcontent'] = 'Bao gồm nội dung ngân hàng nội dung';
$string['rootsettingcustomfield'] = 'Bao gồm các trường tuỳ chỉnh';
$string['rootsettingenrolments'] = 'Bao gồm các phương thức tuyển sinh';
$string['rootsettingenrolments_never'] = 'Không, khôi phục người dùng dưới dạng đăng ký thủ công';
$string['rootsettinglegacyfiles'] = 'Bao gồm các tệp khoá học cũ';
$string['rootsettingpermissions'] = 'Bao gồm ghi đè quyền';
$string['rootsettingxapistate'] = 'Đưa trạng thái của người dùng vào nội dung, chẳng hạn như hoạt động H5P';
$string['section_prefix'] = 'Phần {$a}: ';
$string['subsectioncontent'] = 'Nội dung tiểu mục';
$string['undefinedrolemapping'] = 'Ánh xạ vai trò không được xác định cho nguyên mẫu \'{$a}\'.';
$string['userdata_help'] = 'Nếu được bật, dữ liệu như bài đăng trên diễn đàn, bài tập gửi, v.v. sẽ được sao chép vào khoá học mới cho bất kỳ người dùng nào có vai trò được chọn trong \'Bao gồm đăng ký vai trò\'.';
