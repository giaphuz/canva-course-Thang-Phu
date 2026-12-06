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
use local_edtech\local\util;

/**
 * Chọn độ khó ngay sau lần làm đầu tiên một câu hỏi. Mỗi thẻ chỉ chọn được một lần; làm lại trong bài học
 * hoặc video không hỏi và không đổi lịch.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class srs_rate extends external_api {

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
        $new = srs::rate_first((int) $USER->id, $params['cardid'], $params['grade']);
        if (!$new) {
            return ['saved' => false, 'interval' => ''];
        }
        return ['saved' => true, 'interval' => util::format_minutes((int) $new->ivl)];
    }

    /** Cấu trúc trả về. */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'saved' => new external_value(PARAM_BOOL, 'Đã ghi'),
            'interval' => new external_value(PARAM_TEXT, 'Hẹn ôn lại sau'),
        ]);
    }
}
