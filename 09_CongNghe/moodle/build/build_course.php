<?php
// Dựng khoá Canva cho bản DEMO hết Module 0. Chạy lại nhiều lần được, trên máy nào cũng được:
// tìm khoá theo shortname (CANVA-EDTECH-01, đổi bằng biến môi trường EDTECH_COURSE), tìm hoạt động theo idnumber.
// Mỗi hoạt động có idnumber riêng: WELCOME, GUIDE, L1.1 = bài con, P1.1 = trang đọc, Q1.1 = kiểm tra, CL1.1 = phiếu,
// A1.1 = nộp bài, ... (gán thiếu bằng assign_cm_idnumbers.php). idnumber đi theo file .mbz khi khôi phục.
//
//   C:\wamp64\bin\php\php8.3.28\php.exe -d max_input_vars=5000 09_CongNghe\moodle\build\build_course.php
//
// Việc script làm:
//  1. Cài đặt site: chế độ sáng/tối, tự đăng ký bằng Gmail + chọn vai trò, logo, màu, chân trang, menu.
//  2. "Mở đầu khoá học": chào mừng, khảo sát (tên, tuổi), hướng dẫn tính năng, lộ trình, chọn lộ trình, video mở đầu, diễn đàn, tự kiểm tra.
//  3. Module 0: video tương tác có câu hỏi (H5P) và lời thoại cho bài 0.1, 0.2; điều kiện hoàn thành; khoá tuần tự;
//     trò chơi ôn tập H5P; chứng nhận Module 0 (demo) tự gửi email.
//  4. Module 1–3 và thử thách: hiện tên bài, khoá bằng ngày mở (bản demo).
//  5. Huy hiệu: sao bạc mỗi bài, vàng mỗi module. Nhóm theo lộ trình. Khối cột phải.
//
// Bản sao lưu trước khi chạy: 07_SaoLuu/Moodle/*.mbz

define('CLI_SCRIPT', true);
$moodledir = getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle';
require($moodledir . '/config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/modlib.php');
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->libdir . '/badgeslib.php');
require_once($CFG->libdir . '/filelib.php');
require_once($CFG->libdir . '/gradelib.php');
require_once($CFG->dirroot . '/group/lib.php');
require_once($CFG->dirroot . '/badges/criteria/award_criteria.php');
require_once($CFG->libdir . '/clilib.php');

\core\session\manager::set_user(get_admin());
$shortname = getenv('EDTECH_COURSE') ?: 'CANVA-EDTECH-01';
$courseid = $DB->get_field('course', 'id', ['shortname' => $shortname]);
if (!$courseid) {
    cli_error("Không thấy khoá có shortname '$shortname'. Khôi phục khoá trước: php 09_CongNghe/moodle/build/restore_course.php");
}
define('COURSEID', (int) $courseid);

// Plugin bắt buộc: thiếu thì dừng. Plugin tuỳ chọn: thiếu thì bỏ qua phần liên quan và cảnh báo.
function has_plugin(string $component): bool {
    return core_component::get_component_directory($component) !== null
        && get_config($component, 'version') !== false;
}
$missing = array_filter(['local_edtech', 'block_edtech', 'mod_interactivevideo'], fn($c) => !has_plugin($c));
if ($missing) {
    cli_error('Thiếu plugin bắt buộc: ' . implode(', ', $missing) . '. Xem 09_CongNghe/moodle/PLUGINS.md.');
}
foreach (['theme_boost_union', 'mod_customcert', 'block_xp', 'block_completion_progress'] as $c) {
    if (!has_plugin($c)) {
        cli_problem("Cảnh báo: chưa cài $c, bỏ qua phần dùng plugin này (xem PLUGINS.md).");
    }
}
const LOCKDATE = '2027-06-01';
$PROJECT = realpath(__DIR__ . '/../../..');
$C = require(__DIR__ . '/content.php');
$course = get_course(COURSEID);
$ctx = context_course::instance(COURSEID);
$fs = get_file_storage();
$admin = get_admin();

function say(string $m): void {
    mtrace('• ' . $m);
}

function cmrec(int $cmid): stdClass {
    global $DB;
    return $DB->get_record('course_modules', ['id' => $cmid], '*', MUST_EXIST);
}

function cm_by_idnumber(string $idnumber): ?stdClass {
    global $DB;
    return $DB->get_record('course_modules', ['course' => COURSEID, 'idnumber' => $idnumber, 'deletioninprogress' => 0]) ?: null;
}

/** Id hoạt động trên máy này, tìm theo idnumber (Sửa cài đặt hoạt động › Thông thường › Mã ID). */
function cm(string $idnumber): int {
    $cm = cm_by_idnumber($idnumber);
    if (!$cm) {
        cli_error("Không thấy hoạt động có idnumber '$idnumber' trong khoá. Khoá chưa khôi phục từ file .mbz mới?");
    }
    return (int) $cm->id;
}

/** create_module() cần introeditor thay vì intro. */
function newmod(stdClass $mi): stdClass {
    $mi->introeditor = ['text' => $mi->intro ?? '', 'format' => FORMAT_HTML, 'itemid' => file_get_unused_draft_itemid()];
    return create_module($mi);
}

/** Tạo vùng nháp chứa một file, trả về itemid. */
function draft_from_file(string $path, ?string $name = null): int {
    global $USER;
    $fs = get_file_storage();
    $itemid = file_get_unused_draft_itemid();
    $fs->create_file_from_pathname([
        'contextid' => context_user::instance($USER->id)->id, 'component' => 'user', 'filearea' => 'draft',
        'itemid' => $itemid, 'filepath' => '/', 'filename' => $name ?? basename($path),
    ], $path);
    return $itemid;
}

/** Điều kiện "hoàn thành các hoạt động" (AND, hiện mờ khi chưa đủ). */
function avail_after(array $cmids): ?string {
    if (!$cmids) {
        return null;
    }
    $c = array_map(fn($id) => ['type' => 'completion', 'cm' => (int) $id, 'e' => 1], $cmids);
    return json_encode(['op' => '&', 'c' => $c, 'showc' => array_fill(0, count($c), true)]);
}

/** Khoá theo ngày mở + điều kiện học trước đó. */
function avail_locked(array $prev): string {
    $ts = make_timestamp(...array_map('intval', explode('-', LOCKDATE)));
    $c = [['type' => 'date', 'd' => '>=', 't' => $ts]];
    if ($prev) {
        $c[] = $prev;
    }
    return json_encode(['op' => '&', 'c' => $c, 'showc' => array_fill(0, count($c), true)]);
}

function set_avail(int $cmid, ?string $json): void {
    global $DB;
    $DB->set_field('course_modules', 'availability', $json, ['id' => $cmid]);
    // Mục con (subsection): điều kiện nằm ở mục được uỷ quyền.
    $cm = $DB->get_record('course_modules', ['id' => $cmid]);
    if ($DB->get_field('modules', 'name', ['id' => $cm->module]) === 'subsection') {
        $DB->set_field('course_sections', 'availability', $json, ['component' => 'mod_subsection', 'itemid' => $cm->instance]);
    }
}

/** Sắp xếp lại thứ tự hoạt động trong một mục. */
function order_section(int $sectionnum, array $cmids): void {
    global $DB;
    $section = $DB->get_record('course_sections', ['course' => COURSEID, 'section' => $sectionnum], '*', MUST_EXIST);
    $actions = \core_courseformat\formatactions::cm(COURSEID);
    foreach ($cmids as $cmid) {
        $actions->move_end_section((int) $cmid, (int) $section->id);
    }
}

