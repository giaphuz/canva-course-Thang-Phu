<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Hằng số, lộ trình và các hàm tiện ích dùng chung.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class util {

    /** Khoá học chính (đổi trong Quản trị site > Plugin > Plugin cục bộ > EdTech). */
    public static function courseid(): int {
        return (int) (get_config('local_edtech', 'courseid') ?: 5);
    }

    /** Một số nguyên đọc từ cài đặt, có giá trị mặc định. */
    public static function setting(string $name, int $default): int {
        $value = get_config('local_edtech', $name);
        return ($value === false || $value === '') ? $default : (int) $value;
    }

    /**
     * Bốn lộ trình. Thời lượng toàn khoá ước tính ~11,5 giờ (xem file ghi chú): 10 bài x ~50 phút
     * (video 12 + đọc 5 + kiểm tra 3 + thực hành 25 + tự chấm 5), tự kiểm tra đầu vào, mở đầu, thử thách cuối khoá.
     *
     * @return array<string, array{label: string, short: string, days: int, target: int}>
     */
    public static function paths(): array {
        return [
            '1m' => ['label' => 'Lộ trình 1 tháng', 'short' => '1 tháng', 'days' => 30,
                'target' => self::setting('target1m', 25)],
            '3m' => ['label' => 'Lộ trình 3 tháng', 'short' => '3 tháng', 'days' => 90,
                'target' => self::setting('target3m', 10)],
            '6m' => ['label' => 'Lộ trình 6 tháng', 'short' => '6 tháng', 'days' => 180,
                'target' => self::setting('target6m', 5)],
            'free' => ['label' => 'Lộ trình Tự do', 'short' => 'Tự do', 'days' => 0, 'target' => 0],
        ];
    }

    /** Tên lộ trình để hiển thị. */
    public static function path_label(?string $path): string {
        $paths = self::paths();
        return $paths[$path]['label'] ?? 'Chưa chọn lộ trình';
    }

    /**
     * Số giây cần học trong ngày để giữ chuỗi (và có điểm ngày): 50% thời gian mục tiêu của lộ trình.
     * Lộ trình Tự do hoặc chưa chọn lộ trình: học đủ N phút (cài đặt freeminutes, mặc định 5).
     */
    public static function threshold_seconds(?string $path): int {
        $paths = self::paths();
        $target = $paths[$path]['target'] ?? 0;
        if ($target <= 0) {
            return max(1, self::setting('freeminutes', 5)) * 60;
        }
        return (int) (ceil($target * 0.5) * 60);
    }

    /** Ngày (YYYYMMDD) theo múi giờ máy chủ, dùng chung cho mọi người để bảng xếp hạng công bằng. */
    public static function daykey(?int $time = null): int {
        $dt = new \DateTime('@' . ($time ?? time()));
        $dt->setTimezone(\core_date::get_server_timezone_object());
        return (int) $dt->format('Ymd');
    }

    /** Cộng/trừ số ngày cho một khoá ngày YYYYMMDD. */
    public static function dayshift(int $daykey, int $delta): int {
        $dt = \DateTime::createFromFormat('Ymd H:i:s', $daykey . ' 12:00:00', \core_date::get_server_timezone_object());
        $dt->modify(($delta >= 0 ? '+' : '') . $delta . ' day');
        return (int) $dt->format('Ymd');
    }

    /** Hiển thị khoá ngày thành d/m. */
    public static function daylabel(int $daykey): string {
        return (int) substr((string) $daykey, 6, 2) . '/' . (int) substr((string) $daykey, 4, 2);
    }

    /** Kinh tế sao: số sao mỗi câu đúng lần đầu. */
    public static function stars_per_correct(): int {
        return self::setting('starspercorrect', 10);
    }

    /** Thưởng thêm khi đúng hết ngay lần làm đầu. */
    public static function perfect_bonus(): int {
        return self::setting('perfectbonus', 10);
    }

    /** Giá một thẻ bảo vệ chuỗi. */
    public static function freeze_price(): int {
        return self::setting('freezeprice', 100);
    }

    /** Số thẻ bảo vệ tối đa được giữ cùng lúc. */
    public static function max_freezes(): int {
        return self::setting('maxfreezes', 2);
    }

    /** Ảnh ếch Tếch theo dáng. */
    public static function frog_url(string $pose): string {
        $poses = ['hero', 'wave', 'book', 'cheer', 'letter', 'magnifier', 'megaphone', 'back'];
        if (!in_array($pose, $poses, true)) {
            $pose = 'hero';
        }
        return (new \moodle_url('/local/edtech/pix/frog/' . $pose . '.webp'))->out(false);
    }

    /** Người dùng có phải học viên của khoá chính (không phải giáo viên/quản lý)? */
    public static function is_student(int $userid, int $courseid = 0): bool {
        $courseid = $courseid ?: self::courseid();
        $context = \context_course::instance($courseid, IGNORE_MISSING);
        if (!$context) {
            return false;
        }
        return is_enrolled($context, $userid, '', true)
            && !has_capability('moodle/course:update', $context, $userid)
            && !has_capability('moodle/grade:viewall', $context, $userid);
    }

    /** Đổi phút thành chữ ngắn gọn: 10 phút, 1 ngày, 2 tuần, 1 tháng. */
    public static function format_minutes(int $minutes): string {
        if ($minutes < 60) {
            return $minutes . ' phút';
        }
        if ($minutes < 1440) {
            return round($minutes / 60) . ' giờ';
        }
        $days = (int) round($minutes / 1440);
        if ($days < 14) {
            return $days . ' ngày';
        }
        if ($days < 45) {
            return round($days / 7) . ' tuần';
        }
        return round($days / 30) . ' tháng';
    }

    /**
     * Ếch Tếch chuyển động (ảnh webp động ~0,5 MB mỗi con): dùng cho ảnh lớn như thẻ chào, thanh bên, đăng nhập.
     * Ảnh nhỏ (nút góp ý) và người bật "giảm chuyển động" vẫn dùng ảnh tĩnh.
     */
    public static function frog_anim_url(string $pose): string {
        $map = ['hero' => 'talk_normal', 'wave' => 'wave_welcome', 'cheer' => 'cheer_congrats', 'book' => 'read_book',
            'letter' => 'ghi_chu', 'magnifier' => 'quan_sat_chi_tiet', 'megaphone' => 'talk_chot_y', 'idle' => 'idle_blink',
            'think' => 'suy_nghi', 'point' => 'talk_point_right', 'confirm' => 'xac_nhan_dap_an', 'walk' => 'walk_cycle'];
        $prefs = \local_edtech\hook_callbacks::prefs();
        if (empty($map[$pose]) || !empty($prefs['reducemotion'])) {
            return self::frog_url($pose);
        }
        return (new \moodle_url('/local/edtech/pix/frog/anim/' . $map[$pose] . '.webp'))->out(false);
    }
}
