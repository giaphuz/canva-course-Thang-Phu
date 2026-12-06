<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\task;

use local_edtech\local\state;
use local_edtech\local\util;

/**
 * Chốt chuỗi hằng ngày: ngày hôm qua ai không học thì dùng thẻ bảo vệ hoặc về 0.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class settle_streaks extends \core\task\scheduled_task {

    /** Tên tác vụ. */
    public function get_name(): string {
        return get_string('task_settle', 'local_edtech');
    }

    /** Thực thi. */
    public function execute(): void {
        global $DB;
        $today = util::daykey();
        $yesterday = util::dayshift($today, -1);
        $rs = $DB->get_recordset_select('local_edtech_state', 'streak > 0 AND lastday < ?', [$yesterday]);
        $count = 0;
        foreach ($rs as $st) {
            $result = state::settle($st, $today);
            if ($result['changed']) {
                state::save($st);
                $count++;
            }
        }
        $rs->close();
        // Lộ trình đã đổi hôm qua: bắt đầu dùng từ hôm nay.
        $rs = $DB->get_recordset_select('local_edtech_state', "nextpath <> '' AND nextpathday > 0 AND nextpathday <= ?", [$today]);
        foreach ($rs as $st) {
            if (state::apply_pending_path($st, $today)) {
                state::save($st);
            }
        }
        $rs->close();
        mtrace("local_edtech: đã chốt chuỗi cho {$count} người.");
    }
}
