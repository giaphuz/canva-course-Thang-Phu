<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Loại thông báo (hiện trong chuông thông báo và gửi email).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$on = MESSAGE_PERMITTED + MESSAGE_DEFAULT_ENABLED;

$messageproviders = [
    'teacherrequest' => ['capability' => 'local/edtech:manage', 'defaults' => ['popup' => $on, 'email' => $on]],
    'teacherdecision' => ['defaults' => ['popup' => $on, 'email' => $on]],
    'feedback' => ['capability' => 'local/edtech:manage', 'defaults' => ['popup' => $on, 'email' => $on]],
    'studyreminder' => ['defaults' => ['popup' => $on, 'email' => $on]],
    'monthlyreward' => ['defaults' => ['popup' => $on, 'email' => $on]],
    // Có đơn vào khoá mới (báo trong web; thư email để người nhận tự bật).
    'courserequest' => ['defaults' => ['popup' => $on, 'email' => MESSAGE_PERMITTED]],
    'requestdecision' => ['defaults' => ['popup' => $on, 'email' => $on]],
];
