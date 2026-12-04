<?php
// Tạo tài khoản để kiểm tra giao diện: 5 học viên, 2 giáo viên, 1 admin.
// Mật khẩu ngẫu nhiên, ghi vào 09_CongNghe/moodle/.env (không đưa lên GitHub). Chạy lại: giữ nguyên tài khoản đã có,
// chỉ đặt mật khẩu mới nếu thêm --reset-passwords.
//
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe/moodle/build/review_accounts.php

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->libdir . '/enrollib.php');

\core\session\manager::set_user(get_admin());
$courseid = 5;
$reset = in_array('--reset-passwords', $argv, true);
$accounts = [
    ['kt_hocvien1', 'An', 'Học viên 1', 'student'],
    ['kt_hocvien2', 'Bình', 'Học viên 2', 'student'],
    ['kt_hocvien3', 'Chi', 'Học viên 3', 'student'],
    ['kt_hocvien4', 'Dũng', 'Học viên 4', 'student'],
    ['kt_hocvien5', 'Giang', 'Học viên 5', 'student'],
    ['kt_giaovien1', 'Hà', 'Giáo viên 1', 'editingteacher'],
    ['kt_giaovien2', 'Khoa', 'Giáo viên 2', 'editingteacher'],
    ['kt_admin', 'Lan', 'Quản trị Kiểm thử', 'admin'],
];
$instance = $DB->get_record('enrol', ['courseid' => $courseid, 'enrol' => 'manual'], '*', MUST_EXIST);
$manual = enrol_get_plugin('manual');
$lines = [];
foreach ($accounts as [$username, $first, $last, $role]) {
    $pass = 'Ech' . random_string(8) . '#' . random_int(10, 99);
    $user = $DB->get_record('user', ['username' => $username, 'deleted' => 0]);
    if (!$user) {
        $id = user_create_user((object) [
            'username' => $username, 'auth' => 'manual', 'confirmed' => 1, 'mnethostid' => $CFG->mnet_localhost_id,
            'firstname' => $first, 'lastname' => $last, 'email' => $username . '@example.com', 'lang' => 'vi',
            'password' => $pass,
        ], true, false);
        $user = core_user::get_user($id);
        $lines[] = "{$username}={$pass}";
    } else if ($reset) {
        update_internal_user_password($user, $pass);
        $lines[] = "{$username}={$pass}";
    }
    // Đánh dấu đã chọn vai trò để không bị hỏi lại / không bị chuyển sang trang chờ duyệt.
    $st = \local_edtech\local\state::get((int) $user->id);
    $st->role = $role === 'student' ? 'student' : 'teacher';
    $st->rolestatus = 'approved';
    \local_edtech\local\state::save($st);
    if ($role === 'admin') {
        $admins = array_filter(explode(',', $CFG->siteadmins));
        if (!in_array($user->id, $admins)) {
            $admins[] = $user->id;
            set_config('siteadmins', implode(',', $admins));
        }
    } else {
        $roleid = $DB->get_field('role', 'id', ['shortname' => $role], MUST_EXIST);
        $manual->enrol_user($instance, $user->id, $roleid);
    }
    mtrace(sprintf('%-14s %-16s %s', $username, $role, $user->id));
}

if ($lines) {
    $env = realpath(__DIR__ . '/..') . '/.env';
    file_put_contents($env, "\n# Tài khoản kiểm tra giao diện (tạo " . date('d/m/Y H:i') . "), mật khẩu theo dạng tên=mật khẩu\n"
        . implode("\n", array_map(fn($l) => 'REVIEW_' . $l, $lines)) . "\n", FILE_APPEND);
    mtrace('Đã ghi mật khẩu vào ' . $env);
}
