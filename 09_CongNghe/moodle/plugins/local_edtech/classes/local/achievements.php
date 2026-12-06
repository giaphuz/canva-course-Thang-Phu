<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Huy hiệu thành tích (thói quen học), tự trao, không kèm XP: chuỗi 7 ngày, chuỗi 30 ngày, chăm ôn tập.
 * Huy hiệu tạo bằng 09_CongNghe/moodle/build/huy_hieu_thanh_tich.php (tên phải khớp các hằng dưới đây).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class achievements {

    /** Tên huy hiệu. */
    const STREAK7 = 'Chuỗi 7 ngày học';
    /** Tên huy hiệu. */
    const STREAK30 = 'Chuỗi 30 ngày học';
    /** Tên huy hiệu. */
    const REVIEW = 'Chăm ôn tập';

    /** Số lượt ôn (có sao) cần để nhận "Chăm ôn tập". */
    const REVIEWNEED = 50;

    /** Trao một huy hiệu thành tích của khoá chính nếu chưa có. */
    public static function give(int $userid, string $name): bool {
        global $DB, $CFG;
        require_once($CFG->libdir . '/badgeslib.php');
        $id = $DB->get_field_select('badge', 'id', 'courseid = ? AND name = ? AND status IN (1, 3)',
            [util::courseid(), $name], IGNORE_MULTIPLE);
        if (!$id) {
            return false;
        }
        $badge = new \badge($id);
        if ($badge->is_issued($userid)) {
            return false;
        }
        $badge->issue($userid);
        return true;
    }

    /** Sau khi giữ chuỗi: kỷ lục chuỗi đạt mốc thì trao huy hiệu. */
    public static function check_streak(int $userid, int $best): void {
        if ($best >= 7) {
            self::give($userid, self::STREAK7);
        }
        if ($best >= 30) {
            self::give($userid, self::STREAK30);
        }
    }

    /** Sau một lượt ôn có sao: đủ số lượt thì trao "Chăm ôn tập". */
    public static function check_review(int $userid): void {
        global $DB;
        if ($DB->count_records('local_edtech_stars', ['userid' => $userid, 'reason' => 'srsrev']) >= self::REVIEWNEED) {
            self::give($userid, self::REVIEW);
        }
    }
}
