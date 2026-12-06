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
use local_edtech\local\srs;

/**
 * Ghi độ khó người học chọn khi ôn một thẻ, trả về thẻ tiếp theo. Không cộng sao.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class srs_answer extends external_api {

    /** Tham số. */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cardid' => new external_value(PARAM_INT, 'Mã thẻ'),
            'grade' => new external_value(PARAM_ALPHA, 'vhard, hard, ok, easy hoặc veasy'),
        ]);
    }

    /**
     * Thực thi.
     *
     * @param int $cardid
     * @param string $grade
     * @return array
     */
    public static function execute(int $cardid, string $grade): array {
        global $USER;
        $params = self::validate_parameters(self::execute_parameters(), compact('cardid', 'grade'));
        self::validate_context(\context_system::instance());
        srs::answer((int) $USER->id, $params['cardid'], $params['grade']);
        return srs_next::payload((int) $USER->id);
    }

    /** Cấu trúc trả về. */
    public static function execute_returns(): external_single_structure {
        return srs_next::structure();
    }
}
