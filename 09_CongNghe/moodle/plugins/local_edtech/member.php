<?php
// Hồ sơ học viên (cho giáo viên): thông tin, tiến độ từng hoạt động, điểm, huy hiệu, nhóm, và các nút nhắn tin, sửa, bảng điểm.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->libdir . '/gradelib.php');
require_once($CFG->dirroot . '/grade/querylib.php');
$uid = required_param('id', PARAM_INT);
[$course, $context] = edt_manage_setup('/local/edtech/member.php?id=' . $uid, 'Hồ sơ học viên');
$PAGE->set_url(new moodle_url('/local/edtech/member.php', ['id' => $uid]));
$user = core_user::get_user($uid, '*', MUST_EXIST);
if (!is_enrolled($context, $user, '', false) && !is_siteadmin()) {
    throw new moodle_exception('notenrolled', '', '', fullname($user));
}
$PAGE->set_title(fullname($user));

$info = get_fast_modinfo($course, $uid);
$ci = new completion_info($course);
$rows = [];
$total = $done = 0;
foreach ($info->get_cms() as $cm) {
    if ($cm->deletioninprogress || in_array($cm->modname, ['subsection', 'label'], true) || !$cm->visible) {
        continue;
    }
    if ($ci->is_enabled($cm) == COMPLETION_TRACKING_NONE) {
        continue;
    }
    $st = $ci->get_data($cm, false, $uid);
    $ok = in_array($st->completionstate, [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS], true);
    $total++;
    $done += $ok ? 1 : 0;
    $g = grade_get_grades($course->id, 'mod', $cm->modname, $cm->instance, $uid);
    $gv = $g->items[0]->grades[$uid]->str_grade ?? '-';
    $rows[] = [$cm->name, $cm->get_module_type_name(), $ok, $st->timemodified ?? 0, $gv === '-' ? '' : $gv];
}
$pct = $total ? (int) round(100 * $done / $total) : 0;
$final = grade_get_course_grade($uid, $course->id);
$groups = groups_get_all_groups($course->id, $uid);
$roles = get_user_roles($context, $uid, false);
$badges = $DB->get_records_sql('SELECT b.id, b.name, bi.dateissued FROM {badge_issued} bi JOIN {badge} b ON b.id = bi.badgeid WHERE bi.userid = ? AND (b.courseid = ? OR b.type = 1) ORDER BY bi.dateissued DESC', [$uid, $course->id]);
$last = $DB->get_field('user_lastaccess', 'timeaccess', ['userid' => $uid, 'courseid' => $course->id]) ?: 0;
$lastlogin = (int) $user->lastaccess;
$u = fn(string $p, array $q = []) => s((new moodle_url($p, $q))->out(false));

echo $OUTPUT->header();
?>
<div class="mg"><a class="mg__back" href="<?php echo $u('/local/edtech/students.php', ['tab' => 'list']); ?>">&larr; Danh sách học viên</a>
<div class="mg__card" style="display:flex;gap:16px;align-items:center;flex-wrap:wrap">
<?php echo $OUTPUT->user_picture($user, ['size' => 72, 'link' => false]); ?>
<div style="flex:1;min-width:200px"><h2 style="margin:0"><?php echo s(fullname($user)); ?></h2>
<div><?php echo s($user->email); ?><?php echo $user->city ? ' · ' . s($user->city) : ''; ?></div>
<div style="margin-top:6px"><?php foreach ($roles as $r) : ?><span class="mg__chip"><?php echo s(role_get_name($r, $context)); ?></span> <?php endforeach; ?>
<?php foreach ($groups as $g) : ?><span class="mg__chip warn"><?php echo s($g->name); ?></span> <?php endforeach; ?>
<?php if ($user->suspended) : ?><span class="mg__chip bad">Đã khoá</span><?php endif; ?></div></div>
<div><a class="mg__b pri" href="<?php echo $u('/local/edtech/messages.php', ['to' => $uid]); ?>">Nhắn tin</a>
<?php if (has_capability('moodle/user:update', context_system::instance())) : ?><a class="mg__b" href="<?php echo $u('/local/edtech/edituser.php', ['id' => $uid]); ?>">Sửa hồ sơ</a><?php endif; ?>
<a class="mg__b" href="<?php echo $u('/local/edtech/students.php', ['tab' => 'grades']); ?>">Bảng điểm cả lớp</a></div></div>

<div class="mg__g2" style="margin-bottom:12px">
<div class="mg__card"><small>Tiến độ</small><div style="font-size:1.8rem;font-weight:900"><?php echo $pct; ?>%</div><div class="mg__bar"><i style="width:<?php echo $pct; ?>%"></i></div><small><?php echo $done . '/' . $total; ?> hoạt động</small></div>
<div class="mg__card"><small>Điểm tổng kết</small><div style="font-size:1.8rem;font-weight:900"><?php echo $final && $final->str_grade !== '-' ? s($final->str_grade) : 'Chưa có'; ?></div></div>
<div class="mg__card"><small>Vào khoá lần cuối</small><div style="font-size:1.2rem;font-weight:900"><?php echo $last ? userdate($last, '%d/%m/%Y %H:%M') : 'Chưa vào'; ?></div><small>Đăng nhập gần nhất: <?php echo $lastlogin ? userdate($lastlogin, '%d/%m/%Y') : 'chưa'; ?></small></div>
<div class="mg__card"><small>Huy hiệu</small><div style="font-size:1.8rem;font-weight:900"><?php echo count($badges); ?></div></div>
</div>

<div class="mg__card"><strong>Từng hoạt động</strong>
<?php if (!$rows) : ?><p class="mg__empty">Khoá chưa bật theo dõi hoàn thành.</p><?php else : ?>
<table class="mg__t"><tr><th>Hoạt động</th><th>Loại</th><th>Trạng thái</th><th>Điểm</th></tr>
<?php foreach ($rows as [$name, $type, $ok, $when, $gv]) : ?>
<tr><td><?php echo s($name); ?></td><td><?php echo s($type); ?></td>
<td><span class="mg__chip <?php echo $ok ? 'ok' : ''; ?>"><?php echo $ok ? 'Đã xong' . ($when ? ' · ' . userdate($when, '%d/%m') : '') : 'Chưa xong'; ?></span></td><td><?php echo s($gv); ?></td></tr>
<?php endforeach; ?></table><?php endif; ?></div>
<?php if ($badges) : ?><div class="mg__card"><strong>Huy hiệu đã nhận</strong><p><?php foreach ($badges as $b) : ?><span class="mg__chip ok"><?php echo s($b->name); ?> · <?php echo userdate($b->dateissued, '%d/%m/%Y'); ?></span> <?php endforeach; ?></p></div><?php endif; ?>
<p><a class="mg__b" href="<?php echo $u('/user/view.php', ['id' => $uid, 'course' => $course->id]); ?>">Mở hồ sơ gốc của Moodle</a></p>
</div>
<?php
echo $OUTPUT->footer();
