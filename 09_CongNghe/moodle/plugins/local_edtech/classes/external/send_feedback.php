<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;

/**
 * Gửi thư góp ý / nhờ trợ giúp / báo lỗi. Dùng được khi chưa đăng nhập (trang đăng nhập, đăng ký).
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class send_feedback extends external_api {

    /** Tham số. */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'kind' => new external_value(PARAM_ALPHA, 'gopy, trogiup hoặc baoloi'),
            'message' => new external_value(PARAM_TEXT, 'Nội dung'),
            'email' => new external_value(PARAM_RAW_TRIMMED, 'Email liên hệ (khi chưa đăng nhập)', VALUE_DEFAULT, ''),
            'pageurl' => new external_value(PARAM_URL, 'Trang đang xem', VALUE_DEFAULT, ''),
        ]);
    }

    /**
     * Thực thi.
     *
     * @param string $kind
     * @param string $message
     * @param string $email
     * @param string $pageurl
     * @return array
     */
    public static function execute(string $kind, string $message, string $email = '', string $pageurl = ''): array {
        global $DB, $USER;
        $params = self::validate_parameters(self::execute_parameters(), compact('kind', 'message', 'email', 'pageurl'));
        self::validate_context(\context_system::instance());

        $message = trim($params['message']);
        if (\core_text::strlen($message) < 3) {
            return ['ok' => false, 'text' => 'Bạn viết thêm vài chữ nhé.'];
        }
        $message = \core_text::substr($message, 0, 3000);
        $kind = in_array($params['kind'], ['gopy', 'trogiup', 'baoloi'], true) ? $params['kind'] : 'gopy';
        $userid = (isloggedin() && !isguestuser()) ? (int) $USER->id : 0;
        $email = $userid ? $USER->email : (validate_email($params['email']) ? $params['email'] : '');

        // Chống gửi dồn: tối đa 5 thư mỗi giờ cho mỗi phiên.
        $cache = \cache::make('local_edtech', 'feedbackrate');
        $key = $userid ? 'u' . $userid : 's' . sha1(session_id());
        $hits = array_filter((array) $cache->get($key), fn($t) => $t > time() - 3600);
        if (count($hits) >= 5) {
            return ['ok' => false, 'text' => 'Bạn đã gửi nhiều thư trong giờ qua. Ếch Tếch sẽ đọc hết rồi trả lời nhé!'];
        }
        $hits[] = time();
        $cache->set($key, $hits);

        $id = $DB->insert_record('local_edtech_feedback', (object) [
            'userid' => $userid, 'email' => $email, 'kind' => $kind, 'message' => $message,
            'pageurl' => \core_text::substr($params['pageurl'], 0, 1333), 'status' => 'new', 'timecreated' => time(),
        ]);

        $labels = ['gopy' => 'Góp ý', 'trogiup' => 'Cần trợ giúp', 'baoloi' => 'Báo lỗi'];
        $from = $userid ? fullname($USER) : ($email ?: 'Khách');
        $url = new \moodle_url('/local/edtech/feedbacks.php');
        foreach (get_admins() as $admin) {
            $msg = new \core\message\message();
            $msg->component = 'local_edtech';
            $msg->name = 'feedback';
            $msg->userfrom = \core_user::get_noreply_user();
            $msg->userto = $admin;
            $msg->subject = '[' . $labels[$kind] . '] từ ' . $from;
            $msg->fullmessage = $message . "\n\nTrang: " . $params['pageurl'] . "\nEmail: " . $email;
            $msg->fullmessageformat = FORMAT_PLAIN;
            $msg->fullmessagehtml = '<p>' . nl2br(s($message)) . '</p><p>Trang: ' . s($params['pageurl']) . '<br>Email: ' . s($email)
                . '</p><p><a href="' . $url->out() . '">Mở hộp thư góp ý</a></p>';
            $msg->smallmessage = $labels[$kind] . ' mới từ ' . $from;
            $msg->notification = 1;
            $msg->contexturl = $url->out(false);
            $msg->contexturlname = 'Hộp thư góp ý';
            try {
                message_send($msg);
            } catch (\Throwable $e) {
                debugging('local_edtech feedback: ' . $e->getMessage(), DEBUG_DEVELOPER);
            }
        }
        return ['ok' => (bool) $id, 'text' => 'Đã gửi! Cảm ơn bạn, Ếch Tếch đã chuyển thư cho ban quản trị.'];
    }

    /** Cấu trúc trả về. */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'ok' => new external_value(PARAM_BOOL, 'Đã gửi'),
            'text' => new external_value(PARAM_TEXT, 'Thông báo'),
        ]);
    }
}
