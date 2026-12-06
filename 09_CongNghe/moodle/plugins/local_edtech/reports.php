<?php
// Báo cáo nhanh 14 ngày: số học viên vào học mỗi ngày, hoạt động được xem nhiều nhất, người học nhiều nhất.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/reports.php', 'Báo cáo');

$since = strtotime('-13 days 00:00');
$students = array_keys(get_enrolled_users($context, 'moodle/course:isincompletionreports', 0, 'u.id'));
[$insql, $inparams] = $DB->get_in_or_equal($students ?: [0], SQL_PARAMS_NAMED);
$logs = $DB->get_records_sql("SELECT id, userid, timecreated, contextlevel, contextinstanceid
    FROM {logstore_standard_log} WHERE courseid = :c AND timecreated >= :t AND origin = 'web' AND userid $insql",
    ['c' => $course->id, 't' => $since] + $inparams);
$days = [];
for ($i = 13; $i >= 0; $i--) {
    $days[date('d/m', strtotime("-$i days"))] = [];
}
$views = [];
$perUser = [];
foreach ($logs as $l) {
    $d = date('d/m', $l->timecreated);
    if (isset($days[$d])) {
        $days[$d][$l->userid] = 1;
    }
    if ((int) $l->contextlevel === CONTEXT_MODULE) {
        $views[$l->contextinstanceid] = ($views[$l->contextinstanceid] ?? 0) + 1;
    }
    $perUser[$l->userid] = ($perUser[$l->userid] ?? 0) + 1;
}
arsort($views);
arsort($perUser);
$max = max(1, ...array_values(array_map("count", $days)));
$info = get_fast_modinfo($course);
echo $OUTPUT->header();
echo edt_manage_head('Báo cáo 14 ngày gần nhất', 'Chỉ tính học viên của khoá.');
?>
<div class="mg__card"><strong>Số học viên vào học mỗi ngày</strong>
<div class="mg__bars"><?php foreach ($days as $d => $u) : ?><div><span><?php echo count($u); ?></span><i style="height:<?php echo round(100 * count($u) / $max); ?>%"></i><span><?php echo $d; ?></span></div><?php endforeach; ?></div></div>
<div class="mg__card"><strong>Hoạt động được xem nhiều nhất</strong>
<table class="mg__t"><?php $n = 0; foreach ($views as $cmid => $c) : if (++$n > 8 || empty($info->cms[$cmid])) { continue; } ?>
<tr><td><?php echo s($info->cms[$cmid]->name); ?></td><td><span class="mg__chip"><?php echo $c; ?> lượt</span></td></tr><?php endforeach; ?>
<?php if (!$views) : ?><tr><td>Chưa có dữ liệu.</td></tr><?php endif; ?></table></div>
<div class="mg__card"><strong>Học viên năng động nhất</strong>
<table class="mg__t"><?php $n = 0; foreach ($perUser as $uid => $c) : if (++$n > 8) { break; } $u = core_user::get_user($uid); ?>
<tr><td><?php echo s(fullname($u)); ?></td><td><span class="mg__chip ok"><?php echo $c; ?> thao tác</span></td></tr><?php endforeach; ?>
<?php if (!$perUser) : ?><tr><td>Chưa có dữ liệu.</td></tr><?php endif; ?></table></div>
</div>
<?php
echo $OUTPUT->footer();
