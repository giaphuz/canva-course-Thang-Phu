<?php
// Sao lưu: bấm một nút tạo bản sao khoá học, tải về các bản đã tạo. Khôi phục mở trang khôi phục của Moodle.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
[$course, $context] = edt_manage_setup('/local/edtech/backups.php', 'Sao lưu và khôi phục');
require_capability('moodle/backup:backupcourse', $context);

if (data_submitted() && confirm_sesskey()) {
    $withusers = optional_param('withusers', 0, PARAM_BOOL);
    core_php_time_limit::raise(300);
    $bc = new backup_controller(backup::TYPE_1COURSE, $course->id, backup::FORMAT_MOODLE, backup::INTERACTIVE_NO, backup::MODE_GENERAL, $USER->id);
    $plan = $bc->get_plan();
    foreach (['users', 'role_assignments', 'userscompletion', 'comments'] as $n) {
        if ($plan->setting_exists($n) && $plan->get_setting($n)->get_status() == backup_setting::NOT_LOCKED) {
            $plan->get_setting($n)->set_value($withusers);
        }
    }
    $bc->execute_plan();
    $res = $bc->get_results();
    if (!empty($res['backup_destination'])) {
        $fs = get_file_storage();
        $res['backup_destination']->copy_content_to($CFG->tempdir . '/edt_tmp.mbz');
        $fs->create_file_from_pathname(['contextid' => $context->id, 'component' => 'backup', 'filearea' => 'course', 'itemid' => 0,
            'filepath' => '/', 'filename' => 'sao-luu-' . $course->shortname . '-' . date('Y-m-d-His') . ($withusers ? '-co-hoc-vien' : '') . '.mbz',
            'userid' => $USER->id], $CFG->tempdir . '/edt_tmp.mbz');
        @unlink($CFG->tempdir . '/edt_tmp.mbz');
    }
    $bc->destroy();
    redirect($PAGE->url, 'Đã tạo bản sao lưu.', null, \core\output\notification::NOTIFY_SUCCESS);
}
$files = get_file_storage()->get_area_files($context->id, 'backup', 'course', false, 'timecreated DESC', false);
echo $OUTPUT->header();
echo edt_manage_head('Sao lưu và khôi phục', 'Bản sao lưu gồm toàn bộ bài học, video, quiz và cài đặt của khoá.');
?>
<form method="post" class="mg__card"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
<strong>Tạo bản sao lưu mới</strong>
<p><label><input type="checkbox" name="withusers" value="1"> Kèm học viên, điểm và tiến độ</label></p>
<button class="mg__b pri">Tạo bản sao lưu ngay</button> <small>Có thể mất vài chục giây.</small></form>
<div class="mg__card"><strong>Các bản đã tạo</strong>
<?php if (!$files) : ?><p class="mg__empty">Chưa có bản nào.</p><?php else : ?>
<table class="mg__t"><tr><th>Tên file</th><th>Dung lượng</th><th>Ngày tạo</th><th></th></tr>
<?php foreach ($files as $f) : ?>
<tr><td><?php echo s($f->get_filename()); ?></td><td><?php echo display_size($f->get_filesize()); ?></td><td><?php echo userdate($f->get_timecreated(), '%d/%m/%Y %H:%M'); ?></td>
<td><a class="mg__b pri" href="<?php echo s(moodle_url::make_pluginfile_url($f->get_contextid(), 'backup', 'course', null, '/', $f->get_filename(), true)->out(false)); ?>">Tải về</a></td></tr>
<?php endforeach; ?></table><?php endif; ?></div>
<p><a class="mg__b" href="<?php echo s((new moodle_url('/backup/restorefile.php', ['contextid' => $context->id]))->out(false)); ?>">Khôi phục từ file .mbz</a></p></div>
<?php
echo $OUTPUT->footer();
