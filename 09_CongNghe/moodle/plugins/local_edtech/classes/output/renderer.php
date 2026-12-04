<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\output;

/**
 * Renderer của local_edtech.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class renderer extends \plugin_renderer_base {

    /** Nội dung cột phải. */
    public function hub(int $courseid): string {
        global $USER;
        if (!isloggedin() || isguestuser()) {
            return '';
        }
        return $this->render_from_template('local_edtech/hub', \local_edtech\local\hub::export($courseid, $USER));
    }
}
