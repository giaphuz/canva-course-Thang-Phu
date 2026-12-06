<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Trung tâm quản lý: các việc giáo viên hay làm, gom theo mục đích, mỗi việc một thẻ lớn bằng tiếng Việt thường.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_edtech\local\util;

require_login();
$course = get_course(util::courseid());
$context = context_course::instance($course->id);
require_capability('moodle/course:update', $context);

$PAGE->set_url(new moodle_url('/local/edtech/manage.php'));
$PAGE->set_context($context);
$PAGE->set_course($course);
$PAGE->set_pagelayout('incourse');
$PAGE->set_title('Quản lý · ' . format_string($course->shortname));
$PAGE->set_heading('Quản lý khoá học');

$cid = $course->id;
$u = fn(string $p, array $q = []) => (new moodle_url($p, $q))->out(false);
$students = count(get_enrolled_users($context, 'moodle/course:isincompletionreports', 0, 'u.id'));
$groups = [
    'Theo dõi học viên' => [
        ['Danh sách học viên', "Có $students học viên. Thêm, xoá, đổi vai trò.", 'user-round', $u('/local/edtech/students.php', ['tab' => 'list'])],
        ['Ai đã học đến đâu', 'Bảng ô xanh: ai xong hoạt động nào.', 'list-checks', $u('/local/edtech/students.php', ['tab' => 'progress'])],
        ['Bảng điểm', 'Điểm từng học viên theo từng bài.', 'chart-column', $u('/local/edtech/students.php', ['tab' => 'grades'])],
        ['Chấm bài tập', 'Xem bài nộp và cho điểm.', 'pencil-ruler', $u('/mod/assign/index.php', ['id' => $cid])],
        ['Gửi thông báo cho lớp', 'Nhắn cả lớp hoặc người lâu chưa vào học.', 'message-circle', $u('/local/edtech/announce.php')],
        ['Nhóm lớp', 'Chia học viên thành nhóm.', 'user-round', $u('/local/edtech/groups.php')],
        ['Huy hiệu và chứng nhận', 'Ai đã nhận gì.', 'award', $u('/local/edtech/achievements.php')],
        ['Lịch hạn nộp', 'Các mốc mở và đóng bài.', 'timer', $u('/local/edtech/deadlines.php')],
        ['Lịch khoá', 'Lưới tháng, thêm sự kiện cho lớp.', 'timer', $u('/local/edtech/calendar.php')],
        ['Tin nhắn', 'Nhắn riêng với học viên, trả lời ngay.', 'message-circle', $u('/local/edtech/messages.php')],
        ['Báo cáo 14 ngày', 'Ai vào học mỗi ngày, bài nào được xem nhiều.', 'trending-up', $u('/local/edtech/reports.php')],
        ['Bảng xếp hạng', 'Xếp hạng chuỗi ngày học của lớp.', 'trophy', $u('/local/edtech/leaderboard.php')],
    ],
    'Soạn nội dung' => [
        ['Đổi màu và tên module', 'Chọn màu, đặt tên, xem trước ngay.', 'sparkles', $u('/local/edtech/customize.php', ['tab' => 'mod'])],
        ['Sắp xếp hoạt động', 'Đổi thứ tự, ẩn/hiện, ngày hạn, điều kiện mở.', 'book-open', $u('/local/edtech/customize.php', ['tab' => 'act'])],
        ['Cài đặt từng hoạt động', 'Sửa mô tả, ngày hạn, số lần làm, điểm đạt, nhân đôi, xoá.', 'file-text', $u('/local/edtech/activity.php')],
        ['Thêm hoạt động mới', 'Chọn loại: bài học, video, quiz, bài tập...', 'file-text', $u('/local/edtech/addactivity.php')],
        ['Chỉnh sửa trực tiếp trong khoá', 'Kéo thả, sửa nhanh ở chế độ chỉnh sửa Moodle.', 'pencil-ruler', $u('/course/view.php', ['id' => $cid, 'classic' => 1])],
        ['Lời thoại video', 'Sửa chữ chạy theo video.', 'presentation', $u('/local/edtech/transcripts.php')],
        ['Ngân hàng câu hỏi', 'Soạn và sửa câu hỏi trắc nghiệm.', 'brain', $u('/local/edtech/questions.php')],
        ['Kho nội dung', 'Bài H5P và nội dung tương tác dùng lại được.', 'presentation', $u('/local/edtech/contentbank.php')],
    ],
    'Cài đặt khoá' => [
        ['Tên, ngày, đăng ký, chuỗi, sao', 'Mở/đóng khoá, ngày học, phần thưởng.', 'target', $u('/local/edtech/customize.php', ['tab' => 'site'])],
        ['Duyệt giáo viên', 'Người xin làm giáo viên đang chờ.', 'shield-check', $u('/local/edtech/teachers.php')],
        ['Đơn vào khoá', 'Duyệt từng đơn, hàng loạt hoặc bằng Excel; mã lớp, số chỗ, thời gian nhận đơn.', 'user-round', $u('/local/edtech/requests.php')],
        ['Hộp thư góp ý', 'Thư học viên gửi qua nút Góp ý.', 'message-circle', $u('/local/edtech/feedbacks.php')],
        ['Sao lưu và khôi phục', 'Tạo bản sao khoá bằng một nút, tải về.', 'undo-2', $u('/local/edtech/backups.php')],
        ['Cài đặt khoá nâng cao', 'Mã tham gia lớp, ngôn ngữ, nhóm, điểm, dung lượng tệp.', 'house', $u('/local/edtech/coursesettings.php')],
    ],
];
if (is_siteadmin()) {
    $groups['Cho quản trị viên'] = [
        ['Người dùng', 'Tìm, xác nhận, khoá, sửa hồ sơ, đặt lại mật khẩu.', 'user-round', $u('/local/edtech/users.php')],
        ['Tạo tài khoản', 'Tạo từng người hoặc nhập cả danh sách từ file CSV, ghi danh luôn.', 'user-round', $u('/local/edtech/newusers.php')],
        ['Học viên rời khoá', 'Ai đã bấm Xoá tài khoản, lý do, tiến độ, ngày tự xoá.', 'undo-2', $u('/local/edtech/leavers.php')],
        ['Hồ sơ của tôi', 'Sửa tên, email, thông tin cá nhân.', 'house', $u('/local/edtech/edituser.php')],
        ['Cách đăng nhập', 'Bật tắt Google, đăng ký, xác nhận email.', 'lock', $u('/local/edtech/loginset.php')],
        ['Mọi cài đặt', 'Gõ từ khoá để tìm bất kỳ cài đặt nào.', 'monitor', $u('/local/edtech/allsettings.php')],
    ];
}

