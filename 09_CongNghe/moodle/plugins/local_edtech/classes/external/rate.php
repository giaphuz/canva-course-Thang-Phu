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
use local_edtech\local\stars;
use local_edtech\local\util;

/**
 * Chọn độ khó ngay sau khi trả lời: câu trong bài kiểm tra (refid = mã câu hỏi) hoặc câu trong video
 * (refid = mã câu trong video tương tác). Xếp lịch ôn của câu đó, không cộng sao hay điểm.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class rate extends external_api {

    /** Tham số. */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'kind' => new external_value(PARAM_ALPHA, 'quiz hoặc video'),
            'cmid' => new external_value(PARAM_INT, 'Mã hoạt động (video tương tác); 0 với bài kiểm tra'),
            'refid' => new external_value(PARAM_INT, 'Mã câu hỏi (bài kiểm tra) hoặc mã câu trong video'),
            'grade' => new external_value(PARAM_ALPHA, 'again, hard, good hoặc easy'),
        ]);
    }

    /**
     * Thực thi.
     *
     * @return array{status: string, message: string}
     */
    public static function execute(string $kind, int $cmid, int $refid, string $grade): array {
        global $USER, $DB;
        $p = self::validate_parameters(self::execute_parameters(), compact('kind', 'cmid', 'refid', 'grade'));
        self::validate_context(\context_course::instance(util::courseid()));
        $userid = (int) $USER->id;
        $qid = 0;
        if ($p['kind'] === 'video') {
            $cm = get_coursemodule_from_id('interactivevideo', $p['cmid'], util::courseid(), false, MUST_EXIST);
            $item = $DB->get_record('interactivevideo_items', ['id' => $p['refid'], 'annotationid' => $cm->instance,
                'type' => 'contentbank'], 'id, contentid', MUST_EXIST);
            // Ghi nhận câu trả lời trước (tạo thẻ, cộng sao nếu đúng lần đầu); video lưu kết quả sau ~1,5 giây.
            stars::sync_video_questions($userid, (int) $cm->id);
            $qid = (int) $DB->get_field_sql("SELECT qv.questionid FROM {question_bank_entries} qbe
                JOIN {question_versions} qv ON qv.questionbankentryid = qbe.id
               WHERE qbe.idnumber = ? ORDER BY qv.version DESC", ['ivq-' . (int) $item->contentid], IGNORE_MULTIPLE);
            if ($qid && !$DB->record_exists('local_edtech_srs', ['userid' => $userid, 'questionid' => $qid])) {
                return ['status' => 'pending', 'message' => ''];
            }
        } else {
            $qid = $p['refid'];
        }
        $card = $qid ? srs::rate($userid, $qid, $p['grade']) : null;
        if (!$card) {
            return ['status' => 'skip', 'message' => 'Câu này đã có lịch ôn rồi.'];
        }
        return ['status' => 'ok', 'message' => 'Đã xếp lịch: gặp lại sau ' . util::format_minutes((int) $card->ivl) . ' ở ô Ôn tập nhanh.'];
    }

    /** Cấu trúc trả về. */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'status' => new external_value(PARAM_ALPHA, 'ok, pending (chờ video lưu kết quả) hoặc skip'),
            'message' => new external_value(PARAM_TEXT, 'Lời báo cho học viên'),
        ]);
    }
}
