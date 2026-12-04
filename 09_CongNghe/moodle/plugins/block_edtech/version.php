<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * block_edtech: cột phải của khoá Canva (ôn tập nhanh, chuỗi ngày học, sao, huy hiệu, bảng xếp hạng).
 *
 * @package    block_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'block_edtech';
$plugin->version   = 2026120400;
$plugin->requires  = 2024100700;
$plugin->maturity  = MATURITY_BETA;
$plugin->release   = '0.1 (demo)';
$plugin->dependencies = ['local_edtech' => 2026120400];
