<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Chuỗi ngày học, sao và thẻ bảo vệ.
 *
 * Luật:
 *  - Mỗi ngày học đủ 50% thời gian mục tiêu của lộ trình thì được giữ chuỗi (lộ trình Tự do: học đủ 5 phút).
 *  - Ngày bỏ lỡ: dùng 1 thẻ bảo vệ nếu còn, hết thẻ thì chuỗi về 0.
 *  - Sao: +10 cho mỗi câu đúng ở lần làm đầu tiên, +10 nếu đúng hết lần đầu. Ôn tập không có sao.
 *  - Thẻ bảo vệ: 100 sao/thẻ, giữ tối đa 2 thẻ.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class state {

    /** Lấy (hoặc tạo) bản ghi trạng thái của một người. */
    public static function get(int $userid): \stdClass {
        global $DB;
        $rec = $DB->get_record('local_edtech_state', ['userid' => $userid]);
        if ($rec) {
            return $rec;
        }
        $rec = (object) [
            'userid' => $userid, 'path' => '', 'nextpath' => '', 'nextpathday' => 0, 'pathchanged' => 0, 'stars' => 0, 'freezes' => 0, 'freezesused' => 0,
            'streak' => 0, 'beststreak' => 0, 'lastday' => 0, 'role' => '', 'rolestatus' => '',
            'prefs' => '', 'timecreated' => time(), 'timemodified' => time(),
        ];
        try {
            $rec->id = $DB->insert_record('local_edtech_state', $rec);
        } catch (\dml_write_exception $e) {
            // Hai yêu cầu cùng lúc: bản kia đã tạo trước.
            $rec = $DB->get_record('local_edtech_state', ['userid' => $userid], '*', MUST_EXIST);
        }
        return $rec;
    }

    /** Lưu trạng thái. */
    public static function save(\stdClass $st): void {
        global $DB;
        $st->timemodified = time();
        $DB->update_record('local_edtech_state', $st);
    }

    /** Bản ghi một ngày của một người (tạo nếu chưa có). */
    public static function get_day(int $userid, int $day): \stdClass {
        global $DB;
        $rec = $DB->get_record('local_edtech_day', ['userid' => $userid, 'day' => $day]);
        if ($rec) {
            return $rec;
        }
        $rec = (object) ['userid' => $userid, 'day' => $day, 'seconds' => 0, 'earned' => 0, 'frozen' => 0, 'lastbeat' => 0];
        try {
            $rec->id = $DB->insert_record('local_edtech_day', $rec);
        } catch (\dml_write_exception $e) {
            $rec = $DB->get_record('local_edtech_day', ['userid' => $userid, 'day' => $day], '*', MUST_EXIST);
        }
        return $rec;
    }

    /**
     * Chốt những ngày bị bỏ lỡ (từ sau ngày giữ chuỗi gần nhất tới hôm qua):
     * mỗi ngày bỏ lỡ dùng một thẻ bảo vệ; hết thẻ thì chuỗi về 0.
     *
     * @return array{changed: bool, used: int, reset: bool}
     */
    public static function settle(\stdClass $st, int $today): array {
        $result = ['changed' => false, 'used' => 0, 'reset' => false];
        if ($st->streak <= 0 || empty($st->lastday)) {
            return $result;
        }
        $yesterday = util::dayshift($today, -1);
        $day = util::dayshift((int) $st->lastday, 1);
        while ($day <= $yesterday) {
            if ($st->freezes > 0) {
                $st->freezes--;
                $st->freezesused++;
                $rec = self::get_day($st->userid, $day);
                $rec->frozen = 1;
                self::update_day($rec);
                $st->lastday = $day;
                $result['used']++;
            } else {
                $st->streak = 0;
                $st->lastday = $yesterday;
                $result['reset'] = true;
                break;
            }
            $result['changed'] = true;
            $day = util::dayshift($day, 1);
        }
        if ($result['reset']) {
            $result['changed'] = true;
        }
        return $result;
    }

    /** Ghi một ngày. */
    protected static function update_day(\stdClass $rec): void {
        global $DB;
        $DB->update_record('local_edtech_day', $rec);
    }

    /**
     * Cộng thời gian học và cập nhật chuỗi.
     *
     * @param int $userid
     * @param int $seconds số giây vừa học (nhịp 30 giây), 0 khi chỉ đăng nhập
     * @return array dữ liệu hiển thị
     */
    public static function track(int $userid, int $seconds = 0): array {
        $today = util::daykey();
        $st = self::get($userid);
        $settle = self::settle($st, $today);
        $switched = self::apply_pending_path($st, $today);
        $changed = $settle['changed'] || $switched;

        $day = self::get_day($userid, $today);
        if ($seconds > 0) {
            $now = time();
            // Chống cộng trùng khi mở nhiều thẻ: nhịp cách nhau dưới 25 giây thì bỏ qua.
            if ($now - (int) $day->lastbeat >= 25) {
                // Không cộng quá thời gian thật đã trôi qua kể từ nhịp trước (chống gửi nhịp giả 60 giây mỗi 25 giây).
                $elapsed = $day->lastbeat ? $now - (int) $day->lastbeat : 30;
                $day->seconds += min($seconds, 60, $elapsed);
                $day->lastbeat = $now;
                self::update_day($day);
            }
        }

        $justearned = false;
        $need = util::threshold_seconds($st->path ?: 'free');
        if (!$day->earned && ($need === 0 || $day->seconds >= $need)) {
            $yesterday = util::dayshift($today, -1);
            if ((int) $st->lastday === $today) {
                $st->streak = max(1, (int) $st->streak);
            } else if ((int) $st->streak > 0 && (int) $st->lastday === $yesterday) {
                $st->streak = (int) $st->streak + 1;
            } else {
                $st->streak = 1;
            }
            $st->lastday = $today;
            $st->beststreak = max((int) $st->beststreak, (int) $st->streak);
            $day->earned = 1;
            self::update_day($day);
            $justearned = true;
            $changed = true;
            achievements::check_streak($userid, (int) $st->beststreak);
        }
        // Điểm tháng cho ngày học: cộng đúng lúc vừa giữ chuỗi.
        if ($justearned) {
            points::award($userid, 'day', $today, points::value('day'));
        }
        if ($changed) {
            self::save($st);
        }
        return self::summary($st, $day, $justearned, $settle);
    }

    /** Dữ liệu tóm tắt cho giao diện. */
    public static function summary(\stdClass $st, ?\stdClass $day = null, bool $justearned = false, array $settle = []): array {
        if ($day === null) {
            global $DB;
            $day = $DB->get_record('local_edtech_day', ['userid' => $st->userid, 'day' => util::daykey()])
                ?: (object) ['seconds' => 0, 'earned' => 0];
        }
        $path = $st->path ?: '';
        $need = util::threshold_seconds($path ?: 'free');
        $paths = util::paths();
        return [
            'streak' => (int) $st->streak,
            'beststreak' => (int) $st->beststreak,
            'stars' => (int) $st->stars,
            'freezes' => (int) $st->freezes,
            'maxfreezes' => util::max_freezes(),
            'freezeprice' => util::freeze_price(),
            'freezesused' => (int) $st->freezesused,
            'path' => $path,
            'pathlabel' => util::path_label($path),
            'nextpathlabel' => !empty($st->nextpath) ? util::path_label($st->nextpath) : '',
            'targetminutes' => (int) ($paths[$path]['target'] ?? 0),
            'needminutes' => (int) ceil($need / 60),
            'todayminutes' => (int) floor(($day->seconds ?? 0) / 60),
            'todayseconds' => (int) ($day->seconds ?? 0),
            'needseconds' => $need,
            'earnedtoday' => !empty($day->earned),
            'justearned' => $justearned,
            'freezesconsumed' => (int) ($settle['used'] ?? 0),
            'streakreset' => !empty($settle['reset']),
            'percent' => $need > 0 ? min(100, (int) round(100 * ($day->seconds ?? 0) / $need)) : (!empty($day->earned) ? 100 : 0),
        ];
    }

    /**
     * Cộng sao một lần cho mỗi (lý do, mã tham chiếu).
     *
     * @return bool true nếu đã cộng
     */
    public static function award_stars(int $userid, int $amount, string $reason, int $refid, bool $xp = true): bool {
        global $DB;
        if ($amount <= 0 || $DB->record_exists('local_edtech_stars', ['userid' => $userid, 'reason' => $reason, 'refid' => $refid])) {
            return false;
        }
        try {
            $id = $DB->insert_record('local_edtech_stars', (object) [
                'userid' => $userid, 'amount' => $amount, 'reason' => $reason, 'refid' => $refid, 'timecreated' => time(),
            ]);
        } catch (\dml_write_exception $e) {
            return false;
        }
        if ($xp) {
            points::award($userid, 'star', (int) $id, $amount * points::value('star'));
        }
        $st = self::get($userid);
        $st->stars += $amount;
        self::save($st);
        return true;
    }

    /**
     * Đổi sao lấy thẻ bảo vệ.
     *
     * @return array{ok: bool, message: string, stars: int, freezes: int}
     */
    public static function buy_freeze(int $userid): array {
        global $DB;
        $st = self::get($userid);
        $price = util::freeze_price();
        $max = util::max_freezes();
        if ($st->freezes >= $max) {
            return ['ok' => false, 'message' => "Bạn đang giữ tối đa {$max} thẻ bảo vệ rồi.",
                'stars' => (int) $st->stars, 'freezes' => (int) $st->freezes];
        }
        if ($st->stars < $price) {
            $missing = $price - $st->stars;
            return ['ok' => false, 'message' => "Cần thêm {$missing} sao nữa. Trả lời đúng câu hỏi ở lần làm đầu để nhận sao.",
                'stars' => (int) $st->stars, 'freezes' => (int) $st->freezes];
        }
        $n = $DB->count_records('local_edtech_stars', ['userid' => $userid, 'reason' => 'freeze']) + 1;
        $DB->insert_record('local_edtech_stars', (object) [
            'userid' => $userid, 'amount' => -$price, 'reason' => 'freeze', 'refid' => $n, 'timecreated' => time(),
        ]);
        $st->stars -= $price;
        $st->freezes++;
        self::save($st);
        return ['ok' => true, 'message' => 'Đã đổi 1 thẻ bảo vệ chuỗi. Nếu lỡ một ngày, thẻ sẽ tự dùng.',
            'stars' => (int) $st->stars, 'freezes' => (int) $st->freezes];
    }

    /** Số ngày phải chờ giữa hai lần đổi lộ trình. */
    const PATHCOOLDOWN = 7;

    /**
     * Học viên chọn lộ trình. Lần chọn đầu: dùng ngay. Đổi lộ trình: có hiệu lực từ hôm sau (hôm nay vẫn tính mốc cũ,
     * để không đổi sang lộ trình nhẹ hơn chỉ để cứu chuỗi), và 7 ngày mới được đổi một lần. Chọn lại lộ trình đang dùng
     * khi đang chờ đổi thì huỷ việc đổi.
     *
     * @return array{status: string, until: int} status: now, tomorrow, pending (đã chờ sẵn), cancel, same, wait (until = lúc được đổi lại)
     */
    public static function request_path(int $userid, string $path): array {
        $st = self::get($userid);
        $current = (string) $st->path;
        $pending = (string) ($st->nextpath ?? '');
        if (!array_key_exists($path, util::paths())) {
            return ['status' => 'same', 'until' => 0];
        }
        if ($current === '') {
            $st->path = $path;
            $st->nextpath = '';
            $st->nextpathday = 0;
            $st->pathchanged = 0; // Lần chọn đầu không tính vào 7 ngày chờ: chọn nhầm thì đổi được ngay (từ hôm sau).
            self::save($st);
            return ['status' => 'now', 'until' => 0];
        }
        if ($path === $current) {
            if ($pending === '') {
                return ['status' => 'same', 'until' => 0];
            }
            $st->nextpath = '';
            $st->nextpathday = 0;
            self::save($st);
            return ['status' => 'cancel', 'until' => 0];
        }
        if ($path === $pending) {
            return ['status' => 'pending', 'until' => 0];
        }
        $until = (int) $st->pathchanged + self::PATHCOOLDOWN * DAYSECS;
        if ((int) $st->pathchanged > 0 && time() < $until) {
            return ['status' => 'wait', 'until' => $until];
        }
        $st->nextpath = $path;
        $st->nextpathday = util::dayshift(util::daykey(), 1);
        $st->pathchanged = time();
        self::save($st);
        return ['status' => 'tomorrow', 'until' => 0];
    }

    /** Tới ngày áp dụng thì chuyển sang lộ trình đã đổi (gọi khi tính chuỗi và ở tác vụ chốt chuỗi 00:10). */
    public static function apply_pending_path(\stdClass $st, int $today): bool {
        if (empty($st->nextpath) || (int) $st->nextpathday === 0 || $today < (int) $st->nextpathday) {
            return false;
        }
        $st->path = $st->nextpath;
        $st->nextpath = '';
        $st->nextpathday = 0;
        \local_edtech\observer::sync_path_group((int) $st->userid, (string) $st->path, util::courseid());
        return true;
    }

    /** Đặt lộ trình ngay (dùng cho quản trị, không qua luật đổi). */
    public static function set_path(int $userid, string $path): void {
        if (!array_key_exists($path, util::paths()) && $path !== '') {
            return;
        }
        $st = self::get($userid);
        if ($st->path !== $path) {
            $st->path = $path;
            self::save($st);
        }
    }

    /** Lịch học N tuần gần đây cho trang cá nhân. */
    public static function calendar(int $userid, int $weeks = 12): array {
        global $DB;
        $today = util::daykey();
        // Bắt đầu từ thứ Hai của tuần cách đây ($weeks - 1) tuần.
        $dt = \DateTime::createFromFormat('Ymd H:i:s', $today . ' 12:00:00', \core_date::get_server_timezone_object());
        $dow = (int) $dt->format('N');
        $dt->modify('-' . (($weeks - 1) * 7 + $dow - 1) . ' day');
        $start = (int) $dt->format('Ymd');
        $rows = $DB->get_records_select('local_edtech_day', 'userid = ? AND day >= ?', [$userid, $start], '', 'day, seconds, earned, frozen');
        $cols = [];
        $day = $start;
        for ($w = 0; $w < $weeks; $w++) {
            $cells = [];
            for ($d = 0; $d < 7; $d++) {
                $r = $rows[$day] ?? null;
                $state = 'none';
                if ($day > $today) {
                    $state = 'future';
                } else if ($r && $r->earned) {
                    $state = 'earned';
                } else if ($r && $r->frozen) {
                    $state = 'frozen';
                } else if ($r && $r->seconds > 0) {
                    $state = 'some';
                }
                $mins = $r ? (int) floor($r->seconds / 60) : 0;
                $cells[] = ['state' => $state, 'title' => util::daylabel($day) . ': ' . $mins . ' phút'
                    . ($state === 'earned' ? ' · giữ chuỗi' : ($state === 'frozen' ? ' · dùng thẻ bảo vệ' : ''))];
                $day = util::dayshift($day, 1);
            }
            $cols[] = ['cells' => $cells];
        }
        return $cols;
    }

    /** Tổng phút đã học. */
    public static function total_minutes(int $userid): int {
        global $DB;
        return (int) floor(((int) $DB->get_field_sql('SELECT SUM(seconds) FROM {local_edtech_day} WHERE userid = ?', [$userid])) / 60);
    }
}
