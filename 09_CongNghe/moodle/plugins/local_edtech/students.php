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
$tabs = ['list' => 'Danh sách', 'progress' => 'Tiến độ', 'grades' => 'Điểm'];
?>
<div class="mg">
    <h2>Học viên <small class="mg__n"><?php echo count($users); ?> người</small></h2>
    <nav class="mg__tabs"><?php foreach ($tabs as $k => $l) : ?><a class="<?php echo $k === $tab ? 'on' : ''; ?>" href="<?php echo s((new moodle_url('/local/edtech/students.php', ['tab' => $k]))->out(false)); ?>"><?php echo s($l); ?></a><?php endforeach; ?></nav>
<?php if (!$users) : ?>
    <p class="mg__empty">Chưa có học viên nào. Học viên tự đăng ký ở trang giới thiệu, hoặc bạn thêm ở <a href="<?php echo s((new moodle_url('/user/index.php', ['id' => $course->id]))->out(false)); ?>">Quản lý ghi danh</a>.</p>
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
    <p class="mg__foot">Thêm, xoá học viên hoặc đổi vai trò: <a href="<?php echo s((new moodle_url('/user/index.php', ['id' => $course->id]))->out(false)); ?>">Quản lý ghi danh</a>.</p>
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
    <p class="mg__lead">Điểm từng hoạt động có chấm điểm. Ô trống là chưa có điểm. Sửa điểm hoặc xuất bảng điểm: <a href="<?php echo s((new moodle_url('/grade/report/grader/index.php', ['id' => $course->id]))->out(false)); ?>">Bảng điểm của Moodle</a>.</p>
    <?php if (!$gradable) : ?><p class="mg__empty">Chưa có hoạt động nào có điểm.</p><?php else : ?>
    <div class="mg__scroll"><table class="mg__mx"><thead><tr><th>Học viên</th>
    <?php foreach ($gradable as [$cm, $item]) : ?><th title="<?php echo s($cm->name); ?>"><span><?php echo s(core_text::substr($cm->name, 0, 18)); ?></span></th><?php endforeach; ?></tr></thead><tbody>
    <?php foreach ($users as $u) : ?>
    <tr><td><?php echo s(fullname($u)); ?></td>
    <?php foreach ($gradable as [$cm, $item]) :
        $gr = $item->grades[$u->id]->str_grade ?? '-';
        ?><td class="mg__g"><?php echo $gr === '-' ? '' : s($gr); ?></td><?php endforeach; ?>
    </tr>
    <?php endforeach; ?></tbody></table></div>
    <?php endif; ?>
<?php endif; ?>
</div>
<?php
echo $OUTPUT->footer();
