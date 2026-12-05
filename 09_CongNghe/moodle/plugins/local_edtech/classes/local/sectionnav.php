<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Thanh "Trước / Tiếp theo" ở cạnh dưới trang một phần (course/section.php): module và bài (mục con).
 *
 * Moodle 5.3 đã có thanh này ở trang hoạt động (course linear navigation) nhưng không có ở trang phần.
 * Thứ tự đọc: Mở đầu → Module 0 → Bài 0.1 → Bài 0.2 → Module 1 → Bài 1.1 … (mục con nằm đúng chỗ trong module cha).
 * Dùng cùng lớp CSS với thanh của Moodle để hai nơi trông giống nhau.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sectionnav {

    /** Trang hiện tại có cần thanh này không. */
    public static function applies(\moodle_page $page): bool {
        return $page->cm === null
            && !empty($page->course->id)
            && strpos((string) $page->pagetype, 'course-view-section-') === 0
            && !$page->user_is_editing()
            && !$page->has_sticky_footer();
    }

    /**
     * Các phần học viên mở được, theo thứ tự đọc.
     *
     * @return \section_info[]
     */
    public static function reading_order(\stdClass $course): array {
        $modinfo = get_fast_modinfo($course);
        $order = [];
        $walk = function(\section_info $s) use (&$walk, &$order, $modinfo) {
            if ($s->uservisible) {
                $order[] = $s;
            }
            foreach ($modinfo->sections[$s->section] ?? [] as $cmid) {
                $cm = $modinfo->cms[$cmid];
                if ($cm->modname === 'subsection' && ($child = $cm->get_delegated_section_info())) {
                    $walk($child);
                }
            }
        };
        foreach ($modinfo->get_section_info_all() as $s) {
            if (empty($s->component)) {
                $walk($s);
            }
        }
        return $order;
    }

    /** HTML của thanh (đã bọc trong sticky footer của Moodle), hoặc '' nếu phần này không có trong thứ tự. */
    public static function html(\moodle_page $page, \renderer_base $renderer): string {
        $sectionid = optional_param('id', 0, PARAM_INT);
        if (!$sectionid) {
            return '';
        }
        $course = $page->course;
        $order = self::reading_order($course);
        $index = null;
        foreach ($order as $i => $s) {
            if ((int) $s->id === $sectionid) {
                $index = $i;
                break;
            }
        }
        if ($index === null) {
            return '';
        }
        $name = function(\section_info $s) use ($course): string {
            return format_string(get_section_name($course, $s), true, ['context' => \context_course::instance($course->id)]);
        };
        $url = function(\section_info $s): string {
            return (new \moodle_url('/course/section.php', ['id' => $s->id]))->out(false);
        };

        $prev = $order[$index - 1] ?? null;
        $next = $order[$index + 1] ?? null;
        $html = '<div class="course-linear-navigation-footer-content d-flex w-100 align-items-center px-2 px-sm-0 edtech-secnav">';
        if ($prev) {
            $html .= '<a href="' . s($url($prev)) . '" class="course-linear-navigation-link text-decoration-none d-inline-flex align-items-center gap-1" title="' . s($name($prev)) . '">'
                . '<span aria-hidden="true">←</span><span class="edtech-secnav__label">Trước<span class="edtech-secnav__name">'
                . s($name($prev)) . '</span></span></a>';
        }
        $html .= '<div class="d-flex align-items-center gap-4 ms-auto" data-for="course-linear-navigation-footer">';
        if ($next) {
            $html .= '<a href="' . s($url($next)) . '" class="course-linear-navigation-link text-decoration-none d-inline-flex align-items-center gap-1 ms-auto" title="' . s($name($next)) . '">'
                . '<span class="edtech-secnav__label">Tiếp theo<span class="edtech-secnav__name">' . s($name($next)) . '</span></span>'
                . '<span aria-hidden="true">→</span></a>';
        } else {
            $html .= '<a href="' . s((new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false)) . '" class="course-linear-navigation-link text-decoration-none d-inline-flex align-items-center gap-1 ms-auto">'
                . s(get_string('backtocourse')) . '</a>';
        }
        $html .= '</div></div>';
        return $renderer->render(new \core\output\sticky_footer($html, 'course-linear-navigation'));
    }
}
