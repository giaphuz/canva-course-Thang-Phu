<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use local_edtech\local\state;

/**
 * Lưu cài đặt âm thanh/hiển thị.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class save_prefs extends external_api {

    /** Các khoá được phép và kiểu. */
    const KEYS = ['music' => 'bool', 'musicvol' => 'vol', 'sfx' => 'bool', 'sfxvol' => 'vol', 'voice' => 'bool',
        'voicevol' => 'vol', 'reducemotion' => 'bool', 'font' => 'font', 'reminders' => 'bool', 'frog' => 'bool'];

    /** Tham số. */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'prefs' => new external_value(PARAM_RAW, 'Cài đặt dạng JSON'),
        ]);
    }

    /**
     * Thực thi.
     *
     * @param string $prefs
     * @return array
     */
    public static function execute(string $prefs): array {
        global $USER;
        $params = self::validate_parameters(self::execute_parameters(), compact('prefs'));
        self::validate_context(\context_system::instance());
        $in = json_decode($params['prefs'], true) ?: [];
        $st = state::get((int) $USER->id);
        $current = json_decode((string) $st->prefs, true) ?: [];
        foreach (self::KEYS as $key => $type) {
            if (!array_key_exists($key, $in)) {
                continue;
            }
            $value = $in[$key];
            if ($type === 'bool') {
                $current[$key] = empty($value) ? 0 : 1;
            } else if ($type === 'vol') {
                $current[$key] = max(0, min(100, (int) $value));
            } else if ($type === 'font' && in_array($value, ['md', 'lg', 'xl'], true)) {
                $current[$key] = $value;
            }
        }
        $st->prefs = json_encode($current);
        state::save($st);
        return ['ok' => true];
    }

    /** Cấu trúc trả về. */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure(['ok' => new external_value(PARAM_BOOL, 'Đã lưu')]);
    }
}
