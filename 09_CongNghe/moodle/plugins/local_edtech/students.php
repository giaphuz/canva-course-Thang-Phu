<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Học viên, tiến độ và điểm trong một trang: thay cho danh sách thành viên, báo cáo tiến độ và bảng điểm của Moodle.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->libdir . '/gradelib.php');

use local_edtech\local\util;

require_login();
$course = get_course(util::courseid());
$context = context_course::instance($course->id);
require_capability('moodle/course:update', $context);

$tab = optional_param('tab', 'list', PARAM_ALPHA);
$PAGE->set_url(new moodle_url('/local/edtech/students.php', ['tab' => $tab]));
$PAGE->set_context($context);
$PAGE->set_course($course);
$PAGE->set_pagelayout('incourse');
$PAGE->set_title('Học viên · ' . format_string($course->shortname));
$PAGE->set_heading('Học viên');
$PAGE->requires->css(new moodle_url('/local/edtech/manage.css', ['v' => filemtime(__DIR__ . '/manage.css')]));

if (data_submitted() && confirm_sesskey() && $tab === 'enrol') {
    require_once($CFG->libdir . '/enrollib.php');
    $do = optional_param('do', '', PARAM_ALPHA);
    $roles = ['student' => $DB->get_field('role', 'id', ['shortname' => 'student']),
        'teacher' => $DB->get_field('role', 'id', ['shortname' => 'editingteacher'])];
    $manual = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'manual'], '*', MUST_EXIST);
    $mp = enrol_get_plugin('manual');
    $msg = '';
    if ($do === 'add') {
        $email = trim(optional_param('email', '', PARAM_RAW_TRIMMED));
        $rk = optional_param('role', 'student', PARAM_ALPHA);
        $target = $DB->get_record_select('user', $DB->sql_like('email', ':e', false) . ' AND deleted = 0 AND suspended = 0', ['e' => $email], '*', IGNORE_MULTIPLE);
        if ($target && isset($roles[$rk])) {
            $mp->enrol_user($manual, $target->id, $roles[$rk]);
            $msg = 'Đã thêm ' . fullname($target) . '.';
        } else {
            $msg = 'Không tìm thấy tài khoản có email này. Người đó cần đăng ký tài khoản trước.';
        }
    } else if ($do === 'role') {
        $uid = required_param('uid', PARAM_INT);
        $rk = required_param('role', PARAM_ALPHA);
        if (isset($roles[$rk]) && $uid !== (int) $USER->id) {
            foreach ($roles as $rid) {
                role_unassign($rid, $uid, $context->id);
            }
            role_assign($roles[$rk], $uid, $context->id);
            $msg = 'Đã đổi vai trò.';
        }
    } else if ($do === 'remove') {
        $uid = required_param('uid', PARAM_INT);
        if ($uid !== (int) $USER->id) {
            foreach ($DB->get_records('enrol', ['courseid' => $course->id]) as $inst) {
                if ($DB->record_exists('user_enrolments', ['enrolid' => $inst->id, 'userid' => $uid]) && ($pl = enrol_get_plugin($inst->enrol))) {
                    $pl->unenrol_user($inst, $uid);
                }
            }
            $msg = 'Đã xoá khỏi khoá học.';
        }
    } else if ($do === 'grade') {
        $itemid = required_param('itemid', PARAM_INT);
        $uid = required_param('uid', PARAM_INT);
        $val = optional_param('val', '', PARAM_RAW_TRIMMED);
        $gi = grade_item::fetch(['id' => $itemid, 'courseid' => $course->id]);
        if ($gi) {
            $gi->update_final_grade($uid, $val === '' ? null : unformat_float($val), 'local_edtech', null, FORMAT_MOODLE);
        }
    }
    redirect(new moodle_url('/local/edtech/students.php', ['tab' => $do === 'grade' ? 'grades' : 'enrol']), $msg);
}
$users = get_enrolled_users($context, 'moodle/course:isincompletionreports', 0,
    'u.id,u.firstname,u.lastname,u.firstnamephonetic,u.lastnamephonetic,u.middlename,u.alternatename,u.email,u.picture,u.imagealt,u.lastaccess',
    'u.lastname, u.firstname');
