<?php
// Sao lưu: bấm một nút tạo bản sao khoá học, tải về các bản đã tạo. Khôi phục mở trang khôi phục của Moodle.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
require_once($CFG->dirroot . '/backup/util/includes/backup_includes.php');
require_once($CFG->dirroot . '/backup/util/includes/restore_includes.php');
[$course, $context] = edt_manage_setup('/local/edtech/backups.php', 'Sao lưu và khôi phục');
require_capability('moodle/backup:backupcourse', $context);

$restoredmsg = '';
if (data_submitted() && confirm_sesskey() && optional_param('do', 'backup', PARAM_ALPHA) === 'restore') {
    // Khôi phục thành MỘT KHOÁ MỚI, không ghi đè khoá đang dùng.
    require_capability('moodle/restore:restorecourse', context_coursecat::instance($course->category));
    core_php_time_limit::raise(600);
    $fid = optional_param('fid', 0, PARAM_INT);
    $src = null;
    if ($fid && ($sf = get_file_storage()->get_file_by_id($fid)) && (int) $sf->get_contextid() === (int) $context->id) {
        $src = $sf;
    } else if (!empty($_FILES['mbz']['tmp_name']) && is_uploaded_file($_FILES['mbz']['tmp_name'])) {
        $src = $_FILES['mbz']['tmp_name'];
    }
    if ($src) {
        try {
            $backupid = restore_controller::get_tempdir_name($course->id, $USER->id);
            $path = make_backup_temp_directory($backupid);
            if (!get_file_packer('application/vnd.moodle.backup')->extract_to_pathname($src, $path)) {
                throw new moodle_exception('invalidarguments');
            }
            $info = backup_general_helper::get_backup_information($backupid);
            [$fullname, $shortname] = restore_dbops::calculate_course_names(0, $info->original_course_fullname, $info->original_course_shortname);
            $newid = restore_dbops::create_new_course($fullname, $shortname, $course->category);
            $rc = new restore_controller($backupid, $newid, backup::INTERACTIVE_NO, backup::MODE_GENERAL, $USER->id, backup::TARGET_NEW_COURSE);
            $rc->execute_precheck();
            $rc->execute_plan();
            $rc->destroy();
            redirect($PAGE->url, 'Đã khôi phục thành khoá mới: ' . $fullname . ' (' . $shortname . ').', null, \core\output\notification::NOTIFY_SUCCESS);
        } catch (moodle_exception $e) {
            throw $e;
        } catch (Throwable $e) {
            $restoredmsg = 'Không khôi phục được: ' . $e->getMessage();
        }
    } else {
        $restoredmsg = 'Chưa chọn file sao lưu.';
    }
} else if (data_submitted() && confirm_sesskey()) {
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
<?php if ($restoredmsg !== '') : ?><p class="mg__chip bad" style="padding:8px 14px"><?php echo s($restoredmsg); ?></p><?php endif; ?>
<form method="post" class="mg__card"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="backup">
<strong>Tạo bản sao lưu mới</strong>
<p><label><input type="checkbox" name="withusers" value="1"> Kèm học viên, điểm và tiến độ</label></p>
<button class="mg__b pri">Tạo bản sao lưu ngay</button> <small>Có thể mất vài chục giây.</small></form>
<div class="mg__card"><strong>Các bản đã tạo</strong>
<?php if (!$files) : ?><p class="mg__empty">Chưa có bản nào.</p><?php else : ?>
<table class="mg__t"><tr><th>Tên file</th><th>Dung lượng</th><th>Ngày tạo</th><th></th></tr>
<?php foreach ($files as $f) : ?>
<tr><td><?php echo s($f->get_filename()); ?></td><td><?php echo display_size($f->get_filesize()); ?></td><td><?php echo userdate($f->get_timecreated(), '%d/%m/%Y %H:%M'); ?></td>
<td><form method="post" style="display:inline" onsubmit="return confirm('Khôi phục thành một khoá MỚI (khoá hiện tại không bị đổi). Tiếp tục?')"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="restore"><input type="hidden" name="fid" value="<?php echo (int) $f->get_id(); ?>"><button class="mg__b">Khôi phục thành khoá mới</button></form> <a class="mg__b pri" href="<?php echo s(moodle_url::make_pluginfile_url($f->get_contextid(), 'backup', 'course', null, '/', $f->get_filename(), true)->out(false)); ?>">Tải về</a></td></tr>
<?php endforeach; ?></table><?php endif; ?></div>
<form method="post" enctype="multipart/form-data" class="mg__card" onsubmit="return confirm('Khôi phục thành một khoá MỚI (khoá hiện tại không bị đổi). Tiếp tục?')"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="restore">
<strong>Khôi phục từ file trên máy</strong><p class="mg__lead">Chọn file .mbz đã tải về trước đó. Khoá được khôi phục thành một khoá mới, khoá hiện tại giữ nguyên.</p>
<input type="file" name="mbz" accept=".mbz" required> <button class="mg__b pri">Khôi phục thành khoá mới</button></form>
<p><a class="mg__b" href="<?php echo s((new moodle_url('/backup/restorefile.php', ['contextid' => $context->id]))->out(false)); ?>">Mở trang khôi phục đầy đủ của Moodle (ghi đè, chọn từng phần)</a></p></div>
<?php
echo $OUTPUT->footer();
