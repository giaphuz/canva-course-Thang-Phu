<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Cột phải: ô ôn tập nhanh, chuỗi ngày học, sao và thẻ bảo vệ, huy hiệu, bảng xếp hạng.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hub {

    /**
     * Dữ liệu cho template local_edtech/hub.
     *
     * @return array
     */
    public static function export(int $courseid, \stdClass $user): array {
        global $CFG;
        $courseid = $courseid ?: util::courseid();
        $context = \context_course::instance($courseid);
        $st = state::get((int) $user->id);
        $sum = state::summary($st);
        $isstudent = util::is_student((int) $user->id, $courseid);
        $canall = has_capability('local/edtech:viewallboards', $context, $user);

        // Ô ôn tập: thẻ đầu tiên đưa sẵn vào trang để không phải chờ.
        $initial = \local_edtech\external\srs_next::payload((int) $user->id);

        // Huy hiệu.
        $badges = [];
        $badgecount = 0;
        $badgetotal = 0;
        if (!empty($CFG->enablebadges)) {
            require_once($CFG->libdir . '/badgeslib.php');
            $issued = badges_get_user_badges((int) $user->id, $courseid);
            $badgecount = count($issued);
            foreach (array_slice($issued, 0, 8) as $b) {
                $badges[] = [
                    'name' => format_string($b->name),
                    'image' => \moodle_url::make_pluginfile_url($context->id, 'badges', 'badgeimage', $b->id, '/', 'f2', false)->out(false) . '?v=2',
                    'url' => (new \moodle_url('/badges/badge.php', ['hash' => $b->uniquehash]))->out(false),
                ];
            }
            global $DB;
            $badgetotal = $DB->count_records_select('badge', 'courseid = ? AND status IN (1, 3)', [$courseid]);
        }

        // Bảng xếp hạng: học viên chỉ thấy bảng của lộ trình mình; giáo viên thấy cả 4.
        $boards = [];
        if ($canall && !$isstudent) {
            $first = true;
            foreach (util::paths() as $key => $def) {
                $b = leaderboard::export($key, (int) $user->id, 5, $courseid);
                $b['active'] = $first;
                $b['key'] = $key;
                $b['short'] = $def['short'];
                $boards[] = $b;
                $first = false;
            }
        } else if ($st->path) {
            $b = leaderboard::export($st->path, (int) $user->id, 5, $courseid);
            $b['active'] = true;
            $b['key'] = $st->path;
            $b['short'] = util::paths()[$st->path]['short'];
            $boards[] = $b;
        }

        $slots = [];
        for ($i = 1; $i <= $sum['maxfreezes']; $i++) {
            $slots[] = ['filled' => $i <= $sum['freezes']];
        }
        $pathcm = self::path_choice_url($courseid);

        return [
            'isstudent' => $isstudent,
            'canall' => $canall && !$isstudent,
            'summary' => $sum,
            'slots' => $slots,
            'canbuy' => $sum['stars'] >= $sum['freezeprice'] && $sum['freezes'] < $sum['maxfreezes'],
            'needsfreeze' => max(0, $sum['freezeprice'] - $sum['stars']),
            'freezefull' => $sum['freezes'] >= $sum['maxfreezes'],
            'hasthreshold' => $sum['needseconds'] > 0,
            'initialjson' => json_encode($initial, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
            'due' => $initial['due'],
            'perfurl' => (new \moodle_url('/local/edtech/hieusuat.php'))->out(false),
            'badges' => $badges,
            'badgecount' => $badgecount,
            'badgetotal' => $badgetotal,
            'hasbadges' => !empty($badges),
            'boards' => $boards,
            'hasboards' => !empty($boards),
            'multiboard' => count($boards) > 1,
            'nopath' => $isstudent && !$st->path,
            'pathchoiceurl' => $pathcm,
            'profileurl' => (new \moodle_url('/local/edtech/profile.php'))->out(false),
            'boardurl' => (new \moodle_url('/local/edtech/leaderboard.php'))->out(false),
            'frog' => util::frog_url('magnifier'),
        ];
    }

    /** Liên kết tới hoạt động "Chọn lộ trình". */
    public static function path_choice_url(int $courseid): string {
        global $DB;
        $cmid = $DB->get_field('course_modules', 'id', ['course' => $courseid, 'idnumber' => \local_edtech\observer::PATHCHOICE]);
        return $cmid ? (new \moodle_url('/mod/choice/view.php', ['id' => $cmid]))->out(false) : '';
    }
}
