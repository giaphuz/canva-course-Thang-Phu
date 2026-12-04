<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Khối "Góc học tập" cho cột phải.
 *
 * @package    block_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_edtech extends block_base {

    /** Khởi tạo. */
    public function init() {
        $this->title = get_string('pluginname', 'block_edtech');
    }

    /** Dùng ở trang khoá học và trang hoạt động. */
    public function applicable_formats() {
        return ['course-view' => true, 'mod' => true, 'site' => false, 'my' => false];
    }

    /** Một khối mỗi trang. */
    public function instance_allow_multiple() {
        return false;
    }

    /** Ẩn tiêu đề, nội dung tự có tiêu đề từng thẻ. */
    public function hide_header() {
        return true;
    }

    /** Không có cài đặt riêng. */
    public function has_config() {
        return false;
    }

    /** Nội dung. */
    public function get_content() {
        if ($this->content !== null) {
            return $this->content;
        }
        $this->content = new stdClass();
        $this->content->footer = '';
        $this->content->text = '';
        if (!isloggedin() || isguestuser()) {
            return $this->content;
        }
        try {
            $renderer = $this->page->get_renderer('local_edtech');
            $this->content->text = $renderer->hub((int) $this->page->course->id);
        } catch (\Throwable $e) {
            debugging('block_edtech: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
        return $this->content;
    }
}
