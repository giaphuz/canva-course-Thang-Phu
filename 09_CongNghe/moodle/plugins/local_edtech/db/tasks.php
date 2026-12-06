<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Tác vụ định kỳ.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$tasks = [
    // 00:10 mỗi ngày: chốt ngày hôm qua (dùng thẻ bảo vệ hoặc về 0) để bảng xếp hạng luôn đúng.
    ['classname' => \local_edtech\task\settle_streaks::class, 'blocking' => 0,
        'minute' => '10', 'hour' => '0', 'day' => '*', 'month' => '*', 'dayofweek' => '*'],
    // 19:30 mỗi ngày: ếch Tếch nhắc ai chưa học đủ để giữ chuỗi (thông báo + email).
    ['classname' => \local_edtech\task\study_reminders::class, 'blocking' => 0,
        'minute' => '30', 'hour' => '19', 'day' => '*', 'month' => '*', 'dayofweek' => '*'],
    // Tự duyệt yêu cầu "Xoá tài khoản của tôi" sau số ngày chờ (cài đặt deletedelaydays, mặc định 3).
    ['classname' => \local_edtech\task\approve_delete_requests::class, 'blocking' => 0,
        'minute' => '20', 'hour' => '*', 'day' => '*', 'month' => '*', 'dayofweek' => '*'],
    // 08:00 ngày 1 hằng tháng: chúc mừng và gửi phần thưởng cho top 5 bảng tháng vừa qua và người tiến bộ nhất.
    ['classname' => \local_edtech\task\monthly_rewards::class, 'blocking' => 0,
        'minute' => '0', 'hour' => '8', 'day' => '1', 'month' => '*', 'dayofweek' => '*'],
];
