<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Bản PDF của một bài đọc: ?id=<mã hoạt động>[&dl=1 để tải về thay vì xem].
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\pagepdf;

require_once(__DIR__ . '/../../config.php');

$cmid = required_param('id', PARAM_INT);
$download = optional_param('dl', 0, PARAM_BOOL);
[$course, $cm] = get_course_and_cm_from_cmid($cmid, 'page');
require_login($course, false, $cm);
require_capability('mod/page:view', context_module::instance($cm->id));
if (!pagepdf::available($cm)) {
    throw new moodle_exception('nopermissions', 'error', '', 'xem bản PDF của bài này');
}
// Giải phóng phiên: dựng PDF có thể mất vài giây, không để chặn các trang khác của học viên.
\core\session\manager::write_close();

$PAGE->set_url('/local/edtech/pagepdf.php', ['id' => $cmid]);
$PAGE->set_context(context_module::instance($cm->id));
$PAGE->set_cm($cm, $course);

$file = pagepdf::get($course, $cm);
if (!$file) {
    throw new moodle_exception('generalexceptionmessage', 'error', new moodle_url('/mod/page/view.php', ['id' => $cmid]),
        'Chưa tạo được bản PDF lúc này, bạn thử lại sau ít phút nhé.');
}
send_stored_file($file, 0, 0, (bool) $download, ['filename' => $file->get_filename(), 'dontdie' => false]);
