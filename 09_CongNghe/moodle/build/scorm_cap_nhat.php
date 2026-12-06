<?php
// Đóng gói lại các gói SCORM tự làm (thư mục 09_CongNghe/moodle/scorm/<tên>) và thay vào khoá, giữ nguyên
// hoạt động, điểm và lượt làm cũ của học viên.
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe/moodle/build/scorm_cap_nhat.php            (cả 3 gói)
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe/moodle/build/scorm_cap_nhat.php phong_lab_0.2

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->dirroot . '/mod/scorm/locallib.php');

// Thư mục nguồn => tên tệp gói đang dùng trong hoạt động SCORM.
$PACKAGES = [
    'tu_kiem_tra_dau_vao' => 'scorm_tkdv.zip',
    'phong_lab_0.2' => 'scorm_lab.zip',
    'game_tham_tu' => 'scorm_game.zip',
];
$only = $argv[1] ?? '';
\core\session\manager::set_user(get_admin());
$courseid = (int) $DB->get_field('course', 'id', ['shortname' => 'CANVA-EDTECH-01'], MUST_EXIST);
$fs = get_file_storage();

foreach ($PACKAGES as $dir => $zipname) {
    if ($only !== '' && $only !== $dir) {
        continue;
    }
    $src = realpath(__DIR__ . '/../scorm/' . $dir);
    $scorm = $DB->get_record('scorm', ['course' => $courseid, 'reference' => $zipname], '*', MUST_EXIST);
    $cm = get_coursemodule_from_instance('scorm', $scorm->id, $courseid, false, MUST_EXIST);
    $ctx = context_module::instance($cm->id);

    $tmp = make_request_directory() . '/' . $zipname;
    $zip = new ZipArchive();
    $zip->open($tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    foreach (scandir($src) as $f) {
        if (is_file("$src/$f")) {
            $zip->addFile("$src/$f", $f);
        }
    }
    $zip->close();

    $fs->delete_area_files($ctx->id, 'mod_scorm', 'package');
    $fs->create_file_from_pathname(['contextid' => $ctx->id, 'component' => 'mod_scorm', 'filearea' => 'package',
        'itemid' => 0, 'filepath' => '/', 'filename' => $zipname], $tmp);
    $scorm->cmid = $cm->id;
    scorm_parse($scorm, true);
    $DB->set_field('scorm', 'revision', $scorm->revision + 1, ['id' => $scorm->id]);
    mtrace("Đã thay gói: {$scorm->name} ($dir)");
}
rebuild_course_cache($courseid, true);
