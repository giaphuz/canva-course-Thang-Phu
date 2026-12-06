<?php
// Huy hiệu và chứng nhận: ai đã nhận gì, tải chứng nhận.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/achievements.php', 'Huy hiệu và chứng nhận');

echo $OUTPUT->header();
echo edt_manage_head('Huy hiệu và chứng nhận', 'Những gì học viên đã nhận được.');
$badges = $DB->get_records_sql("SELECT b.id, b.name, (SELECT COUNT(1) FROM {badge_issued} i WHERE i.badgeid = b.id) AS n FROM {badge} b
    WHERE b.courseid = :c OR b.type = 1 ORDER BY b.name", ['c' => $course->id]);
?>
<div class="mg__card"><strong>Huy hiệu</strong>
<table class="mg__t"><tr><th>Tên</th><th>Số người nhận</th><th></th></tr>
<?php foreach ($badges as $b) : ?><tr><td><?php echo s($b->name); ?></td><td><span class="mg__chip <?php echo $b->n ? 'ok' : ''; ?>"><?php echo (int) $b->n; ?> người</span></td>
<td><a class="mg__b" href="<?php echo s((new moodle_url('/badges/recipients.php', ['id' => $b->id]))->out(false)); ?>">Xem người nhận</a></td></tr><?php endforeach; ?>
<?php if (!$badges) : ?><tr><td>Chưa có huy hiệu.</td></tr><?php endif; ?></table></div>
<?php
if ($DB->get_manager()->table_exists('customcert_issues')) :
    $issues = $DB->get_records_sql("SELECT ci.id, ci.timecreated, c.name AS cert, u.id AS uid, u.firstname, u.lastname, u.firstnamephonetic, u.lastnamephonetic, u.middlename, u.alternatename, cm.id AS cmid
        FROM {customcert_issues} ci JOIN {customcert} c ON c.id = ci.customcertid JOIN {user} u ON u.id = ci.userid
        JOIN {course_modules} cm ON cm.instance = c.id AND cm.module = (SELECT id FROM {modules} WHERE name = 'customcert')
        WHERE c.course = :c ORDER BY ci.timecreated DESC", ['c' => $course->id], 0, 100);
    ?>
<div class="mg__card"><strong>Chứng nhận đã cấp</strong>
<table class="mg__t"><tr><th>Học viên</th><th>Chứng nhận</th><th>Ngày cấp</th><th></th></tr>
<?php foreach ($issues as $i) : ?><tr><td><?php echo s(fullname($i)); ?></td><td><?php echo s($i->cert); ?></td><td><?php echo userdate($i->timecreated, '%d/%m/%Y'); ?></td>
<td><a class="mg__b" href="<?php echo s((new moodle_url('/mod/customcert/view.php', ['id' => $i->cmid]))->out(false)); ?>">Mở chứng nhận</a></td></tr><?php endforeach; ?>
<?php if (!$issues) : ?><tr><td>Chưa cấp chứng nhận nào.</td></tr><?php endif; ?></table></div>
<?php endif; ?>
</div>
<?php
echo $OUTPUT->footer();
