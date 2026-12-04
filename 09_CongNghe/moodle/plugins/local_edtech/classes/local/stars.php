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
 * câu nào đạt trọn XP lần đầu được +10 sao (một lần duy nhất cho mỗi câu).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class stars {

    /**
     * Các câu hỏi H5P người học đã làm xong trong một video: mã mục => [xp, ok (đúng hết), time (mili giây)].
     * Đúng/sai nằm ở đoạn "điểm/tổng" của reportView (ví dụ "1/1"), không phải ở xp: câu sai vẫn được xp khi làm xong.
     * Thiếu đoạn điểm thì coi là chưa đúng.
     */
    public static function video_results(int $userid, int $cmid): array {
        global $DB;
        if (!$DB->get_manager()->table_exists('interactivevideo_completion')) {
            return [];
        }
        // Cột "cmid" của bảng tiến độ video tương tác thực ra lưu mã bản ghi interactivevideo (instance), không phải mã hoạt động.
        $instance = (int) $DB->get_field('course_modules', 'instance', ['id' => $cmid]);
        $completion = $DB->get_record_select('interactivevideo_completion', 'userid = ? AND cmid IN (?, ?)',
            [$userid, $instance, $cmid], 'id, completeditems, completiondetails', IGNORE_MULTIPLE);
        if (!$completion) {
            return [];
        }
        $completed = json_decode((string) $completion->completeditems, true) ?: [];
        if (!$completed) {
            return [];
        }
        $details = [];
        foreach ((json_decode((string) $completion->completiondetails, true) ?: []) as $entry) {
            $entry = is_string($entry) ? json_decode($entry, true) : $entry;
            if (is_array($entry) && isset($entry['id'])) {
                $details[(int) $entry['id']] = $entry;
            }
        }
        [$insql, $params] = $DB->get_in_or_equal(array_map('intval', $completed));
        $items = $DB->get_records_select('interactivevideo_items', "id $insql AND type = 'contentbank'", $params, '', 'id, xp');
        $out = [];
        foreach ($items as $item) {
            $entry = $details[$item->id] ?? [];
            $ok = false;
            foreach (explode('|', (string) ($entry['reportView'] ?? '')) as $part) {
                if (preg_match('~^\s*(\d+)\s*/\s*(\d+)\s*$~', $part, $m)) {
                    $ok = (int) $m[2] > 0 && (int) $m[1] >= (int) $m[2];
                    break;
                }
            }
            $out[(int) $item->id] = [
                'xp' => isset($entry['xp']) ? (float) $entry['xp'] : null,
                'ok' => $ok,
                'time' => (int) ($entry['timecompleted'] ?? 0),
                'itemxp' => (float) $item->xp,
            ];
        }
        return $out;
    }

    /**
     * Đưa câu hỏi video vừa làm vào bộ ôn tập. Câu làm xong trong vài phút gần đây là "mới": trả về để hỏi độ khó ngay.
     * Câu làm từ trước (đồng bộ bù) vào bộ ôn tập lặng lẽ, giữ lịch mặc định.
     *
     * @return array danh sách thẻ mới: id, question, ok, grades
     */
    public static function sync_video_cards(int $userid, int $cmid): array {
        global $DB;
        $fresh = [];
        $results = self::video_results($userid, $cmid);
        foreach ($results as $itemid => $res) {
            $created = srs::add_card($userid, $itemid, $res['ok'], srs::SRC_VIDEO);
            if (!$created || $res['time'] < (time() - 600) * 1000) {
                continue;
            }
            $card = $DB->get_record('local_edtech_srs', ['userid' => $userid, 'source' => srs::SRC_VIDEO, 'questionid' => $itemid]);
            $data = $card ? srs::export($card) : null;
            if ($data) {
                $fresh[] = ['id' => $data['id'], 'question' => $data['question'], 'ok' => (bool) $res['ok'], 'grades' => $data['grades']];
            }
        }
        return $fresh;
    }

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
        $items = $DB->get_records_select('interactivevideo_items', "id $insql AND type = 'contentbank'", $params, '', 'id, xp');
        $earned = 0;
        foreach ($items as $item) {
            $got = isset($details[$item->id]['xp']) ? (float) $details[$item->id]['xp'] : null;
            $full = (float) $item->xp <= 0 || ($got !== null && $got + 0.001 >= (float) $item->xp);
            if ($full && state::award_stars($userid, util::stars_per_correct(), 'ivq', (int) $item->id)) {
                $earned += util::stars_per_correct();
            }
        }
        return $earned;
    }
}
