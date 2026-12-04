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
use local_edtech\local\state;
use local_edtech\local\stars;
use local_edtech\local\util;

/**
 * Nhịp học 30 giây: cộng thời gian học trong ngày, cập nhật chuỗi, đồng bộ sao từ câu hỏi trong video.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class heartbeat extends external_api {

    /** Tham số. */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Khoá học của trang'),
            'seconds' => new external_value(PARAM_INT, 'Số giây vừa học', VALUE_DEFAULT, 30),
            'cmid' => new external_value(PARAM_INT, 'Hoạt động đang mở', VALUE_DEFAULT, 0),
        ]);
    }

    /**
     * Thực thi.
     *
     * @param int $courseid
     * @param int $seconds
     * @param int $cmid
     * @return array
     */
    public static function execute(int $courseid, int $seconds = 30, int $cmid = 0): array {
        global $USER;
        $params = self::validate_parameters(self::execute_parameters(), compact('courseid', 'seconds', 'cmid'));
        $context = \context_course::instance($params['courseid']);
        self::validate_context($context);
        if ($params['courseid'] !== util::courseid() || !util::is_student((int) $USER->id)) {
            return self::empty();
        }
        $earned = 0;
        $newcards = [];
        if ($params['cmid']) {
            $earned = stars::sync_video_questions((int) $USER->id, $params['cmid']);
            $newcards = stars::sync_video_cards((int) $USER->id, $params['cmid']);
        }
        $data = state::track((int) $USER->id, max(0, min(60, $params['seconds'])));
        return [
            'streak' => $data['streak'],
            'stars' => state::get((int) $USER->id)->stars,
            'freezes' => $data['freezes'],
            'todayminutes' => $data['todayminutes'],
            'needminutes' => $data['needminutes'],
            'percent' => $data['percent'],
            'earnedtoday' => $data['earnedtoday'],
            'justearned' => $data['justearned'],
            'starsearned' => $earned,
            'newcards' => $newcards,
        ];
    }

    /** Kết quả rỗng cho người không phải học viên khoá chính. */
    protected static function empty(): array {
        return ['streak' => 0, 'stars' => 0, 'freezes' => 0, 'todayminutes' => 0, 'needminutes' => 0, 'percent' => 0,
            'earnedtoday' => false, 'justearned' => false, 'starsearned' => 0, 'newcards' => []];
    }

    /** Kết quả trả về. */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'streak' => new external_value(PARAM_INT, 'Chuỗi hiện tại'),
            'stars' => new external_value(PARAM_INT, 'Sao'),
            'freezes' => new external_value(PARAM_INT, 'Thẻ bảo vệ'),
            'todayminutes' => new external_value(PARAM_INT, 'Phút đã học hôm nay'),
            'needminutes' => new external_value(PARAM_INT, 'Phút cần để giữ chuỗi'),
            'percent' => new external_value(PARAM_INT, 'Phần trăm hôm nay'),
            'earnedtoday' => new external_value(PARAM_BOOL, 'Đã giữ chuỗi hôm nay'),
            'justearned' => new external_value(PARAM_BOOL, 'Vừa giữ chuỗi ở nhịp này'),
            'starsearned' => new external_value(PARAM_INT, 'Sao vừa nhận từ câu hỏi trong video'),
            'newcards' => new external_multiple_structure(new external_single_structure([
                'id' => new external_value(PARAM_INT, 'Mã thẻ ôn tập'),
                'question' => new external_value(PARAM_RAW, 'Câu hỏi (HTML)'),
                'ok' => new external_value(PARAM_BOOL, 'Người học trả lời đúng'),
                'grades' => new external_multiple_structure(new external_single_structure([
                    'grade' => new external_value(PARAM_ALPHA, 'Mức độ khó'),
                    'label' => new external_value(PARAM_TEXT, 'Nhãn'),
                    'interval' => new external_value(PARAM_TEXT, 'Lần ôn sau'),
                ])),
            ]), 'Câu hỏi video vừa làm, chờ chọn độ khó', VALUE_DEFAULT, []),
        ]);
    }
}
