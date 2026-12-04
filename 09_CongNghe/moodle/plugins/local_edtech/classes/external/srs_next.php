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
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use local_edtech\local\srs;
use local_edtech\local\util;

/**
 * Câu ôn tập đến hạn tiếp theo.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class srs_next extends external_api {

    /** Tham số. */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([]);
    }

    /** Thực thi. */
    public static function execute(): array {
        global $USER;
        self::validate_context(\context_system::instance());
        return self::payload((int) $USER->id);
    }

    /** Dữ liệu chung cho next/answer. */
    public static function payload(int $userid): array {
        $card = srs::next_card($userid);
        $due = srs::due_count($userid);
        $nextdue = srs::next_due($userid);
        return [
            'hascard' => (bool) $card,
            'card' => $card ?: ['id' => 0, 'question' => '', 'mode' => 'single', 'options' => [], 'grades' => [], 'reps' => 0],
            'due' => $due,
            'total' => srs::total($userid),
            'nextdue' => $nextdue > time() ? 'Câu tiếp theo đến hạn sau ' . util::format_minutes((int) ceil(($nextdue - time()) / 60)) . '.' : '',
        ];
    }

    /** Cấu trúc trả về. */
    public static function execute_returns(): external_single_structure {
        return self::structure();
    }

    /** Cấu trúc dùng chung. */
    public static function structure(): external_single_structure {
        return new external_single_structure([
            'hascard' => new external_value(PARAM_BOOL, 'Có thẻ đến hạn'),
            'card' => new external_single_structure([
                'id' => new external_value(PARAM_INT, 'Mã thẻ'),
                'question' => new external_value(PARAM_RAW, 'Nội dung câu hỏi (HTML)'),
                'mode' => new external_value(PARAM_ALPHA, 'single hoặc multi'),
                'reps' => new external_value(PARAM_INT, 'Số lần đã ôn'),
                'options' => new external_multiple_structure(new external_single_structure([
                    'id' => new external_value(PARAM_INT, 'Mã đáp án'),
                    'text' => new external_value(PARAM_RAW, 'Đáp án (HTML)'),
                    'correct' => new external_value(PARAM_BOOL, 'Đáp án đúng'),
                ])),
                'grades' => new external_multiple_structure(new external_single_structure([
                    'grade' => new external_value(PARAM_ALPHA, 'vhard/hard/ok/easy/veasy'),
                    'label' => new external_value(PARAM_TEXT, 'Nhãn'),
                    'interval' => new external_value(PARAM_TEXT, 'Lần ôn sau'),
                ])),
            ]),
            'due' => new external_value(PARAM_INT, 'Số thẻ đến hạn'),
            'total' => new external_value(PARAM_INT, 'Tổng số thẻ'),
            'nextdue' => new external_value(PARAM_TEXT, 'Khi nào có thẻ tiếp theo'),
        ]);
    }
}