/** Đặt điều kiện hoàn thành cho một hoạt động. */
function set_completion(int $cmid, array $fields): void {
    global $DB;
    $DB->update_record('course_modules', (object) (['id' => $cmid, 'completion' => COMPLETION_TRACKING_AUTOMATIC] + $fields));
}

/** Gói H5P chỉ chứa nội dung (thư viện đã cài trên site). */
function make_h5p(string $out, string $title, string $lib, int $maj, int $min, array $params): string {
    $zip = new ZipArchive();
    $zip->open($out, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    $zip->addFromString('h5p.json', json_encode([
        'title' => $title, 'language' => 'vi', 'mainLibrary' => $lib, 'embedTypes' => ['iframe'], 'license' => 'U',
        'defaultLanguage' => 'vi', 'preloadedDependencies' => [['machineName' => $lib, 'majorVersion' => $maj, 'minorVersion' => $min]],
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    $zip->addFromString('content/content.json', json_encode($params, JSON_UNESCAPED_UNICODE));
    $zip->close();
    return $out;
}

/** Câu hỏi trắc nghiệm H5P (MultiChoice). $answers = [[text, correct, feedback], ...] */
function mc_params(string $question, array $answers): array {
    return [
        'media' => ['disableImageZooming' => false],
        'question' => '<p>' . s($question) . '</p>',
        'answers' => array_map(fn($a) => [
            'correct' => (bool) $a[1], 'text' => '<div>' . s($a[0]) . '</div>',
            'tipsAndFeedback' => ['tip' => '', 'chosenFeedback' => !empty($a[2]) ? '<div>' . s($a[2]) . '</div>' : '', 'notChosenFeedback' => ''],
        ], $answers),
        'overallFeedback' => [['from' => 0, 'to' => 100]],
        'behaviour' => ['enableRetry' => true, 'enableSolutionsButton' => true, 'enableCheckButton' => true, 'type' => 'auto',
            'singlePoint' => false, 'randomAnswers' => true, 'showSolutionsRequiresInput' => true, 'confirmCheckDialog' => false,
            'confirmRetryDialog' => false, 'autoCheck' => false, 'passPercentage' => 100, 'showScorePoints' => true],
        'UI' => ['checkAnswerButton' => 'Kiểm tra', 'submitAnswerButton' => 'Nộp', 'showSolutionButton' => 'Xem đáp án',
            'tryAgainButton' => 'Thử lại', 'tipsLabel' => 'Gợi ý', 'scoreBarLabel' => 'Bạn được :num/:total điểm',
            'tipAvailable' => 'Có gợi ý', 'feedbackAvailable' => 'Có nhận xét', 'readFeedback' => 'Đọc nhận xét',
            'wrongAnswer' => 'Chưa đúng', 'correctAnswer' => 'Đúng', 'shouldCheck' => 'Nên chọn', 'shouldNotCheck' => 'Không nên chọn',
            'noInput' => 'Chọn một đáp án trước khi kiểm tra nhé', 'a11yCheck' => 'Kiểm tra đáp án', 'a11yShowSolution' => 'Xem đáp án đúng',
            'a11yRetry' => 'Làm lại câu này'],
        'confirmCheck' => ['header' => 'Kết thúc?', 'body' => 'Bạn chắc chứ?', 'cancelLabel' => 'Huỷ', 'confirmLabel' => 'Kết thúc'],
        'confirmRetry' => ['header' => 'Làm lại?', 'body' => 'Bạn chắc chứ?', 'cancelLabel' => 'Huỷ', 'confirmLabel' => 'Làm lại'],
    ];
}

/** Đưa gói H5P vào ngân hàng nội dung của khoá (dùng lại nếu đã có cùng tên). */
function contentbank_h5p(string $name, string $path): int {
    global $DB, $USER, $ctx;
    $existing = $DB->get_record('contentbank_content', ['contextid' => $ctx->id, 'name' => $name]);
    if ($existing) {
        return (int) $existing->id;
    }
    $fs = get_file_storage();
    $itemid = draft_from_file($path);
    $files = $fs->get_area_files(context_user::instance($USER->id)->id, 'user', 'draft', $itemid, 'id', false);
    $cb = new \core_contentbank\contentbank();
    $content = $cb->create_content_from_file($ctx, $USER->id, reset($files));
    $content->set_name($name);
    return (int) $content->get_id();
}

// =====================================================================================================================
say('1. Cài đặt site');
set_config('enablecolourmodes', 1, 'theme_boost');
set_config('defaultcolourmode', 'light', 'theme_boost');
// Đăng ký/đăng nhập do trang giới thiệu (local/edtech/index.php) đảm nhận: form 4 ô, học viên vào học ngay.
// Tắt đăng ký gốc của Moodle (cần email xác nhận). Admin vẫn vào được trang gốc: /login/index.php?loginredirect=0
set_config('registerauth', '');
set_config('alternateloginurl', '/local/edtech/index.php');
set_config('authloginviaemail', 1);
set_config('selfsignup', 1, 'local_edtech');
set_config('allowemailaddresses', 'gmail.com');
$auths = array_filter(explode(',', $CFG->auth));
if (!in_array('email', $auths)) {
    $auths[] = 'email';
    set_config('auth', implode(',', $auths));
}
set_config('customusermenuitems', "Trang cá nhân & thành tích|/local/edtech/profile.php\n"
    . "profile,moodle|/user/profile.php\ngrades,grades|/grade/report/mygrades.php\ncalendar,core_calendar|/calendar/view.php?view=month\n"
    . "privatefiles,moodle|/user/files.php");
set_config('custommenuitems', "Khoá học Canva|/course/view.php?id=" . COURSEID . "\nBảng xếp hạng|/local/edtech/leaderboard.php\n"
    . "Giới thiệu khoá|/local/edtech/index.php?view=1");

// Trường hồ sơ "Bạn đăng ký với vai trò" hiện ở form đăng ký (không bắt buộc với tài khoản cũ để không bị kẹt).
$catid = $DB->get_field('user_info_category', 'id', ['name' => 'Thông tin đăng ký']);
if (!$catid) {
    $catid = $DB->insert_record('user_info_category', (object) ['name' => 'Thông tin đăng ký',
        'sortorder' => $DB->count_records('user_info_category') + 1]);
}
if (!$DB->record_exists('user_info_field', ['shortname' => 'vaitro'])) {
    $DB->insert_record('user_info_field', (object) [
        'shortname' => 'vaitro', 'name' => 'Bạn đăng ký với vai trò', 'datatype' => 'menu',
        'description' => '<p>Học viên vào học ngay sau khi xác nhận email. Giáo viên cần ban quản trị duyệt.</p>', 'descriptionformat' => FORMAT_HTML,
        'categoryid' => $catid, 'sortorder' => 1, 'required' => 0, 'locked' => 1, 'visible' => 1, 'forceunique' => 0, 'signup' => 1,
        'defaultdata' => 'Học viên', 'defaultdataformat' => 0, 'param1' => "Học viên\nGiáo viên",
    ]);
}

// Logo, biểu tượng, màu chủ đạo, chân trang (Boost Union).
$sysctx = context_system::instance();
$pix = $CFG->dirroot . '/local/edtech/pix/';
foreach (['logo' => 'logo-full.png', 'logocompact' => 'logo-mark.png'] as $setting => $file) {
    $fs->delete_area_files($sysctx->id, 'core_admin', $setting);
    $fs->create_file_from_pathname(['contextid' => $sysctx->id, 'component' => 'core_admin', 'filearea' => $setting,
        'itemid' => 0, 'filepath' => '/', 'filename' => $file], $pix . $file);
    set_config($setting, '/' . $file, 'core_admin');
    if (!has_plugin('theme_boost_union')) {
        continue;
    }
    // Boost Union đọc logo của riêng nó.
    $fs->delete_area_files($sysctx->id, 'theme_boost_union', $setting);
    $fs->create_file_from_pathname(['contextid' => $sysctx->id, 'component' => 'theme_boost_union', 'filearea' => $setting,
        'itemid' => 0, 'filepath' => '/', 'filename' => $file], $pix . $file);
    set_config($setting, '/' . $file, 'theme_boost_union');
}
set_config('autolang', 0);
$DB->update_record('course', (object) ['id' => SITEID, 'fullname' => 'Khoá học Canva · CLB EdTech Bách Khoa', 'shortname' => 'EdTech Canva']);
if (has_plugin('theme_boost_union')) {
set_config('loginarrangement', 'legacy', 'theme_boost_union');
$fs->delete_area_files($sysctx->id, 'theme_boost_union', 'favicon');
$fs->create_file_from_pathname(['contextid' => $sysctx->id, 'component' => 'theme_boost_union', 'filearea' => 'favicon',
    'itemid' => 0, 'filepath' => '/', 'filename' => 'icon-192.png'], $pix . 'icon-192.png');
set_config('favicon', '/icon-192.png', 'theme_boost_union');
set_config('brandcolor', '#007178', 'theme_boost_union');
set_config('enablefooterbutton', 'enablefooterbuttonnone', 'theme_boost_union');
set_config('footnote', '<footer class="edtech-footer">'
    . '<div><img src="/local/edtech/pix/logo-full.png" alt="CLB EdTech Bách Khoa"><p>Khoá học Canva miễn phí của CLB EdTech Bách Khoa: '
    . 'học thiết kế bằng cách làm ra sản phẩm của chính bạn.</p></div>'
    . '<div><h4>Khoá học</h4><ul><li><a href="/course/view.php?id=' . COURSEID . '">Vào học</a></li><li><a href="/local/edtech/index.php?view=1">Giới thiệu khoá</a></li>'
    . '<li><a href="/local/edtech/leaderboard.php">Bảng xếp hạng</a></li><li><a href="/local/edtech/profile.php">Trang cá nhân</a></li></ul></div>'
    . '<div><h4>Hỗ trợ</h4><ul><li>Hỏi bài: Diễn đàn Hỏi đáp trong khoá</li><li>Góp ý, báo lỗi: nút <b>Góp ý</b> góc dưới phải</li>'
    . '<li>Email: <span class="edtech-demo">ĐIỀN EMAIL KHOÁ</span></li><li>Fanpage CLB: <span class="edtech-demo">ĐIỀN LINK</span></li></ul></div>'
    . '<p class="edtech-footer__copy">© 2026 CLB EdTech Bách Khoa · Khoá học miễn phí · Canva là thương hiệu của Canva Pty Ltd; khoá học không do Canva tài trợ.</p>'
    . '</footer>', 'theme_boost_union');
} // Hết phần Boost Union.

// Ảnh khoá học.
$fs->delete_area_files($ctx->id, 'course', 'overviewfiles');
$fs->create_file_from_pathname(['contextid' => $ctx->id, 'component' => 'course', 'filearea' => 'overviewfiles',
    'itemid' => 0, 'filepath' => '/', 'filename' => 'khoa-canva.png'], $PROJECT . '/06_TaiNguyenChung/Thumbnail/V1_MoDauKhoa_Thumbnail_v1.png');

// Nhóm theo lộ trình.
foreach (\local_edtech\local\util::paths() as $key => $def) {
    if (!$DB->record_exists('groups', ['courseid' => COURSEID, 'idnumber' => 'edtech_path_' . $key])) {
        groups_create_group((object) ['courseid' => COURSEID, 'name' => $def['label'], 'idnumber' => 'edtech_path_' . $key,
            'description' => 'Tự xếp khi học viên chọn lộ trình.', 'descriptionformat' => FORMAT_HTML]);
    }
}

// =====================================================================================================================
say('2. Mở đầu khoá học');
course_update_section($course, $DB->get_record('course_sections', ['course' => COURSEID, 'section' => 0]),
    ['name' => 'Mở đầu khoá học', 'summary' => $C['section0_summary'], 'summaryformat' => FORMAT_HTML]);

// Nhãn chào mừng.
$label = cmrec(cm('WELCOME'));
$DB->update_record('label', (object) ['id' => $label->instance, 'name' => 'Chào mừng bạn đến với khoá Canva',
    'intro' => $C['welcome_label'], 'introformat' => FORMAT_HTML, 'timemodified' => time()]);

// Khảo sát: thêm tên và tuổi ở đầu.
$fbcm = cmrec(cm('SURVEY_IN'));
$DB->update_record('feedback', (object) ['id' => $fbcm->instance, 'name' => 'Chào bạn! Bạn là ai?', 'intro' => $C['survey_intro'],
    'introformat' => FORMAT_HTML, 'completionsubmit' => 1,
    'page_after_submit' => '<p>Cảm ơn bạn! Ếch Tếch đã nhớ tên bạn rồi. Bấm <b>Tiếp theo</b> để xem cách dùng khoá học.</p>',
    'page_after_submitformat' => FORMAT_HTML]);
if (!$DB->record_exists('feedback_item', ['feedback' => $fbcm->instance, 'label' => 'tengoi'])) {
    $DB->execute('UPDATE {feedback_item} SET position = position + 2 WHERE feedback = ?', [$fbcm->instance]);
    $DB->insert_record('feedback_item', (object) ['feedback' => $fbcm->instance, 'template' => 0, 'name' => 'Bạn muốn ếch Tếch gọi bạn là gì?',
        'label' => 'tengoi', 'presentation' => '30|60', 'typ' => 'textfield', 'hasvalue' => 1, 'position' => 1, 'required' => 1,
        'dependitem' => 0, 'dependvalue' => '', 'options' => '']);
    $DB->insert_record('feedback_item', (object) ['feedback' => $fbcm->instance, 'template' => 0, 'name' => 'Bạn bao nhiêu tuổi?',
        'label' => 'tuoi', 'presentation' => '10|80', 'typ' => 'numeric', 'hasvalue' => 1, 'position' => 2, 'required' => 1,
        'dependitem' => 0, 'dependvalue' => '', 'options' => '']);
}
set_completion(cm('SURVEY_IN'), ['completionview' => 0]);

// Trang "Hướng dẫn sử dụng khoá học và các tính năng".
$features = cm_by_idnumber('edtech_features');
if (!$features) {
    $mi = newmod((object) ['modulename' => 'page', 'course' => COURSEID, 'section' => 0, 'visible' => 1,
        'name' => 'Hướng dẫn sử dụng khoá học và các tính năng', 'intro' => $C['features_intro'], 'introformat' => FORMAT_HTML,
        'content' => '', 'contentformat' => FORMAT_HTML, 'display' => 5, 'printintro' => 0, 'printlastmodified' => 0,
        'completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 1, 'cmidnumber' => 'edtech_features']);
    $features = cmrec($mi->coursemodule);
}

// Trang lộ trình (dùng lại trang cũ).
$guide = cmrec(cm('GUIDE'));
set_completion(cm('GUIDE'), ['completionview' => 1]);

// Hoạt động chọn lộ trình (mod_choice).
$pathcm = cm_by_idnumber('edtech_path');
if (!$pathcm) {
    $paths = \local_edtech\local\util::paths();
    $mi = newmod((object) ['modulename' => 'choice', 'course' => COURSEID, 'section' => 0, 'visible' => 1,
        'name' => 'Chọn lộ trình học của bạn', 'intro' => $C['path_intro'], 'introformat' => FORMAT_HTML,
        'option' => [
            '1 tháng · ' . $paths['1m']['target'] . ' phút mỗi ngày (giữ chuỗi từ 13 phút)',
            '3 tháng · ' . $paths['3m']['target'] . ' phút mỗi ngày (giữ chuỗi từ 5 phút)',
            '6 tháng · ' . $paths['6m']['target'] . ' phút mỗi ngày (giữ chuỗi từ 3 phút)',
            'Không giới hạn · chỉ cần vào học mỗi ngày',
        ],
        'limit' => [0, 0, 0, 0], 'limitanswers' => 0, 'allowupdate' => 1, 'allowmultiple' => 0, 'showunanswered' => 0,
        'includeinactive' => 0, 'showresults' => 0, 'publish' => 0, 'display' => 1, 'showpreview' => 0, 'showavailable' => 0,
        'completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionsubmit' => 1, 'cmidnumber' => 'edtech_path']);
    $pathcm = cmrec($mi->coursemodule);
}

// Tự kiểm tra đầu vào (SCORM): hoàn thành khi có điểm.
$DB->set_field('scorm', 'name', 'Bài tự kiểm tra đầu vào: bạn đang ở mức nào?', ['id' => cmrec(cm('TKDV'))->instance]);
set_completion(cm('TKDV'), ['completiongradeitemnumber' => 0, 'completionview' => 0]);

// =====================================================================================================================
say('3. Câu hỏi trong video (H5P) và video tương tác');
$tmp = make_request_directory();
$questions = [
    'v1' => [
        ['t' => 22.5, 'name' => 'V1 · Thử thách cuối khoá', 'q' => 'Thử thách cuối khoá của khoá học là gì?', 'a' => [
            ['Một infographic chủ đề tự chọn, đạt từ 70 điểm nhận chứng nhận', true, 'Chính xác!'],
            ['Một bài thi trắc nghiệm 50 câu', false, ''], ['Một video giới thiệu bản thân', false, ''], ['Không có thử thách cuối khoá', false, '']]],
    ],
    '01' => [
        ['t' => 16.5, 'name' => '0.1 · Khoá lớp nền', 'q' => 'Làm thế nào để khoá một lớp nền để không kéo nhầm khi chỉnh thiết kế?', 'a' => [
            ['Chọn lớp nền rồi bấm biểu tượng ổ khoá (Khoá) trên thanh công cụ', true, 'Đúng! Lớp đã khoá sẽ không bị kéo nhầm.'],
            ['Bấm Ctrl + G', false, 'Ctrl + G là nhóm thành phần.'], ['Đưa lớp nền ra sau cùng là đủ', false, ''],
            ['Xoá ảnh nền rồi chèn lại', false, '']]],
        ['t' => 28.5, 'name' => '0.1 · Phím tắt nhóm', 'q' => 'Phím tắt nào dùng để nhóm (Group) nhiều thành phần lại với nhau?', 'a' => [
            ['Ctrl + G', true, 'Chuẩn!'], ['Ctrl + D', false, 'Ctrl + D là nhân bản.'], ['Ctrl + Z', false, 'Ctrl + Z là hoàn tác.'],
            ['Ctrl + B', false, '']]],
        ['t' => 34.5, 'name' => '0.1 · Định dạng tải về', 'q' => 'Muốn đăng thiết kế lên mạng xã hội, nên tải về định dạng nào?', 'a' => [
            ['PNG', true, 'Đúng! PDF hợp để in.'], ['PDF in', false, 'PDF hợp để in.'], ['MP4', false, ''], ['SVG', false, '']]],
    ],
    '02' => [
        ['t' => 10.5, 'name' => '0.2 · Ưu tiên khi rối mắt', 'q' => 'Khi một thiết kế rối mắt, hai yếu tố nào nên ưu tiên chỉnh đầu tiên? (DEMO)', 'a' => [
            ['Phân cấp và căn lề', true, 'Đúng! Rõ thứ tự đọc và thẳng hàng là gọn hẳn.'], ['Thêm hiệu ứng và sticker', false, ''],
            ['Đổi sang font viết tay', false, ''], ['Tăng thêm màu cho nổi', false, '']]],
        ['t' => 28.5, 'name' => '0.2 · Số font', 'q' => 'Một thiết kế gọn mắt nên dùng tối đa bao nhiêu font?', 'a' => [
            ['2 font', true, 'Chuẩn! Ít mà nhất quán.'], ['1 font là bắt buộc', false, ''], ['4 font', false, ''], ['Không giới hạn', false, '']]],
    ],
];
$contentids = [];
foreach ($questions as $vid => $list) {
    foreach ($list as $i => $q) {
        $file = make_h5p("$tmp/{$vid}_{$i}.h5p", $q['name'], 'H5P.MultiChoice', 1, 16, mc_params($q['q'], $q['a']));
        $contentids[$vid][$i] = contentbank_h5p('Câu hỏi video ' . $q['name'], $file);
    }
}

$videos = [
    'v1' => ['idnumber' => 'edtech_iv_v1', 'section' => 0, 'name' => 'Video mở đầu khoá học', 'intro' => $C['iv_v1_intro'],
        'dir' => 'MV', 'file' => 'V1_MoDauKhoa', 'thumb' => 'V1_MoDauKhoa_Thumbnail_v1.png'],
    '01' => ['idnumber' => 'edtech_iv_01', 'section' => 7, 'name' => 'Bài 0.1 · Video tương tác: Thao tác nền', 'intro' => $C['iv_01_intro'],
        'dir' => 'M00', 'file' => 'B0.1_ThaoTacNen', 'thumb' => 'B0.1_ThaoTacNen_Thumbnail_v1.png'],
    '02' => ['idnumber' => 'edtech_iv_02', 'section' => 8, 'name' => 'Bài 0.2 · Video tương tác: Bốn nguyên tắc nhìn', 'intro' => $C['iv_02_intro'],
        'dir' => 'M00', 'file' => 'B0.2_BonNguyenTacNhin', 'thumb' => 'B0.2_BonNguyenTacNhin_Thumbnail_v1.png'],
];
$iv = [];
foreach ($videos as $vid => $v) {
    $base = "$PROJECT/04_VideoHoanChinh/{$v['dir']}/{$v['file']}_DEMO_v1";
    $meta = json_decode(file_get_contents("$base.json"), true);
    $cm = cm_by_idnumber($v['idnumber']);
    if (!$cm) {
        $mi = newmod((object) [
            'modulename' => 'interactivevideo', 'course' => COURSEID, 'section' => $v['section'], 'visible' => 1,
            'name' => $v['name'], 'intro' => $v['intro'], 'introformat' => FORMAT_HTML, 'cmidnumber' => $v['idnumber'],
            'source' => 'file', 'video' => draft_from_file("$base.mp4"), 'videourl' => '', 'type' => 'html5video',
            'starttime' => 0, 'endtime' => (float) $meta['duration'], 'grade' => 100, 'displayasstartscreen' => 0,
            'endscreentext' => ['text' => $C['iv_endscreen'], 'format' => FORMAT_HTML, 'itemid' => file_get_unused_draft_itemid()],
            'usecustomposterimage' => 1, 'posterimagefile' => draft_from_file("$PROJECT/06_TaiNguyenChung/Thumbnail/{$v['thumb']}"),
            'showposterimage' => 1, 'showname' => 1, 'showprogressbar' => 1, 'showcompletionrequirements' => 1, 'aligncenter' => 1,
            'usefixedratio' => 1, 'cardsize' => 'large', 'darkmode' => 0,
            'completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionpercentage' => 100, 'extendedcompletion' => '{}',
        ]);
        $cm = cmrec($mi->coursemodule);
    }
    $instance = $DB->get_record('interactivevideo', ['id' => $cm->instance], '*', MUST_EXIST);
    $mctx = context_module::instance($cm->id);
    // Chương + câu hỏi: chỉ tạo lần đầu (dựng lại sẽ mất tiến độ video của học viên). Muốn dựng lại: thêm --rebuild-items.
    $rebuild = in_array('--rebuild-items', $argv ?? [], true)
        || !$DB->record_exists('interactivevideo_items', ['annotationid' => $instance->id]);
    if ($rebuild) {
        $DB->delete_records('interactivevideo_items', ['annotationid' => $instance->id]);
    }
    $now = time();
    foreach ($rebuild ? $meta['chapters'] : [] as $ch) {
        $DB->insert_record('interactivevideo_items', (object) [
            'courseid' => COURSEID, 'cmid' => $cm->id, 'annotationid' => $instance->id, 'contextid' => $mctx->id,
            'timestamp' => max(0.1, (float) $ch['start']), 'title' => $ch['title'], 'xp' => 0, 'displayoptions' => 'popup',
            'type' => 'chapter', 'hascompletion' => 0, 'completiontracking' => 'none', 'timecreated' => $now, 'timemodified' => $now,
            'advanced' => json_encode(['visiblebeforecompleted' => 1, 'visibleaftercompleted' => 1, 'clickablebeforecompleted' => 1,
                'clickableaftercompleted' => 1]),
        ]);
    }
    foreach ($rebuild ? $questions[$vid] : [] as $i => $q) {
        $DB->insert_record('interactivevideo_items', (object) [
            'courseid' => COURSEID, 'cmid' => $cm->id, 'annotationid' => $instance->id, 'contextid' => $mctx->id,
            'timestamp' => $q['t'], 'title' => 'Câu hỏi: ' . $q['name'], 'xp' => 10, 'displayoptions' => 'popup', 'type' => 'contentbank',
            'contentid' => $contentids[$vid][$i], 'hascompletion' => 1, 'completiontracking' => 'complete', 'char1' => '0',
            'timecreated' => $now, 'timemodified' => $now,
            'advanced' => json_encode(['deletebeforecomplete' => 0, 'deleteaftercomplete' => 0, 'autolaunch' => 1,
                'visiblebeforecompleted' => 1, 'visibleaftercompleted' => 1, 'clickablebeforecompleted' => 1, 'clickableaftercompleted' => 1,
                'replaybehavior' => 1, 'advdismissible' => 0, 'advskippable' => 0]),
        ]);
    }
    cache::make('mod_interactivevideo', 'iv_items_by_cmid')->delete($instance->id);
    // Lời thoại.
    \local_edtech\local\transcript::save($cm->id, file_get_contents("$base.vtt"));
    $iv[$vid] = (int) $cm->id;
}


// Thứ tự mục 0 và khoá tuần tự.
// Diễn đàn: đăng ít nhất 1 bài thì mới tính hoàn thành.
foreach (['FORUM_QA', 'FORUM_GALLERY'] as $fk) {
    $DB->set_field('forum', 'completionposts', 1, ['id' => cmrec(cm($fk))->instance]);
    set_completion(cm($fk), ['completionview' => 0]);
}
order_section(0, [cm('WELCOME'), cm('SURVEY_IN'), (int) $features->id, cm('GUIDE'), (int) $pathcm->id, $iv['v1'], cm('FORUM_QA'), cm('FORUM_GALLERY'), cm('TKDV')]);
set_avail(cm('SURVEY_IN'), null);
set_avail((int) $features->id, avail_after([cm('SURVEY_IN')]));
set_avail(cm('GUIDE'), avail_after([(int) $features->id]));
$DB->set_field('page', 'name', 'Hướng dẫn học tập và lộ trình', ['id' => $guide->instance]);
$DB->set_field('page', 'content', $C['guide'], ['id' => $guide->instance]);
set_avail((int) $pathcm->id, avail_after([cm('GUIDE')]));
set_avail($iv['v1'], avail_after([(int) $pathcm->id]));
set_avail(cm('TKDV'), avail_after([$iv['v1']]));

// =====================================================================================================================
say('4. Module 0: điều kiện hoàn thành, thứ tự, khoá tuần tự');
// Kiểm tra nhanh: qua khi đúng 2/3 (6,5/10), làm lại không giới hạn.
foreach ([cm('Q0.1'), cm('Q0.2')] as $qcm) {
    $quizid = cmrec($qcm)->instance;
    $DB->set_field('quiz', 'attempts', 0, ['id' => $quizid]);
    $gi = grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => 'quiz', 'iteminstance' => $quizid, 'courseid' => COURSEID]);
    if ($gi) {
        $gi->gradepass = 6.5;
        $gi->update();
    }
    set_completion($qcm, ['completiongradeitemnumber' => 0, 'completionpassgrade' => 1, 'completionview' => 0]);
}
foreach ([cm('A0.1'), cm('A0.2')] as $acm) {
    $DB->set_field('assign', 'completionsubmit', 1, ['id' => cmrec($acm)->instance]);
    set_completion($acm, ['completionview' => 0]);
}
set_completion(cm('LAB'), ['completiongradeitemnumber' => 0, 'completionview' => 0]);
foreach ([cm('P0.1'), cm('P0.2')] as $pcm) {
    set_completion($pcm, ['completionview' => 1]);
}
$DB->set_field('page', 'name', 'Bài 0.1 · Đọc tóm tắt: Thao tác nền', ['id' => cmrec(cm('P0.1'))->instance]);
foreach ([cm('P0.1'), cm('P0.2')] as $pcm) {
    $pid = cmrec($pcm)->instance;
    $html = (string) $DB->get_field('page', 'content', ['id' => $pid]);
    $html = str_replace('đang sản xuất theo quy trình 7 khâu; sẽ được nhúng vào đây (Interactive Video có câu hỏi xen giữa)',
        'đã có bản DEMO ở hoạt động Video tương tác ngay trước trang này (có câu hỏi xen giữa và lời thoại); nhóm sẽ thay bằng video quay thật', $html);
    $DB->set_field('page', 'content', $html, ['id' => $pid]);
}
$DB->set_field('page', 'name', 'Bài 0.2 · Đọc tóm tắt: Bốn nguyên tắc nhìn', ['id' => cmrec(cm('P0.2'))->instance]);

order_section(7, [$iv['01'], cm('P0.1'), cm('Q0.1'), cm('CL0.1'), cm('A0.1')]);
order_section(8, [$iv['02'], cm('P0.2'), cm('LAB'), cm('Q0.2'), cm('CL0.2'), cm('A0.2')]);
set_avail($iv['01'], null);
set_avail(cm('P0.1'), avail_after([$iv['01']]));
set_avail(cm('Q0.1'), avail_after([cm('P0.1')]));
set_avail(cm('CL0.1'), avail_after([cm('Q0.1')]));
set_avail(cm('A0.1'), avail_after([cm('CL0.1')]));
set_avail($iv['02'], null);
set_avail(cm('P0.2'), avail_after([$iv['02']]));
set_avail(cm('LAB'), avail_after([cm('P0.2')]));
set_avail(cm('Q0.2'), avail_after([cm('LAB')]));
set_avail(cm('CL0.2'), avail_after([cm('Q0.2')]));
set_avail(cm('A0.2'), avail_after([cm('CL0.2')]));
// Bài 0.2 mở khi xong bài 0.1; Module 0 mở khi xong Mở đầu (bài tự kiểm tra).
set_avail(cm('L0.1'), null);
set_avail(cm('L0.2'), avail_after([cm('A0.1')]));
$m0 = $DB->get_record('course_sections', ['course' => COURSEID, 'section' => 1]);
$DB->set_field('course_sections', 'availability', avail_after([cm('TKDV')]), ['id' => $m0->id]);

// Trò chơi ôn tập Module 0 (H5P Single Choice Set).
$game = cm_by_idnumber('edtech_game_m0');
if (!$game) {
    $choices = [
        ['Ctrl + G dùng để làm gì?', ['Nhóm nhiều thành phần', 'Nhân bản', 'Hoàn tác']],
        ['Muốn lớp nền không bị kéo nhầm thì…', ['Khoá lớp nền', 'Xoá lớp nền', 'Đổi màu lớp nền']],
        ['Định dạng hợp để in là…', ['PDF in', 'PNG', 'GIF']],
        ['Tiêu đề, nội dung, chú thích có cỡ chữ khác nhau là nguyên tắc…', ['Phân cấp', 'Khoảng trắng', 'Căn lề']],
        ['Chừa chỗ thở quanh tiêu đề là nguyên tắc…', ['Khoảng trắng', 'Phân cấp', 'Màu và font']],
        ['Bảng màu gọn mắt thường có…', ['3–4 màu', '8–10 màu', '1 màu duy nhất']],
    ];
    $params = [
        'choices' => array_map(fn($c) => ['question' => '<p>' . s($c[0]) . '</p>',
            'answers' => array_map(fn($a) => '<p>' . s($a) . '</p>', $c[1])], $choices),
        'overallFeedback' => [['from' => 0, 'to' => 49, 'feedback' => 'Ôn lại bài 0.1 và 0.2 rồi chơi lại nhé!'],
            ['from' => 50, 'to' => 99, 'feedback' => 'Khá lắm! Thêm một lượt nữa là trọn điểm.'],
            ['from' => 100, 'to' => 100, 'feedback' => 'Xuất sắc! Con mắt thiết kế của bạn đã sẵn sàng.']],
        'behaviour' => ['autoContinue' => true, 'timeoutCorrect' => 1500, 'timeoutWrong' => 2500, 'soundEffectsEnabled' => true,
            'enableRetry' => true, 'enableSolutionsButton' => true, 'passPercentage' => 100],
        'l10n' => ['nextButtonLabel' => 'Câu tiếp', 'showSolutionButtonLabel' => 'Xem đáp án', 'retryButtonLabel' => 'Chơi lại',
            'solutionViewTitle' => 'Đáp án', 'correctText' => 'Đúng rồi!', 'incorrectText' => 'Chưa đúng!', 'muteButtonLabel' => 'Tắt tiếng',
            'closeButtonLabel' => 'Đóng', 'slideOfTotal' => 'Câu :num / :total', 'scoreBarLabel' => 'Bạn được :num/:total điểm',
            'solutionListQuestionNumber' => 'Câu :num', 'a11yShowSolution' => 'Xem đáp án', 'a11yRetry' => 'Chơi lại'],
    ];
    $file = make_h5p("$tmp/game_m0.h5p", 'Trò chơi ôn tập Module 0', 'H5P.SingleChoiceSet', 1, 11, $params);
    $factory = new \core_h5p\factory();
    $mi = newmod((object) [
        'modulename' => 'h5pactivity', 'course' => COURSEID, 'section' => 1, 'visible' => 1,
        'name' => 'Trò chơi ôn tập Module 0: Chọn nhanh, đúng ngay', 'intro' => $C['game_intro'], 'introformat' => FORMAT_HTML,
        'packagefile' => draft_from_file($file, 'tro-choi-on-tap-module-0.h5p'), 'grade' => 100, 'enabletracking' => 1,
        'grademethod' => 1, 'reviewmode' => 1,
        'displayoptions' => \core_h5p\helper::get_display_options($factory->get_core(), \core_h5p\helper::decode_display_options($factory->get_core())),
        'completion' => COMPLETION_TRACKING_AUTOMATIC, 'completiongradeitemnumber' => 0, 'cmidnumber' => 'edtech_game_m0',
    ]);
    $game = cmrec($mi->coursemodule);
}
set_avail((int) $game->id, avail_after([cm('A0.2')]));

// =====================================================================================================================
say('5. Chứng nhận Module 0 (bản demo)');
$cert = null;
if (has_plugin('mod_customcert')) {
$cert = cm_by_idnumber('edtech_cert_m0');
if (!$cert) {
    $mi = newmod((object) [
        'modulename' => 'customcert', 'course' => COURSEID, 'section' => 1, 'visible' => 1,
        'name' => 'Chứng nhận hoàn thành Module 0 (bản demo)', 'intro' => $C['cert_intro'], 'introformat' => FORMAT_HTML,
        'requiredtime' => 0, 'emailstudents' => 1, 'emailteachers' => 0, 'emailothers' => '', 'verifyany' => 1,
        'deliveryoption' => 'I', 'language' => '', 'protection_print' => 0, 'protection_modify' => 0, 'protection_copy' => 0,
        'completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 1, 'cmidnumber' => 'edtech_cert_m0',
    ]);
    $cert = cmrec($mi->coursemodule);
}
set_avail((int) $cert->id, avail_after([cm('A0.1'), cm('A0.2')]));
$certrec = $DB->get_record('customcert', ['id' => $cert->instance], '*', MUST_EXIST);
$page = $DB->get_record('customcert_pages', ['templateid' => $certrec->templateid], '*', IGNORE_MULTIPLE);
$DB->update_record('customcert_pages', (object) ['id' => $page->id, 'width' => 297, 'height' => 210, 'leftmargin' => 0, 'rightmargin' => 0,
    'timemodified' => time()]);
$DB->delete_records('customcert_elements', ['pageid' => $page->id]);
$fs->delete_area_files($ctx->id, 'mod_customcert', 'image', 0);
$bg = $fs->create_file_from_pathname(['contextid' => $ctx->id, 'component' => 'mod_customcert', 'filearea' => 'image', 'itemid' => 0,
    'filepath' => '/', 'filename' => 'nen-chung-nhan-module0.png'], $PROJECT . '/06_TaiNguyenChung/ChungNhan/Chung_ChungNhan_Module0_Nen_v1.png');
// Phông Be Vietnam Pro cho PDF (cài bằng install_pdf_fonts.php); chưa cài thì dùng FreeSans có sẵn.
$hasbvp = file_exists($CFG->dataroot . '/fonts/bevietnampro.php');
$fontname = $hasbvp ? 'bevietnamproextrab' : 'freesansb';
$fontbody = $hasbvp ? 'bevietnampro' : 'freesans';
$els = [
    ['bgimage', 'Nền chứng nhận', ['contextid' => $ctx->id, 'filearea' => 'image', 'itemid' => 0, 'filepath' => '/',
        'filename' => $bg->get_filename()], 0, 0, 0, 'L'],
    ['studentname', 'Họ tên', ['font' => $fontname, 'fontsize' => 30, 'colour' => '#14132E', 'width' => 175], 26, 86, 0, 'L'],
    ['date', 'Ngày cấp', ['dateitem' => '-1', 'dateformat' => 'strftimedate', 'font' => $fontbody, 'fontsize' => 10,
        'colour' => '#14132E', 'width' => 50], 207, 167.5, 0, 'L'],
    ['code', 'Mã chứng nhận', ['display' => 1, 'font' => $fontbody, 'fontsize' => 10, 'colour' => '#14132E', 'width' => 50], 207, 174.5, 0, 'L'],
    ['qrcode', 'Mã QR kiểm tra', ['width' => 22, 'height' => 22], 258, 160, 0, 'L'],
];
foreach ($els as $seq => [$type, $name, $data, $x, $y, $ref, $align]) {
    $DB->insert_record('customcert_elements', (object) ['pageid' => $page->id, 'element' => $type, 'name' => $name,
        'data' => json_encode($data, JSON_UNESCAPED_UNICODE), 'posx' => $x, 'posy' => $y, 'refpoint' => $ref, 'alignment' => $align,
        'sequence' => $seq + 1, 'timecreated' => time(), 'timemodified' => time()]);
}
} // Hết phần chứng nhận.
order_section(1, array_filter([cm('L0.1'), cm('L0.2'), (int) $game->id, $cert ? (int) $cert->id : 0]));
$DB->set_field('course_sections', 'summary', '<div class="edtech-doc edtech-doc--compact"><p>Hai bài nền tảng: <b>0.1 Thao tác nền</b> và '
    . '<b>0.2 Bốn nguyên tắc nhìn</b>. Xong cả hai bài nhận <b>huy hiệu vàng Module 0</b> và <b>chứng nhận Module 0 (bản demo)</b>.</p></div>',
    ['id' => $m0->id]);

// =====================================================================================================================
say('6. Module 1–3 và thử thách: hiện tên bài, khoá đến ' . LOCKDATE);
$lessons = [ // subsection cm => [assign cm của bài, điều kiện trước]
    cm('L1.1') => cm('A1.1'), cm('L1.2') => cm('A1.2'), cm('L1.3') => cm('A1.3'), cm('L1.4') => cm('A1.4'), cm('L2.1') => cm('A2.1'), cm('L2.2') => cm('A2.2'), cm('L3.1') => cm('A3.1'), cm('L3.2') => cm('A3.2'),
];
$prevassign = null;
foreach ($lessons as $sub => $assign) {
    if ($prevassign === null) {
        // Bài 1.1: tự kiểm tra từ 70 điểm hoặc xong Module 0.
        $tkdvgrade = grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => 'scorm', 'iteminstance' => cmrec(cm('TKDV'))->instance, 'courseid' => COURSEID]);
        $prev = ['op' => '|', 'c' => [['type' => 'grade', 'id' => (int) $tkdvgrade->id, 'min' => 70],
            ['type' => 'completion', 'cm' => cm('A0.2'), 'e' => 1]]];
    } else {
        $prev = ['op' => '&', 'c' => [['type' => 'completion', 'cm' => $prevassign, 'e' => 1]]];
    }
    set_avail($sub, avail_locked($prev));
    $prevassign = $assign;
}
set_avail(cm('GAME'), avail_locked(['op' => '&', 'c' => [['type' => 'completion', 'cm' => cm('A3.2'), 'e' => 1]]]));
foreach ([cm('V4'), cm('CLFINAL'), cm('FINAL'), cm('SURVEY_OUT'), cm('CERT_FINAL'), cm('CERT_EXCELLENT')] as $fcm) {
    set_avail($fcm, avail_locked(['op' => '&', 'c' => [['type' => 'completion', 'cm' => cm('A3.2'), 'e' => 1]]]));
}
foreach ([2, 3, 4, 5] as $num) {
    $sec = $DB->get_record('course_sections', ['course' => COURSEID, 'section' => $num]);
    $summary = (string) $sec->summary;
    if (strpos($summary, 'edtech-soon') === false) {
        $summary = $C['soon_prefix'] . $summary;
    }
    $DB->update_record('course_sections', (object) ['id' => $sec->id, 'availability' => null, 'summary' => $summary, 'timemodified' => time()]);
}
// Bài 1.1 trở đi: thứ tự trong bài (video/đọc → kiểm tra → phiếu → nộp) sẵn sàng cho lúc mở khoá.
foreach ([[cm('P1.1'), cm('Q1.1'), cm('CL1.1'), cm('A1.1')], [cm('P1.2'), cm('Q1.2'), cm('CL1.2'), cm('A1.2')], [cm('P1.3'), cm('Q1.3'), cm('CL1.3'), cm('A1.3')], [cm('P1.4'), cm('Q1.4'), cm('CL1.4'), cm('A1.4')], [cm('P2.1'), cm('Q2.1'), cm('CL2.1'), cm('A2.1')],
          [cm('P2.2'), cm('Q2.2'), cm('CL2.2'), cm('A2.2')], [cm('P3.1'), cm('Q3.1'), cm('CL3.1'), cm('A3.1')], [cm('P3.2'), cm('Q3.2'), cm('CL3.2'), cm('A3.2')]] as [$pg, $qz, $cl, $as]) {
    set_completion($pg, ['completionview' => 1]);
    $quizid = cmrec($qz)->instance;
    $DB->set_field('quiz', 'attempts', 0, ['id' => $quizid]);
    $gi = grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => 'quiz', 'iteminstance' => $quizid, 'courseid' => COURSEID]);
    if ($gi && (float) $gi->gradepass === 0.0) {
        $gi->gradepass = 6.5;
        $gi->update();
    }
    set_completion($qz, ['completiongradeitemnumber' => 0, 'completionpassgrade' => 1, 'completionview' => 0]);
    $DB->set_field('assign', 'completionsubmit', 1, ['id' => cmrec($as)->instance]);
    set_completion($as, ['completionview' => 0]);
    set_avail($qz, avail_after([$pg]));
    set_avail($cl, avail_after([$qz]));
    set_avail($as, avail_after([$cl]));
}

