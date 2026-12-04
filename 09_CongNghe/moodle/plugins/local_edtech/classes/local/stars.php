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
