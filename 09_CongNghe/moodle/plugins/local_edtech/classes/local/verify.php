<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Xác nhận Gmail kiểu "vào học ngay, xác nhận sau".
 *
 * Người đăng ký bằng form vào học luôn và nhận thư có link xác nhận. Trạng thái lưu ở trường hồ sơ ẩn, khoá
 * "gmailxacnhan" (1 = đã xác nhận), nên điều kiện mở khoá có sẵn của Moodle (availability_profile) dùng được:
 * hoạt động chứng nhận chỉ mở khi Gmail đã xác nhận, nhờ vậy Moodle cũng không tự gửi chứng nhận vào Gmail chưa xác nhận.
 * Đăng nhập bằng Google và tài khoản có từ trước được coi là đã xác nhận.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class verify {
    /** Tên ngắn của trường hồ sơ. */
    const FIELD = 'gmailxacnhan';
    /** Link xác nhận dùng được trong bao nhiêu ngày. */
    const DAYS = 7;
    /** Khoảng cách tối thiểu giữa hai lần gửi lại (giây). */
    const RESEND = 60;

    /** Tạo trường hồ sơ ẩn nếu chưa có, trả về id. */
    public static function ensure_field(): int {
        global $DB;
        if ($id = $DB->get_field('user_info_field', 'id', ['shortname' => self::FIELD])) {
            return (int) $id;
        }
        $catid = $DB->get_field('user_info_category', 'id', ['name' => 'Thông tin đăng ký']);
        if (!$catid) {
            $catid = $DB->insert_record('user_info_category', (object) ['name' => 'Thông tin đăng ký',
                'sortorder' => $DB->count_records('user_info_category') + 1]);
        }
        return (int) $DB->insert_record('user_info_field', (object) [
            'shortname' => self::FIELD, 'name' => 'Đã xác nhận Gmail', 'datatype' => 'checkbox',
            'description' => '<p>Bật khi người dùng bấm link xác nhận trong thư (hoặc đăng nhập bằng Google).</p>',
            'descriptionformat' => FORMAT_HTML, 'categoryid' => $catid,
            'sortorder' => $DB->count_records('user_info_field', ['categoryid' => $catid]) + 1,
            // Khoá lại và ẩn: người dùng không tự tích được.
            'required' => 0, 'locked' => 1, 'visible' => 0, 'forceunique' => 0, 'signup' => 0,
            'defaultdata' => '0', 'defaultdataformat' => 0,
        ]);
    }

    /** Đã xác nhận chưa. Chưa có dữ liệu (tài khoản cũ) thì coi như đã xác nhận. */
    public static function is_verified(int $userid): bool {
        global $DB;
        $value = $DB->get_field_sql("SELECT d.data FROM {user_info_data} d JOIN {user_info_field} f ON f.id = d.fieldid
                                      WHERE d.userid = ? AND f.shortname = ?", [$userid, self::FIELD]);
        return $value === false || $value === null || (string) $value === '1';
    }

    /** Ghi trạng thái xác nhận. */
    public static function mark(int $userid, bool $verified): void {
        global $DB;
        $fieldid = self::ensure_field();
        $value = $verified ? '1' : '0';
        if ($id = $DB->get_field('user_info_data', 'id', ['userid' => $userid, 'fieldid' => $fieldid])) {
            $DB->set_field('user_info_data', 'data', $value, ['id' => $id]);
        } else {
            $DB->insert_record('user_info_data', (object) ['userid' => $userid, 'fieldid' => $fieldid, 'data' => $value,
                'dataformat' => 0]);
        }
        if ($verified) {
            unset_user_preference('local_edtech_verifytoken', $userid);
        }
    }

    /** Ghi "đã xác nhận" cho mọi tài khoản chưa có dữ liệu (tài khoản có từ trước khi có tính năng này). */
    public static function backfill(): int {
        global $DB;
        $fieldid = self::ensure_field();
        $sql = "SELECT u.id FROM {user} u
             LEFT JOIN {user_info_data} d ON d.userid = u.id AND d.fieldid = ?
                 WHERE u.deleted = 0 AND d.id IS NULL";
        $n = 0;
        foreach ($DB->get_fieldset_sql($sql, [$fieldid]) as $userid) {
            $DB->insert_record('user_info_data', (object) ['userid' => $userid, 'fieldid' => $fieldid, 'data' => '1',
                'dataformat' => 0]);
            $n++;
        }
        return $n;
    }

    /** Còn phải chờ bao nhiêu giây mới gửi lại được (0 = gửi được). */
    public static function wait(int $userid): int {
        $last = (int) get_user_preferences('local_edtech_verifysent', 0, $userid);
        return max(0, $last + self::RESEND - time());
    }

    /**
     * Tạo link mới và gửi thư xác nhận.
     *
     * @param \stdClass $user Bản ghi người dùng đầy đủ.
     * @return bool Gửi thành công.
     */
    public static function send(\stdClass $user): bool {
        $token = bin2hex(random_bytes(24));
        set_user_preference('local_edtech_verifytoken', hash('sha256', $token) . '|' . (time() + self::DAYS * DAYSECS), $user->id);
        set_user_preference('local_edtech_verifysent', time(), $user->id);

        $link = (new \moodle_url('/local/edtech/verify.php', ['u' => $user->id, 't' => $token]))->out(false);
        [$subject, $text, $html] = self::message($user, $link);
        $from = \core_user::get_noreply_user();
        $from->firstname = 'Khoá học Canva';
        $from->lastname = '· CLB EdTech';
        try {
            return (bool) email_to_user($user, $from, $subject, $text, $html);
        } catch (\Throwable $e) {
            debugging('local_edtech: không gửi được thư xác nhận: ' . $e->getMessage(), DEBUG_DEVELOPER);
            return false;
        }
    }

    /**
     * Nội dung thư xác nhận.
     *
     * @return array [tiêu đề, bản chữ, bản HTML]
     */
    public static function message(\stdClass $user, string $link): array {
        global $CFG;
        $logo = $CFG->wwwroot . '/local/edtech/pix/logo-full.png';
        $name = s($user->firstname ?: fullname($user));
        $email = s($user->email);
        $days = self::DAYS;
        $subject = 'Xác nhận Gmail cho khoá học Canva';
        $text = "Chào {$user->firstname},\n\n"
            . "Bạn vừa đăng ký khoá học Canva của CLB EdTech Bách Khoa bằng Gmail {$user->email}.\n"
            . "Bấm link dưới đây để xác nhận Gmail này là của bạn (link dùng được trong {$days} ngày):\n\n{$link}\n\n"
            . "Sau khi xác nhận, chứng nhận và quà top 5 sẽ được gửi về Gmail này.\n"
            . "Nếu bạn không đăng ký, cứ bỏ qua thư này.\n\n— Ếch Tếch, CLB EdTech Bách Khoa";
        $font = "'Nunito', 'Segoe UI', Arial, sans-serif";
        $html = <<<HTML
<div style="margin:0;padding:24px 12px;background:#F7F7F7;font-family:{$font};color:#3C3C3C;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:16px;border:2px solid #E5E5E5;">
    <tr><td style="padding:28px 28px 0;"><img src="{$logo}" alt="CLB EdTech Bách Khoa" height="36" style="display:block;height:36px;width:auto;border:0;"></td></tr>
    <tr><td style="padding:20px 28px 0;">
      <h1 style="margin:0 0 12px;font-size:24px;line-height:1.25;font-weight:800;color:#3C3C3C;">Chào {$name}, xác nhận Gmail nhé!</h1>
      <p style="margin:0 0 12px;font-size:16px;line-height:1.6;">Bạn vừa đăng ký <b>khoá học Canva</b> của CLB EdTech Bách Khoa bằng Gmail <b>{$email}</b>. Bạn đã vào học được rồi; chỉ cần bấm nút dưới đây để xác nhận Gmail này là của bạn.</p>
    </td></tr>
    <tr><td style="padding:12px 28px 4px;">
      <a href="{$link}" style="display:inline-block;padding:14px 26px;border-radius:12px;background:#00C4CC;color:#06222A;font-size:15px;font-weight:800;letter-spacing:.5px;text-transform:uppercase;text-decoration:none;border-bottom:4px solid #00A6AD;">Xác nhận Gmail</a>
    </td></tr>
    <tr><td style="padding:16px 28px 0;">
      <p style="margin:0 0 12px;font-size:15px;line-height:1.6;color:#4B4B4B;">Sau khi xác nhận, <b>chứng nhận</b> và <b>quà top 5</b> sẽ được gửi về Gmail này. Link dùng được trong {$days} ngày; hết hạn thì vào khoá học bấm <b>Gửi lại thư</b>.</p>
      <p style="margin:0 0 4px;font-size:13px;line-height:1.5;color:#6F6F6F;">Nút không bấm được? Dán link này vào trình duyệt:</p>
      <p style="margin:0 0 20px;font-size:13px;line-height:1.5;word-break:break-all;"><a href="{$link}" style="color:#007178;">{$link}</a></p>
    </td></tr>
    <tr><td style="padding:16px 28px 24px;border-top:2px solid #E5E5E5;">
      <p style="margin:0;font-size:13px;line-height:1.5;color:#6F6F6F;">Bạn không đăng ký khoá học này? Cứ bỏ qua thư, tài khoản sẽ không nhận được chứng nhận hay quà.<br>— Ếch Tếch, CLB EdTech Bách Khoa</p>
    </td></tr>
  </table>
</div>
HTML;
        return [$subject, $text, $html];
    }

    /**
     * Kiểm tra link xác nhận. Trả về '' nếu đúng (và đã đánh dấu xác nhận), hoặc lý do lỗi.
     */
    public static function confirm(int $userid, string $token): string {
        if (self::is_verified($userid) && get_user_preferences('local_edtech_verifytoken', '', $userid) === '') {
            return ''; // Đã xác nhận từ trước: bấm lại link cũ vẫn báo thành công.
        }
        $stored = (string) get_user_preferences('local_edtech_verifytoken', '', $userid);
        if ($stored === '' || strpos($stored, '|') === false) {
            return 'invalid';
        }
        [$hash, $expires] = explode('|', $stored, 2);
        if (!hash_equals($hash, hash('sha256', $token))) {
            return 'invalid';
        }
        if ((int) $expires < time()) {
            return 'expired';
        }
        self::mark($userid, true);
        return '';
    }

    /** Điều kiện mở khoá: Gmail đã xác nhận. */
    public static function condition(): array {
        return ['type' => 'profile', 'cf' => self::FIELD, 'op' => 'isequalto', 'v' => '1'];
    }

    /**
     * Thêm điều kiện "Gmail đã xác nhận" vào mọi hoạt động chứng nhận của khoá (giữ nguyên điều kiện cũ). Chạy lại được.
     *
     * @return int Số hoạt động được thêm điều kiện.
     */
    public static function gate_certificates(int $courseid): int {
        global $DB;
        if (!$DB->record_exists('modules', ['name' => 'customcert'])) {
            return 0;
        }
        self::ensure_field();
        $sql = "SELECT cm.id, cm.availability FROM {course_modules} cm JOIN {modules} m ON m.id = cm.module
                 WHERE cm.course = ? AND m.name = 'customcert' AND cm.deletioninprogress = 0";
        $n = 0;
        foreach ($DB->get_records_sql($sql, [$courseid]) as $cm) {
            $tree = $cm->availability ? json_decode($cm->availability, true) : null;
            if ($tree && strpos($cm->availability, '"cf":"' . self::FIELD . '"') !== false) {
                continue;
            }
            if (!$tree || empty($tree['c'])) {
                $tree = ['op' => '&', 'c' => [self::condition()], 'showc' => [true]];
            } else if (($tree['op'] ?? '') === '&') {
                $tree['c'][] = self::condition();
                $tree['showc'][] = true;
            } else {
                $tree = ['op' => '&', 'c' => [$tree, self::condition()], 'showc' => [true, true]];
            }
            $DB->set_field('course_modules', 'availability', json_encode($tree), ['id' => $cm->id]);
            $n++;
        }
        if ($n) {
            rebuild_course_cache($courseid, true);
        }
        return $n;
    }
}
