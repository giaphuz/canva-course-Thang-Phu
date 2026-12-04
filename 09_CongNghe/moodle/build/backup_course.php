<?php
// Xuất khoá Canva ra file .mbz bằng bộ sao lưu chính thức của Moodle, mặc định KHÔNG kèm người dùng.
//
//   php 09_CongNghe/moodle/build/backup_course.php [--shortname=CANVA-EDTECH-01] [--dest=09_CongNghe/moodle/khoa-hoc] [--with-users]
//
// Kết quả: <dest>/khoa-canva-YYYY-MM-DD.mbz (thêm --with-users thì là khoa-canva-YYYY-MM-DD-users.mbz).

define('CLI_SCRIPT', true);
$moodledir = getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle';
require($moodledir . '/config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');

[$opt] = cli_get_params(['shortname' => 'CANVA-EDTECH-01', 'dest' => dirname(__DIR__) . '/khoa-hoc', 'with-users' => false, 'help' => false],
    ['h' => 'help']);
if ($opt['help']) {
    echo "Tuỳ chọn: --shortname=... --dest=... --with-users\n";
    exit(0);
}

$course = $DB->get_record('course', ['shortname' => $opt['shortname']], '*', MUST_EXIST);
$admin = get_admin();
$withusers = !empty($opt['with-users']);

$bc = new backup_controller(backup::TYPE_1COURSE, $course->id, backup::FORMAT_MOODLE, backup::INTERACTIVE_NO,
    backup::MODE_GENERAL, $admin->id);
$plan = $bc->get_plan();
// Bản không kèm người dùng: chỉ cấu trúc khoá, hoạt động, tệp, ngân hàng câu hỏi, huy hiệu, nhóm (lộ trình), bộ lọc.
$settings = [
    'users' => $withusers, 'anonymize' => false, 'role_assignments' => $withusers, 'activities' => true, 'blocks' => true,
    'files' => true, 'filters' => true, 'comments' => $withusers, 'badges' => true, 'calendarevents' => true,
    'userscompletion' => $withusers, 'logs' => false, 'grade_histories' => false, 'questionbank' => true,
    'groups' => true, 'contentbankcontent' => true, 'competencies' => true, 'customfield' => true, 'xapistate' => false, 'legacyfiles' => true,
];
foreach ($settings as $name => $value) {
    if ($plan->setting_exists($name)) {
        $setting = $plan->get_setting($name);
        if ($setting->get_status() == backup_setting::NOT_LOCKED) {
            $setting->set_value($value);
        } else if ($setting->get_value() != $value) {
            cli_problem("Cảnh báo: không đổi được '$name' (đang khoá ở " . var_export($setting->get_value(), true) . ").");
        }
    }
}
$bc->execute_plan();
$result = $bc->get_results();
$file = $result['backup_destination'] ?? null;
if (!$file) {
    $bc->destroy();
    cli_error('Không tạo được file sao lưu.');
}
if (!is_dir($opt['dest'])) {
    mkdir($opt['dest'], 0777, true);
}
$out = rtrim($opt['dest'], '/\\') . '/khoa-canva-' . date('Y-m-d') . ($withusers ? '-users' : '') . '.mbz';
$file->copy_content_to($out);
$file->delete();
$bc->destroy();
printf("Đã xuất khoá %s (id %d) %s người dùng: %s (%.1f MB)\n", $course->shortname, $course->id,
    $withusers ? 'CÓ kèm' : 'KHÔNG kèm', $out, filesize($out) / 1048576);