echo $OUTPUT->header();
?>
<style>
.mg{max-width:1000px;margin:0 auto;font-family:Nunito,sans-serif}
.mg h2{font-weight:900;font-size:1.5rem;margin:0}
.mg__lead{color:#5b6489;margin:4px 0 18px}
.mg h3{font-size:1rem;font-weight:900;margin:22px 0 10px;color:#3a55bd}
.mg__grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:12px}
.mg__c{display:grid;grid-template-columns:44px 1fr;gap:4px 12px;align-items:center;padding:14px 16px;background:#fff;border:1px solid #e3e8fb;border-radius:18px;color:#14173f !important;text-decoration:none !important;box-shadow:0 8px 20px -16px rgba(58,85,189,.5);transition:transform .12s}
.mg__c:hover{transform:translateY(-3px)}
.mg__i{grid-row:span 2;width:44px;height:44px;border-radius:14px;background:#eef2ff;color:#3a55bd;display:grid;place-items:center}
.mg__i svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:2}
.mg__c strong{font-weight:900;line-height:1.2}
.mg__c small{color:#5b6489;font-weight:600;line-height:1.3}
</style>
<div style="display:none"><?php echo $OUTPUT->render_from_template('local_edtech/icons', []); ?></div>
<div class="mg">
    <h2>Quản lý khoá học</h2>
    <p class="mg__lead">Chọn việc bạn cần làm. Mỗi thẻ mở thẳng đúng chỗ, không phải tìm trong menu.</p>
    <?php foreach ($groups as $title => $cards) : ?>
    <h3><?php echo s($title); ?></h3>
    <div class="mg__grid">
        <?php foreach ($cards as [$name, $desc, $icon, $url]) : ?>
        <a class="mg__c" href="<?php echo s($url); ?>">
            <span class="mg__i"><svg aria-hidden="true"><use href="#edt-i-<?php echo s($icon); ?>"/></svg></span>
            <strong><?php echo s($name); ?></strong><small><?php echo s($desc); ?></small>
        </a>
        <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
</div>
<?php
echo $OUTPUT->footer();
