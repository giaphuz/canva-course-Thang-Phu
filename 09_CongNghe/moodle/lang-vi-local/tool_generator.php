<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['additionalmodules'] = 'Hoạt động bổ sung';
$string['additionalmodules_help'] = 'Chọn thêm các hoạt động triển khai hàm Course_backend_generator_create_activity để đưa vào khoá học kiểm tra.';
$string['bigfile'] = 'Tệp lớn {$a}';
$string['courseexplanation'] = 'Công cụ này tạo ra các khoá học kiểm tra tiêu chuẩn bao gồm nhiều phần, hoạt động và tệp 
.

 Điều này nhằm mục đích cung cấp thước đo tiêu chuẩn để kiểm tra độ tin cậy
và hiệu suất của các thành phần hệ thống khác nhau (chẳng hạn như sao lưu và khôi phục).

 Thử nghiệm này rất quan trọng vì trước đây đã có nhiều trường hợp,
phải đối mặt với các trường hợp sử dụng trong đời thực (ví dụ: một khoá học có 1.000 hoạt động), hệ thống
không hoạt động.

 Các khoá học được tạo bằng tính năng này có thể chiếm một lượng lớn cơ sở dữ liệu và không gian hệ thống tệp
(hàng chục gigabyte). Bạn sẽ cần phải xoá các khoá học
(và đợi nhiều lần dọn dẹp khác nhau) để giải phóng lại dung lượng này.

 **Không sử dụng tính năng này trên hệ thống trực tiếp**. Chỉ sử dụng trên máy chủ của nhà phát triển.
