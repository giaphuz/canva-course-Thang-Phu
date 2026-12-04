<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\task;

use local_edtech\local\leaderboard;
use local_edtech\local\util;

/**
 * Ngày 1 hằng tháng: gửi lời chúc mừng và phần thưởng cho top 5 mỗi bảng lộ trình (thông báo + email).
 * Phần thưởng hiện là DEMO (thư chúc mừng + thông tin nhận quà); ban tổ chức thay nội dung quà thật trong cài đặt plugin.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class monthly_rewards extends \core\task\scheduled_task {

    /** Tên tác vụ. */
    public function get_name(): string {
        return get_string('task_rewards', 'local_edtech');
    }

    /** Thực thi. */
    public function execute(): void {
        $courseid = util::courseid();
        $reward = get_config('local_edtech', 'rewardtext') ?: 'Phần quà DEMO: ban tổ chức sẽ liên hệ qua email này để gửi quà.';
        $month = userdate(strtotime('-1 day'), '%m/%Y');
        $url = new \moodle_url('/local/edtech/leaderboard.php');
        $sent = 0;
        foreach (util::paths() as $path => $def) {
            foreach (array_slice(leaderboard::rows($path, $courseid), 0, 5) as $row) {
                if ((int) $row->streak <= 0) {
                    continue;
                }
                $user = \core_user::get_user($row->id);
                $text = "Chúc mừng {$user->firstname}! Bạn đứng hạng {$row->rank} bảng {$def['label']} tháng {$month} "
                    . "với chuỗi {$row->streak} ngày. {$reward}";
                if (!\local_edtech\local\verify::is_verified((int) $user->id)) {
                    // Chưa xác nhận Gmail: chưa gửi nội dung nhận quà, chỉ nhắc xác nhận.
                    $text = "Chúc mừng {$user->firstname}! Bạn đứng hạng {$row->rank} bảng {$def['label']} tháng {$month}. "
                        . 'Hãy xác nhận Gmail (bấm link trong thư của ếch Tếch, hoặc Gửi lại thư trong khoá học) để ban tổ chức gửi quà cho bạn.';
                }
                $message = new \core\message\message();
                $message->component = 'local_edtech';
                $message->name = 'monthlyreward';
                $message->userfrom = \core_user::get_noreply_user();
                $message->userto = $user;
                $message->subject = "🏆 Top {$row->rank} bảng {$def['label']} tháng {$month}";
                $message->fullmessage = $text;
                $message->fullmessageformat = FORMAT_PLAIN;
                $message->fullmessagehtml = '<p>' . s($text) . '</p><p><a href="' . $url->out() . '">Xem bảng xếp hạng</a></p>';
                $message->smallmessage = "Bạn vào top 5 bảng {$def['label']} tháng {$month}!";
                $message->notification = 1;
                $message->contexturl = $url->out(false);
                $message->contexturlname = 'Bảng xếp hạng';
                $message->courseid = $courseid;
                try {
                    message_send($message);
                    $sent++;
                } catch (\Throwable $e) {
                    mtrace('  lỗi gửi thưởng cho ' . $row->id . ': ' . $e->getMessage());
                }
            }
        }
        mtrace("local_edtech: đã gửi thư chúc mừng top 5 cho {$sent} người.");
    }
}
