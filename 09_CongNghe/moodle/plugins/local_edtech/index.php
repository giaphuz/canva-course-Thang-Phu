<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Trang chủ cho người chưa đăng nhập: trang giới thiệu khoá (landing) + khung Đăng nhập | Đăng ký.
 *
 * Đây cũng là "trang đăng nhập thay thế" của Moodle ($CFG->alternateloginurl): khi cần đăng nhập, Moodle chuyển về đây;
 * đăng nhập sai thì Moodle gửi kèm ?errorcode=... để trang báo lỗi.
 * Người đã đăng nhập vào trang này được đưa thẳng vào khoá (trừ khi mở ?view=1 từ menu "Giới thiệu khoá").
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\authflow;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

$auth = optional_param('auth', '', PARAM_ALPHA);
$view = optional_param('view', 0, PARAM_BOOL);
$errorcode = optional_param('errorcode', 0, PARAM_INT);
// Đăng nhập Google bị từ chối: Moodle để lý do trong phiên (vd. email đã có tài khoản chưa xác nhận); hiện ra thay vì im lặng.
$oautherror = '';
if (!empty($SESSION->loginerrormsg)) {
    $oautherror = clean_param(strip_tags((string) $SESSION->loginerrormsg), PARAM_TEXT);
    unset($SESSION->loginerrormsg);
}
$loggedin = isloggedin() && !isguestuser();

if ($loggedin && !$view) {
    redirect(new moodle_url('/local/edtech/home.php'));
}

$PAGE->set_url(new moodle_url('/local/edtech/index.php'));
$PAGE->set_context(context_system::instance());

// Lỗi đăng ký và giá trị đã nhập (lưu tạm trong phiên bởi auth.php).
$flash = $SESSION->edtech_signup ?? null;
unset($SESSION->edtech_signup);
$errors = $flash['errors'] ?? [];
$old = $flash['old'] ?? [];
$open = $auth === 'signup' || $flash ? 'signup' : ($auth === 'login' || $errorcode || $oautherror ? 'login' : '');

$idps = authflow::identity_providers();
$data = [
    'open' => $open,
    'issignup' => $open === 'signup',
    'loggedin' => $loggedin,
    'courseurl' => (new moodle_url('/course/view.php', ['id' => util::courseid()]))->out(false),
    'loginurl' => (new moodle_url('/login/index.php'))->out(false),
    'signupurl' => (new moodle_url('/local/edtech/auth.php'))->out(false),
    'googleurl' => (new moodle_url('/local/edtech/auth.php'))->out(false),
    'forgoturl' => (new moodle_url('/login/forgot_password.php'))->out(false),
    'logintoken' => \core\session\manager::get_login_token(),
    'sesskey' => sesskey(),
    'stamp' => authflow::form_stamp(),
    'loginerror' => $oautherror !== '' ? $oautherror : authflow::login_error($errorcode),
    'lastusername' => s(get_moodle_cookie()),
    'errors' => $errors,
    'formerror' => $errors['form'] ?? '',
    'nameerror' => $errors['name'] ?? '',
    'emailerror' => $errors['email'] ?? '',
    'passworderror' => $errors['password'] ?? '',
    'oldname' => s($old['name'] ?? ''),
    'oldemail' => s($old['email'] ?? ''),
    'oldnote' => s($old['note'] ?? ''),
    'oldcode' => s($old['code'] ?? ''),
    'sources' => array_map(fn($k, $v) => ['value' => $k, 'label' => $v, 'selected' => ($old['source'] ?? '') === $k],
        array_keys(\local_edtech\local\requests::SOURCES), array_values(\local_edtech\local\requests::SOURCES)),
    'roleteacher' => ($old['role'] ?? '') === 'teacher',
    'idps' => $idps,
    'hasidps' => !empty($idps),
    'frog' => util::frog_url('wave'),
    'frogback' => util::frog_url('back'),
    'frogcheer' => util::frog_url('cheer'),
    'frogletter' => util::frog_url('letter'),
];

$landing = file_get_contents(__DIR__ . '/landing/index.html');
// Trang tĩnh nằm trong thư mục landing/: đổi đường dẫn tài nguyên cho đúng khi phục vụ từ local/edtech/.
$landing = str_replace(['href="assets/', 'src="assets/', 'href="dang-ky.html"'],
    ['href="landing/assets/', 'src="landing/assets/', 'href="landing/dang-ky.html"'], $landing);
// CSS/JS của landing kèm số phiên bản theo thời gian sửa file để trình duyệt không giữ bản cũ.
$landing = preg_replace_callback('~(href|src)="landing/assets/([A-Za-z0-9_.-]+\.(?:css|js))"~', function ($m) {
    $t = @filemtime(__DIR__ . '/landing/assets/' . $m[2]);
    return $m[1] . '="landing/assets/' . $m[2] . ($t ? '?v=' . $t : '') . '"';
}, $landing);
// Liên kết tuyệt đối /local/edtech/... phải theo wwwroot (Moodle có thể nằm trong thư mục con, vd /moodle).
$landing = str_replace('href="/local/edtech/', 'href="' . $CFG->wwwroot . '/local/edtech/', $landing);
$rev = (int) get_config('local_edtech', 'version');
if ($loggedin) {
    // Đã đăng nhập (xem từ menu): nút trên thanh trên cùng thành "Vào học".
    $landing = preg_replace('~<a class="nav-login"[^>]*>Đăng nhập</a>~u', '', $landing);
    $landing = str_replace('data-auth="signup"', 'data-auth="course"', $landing);
}
$landing = str_replace('</head>', '<link rel="stylesheet" href="auth.css?v=' . $rev . '">' . "\n</head>", $landing);
$panel = $OUTPUT->render_from_template('local_edtech/authpanel', $data);
$landing = str_replace('</body>', $panel . "\n" . '<script src="auth.js?v=' . $rev . '"></script>' . "\n</body>", $landing);

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
echo $landing;
