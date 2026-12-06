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

    /** Phông Nunito (phông của khoá, có đủ dấu tiếng Việt) và màu thanh trình duyệt. */
    public static function before_standard_head_html_generation(\core\hook\output\before_standard_head_html_generation $hook): void {
        if (during_initial_install()) {
            return;
        }
        $hook->add_html('<link rel="preconnect" href="https://fonts.googleapis.com">'
            . '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
            . '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&amp;display=swap">'
            . '<meta name="theme-color" content="#00C4CC">');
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
            . '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>'
            . '<input id="edtech-coursesearch-q" type="search" name="search" value="' . $q . '" placeholder="Tìm khoá học…" autocomplete="off">'
            . '<a class="edtech-coursesearch__m" href="' . $action . '" aria-label="Tìm khoá học">'
            . '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg></a>'
            . '</form><script>(function(){var f=document.getElementById("edtech-coursesearch");if(!f)return;'
            . 'function put(){var b=document.querySelector("nav.navbar .navbar-brand");if(!b)return false;'
            . 'b.insertAdjacentElement("afterend",f);f.hidden=false;return true;}'
            . 'if(!put()){document.addEventListener("DOMContentLoaded",put);}})();</script>';
    }

    /** Đầu trang: dải nhắc xác nhận Gmail cho người đăng ký bằng form mà chưa bấm link trong thư. */
    public static function before_standard_top_of_body_html_generation(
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

    /** Cuối trang: nút góp ý, bảng cài đặt, ếch Tếch, lời thoại video, cấu hình cho JavaScript. */
    public static function before_footer_html_generation(\core\hook\output\before_footer_html_generation $hook): void {
        global $PAGE, $USER, $DB, $CFG;
        if (self::skip()) {
            return;
        }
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