(Để tránh vô tình sử dụng, tính năng này bị tắt trừ khi bạn cũng đã chọn cấp độ gỡ lỗi
NHÀ PHÁT TRIỂN.)';
$string['coursesize_0'] = 'XS (~10KB; tạo trong ~1 giây)';
$string['coursesize_1'] = 'S (~10MB; tạo trong ~30 giây)';
$string['coursesize_2'] = 'M (~100 MB; tạo trong ~2 phút)';
$string['coursesize_3'] = 'L (~1GB; tạo trong ~30 phút)';
$string['coursesize_4'] = 'XL (~10GB; tạo trong ~2 giờ)';
$string['coursesize_5'] = 'XXL (~20GB; tạo trong ~4 giờ)';
$string['coursewithoutusers'] = 'Khoá học đã chọn không có người dùng';
$string['createcourse'] = 'Tạo khoá học';
$string['createtestplan'] = 'Tạo kế hoạch kiểm tra';
$string['creating'] = 'Tạo khoá học';
$string['done'] = 'xong ({$a}s)';
$string['downloadtestplan'] = 'Tải kế hoạch kiểm tra';
$string['downloadusersfile'] = 'Tải xuống tập tin người dùng';
$string['error_nocourses'] = 'Không có khoá học nào để tạo kế hoạch kiểm tra';
$string['error_noforumdiscussions'] = 'Khoá học đã chọn không chứa các cuộc thảo luận trên diễn đàn';
$string['error_noforuminstances'] = 'Khoá học đã chọn không chứa các phiên bản mô-đun diễn đàn';
$string['error_noforumreplies'] = 'Khoá học đã chọn không chứa câu trả lời của diễn đàn';
$string['error_nonexistingcourse'] = 'Khoá học được chỉ định không tồn tại';
$string['error_nopageinstances'] = 'Khoá học đã chọn không chứa các phiên bản mô-đun trang';
$string['error_notdebugging'] = 'Không khả dụng trên máy chủ này vì tính năng gỡ lỗi chưa được đặt thành PHÁT TRIỂN';
$string['error_nouserspassword'] = 'Bạn cần đặt $CFG->tool_generator_users_password trong config.php để tạo kế hoạch kiểm tra';
$string['execute'] = 'Thực hiện';
$string['execute_cleanup'] = 'Tình huống dọn dẹp';
$string['execute_scenarios'] = 'Kịch bản thử nghiệm';
$string['fullname'] = 'Khoá kiểm tra: {$a->size}';
$string['maketestplan'] = 'Lập kế hoạch kiểm tra JMeter';
$string['notenoughusers'] = 'Khoá học đã chọn không có đủ người dùng';
$string['pluginname'] = 'Trình tạo dữ liệu phát triển';
$string['privacy:metadata'] = 'Plugin tạo dữ liệu phát triển không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['progress_checkaccounts'] = 'Kiểm tra tài khoản người dùng ({$a})';
$string['progress_coursecompleted'] = 'Khoá học đã hoàn thành ({$a}s)';
$string['progress_createaccounts'] = 'Tạo tài khoản người dùng ({$a->from} - {$a->to})';
$string['progress_createassignments'] = 'Tạo bài tập ({$a})';
$string['progress_createbigfiles'] = 'Tạo tập tin lớn ({$a})';
$string['progress_createcourse'] = 'Đang tạo khoá học {$a}';
$string['progress_createforum'] = 'Tạo diễn đàn ({$a} bài viết)';
$string['progress_createpages'] = 'Tạo trang ({$a})';
$string['progress_createsmallfiles'] = 'Tạo các tệp nhỏ ({$a})';
$string['progress_createusers'] = 'Tạo tài khoản người dùng ({$a})';
$string['progress_enrol'] = 'Ghi danh người dùng vào khoá học ({$a})';
$string['progress_sitecompleted'] = 'Trang web đã hoàn thành ({$a}s)';
$string['shortsize_0'] = 'XS';
$string['shortsize_1'] = 'S';
$string['shortsize_2'] = 'M';
$string['shortsize_3'] = 'L';
$string['shortsize_4'] = 'XL';
$string['shortsize_5'] = 'XXL';
$string['sitesize_0'] = 'XS (~10MB; 3 khoá học, được tạo trong ~30 giây)';
$string['sitesize_1'] = 'S (~50 MB; 8 khoá học, được tạo trong ~2 phút)';
$string['sitesize_2'] = 'M (~200MB; 73 khoá học, được tạo trong ~10 phút)';
$string['sitesize_3'] = 'L (~1\'5GB; 277 khoá học, được tạo trong ~1\'5 giờ)';
$string['sitesize_4'] = 'XL (~10GB; 1065 khoá học, được tạo trong ~5 giờ)';
$string['sitesize_5'] = 'XXL (~20GB; 4177 khoá học, được tạo trong ~10 giờ)';
$string['size'] = 'Tất nhiên là kích thước';
$string['smallfiles'] = 'Tệp nhỏ';
$string['step_example'] = 'Ví dụ bước:';
$string['targetcourse'] = 'Khoá học mục tiêu thử nghiệm';
$string['testplansize_0'] = 'XS ({$a->users} người dùng, {$a->loops} vòng lặp và {$a->rampup} thời gian tăng tốc)';
$string['testplansize_1'] = 'S ({$a->users} người dùng, {$a->loops} vòng lặp và {$a->rampup} thời gian tăng tốc)';
$string['testplansize_2'] = 'M ({$a->users} người dùng, {$a->loops} vòng lặp và {$a->rampup} thời gian tăng tốc)';
$string['testplansize_3'] = 'L ({$a->users} người dùng, {$a->loops} vòng lặp và {$a->rampup} thời gian tăng tốc)';
$string['testplansize_4'] = 'XL ({$a->users} người dùng, {$a->loops} vòng lặp và {$a->rampup} thời gian tăng tốc)';
$string['testplansize_5'] = 'XXL ({$a->users} người dùng, {$a->loops} vòng lặp và {$a->rampup} thời gian tăng tốc)';
$string['testscenario'] = 'Tạo kịch bản thử nghiệm';
$string['testscenario_description'] = 'Việc tạo kịch bản thử nghiệm sử dụng cú pháp tệp tính năng giới hạn để tạo tất cả các yếu tố cần thiết để chạy thử nghiệm thủ công.';
$string['testscenario_errorparsing'] = 'Lỗi phân tích cú pháp tệp tính năng: {$a}';
$string['testscenario_file'] = 'tập tin tính năng';
$string['testscenario_filedesc'] = 'Các tệp tính năng tải lên chỉ có thể chứa các kịch bản có các bước core_data_generator hoặc một số bước cụ thể không yêu cầu selen. Tất cả các kịch bản sẽ được thực thi cùng một lúc ngoại trừ các kịch bản có thẻ @cleanup.';
$string['testscenario_filedesc_cleanup'] = 'Các kịch bản có thẻ @cleanup sẽ chỉ được thực thi nếu cài đặt "Thực thi"
được đặt thành "Dọn dẹp". Để thực hiện việc dọn dẹp thông qua Giao diện dòng lệnh (CLI), hãy sử dụng tuỳ chọn --cleanup.';
$string['testscenario_filedesc_list'] = 'Đây là danh sách các bước có thể được sử dụng trong tệp tính năng kịch bản thử nghiệm:';
$string['testscenario_invalidfile'] = 'Định dạng tệp không hợp lệ hoặc chứa các bước không hợp lệ.';
$string['testscenario_invalidstep'] = 'Bước không xác định. Tạo kịch bản thử nghiệm chỉ chấp nhận các bước của trình tạo.';
$string['testscenario_nosteps'] = 'Không có bước nào để thực thi trong tệp.';
$string['testscenario_notready'] = 'Thư viện Composer và Behat chưa được cài đặt.<br><br>Thực hiện lệnh này để kích hoạt công cụ này: <strong>php admin/tool/generator/cli/runtestscenario.php</strong>';
$string['testscenario_outline'] = 'Phác thảo kịch bản không được hỗ trợ.';
$string['testscenario_scenarionosteps'] = 'Kịch bản này không có bất kỳ bước nào.';
$string['testscenario_steps'] = 'Các bước kịch bản thử nghiệm:';
$string['updateuserspassword'] = 'Cập nhật mật khẩu người dùng khoá học';
$string['updateuserspassword_help'] = 'JMeter cần đăng nhập với tư cách là người dùng khoá học, bạn có thể đặt mật khẩu người dùng bằng cách sử dụng $CFG->tool_generator_users_password trong config.php; cài đặt này cập nhật mật khẩu của người dùng khoá học theo $CFG->tool_generator_users_password. Nó có thể hữu ích trong trường hợp bạn đang sử dụng một khoá học không được tạo bởi tool_generator hoặc $CFG->tool_generator_users_password không được đặt khi bạn tạo các khoá học kiểm tra.';
