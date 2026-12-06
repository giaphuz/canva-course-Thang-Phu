<?php
// Lịch khoá: lưới tháng hiện mốc hạn nộp, sự kiện của khoá; thêm hoặc xoá sự kiện ngay trên trang.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
require_once($CFG->dirroot . '/calendar/lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/calendar.php', 'Lịch khoá');
$canmanage = has_capability('moodle/calendar:manageentries', $context);

$tz = core_date::get_user_timezone_object();
$ym = optional_param('ym', date('Y-m'), PARAM_RAW_TRIMMED);
if (!preg_match('/^(\d{4})-(\d{2})$/', $ym, $mm) || (int) $mm[2] < 1 || (int) $mm[2] > 12) {
    $ym = date('Y-m');
    preg_match('/^(\d{4})-(\d{2})$/', $ym, $mm);
}
$first = new DateTime($ym . '-01 00:00:00', $tz);
$PAGE->set_url(new moodle_url('/local/edtech/calendar.php', ['ym' => $ym]));

if (data_submitted() && confirm_sesskey() && $canmanage) {
    $do = optional_param('do', '', PARAM_ALPHA);
    if ($do === 'add') {
        $name = trim(optional_param('name', '', PARAM_TEXT));
        $when = optional_param('when', '', PARAM_RAW_TRIMMED);
        if ($name !== '' && $when !== '') {
            $ts = (new DateTime($when, $tz))->getTimestamp();
            $dur = max(0, optional_param('mins', 0, PARAM_INT)) * 60;
            calendar_event::create((object) ['name' => $name, 'description' => optional_param('desc', '', PARAM_TEXT), 'format' => FORMAT_PLAIN,
                'courseid' => $course->id, 'eventtype' => 'course', 'timestart' => $ts, 'timeduration' => $dur, 'visible' => 1], false);
            redirect(new moodle_url($PAGE->url, ['ym' => date('Y-m', $ts)]), 'Đã thêm sự kiện.', null, \core\output\notification::NOTIFY_SUCCESS);
        }
    } else if ($do === 'del') {
        $ev = $DB->get_record('event', ['id' => required_param('eid', PARAM_INT), 'courseid' => $course->id, 'eventtype' => 'course']);
        if ($ev && $ev->modulename === '' && !$ev->repeatid) {
            calendar_event::load($ev->id)->delete();
            redirect($PAGE->url, 'Đã xoá sự kiện.', null, \core\output\notification::NOTIFY_SUCCESS);
        }
    }
    redirect($PAGE->url);
}

$from = $first->getTimestamp();
$to = (clone $first)->modify('+1 month')->getTimestamp();
$rows = $DB->get_records_select('event',
    'timestart >= ? AND timestart < ? AND visible = 1 AND (courseid = ? OR (userid = ? AND eventtype = ?) OR eventtype = ?)',
    [$from, $to, $course->id, $USER->id, 'user', 'site'], 'timestart');
$byday = [];
foreach ($rows as $e) {
    if ($e->modulename && !empty($e->instance)) {
        $cmrec = get_coursemodule_from_instance($e->modulename, $e->instance, $course->id);
        if (!$cmrec || !$cmrec->visible && !has_capability('moodle/course:viewhiddenactivities', $context)) {
            continue;
        }
    }
    $byday[(int) (new DateTime('@' . $e->timestart))->setTimezone($tz)->format('j')][] = $e;
}
$prev = (clone $first)->modify('-1 month')->format('Y-m');
$next = (clone $first)->modify('+1 month')->format('Y-m');
$days = (int) $first->format('t');
$offset = (int) $first->format('N') - 1;
$today = (new DateTime('now', $tz));
$istoday = fn($d) => $today->format('Y-m') === $ym && (int) $today->format('j') === $d;
$u = fn(array $q) => s((new moodle_url('/local/edtech/calendar.php', $q))->out(false));

