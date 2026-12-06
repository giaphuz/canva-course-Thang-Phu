<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Màu từng module do giáo viên tự chọn trên trang Tuỳ biến (không cần sửa code).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_edtech\local;

defined('MOODLE_INTERNAL') || die();

/**
 * Lưu và đọc màu module. Cấu hình là JSON {mã phần: {tone} hoặc {c1, c2}} trong config plugin "modstyle".
 */
class modstyle {
    /** @var string[] Sáu tông có sẵn (khớp .ea-tone-* trong app.css). */
    const TONES = ['blue' => ['#3a55bd', '#5b83ff', 'Xanh dương'], 'cyan' => ['#00a6d6', '#3fd4ff', 'Xanh ngọc'],
        'pink' => ['#d63384', '#ff7fb0', 'Hồng'], 'violet' => ['#6c3ee0', '#a47dff', 'Tím'],
        'orange' => ['#f07a1f', '#ffb356', 'Cam'], 'green' => ['#2ba463', '#75d06a', 'Xanh lá']];

    /** @return array Toàn bộ cấu hình đã lưu. */
    public static function all(): array {
        $raw = get_config('local_edtech', 'modstyle');
        $data = $raw ? json_decode($raw, true) : [];
        return is_array($data) ? $data : [];
    }

    /**
     * Lưu cấu hình của một phần (module).
     *
     * @param int $sectionid id bảng course_sections
     * @param string $tone tên tông có sẵn, hoặc 'custom'
     * @param string $c1 màu đầu khi tông là custom
     * @param string $c2 màu cuối khi tông là custom
     */
    public static function save(int $sectionid, string $tone, string $c1 = '', string $c2 = ''): void {
        $all = self::all();
        if ($tone === 'custom' && self::hex($c1) && self::hex($c2)) {
            $all[$sectionid] = ['c1' => strtolower($c1), 'c2' => strtolower($c2)];
        } else if (isset(self::TONES[$tone])) {
            $all[$sectionid] = ['tone' => $tone];
        } else {
            unset($all[$sectionid]);
        }
        set_config('modstyle', json_encode($all), 'local_edtech');
    }

    /** Xoá mọi tuỳ chỉnh màu (về màu tự động theo thứ tự). */
    public static function reset(): void {
        unset_config('modstyle', 'local_edtech');
    }

    /**
     * Áp màu đã lưu lên một module.
     *
     * @param int $sectionid id phần
     * @param string $default tông tự động theo thứ tự
     * @return array [tone => tên lớp, style => thuộc tính style inline (có thể rỗng)]
     */
    public static function resolve(int $sectionid, string $default): array {
        $cfg = self::all()[$sectionid] ?? null;
        if (!$cfg) {
            return ['tone' => $default, 'style' => ''];
        }
        if (!empty($cfg['tone']) && isset(self::TONES[$cfg['tone']])) {
            return ['tone' => $cfg['tone'], 'style' => ''];
        }
        if (!empty($cfg['c1']) && !empty($cfg['c2']) && self::hex($cfg['c1']) && self::hex($cfg['c2'])) {
            return ['tone' => 'custom', 'style' => self::style($cfg['c1'], $cfg['c2'])];
        }
        return ['tone' => $default, 'style' => ''];
    }

    /** Chuỗi style cho màu tuỳ chọn: tint nhạt từ màu đầu, chữ là màu đầu tối đi một chút. */
    public static function style(string $c1, string $c2): string {
        return '--t1:' . $c1 . ';--t2:' . $c2 . ';--tint:' . self::mix($c1, '#ffffff', .88) . ';--fg:' . self::mix($c1, '#000000', .22);
    }

    /** @return bool đúng nếu là mã màu #rrggbb */
    public static function hex(string $v): bool {
        return (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $v);
    }

    /** Trộn màu $a với $b theo tỉ lệ $w của $b. */
    private static function mix(string $a, string $b, float $w): string {
        $out = '#';
        for ($i = 1; $i < 7; $i += 2) {
            $x = hexdec(substr($a, $i, 2));
            $y = hexdec(substr($b, $i, 2));
            $out .= str_pad(dechex((int) round($x * (1 - $w) + $y * $w)), 2, '0', STR_PAD_LEFT);
        }
        return $out;
    }
}
