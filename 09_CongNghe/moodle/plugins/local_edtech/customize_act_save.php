<?php
// Lưu tab Hoạt động: tên, hiện/ẩn, vị trí, ngày, điều kiện mở, điều kiện hoàn thành.
defined('MOODLE_INTERNAL') || die();
require_once($CFG->libdir . '/completionlib.php');
require_once($CFG->dirroot . '/course/lib.php');

$datefields = ['assign' => ['allowsubmissionsfromdate', 'duedate'], 'quiz' => ['timeopen', 'timeclose'], 'choice' => ['timeopen', 'timeclose'],
    'feedback' => ['timeopen', 'timeclose'], 'scorm' => ['timeopen', 'timeclose'], 'forum' => [null, 'duedate']];
$rules = optional_param_array('rule', [], PARAM_ALPHA);
$anames = optional_param_array('aname', [], PARAM_TEXT);
$vis = optional_param_array('vis', [], PARAM_BOOL);
$secs = optional_param_array('sec', [], PARAM_INT);
$opens = optional_param_array('open', [], PARAM_RAW_TRIMMED);
$closes = optional_param_array('close', [], PARAM_RAW_TRIMMED);
$locks = optional_param_array('lock', [], PARAM_RAW_TRIMMED);
$move = optional_param('move', '', PARAM_RAW_TRIMMED);
$info = get_fast_modinfo($course);

$ts = fn($v) => $v === '' ? 0 : (int) strtotime($v);
foreach ($info->get_cms() as $cm) {
    if (!isset($rules[$cm->id]) || $cm->modname === 'subsection') {
        continue;
    }
    $id = (int) $cm->id;
    if ((bool) $cm->visible !== !empty($vis[$id])) {
        set_coursemodule_visible($id, (int) !empty($vis[$id]));
    }
    $nm = trim((string) ($anames[$id] ?? ''));
    if ($nm !== '' && $nm !== $cm->name) {
        $DB->set_field($cm->modname, 'name', $nm, ['id' => $cm->instance]);
    }
    // Ngày mở / hạn.
    if (isset($datefields[$cm->modname])) {
        [$of, $cf] = $datefields[$cm->modname];
        if ($of && isset($opens[$id])) {
            $DB->set_field($cm->modname, $of, $ts($opens[$id]), ['id' => $cm->instance]);
        }
        if ($cf && isset($closes[$id])) {
            $DB->set_field($cm->modname, $cf, $ts($closes[$id]), ['id' => $cm->instance]);
        }
    }
    // Điều kiện mở: "keep" giữ nguyên, "none" mở tự do, số = phải hoàn thành hoạt động đó trước.
    $lk = (string) ($locks[$id] ?? 'keep');
    if ($lk === 'none') {
        $DB->set_field('course_modules', 'availability', null, ['id' => $id]);
    } else if (ctype_digit($lk) && (int) $lk !== $id) {
        $DB->set_field('course_modules', 'availability', json_encode(['op' => '&',
            'c' => [['type' => 'completion', 'cm' => (int) $lk, 'e' => 1]], 'showc' => [true]]), ['id' => $id]);
    }
    // Điều kiện hoàn thành.
    $r = $rules[$id];
    $upd = null;
    switch ($r) {
        case 'none':
            $upd = ['completion' => COMPLETION_TRACKING_NONE];
            break;
        case 'manual':
            $upd = ['completion' => COMPLETION_TRACKING_MANUAL];
            break;
        case 'view':
            $upd = ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 1, 'completiongradeitemnumber' => null, 'completionpassgrade' => 0];
            break;
        case 'grade':
            $upd = ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 0, 'completiongradeitemnumber' => 0, 'completionpassgrade' => 0];
            break;
        case 'pass':
            $upd = ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 0, 'completiongradeitemnumber' => 0, 'completionpassgrade' => 1];
            break;
        case 'submit':
            if (in_array($cm->modname, ['assign', 'feedback'], true)) {
                $DB->set_field($cm->modname, 'completionsubmit', 1, ['id' => $cm->instance]);
                $upd = ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 0];
            }
            break;
        case 'post':
            if ($cm->modname === 'forum') {
                $DB->set_field('forum', 'completionposts', 1, ['id' => $cm->instance]);
                $upd = ['completion' => COMPLETION_TRACKING_AUTOMATIC, 'completionview' => 0];
            }
            break;
    }
    if ($upd) {
        $DB->update_record('course_modules', (object) (['id' => $id] + $upd));
    }
}
// Đổi module (phần) và vị trí.
foreach ($secs as $cmid => $sid) {
    $cm = $info->get_cm($cmid);
    if ($cm && (int) $cm->section !== (int) $sid && $DB->record_exists('course_sections', ['id' => $sid, 'course' => $course->id])) {
        moveto_module($cm, $DB->get_record('course_sections', ['id' => $sid]));
    }
}
rebuild_course_cache($course->id, true);
if (preg_match('/^(\d+):(up|down)$/', $move, $m)) {
    $info = get_fast_modinfo($course);
    $cm = $info->get_cm((int) $m[1]);
    $seq = array_values($info->sections[$cm->sectionnum] ?? []);
    $pos = array_search((int) $cm->id, array_map('intval', $seq));
    $sec = $DB->get_record('course_sections', ['id' => $cm->section]);
    if ($m[2] === 'up' && $pos > 0) {
        moveto_module($cm, $sec, $info->get_cm((int) $seq[$pos - 1]));
    } else if ($m[2] === 'down' && $pos !== false && $pos < count($seq) - 1) {
        $after = isset($seq[$pos + 2]) ? $info->get_cm((int) $seq[$pos + 2]) : null;
        moveto_module($cm, $sec, $after);
    }
    rebuild_course_cache($course->id, true);
}
redirect(new moodle_url($PAGE->url, ['tab' => 'act']), 'Đã lưu hoạt động.', null, \core\output\notification::NOTIFY_SUCCESS);
