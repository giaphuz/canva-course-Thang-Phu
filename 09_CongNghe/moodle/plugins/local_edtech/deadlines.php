<?php
// Hạn sắp tới: mọi bài tập, quiz, khảo sát có ngày mở hoặc ngày hạn trong khoá, xếp theo thời gian.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/deadlines.php', 'Lịch hạn nộp');

$fields = ['assign' => ['allowsubmissionsfromdate', 'duedate'], 'quiz' => ['timeopen', 'timeclose'], 'choice' => ['timeopen', 'timeclose'],
    'feedback' => ['timeopen', 'timeclose'], 'scorm' => ['timeopen', 'timeclose'], 'forum' => [null, 'duedate']];
$events = [];
foreach (get_fast_modinfo($course)->get_cms() as $cm) {
    if (!isset($fields[$cm->modname]) || $cm->deletioninprogress) {
        continue;
    }
    $rec = $DB->get_record($cm->modname, ['id' => $cm->instance]);
    foreach ($fields[$cm->modname] as $k => $f) {
        if ($f && !empty($rec->$f)) {
            $events[] = [(int) $rec->$f, $k === 0 ? 'Mở' : 'Hạn', $cm];
        }
    }
}
usort($events, fn($a, $b) => $a[0] <=> $b[0]);
echo $OUTPUT->header();
echo edt_manage_head('Lịch hạn nộp', 'Các mốc mở và đóng của bài tập, quiz, khảo sát. Đổi ngày ở trang Tuỳ biến → Hoạt động.');
?>
<p><a class="mg__b pri" href="<?php echo s((new moodle_url('/local/edtech/customize.php', ['tab' => 'act']))->out(false)); ?>">Đổi ngày</a></p>
<?php if (!$events) : ?><p class="mg__empty">Chưa có hoạt động nào đặt ngày.</p><?php endif; ?>
<table class="mg__t"><?php foreach ($events as [$t, $kind, $cm]) : $past = $t < time(); ?>
<tr><td><?php echo userdate($t, '%a %d/%m/%Y %H:%M'); ?></td><td><span class="mg__chip <?php echo $kind === 'Hạn' ? 'warn' : 'ok'; ?>"><?php echo $kind; ?></span></td>
<td><?php echo s($cm->name); ?></td><td><?php echo $past ? '<span class="mg__chip">Đã qua</span>' : ''; ?></td></tr><?php endforeach; ?></table></div>
<?php
echo $OUTPUT->footer();
