<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Hàm AJAX của local_edtech.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_edtech_heartbeat' => [
        'classname' => \local_edtech\external\heartbeat::class,
        'description' => 'Ghi thời gian học (mỗi 30 giây khi đang học) và cập nhật chuỗi ngày học.',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
    ],
    'local_edtech_srs_next' => [
        'classname' => \local_edtech\external\srs_next::class,
        'description' => 'Lấy câu ôn tập đến hạn tiếp theo.',
        'type' => 'read',
        'ajax' => true,
        'loginrequired' => true,
    ],
    'local_edtech_srs_answer' => [
        'classname' => \local_edtech\external\srs_answer::class,
        'description' => 'Ghi mức độ khó/dễ người học tự chọn cho một thẻ ôn tập và xếp lịch lần sau.',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
    ],
    'local_edtech_srs_rate' => [
        'classname' => \local_edtech\external\srs_rate::class,
        'description' => 'Ghi độ khó người học chọn ngay sau lần làm đầu tiên một câu hỏi (quiz hoặc video).',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
    ],
    'local_edtech_buy_freeze' => [
        'classname' => \local_edtech\external\buy_freeze::class,
        'description' => 'Đổi sao lấy thẻ bảo vệ chuỗi.',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
    ],
    'local_edtech_save_prefs' => [
        'classname' => \local_edtech\external\save_prefs::class,
        'description' => 'Lưu cài đặt âm thanh và hiển thị.',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => true,
    ],
    'local_edtech_send_feedback' => [
        'classname' => \local_edtech\external\send_feedback::class,
        'description' => 'Gửi thư góp ý / nhờ trợ giúp (dùng được cả ở trang đăng nhập).',
        'type' => 'write',
        'ajax' => true,
        'loginrequired' => false,
    ],
];
