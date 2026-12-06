<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addselfassessment'] = 'Thêm phần tự đánh giá';
$string['allocationaddeddetail'] = 'Đánh giá mới sẽ được thực hiện: <strong>{$a->reviewername}</strong> là người đánh giá <strong>{$a->authorname}</strong>';
$string['allocationdeallocategraded'] = 'Không thể phân bổ bài đánh giá đã được chấm điểm: người đánh giá <strong>{$a->reviewername}</strong>, tác giả gửi bài <strong>{$a->authorname}</strong>';
$string['allocationreuseddetail'] = 'Đánh giá được sử dụng lại: <strong>{$a->reviewername}</strong> được giữ làm người đánh giá của <strong>{$a->authorname}</strong>';
$string['allocationsettings'] = 'Cài đặt phân bổ';
$string['assessmentdeleteddetail'] = 'Đánh giá đã bị huỷ bỏ: <strong>{$a->reviewername}</strong> không còn là người đánh giá <strong>{$a->authorname}</strong>';
$string['assesswosubmission'] = 'Người tham gia có thể đánh giá mà không cần gửi bất cứ điều gì';
$string['confignumofreviews'] = 'Số lượng bài gửi mặc định được phân bổ ngẫu nhiên';
$string['excludesamegroup'] = 'Ngăn chặn đánh giá của các đồng nghiệp trong cùng một nhóm';
$string['noallocationtoadd'] = 'Không có phân bổ để thêm';
$string['nogroupusers'] = '<p>Cảnh báo: Nếu hội thảo ở chế độ \'nhóm hiển thị\' hoặc chế độ \'nhóm riêng biệt\', thì người dùng PHẢI là thành viên của ít nhất một nhóm để được công cụ này phân bổ các bài đánh giá ngang hàng cho họ. Những người dùng không được nhóm vẫn có thể nhận được các bài tự đánh giá mới hoặc xoá các bài đánh giá hiện có.</p>
<p>Những người dùng này hiện không thuộc nhóm: {$a}</p>';
$string['numofdeallocatedassessment'] = 'Phân bổ {$a} đánh giá';
$string['numofrandomlyallocatedsubmissions'] = 'Phân bổ ngẫu nhiên {$a} phân bổ';
$string['numofreviews'] = 'Số lượng đánh giá';
$string['numofselfallocatedsubmissions'] = 'Tự phân bổ {$a} lần gửi';
$string['numperauthor'] = 'mỗi lần gửi';
$string['numperreviewer'] = 'mỗi người đánh giá';
$string['pluginname'] = 'Phân bổ ngẫu nhiên';
$string['privacy:metadata'] = 'Plugin phân bổ ngẫu nhiên không lưu trữ bất kỳ dữ liệu cá nhân nào. Dữ liệu cá nhân thực tế về người sẽ đánh giá ai được lưu trữ bởi chính mô-đun Hội thảo và chúng là cơ sở để xuất chi tiết đánh giá.';
$string['randomallocationdone'] = 'Phân bổ ngẫu nhiên được thực hiện';
$string['removecurrentallocations'] = 'Xoá phân bổ hiện tại';
$string['resultnomorepeers'] = 'Không còn đồng nghiệp nào nữa';
$string['resultnomorepeersingroup'] = 'Không có thêm đồng nghiệp nào trong nhóm riêng biệt này';
$string['resultnotenoughpeers'] = 'Không có đủ đồng nghiệp có sẵn';
$string['resultnumperauthor'] = 'Đang cố gắng phân bổ {$a} (các) bài đánh giá cho mỗi tác giả';
$string['resultnumperreviewer'] = 'Đang cố gắng phân bổ {$a} đánh giá cho mỗi người đánh giá';
$string['stats'] = 'Thống kê phân bổ hiện tại';
