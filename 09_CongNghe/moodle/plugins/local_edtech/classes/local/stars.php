<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Sao từ câu hỏi lồng trong video tương tác (mod_interactivevideo).
 *
 * Video tương tác tự lưu từng câu đã làm và số XP đạt được. Ở mỗi nhịp học trên trang video,
 * câu nào đạt trọn XP lần đầu được +10 sao (một lần duy nhất cho mỗi câu), và câu đã làm (đúng hay sai)
 * vào Ôn tập nhanh qua bản sao trong ngân hàng câu hỏi (idnumber "ivq-<mã nội dung H5P>",
 * tạo bằng 09_CongNghe/moodle/build/cau_hoi_video_on_tap.php).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class stars {

    /**
     * Đồng bộ sao cho một video.
     *
     * @return int số sao vừa cộng
     */
    public static function sync_video_questions(int $userid, int $cmid): int {
        global $DB;
        $dbman = $DB->get_manager();
        if (!$dbman->table_exists('interactivevideo_completion')) {
            return 0;
        }
        // Cột "cmid" của bảng tiến độ video tương tác thực ra lưu mã bản ghi interactivevideo (instance), không phải mã hoạt động.
        $instance = (int) $DB->get_field('course_modules', 'instance', ['id' => $cmid]);
        $completion = $DB->get_record_select('interactivevideo_completion', 'userid = ? AND cmid IN (?, ?)',
            [$userid, $instance, $cmid], 'id, completeditems, completiondetails', IGNORE_MULTIPLE);
        if (!$completion) {
            return 0;
        }
        $completed = json_decode((string) $completion->completeditems, true) ?: [];
        if (!$completed) {
            return 0;
        }
        $details = [];
        foreach ((json_decode((string) $completion->completiondetails, true) ?: []) as $entry) {
            $entry = is_string($entry) ? json_decode($entry, true) : $entry;
            if (is_array($entry) && isset($entry['id'])) {
                $details[(int) $entry['id']] = $entry;
            }
        }
        [$insql, $params] = $DB->get_in_or_equal(array_map('intval', $completed));
        $items = $DB->get_records_select('interactivevideo_items', "id $insql AND type = 'contentbank'", $params, '', 'id, xp, contentid');
        $cards = self::bank_questions(array_map(fn($i) => 'ivq-' . (int) $i->contentid, $items));
        $earned = 0;
        foreach ($items as $item) {
            $correct = self::is_correct($details[$item->id] ?? null, $item);
            $qid = $cards['ivq-' . (int) $item->contentid] ?? 0;
            // Sao chỉ cho lần làm đầu: câu đã có thẻ ôn nghĩa là đã ghi nhận lần làm trước, làm lại đúng không thêm sao.
            $first = $qid ? srs::add_card($userid, $qid, $correct) : true;
            if ($correct && $first && state::award_stars($userid, util::stars_per_correct(), 'ivq', (int) $item->id)) {
                $earned += util::stars_per_correct();
            }
        }
        return $earned;
    }

    /**
     * Câu trong video trả lời đúng hay sai. Video tương tác ghi đủ XP kể cả khi sai, nên đọc điểm H5P "đạt/tối đa"
     * trong reportView ("##giờ|thời lượng|1/1|biểu tượng|xp"); không có thì mới dựa vào XP.
     */
    public static function is_correct(?array $detail, \stdClass $item): bool {
        if ($detail && preg_match('~\|(\d+(?:\.\d+)?)/(\d+(?:\.\d+)?)\|~', (string) ($detail['reportView'] ?? ''), $m)) {
            return (float) $m[2] > 0 && (float) $m[1] + 0.001 >= (float) $m[2];
        }
        $got = isset($detail['xp']) ? (float) $detail['xp'] : null;
        return (float) $item->xp <= 0 || ($got !== null && $got + 0.001 >= (float) $item->xp);
    }

    /**
     * Gỡ sao đã cộng nhầm cho câu video trả lời sai (trước khi sửa cách đọc đúng/sai): trừ sao, gỡ điểm tháng đi kèm,
     * và cho câu đó gặp lại sau 10 phút. Chạy lại nhiều lần được.
     *
     * @return int số dòng sao đã gỡ
     */
    public static function revoke_wrong(): int {
        global $DB;
        if (!$DB->get_manager()->table_exists('interactivevideo_completion')) {
            return 0;
        }
        $sql = "SELECT s.id, s.userid, s.amount, s.refid, i.xp, i.contentid, i.annotationid
                  FROM {local_edtech_stars} s
                  JOIN {interactivevideo_items} i ON i.id = s.refid
                 WHERE s.reason = 'ivq'";
        $revoked = 0;
        foreach ($DB->get_records_sql($sql) as $row) {
            $completion = $DB->get_record('interactivevideo_completion', ['userid' => $row->userid, 'cmid' => $row->annotationid],
                'id, completiondetails', IGNORE_MULTIPLE);
            $detail = null;
            foreach ((json_decode((string) ($completion->completiondetails ?? ''), true) ?: []) as $entry) {
                $entry = is_string($entry) ? json_decode($entry, true) : $entry;
                if (is_array($entry) && (int) ($entry['id'] ?? 0) === (int) $row->refid) {
                    $detail = $entry;
                }
            }
            if (!$detail || self::is_correct($detail, $row)) {
                continue;
            }
            $DB->delete_records('local_edtech_stars', ['id' => $row->id]);
            $DB->delete_records('local_edtech_points', ['userid' => $row->userid, 'reason' => 'star', 'refid' => $row->id]);
            $st = state::get((int) $row->userid);
            $st->stars = max(0, (int) $st->stars - (int) $row->amount);
            state::save($st);
            $qid = self::bank_questions(['ivq-' . (int) $row->contentid])['ivq-' . (int) $row->contentid] ?? 0;
            if ($qid) {
                $DB->set_field_select('local_edtech_srs', 'due', time() + 600, 'userid = ? AND questionid = ? AND reps = 0',
                    [$row->userid, $qid]);
            }
            $revoked++;
        }
        return $revoked;
    }

    /**
     * Mã câu hỏi (phiên bản mới nhất) trong ngân hàng theo idnumber.
     *
     * @param string[] $idnumbers
     * @return array<string, int> idnumber => questionid
     */
    protected static function bank_questions(array $idnumbers): array {
        global $DB;
        if (!$idnumbers) {
            return [];
        }
        [$insql, $params] = $DB->get_in_or_equal(array_values(array_unique($idnumbers)));
        $rows = $DB->get_records_sql("SELECT qv.questionid, qbe.idnumber, qv.version
                                        FROM {question_bank_entries} qbe
                                        JOIN {question_versions} qv ON qv.questionbankentryid = qbe.id
                                       WHERE qbe.idnumber $insql
                                    ORDER BY qv.version ASC", $params);
        $map = [];
        foreach ($rows as $row) {
            $map[$row->idnumber] = (int) $row->questionid;
        }
        return $map;
    }
}
