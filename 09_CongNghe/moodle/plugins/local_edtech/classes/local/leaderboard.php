<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Bảng xếp hạng theo lộ trình.
 *
 * Thứ tự: chuỗi dài hơn xếp trên; bằng chuỗi thì ai dùng ít thẻ bảo vệ hơn xếp trên;
 * vẫn bằng thì nhiều huy hiệu hơn xếp trên; cuối cùng theo tên A-Z.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class leaderboard {

    /**
     * Toàn bộ bảng của một lộ trình, đã xếp hạng.
     *
     * @return array<int, \stdClass> theo thứ hạng
     */
    public static function rows(string $path, int $courseid = 0): array {
        global $DB;
        $courseid = $courseid ?: util::courseid();
        $context = \context_course::instance($courseid, IGNORE_MISSING);
        if (!$context) {
            return [];
        }
        // Chỉ học viên đang học (giáo viên không có quyền này nên không lọt vào bảng).
        [$esql, $eparams] = get_enrolled_sql($context, 'moodle/course:isincompletionreports', 0, true);
        $userfields = \core_user\fields::for_userpic()->get_sql('u', false, '', '', false)->selects;
        $sql = "SELECT $userfields, s.streak, s.freezesused, s.stars, s.beststreak,
                       (SELECT COUNT(1) FROM {badge_issued} bi JOIN {badge} b ON b.id = bi.badgeid
                         WHERE bi.userid = u.id AND b.courseid = :cid) AS badges
                  FROM {user} u
                  JOIN ($esql) je ON je.id = u.id
                  JOIN {local_edtech_state} s ON s.userid = u.id
                 WHERE s.path = :path AND u.deleted = 0 AND u.suspended = 0";
        $params = $eparams + ['cid' => $courseid, 'path' => $path];
        $rows = array_values($DB->get_records_sql($sql, $params));
        usort($rows, function($a, $b) {
            return [(int) $b->streak, (int) $a->freezesused, (int) $b->badges]
                <=> [(int) $a->streak, (int) $b->freezesused, (int) $a->badges]
                ?: strcmp(\core_text::strtolower($a->firstname), \core_text::strtolower($b->firstname))
                ?: strcmp(\core_text::strtolower($a->lastname), \core_text::strtolower($b->lastname));
        });
        foreach ($rows as $i => $row) {
            $row->rank = $i + 1;
        }
        return $rows;
    }

    /** Thứ hạng của một người trong bảng lộ trình của họ (0 nếu không có trong bảng). */
    public static function rank_of(int $userid, string $path, int $courseid = 0): int {
        foreach (self::rows($path, $courseid) as $row) {
            if ((int) $row->id === $userid) {
                return (int) $row->rank;
            }
        }
        return 0;
    }

    /**
     * Dữ liệu cho giao diện: top N và dòng của chính mình nếu ngoài top.
     *
     * @return array
     */
    public static function export(string $path, int $userid, int $limit = 5, int $courseid = 0): array {
        global $OUTPUT, $PAGE;
        $rows = self::rows($path, $courseid);
        $out = [];
        $me = null;
        foreach ($rows as $row) {
            $isme = (int) $row->id === $userid;
            $item = [
                'rank' => (int) $row->rank,
                'name' => fullname($row),
                'avatar' => $OUTPUT->user_picture($row, ['size' => 64, 'link' => false, 'alttext' => false, 'class' => 'edtech-lb-pic']),
                'streak' => (int) $row->streak,
                'badges' => (int) $row->badges,
                'freezesused' => (int) $row->freezesused,
                'isme' => $isme,
                'top3' => $row->rank <= 3,
                'medal' => ['1' => '🥇', '2' => '🥈', '3' => '🥉'][(string) $row->rank] ?? '',
            ];
            if ($row->rank <= $limit) {
                $out[] = $item;
            } else if ($isme) {
                $me = $item;
            }
        }
        return [
            'path' => $path,
            'pathlabel' => util::path_label($path),
            'rows' => $out,
            'me' => $me,
            'hasme' => $me !== null,
            'count' => count($rows),
            'empty' => empty($rows),
        ];
    }
}