$info = get_fast_modinfo($course);
$ci = new completion_info($course);
$cms = [];
foreach ($info->get_cms() as $cm) {
    if ($cm->deletioninprogress || in_array($cm->modname, ['subsection', 'label'], true) || !$cm->uservisible) {
        continue;
    }
    $cms[] = $cm;
}
$tracked = array_values(array_filter($cms, fn($c) => $ci->is_enabled($c) != COMPLETION_TRACKING_NONE));
$ago = function (int $t): string {
    if (!$t) {
        return 'Chưa vào học';
    }
    $d = time() - $t;
    return $d < 3600 ? 'Vừa xong' : ($d < 86400 ? floor($d / 3600) . ' giờ trước' : floor($d / 86400) . ' ngày trước');
};
$done = function ($cm, int $uid) use ($ci): bool {
    return in_array($ci->get_data($cm, false, $uid)->completionstate, [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS], true);
};

echo $OUTPUT->header();
$tabs = ['list' => 'Danh sách', 'enrol' => 'Ghi danh', 'progress' => 'Tiến độ', 'grades' => 'Điểm'];
?>
<div class="mg">
    <h2>Học viên <small class="mg__n"><?php echo count($users); ?> người</small></h2>
    <nav class="mg__tabs"><?php foreach ($tabs as $k => $l) : ?><a class="<?php echo $k === $tab ? 'on' : ''; ?>" href="<?php echo s((new moodle_url('/local/edtech/students.php', ['tab' => $k]))->out(false)); ?>"><?php echo s($l); ?></a><?php endforeach; ?></nav>
<?php if (!$users && $tab !== 'enrol') : ?>
    <p class="mg__empty">Chưa có học viên nào. Học viên tự đăng ký ở trang giới thiệu, hoặc bạn thêm ở <a href="<?php echo s((new moodle_url('/user/index.php', ['id' => $course->id]))->out(false)); ?>">Quản lý ghi danh</a>.</p>
<?php elseif ($tab === 'enrol') :
    $everyone = get_enrolled_users($context, '', 0, 'u.id,u.firstname,u.lastname,u.firstnamephonetic,u.lastnamephonetic,u.middlename,u.alternatename,u.email', 'u.lastname, u.firstname');
    $teacherids = array_keys(get_role_users($DB->get_field('role', 'id', ['shortname' => 'editingteacher']), $context, false, 'u.id'));
    $form = fn($do, $extra, $label, $cls = '') => '<form method="post" style="display:inline"><input type="hidden" name="sesskey" value="' . sesskey() . '"><input type="hidden" name="do" value="' . $do . '">' . $extra . '<button class="mg__b ' . $cls . '">' . $label . '</button></form> ';
    ?>
    <form method="post" class="mg__card"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="add">
        <strong>Thêm người vào khoá</strong>
        <p style="margin:8px 0"><input class="mg__q" style="margin:0" type="email" name="email" placeholder="Email đã đăng ký tài khoản" required>
        <select name="role" class="mg__q" style="max-width:160px;margin:0"><option value="student">Học viên</option><option value="teacher">Giáo viên</option></select>
        <button class="mg__b pri">Thêm</button></p></form>
    <table class="mg__t"><tr><th>Người dùng</th><th>Vai trò</th><th></th></tr>
    <?php foreach ($everyone as $u) : $isteacher = in_array($u->id, $teacherids); $me = (int) $u->id === (int) $USER->id; ?>
    <tr><td><strong><?php echo s(fullname($u)); ?></strong><br><small><?php echo s($u->email); ?></small></td>
    <td><span class="mg__chip <?php echo $isteacher ? 'warn' : 'ok'; ?>"><?php echo $isteacher ? 'Giáo viên' : 'Học viên'; ?></span></td>
    <td><?php if (!$me) {
        $hid = '<input type="hidden" name="uid" value="' . $u->id . '">';
        echo $form('role', $hid . '<input type="hidden" name="role" value="' . ($isteacher ? 'student' : 'teacher') . '">', $isteacher ? 'Chuyển thành học viên' : 'Chuyển thành giáo viên');
        echo $form('remove', $hid, 'Xoá khỏi khoá', 'dan');
    } else {
        echo '<small>Tài khoản của bạn</small>';
    } ?></td></tr>
    <?php endforeach; ?></table>
