<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['aim'] = 'Công cụ quản trị này giúp các nhà phát triển và người viết thử nghiệm tạo các tệp .feature mô tả các chức năng của Moodle và chạy chúng một cách tự động. Các định nghĩa bước có sẵn để sử dụng trong tệp .feature được liệt kê bên dưới.';
$string['allavailablesteps'] = 'Tất cả các định nghĩa bước có sẵn';
$string['errorbehatcommand'] = 'Lỗi khi chạy lệnh behat CLI. Hãy thử chạy "{$a} --help" theo cách thủ công từ CLI để tìm hiểu thêm về sự cố.';
$string['errorcomposer'] = 'Các phần phụ thuộc của trình soạn thảo chưa được cài đặt.';
$string['errordataroot'] = '$CFG->behat_dataroot chưa được đặt hoặc không hợp lệ.';
$string['errorsetconfig'] = '$CFG->behat_dataroot, $CFG->behat_prefix và $CFG->behat_wwwroot cần được đặt trong config.php.';
$string['erroruniqueconfig'] = 'Các giá trị $CFG->behat_dataroot, $CFG->behat_prefix và $CFG->behat_wwwroot cần phải khác với các giá trị $CFG->dataroot, $CFG->prefix, $CFG->wwwroot, $CFG->phpunit_dataroot và $CFG->phpunit_prefix.<br/>Hoặc, nếu $CFG->behat_prefix giống nhau, thì $CFG->behat_dbname hoặc $CFG->behat_dbhost cần phải khác với $CFG->phpunit_dbname và $CFG->phpunit_dbhost và $CFG->dbname và $CFG->dbhost.';
$string['fieldvalueargument'] = 'Đối số giá trị trường';
$string['fieldvalueargument_help'] = 'Đối số này phải được hoàn thành bằng một giá trị trường. Có nhiều loại trường, bao gồm các loại đơn giản như hộp kiểm, vùng chọn hoặc vùng văn bản hoặc các loại phức tạp như bộ chọn ngày. Xem tài liệu dành cho nhà phát triển <a href="https://moodledev.io/general/development/tools/behat" target="_blank">Acceptance_testing</a> để biết chi tiết về các giá trị trường dự kiến.';
$string['giveninfo'] = 'Được cho. Quy trình thiết lập môi trường';
$string['infoheading'] = 'Thông tin';
$string['installinfo'] = 'Đọc {$a} để biết thông tin thực hiện cài đặt và kiểm tra';
$string['newstepsinfo'] = 'Đọc {$a} để biết thông tin về cách thêm định nghĩa bước mới';
$string['newtestsinfo'] = 'Đọc {$a} để biết thông tin về cách viết bài kiểm tra mới';
$string['nostepsdefinitions'] = 'Không có định nghĩa bước nào phù hợp với bộ lọc này';
$string['privacy:metadata'] = 'Plugin kiểm tra chấp nhận không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['stepsdefinitionscomponent'] = 'Khu vực';
$string['stepsdefinitionscontains'] = 'Chứa';
$string['stepsdefinitionsfilters'] = 'Định nghĩa bước';
$string['stepsdefinitionstype'] = 'loại';
$string['theninfo'] = 'Sau đó. Kiểm tra để đảm bảo kết quả đạt được như mong đợi';
$string['unknownexceptioninfo'] = 'Đã xảy ra sự cố với Selenium hoặc trình duyệt của bạn. Hãy đảm bảo bạn đang sử dụng phiên bản Selenium mới nhất. Lỗi:';
$string['viewsteps'] = 'Lọc';
$string['warndirrootconfigfound'] = 'Đã tìm thấy tệp cấu hình tại {$a}. Tệp này không được cập nhật tự động và có thể trở nên cũ. Chúng tôi khuyên bạn nên xoá tập tin này.';
$string['wheninfo'] = 'Khi. Hành động khơi dậy sự kiện';
$string['wrongbehatsetup'] = 'Đã xảy ra lỗi với thiết lập behat nên không thể liệt kê các định nghĩa bước: <b>{$a->errormsg}</b><br/><br/>Vui lòng kiểm tra:<ul>
<li>$CFG->behat_dataroot, $CFG->behat_prefix và $CFG->behat_wwwroot được đặt trong config.php với các giá trị khác nhau từ $CFG->dataroot, $CFG->prefix và $CFG->wwwroot.</li>
<li>Bạn đã chạy "{$a->behatinit}" từ thư mục gốc Moodle của mình.</li>
<li>Các phần phụ thuộc được cài đặt trong nhà cung cấp/ và tệp {$a->behatcommand} đã được thực thi quyền.</li></ul>';