echo $OUTPUT->header();
echo edt_manage_head('Lịch khoá', 'Mốc mở/đóng bài và sự kiện của lớp. Mốc của hoạt động tự cập nhật khi bạn đổi ngày hạn.');
?>
<style>
.cal__nav{display:flex;align-items:center;gap:10px;margin-bottom:10px}.cal__nav strong{font-size:1.15rem;font-weight:900;min-width:150px;text-align:center}
.cal{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:4px}
.cal__h{font-size:.75rem;font-weight:900;color:#5b6489;text-align:center;padding:4px}
.cal__d{min-height:92px;padding:6px;border:1px solid #e3e8fb;border-radius:12px;background:#fff;font-size:.78rem}
.cal__d.off{background:transparent;border-color:transparent}
.cal__d.now{border-color:#3a55bd;box-shadow:0 0 0 2px #dbe3ff}
.cal__d b{display:block;font-weight:900;color:#454a7c;margin-bottom:2px}
.cal__e{display:block;margin-top:3px;padding:2px 6px;border-radius:8px;background:#eef2ff;color:#3a55bd !important;font-weight:700;line-height:1.25;text-decoration:none !important;overflow:hidden;text-overflow:ellipsis}
.cal__e.mod{background:#fff0df;color:#c8610f !important}
@media(max-width:700px){.cal__d{min-height:60px;font-size:.68rem}}
</style>
<div class="cal__nav"><a class="mg__b" href="<?php echo $u(['ym' => $prev]); ?>">&larr;</a>
<strong>Tháng <?php echo (int) $first->format('n') . ' / ' . $first->format('Y'); ?></strong>
<a class="mg__b" href="<?php echo $u(['ym' => $next]); ?>">&rarr;</a>
<a class="mg__b" href="<?php echo $u(['ym' => date('Y-m')]); ?>">Hôm nay</a></div>
<div class="cal">
<?php foreach (['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'] as $h) : ?><div class="cal__h"><?php echo $h; ?></div><?php endforeach; ?>
<?php for ($i = 0; $i < $offset; $i++) : ?><div class="cal__d off"></div><?php endfor; ?>
<?php for ($d = 1; $d <= $days; $d++) : ?>
<div class="cal__d <?php echo $istoday($d) ? 'now' : ''; ?>"><b><?php echo $d; ?></b>
<?php foreach ($byday[$d] ?? [] as $e) :
    $isc = $e->modulename === '' && $e->eventtype === 'course';
    $link = $e->modulename ? (new moodle_url('/mod/' . $e->modulename . '/view.php', ['id' => get_coursemodule_from_instance($e->modulename, $e->instance, $course->id)->id ?? 0]))->out(false) : '';
    $label = userdate($e->timestart, '%H:%M') . ' ' . format_string($e->name);
    echo $link ? '<a class="cal__e mod" href="' . s($link) . '" title="' . s($label) . '">' . s($label) . '</a>'
        : '<span class="cal__e" title="' . s($label) . '">' . s($label) . '</span>';
    if ($isc && $canmanage) : ?>
<form method="post" onsubmit="return confirm('Xoá sự kiện này?')"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="del"><input type="hidden" name="eid" value="<?php echo (int) $e->id; ?>"><button class="mg__b dan" style="padding:1px 8px;font-size:.7rem">Xoá</button></form>
<?php endif; endforeach; ?></div>
<?php endfor; ?>
</div>
<?php if ($canmanage) : ?>
<form method="post" class="mg__card" style="margin-top:16px"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="add">
<strong>Thêm sự kiện cho lớp</strong>
<div class="mg__g2" style="margin:10px 0">
<label class="mg__fl">Tên sự kiện<input name="name" required></label>
<label class="mg__fl">Bắt đầu lúc<input type="datetime-local" name="when" required></label>
<label class="mg__fl">Kéo dài (phút, 0 nếu không rõ)<input type="number" name="mins" min="0" value="0"></label>
<label class="mg__fl">Ghi chú<input name="desc"></label></div>
<button class="mg__b pri">Thêm vào lịch</button></form>
<?php endif; ?>
</div>
<?php
echo $OUTPUT->footer();
