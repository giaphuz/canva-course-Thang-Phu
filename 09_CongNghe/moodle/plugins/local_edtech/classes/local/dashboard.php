<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Dữ liệu cho giao diện học viên (Tổng quan, Lộ trình): Module > Bài > Hoạt động, tiến độ, chuỗi học, biểu đồ tuần.
 * Dùng lại assistant::hero() cho tiến độ chung và hoạt động kế tiếp để mọi nơi cùng một con số.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class dashboard {

    /** Vòng tiến độ: chu vi của đường tròn bán kính 22. */
    const RING = 138.23;

    /** Loại hoạt động: icon, màu, nhãn ngắn. */
    protected static function kind(string $modname): array {
        $map = [
            'page' => ['file-text', 'blue', 'Đọc'],
            'interactivevideo' => ['play', 'violet', 'Video'],
            'quiz' => ['brain', 'pink', 'Kiểm tra'],
            'assign' => ['pencil-ruler', 'orange', 'Nộp bài'],
            'checklist' => ['list-checks', 'green', 'Tự đánh giá'],
            'scorm' => ['sparkles', 'cyan', 'Thực hành'],
            'h5pactivity' => ['sparkles', 'cyan', 'Trò chơi'],
            'feedback' => ['message-circle', 'blue', 'Khảo sát'],
            'choice' => ['target', 'violet', 'Lựa chọn'],
            'customcert' => ['award', 'orange', 'Chứng nhận'],
            'forum' => ['message-circle', 'cyan', 'Diễn đàn'],
            'glossary' => ['book-open', 'green', 'Từ điển'],
            'url' => ['book-open', 'blue', 'Liên kết'],
        ];
        return $map[$modname] ?? ['file-text', 'blue', 'Hoạt động'];
    }

    /** Bỏ số tròn ①, biểu tượng cảm xúc và tiền tố "Bài 1.1 · " ở đầu tên hoạt động. */
    public static function clean_name(string $name): string {
        $name = format_string($name);
        $name = preg_replace('/^[\x{2460}-\x{2473}\x{2776}-\x{277F}]\s*/u', '', $name);
        $name = preg_replace('/^[\x{1F000}-\x{1FFFF}\x{2600}-\x{27BF}\x{FE0F}\x{200D}]+\s*/u', '', $name);
        $name = preg_replace('/^Bài \d+\.\d+\s*[·.:]\s*/u', '', $name);
        return trim($name);
    }

    /** Tách "Module 1 · Poster" hoặc "Bài 0.1. Thao tác" thành mã và tên. */
    protected static function split_title(string $title): array {
        if (preg_match('/^(Module \d+|Bài \d+\.\d+)\s*[·.]\s*(.+)$/u', $title, $m)) {
            return [$m[1], trim($m[2])];
        }
        return ['', $title];
    }

    /** Vòng tiến độ: giá trị stroke-dashoffset. */
    protected static function ring(int $percent): string {
        return number_format(self::RING * (1 - max(0, min(100, $percent)) / 100), 2, '.', '');
    }

    /**
     * Dữ liệu đầy đủ cho một trang.
     *
     * @param \stdClass $course khoá chính
     * @param \stdClass $user người xem
     * @param string $page home|path
     */
    public static function export(\stdClass $course, \stdClass $user, string $page): array {
        global $OUTPUT, $CFG, $DB;

        $hero = assistant::hero($course, $user);
        $modinfo = get_fast_modinfo($course, $user->id);
        $completion = new \completion_info($course);
        $context = \context_course::instance($course->id);
        $nextcmid = 0;
        if (!empty($hero['hasnext'])) {
            foreach (assistant::ordered($modinfo) as $item) {
                $cm = $item['cm'];
                if (!$cm->is_visible_on_course_page() || $completion->is_enabled($cm) == COMPLETION_TRACKING_NONE || !$cm->uservisible) {
                    continue;
                }
                $state = $completion->get_data($cm, false, $user->id)->completionstate;
                if (!in_array($state, [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS])) {
                    $nextcmid = (int) $cm->id;
                    break;
                }
            }
        }

        $tones = ['cyan', 'blue', 'pink', 'violet', 'orange', 'green'];
        $modules = [];
        $upcoming = [];
        $lessonsdone = 0;
        $lessonstotal = 0;
        $mi = 0;

        foreach ($modinfo->get_section_info_all() as $section) {
            if (method_exists($section, 'is_delegated') && $section->is_delegated()) {
                continue;
            }
            $items = [];
            $mdone = 0;
            $mtotal = 0;
            $mopen = 0;
            $secname = get_section_name($course, $section);
            // Một "bài" gom hoạt động của mục con; hoạt động lẻ nằm ngay trong module.
            foreach ($modinfo->sections[$section->section] ?? [] as $cmid) {
                $cm = $modinfo->get_cm($cmid);
                if ($cm->deletioninprogress || !$cm->is_visible_on_course_page()) {
                    continue;
                }
                if ($cm->modname === 'subsection' && method_exists($cm, 'get_delegated_section_info')) {
                    $sub = $cm->get_delegated_section_info();
                    if (!$sub) {
                        continue;
                    }
                    [$code, $title] = self::split_title(get_section_name($course, $sub));
                    $acts = [];
                    $ldone = 0;
                    $ltotal = 0;
                    $lopen = 0;
                    foreach ($modinfo->sections[$sub->section] ?? [] as $subcmid) {
                        $row = self::activity($modinfo->get_cm($subcmid), $completion, $user, $nextcmid, $title);
                        if (!$row) {
                            continue;
                        }
                        $acts[] = $row;
                        if ($row['tracked']) {
                            $ltotal++;
                            $ldone += $row['done'] ? 1 : 0;
                            $lopen += $row['locked'] ? 0 : 1;
                            if (!$row['done'] && !$row['locked'] && count($upcoming) < 5) {
                                $upcoming[] = $row;
                            }
                        }
                    }
                    $lockedall = $ltotal > 0 && $lopen === 0;
                    $lessonstotal++;
                    $lessonsdone += ($ltotal > 0 && $ldone === $ltotal) ? 1 : 0;
                    $mdone += $ldone;
                    $mtotal += $ltotal;
                    $mopen += $lopen;
                    $iscurrent = (bool) array_filter($acts, fn($a) => $a['current']);
                    $items[] = [
                        'islesson' => true,
                        'code' => $code,
                        'title' => $title,
                        'done' => $ldone,
                        'total' => $ltotal,
                        'percent' => $ltotal ? (int) round(100 * $ldone / $ltotal) : 0,
                        'complete' => $ltotal > 0 && $ldone === $ltotal,
                        'locked' => $lockedall,
                        'current' => $iscurrent,
                        'open' => $iscurrent,
                        'acts' => $acts,
                    ];
                    continue;
                }
                $row = self::activity($cm, $completion, $user, $nextcmid, '');
                if (!$row) {
                    continue;
                }
                $items[] = ['islesson' => false] + $row;
                if ($row['tracked']) {
                    $mtotal++;
                    $mdone += $row['done'] ? 1 : 0;
                    $mopen += $row['locked'] ? 0 : 1;
                    if (!$row['done'] && !$row['locked'] && count($upcoming) < 5) {
                        $upcoming[] = $row;
                    }
                }
            }
            if (!$items) {
                continue;
            }
            [$code, $title] = self::split_title($secname);
            if ($code === '' && (int) $section->section === 0) {
                $code = 'Khởi động';
            }
            $ms = modstyle::resolve((int) $section->id, $tones[$mi % count($tones)]);
            $percent = $mtotal ? (int) round(100 * $mdone / $mtotal) : 0;
            $current = (bool) array_filter($items, fn($i) => !empty($i['current']));
            $modules[] = [
                'num' => $section->section,
                'code' => $code,
                'title' => $title,
                'tone' => $ms['tone'],
                'style' => $ms['style'],
                'sectionid' => (int) $section->id,
                'done' => $mdone,
                'total' => $mtotal,
                'percent' => $percent,
                'ring' => self::ring($percent),
                'complete' => $mtotal > 0 && $mdone === $mtotal,
                'locked' => $mtotal > 0 && $mopen === 0,
                'current' => $current,
                'open' => $current,
                'items' => $items,
                'lessoncount' => count(array_filter($items, fn($i) => $i['islesson'])),
                'hasprogress' => $mtotal > 0,
                'itemcount' => count($items),
            ];
            $mi++;
        }
        // Nếu chưa module nào đang mở thì mở module đầu tiên chưa khoá.
        if (!array_filter($modules, fn($m) => $m['open'])) {
            foreach ($modules as $k => $m) {
                if (!$m['locked']) {
                    $modules[$k]['open'] = true;
                    break;
                }
            }
        }

        $sum = $hero['summary'];
        $today = $sum['needminutes'] > 0
            ? min(100, (int) round(100 * $sum['todayminutes'] / max(1, $sum['needminutes'])))
            : ($sum['path'] !== '' && $sum['earnedtoday'] ? 100 : 0);

        // Biểu đồ tuần: 7 ngày gần nhất, đơn vị phút.
        $days = [];
        $key = util::daykey();
        for ($i = 6; $i >= 0; $i--) {
            $days[] = util::dayshift($key, -$i);
        }
        $rows = $DB->get_records_select('local_edtech_day', 'userid = ? AND day >= ? AND day <= ?',
            [$user->id, $days[0], $key], '', 'day, seconds');
        $week = [];
        $max = max(10, (int) $sum['needminutes']);
        foreach ($days as $d) {
            $min = isset($rows[$d]) ? (int) floor($rows[$d]->seconds / 60) : 0;
            $max = max($max, $min);
            $dt = \DateTime::createFromFormat('Ymd', (string) $d, \core_date::get_server_timezone_object());
            $dow = (int) $dt->format('N');
            $week[] = ['min' => $min, 'label' => $dow === 7 ? 'CN' : 'T' . ($dow + 1), 'today' => $d === $key, 'h' => 0];
        }
        $totalweek = 0;
        foreach ($week as &$w) {
            $w['h'] = $w['min'] > 0 ? max(8, (int) round(100 * $w['min'] / $max)) : 4;
            $w['has'] = $w['min'] > 0;
            $totalweek += $w['min'];
        }
        unset($w);

        // Huy hiệu và cấp độ.
        $badges = [];
        $badgecount = 0;
        if (!empty($CFG->enablebadges)) {
            require_once($CFG->libdir . '/badgeslib.php');
            $issued = badges_get_user_badges((int) $user->id, (int) $course->id);
            $badgecount = count($issued);
            foreach (array_slice($issued, 0, 4) as $b) {
                $badges[] = ['name' => format_string($b->name),
                    'image' => \moodle_url::make_pluginfile_url($context->id, 'badges', 'badgeimage', $b->id, '/', 'f2', false)->out(false)];
            }
        }
        $level = null;
        if ($DB->get_manager()->table_exists('block_xp')) {
            $xp = $DB->get_record('block_xp', ['courseid' => $course->id, 'userid' => $user->id]);
            if ($xp) {
                $level = (int) $xp->lvl;
            }
        }

        $canedit = has_capability('moodle/course:update', $context);
        return [
            'ishome' => $page === 'home',
            'ispath' => $page === 'path',
            'name' => $user->firstname,
            'fullname' => fullname($user),
            'avatar' => $OUTPUT->user_picture($user, ['size' => 96, 'link' => false, 'class' => 'ea-avatar']),
            'hasnext' => !empty($hero['hasnext']),
            'nexturl' => $hero['nexturl'],
            'nextname' => !empty($hero['nextname']) ? self::clean_name($hero['nextname']) : '',
            'nextsection' => $hero['nextsection'],
            'ctalabel' => $hero['ctalabel'],
            'isnew' => $hero['isnew'],
            'bubble' => self::bubble($hero['first']['text'], (string) $user->firstname),
            'frog' => util::frog_anim_url($hero['isnew'] ? 'wave' : ($hero['percent'] >= 100 ? 'cheer' : 'hero')),
            'frogside' => util::frog_anim_url('idle'),
            'percent' => $hero['percent'],
            'ring' => self::ring($hero['percent']),
            'done' => $hero['done'],
            'total' => $hero['total'],
            'streak' => $sum['streak'],
            'stars' => $sum['stars'],
            'pathlabel' => $sum['pathlabel'],
            'haspath' => $sum['path'] !== '',
            'todaymin' => $sum['todayminutes'],
            'needmin' => $sum['needminutes'],
            'hastarget' => $sum['needminutes'] > 0,
            'todaypercent' => $today,
            'todayring' => self::ring($today),
            'lessonsdone' => $lessonsdone,
            'lessonstotal' => $lessonstotal,
            'due' => $hero['due'],
            'hasdue' => $hero['due'] > 0,
            'rank' => $hero['rank'],
            'hasrank' => $hero['rank'] > 0,
            'modules' => $modules,
            'hasmodules' => !empty($modules),
            'customizeurl' => (new \moodle_url('/local/edtech/customize.php'))->out(false),
            'upcoming' => $upcoming,
            'hasupcoming' => !empty($upcoming),
            'hub' => self::hub_data($course, $user),
            'quizurl' => (new \moodle_url('/local/edtech/quizzes.php'))->out(false),
            'isquiz' => false,
            'week' => $week,
            'totalweek' => $totalweek,
            'badges' => $badges,
            'hasbadges' => !empty($badges),
            'badgecount' => $badgecount,
            'haslevel' => $level !== null,
            'level' => $level,
            'canedit' => $canedit,
            'editurl' => (new \moodle_url('/course/view.php', ['id' => $course->id, 'classic' => 1]))->out(false),
            'homeurl' => (new \moodle_url('/local/edtech/home.php'))->out(false),
            'pathurl' => (new \moodle_url('/local/edtech/path.php'))->out(false),
            'reviewurl' => (new \moodle_url('/local/edtech/review.php'))->out(false),
            'boardurl' => (new \moodle_url('/local/edtech/leaderboard.php'))->out(false),
            'profileurl' => (new \moodle_url('/local/edtech/profile.php'))->out(false),
            'logouturl' => (new \moodle_url('/login/logout.php', ['sesskey' => sesskey()]))->out(false),
            'logo' => (new \moodle_url('/local/edtech/pix/logo-full.png'))->out(false),
            'logomark' => (new \moodle_url('/local/edtech/pix/logo-mark.png'))->out(false),
        ];
    }

    /** Dữ liệu cột phải (ôn tập, chuỗi, thẻ bảo vệ, huy hiệu, xếp hạng); dùng lại phần của khối Moodle. */
    protected static function hub_data(\stdClass $course, \stdClass $user): array {
        $d = hub::export((int) $course->id, $user);
        unset($d['initialjson']);
        // Bảng xếp hạng: chỉ hiện bảng đang chọn trong cột hẹp.
        foreach ($d['boards'] as &$b) {
            $b['pathlabel'] = $b['pathlabel'] ?? '';
        }
        return $d;
    }

    /** Lời của ếch Tếch: bỏ câu chào (tiêu đề đã chào) và chỗ nhắc tới mục lục/cột của Moodle gốc. */
    protected static function bubble(string $text, string $firstname): string {
        $text = preg_replace('/^Chào( mừng trở lại,)? <b>.*?<\/b>!\s*/u', '', $text);
        // Thẻ bên dưới đã có "Bài tiếp theo": không nhắc lại trong lời ếch.
        $text = preg_replace('/^Bài tiếp theo:\s*<b>.*?<\/b>\.?\s*/u', '', $text);
        $text = preg_replace('/[\x{2460}-\x{2473}\x{2776}-\x{277F}]\s*/u', '', $text);
        if (trim(strip_tags($text)) === '') {
            $text = 'Cùng học tiếp nào!';
        }
        $text = str_replace([' ở mục lục bên trái nhé', ' ở ô <b>Ôn tập nhanh</b> bên phải', ' ở mục lục bên trái'],
            [' nhé', ' ở mục Ôn tập', ''], $text);
        if ($text !== '' && $text[0] !== '<') {
            $text = \core_text::strtoupper(\core_text::substr($text, 0, 1)) . \core_text::substr($text, 1);
        }
        return $text;
    }

    /** Một hoạt động thành một hàng trong danh sách; null nếu không hiển thị được. */
    protected static function activity(\cm_info $cm, \completion_info $completion, \stdClass $user, int $nextcmid, string $lesson): ?array {
        if ($cm->deletioninprogress || !$cm->is_visible_on_course_page() || !$cm->url) {
            return null;
        }
        $tracked = $completion->is_enabled($cm) != COMPLETION_TRACKING_NONE;
        $done = false;
        if ($tracked) {
            $state = $completion->get_data($cm, false, $user->id)->completionstate;
            $done = in_array($state, [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS]);
        }
        [$icon, $tone, $kind] = self::kind($cm->modname);
        $locked = !$cm->uservisible;
        return [
            'id' => (int) $cm->id,
            'name' => self::clean_name($cm->name),
            'url' => $locked ? '' : $cm->url->out(false),
            'icon' => $icon,
            'tone' => $tone,
            'kind' => $kind,
            'lesson' => $lesson,
            'tracked' => $tracked,
            'done' => $done,
            'locked' => $locked,
            'current' => (int) $cm->id === $nextcmid,
            'todo' => !$done && !$locked,
        ];
    }
}
