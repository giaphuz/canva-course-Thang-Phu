<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use local_edtech\local\state;

/**
 * Đổi sao lấy thẻ bảo vệ chuỗi.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class buy_freeze extends external_api {

    /** Tham số. */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([]);
    }

    /** Thực thi. */
    public static function execute(): array {
        global $USER;
        self::validate_context(\context_system::instance());
        return state::buy_freeze((int) $USER->id);
    }

    /** Cấu trúc trả về. */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'ok' => new external_value(PARAM_BOOL, 'Thành công'),
            'message' => new external_value(PARAM_TEXT, 'Thông báo'),
            'stars' => new external_value(PARAM_INT, 'Sao còn lại'),
            'freezes' => new external_value(PARAM_INT, 'Số thẻ đang giữ'),
        ]);
    }
}
