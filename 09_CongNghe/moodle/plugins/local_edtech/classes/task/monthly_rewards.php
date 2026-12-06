<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\task;

use local_edtech\local\leaderboard;
use local_edtech\local\points;
use local_edtech\local\util;

/**
 * Ngày 1 hằng tháng: gửi lời chúc mừng và phần thưởng cho top 5 bảng tháng vừa qua và người tiến bộ nhất (thông báo + email).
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
        $month = points::month_label(points::month_start(-1));
        $sent = 0;
        $top = array_slice(leaderboard::month(-1, $courseid), 0, 5);
        foreach ($top as $row) {
            $sent += (int) $this->send((int) $row->id, "Top {$row->rank} bảng xếp hạng tháng {$month}",
                "Bạn đứng hạng {$row->rank} bảng xếp hạng tháng {$month} với {$row->pts} điểm.", $courseid);
        }
        $improved = leaderboard::most_improved(-1, array_map(fn($r) => (int) $r->id, $top), $courseid);
        if ($improved) {
            $sent += (int) $this->send((int) $improved->id, "Tiến bộ nhất tháng {$month}",
                "Bạn là người tiến bộ nhất tháng {$month}: {$improved->pts} điểm, tăng {$improved->gain} điểm so với tháng trước.",
                $courseid);
        }
        mtrace("local_edtech: đã gửi thư chúc mừng tháng {$month} cho {$sent} người.");
    }

    /** Gửi một thư chúc mừng (thông báo + email); chưa xác nhận Gmail thì chỉ nhắc xác nhận. */
    protected function send(int $userid, string $title, string $line, int $courseid): bool {
        $reward = get_config('local_edtech', 'rewardtext') ?: 'Phần quà DEMO: ban tổ chức sẽ liên hệ qua email này để gửi quà.';
        $url = new \moodle_url('/local/edtech/leaderboard.php', ['view' => 'prev']);
        $user = \core_user::get_user($userid);
        $text = "Chúc mừng {$user->firstname}! {$line} {$reward}";
        if (!\local_edtech\local\verify::is_verified($userid)) {
            $text = "Chúc mừng {$user->firstname}! {$line} "
                . 'Hãy xác nhận Gmail (bấm link trong thư của ếch Tếch, hoặc Gửi lại thư trong khoá học) để ban tổ chức gửi quà cho bạn.';
        }
        $message = new \core\message\message();
        $message->component = 'local_edtech';
        $message->name = 'monthlyreward';
        $message->userfrom = \core_user::get_noreply_user();
        $message->userto = $user;
        $message->subject = "🏆 {$title}";
        $message->fullmessage = $text;
        $message->fullmessageformat = FORMAT_PLAIN;
        $message->fullmessagehtml = '<p>' . s($text) . '</p><p><a href="' . $url->out() . '">Xem bảng xếp hạng</a></p>';
        $message->smallmessage = $title;
        $message->notification = 1;
        $message->contexturl = $url->out(false);
        $message->contexturlname = 'Bảng xếp hạng';
        $message->courseid = $courseid;
        try {
            message_send($message);
            return true;
        } catch (\Throwable $e) {
            mtrace('  lỗi gửi thưởng cho ' . $userid . ': ' . $e->getMessage());
            return false;
        }
    }
}
