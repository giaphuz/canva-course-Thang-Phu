<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech;

use local_edtech\local\assistant;
use local_edtech\local\requests;
use local_edtech\local\srs;
use local_edtech\local\state;
use local_edtech\local\util;

/**
 * Gắn giao diện riêng của khoá vào mọi trang Moodle.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {

    /** @var array|null cài đặt của người dùng hiện tại (đọc một lần mỗi trang) */
    protected static $prefs = null;

    /** @var bool|null trang hiện tại có phải trang khoá học dạng ếch Tếch không */
    protected static $heropage = null;

    /** @var bool|null trang hiện tại có dùng khung học viên (edtech-skin) không */
    protected static $skin = null;

    /** @var array|null|false thanh hoạt động của trang hiện tại (false = chưa tính) */
    protected static $bar = false;

    /** Những trang không gắn gì thêm. */
    protected static function skip(): bool {
        global $PAGE;
        if (during_initial_install() || (defined('CLI_SCRIPT') && CLI_SCRIPT) || (defined('AJAX_SCRIPT') && AJAX_SCRIPT)) {
            return true;
        }
        return in_array($PAGE->pagelayout, ['embedded', 'popup', 'redirect', 'maintenance', 'print', 'secure', 'frametop'], true);
    }

    /** Cài đặt đã lưu (âm thanh, chuyển động, cỡ chữ). */
    public static function prefs(): array {
        global $USER, $DB;
        if (self::$prefs !== null) {
            return self::$prefs;
        }
        $defaults = ['music' => 0, 'musicvol' => 35, 'sfx' => 1, 'sfxvol' => 60, 'voice' => 1, 'voicevol' => 70,
            'reducemotion' => 0, 'font' => 'md', 'reminders' => 1, 'frog' => 1];
        $saved = [];
        if (isloggedin() && !isguestuser()) {
            $json = $DB->get_field('local_edtech_state', 'prefs', ['userid' => $USER->id]);
            $saved = $json ? (json_decode($json, true) ?: []) : [];
        }
        return self::$prefs = array_merge($defaults, array_intersect_key($saved, $defaults));
    }

    /** Trang chính của khoá Canva khi học viên xem (không ở chế độ sửa). */
    public static function is_hero_page(): bool {
        global $PAGE, $USER;
        if (self::$heropage !== null) {
            return self::$heropage;
        }
        self::$heropage = false;
        if (!isloggedin() || isguestuser() || empty($PAGE->course->id) || (int) $PAGE->course->id !== util::courseid()) {
            return false;
        }
        // Chỉ trang chính của khoá (course/view.php); trang một mục (course/section.php) vẫn hiện nội dung mục đó.
        if ((string) $PAGE->pagetype !== 'course-view-' . $PAGE->course->format || $PAGE->user_is_editing()) {
            return false;
        }
        return self::$heropage = util::is_student((int) $USER->id);
    }

    /** Ngay sau khi Moodle khởi động: "Giữ tôi đăng nhập" (cookie 30 ngày) đăng nhập lại tự động. */
    public static function after_config(\core\hook\after_config $hook): void {
        global $SCRIPT;
        if (during_initial_install() || (defined('CLI_SCRIPT') && CLI_SCRIPT) || !empty($GLOBALS['CFG']->upgraderunning)) {
            return;
        }
        // Chỉ tự đăng nhập ở lần mở trang thật. Các yêu cầu nền không có phiên (AJAX, dịch vụ web) mà chạy ở đây sẽ
        // dùng hết mã giữ đăng nhập mà không tạo được phiên, lần sau người học lại phải đăng nhập.
        if ((defined('NO_MOODLE_COOKIES') && NO_MOODLE_COOKIES) || (defined('AJAX_SCRIPT') && AJAX_SCRIPT)
                || (defined('WS_SERVER') && WS_SERVER) || ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            return;
        }
        try {
            if (!empty($_COOKIE[\local_edtech\local\authflow::COOKIE]) && strpos((string) $SCRIPT, '/login/logout.php') === false) {
                \local_edtech\local\authflow::autologin();
            }
            // Mở trang chủ khi đã đăng nhập (Moodle sẽ đưa tới Bảng điều khiển trước khi các hook khác kịp chạy):
            // học viên vào thẳng khoá, người chưa vào khoá nào (đang chờ duyệt) tới Tổng quan khoá học.
            if (isloggedin() && !isguestuser() && !is_siteadmin() && in_array((string) $SCRIPT, ['/index.php', '/'], true)
                    && !isset($_GET['redirect'])) {
                $userid = (int) $GLOBALS['USER']->id;
                $to = null;
                if (util::is_student($userid)) {
                    $to = new \moodle_url('/course/view.php', ['id' => util::courseid()]);
                } else if (!enrol_get_all_users_courses($userid, true, 'id') && !requests::approver_courses($userid)) {
                    $to = new \moodle_url('/local/edtech/tongquan.php');
                }
                if ($to) {
                    header('Location: ' . $to->out(false), true, 303);
                    exit;
                }
            }
        } catch (\Throwable $e) {
            debugging('local_edtech autologin: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
    }

    /**
     * Trước khi gửi trang: giáo viên đang chờ duyệt và người đăng nhập bằng Google chưa chọn vai trò được đưa tới trang phù hợp.
     */
    public static function before_http_headers(\core\hook\output\before_http_headers $hook): void {
        global $PAGE, $USER, $DB;
        if (self::skip()) {
            return;
        }
        $pagetype = (string) $PAGE->pagetype;
        // Form đăng ký gốc của Moodle không dùng nữa: chuyển sang khung Đăng ký 4 ô.
        if (strpos($pagetype, 'login-signup') === 0) {
            redirect(new \moodle_url('/local/edtech/index.php', ['auth' => 'signup']));
        }
        // Trang chủ Moodle: học viên vào thẳng khoá.
        if ($pagetype === 'site-index' && isloggedin() && !isguestuser() && util::is_student((int) $USER->id)) {
            redirect(new \moodle_url('/course/view.php', ['id' => util::courseid()]));
        }
        // Trang "Các huy hiệu" gốc (bảng tiêu chí dài): học viên dễ tưởng là huy hiệu mình đang có. Chuyển sang trang
        // huy hiệu của khoá (đã nhận / chưa đạt rõ ràng). Giáo viên, admin vẫn dùng trang gốc để quản lý.
        if (in_array($pagetype, ['badges-view', 'badges-index'], true) && optional_param('type', 0, PARAM_INT) == 2
                && optional_param('id', 0, PARAM_INT) == util::courseid()
                && isloggedin() && !isguestuser() && util::is_student((int) $USER->id)) {
            redirect(new \moodle_url('/local/edtech/badges.php', ['course' => util::courseid()]));
        }
        if (isloggedin() && !isguestuser()) {
            $maincourse = !empty($PAGE->course->id) && (int) $PAGE->course->id === util::courseid();
            // r.php là trang "chưa mở khoá" của một hoạt động: để nguyên, không đẩy về Tổng quan.
            $coursehome = $maincourse && $pagetype === 'course-view-' . $PAGE->course->format && !$PAGE->user_is_editing()
                && strpos((string) $PAGE->url->get_path(false), '/r.php') === false;
            // "Bảng điều khiển" của Moodle: học viên luôn về Tổng quan; quản trị viên và giáo viên giữ Bảng điều khiển gốc
            // (khoá nằm trong "Tổng quan về khoá học" vì họ đã được ghi danh).
            // Trang chủ và trang khoá chỉ chuyển khi chưa vào chế độ xem kiểu Moodle gốc.
            $classic = !empty($SESSION->edtech_classic);
            $student = $pagetype === 'my-index' && util::is_student((int) $USER->id);
            // Giáo viên và quản trị viên: "Bảng điều khiển" gốc trống (chưa ghi danh khoá nào), đưa thẳng về trang Quản lý.
            if ($pagetype === 'my-index' && !$student && !$classic && has_capability('moodle/course:update', \context_course::instance(util::courseid()))) {
                redirect(new \moodle_url('/local/edtech/manage.php'));
            }
            if ($student || (!$classic && ($pagetype === 'site-index' || $coursehome))) {
                redirect(new \moodle_url('/local/edtech/home.php'));
            }
        }
        if (self::use_skin()) {
            $PAGE->add_body_class('edtech-skin');
            if (self::activity_bar()) {
                $PAGE->add_body_class('edtech-has-bar');
            }
            $PAGE->requires->css(new \moodle_url('/local/edtech/app.css', ['v' => @filemtime(__DIR__ . '/../app.css')]));
            $PAGE->requires->css(new \moodle_url('/local/edtech/skin.css', ['v' => @filemtime(__DIR__ . '/../skin.css')]));
            $pagecm = $PAGE->cm;
            if ($pagecm && $pagecm->modname === 'page') {
                $PAGE->requires->js(new \moodle_url('/local/edtech/lesson.js', ['v' => @filemtime(__DIR__ . '/../lesson.js')]));
            }
            if ($pagecm && $pagecm->modname === 'interactivevideo') {
                $PAGE->requires->js(new \moodle_url('/local/edtech/video.js', ['v' => @filemtime(__DIR__ . '/../video.js')]));
            }
        }
        if (!self::use_skin()) {
            // Các trang còn lại (quản trị, biên soạn, điểm, báo cáo...): phủ màu, phông, nút, biểu mẫu Edtech, không đổi bố cục.
            $PAGE->add_body_class('edtech-admin');
            $cid0 = util::courseid();
            if (isloggedin() && !isguestuser() && $cid0 && has_capability('moodle/course:update', \context_course::instance($cid0))) {
                $PAGE->add_body_class('edtech-staff');
            }
            $PAGE->requires->css(new \moodle_url('/local/edtech/admin.css', ['v' => @filemtime(__DIR__ . '/../admin.css')]));
        }
        if (!isloggedin() || isguestuser() || is_siteadmin() || \core\session\manager::is_loggedinas()) {
            return;
        }
        if (!$PAGE->has_set_url()) {
            return;
        }
        $path = $PAGE->url->get_path(false);
        foreach (['/local/edtech/', '/login/', '/user/edit', '/admin/tool/policy/', '/user/policy.php', '/auth/'] as $prefix) {
            if (strpos($path, $prefix) !== false) {
                return;
            }
        }
        $st = $DB->get_record('local_edtech_state', ['userid' => $USER->id], 'id, role, rolestatus');
        if ($st && $st->role === 'teacher' && $st->rolestatus === 'pending') {
            redirect(new \moodle_url('/local/edtech/pending.php'));
        }
        if ((!$st || empty($st->role)) && $USER->auth === 'oauth2' && !enrol_get_all_users_courses($USER->id, false, 'id')) {
            redirect(new \moodle_url('/local/edtech/onboarding.php'));
        }
        // Khoá nhận đơn mà người này chưa được duyệt: về mục "Các khoá của CLB" để gửi / xem đơn
        // (không để lọt vào trang ghi danh gốc của Moodle).
        if (strpos($pagetype, 'course-view') === 0 || $pagetype === 'enrol-index') {
            $cid = (int) ($PAGE->course->id ?? 0);
            if ($cid && $cid !== SITEID && $DB->record_exists('local_edtech_coursecfg', ['courseid' => $cid])) {
                $ctx = \context_course::instance($cid);
                if (!is_enrolled($ctx, $USER, '', true) && !requests::can_approve($cid)
                        && !has_capability('moodle/course:view', $ctx)) {
                    redirect(new \moodle_url('/local/edtech/tongquan.php', ['course' => $cid], 'cac-khoa'));
                }
            }
        }
        // Trang chủ với người chưa vào khoá nào (đang chờ duyệt): về Tổng quan khoá học.
        if ($pagetype === 'site-index' && !util::is_student((int) $USER->id) && !requests::approver_courses()) {
            redirect(new \moodle_url('/local/edtech/tongquan.php'));
        }
    }

    /** Đầu thân trang: giao diện Edtech (thanh bên, thanh tab, nút quay lại), ô tìm khoá và dải nhắc xác nhận Gmail. */
    public static function before_standard_top_of_body_html_generation(\core\hook\output\before_standard_top_of_body_html_generation $hook): void {
        self::skin_top_of_body($hook);
        self::extras_top_of_body($hook);
    }

    /** Thanh bên (máy tính), thanh tab dưới (điện thoại) và nút quay lại. */
    protected static function skin_top_of_body(\core\hook\output\before_standard_top_of_body_html_generation $hook): void {
        global $PAGE, $USER, $OUTPUT;
        if (self::skip()) {
            return;
        }
        if (!self::use_skin()) {
            // Trang quản lý: thanh nhỏ quay về Trung tâm quản lý (thay cho các tab phụ của Moodle).
            $cid0 = util::courseid();
            if (isloggedin() && !isguestuser() && $cid0 && has_capability('moodle/course:update', \context_course::instance($cid0))
                    && strpos((string) $PAGE->url->get_path(false), '/local/edtech/manage.php') === false) {
                $hook->add_html('<a class="edt-back" href="' . (new \moodle_url('/local/edtech/manage.php'))->out(false) . '">&larr; Quản lý</a>');
            }
            return;
        }
        try {
            $path = $PAGE->url->get_path(false);
            $active = 'path';
            if (strpos($path, '/local/edtech/leaderboard.php') !== false) {
                $active = 'board';
            } else if (strpos($path, '/local/edtech/review.php') !== false) {
                $active = 'review';
            } else if (strpos($path, '/local/edtech/profile.php') !== false || preg_match('~/user/profile\.php$~', $path)) {
                $active = 'profile';
            }
            $sprite = $OUTPUT->render_from_template('local_edtech/icons', []);
            $hook->add_html($sprite . $OUTPUT->render_from_template('local_edtech/skin_nav', [
                'homeurl' => (new \moodle_url('/local/edtech/home.php'))->out(false),
                'pathurl' => (new \moodle_url('/local/edtech/path.php'))->out(false),
                'reviewurl' => (new \moodle_url('/local/edtech/review.php'))->out(false),
                'boardurl' => (new \moodle_url('/local/edtech/leaderboard.php'))->out(false),
                'profileurl' => (new \moodle_url('/local/edtech/profile.php'))->out(false),
                'logouturl' => (new \moodle_url('/login/logout.php', ['sesskey' => sesskey()]))->out(false),
                'logo' => (new \moodle_url('/local/edtech/pix/logo-full.png'))->out(false),
                'frogside' => util::frog_anim_url('idle'),
                'ispath' => $active === 'path',
                'isreview' => $active === 'review',
                'isboard' => $active === 'board',
                'isprofile' => $active === 'profile',
            ]));
            $bar = self::activity_bar();
            if ($bar) {
                $hook->add_html($OUTPUT->render_from_template('local_edtech/skin_bar', $bar));
            }
        } catch (\Throwable $e) {
            debugging('local_edtech nav: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
    }

    /** Thuộc tính trên thẻ html: chế độ ếch Tếch, giảm chuyển động, cỡ chữ. */
    public static function before_html_attributes(\core\hook\output\before_html_attributes $hook): void {
        if (self::skip()) {
            return;
        }
        global $PAGE, $USER;
        if (self::is_hero_page()) {
            $hook->add_attribute('data-edtech-hero', '1');
        }
        // Học viên trong khoá chính: để CSS ẩn những khối chỉ dành cho giáo viên (vd. "Tiến độ hoàn thành").
        if (isloggedin() && !isguestuser() && !empty($PAGE->course->id) && (int) $PAGE->course->id === util::courseid()
                && util::is_student((int) $USER->id)) {
            $hook->add_attribute('data-edtech-student', '1');
        }
        $prefs = self::prefs();
        if (!empty($prefs['reducemotion'])) {
            $hook->add_attribute('data-edtech-motion', 'reduce');
        }
        if (in_array($prefs['font'], ['lg', 'xl'], true)) {
            $hook->add_attribute('data-edtech-font', $prefs['font']);
        }
    }

    /**
     * Trang Moodle (quiz, bài tập, video, hồ sơ, xếp hạng...) được bọc trong khung học viên khi người học đăng nhập.
     * Không bọc: chế độ chỉnh sửa, ?classic=1, trang quản trị và các biểu mẫu soạn nội dung của người có quyền sửa khoá.
     */
    public static function use_skin(): bool {
        global $PAGE, $SESSION;
        if (self::$skin !== null) {
            return self::$skin;
        }
        self::$skin = false;
        if (!isloggedin() || isguestuser() || !empty($SESSION->edtech_classic) || !$PAGE->has_set_url()) {
            return false;
        }
        if (!in_array($PAGE->pagelayout, ['standard', 'course', 'incourse', 'report', 'mydashboard', 'mypublic', 'frontpage', 'coursecategory', 'base'], true)) {
            return false;
        }
        if ($PAGE->user_is_editing() || \core\session\manager::is_loggedinas()) {
            return false;
        }
        $path = $PAGE->url->get_path(false);
        if (preg_match('~/(admin|backup|question|enrol|grade|report|calendar|message|blog|tag|badges|cohort|competency)/~', $path)
                || preg_match('~/user/(edit|editadvanced|management|index|preferences|files)~', $path)
                || preg_match('~/course/(modedit|edit|editsection|management|delete|bulkchange|jumpto)~', $path)
                || preg_match('~/login/~', $path)) {
            return false;
        }
        // Người có quyền sửa khoá chỉ thấy khung này ở các trang xem (không phải trang chấm điểm, cài đặt).
        $courseid = !empty($PAGE->course->id) ? (int) $PAGE->course->id : 0;
        if ($courseid > 1 && has_capability('moodle/course:update', \context_course::instance($courseid))) {
            $isview = preg_match('~/mod/[a-z0-9_]+/view\.php$~', $path) && !optional_param('action', '', PARAM_ALPHANUMEXT);
            $ours = strpos($path, '/local/edtech/') !== false || preg_match('~/user/profile\.php$~', $path);
            if (!$isview && !$ours) {
                return false;
            }
        }
        return self::$skin = true;
    }

    /**
     * Thanh trên cùng khi người học đang ở trong một hoạt động của khoá: nút thoát về Lộ trình,
     * tiến độ trong bài (bước i/N) và nút trước/sau. Null nếu không phải trang hoạt động của khoá chính.
     */
    public static function activity_bar(): ?array {
        global $PAGE;
        if (self::$bar !== false) {
            return self::$bar;
        }
        self::$bar = null;
        $cm = $PAGE->cm;
        if (!$cm || (int) $PAGE->course->id !== util::courseid()) {
            return null;
        }
        try {
            $modinfo = get_fast_modinfo($PAGE->course);
            $items = assistant::ordered($modinfo);
            $pos = null;
            foreach ($items as $i => $item) {
                if ((int) $item['cm']->id === (int) $cm->id) {
                    $pos = $i;
                    break;
                }
            }
            if ($pos === null) {
                return null;
            }
            $cur = $items[$pos]['cm'];
            $top = $items[$pos]['top'];
            $section = $cur->get_section_info();
            $usable = fn($c) => $c->uservisible && $c->url && $c->is_visible_on_course_page();
            $sibling = [];
            foreach ($items as $item) {
                if ($item['cm']->sectionnum == $cur->sectionnum && $usable($item['cm'])) {
                    $sibling[] = (int) $item['cm']->id;
                }
            }
            $step = array_search((int) $cur->id, $sibling, true);
            $step = $step === false ? 1 : $step + 1;
            $total = max(1, count($sibling));
            $prev = $next = null;
            for ($i = $pos - 1; $i >= 0; $i--) {
                if ($usable($items[$i]['cm'])) {
                    $prev = $items[$i]['cm'];
                    break;
                }
            }
            for ($i = $pos + 1; $i < count($items); $i++) {
                if ($usable($items[$i]['cm'])) {
                    $next = $items[$i]['cm'];
                    break;
                }
            }
            $title = \local_edtech\local\dashboard::clean_name(get_section_name($PAGE->course, $section));
            return self::$bar = [
                'exiturl' => (new \moodle_url('/local/edtech/path.php', [], 'mod-' . (int) $top->section))->out(false),
                'title' => $title,
                'step' => $step,
                'total' => $total,
                'percent' => (int) round(100 * $step / $total),
                'hasprev' => (bool) $prev,
                'prevurl' => $prev ? $prev->url->out(false) : '',
                'hasnext' => (bool) $next,
                'nexturl' => $next ? $next->url->out(false) : '',
            ];
        } catch (\Throwable $e) {
            debugging('local_edtech bar: ' . $e->getMessage(), DEBUG_DEVELOPER);
            return null;
        }
    }

    /**
     * Ảnh nền trong styles.css viết dạng /local/edtech/pix/... Khi Moodle nằm trong thư mục con (vd /moodle) thì đường dẫn đó trật,
     * nên chép lại đúng các luật có url(/local/edtech/...) với đường dẫn đầy đủ theo wwwroot.
     */
    private static function subpath_css(): string {
        global $CFG;
        $path = rtrim((string) parse_url($CFG->wwwroot, PHP_URL_PATH), '/');
        if ($path === '') {
            return '';
        }
        $css = @file_get_contents(__DIR__ . '/../styles.css');
        if ($css === false) {
            return '';
        }
        $css = preg_replace('~/\*.*?\*/~s', '', $css);
        if (!preg_match_all('~([^{}]+)\{([^{}]*url\("/local/edtech/[^{}]*)\}~', $css, $m, PREG_SET_ORDER)) {
            return '';
        }
        $out = '';
        foreach ($m as [, $sel, $body]) {
            $body = str_replace('url("/local/edtech/', 'url("' . $path . '/local/edtech/', $body);
            // Đứng trước hay sau CSS của theme cũng phải thắng, nên thêm !important cho khai báo có url().
            $parts = array_map(static function (string $d): string {
                return strpos($d, 'url(') !== false ? rtrim($d) . ' !important' : $d;
            }, explode(';', $body));
            $out .= trim($sel) . '{' . implode(';', $parts) . '}';
        }
        return '<style>' . $out . '</style>';
    }

    /**
     * Nội dung khoá (chân trang, ảnh ếch) ghi đường dẫn tuyệt đối /local/edtech/... Khi Moodle nằm trong thư mục con
     * (vd http://localhost/moodle) ảnh sẽ vỡ: thêm tiền tố wwwroot cho ảnh. Ở tên miền gốc thì không in gì.
     */
    private static function subpath_fixer(): string {
        global $CFG;
        $path = rtrim((string) parse_url($CFG->wwwroot, PHP_URL_PATH), '/');
        if ($path === '') {
            return '';
        }
        return '<script>(function(p){function f(r){r.querySelectorAll("img[src^=\\"/local/edtech/\\"]").forEach(function(i){'
            . 'i.setAttribute("src",p+i.getAttribute("src"));});}'
            . 'function g(){f(document);new MutationObserver(function(m){m.forEach(function(x){x.addedNodes.forEach(function(n){'
            . 'if(n.nodeType===1){f(n);}});});}).observe(document.body,{childList:true,subtree:true});}'
            . 'if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",g);}else{g();}})('
            . json_encode($path) . ');</script>';
    }

    /** Màu chủ đạo do giáo viên chọn ở trang Tuỳ biến (chỉ bản sáng). */
    protected static function brand_css(): string {
        $c = (string) get_config('local_edtech', 'brandcolor');
        if (!preg_match('/^#[0-9a-f]{6}$/i', $c)) {
            return '';
        }
        return '<style>html:not([data-bs-theme="dark"]) body,html:not([data-bs-theme="dark"]) body.edtech-skin{--a-blue:' . $c . '}'
            . 'html:not([data-bs-theme="dark"]) body.edtech-skin .btn-primary{background-color:' . $c . ';border-color:' . $c . '}</style>';
    }

    /** Thêm mục "Quản lý" lên đầu thanh trên cho giáo viên và quản trị viên: một cửa vào mọi việc hay làm. */
    public static function primary_extend(\core\hook\navigation\primary_extend $hook): void {
        global $USER;
        if (!isloggedin() || isguestuser()) {
            return;
        }
        $cid = util::courseid();
        if (!$cid || !has_capability('moodle/course:update', \context_course::instance($cid))) {
            return;
        }
        foreach (['myhome', 'home', 'siteadminnode', 'courses'] as $k) {
            $n = $hook->get_primaryview()->find($k, null);
            if ($n) {
                $n->remove();
            }
        }
        $hook->get_primaryview()->add('Quản lý', new \moodle_url('/local/edtech/manage.php'),
            \navigation_node::TYPE_CUSTOM, null, 'edtechmanage', new \pix_icon('i/settings', ''));
    }

    /** Phông Nunito (phông duy nhất của khoá, giống trang landing), màu thanh trình duyệt và logo thanh trên. */
    public static function before_standard_head_html_generation(\core\hook\output\before_standard_head_html_generation $hook): void {
        if (during_initial_install()) {
            return;
        }
        $hook->add_html('<link rel="preconnect" href="https://fonts.googleapis.com">'
            . '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
            . '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&amp;display=swap">'
            . '<meta name="theme-color" content="#00C0F0">'
            // Logo CLB thay chữ tên site ở thanh trên (URL theo wwwroot nên đổi tên miền vẫn chạy).
            . '<style>.navbar .navbar-brand{display:block;width:96px;height:44px;margin-right:12px;font-size:0;color:transparent;'
            . 'background:url("' . (new \moodle_url('/local/edtech/pix/logo-full.png'))->out(false) . '") left center/contain no-repeat}</style>'
            . self::brand_css()
            . self::subpath_fixer()
            . self::subpath_css());
    }

    /**
     * Ô tìm khoá đặt ngay sau logo trên thanh trên cùng (đoạn script nhỏ chuyển nó vào thanh điều hướng của theme).
     * Kết quả là trang tìm khoá có sẵn của Moodle; trên điện thoại chỉ hiện nút kính lúp mở trang đó.
     */
    protected static function course_search_html(): string {
        $action = (new \moodle_url('/course/search.php'))->out(false);
        $q = s(optional_param('search', '', PARAM_TEXT));
        return '<form id="edtech-coursesearch" class="edtech-coursesearch" role="search" action="' . $action . '" method="get" hidden>'
            . '<label class="visually-hidden" for="edtech-coursesearch-q">Tìm khoá học</label>'
            . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>'
            . '<input id="edtech-coursesearch-q" type="search" name="search" value="' . $q . '" placeholder="Tìm khoá học…" autocomplete="off">'
            . '<a class="edtech-coursesearch__m" href="' . $action . '" aria-label="Tìm khoá học">'
            . '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></a>'
            . '</form><script>(function(){var f=document.getElementById("edtech-coursesearch");if(!f)return;'
            . 'function put(){var b=document.querySelector("nav.navbar .navbar-brand");if(!b)return false;'
            . 'b.insertAdjacentElement("afterend",f);f.hidden=false;return true;}'
            . 'if(!put()){document.addEventListener("DOMContentLoaded",put);}})();</script>';
    }

    /** Đầu trang: dải nhắc xác nhận Gmail cho người đăng ký bằng form mà chưa bấm link trong thư. */
    protected static function extras_top_of_body(
            \core\hook\output\before_standard_top_of_body_html_generation $hook): void {
        global $PAGE, $USER;
        // Ô tìm khoá cạnh logo: gửi tới trang tìm khoá gốc của Moodle (/course/search.php).
        if (!self::skip() && isloggedin() && !isguestuser() && !in_array($PAGE->pagelayout, ['login', 'embedded', 'popup', 'maintenance'], true)) {
            $hook->add_html(self::course_search_html());
        }
        if (self::skip() || !isloggedin() || isguestuser() || is_siteadmin() || \core\session\manager::is_loggedinas()) {
            return;
        }
        if ($PAGE->pagelayout === 'login' || $PAGE->pagelayout === 'embedded'
                || ($PAGE->has_set_url() && strpos($PAGE->url->get_path(false), '/local/edtech/verify.php') !== false)) {
            return;
        }
        try {
            if (\local_edtech\local\verify::is_verified((int) $USER->id)) {
                return;
            }
            $return = $PAGE->has_set_url() ? $PAGE->url->out_as_local_url(false) : '';
            $resend = new \moodle_url('/local/edtech/verify.php', ['action' => 'resend', 'sesskey' => sesskey(), 'return' => $return]);
            $hook->add_html('<div class="edtech-verifybar" role="status" id="edtech-verifybar">'
                . '<span class="edtech-verifybar__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg></span>'
                . '<p>Xác nhận Gmail <b>' . s($USER->email) . '</b> để nhận <b>chứng nhận</b> và <b>quà top 5</b>. '
                . 'Mở thư của ếch Tếch (xem cả mục Spam) và bấm <b>Xác nhận Gmail</b>.</p>'
                . '<a class="edtech-verifybar__btn" href="' . $resend->out() . '">Gửi lại thư</a>'
                . '<button type="button" class="edtech-verifybar__x" aria-label="Ẩn" '
                . 'onclick="this.parentNode.remove();try{sessionStorage.setItem(\'edtechVerifyHide\',\'1\')}catch(e){}">×</button>'
                . '<script>try{if(sessionStorage.getItem("edtechVerifyHide")){document.getElementById("edtech-verifybar").remove()}}catch(e){}</script>'
                . '</div>');
        } catch (\Throwable $e) {
            debugging('local_edtech verifybar: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
    }

    /** Dòng tuyên bố cuối mọi trang: đây là sản phẩm học phần, không phải khoá chính thức của CLB. */
    protected static function notice_html(): string {
        return '<div class="edtech-notice" role="note" style="max-width:60rem;margin:24px auto 96px;padding:12px 18px;border-radius:14px;'
            . 'background:rgba(58,85,189,.08);color:inherit;font:600 .82rem/1.5 Nunito,system-ui,sans-serif;text-align:center">'
            . '<b>Sản phẩm kết thúc học phần môn E-learning</b>, không phải khoá học chính thức của CLB EdTech Bách Khoa. '
            . 'Logo CLB được dùng khi đã xin phép. Toàn bộ thông tin trên trang sẽ bị xoá khi kết thúc học phần.</div>';
    }

    /** Cuối trang: nút góp ý, bảng cài đặt, ếch Tếch, lời thoại video, cấu hình cho JavaScript. */
    public static function before_footer_html_generation(\core\hook\output\before_footer_html_generation $hook): void {
        global $PAGE, $USER, $DB, $CFG;
        if (self::skip()) {
            return;
        }
        $hook->add_html(self::notice_html());
        try {
            $loggedin = isloggedin() && !isguestuser();
            $islogin = $PAGE->pagelayout === 'login';
            $courseid = !empty($PAGE->course->id) ? (int) $PAGE->course->id : 0;
            $maincourse = $courseid === util::courseid();
            $student = $loggedin && $maincourse && util::is_student((int) $USER->id);

            $toasts = [];
            if ($loggedin) {
                $toasts = json_decode((string) get_user_preferences('local_edtech_toasts', '[]'), true) ?: [];
                if ($toasts) {
                    unset_user_preference('local_edtech_toasts');
                }
            }

            $cmid = 0;
            $modname = '';
            if ($PAGE->cm) {
                $cmid = (int) $PAGE->cm->id;
                $modname = $PAGE->cm->modname;
            }
            $transcript = null;
            if ($cmid && $modname === 'interactivevideo' && strpos((string) $PAGE->pagetype, 'mod-interactivevideo-view') === 0) {
                $vtt = $DB->get_field('local_edtech_transcript', 'vtt', ['cmid' => $cmid]);
                if ($vtt) {
                    $transcript = \local_edtech\local\transcript::parse($vtt);
                }
            }

            $rate = $student ? self::rate_data($cmid, $modname) : null;

            $config = [
                'rate' => $rate,
                'next' => $student && $cmid ? self::next_activity($cmid) : null,
                'pdf' => ($modname === 'page' && $PAGE->cm && strpos((string) $PAGE->pagetype, 'mod-page-view') === 0 && \local_edtech\local\pagepdf::available($PAGE->cm))
                    ? ['view' => (new \moodle_url('/local/edtech/pagepdf.php', ['id' => $cmid]))->out(false),
                        'download' => (new \moodle_url('/local/edtech/pagepdf.php', ['id' => $cmid, 'dl' => 1]))->out(false)] : null,
                'loggedin' => $loggedin,
                'login' => $islogin,
                'signup' => strpos((string) $PAGE->pagetype, 'login-signup') === 0,
                'courseid' => $courseid,
                'maincourse' => $maincourse,
                'student' => $student,
                'heartbeat' => $student && (strpos((string) $PAGE->pagetype, 'course-') === 0 || strpos((string) $PAGE->pagetype, 'mod-') === 0),
                'hero' => self::is_hero_page(),
                'cmid' => $cmid,
                'modname' => $modname,
                'prefs' => self::prefs(),
                'toasts' => array_values($toasts),
                'reviewurl' => (new \moodle_url('/local/edtech/review.php'))->out(false),
                'frogs' => [
                    'hero' => util::frog_url('hero'), 'wave' => util::frog_url('wave'), 'cheer' => util::frog_url('cheer'),
                    'back' => util::frog_url('back'), 'letter' => util::frog_url('letter'), 'book' => util::frog_url('book'),
                    'megaphone' => util::frog_url('megaphone'), 'magnifier' => util::frog_url('magnifier'),
                ],
                'wwwroot' => $CFG->wwwroot,
            ];

            /** @var \local_edtech\output\renderer $renderer */
            $renderer = $PAGE->get_renderer('local_edtech');
            $html = '';
            if ($islogin) {
                $html .= $renderer->render_from_template('local_edtech/login_hero', self::login_data());
            }
            if (self::is_hero_page()) {
                $course = get_course($courseid);
                $html .= $renderer->render_from_template('local_edtech/hero', assistant::hero($course, $USER));
            }
            if ($loggedin && $maincourse && \local_edtech\local\sectionnav::applies($PAGE)) {
                $html .= \local_edtech\local\sectionnav::html($PAGE, $hook->renderer);
            }
            // Thanh tiến độ khoá mảnh dưới thanh trên cùng khi học viên đang ở trong bài hoặc một phần.
            if ($student && !self::is_hero_page()
                    && ($PAGE->cm || strpos((string) $PAGE->pagetype, 'course-view-section-') === 0)) {
                $pct = (int) round((float) \core_completion\progress::get_course_progress_percentage($PAGE->course, (int) $USER->id));
                $html .= '<div class="edt-topprogress" role="progressbar" aria-label="Tiến độ khoá học" aria-valuemin="0"'
                    . ' aria-valuemax="100" aria-valuenow="' . $pct . '"><span style="width: ' . $pct . '%"></span></div>';
            }
            $html .= $renderer->render_from_template('local_edtech/chrome', [
                'loggedin' => $loggedin,
                'islogin' => $islogin,
                'prefs' => self::prefs(),
                'musicon' => !empty(self::prefs()['music']),
                'sfxon' => !empty(self::prefs()['sfx']),
                'voiceon' => !empty(self::prefs()['voice']),
                'reduceon' => !empty(self::prefs()['reducemotion']),
                'reminderson' => !empty(self::prefs()['reminders']),
                'fontmd' => self::prefs()['font'] === 'md',
                'fontlg' => self::prefs()['font'] === 'lg',
                'fontxl' => self::prefs()['font'] === 'xl',
                'frog' => util::frog_url('letter'),
                'profileurl' => (new \moodle_url('/local/edtech/profile.php'))->out(false),
                'email' => $loggedin ? $USER->email : '',
                'configjson' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT),
                'transcriptjson' => $transcript ? json_encode($transcript, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) : '',
            ]);
            $hook->add_html($html);
            $PAGE->requires->js_call_amd('local_edtech/app', 'init');
        } catch (\Throwable $e) {
            debugging('local_edtech footer: ' . $e->getMessage(), DEBUG_DEVELOPER);
        }
    }

    /**
     * Hàng nút chọn độ khó sau khi trả lời: trang xem lại bài kiểm tra (mỗi câu đã vào Ôn tập nhanh, chưa chọn lần nào)
     * và trang video tương tác (mỗi câu hỏi H5P trong video có bản sao trong ngân hàng câu hỏi).
     */
    /**
     * Hoạt động kế tiếp sau hoạt động đang mở (theo thứ tự trên trang khoá, bỏ qua nhãn và ngân hàng câu hỏi).
     *
     * @return array|null ['name' => ..., 'url' => ...]
     */
    protected static function next_activity(int $cmid): ?array {
        global $PAGE, $USER;
        $list = \local_edtech\local\assistant::ordered(get_fast_modinfo($PAGE->course, (int) $USER->id));
        $found = false;
        foreach ($list as $row) {
            $cm = $row['cm'];
            if ($found && $cm->visible && $cm->has_view() && !in_array($cm->modname, ['label', 'qbank'], true)) {
                return ['name' => format_string($cm->name), 'url' => $cm->url->out(false)];
            }
            $found = $found || (int) $cm->id === $cmid;
        }
        return null;
    }

    protected static function rate_data(int $cmid, string $modname): ?array {
        global $PAGE, $DB, $USER, $CFG;
        $userid = (int) $USER->id;
        if ($modname === 'quiz' && strpos((string) $PAGE->pagetype, 'mod-quiz-review') === 0) {
            require_once($CFG->dirroot . '/mod/quiz/locallib.php');
            $attempt = $DB->get_record('quiz_attempts', ['id' => optional_param('attempt', 0, PARAM_INT), 'userid' => $userid]);
            if (!$attempt || $attempt->state !== 'finished') {
                return null;
            }
            $quba = \question_engine::load_questions_usage_by_activity($attempt->uniqueid);
            $items = [];
            foreach ($quba->get_slots() as $slot) {
                $qid = (int) $quba->get_question($slot, false)->id;
                $card = $DB->get_record('local_edtech_srs', ['userid' => $userid, 'questionid' => $qid]);
                if ($card && (int) $card->lastreview === 0) {
                    $items[] = ['slot' => (int) $slot, 'refid' => $qid, 'grades' => srs::grade_preview($card)];
                }
            }
            return $items ? ['kind' => 'quiz', 'cmid' => 0, 'usage' => (int) $attempt->uniqueid, 'items' => $items] : null;
        }
        if ($modname === 'interactivevideo' && strpos((string) $PAGE->pagetype, 'mod-interactivevideo-view') === 0) {
            $items = [];
            $rows = $DB->get_records('interactivevideo_items', ['annotationid' => $PAGE->cm->instance, 'type' => 'contentbank'],
                '', 'id, contentid');
            foreach ($rows as $row) {
                $qid = (int) $DB->get_field_sql("SELECT qv.questionid FROM {question_bank_entries} qbe
                    JOIN {question_versions} qv ON qv.questionbankentryid = qbe.id
                   WHERE qbe.idnumber = ? ORDER BY qv.version DESC", ['ivq-' . (int) $row->contentid], IGNORE_MULTIPLE);
                if (!$qid) {
                    continue;
                }
                $card = $DB->get_record('local_edtech_srs', ['userid' => $userid, 'questionid' => $qid]);
                if ($card && (int) $card->lastreview > 0) {
                    continue;
                }
                $items[] = ['refid' => (int) $row->id, 'grades' => srs::grade_preview($card ?: null)];
            }
            return $items ? ['kind' => 'video', 'cmid' => $cmid, 'items' => $items] : null;
        }
        return null;
    }

    /** Dữ liệu trang đăng nhập/đăng ký. */
    protected static function login_data(): array {
        global $CFG, $PAGE;
        $course = get_course(util::courseid());
        $modinfo = get_fast_modinfo($course, -1);
        return [
            'logo' => (new \moodle_url('/local/edtech/pix/logo-full.png'))->out(false),
            'mark' => (new \moodle_url('/local/edtech/pix/logo-mark.png'))->out(false),
            'canva' => (new \moodle_url('/local/edtech/pix/canva-wordmark.svg'))->out(false),
            'frog' => util::frog_url('hero'),
            'frogwave' => util::frog_url('wave'),
            'coursename' => format_string($course->fullname),
            'landing' => (new \moodle_url('/local/edtech/landing/index.html'))->out(false),
            'issignup' => strpos((string) $PAGE->pagetype, 'login-signup') === 0,
            'signupurl' => (new \moodle_url('/login/signup.php'))->out(false),
            'loginurl' => (new \moodle_url('/login/index.php'))->out(false),
            'selfreg' => !empty($CFG->registerauth),
        ];
    }
}
