<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Ếch Tếch: lời nhắc ở giữa trang khoá học, nút "Tiếp tục học" và bản đồ các phần.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assistant {

    /**
     * Mọi hoạt động theo đúng thứ tự trên trang khoá (hoạt động trong mục con nằm tại vị trí của mục con).
     *
     * @return array<int, array{cm: \cm_info, top: \section_info}>
     */
    public static function ordered(\course_modinfo $modinfo): array {
        $out = [];
        foreach ($modinfo->get_section_info_all() as $section) {
            if (method_exists($section, 'is_delegated') && $section->is_delegated()) {
                continue;
            }
            self::walk($modinfo, $section, $section, $out);
        }
        return $out;
    }

    /** Đi qua một mục, đệ quy vào mục con. */
    protected static function walk(\course_modinfo $modinfo, \section_info $section, \section_info $top, array &$out): void {
        foreach ($modinfo->sections[$section->section] ?? [] as $cmid) {
            $cm = $modinfo->get_cm($cmid);
            if ($cm->deletioninprogress) {
                continue;
            }
            if ($cm->modname === 'subsection' && method_exists($cm, 'get_delegated_section_info')) {
                $sub = $cm->get_delegated_section_info();
                if ($sub) {
                    self::walk($modinfo, $sub, $top, $out);
                }
                continue;
            }
            $out[] = ['cm' => $cm, 'top' => $top];
        }
    }

    /**
     * Toàn bộ dữ liệu cho khối ếch Tếch ở trang khoá học.
     *
     * @return array
     */
    public static function hero(\stdClass $course, \stdClass $user): array {
        $modinfo = get_fast_modinfo($course, $user->id);
        $completion = new \completion_info($course);
        $items = self::ordered($modinfo);

        $next = null;
        $done = 0;
        $total = 0;
        $sections = [];
        foreach ($items as $item) {
            /** @var \cm_info $cm */
            $cm = $item['cm'];
            $top = $item['top'];
            $key = $top->id;
            if (!isset($sections[$key])) {
                $sections[$key] = ['id' => $top->id, 'num' => $top->section,
                    'name' => get_section_name($course, $top), 'total' => 0, 'done' => 0, 'open' => 0, 'rows' => []];
            }
            if ($cm->is_visible_on_course_page() && $cm->url && $cm->modname !== 'label') {
                $sections[$key]['rows'][] = $cm;
            }
            if (!$cm->is_visible_on_course_page() || $completion->is_enabled($cm) == COMPLETION_TRACKING_NONE) {
                continue;
            }
            $total++;
            $sections[$key]['total']++;
            $state = $completion->get_data($cm, false, $user->id)->completionstate;
            $complete = in_array($state, [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS]);
            if ($complete) {
                $done++;
                $sections[$key]['done']++;
            }
            if ($cm->uservisible) {
                $sections[$key]['open']++;
                if (!$complete && !$next) {
                    $next = $cm;
                }
            }
        }

        $map = [];
        $i = 0;
        $nexttop = $next ? self::top_of($items, $next)->id : 0;
        foreach ($sections as $s) {
            if ($s['num'] == 0 && $s['total'] === 0) {
                continue;
            }
            $locked = $s['total'] > 0 && $s['open'] === 0;
            [$kicker, $title] = self::split_name(format_string($s['name']));
            $map[] = [
                'kicker' => $kicker ?: ($s['num'] == 0 ? 'Bắt đầu' : 'Phần ' . $s['num']),
                'title' => $title,
                'badge' => preg_match('/(\d+)$/u', $kicker, $mm) ? $mm[1] : ($s['num'] == 0 ? '★' : '<i class="edt-i3d edt-i3d--co-dich" aria-hidden="true"></i>'),
                'groups' => self::groups($modinfo, $completion, $s['rows'], $user->id, $next),
                'expanded' => $nexttop ? $s['id'] == $nexttop : $i === 0,
                'name' => $s['name'],
                'url' => (new \moodle_url('/course/section.php', ['id' => $s['id']]))->out(false),
                'done' => $s['done'],
                'total' => $s['total'],
                'percent' => $s['total'] ? (int) round(100 * $s['done'] / $s['total']) : 0,
                'locked' => $locked,
                'complete' => $s['total'] > 0 && $s['done'] === $s['total'],
                'current' => $next && $s['id'] == self::top_of($items, $next)->id,
                'index' => $i++,
            ];
        }

        $isnew = $done === 0;
        $st = state::get($user->id);
        $summary = state::summary($st);
        $due = srs::due_count($user->id);
        $rank = leaderboard::rank_of($user->id, $course->id);
        $name = $user->firstname;

        $lines = [];
        if ($isnew) {
            $lines[] = ['pose' => 'wave', 'pointer' => true,
                'text' => "Chào <b>{$name}</b>! Mình là <b>Ếch Tếch</b>. Bấm <b>Bắt đầu học</b> nhé!"];
        } else if ($next) {
            $lines[] = ['pose' => 'book', 'pointer' => false,
                'text' => "Chào <b>{$name}</b>! Học tiếp bài đang dở nhé."];
        } else {
            $lines[] = ['pose' => 'cheer', 'pointer' => false,
                'text' => "Xong hết phần đang mở rồi, <b>{$name}</b>! Ghé <b>Phòng tranh</b> khoe sản phẩm nhé."];
        }
        if ($rank > 0 && $rank <= 3) {
            $lines[] = ['pose' => 'cheer', 'pointer' => false,
                'text' => "Bạn đang <b>hạng {$rank}</b> bảng tháng này. Học đều để giữ chỗ nhé!"];
        }
        if ($due > 0) {
            $lines[] = ['pose' => 'magnifier', 'pointer' => false,
                'text' => "Có <b>{$due} câu</b> cần ôn ở cột phải."];
        }
        if (!$isnew && !$st->path) {
            $lines[] = ['pose' => 'megaphone', 'pointer' => false,
                'text' => 'Chọn <b>lộ trình</b> để có mục tiêu mỗi ngày nhé.'];
        }
        if (!$isnew && $summary['needseconds'] > 0) {
            if ($summary['earnedtoday']) {
                $lines[] = ['pose' => 'cheer', 'pointer' => false,
                    'text' => "Đã giữ chuỗi <i class=\"edt-i3d edt-i3d--lua\" aria-hidden=\"true\"></i> <b>{$summary['streak']} ngày</b>!"];
            } else {
                $left = max(1, $summary['needminutes'] - $summary['todayminutes']);
                $lines[] = ['pose' => 'book', 'pointer' => false,
                    'text' => "Thêm <b>{$left} phút</b> nữa để giữ chuỗi <i class=\"edt-i3d edt-i3d--lua\" aria-hidden=\"true\"></i>."];
            }
        }
        if ($next && $next->modname === 'quiz') {
            $lines[] = ['pose' => 'letter', 'pointer' => false,
                'text' => 'Đúng ngay lần đầu được cộng sao <i class="edt-i3d edt-i3d--sao" aria-hidden="true"></i>.'];
        }

        $modules = count(array_filter($map, fn($m) => strpos($m['kicker'], 'Module') === 0));
        $lessons = 0;
        foreach ($modinfo->get_cms() as $c) {
            if ($c->modname === 'subsection' && $c->is_visible_on_course_page()) {
                $lessons++;
            }
        }
        return [
            'coursename' => $fullname = format_string($course->fullname, true, ['context' => \context_course::instance($course->id)]),
            'coursetitle' => trim(explode(':', $fullname, 2)[0]),
            'coursesub' => strpos($fullname, ':') !== false ? trim(explode(':', $fullname, 2)[1]) : '',
            'facts' => array_values(array_filter([
                ['text' => 'Miễn phí'],
                $modules ? ['text' => $modules . ' module'] : null,
                $lessons ? ['text' => $lessons . ' bài học'] : null,
                ['text' => 'Học theo sản phẩm'],
            ])),
            'name' => $name,
            'isnew' => $isnew,
            'lines' => $lines,
            'first' => $lines[0],
            'pose' => util::frog_url($lines[0]['pose']),
            'frogs' => array_map(fn($l) => util::frog_url($l['pose']), $lines),
            'hasnext' => (bool) $next,
            // Đã học hết phần đang mở: vẫn có nút để đi tiếp (Phòng tranh), không để banner cụt.
            'doneurl' => $next ? '' : self::gallery_url($modinfo),
            'nexturl' => $next ? $next->url?->out(false) ?? (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false) : '',
            'nextname' => $next ? format_string($next->name) : '',
            'nextsection' => $next ? get_section_name($course, self::top_of($items, $next)) : '',
            'ctalabel' => $isnew ? 'Bắt đầu học' : 'Tiếp tục học',
            'starturl' => !empty($map) ? $map[0]['url'] : '',
            'done' => $done,
            'total' => $total,
            'percent' => $total ? (int) round(100 * $done / $total) : 0,
            'map' => $map,
            'summary' => $summary,
            'due' => $due,
            'rank' => $rank,
            'linesjson' => json_encode(array_map(fn($l) => ['text' => $l['text'], 'pose' => util::frog_url($l['pose']),
                'pointer' => $l['pointer']], $lines), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT),
        ];
    }

    /** Địa chỉ diễn đàn "Phòng tranh" (nơi khoe sản phẩm sau khi học xong phần đang mở), rỗng nếu không có. */
    protected static function gallery_url(\course_modinfo $modinfo): string {
        foreach ($modinfo->get_instances_of('forum') as $cm) {
            if ($cm->uservisible && $cm->url && stripos(format_string($cm->name), 'Phòng tranh') !== false) {
                return $cm->url->out(false);
            }
        }
        return '';
    }

    /** Loại hoạt động: nhãn ngắn và nhóm màu. */
    public const TYPES = [
        'interactivevideo' => ['Video', 'video'], 'resource' => ['Tài liệu', 'read'], 'page' => ['Bài đọc', 'read'],
        'book' => ['Bài đọc', 'read'], 'url' => ['Liên kết', 'read'], 'quiz' => ['Kiểm tra nhanh', 'quiz'],
        'assign' => ['Nộp sản phẩm', 'make'], 'checklist' => ['Phiếu kỹ năng', 'make'], 'scorm' => ['Tương tác', 'play'],
        'h5pactivity' => ['Trò chơi', 'play'], 'customcert' => ['Chứng nhận', 'award'], 'feedback' => ['Khảo sát', 'talk'],
        'choice' => ['Lựa chọn', 'talk'], 'forum' => ['Diễn đàn', 'talk'], 'glossary' => ['Từ điển', 'read'],
    ];

    /** Tách "Module 0 · Nền tảng…" thành ["Module 0", "Nền tảng…"]. */
    protected static function split_name(string $name): array {
        $parts = preg_split('/\s+·\s+/u', $name, 2);
        return count($parts) === 2 ? [$parts[0], $parts[1]] : ['', $name];
    }

    /**
     * Các dòng hoạt động của một phần, gom theo mục con (bài học).
     *
     * @param \cm_info[] $rows
     */
    protected static function groups(\course_modinfo $modinfo, \completion_info $completion, array $rows, int $userid,
            ?\cm_info $next): array {
        $groups = [];
        foreach ($rows as $cm) {
            $sec = $cm->get_section_info();
            $gkey = $sec->id;
            if (!isset($groups[$gkey])) {
                $delegated = method_exists($sec, 'is_delegated') && $sec->is_delegated();
                $groups[$gkey] = ['title' => $delegated ? format_string($sec->name) : '', 'items' => []];
            }
            $tracked = $completion->is_enabled($cm) != COMPLETION_TRACKING_NONE;
            $state = $tracked ? $completion->get_data($cm, false, $userid)->completionstate : 0;
            $complete = $tracked && in_array($state, [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS]);
            [$label, $kind] = self::TYPES[$cm->modname] ?? [get_string('modulename', $cm->modname), 'other'];
            $name = format_string($cm->name);
            // Trong một bài, bỏ tiền tố "Bài 0.1 · " cho đỡ chữ.
            $name = preg_replace('/^Bài\s+\d+(\.\d+)?\s+·\s+/u', '', $name);
            $groups[$gkey]['items'][] = [
                'name' => $name,
                'url' => $cm->uservisible ? $cm->url->out(false) : '',
                'locked' => !$cm->uservisible,
                'label' => $label,
                'kind' => $kind,
                'icon' => $cm->get_icon_url()->out(false),
                'complete' => $complete,
                'current' => $next && $next->id == $cm->id,
            ];
        }
        $out = array_values($groups);
        foreach ($out as &$g) {
            $g['hastitle'] = $g['title'] !== '';
        }
        return $out;
    }

    /** Mục cấp trên chứa một hoạt động. */
    protected static function top_of(array $items, \cm_info $cm): \section_info {
        foreach ($items as $item) {
            if ($item['cm']->id == $cm->id) {
                return $item['top'];
            }
        }
        return $cm->get_section_info();
    }
}