// =====================================================================================================================
say('7. Huy hiệu: sao bạc mỗi bài, vàng mỗi module');
$badgedir = $PROJECT . '/06_TaiNguyenChung/HuyHieu/';

/** Tạo hoặc cập nhật một huy hiệu khoá học theo điều kiện hoàn thành hoạt động. */
function edtech_badge(?int $id, string $name, string $desc, string $image, array $cmids): int {
    global $DB, $admin, $CFG;
    $now = time();
    if (!$id) {
        $id = $DB->get_field('badge', 'id', ['courseid' => COURSEID, 'name' => $name]) ?: null;
    }
    if (!$id) {
        $id = $DB->insert_record('badge', (object) [
            'name' => $name, 'description' => $desc, 'timecreated' => $now, 'timemodified' => $now,
            'usercreated' => $admin->id, 'usermodified' => $admin->id, 'issuername' => 'CLB EdTech Bách Khoa',
            'issuerurl' => $CFG->wwwroot, 'issuercontact' => '', 'expiredate' => null, 'expireperiod' => null,
            'type' => BADGE_TYPE_COURSE, 'courseid' => COURSEID,
            'messagesubject' => 'Chúc mừng! Bạn nhận huy hiệu ' . $name,
            'message' => 'Chúc mừng %username%! Bạn vừa nhận huy hiệu "%badgename%" của khoá Canva. Xem ở trang cá nhân: %badgelink%',
            'attachment' => 1, 'notification' => 0, 'status' => BADGE_STATUS_INACTIVE, 'version' => '1', 'language' => 'vi', 'imagecaption' => '',
        ]);
    }
    $badge = new badge($id);
    if ($badge->status == BADGE_STATUS_ACTIVE_LOCKED || $badge->status == BADGE_STATUS_INACTIVE_LOCKED) {
        return $id; // Đã có người nhận: giữ nguyên điều kiện.
    }
    $DB->update_record('badge', (object) ['id' => $id, 'name' => $name, 'description' => $desc, 'status' => BADGE_STATUS_INACTIVE,
        'timemodified' => $now]);
    $badge = new badge($id);
    badges_process_badge_image($badge, $image);
    foreach ($DB->get_records('badge_criteria', ['badgeid' => $id]) as $crit) {
        $DB->delete_records('badge_criteria_param', ['critid' => $crit->id]);
        $DB->delete_records('badge_criteria', ['id' => $crit->id]);
    }
    award_criteria::build(['criteriatype' => BADGE_CRITERIA_TYPE_OVERALL, 'badgeid' => $id])->save(['agg' => BADGE_CRITERIA_AGGREGATION_ALL]);
    $params = ['agg' => BADGE_CRITERIA_AGGREGATION_ALL];
    foreach ($cmids as $cmid) {
        $params['module_' . $cmid] = $cmid;
    }
    award_criteria::build(['criteriatype' => BADGE_CRITERIA_TYPE_ACTIVITY, 'badgeid' => $id])->save($params);
    $badge = new badge($id);
    $badge->set_status(BADGE_STATUS_ACTIVE);
    return $id;
}

