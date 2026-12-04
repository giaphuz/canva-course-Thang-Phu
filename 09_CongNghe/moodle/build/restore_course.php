<?php
// Khôi phục khoá Canva từ file .mbz vào Moodle trên máy này, rồi nạp cài đặt site (import_site_settings.php).
//
//   php 09_CongNghe/moodle/build/restore_course.php [--file=khoa-hoc/khoa-canva-YYYY-MM-DD.mbz] [--replace] [--category=1]
//
//   --file      File .mbz. Mặc định: file khoa-canva-*.mbz mới nhất (không kèm người dùng) trong 09_CongNghe/moodle/khoa-hoc/.
//   --replace   Đã có khoá cùng shortname thì XOÁ nội dung khoá đó rồi khôi phục đè (tiến độ học viên trên máy này sẽ mất).
//               Không có --replace mà khoá đã tồn tại thì dừng, không đụng gì.
//   --category  Id danh mục để đặt khoá mới (mặc định: danh mục đầu tiên).
//   --skip-settings  Không chạy import_site_settings.php.
//   --shortname Đặt shortname khác (vd để thử khôi phục một bản sao bên cạnh khoá thật).

define('CLI_SCRIPT', true);
$moodledir = getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle';
require($moodledir . '/config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');

[$opt] = cli_get_params(['file' => '', 'shortname' => '', 'replace' => false, 'category' => 0, 'skip-settings' => false, 'help' => false],
    ['h' => 'help']);
if ($opt['help']) {
    echo "Xem chú thích đầu file restore_course.php\n";
    exit(0);
}

$file = $opt['file'];
if ($file === '') {
    $list = array_filter(glob(dirname(__DIR__) . '/khoa-hoc/khoa-canva-*.mbz') ?: [], fn($f) => !str_ends_with($f, '-users.mbz'));
    sort($list);
    $file = end($list) ?: '';
}
if ($file === '' || !is_readable($file)) {
    cli_error('Không thấy file .mbz. Kéo repo mới nhất về (git pull) hoặc chỉ rõ --file=...');
}
$settings = json_decode((string) file_get_contents(__DIR__ . '/site_settings.json'), true);
$shortname = $opt['shortname'] ?: ($settings['course'] ?? 'CANVA-EDTECH-01');

// Plugin mà khoá dùng phải có sẵn, không thì Moodle bỏ hoạt động đó khi khôi phục.
$need = ['mod_interactivevideo', 'mod_customcert', 'local_edtech', 'block_edtech'];
$missing = array_filter($need, fn($c) => core_component::get_component_directory($c) === null || get_config($c, 'version') === false);
if ($missing) {
    cli_error('Thiếu plugin: ' . implode(', ', $missing) . '. Cài theo 09_CongNghe/moodle/PLUGINS.md rồi chạy lại.');
}
foreach (['theme_boost_union', 'block_xp', 'block_completion_progress', 'mod_checklist'] as $c) {
    if (core_component::get_component_directory($c) === null) {
        cli_problem("Cảnh báo: chưa cài $c. Phần dùng plugin này sẽ bị bỏ qua (xem PLUGINS.md).");
    }
}

$admin = get_admin();
\core\session\manager::set_user($admin);
$existing = $DB->get_record('course', ['shortname' => $shortname]);
if ($existing && !$opt['replace']) {
    cli_error("Đã có khoá '$shortname' (id $existing->id). Thêm --replace để xoá nội dung khoá đó và khôi phục đè.");
}

// Giải nén vào thư mục tạm của bộ khôi phục.
$folder = 'edtech_' . time();
$path = make_backup_temp_directory($folder);
if (!get_file_packer('application/vnd.moodle.backup')->extract_to_pathname($file, $path)) {
    cli_error('Không giải nén được ' . $file);
}
echo '• Giải nén ' . basename($file) . "\n";

if ($existing) {
    $courseid = (int) $existing->id;
    $target = backup::TARGET_EXISTING_DELETING;
    restore_dbops::delete_course_content($courseid, ['keep_roles_and_enrolments' => 1, 'keep_groups_and_groupings' => 0]);
    echo "• Đã xoá nội dung cũ của khoá id $courseid (giữ ghi danh)\n";
} else {
    $categoryid = (int) $opt['category'] ?: (int) $DB->get_field_sql('SELECT MIN(id) FROM {course_categories}');
    $courseid = (int) restore_dbops::create_new_course('Khoá Canva (đang khôi phục)', $shortname . '_tmp', $categoryid);
    $target = backup::TARGET_NEW_COURSE;
}

$rc = new restore_controller($folder, $courseid, backup::INTERACTIVE_NO, backup::MODE_GENERAL, $admin->id, $target);
$plan = $rc->get_plan();
foreach (['users' => 0, 'role_assignments' => 0, 'comments' => 0, 'userscompletion' => 0, 'logs' => 0, 'grade_histories' => 0,
        'course_shortname' => $shortname, 'overwrite_conf' => 1, 'keep_roles_and_enrolments' => 1] as $name => $value) {
    if ($plan->setting_exists($name)) {
        $setting = $plan->get_setting($name);
        if ($setting->get_status() == backup_setting::NOT_LOCKED) {
            $setting->set_value($value);
        }
    }
}
if (!$rc->execute_precheck()) {
    $res = $rc->get_precheck_results();
    if (!empty($res['errors'])) {
        $rc->destroy();
        cli_error("Kiểm tra trước khi khôi phục báo lỗi:\n" . implode("\n", $res['errors']));
    }
    foreach ($res['warnings'] ?? [] as $w) {
        cli_problem('Cảnh báo: ' . $w);
    }
}
$rc->execute_plan();
$rc->destroy();
fulldelete($path);
$DB->set_field('course', 'shortname', $shortname, ['id' => $courseid]);
rebuild_course_cache($courseid, true);
echo "• Đã khôi phục khoá $shortname vào id $courseid\n";

if (!$opt['skip-settings']) {
    echo "• Nạp cài đặt site\n";
    passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/import_site_settings.php'), $code);
    if ($code !== 0) {
        cli_problem('import_site_settings.php báo lỗi, xem ở trên.');
    }
}
echo "Xong: {$CFG->wwwroot}/course/view.php?id=$courseid\n";
