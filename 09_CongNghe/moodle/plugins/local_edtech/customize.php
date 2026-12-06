<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Trang Tuỳ biến cho giáo viên: đổi tên và màu từng module bằng chuột, thấy ngay kết quả.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/course/lib.php');

use local_edtech\local\modstyle;
use local_edtech\local\util;

require_login();
$course = get_course(util::courseid());
$context = context_course::instance($course->id);
require_capability('moodle/course:update', $context);

$PAGE->set_url(new moodle_url('/local/edtech/customize.php'));
$PAGE->set_context($context);
$PAGE->set_course($course);
$PAGE->set_pagelayout('incourse');
$PAGE->set_title('Tuỳ biến giao diện · ' . format_string($course->shortname));
$PAGE->set_heading('Tuỳ biến giao diện');

$tab = optional_param('tab', 'mod', PARAM_ALPHA);
$back = new moodle_url('/local/edtech/path.php');
if (optional_param('reset', 0, PARAM_BOOL) && confirm_sesskey()) {
    modstyle::reset();
    redirect($PAGE->url, 'Đã đưa màu về tự động theo thứ tự.', null, \core\output\notification::NOTIFY_SUCCESS);
}
if (data_submitted() && confirm_sesskey() && $tab === 'act') {
    require(__DIR__ . '/customize_act_save.php');
}
if (data_submitted() && confirm_sesskey() && $tab === 'site') {
    foreach (['target1m', 'target3m', 'target6m', 'starspercorrect', 'perfectbonus', 'freezeprice', 'maxfreezes'] as $k) {
        $v = optional_param($k, null, PARAM_INT);
        if ($v !== null) {
            set_config($k, $v, 'local_edtech');
        }
    }
    set_config('selfsignup', optional_param('selfsignup', 0, PARAM_BOOL), 'local_edtech');
    set_config('rewardtext', optional_param('rewardtext', '', PARAM_TEXT), 'local_edtech');
    $bc = optional_param('brandcolor', '', PARAM_TEXT);
    set_config('brandcolor', \local_edtech\local\modstyle::hex($bc) && strtolower($bc) !== '#3a55bd' ? strtolower($bc) : '', 'local_edtech');
    $sn = optional_param('sitename', '', PARAM_TEXT);
    if ($sn !== '') {
        $DB->set_field('course', 'fullname', $sn, ['id' => SITEID]);
        rebuild_course_cache(SITEID, true);
    }
    foreach (['startdate', 'enddate'] as $df) {
        $dv = optional_param($df, '', PARAM_RAW_TRIMMED);
        $DB->set_field('course', $df, $dv === '' ? 0 : (int) strtotime($dv), ['id' => $course->id]);
    }
    $DB->set_field('course', 'summary', optional_param('summary', '', PARAM_TEXT), ['id' => $course->id]);
    $DB->set_field('course', 'summaryformat', FORMAT_PLAIN, ['id' => $course->id]);
    $wantvis = optional_param('coursevisible', 0, PARAM_BOOL);
    if ((bool) $course->visible !== (bool) $wantvis) {
        course_change_visibility($course->id, (bool) $wantvis);
    }
    $fn = optional_param('fullname', '', PARAM_TEXT);
    if ($fn !== '') {
        $DB->set_field('course', 'fullname', $fn, ['id' => $course->id]);
        rebuild_course_cache($course->id, true);
    }
    redirect(new moodle_url($PAGE->url, ['tab' => 'site']), 'Đã lưu cài đặt.', null, \core\output\notification::NOTIFY_SUCCESS);
}
if (data_submitted() && confirm_sesskey() && $tab === 'mod') {
    $names = optional_param_array('name', [], PARAM_TEXT);
    $tones = optional_param_array('tone', [], PARAM_ALPHANUMEXT);
    $c1s = optional_param_array('c1', [], PARAM_TEXT);
    $c2s = optional_param_array('c2', [], PARAM_TEXT);
    $info = get_fast_modinfo($course);
    $changed = false;
    foreach ($info->get_section_info_all() as $section) {
        $sid = (int) $section->id;
        if (!isset($tones[$sid])) {
            continue;
        }
        modstyle::save($sid, (string) $tones[$sid], (string) ($c1s[$sid] ?? ''), (string) ($c2s[$sid] ?? ''));
        $newname = trim((string) ($names[$sid] ?? ''));
        if ($newname !== '' && $newname !== get_section_name($course, $section)) {
            course_update_section($course, $section, ['name' => $newname]);
            $changed = true;
        }
    }
    if ($changed) {
        rebuild_course_cache($course->id, true);
    }
    redirect($PAGE->url, 'Đã lưu. Xem kết quả ở trang Lộ trình.', null, \core\output\notification::NOTIFY_SUCCESS);
}

