<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Trang của giao diện học viên (khung ứng dụng riêng, không có thanh và ngăn của Moodle).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class app {

    /**
     * Dựng và in một trang (home hoặc path).
     */
    public static function render(string $page): void {
        global $PAGE, $USER, $OUTPUT, $SESSION;

        require_login();
        if (isguestuser()) {
            redirect(new \moodle_url('/local/edtech/index.php', ['auth' => 'login']));
        }
        // Đã về giao diện học viên: bỏ cờ "xem kiểu Moodle gốc".
        unset($SESSION->edtech_classic);

        $courseid = util::courseid();
        $course = get_course($courseid);
        $context = \context_course::instance($courseid);
        if (!is_enrolled($context, $USER, '', true) && !has_capability('moodle/course:view', $context)) {
            redirect(new \moodle_url('/'));
        }

        $titles = ['home' => 'Tổng quan', 'path' => 'Lộ trình'];
        $PAGE->set_url(new \moodle_url('/local/edtech/' . ($page === 'path' ? 'path' : 'home') . '.php'));
        $PAGE->set_context($context);
        $PAGE->set_course($course);
        $PAGE->set_pagelayout('embedded');
        $PAGE->set_title($titles[$page] . ' · ' . format_string($course->shortname));
        $PAGE->add_body_class('edtech-app-page');
        $rev = filemtime(__DIR__ . '/../../app.css');
        $PAGE->requires->css(new \moodle_url('/local/edtech/app.css', ['v' => $rev]));

        $data = dashboard::export($course, $USER, $page);
        $data['sprite'] = $OUTPUT->render_from_template('local_edtech/icons', []);

        echo $OUTPUT->header();
        echo $OUTPUT->render_from_template('local_edtech/app', $data);
        echo $OUTPUT->footer();
    }
}
