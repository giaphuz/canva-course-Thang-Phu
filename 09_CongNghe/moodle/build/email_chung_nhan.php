<?php
// Thư gửi kèm chứng nhận (mod_customcert): thay lời lẽ mặc định bằng thư chúc mừng tiếng Việt.
// Moodle tự gửi PDF chứng nhận cho học viên khi chứng nhận được cấp (chứng nhận đã bật "Gửi email cho học viên");
// script này chỉ ghi đè nội dung chữ bằng tệp tuỳ biến ngôn ngữ <moodledata>/lang/vi_local/customcert.php rồi xoá bộ nhớ đệm chuỗi.
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe\moodle\build\email_chung_nhan.php
// Chạy lại bao nhiêu lần cũng được. Muốn sửa lời chúc: sửa $strings bên dưới rồi chạy lại.

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');

$strings = [
    'emailstudentsubject' => 'Chúc mừng bạn nhận chứng nhận: {$a->certificatename}',
    'emailstudentgreeting' => 'Chào {$a},',
    'emailstudentbody' => '<b>Chúc mừng bạn!</b> Bạn vừa hoàn thành chặng học trong khoá \'{$a->coursefullname}\' và nhận chứng nhận '
        . '\'{$a->certificatename}\'.<br><br>Chứng nhận (PDF) được đính kèm trong thư này. Bạn có thể đưa vào CV, hồ sơ học tập hoặc đăng '
        . 'lên trang cá nhân để khoe thành quả. Mỗi bài nộp, mỗi buổi học đều là công sức của bạn, ếch Tếch và CLB EdTech Bách Khoa rất tự hào về bạn.'
        . '<br><br>Đừng dừng ở đây: ghé Phòng tranh để khoe sản phẩm, rủ thêm bạn bè cùng học nhé! (Sản phẩm kết thúc học phần môn E-learning, không phải khoá học chính thức của CLB EdTech Bách Khoa.)',
    'emailstudentbodyplaintext' => 'Chúc mừng bạn! Bạn vừa hoàn thành chặng học trong khoá \'{$a->coursefullname}\' và nhận chứng nhận '
        . '\'{$a->certificatename}\'. Chứng nhận (PDF) được đính kèm trong thư này; bạn có thể đưa vào CV hoặc hồ sơ học tập. '
        . 'Ếch Tếch và CLB EdTech Bách Khoa rất tự hào về bạn. Ghé Phòng tranh khoe sản phẩm, rủ thêm bạn bè cùng học nhé!',
    'emailstudentcertificatelinktext' => 'Xem chứng nhận trên web',
    'emailstudentfooter' => '<a href="{$a->emailcertificatelink}">{$a->emailcertificatelinktext}</a>.<br>Ếch Tếch · CLB EdTech Bách Khoa<br><small>Sản phẩm kết thúc học phần môn E-learning, không phải khoá học chính thức của CLB EdTech Bách Khoa. Logo CLB được dùng khi đã xin phép. Thông tin sẽ bị xoá khi kết thúc học phần.</small>',
];

$dir = $CFG->dataroot . '/lang/vi_local';
check_dir_exists($dir, true, true);
$code = "<?php\n// Tuỳ biến thư chứng nhận: sinh bởi 09_CongNghe/moodle/build/email_chung_nhan.php, đừng sửa tay.\n\n";
foreach ($strings as $k => $v) {
    $code .= '$string[' . var_export($k, true) . '] = ' . var_export($v, true) . ";\n";
}
file_put_contents($dir . '/customcert.php', $code);
get_string_manager()->reset_caches();

// Đảm bảo các chứng nhận của khoá đều tự gửi thư cho học viên khi được cấp.
$courseid = (int) $DB->get_field('course', 'id', ['shortname' => 'CANVA-EDTECH-01'], MUST_EXIST);
foreach ($DB->get_records('customcert', ['course' => $courseid]) as $c) {
    if (empty($c->emailstudents)) {
        $DB->set_field('customcert', 'emailstudents', 1, ['id' => $c->id]);
        mtrace("Bật gửi thư cho: {$c->name}");
    }
}
$a = (object) ['certificatename' => 'Chứng nhận hoàn thành khóa học (PDF)', 'coursefullname' => 'Canva Thực Chiến',
    'userfullname' => 'Nguyễn Văn A', 'emailcertificatelink' => 'https://example/', 'emailcertificatelinktext' => 'Xem'];
mtrace('Tiêu đề thử: ' . get_string('emailstudentsubject', 'customcert', $a));
mtrace('Lời chào thử: ' . get_string('emailstudentgreeting', 'customcert', $a->userfullname));
mtrace('Đã ghi ' . $dir . '/customcert.php');
