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
 * 19:30: Ếch Tếch nhắc những học viên chưa học đủ để giữ chuỗi hôm nay (thông báo trong khoá + email).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class study_reminders extends \core\task\scheduled_task {

    /** Tên tác vụ. */
    public function get_name(): string {
        return get_string('task_reminders', 'local_edtech');
    }

    /** Thực thi. */
    public function execute(): void {
        global $DB;
        $courseid = util::courseid();
        $context = \context_course::instance($courseid, IGNORE_MISSING);
        if (!$context) {
            return;
        }
        $today = util::daykey();
        [$esql, $params] = get_enrolled_sql($context, 'moodle/course:isincompletionreports', 0, true);
        $sql = "SELECT s.* FROM {local_edtech_state} s JOIN ($esql) je ON je.id = s.userid
                 WHERE s.path IS NOT NULL AND s.path <> ''
              ORDER BY s.streak DESC, s.userid ASC";
        // Gmail cá nhân chỉ gửi được khoảng 500 thư mỗi ngày (tính cả thư xác nhận, thư duyệt đơn). Quá trần thì dừng nhắc,
        // ưu tiên người đang có chuỗi dài, để các thư quan trọng khác vẫn đi được.
        $max = util::setting('remindermax', 300);
        $url = new \moodle_url('/course/view.php', ['id' => $courseid]);
        $sent = 0;
        foreach ($DB->get_records_sql($sql, $params) as $st) {
            $prefs = json_decode((string) $st->prefs, true) ?: [];
            if (isset($prefs['reminders']) && empty($prefs['reminders'])) {
                continue;
            }
            if ($max > 0 && $sent >= $max) {
                mtrace("local_edtech: đạt mức trần {$max} thư nhắc hôm nay, dừng (chỉnh ở Cài đặt chung của Khoá Canva).");
                break;
            }
            $day = $DB->get_record('local_edtech_day', ['userid' => $st->userid, 'day' => $today]);
            if ($day && $day->earned) {
                continue;
            }
            $sum = state::summary($st, $day ?: null);
            $user = \core_user::get_user($st->userid);
            if (!$user || $user->deleted || $user->suspended) {
                continue;
            }
            $streak = (int) $st->streak;
            $need = $sum['needminutes'];
            $text = $sum['needseconds'] === 0
                ? 'Hôm nay bạn chưa ghé khoá Canva. Chỉ cần vào học một chút là giữ được chuỗi!'
                : "Hôm nay bạn mới học {$sum['todayminutes']}/{$need} phút. Học thêm một chút trước nửa đêm để "
                    . ($streak > 0 ? "giữ chuỗi {$streak} ngày 🔥." : 'bắt đầu chuỗi mới 🔥.');
            $message = new \core\message\message();
            $message->component = 'local_edtech';
            $message->name = 'studyreminder';
            $message->userfrom = \core_user::get_noreply_user();
            $message->userto = $user;
            $message->subject = 'Ếch Tếch nhắc bạn giữ chuỗi học Canva';
            $message->fullmessage = $text . "\n\nVào học: " . $url->out(false);
            $message->fullmessageformat = FORMAT_PLAIN;
            $message->fullmessagehtml = '<p>' . s($text) . '</p><p><a href="' . $url->out() . '">Tiếp tục học</a></p>'
                . ($st->freezes > 0 ? '<p>Bạn đang có ' . (int) $st->freezes . ' thẻ bảo vệ: nếu lỡ hôm nay, thẻ sẽ tự dùng.</p>' : '');
            $message->smallmessage = $text;
            $message->notification = 1;
            $message->contexturl = $url->out(false);
            $message->contexturlname = 'Khoá học Canva';
            $message->courseid = $courseid;
            try {
                message_send($message);
                $sent++;
            } catch (\Throwable $e) {
                mtrace('  lỗi gửi nhắc cho ' . $st->userid . ': ' . $e->getMessage());
            }
        }
        mtrace("local_edtech: đã nhắc học {$sent} người.");
    }
}