<?php elseif ($tab === 'list') :
    ?>
    <input class="mg__q" type="search" placeholder="Tìm theo tên hoặc email" aria-label="Tìm học viên" oninput="var v=this.value.toLowerCase();document.querySelectorAll('.mg__row').forEach(function(r){r.hidden=r.textContent.toLowerCase().indexOf(v)<0})">
    <div class="mg__list">
    <?php foreach ($users as $u) :
        $n = 0;
        foreach ($tracked as $cm) {
            $n += $done($cm, $u->id) ? 1 : 0;
        }
        $pct = $tracked ? (int) round(100 * $n / count($tracked)) : 0;
        $pic = new user_picture($u);
        $pic->size = 100;
        ?>
        <a class="mg__row" href="<?php echo s((new moodle_url('/user/view.php', ['id' => $u->id, 'course' => $course->id]))->out(false)); ?>">
            <img src="<?php echo s($pic->get_url($PAGE)->out(false)); ?>" alt="" width="44" height="44">
            <span class="mg__who"><strong><?php echo s(fullname($u)); ?></strong><small><?php echo s($u->email); ?></small></span>
            <span class="mg__bar" role="progressbar" aria-valuenow="<?php echo $pct; ?>" aria-valuemin="0" aria-valuemax="100"><i style="width:<?php echo $pct; ?>%"></i></span>
            <span class="mg__pct"><?php echo $pct; ?>%<small><?php echo $n . '/' . count($tracked); ?> hoạt động</small></span>
            <span class="mg__last"><?php echo s($ago((int) $u->lastaccess)); ?></span>
        </a>
    <?php endforeach; ?>
    </div>
    <p class="mg__foot">Thêm, xoá học viên hoặc đổi vai trò: tab <b>Ghi danh</b>.</p>
<?php elseif ($tab === 'progress') : ?>
    <p class="mg__lead">Mỗi ô là một hoạt động. Xanh là đã xong, xám là chưa. Rê chuột vào cột để xem tên.</p>
    <div class="mg__scroll"><table class="mg__mx"><thead><tr><th>Học viên</th>
    <?php foreach ($tracked as $cm) : ?><th title="<?php echo s($cm->name); ?>"><span><?php echo s(core_text::substr($cm->name, 0, 18)); ?></span></th><?php endforeach; ?></tr></thead><tbody>
    <?php foreach ($users as $u) : ?>
    <tr><td><?php echo s(fullname($u)); ?></td>
    <?php foreach ($tracked as $cm) : $d = $done($cm, $u->id); ?><td><i class="mg__dot <?php echo $d ? 'is-on' : ''; ?>" title="<?php echo $d ? 'Đã xong' : 'Chưa xong'; ?>"></i></td><?php endforeach; ?>
    </tr>
    <?php endforeach; ?></tbody></table></div>
<?php else :
    $gradable = [];
    foreach ($cms as $cm) {
        if (in_array($cm->modname, ['quiz', 'assign', 'scorm', 'h5pactivity', 'interactivevideo', 'forum', 'lesson', 'workshop'], true)) {
            $g = grade_get_grades($course->id, 'mod', $cm->modname, $cm->instance, array_keys($users));
            if (!empty($g->items)) {
                $gradable[] = [$cm, $g->items[0]];
            }
        }
    }
    ?>
    <p class="mg__lead">Điểm từng hoạt động có chấm điểm. Gõ điểm vào ô rồi nhấn Enter để sửa, để trống là xoá điểm. Xuất bảng điểm: <a href="<?php echo s((new moodle_url('/grade/report/grader/index.php', ['id' => $course->id]))->out(false)); ?>">Bảng điểm của Moodle</a>.</p>
    <?php if (!$gradable) : ?><p class="mg__empty">Chưa có hoạt động nào có điểm.</p><?php else : ?>
    <div class="mg__scroll"><table class="mg__mx"><thead><tr><th>Học viên</th>
    <?php foreach ($gradable as [$cm, $item]) : ?><th title="<?php echo s($cm->name); ?>"><span><?php echo s(core_text::substr($cm->name, 0, 18)); ?></span></th><?php endforeach; ?></tr></thead><tbody>
    <?php foreach ($users as $u) : ?>
    <tr><td><?php echo s(fullname($u)); ?></td>
    <?php foreach ($gradable as [$cm, $item]) :
        $gr = $item->grades[$u->id]->str_grade ?? '-';
        ?><td class="mg__g"><form method="post" action="<?php echo s((new moodle_url('/local/edtech/students.php', ['tab' => 'enrol']))->out(false)); ?>" class="mg__gf"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="grade"><input type="hidden" name="itemid" value="<?php echo (int) $item->id; ?>"><input type="hidden" name="uid" value="<?php echo $u->id; ?>"><input class="mg__gi" onchange="this.form.submit()" name="val" value="<?php echo $gr === '-' ? '' : s($item->grades[$u->id]->grade ?? ''); ?>" size="4" aria-label="Điểm"></form></td><?php endforeach; ?>
    </tr>
    <?php endforeach; ?></tbody></table></div>
    <?php endif; ?>
<?php endif; ?>
</div>
<?php
echo $OUTPUT->footer();