$saved = modstyle::all();
$autotones = array_keys(modstyle::TONES);
$rows = [];
$i = 0;
foreach (get_fast_modinfo($course)->get_section_info_all() as $section) {
    if (method_exists($section, 'is_delegated') && $section->is_delegated()) {
        continue;
    }
    $sid = (int) $section->id;
    $cfg = $saved[$sid] ?? [];
    $auto = $autotones[$i % count($autotones)];
    $current = !empty($cfg['c1']) ? 'custom' : ($cfg['tone'] ?? 'auto');
    $res = modstyle::resolve($sid, $auto);
    $first = modstyle::TONES[$res['tone']] ?? ['#3a55bd', '#5b83ff'];
    $rows[] = [
        'sid' => $sid, 'name' => get_section_name($course, $section), 'cur' => $current, 'auto' => $auto,
        'c1' => $cfg['c1'] ?? $first[0], 'c2' => $cfg['c2'] ?? $first[1],
    ];
    $i++;
}

echo $OUTPUT->header();
$tabs = ['mod' => 'Module (màu, tên)', 'act' => 'Hoạt động', 'site' => 'Khoá học và học tập'];
?>
<style>
.cz{max-width:900px;margin:0 auto;font-family:Nunito,sans-serif}
.cz__tabs{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap}.cz__tabs a{padding:8px 16px;border-radius:999px;background:#eef2ff;color:#3a55bd !important;font-weight:800;text-decoration:none !important}.cz__tabs a.on{background:#3a55bd;color:#fff !important}
.cz__t{width:100%;border-collapse:separate;border-spacing:0 8px}.cz__t td,.cz__t th{padding:8px 10px;background:#fff;vertical-align:middle}.cz__t td:first-child{border-radius:12px 0 0 12px}.cz__t td:last-child{border-radius:0 12px 12px 0}.cz__t th{background:none;font-size:.8rem;color:#5b6489}.cz__t input[type=text],.cz__t select{width:100%;padding:6px 10px;border:1.5px solid #d6defa;border-radius:10px}
.cz__sec{font-weight:900;margin:16px 0 4px}.cz__g{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}.cz__g label{display:grid;gap:4px;font-weight:700;font-size:.85rem}.cz__g input[type=text],.cz__g input[type=number],.cz__g textarea{padding:8px 12px;border:1.5px solid #d6defa;border-radius:12px}
.cz h2{font-weight:900;font-size:1.5rem;margin:0 0 4px}
.cz__lead{color:#5b6489;margin:0 0 18px}
.cz__row{display:grid;grid-template-columns:200px 1fr;gap:16px;align-items:center;padding:14px 16px;margin-bottom:12px;background:#fff;border:1px solid #e3e8fb;border-radius:18px;box-shadow:0 8px 20px -16px rgba(58,85,189,.5)}
.cz__prev{height:84px;border-radius:16px;padding:12px 14px;color:#fff;display:grid;align-content:end;background:linear-gradient(135deg,var(--t1),var(--t2));box-shadow:0 10px 20px -14px var(--t1)}
.cz__prev b{font-size:.78rem;opacity:.9;font-weight:800}
.cz__prev strong{font-size:1rem;line-height:1.15;font-weight:900}
.cz__f{display:grid;gap:10px}
.cz__f input[type=text]{width:100%;padding:8px 12px;border:1.5px solid #d6defa;border-radius:12px;font-weight:700}
.cz__sw{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.cz__sw label{cursor:pointer;margin:0}
.cz__sw input{position:absolute;opacity:0}
.cz__dot{display:block;width:34px;height:34px;border-radius:50%;border:3px solid #fff;box-shadow:0 0 0 2px #d6defa;background:linear-gradient(135deg,var(--a),var(--b))}
.cz__sw input:checked+.cz__dot{box-shadow:0 0 0 3px #3a55bd}
.cz__sw input:focus-visible+.cz__dot{outline:3px solid #00c0f0;outline-offset:2px}
.cz__auto{display:block;padding:6px 12px;border-radius:999px;background:#eef2ff;color:#3a55bd;font-weight:800;font-size:.82rem;box-shadow:0 0 0 2px transparent}
.cz__sw input:checked+.cz__auto{box-shadow:0 0 0 2px #3a55bd}
.cz__cust{display:flex;align-items:center;gap:6px;font-size:.82rem;font-weight:800;color:#5b6489}
.cz__cust input[type=color]{width:34px;height:34px;padding:0;border:0;background:none;cursor:pointer}
.cz__act{display:flex;gap:10px;margin-top:16px;align-items:center}
.cz__btn{padding:11px 22px;border:0;border-radius:14px;font-weight:900;color:#fff !important;background:#3a55bd;box-shadow:0 4px 0 #27398a;cursor:pointer}
.cz__btn--ghost{background:#fff;color:#3a55bd !important;box-shadow:0 0 0 2px #d6defa}
@media(max-width:640px){.cz__row{grid-template-columns:1fr}}
</style>
<div class="cz">
    <nav class="cz__tabs"><?php foreach ($tabs as $k => $l) : ?><a class="<?php echo $k === $tab ? 'on' : ''; ?>" href="<?php echo s((new moodle_url($PAGE->url, ['tab' => $k]))->out(false)); ?>"><?php echo s($l); ?></a><?php endforeach; ?></nav>
    <?php if ($tab === 'act') : require(__DIR__ . '/customize_act.php'); elseif ($tab === 'site') : require(__DIR__ . '/customize_site.php'); else : ?>
    <h2>Tuỳ biến giao diện khoá học</h2>
    <p class="cz__lead">Chọn màu và đặt tên cho từng module, xem trước ngay bên trái. Bấm <b>Lưu</b> là trang Tổng quan và Lộ trình đổi theo.</p>
    <form method="post" action="<?php echo s($PAGE->url->out(false)); ?>">
        <input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
        <?php foreach ($rows as $r) :
            $sid = $r['sid'];
            $p = modstyle::resolve($sid, $r['auto']);
            $styleattr = $p['style'];
            if (!$styleattr) {
                $t = modstyle::TONES[$p['tone']];
                $styleattr = '--t1:' . $t[0] . ';--t2:' . $t[1];
            }
            ?>
        <div class="cz__row" data-sid="<?php echo $sid; ?>">
            <div class="cz__prev" style="<?php echo s($styleattr); ?>"><b>Xem trước</b><strong data-name><?php echo s($r['name']); ?></strong></div>
            <div class="cz__f">
                <input type="text" name="name[<?php echo $sid; ?>]" value="<?php echo s($r['name']); ?>" aria-label="Tên module" maxlength="120">
                <div class="cz__sw" role="radiogroup" aria-label="Màu module">
                    <label><input type="radio" name="tone[<?php echo $sid; ?>]" value="auto" <?php echo $r['cur'] === 'auto' ? 'checked' : ''; ?>><span class="cz__auto">Tự động</span></label>
                    <?php foreach (modstyle::TONES as $key => $t) : ?>
                    <label title="<?php echo s($t[2]); ?>"><input type="radio" name="tone[<?php echo $sid; ?>]" value="<?php echo $key; ?>" data-a="<?php echo $t[0]; ?>" data-b="<?php echo $t[1]; ?>" <?php echo $r['cur'] === $key ? 'checked' : ''; ?>><span class="cz__dot" style="--a:<?php echo $t[0]; ?>;--b:<?php echo $t[1]; ?>"></span></label>
                    <?php endforeach; ?>
                    <label class="cz__cust"><input type="radio" name="tone[<?php echo $sid; ?>]" value="custom" <?php echo $r['cur'] === 'custom' ? 'checked' : ''; ?>><span class="cz__auto">Màu riêng</span>
                        <input type="color" name="c1[<?php echo $sid; ?>]" value="<?php echo s($r['c1']); ?>" aria-label="Màu đầu"><input type="color" name="c2[<?php echo $sid; ?>]" value="<?php echo s($r['c2']); ?>" aria-label="Màu cuối"></label>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <div class="cz__act">
            <button class="cz__btn" type="submit">Lưu</button>
            <a class="cz__btn cz__btn--ghost" style="text-decoration:none" href="<?php echo s($back->out(false)); ?>">Về Lộ trình</a>
            <a class="ea-link" style="margin-left:auto" href="<?php echo s((new moodle_url('/local/edtech/customize.php', ['reset' => 1, 'sesskey' => sesskey()]))->out(false)); ?>">Đưa tất cả về tự động</a>
        </div>
    </form>
    <?php endif; ?>
</div>
<script>
(function(){
  document.querySelectorAll('.cz__row').forEach(function(row){
    var prev=row.querySelector('.cz__prev'), autoStyle=prev.getAttribute('style');
    function upd(){
      var sel=row.querySelector('input[type=radio]:checked'); if(!sel) return;
      if(sel.value==='auto'){ prev.setAttribute('style',autoStyle); }
      else if(sel.value==='custom'){
        var c=row.querySelectorAll('input[type=color]'); prev.style.setProperty('--t1',c[0].value); prev.style.setProperty('--t2',c[1].value);
      } else { prev.style.setProperty('--t1',sel.dataset.a); prev.style.setProperty('--t2',sel.dataset.b); }
    }
    row.addEventListener('input',function(e){
      if(e.target.type==='color'){ row.querySelector('input[value=custom]').checked=true; }
      upd();
    });
    row.querySelector('input[type=text]').addEventListener('input',function(e){ row.querySelector('[data-name]').textContent=e.target.value; });
  });
})();
</script>
<?php
echo $OUTPUT->footer();
