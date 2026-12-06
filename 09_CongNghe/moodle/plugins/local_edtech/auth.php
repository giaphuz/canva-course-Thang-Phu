<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Nhận form Đăng ký (POST) và nút "Đăng nhập bằng Google" (ghi nhớ vai trò đã chọn rồi chuyển sang Google).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\authflow;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

$action = optional_param('action', 'signup', PARAM_ALPHA);
$home = new moodle_url('/local/edtech/index.php');

if (isloggedin() && !isguestuser()) {
    redirect(new moodle_url('/course/view.php', ['id' => util::courseid()]));
}

if ($action === 'google') {
    // Người đăng nhập Google lần đầu sẽ nhận vai trò này (mặc định học viên) khi tài khoản được tạo.
    require_sesskey();
    $role = optional_param('role', 'student', PARAM_ALPHA) === 'teacher' ? 'teacher' : 'student';
    $SESSION->edtech_prerole = $role;
    $issuerid = required_param('id', PARAM_INT);
    redirect(new moodle_url('/auth/oauth2/login.php', ['id' => $issuerid, 'wantsurl' => '/', 'sesskey' => sesskey()]));
}

if (!get_config('local_edtech', 'selfsignup') && get_config('local_edtech', 'selfsignup') !== false) {
    redirect($home, 'Khoá học đang tạm đóng đăng ký.');
}
if (!confirm_sesskey()) {
    $SESSION->edtech_signup = ['errors' => ['form' => 'Phiên làm việc đã hết hạn, bạn đăng ký lại nhé.'], 'old' => []];
    redirect(new moodle_url($home, ['auth' => 'signup']));
}

$in = [
    'name' => optional_param('name', '', PARAM_TEXT),
    'email' => optional_param('email', '', PARAM_RAW_TRIMMED),
    'password' => optional_param('password', '', PARAM_RAW),
    'role' => optional_param('role', 'student', PARAM_ALPHA),
    'source' => optional_param('source', '', PARAM_ALPHA),
    'note' => optional_param('note', '', PARAM_TEXT),
    'code' => \local_edtech\local\requests::normalize_code(optional_param('code', '', PARAM_TEXT)),
    'website' => optional_param('website', '', PARAM_RAW),
    'stamp' => optional_param('stamp', '', PARAM_RAW),
];
// Đơn vào khoá chính được tạo khi tài khoản ra đời (observer::apply_role đọc 3 giá trị này).
$SESSION->edtech_presource = $in['source'];
$SESSION->edtech_prenote = $in['note'];
$SESSION->edtech_precode = $in['code'];
if ($in['role'] !== 'teacher' && $in['code'] !== '' && !\local_edtech\local\requests::find_code(util::courseid(), $in['code'])) {
    unset($SESSION->edtech_precode);
    $SESSION->edtech_signup = ['errors' => ['form' => 'Mã lớp không đúng. Bạn kiểm tra lại, hoặc để trống ô mã nếu chưa có.'],
        'old' => ['name' => $in['name'], 'email' => $in['email'], 'role' => $in['role'],
            'source' => $in['source'], 'note' => $in['note'], 'code' => $in['code']]];
    redirect(new moodle_url($home, ['auth' => 'signup']));
}
$result = authflow::signup($in);
if (!$result['ok']) {
    $SESSION->edtech_signup = ['errors' => $result['errors'],
        'old' => ['name' => $in['name'], 'email' => $in['email'], 'role' => $in['role'],
            'source' => $in['source'], 'note' => $in['note'], 'code' => $in['code']]];
    redirect(new moodle_url($home, ['auth' => 'signup']));
}

complete_user_login($result['user']);
\core\session\manager::apply_concurrent_login_limit($result['user']->id, session_id());
if (optional_param('remember', 0, PARAM_BOOL)) {
    authflow::remember((int) $result['user']->id);
}
if ($result['role'] === 'teacher') {
    redirect(new moodle_url('/local/edtech/pending.php'));
}
// Đã vào khoá (tự duyệt) thì vào học; chưa thì xem đơn của mình.
if (!is_enrolled(context_course::instance(util::courseid()), $result['user'], '', true)) {
    redirect(new moodle_url('/local/edtech/request.php', ['sent' => 1]));
}
redirect(new moodle_url('/course/view.php', ['id' => util::courseid()]));
