<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * XP: thành tích học (sao là "tiền" để tiêu, XP thì không tiêu). Bảng xếp hạng tính XP trong tháng, cấp độ tính tổng XP.
 *
 * Luật (đổi số trong cài đặt plugin):
 *  - day: ngày giữ được chuỗi theo mục tiêu lộ trình của mình +5 (lộ trình Tự do: học đủ 5 phút).
 *  - star: mỗi sao từ câu đúng lần đầu / đúng hết bài kiểm tra / câu video +1 (sao ôn tập không có XP).
 *  - retry: làm lại bài kiểm tra, đúng câu lần đầu làm sai +5 (không sao, mỗi câu một lần).
 *  - lesson: hoàn thành một bài, gồm nộp sản phẩm (huy hiệu Sao bạc) +50.
 *  - module: hoàn thành một module (huy hiệu vàng) +50.
 *  - course: hoàn thành khoá +100.  best: giáo viên trao "Thiết kế xuất sắc" +100.
 * Ôn tập nhanh: +1 sao mỗi thẻ (tối đa 10 sao/ngày), không có XP. Huy hiệu thành tích (chuỗi, chăm ôn) không có XP.
 * Bảng tháng cộng các dòng có timecreated trong tháng, nên ngày 1 mọi người tự về 0.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class points {

    /** Huy hiệu có XP: tên bắt đầu bằng chữ này => loại XP. */
    const BADGEXP = [
        'Sao bạc' => 'lesson',
        'Huy hiệu vàng' => 'module',
        'Hoàn thành khóa học' => 'course',
        'Thiết kế xuất sắc' => 'best',
    ];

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
            'day' => util::setting('ptsday', 5),
            'star' => util::setting('ptsperstar', 1),
            'lesson' => util::setting('ptslesson', 50),
            'module' => util::setting('ptsmodule', 50),
            'course' => util::setting('ptscourse', 100),
            'best' => util::setting('ptsbest', 100),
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

    /** Loại XP của một huy hiệu khoá chính ('' nếu huy hiệu không kèm XP). */
    public static function badge_reason(\stdClass $badge): string {
        if ((int) $badge->courseid !== util::courseid()) {
            return '';
        }
        foreach (self::BADGEXP as $prefix => $reason) {
            if (\core_text::strpos((string) $badge->name, $prefix) === 0) {
                return $reason;
            }
        }
        return '';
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
        $sum = fn(array $keys) => array_sum(array_map(fn($k) => (int) ($rows[$k] ?? 0), $keys));
        return ['day' => $sum(['day']), 'star' => $sum(['star', 'retry']), 'lesson' => $sum(['lesson', 'module', 'course', 'best'])];
    }

    /** Tính lại XP đã ghi theo mức hiện tại (khi đổi luật), rồi ghi bù phần còn thiếu. */
    public static function rescale(): void {
        global $DB;
        foreach (['day', 'lesson', 'module', 'course', 'best', 'retry'] as $reason) {
            $DB->set_field('local_edtech_points', 'points', self::value($reason), ['reason' => $reason]);
        }
        $DB->delete_records_select('local_edtech_points', 'points <= 0');
        self::backfill();
    }

    /** Ghi bù XP từ dữ liệu đã có (ngày học, sổ sao, huy hiệu). Chạy lại nhiều lần vẫn không cộng trùng. */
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
        $rs = $DB->get_recordset_select('local_edtech_stars', "amount > 0 AND reason <> 'srsrev'", null, '',
            'id, userid, amount, timecreated');
        foreach ($rs as $s) {
            self::award((int) $s->userid, 'star', (int) $s->id, (int) $s->amount * self::value('star'), (int) $s->timecreated);
        }
        $rs->close();
        $sql = "SELECT bi.id, bi.userid, bi.badgeid, bi.dateissued, b.name, b.courseid
                  FROM {badge_issued} bi JOIN {badge} b ON b.id = bi.badgeid
                 WHERE b.courseid = ?";
        $rs = $DB->get_recordset_sql($sql, [util::courseid()]);
        foreach ($rs as $b) {
            $reason = self::badge_reason($b);
            if ($reason) {
                self::award((int) $b->userid, $reason, (int) $b->badgeid, self::value($reason), (int) $b->dateissued);
            }
        }
        $rs->close();
    }
}
