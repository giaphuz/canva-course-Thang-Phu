<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Học viên gửi / sửa / huỷ đơn vào khoá (từ mục "Các khoá của CLB" trên trang Tổng quan khoá học).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\requests;

require_once(__DIR__ . '/../../config.php');

require_login(null, false);
require_sesskey();
if (isguestuser()) {
    throw new require_login_exception('Khách không gửi đơn được.');
}

$action = optional_param('action', 'submit', PARAM_ALPHA);
$back = new moodle_url('/local/edtech/tongquan.php', [], 'cac-khoa');

if ($action === 'cancel') {
    $ok = requests::cancel((int) $USER->id, required_param('requestid', PARAM_INT));
    redirect($back, $ok ? 'Đã huỷ đơn.' : 'Không huỷ được đơn này.', null,
        $ok ? \core\output\notification::NOTIFY_SUCCESS : \core\output\notification::NOTIFY_WARNING);
}

$res = requests::submit((int) $USER->id, required_param('courseid', PARAM_INT),
    optional_param('source', '', PARAM_ALPHA), optional_param('note', '', PARAM_TEXT), true,
    optional_param('code', '', PARAM_TEXT));
redirect($back, $res['message'], null, $res['ok'] ? \core\output\notification::NOTIFY_SUCCESS : \core\output\notification::NOTIFY_WARNING);
