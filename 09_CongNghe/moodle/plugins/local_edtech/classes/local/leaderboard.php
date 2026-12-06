<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Bảng xếp hạng tháng: một bảng chung cho mọi lộ trình, xếp theo điểm tháng (xem points), ngày 1 về 0.
 *
 * Thứ tự: điểm tháng cao hơn xếp trên; bằng điểm thì chuỗi hiện tại dài hơn; vẫn bằng thì ai đạt số điểm đó sớm hơn.
 * Bảng vàng: kỷ lục chuỗi từ trước đến nay, chỉ để vinh danh, không tính thưởng.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class leaderboard {

    /** Điều kiện "học viên đang học của khoá" (giáo viên không có quyền này nên không lọt vào bảng). */
    protected static function enrolled(int $courseid): ?array {
        $context = \context_course::instance($courseid, IGNORE_MISSING);
        if (!$context) {
            return null;
        }
        return get_enrolled_sql($context, 'moodle/course:isincompletionreports', 0, true);
    }

    /**
     * Bảng của khoảng [from, to), đã xếp hạng; chỉ gồm người có điểm.
     *
     * @return array<int, \stdClass> theo thứ hạng
     */
    public static function rows(int $from, int $to, int $courseid = 0): array {
        global $DB;
        $courseid = $courseid ?: util::courseid();
        if (!$enrolled = self::enrolled($courseid)) {
            return [];
        }
        [$esql, $eparams] = $enrolled;
        $userfields = \core_user\fields::for_userpic()->get_sql('u', false, '', '', false)->selects;
        $sql = "SELECT $userfields, COALESCE(s.streak, 0) AS streak, COALESCE(s.beststreak, 0) AS beststreak, s.path,
                       p.pts, p.lastat
                  FROM {user} u
                  JOIN ($esql) je ON je.id = u.id
                  JOIN (SELECT userid, SUM(points) AS pts, MAX(timecreated) AS lastat
                          FROM {local_edtech_points}
                         WHERE timecreated >= :pfrom AND timecreated < :pto
                      GROUP BY userid) p ON p.userid = u.id
             LEFT JOIN {local_edtech_state} s ON s.userid = u.id
                 WHERE u.deleted = 0 AND u.suspended = 0 AND p.pts > 0";
        $rows = array_values($DB->get_records_sql($sql, $eparams + ['pfrom' => $from, 'pto' => $to]));
        usort($rows, function($a, $b) {
            return [(int) $b->pts, (int) $b->streak, (int) $a->lastat] <=> [(int) $a->pts, (int) $a->streak, (int) $b->lastat]
                ?: strcmp(\core_text::strtolower($a->firstname), \core_text::strtolower($b->firstname));
        });
        foreach ($rows as $i => $row) {
            $row->rank = $i + 1;
        }
        return $rows;
    }

    /** Bảng của tháng ($offset = -1 là tháng trước). */
    public static function month(int $offset = 0, int $courseid = 0): array {
        return self::rows(points::month_start($offset), points::month_start($offset + 1), $courseid);
    }

    /** Thứ hạng tháng này của một người (0 nếu chưa có điểm). */
    public static function rank_of(int $userid, int $courseid = 0): int {
        foreach (self::month(0, $courseid) as $row) {
            if ((int) $row->id === $userid) {
                return (int) $row->rank;
            }
        }
        return 0;
    }

    /**
     * Bảng vàng: kỷ lục chuỗi dài nhất của học viên đang học.
     *
     * @return array<int, \stdClass>
     */
    public static function hall_of_fame(int $limit = 10, int $courseid = 0): array {
        global $DB;
        $courseid = $courseid ?: util::courseid();
        if (!$enrolled = self::enrolled($courseid)) {
            return [];
        }
        [$esql, $eparams] = $enrolled;
        $userfields = \core_user\fields::for_userpic()->get_sql('u', false, '', '', false)->selects;
        $sql = "SELECT $userfields, s.beststreak, s.streak
                  FROM {user} u
                  JOIN ($esql) je ON je.id = u.id
                  JOIN {local_edtech_state} s ON s.userid = u.id
                 WHERE u.deleted = 0 AND u.suspended = 0 AND s.beststreak > 0
              ORDER BY s.beststreak DESC, s.streak DESC, u.firstname ASC";
        $rows = array_values($DB->get_records_sql($sql, $eparams, 0, $limit));
        foreach ($rows as $i => $row) {
            $row->rank = $i + 1;
        }
        return $rows;
    }

    /**
     * Người tiến bộ nhất của tháng: tăng điểm nhiều nhất so với tháng trước, không tính những người đã vào top
     * và người chưa đạt mức điểm tối thiểu (cài đặt improvedmin).
     *
     * @param int $offset tháng xét (-1 = tháng vừa qua)
     * @param int[] $exclude mã người dùng bỏ qua
     * @return \stdClass|null dòng bảng tháng, thêm prev (điểm tháng trước) và gain
     */
    public static function most_improved(int $offset, array $exclude, int $courseid = 0): ?\stdClass {
        global $DB;
        $from = points::month_start($offset - 1);
        $to = points::month_start($offset);
        $prev = $DB->get_records_sql_menu('SELECT userid, SUM(points) FROM {local_edtech_points}
                                            WHERE timecreated >= ? AND timecreated < ? GROUP BY userid', [$from, $to]);
        $best = null;
        $min = util::setting('improvedmin', 50);
        foreach (self::month($offset, $courseid) as $row) {
            if (in_array((int) $row->id, $exclude, true) || (int) $row->pts < $min) {
                continue;
            }
            $row->prev = (int) ($prev[$row->id] ?? 0);
            $row->gain = (int) $row->pts - $row->prev;
            if ($row->gain > 0 && (!$best || $row->gain > $best->gain)) {
                $best = $row;
            }
        }
        return $best;
    }

    /**
     * Dữ liệu cho ô ở cột phải: top N tháng này và dòng của chính mình (kể cả khi chưa có điểm).
     *
     * @return array
     */
    public static function export(int $userid, int $limit = 5, int $courseid = 0): array {
        global $OUTPUT;
        $rows = self::month(0, $courseid);
        $out = [];
        $me = null;
        foreach ($rows as $row) {
            $isme = (int) $row->id === $userid;
            $item = [
                'rank' => (int) $row->rank,
                'name' => fullname($row),
                'avatar' => $OUTPUT->user_picture($row, ['size' => 64, 'link' => false, 'alttext' => false, 'class' => 'edtech-lb-pic']),
                'points' => (int) $row->pts,
                'streak' => (int) $row->streak,
                'isme' => $isme,
                'top3' => $row->rank <= 3,
                'medal' => $row->rank <= 3,
            ];
            if ($row->rank <= $limit) {
                $out[] = $item;
            } else if ($isme) {
                $me = $item;
            }
        }
        return [
            'monthlabel' => points::month_label(points::month_start()),
            'rows' => $out,
            'me' => $me,
            'hasme' => $me !== null,
            'count' => count($rows),
            'empty' => empty($rows),
        ];
    }
}
