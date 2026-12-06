<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\task;

use tool_dataprivacy\api;

/**
 * Tự duyệt yêu cầu "Xoá tài khoản của tôi" sau N ngày chờ (mặc định 3).
 *
 * Chỉ duyệt yêu cầu xoá do chính người dùng gửi (từ nút trong trang cá nhân hoặc trang Yêu cầu dữ liệu của Moodle),
 * đang chờ duyệt và đã gửi đủ N ngày. Trong thời gian chờ, người dùng huỷ được; admin vẫn duyệt hoặc từ chối sớm được.
 * Sau khi duyệt, tác vụ của Moodle (tool_dataprivacy) xoá dữ liệu.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class approve_delete_requests extends \core\task\scheduled_task {

    /** Tên tác vụ. */
    public function get_name(): string {
        return get_string('task_approvedelete', 'local_edtech');
    }

    /** Số ngày chờ trước khi tự xoá. */
    public static function delay_days(): int {
        $days = get_config('local_edtech', 'deletedelaydays');
        return $days === false || $days === '' ? 3 : max(0, (int) $days);
    }

    /** Thực thi. */
    public function execute(): void {
        global $DB;
        if (!class_exists(api::class)) {
            return;
        }
        $cutoff = time() - self::delay_days() * DAYSECS;
        // Người gửi = chủ tài khoản: không đụng tới yêu cầu do admin tạo hay yêu cầu tự sinh khi admin xoá người dùng.
        $sql = "SELECT r.id, r.userid
                  FROM {tool_dataprivacy_request} r
                  JOIN {user} u ON u.id = r.userid AND u.deleted = 0
                 WHERE r.type = :type AND r.status = :status AND r.requestedby = r.userid AND r.timecreated <= :cutoff";
        $requests = $DB->get_records_sql($sql, ['type' => api::DATAREQUEST_TYPE_DELETE,
            'status' => api::DATAREQUEST_STATUS_AWAITING_APPROVAL, 'cutoff' => $cutoff]);
        if (!$requests) {
            return;
        }
        $admin = get_admin();
        \core\session\manager::set_user($admin);
        $done = 0;
        foreach ($requests as $r) {
            if (is_siteadmin($r->userid)) {
                continue;
            }
            try {
                api::approve_data_request($r->id);
                $done++;
            } catch (\Throwable $e) {
                mtrace("  local_edtech: không duyệt được yêu cầu {$r->id}: " . $e->getMessage());
            }
        }
        mtrace("local_edtech: đã tự duyệt {$done} yêu cầu xoá tài khoản (chờ " . self::delay_days() . ' ngày).');
    }
}
