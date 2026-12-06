<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['encoding'] = 'Mã hoá tập tin';
$string['filelockedmail'] = 'Không thể xoá tệp văn bản bạn đang sử dụng để đăng ký dựa trên tệp ({$a}) bằng quy trình cron.  Điều này thường có nghĩa là các quyền trên đó không đúng.  Vui lòng sửa các quyền để Moodle có thể xoá tệp, nếu không nó có thể được xử lý nhiều lần.';
$string['flatfileenrolments'] = 'Đăng ký tệp phẳng (CSV)';
$string['flatfilesync'] = 'Đồng bộ hoá đăng ký tệp phẳng';
$string['mapping'] = 'Ánh xạ vai trò tệp phẳng';
$string['messageprovider:flatfile_enrolment'] = 'Thông báo đăng ký tập tin phẳng';
$string['pluginname'] = 'Tệp phẳng (CSV)';
$string['pluginname_desc'] = 'Phương pháp này sẽ liên tục kiểm tra và xử lý tệp văn bản có định dạng đặc biệt ở vị trí bạn chỉ định.
Tệp này là một tệp được phân tách bằng dấu phẩy giả định có bốn hoặc sáu trường trên mỗi dòng:

 hoạt động, vai trò, số id người dùng, số id khoá học [, thời gian bắt đầu [, thời gian kết thúc]]

 trong đó:

 * hoạt động - thêm | del
* vai trò - sinh viên | giáo viên | giáo viên chỉnh sửa
* idnumber người dùng - idnumber trong bảng người dùng NB không phải id
* idnumber khoá học - idnumber trong bảng khoá học NB không id
* thời gian bắt đầu - thời gian bắt đầu (tính bằng giây kể từ kỷ nguyên) - tuỳ chọn
* thời gian kết thúc - thời gian kết thúc (tính bằng giây kể từ kỷ nguyên) - tuỳ chọn

 Nó có thể trông giống như cái này:
<pre class="informationbox">
thêm, học sinh, 5, CF101
thêm, giáo viên, 6, CF101
thêm, giáo viênedit, 7, CF101
del, học sinh, 8, CF101
del, học sinh, 17, CF101
thêm, sinh viên, 21, CF101, 1091115000, 1091215000
</pre>';
$string['privacy:metadata:enrol_flatfile'] = 'Plugin đăng ký tệp Flat (CSV) có thể lưu trữ dữ liệu cá nhân liên quan đến các lần đăng ký trong tương lai trong bảng enrol_flatfile.';
$string['privacy:metadata:enrol_flatfile:action'] = 'Hành động đăng ký dự kiến vào ngày nhất định';
