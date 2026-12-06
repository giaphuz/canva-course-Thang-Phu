<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Điểm xếp hạng tháng.
 *
 * Luật (đổi số trong cài đặt plugin):
 *  - day: ngày giữ được chuỗi theo mục tiêu lộ trình của mình +10 (lộ trình Tự do: học đủ 5 phút).
 *  - star: mỗi sao kiếm được +1 (đổi thẻ bảo vệ không trừ điểm).
 *  - lesson: hoàn thành một bài (nhận huy hiệu Sao bạc) +20.
 *  - retry: làm lại bài kiểm tra, đúng câu lần đầu làm sai +5 (không sao, mỗi câu một lần).
 * Ôn tập nhanh (ôn thẻ) không có điểm.
 * Bảng tháng cộng các dòng có timecreated trong tháng, nên ngày 1 mọi người tự về 0.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class points {

    /** Huy hiệu bài học có tên bắt đầu bằng chữ này. */
    const LESSONBADGE = 'Sao bạc';

    /** Cấp độ theo tổng điểm tích luỹ từ trước đến nay (không về 0): [điểm cần, tên]. */
    const LEVELS = [
        [0, 'Tập sự'], [100, 'Học việc'], [250, 'Thợ Canva'], [500, 'Thợ lành nghề'],
        [900, 'Nhà thiết kế'], [1400, 'Chuyên gia'], [2000, 'Bậc thầy Canva'],
    ];

    /**
     * Cấp độ của một người.
     *
     * @return array{lvl: int, name: string, total: int, next: int, tonext: int, percent: int, max: bool, nextname: string}
     */
    public static function level(int $userid): array {
        global $DB;
        $total = (int) $DB->get_field_sql('SELECT COALESCE(SUM(points), 0) FROM {local_edtech_points} WHERE userid = ?', [$userid]);
        $i = 0;
        foreach (self::LEVELS as $k => [$need]) {
            if ($total >= $need) {
                $i = $k;
            }
        }
        $floor = self::LEVELS[$i][0];
        $max = !isset(self::LEVELS[$i + 1]);
        $next = $max ? $floor : self::LEVELS[$i + 1][0];
        return [
            'lvl' => $i + 1,
            'name' => self::LEVELS[$i][1],
            'total' => $total,
            'next' => $next,
            'tonext' => max(0, $next - $total),
            'percent' => $max ? 100 : (int) floor(100 * ($total - $floor) / max(1, $next - $floor)),
            'max' => $max,
            'nextname' => $max ? '' : self::LEVELS[$i + 1][1],
        ];
    }

    /** Điểm cho từng loại. */
    public static function value(string $reason): int {
        return match ($reason) {
            'day' => util::setting('ptsday', 10),
            'star' => util::setting('ptsperstar', 1),
            'lesson' => util::setting('ptslesson', 20),
            'retry' => util::setting('ptsretry', 5),
            default => 0,
        };
    }

    /**
     * Cộng điểm một lần cho mỗi (lý do, mã tham chiếu).
     *
     * @return bool true nếu vừa cộng
     */
    public static function award(int $userid, string $reason, int $refid, int $points, ?int $time = null): bool {
        global $DB;
        if ($points <= 0 || $DB->record_exists('local_edtech_points', ['userid' => $userid, 'reason' => $reason, 'refid' => $refid])) {
            return false;
        }
        try {
            $DB->insert_record('local_edtech_points', (object) [
                'userid' => $userid, 'reason' => $reason, 'refid' => $refid, 'points' => $points,
                'timecreated' => $time ?? time(),
            ]);
        } catch (\dml_write_exception $e) {
            return false;
        }
        return true;
    }

    /** Huy hiệu này có phải huy hiệu hoàn thành một bài của khoá chính không. */
    public static function is_lesson_badge(\stdClass $badge): bool {
        return (int) $badge->courseid === util::courseid()
            && \core_text::strpos((string) $badge->name, self::LESSONBADGE) === 0;
    }

    /** Đầu tháng (00:00 ngày 1, giờ máy chủ); $offset = -1 là tháng trước, 1 là tháng sau. */
    public static function month_start(int $offset = 0, ?int $time = null): int {
        $dt = new \DateTime('@' . ($time ?? time()));
        $dt->setTimezone(\core_date::get_server_timezone_object());
        $dt->modify('first day of this month')->setTime(0, 0);
        if ($offset) {
            $dt->modify(($offset > 0 ? '+' : '') . $offset . ' month');
        }
        return $dt->getTimestamp();
    }

    /** Nhãn tháng, ví dụ "12/2026". */
    public static function month_label(int $start): string {
        $dt = new \DateTime('@' . $start);
        $dt->setTimezone(\core_date::get_server_timezone_object());
        return $dt->format('m/Y');
    }

    /** Tổng điểm của một người trong khoảng [from, to). */
    public static function total(int $userid, int $from, int $to): int {
        global $DB;
        return (int) $DB->get_field_sql('SELECT COALESCE(SUM(points), 0) FROM {local_edtech_points}
                                          WHERE userid = ? AND timecreated >= ? AND timecreated < ?', [$userid, $from, $to]);
    }

    /** Điểm tháng này theo từng loại, cho thẻ "bạn đang ở đâu". */
    public static function breakdown(int $userid, int $from, int $to): array {
        global $DB;
        $rows = $DB->get_records_sql_menu('SELECT reason, SUM(points) FROM {local_edtech_points}
                                            WHERE userid = ? AND timecreated >= ? AND timecreated < ? GROUP BY reason',
            [$userid, $from, $to]);
        return ['day' => (int) ($rows['day'] ?? 0), 'star' => (int) ($rows['star'] ?? 0) + (int) ($rows['retry'] ?? 0),
            'lesson' => (int) ($rows['lesson'] ?? 0)];
    }

    /** Ghi bù điểm từ dữ liệu đã có (ngày học, sổ sao, huy hiệu bài). Chạy lại nhiều lần vẫn không cộng trùng. */
    public static function backfill(): void {
        global $DB;
        $paths = $DB->get_records_menu('local_edtech_state', null, '', 'userid, path');
        $tz = \core_date::get_server_timezone_object();
        $rs = $DB->get_recordset('local_edtech_day', ['earned' => 1], '', 'id, userid, day, seconds');
        foreach ($rs as $d) {
            if ((int) $d->seconds < util::threshold_seconds((string) ($paths[$d->userid] ?? ''))) {
                continue;
            }
            $dt = \DateTime::createFromFormat('Ymd H:i:s', $d->day . ' 12:00:00', $tz);
            self::award((int) $d->userid, 'day', (int) $d->day, self::value('day'), $dt ? $dt->getTimestamp() : time());
        }
        $rs->close();
        $rs = $DB->get_recordset_select('local_edtech_stars', 'amount > 0', null, '', 'id, userid, amount, timecreated');
        foreach ($rs as $s) {
            self::award((int) $s->userid, 'star', (int) $s->id, (int) $s->amount * self::value('star'), (int) $s->timecreated);
        }
        $rs->close();
        $sql = "SELECT bi.id, bi.userid, bi.badgeid, bi.dateissued
                  FROM {badge_issued} bi JOIN {badge} b ON b.id = bi.badgeid
                 WHERE b.courseid = ? AND " . $DB->sql_like('b.name', '?');
        $rs = $DB->get_recordset_sql($sql, [util::courseid(), self::LESSONBADGE . '%']);
        foreach ($rs as $b) {
            self::award((int) $b->userid, 'lesson', (int) $b->badgeid, self::value('lesson'), (int) $b->dateissued);
        }
        $rs->close();
    }
}