// Hoạt động "lõi" của mỗi bài (có điều kiện hoàn thành).
$l01 = [$iv['01'], cm('P0.1'), cm('Q0.1'), cm('CL0.1'), cm('A0.1')];
$l02 = [$iv['02'], cm('P0.2'), cm('LAB'), cm('Q0.2'), cm('CL0.2'), cm('A0.2')];
$silver = [
    '0.1' => ['Thao tác nền', $l01], '0.2' => ['Bốn nguyên tắc nhìn', $l02],
    '1.1' => ['Poster tuyển thành viên', [cm('P1.1'), cm('Q1.1'), cm('CL1.1'), cm('A1.1')]], '1.2' => ['Poster sự kiện', [cm('P1.2'), cm('Q1.2'), cm('CL1.2'), cm('A1.2')]],
    '1.3' => ['Chữ làm điểm nhấn', [cm('P1.3'), cm('Q1.3'), cm('CL1.3'), cm('A1.3')]], '1.4' => ['Xuất file và đổi cỡ', [cm('P1.4'), cm('Q1.4'), cm('CL1.4'), cm('A1.4')]],
    '2.1' => ['Bộ 8 slide', [cm('P2.1'), cm('Q2.1'), cm('CL2.1'), cm('A2.1')]], '2.2' => ['Slide số liệu và quy trình', [cm('P2.2'), cm('Q2.2'), cm('CL2.2'), cm('A2.2')]],
    '3.1' => ['CV một trang', [cm('P3.1'), cm('Q3.1'), cm('CL3.1'), cm('A3.1')]], '3.2' => ['Infographic', [cm('P3.2'), cm('Q3.2'), cm('CL3.2'), cm('A3.2')]],
];
$badgeids = [];
foreach ($silver as $code => [$title, $cmids]) {
    $badgeids['bac-' . $code] = edtech_badge(null, "Sao bạc · Bài $code: $title", "Hoàn thành bài $code ($title): video, kiểm tra nhanh, phiếu hướng dẫn và nộp sản phẩm.",
        $badgedir . "bac-$code.png", $cmids);
}
$gold = [
    19 => ['0', 'Con mắt thiết kế', array_merge($l01, $l02)],
    20 => ['1', 'Poster Maker', [cm('P1.1'), cm('Q1.1'), cm('CL1.1'), cm('A1.1'), cm('P1.2'), cm('Q1.2'), cm('CL1.2'), cm('A1.2'), cm('P1.3'), cm('Q1.3'), cm('CL1.3'), cm('A1.3'), cm('P1.4'), cm('Q1.4'), cm('CL1.4'), cm('A1.4')]],
    21 => ['2', 'Slide gọn mắt', [cm('P2.1'), cm('Q2.1'), cm('CL2.1'), cm('A2.1'), cm('P2.2'), cm('Q2.2'), cm('CL2.2'), cm('A2.2')]],
    22 => ['3', 'Kể chuyện bằng số liệu', [cm('P3.1'), cm('Q3.1'), cm('CL3.1'), cm('A3.1'), cm('P3.2'), cm('Q3.2'), cm('CL3.2'), cm('A3.2'), cm('GAME')]],
];
foreach ($gold as $oldid => [$num, $title, $cmids]) {
    $badgeids['vang-M' . $num] = edtech_badge($DB->record_exists('badge', ['id' => $oldid, 'courseid' => COURSEID]) ? $oldid : null,
        "Huy hiệu vàng · Module $num: $title", "Hoàn thành toàn bộ Module $num.", $badgedir . "vang-M$num.png", $cmids);
}

