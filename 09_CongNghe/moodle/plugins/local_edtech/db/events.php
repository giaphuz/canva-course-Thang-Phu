<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Bộ lắng nghe sự kiện.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$observers = [
    // Đăng ký mới: đọc vai trò đã chọn, ghi danh học viên ngay, giáo viên thì chờ duyệt.
    ['eventname' => '\core\event\user_created', 'callback' => '\local_edtech\observer::user_created'],
    // Đăng nhập: giữ chuỗi cho lộ trình không giới hạn, đưa học viên thẳng vào khoá.
    ['eventname' => '\core\event\user_loggedin', 'callback' => '\local_edtech\observer::user_loggedin'],
    // Chấm xong bài kiểm tra (sau khi nộp mới có điểm từng câu): cộng sao (chỉ lần làm đầu), đưa câu hỏi vào bộ ôn tập (độ khó chọn ở trang xem lại bài).
    ['eventname' => '\mod_quiz\event\attempt_graded', 'callback' => '\local_edtech\observer::quiz_submitted'],
    // Chọn lộ trình qua hoạt động "Chọn lộ trình" (mod_choice).
    ['eventname' => '\mod_choice\event\answer_created', 'callback' => '\local_edtech\observer::choice_answered'],
    ['eventname' => '\mod_choice\event\answer_deleted', 'callback' => '\local_edtech\observer::choice_answered'],
    // Học viên mới được ghi danh: mở sẵn hai cột của giao diện Moodle gốc.
    ['eventname' => '\core\event\user_enrolment_created', 'callback' => '\local_edtech\observer::user_enrolled'],
    // Đăng xuất: xoá mã "Giữ tôi đăng nhập".
    ['eventname' => '\core\event\user_loggedout', 'callback' => '\local_edtech\observer::user_loggedout'],
    ['eventname' => '\core\event\user_deleted', 'callback' => '\local_edtech\observer::user_deleted'],
];
