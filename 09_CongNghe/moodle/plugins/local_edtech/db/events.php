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
    // Nộp bài kiểm tra: cộng sao (chỉ lần làm đầu), đưa câu hỏi vào bộ ôn tập.
    // Moodle 5 chấm điểm sau khi nộp (sự kiện attempt_graded): lúc nộp các câu có thể chưa có điểm, nên nghe cả hai.
    ['eventname' => '\mod_quiz\event\attempt_submitted', 'callback' => '\local_edtech\observer::quiz_submitted'],
    ['eventname' => '\mod_quiz\event\attempt_graded', 'callback' => '\local_edtech\observer::quiz_submitted'],
    // Chọn lộ trình qua hoạt động "Chọn lộ trình" (mod_choice).
    ['eventname' => '\mod_choice\event\answer_created', 'callback' => '\local_edtech\observer::choice_answered'],
    ['eventname' => '\mod_choice\event\answer_deleted', 'callback' => '\local_edtech\observer::choice_answered'],
    // Học viên mới được ghi danh: mở sẵn cột phải (ô ôn tập, chuỗi, bảng xếp hạng).
    ['eventname' => '\core\event\user_enrolment_created', 'callback' => '\local_edtech\observer::user_enrolled'],
    // Nhận huy hiệu Sao bạc (xong một bài): cộng điểm tháng.
    ['eventname' => '\core\event\badge_awarded', 'callback' => '\local_edtech\observer::badge_awarded'],
    // Đăng xuất: xoá mã "Giữ tôi đăng nhập".
    ['eventname' => '\core\event\user_loggedout', 'callback' => '\local_edtech\observer::user_loggedout'],
    ['eventname' => '\core\event\user_deleted', 'callback' => '\local_edtech\observer::user_deleted'],
];
