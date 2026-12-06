<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Đăng ký 4 ô (họ tên, Gmail, mật khẩu, vai trò), chống tài khoản rác, "Giữ tôi đăng nhập", đăng nhập Google.
 *
 * - Học viên: tạo tài khoản, đăng nhập ngay, vào khoá. Không cần email xác nhận.
 * - Giáo viên: tạo tài khoản, chờ admin duyệt (trang pending.php).
 * - Chống rác: ô bẫy ẩn, thời gian điền tối thiểu 3 giây, giới hạn số lần đăng ký mỗi giờ.
 * - Giữ tôi đăng nhập: cookie ngẫu nhiên 30 ngày, CSDL chỉ lưu mã băm; đăng xuất là xoá.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class authflow {

    /** Tên cookie "Giữ tôi đăng nhập". */
    const COOKIE = 'EDTECH_REMEMBER';

    /** Số ngày giữ đăng nhập. */
    const REMEMBERDAYS = 30;

    /** Mã chống rác gắn vào form: thời điểm mở form + chữ ký. */
    public static function form_stamp(): string {
        global $CFG;
        $ts = time();
        return $ts . '.' . substr(hash_hmac('sha256', (string) $ts, $CFG->siteidentifier ?? 'edtech'), 0, 16);
    }

    /** Kiểm tra mã chống rác: đúng chữ ký, điền ít nhất 3 giây, không quá 3 giờ. */
    protected static function stamp_ok(string $stamp): ?string {
        global $CFG;
        [$ts, $sig] = array_pad(explode('.', $stamp, 2), 2, '');
        $expect = substr(hash_hmac('sha256', (string) (int) $ts, $CFG->siteidentifier ?? 'edtech'), 0, 16);
        if (!$ts || !hash_equals($expect, (string) $sig)) {
            return 'Form không hợp lệ, bạn tải lại trang rồi thử lại nhé.';
        }
        $age = time() - (int) $ts;
        if ($age < 3) {
            return 'Bạn điền nhanh quá, đợi vài giây rồi bấm lại nhé.';
        }
        if ($age > 3 * 3600) {
            return 'Trang đã mở quá lâu, bạn tải lại rồi đăng ký nhé.';
        }
        return null;
    }

    /** Giới hạn: mỗi phiên 3 lần/giờ, mỗi địa chỉ IP 20 lần/giờ (qua Funnel mọi người dùng chung một IP nên để rộng). */
    protected static function rate_ok(): bool {
        $cache = \cache::make('local_edtech', 'feedbackrate');
        $now = time();
        $keys = ['su_s' . sha1(session_id()) => 3, 'su_ip' . sha1(getremoteaddr()) => 20];
        foreach ($keys as $key => $max) {
            $hits = array_filter((array) $cache->get($key), fn($t) => $t > $now - 3600);
            if (count($hits) >= $max) {
                return false;
            }
        }
        foreach ($keys as $key => $max) {
            $hits = array_filter((array) $cache->get($key), fn($t) => $t > $now - 3600);
            $hits[] = $now;
            $cache->set($key, $hits);
        }
        return true;
    }

    /** "Nguyễn Văn An" -> tên "An", họ "Nguyễn Văn". */
    public static function split_name(string $full): array {
        $parts = preg_split('/\s+/u', trim($full)) ?: [];
        if (count($parts) < 2) {
            return [trim($full), ''];
        }
        $first = array_pop($parts);
        return [$first, implode(' ', $parts)];
    }

    /**
     * Đăng ký.
     *
     * @param array $in name, email, password, role, website (ô bẫy), stamp
     * @return array{ok: bool, errors: array<string, string>, user: ?\stdClass, role: string}
     */
    public static function signup(array $in): array {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/user/lib.php');
        require_once($CFG->dirroot . '/user/profile/lib.php');
        $errors = [];
        $name = trim(preg_replace('/\s+/u', ' ', (string) ($in['name'] ?? '')));
        $email = \core_text::strtolower(trim((string) ($in['email'] ?? '')));
        $password = (string) ($in['password'] ?? '');
        $role = ($in['role'] ?? '') === 'teacher' ? 'teacher' : 'student';

        // Bot thường điền mọi ô, kể cả ô bị ẩn.
        if (!empty($in['website'])) {
            return ['ok' => false, 'errors' => ['form' => 'Không tạo được tài khoản.'], 'user' => null, 'role' => $role];
        }
        if ($msg = self::stamp_ok((string) ($in['stamp'] ?? ''))) {
            $errors['form'] = $msg;
        }
        if (\core_text::strlen($name) < 2 || \core_text::strlen($name) > 80) {
            $errors['name'] = 'Nhập họ và tên của bạn (2–80 ký tự).';
        }
        if (!validate_email($email) || !str_ends_with($email, '@gmail.com')) {
            $errors['email'] = 'Dùng địa chỉ Gmail, ví dụ ten.ban@gmail.com.';
        } else if ($DB->record_exists_select('user', 'LOWER(email) = ? AND deleted = 0', [$email])) {
            $errors['email'] = 'Gmail này đã có tài khoản. Chuyển sang tab Đăng nhập nhé.';
        }
        $policy = '';
        if (!check_password_policy($password, $policy)) {
            $errors['password'] = trim(strip_tags(str_replace(['<br />', '<br>', '</div>'], ' ', $policy))) ?: 'Mật khẩu chưa đủ mạnh.';
        }
        if (!$errors && !self::rate_ok()) {
            $errors['form'] = 'Có quá nhiều lượt đăng ký từ thiết bị này trong một giờ. Thử lại sau nhé.';
        }
        if ($errors) {
            return ['ok' => false, 'errors' => $errors, 'user' => null, 'role' => $role];
        }

        [$first, $last] = self::split_name($name);
        $username = clean_param($email, PARAM_USERNAME);
        if ($username !== $email || $DB->record_exists('user', ['username' => $username, 'mnethostid' => $CFG->mnet_localhost_id])) {
            $username = 'hv' . time() . random_string(4);
            $username = \core_text::strtolower($username);
        }
        $user = (object) [
            'auth' => 'manual', 'confirmed' => 1, 'mnethostid' => $CFG->mnet_localhost_id,
            'username' => $username, 'email' => $email, 'firstname' => $first, 'lastname' => $last,
            'password' => $password, 'lang' => current_language(), 'calendartype' => $CFG->calendartype,
        ];
        $user->id = user_create_user($user, true, false);
        profile_save_data((object) ['id' => $user->id, 'profile_field_vaitro' => $role === 'teacher' ? 'Giáo viên' : 'Học viên']);
        // Sự kiện bắn sau khi đã lưu vai trò, để bộ lắng nghe tạo đơn vào khoá / báo admin có giáo viên chờ duyệt.
        self::$signingup = true;
        try {
            \core\event\user_created::create_from_userid($user->id)->trigger();
        } finally {
            self::$signingup = false;
        }
        // Vào học ngay, xác nhận Gmail sau: đánh dấu chưa xác nhận và gửi thư (gửi lỗi cũng không chặn đăng ký).
        verify::mark((int) $user->id, false);
        verify::send(\core_user::get_user($user->id));
        return ['ok' => true, 'errors' => [], 'user' => get_complete_user_data('id', $user->id), 'role' => $role];
    }

    /** Nút đăng nhập bằng Google (và các dịch vụ OAuth 2 khác) nếu admin đã bật. */
    public static function identity_providers(): array {
        global $CFG;
        if (!is_enabled_auth('oauth2')) {
            return [];
        }
        $out = [];
        foreach (get_auth_plugin('oauth2')->loginpage_idp_list($CFG->wwwroot . '/') as $idp) {
            $url = $idp['url'] instanceof \moodle_url ? $idp['url'] : new \moodle_url($idp['url']);
            $out[] = [
                'name' => s($idp['name']),
                'id' => (int) ($url->get_param('id') ?? 0),
                'icon' => !empty($idp['iconurl']) ? (string) $idp['iconurl'] : '',
            ];
        }
        return array_values(array_filter($out, fn($i) => $i['id'] > 0));
    }

    // ---------------------------------------------------------------- Giữ tôi đăng nhập

    /** Đang tự đăng nhập lại bằng cookie (để sự kiện đăng nhập không tạo thêm mã thứ hai). */
    public static bool $autologging = false;

    /** Đang tạo tài khoản qua khung Đăng ký (không phải admin tạo tay hay nhập danh sách bằng tệp). */
    public static bool $signingup = false;

    /** Tạo cookie giữ đăng nhập cho người vừa đăng nhập. */
    public static function remember(int $userid): void {
        global $DB;
        $token = bin2hex(random_bytes(32));
        $DB->insert_record('local_edtech_remember', (object) [
            'userid' => $userid, 'tokenhash' => hash('sha256', $token),
            'expires' => time() + self::REMEMBERDAYS * DAYSECS, 'timecreated' => time(),
        ]);
        self::set_cookie($userid . ':' . $token, time() + self::REMEMBERDAYS * DAYSECS);
    }

    /** Ghi cookie (HttpOnly, SameSite=Lax, Secure khi chạy https). */
    protected static function set_cookie(string $value, int $expires): void {
        if (headers_sent()) {
            return;
        }
        setcookie(self::COOKIE, $value, [
            'expires' => $expires, 'path' => '/', 'secure' => is_https(), 'httponly' => true, 'samesite' => 'Lax',
        ]);
        $_COOKIE[self::COOKIE] = $value;
    }

    /** Chưa đăng nhập mà có cookie hợp lệ: đăng nhập lại tự động và đổi mã mới. */
    public static function autologin(): void {
        global $DB;
        if (isloggedin() || empty($_COOKIE[self::COOKIE]) || !$DB->get_manager()->table_exists('local_edtech_remember')) {
            return;
        }
        [$userid, $token] = array_pad(explode(':', (string) $_COOKIE[self::COOKIE], 2), 2, '');
        $userid = (int) $userid;
        if (!$userid || strlen($token) !== 64) {
            self::forget(0);
            return;
        }
        $rec = $DB->get_record_select('local_edtech_remember', 'userid = ? AND tokenhash = ? AND expires > ?',
            [$userid, hash('sha256', $token), time()]);
        if (!$rec) {
            self::forget(0);
            return;
        }
        $user = get_complete_user_data('id', $userid);
        if (!$user || $user->deleted || $user->suspended || !$user->confirmed || $user->auth === 'nologin') {
            $DB->delete_records('local_edtech_remember', ['id' => $rec->id]);
            self::forget(0);
            return;
        }
        self::$autologging = true;
        try {
            complete_user_login($user);
        } finally {
            self::$autologging = false;
        }
        // Đăng nhập xong mới đổi mã: lỗi giữa chừng không làm mất mã cũ.
        $DB->delete_records('local_edtech_remember', ['id' => $rec->id]);
        self::remember($userid);
    }

    /** Xoá cookie và (nếu biết người dùng) mọi mã giữ đăng nhập của họ. */
    public static function forget(int $userid): void {
        global $DB;
        if ($userid && $DB->get_manager()->table_exists('local_edtech_remember')) {
            $DB->delete_records('local_edtech_remember', ['userid' => $userid]);
        }
        if (isset($_COOKIE[self::COOKIE])) {
            self::set_cookie('', time() - 3600);
            unset($_COOKIE[self::COOKIE]);
        }
    }

    /** Thông báo cho mã lỗi Moodle gửi về sau khi đăng nhập không thành công. */
    public static function login_error(int $code): string {
        return [
            1 => 'Trình duyệt đang chặn cookie. Bật cookie cho trang này rồi đăng nhập lại nhé.',
            2 => 'Tên đăng nhập không hợp lệ.',
            3 => 'Sai Gmail hoặc mật khẩu. Thử lại hoặc bấm "Quên mật khẩu?".',
            4 => 'Phiên đăng nhập đã hết hạn. Đăng nhập lại nhé.',
        ][$code] ?? '';
    }
}