// Ảnh huy hiệu trong trang hướng dẫn tính năng.
$bimg = fn($key) => moodle_url::make_pluginfile_url($ctx->id, 'badges', 'badgeimage', $badgeids[$key], '/', 'f1', false)->out_as_local_url(false);
$practice = '/local/edtech/pix/badge-practice.png';
$featurescontent = str_replace(['/pluginfile.php/BADGE_SILVER', '/pluginfile.php/BADGE_GOLD', '/pluginfile.php/BADGE_PRACTICE'],
    [$bimg('bac-0.1'), $bimg('vang-M0'), $practice], $C['features']);
$DB->set_field('page', 'content', $featurescontent, ['id' => $features->instance]);

// =====================================================================================================================
say('8. Khối cột phải');
$page = new moodle_page();
$page->set_course($course);
$page->set_pagetype('course-view-topics');
$page->blocks->add_regions(['side-pre'], false);
foreach (['activity_results', 'completionstatus', 'badges'] as $old) {
    foreach ($DB->get_records('block_instances', ['blockname' => $old, 'parentcontextid' => $ctx->id]) as $bi) {
        blocks_delete_instance($bi);
    }
}
if (!$DB->record_exists('block_instances', ['blockname' => 'edtech', 'parentcontextid' => $ctx->id])) {
    $page->blocks->add_block('edtech', 'side-pre', -10, true, '*');
}
$DB->set_field('block_instances', 'defaultweight', -10, ['blockname' => 'edtech', 'parentcontextid' => $ctx->id]);
foreach (['xp' => 1, 'completion_progress' => 2] as $bn => $w) {
    $DB->set_field('block_instances', 'defaultweight', $w, ['blockname' => $bn, 'parentcontextid' => $ctx->id]);
}

// Mở sẵn hai cột cho học viên đang có.
foreach (get_enrolled_users($ctx, 'moodle/course:isincompletionreports', 0, 'u.id') as $u) {
    foreach (['drawer-open-block', 'drawer-open-index'] as $pref) {
        if (get_user_preferences($pref, null, $u->id) === null) {
            set_user_preference($pref, 1, $u->id);
        }
    }
}

// =====================================================================================================================
say('9. Làm mới bộ nhớ đệm');
rebuild_course_cache(COURSEID, true);
try { \cache_helper::purge_by_event('changesincompletion'); } catch (\Throwable $e) { /* không có sự kiện này */ }
purge_caches(['theme' => true, 'lang' => false, 'js' => true, 'template' => true, 'other' => true]);
say('Xong. Mở khoá học: ' . $CFG->wwwroot . '/course/view.php?id=' . COURSEID);
