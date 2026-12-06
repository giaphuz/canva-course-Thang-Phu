<?php
// Tab Hoạt động: mỗi hoạt động một hàng, bấm "Chi tiết" để chỉnh vị trí, ngày, điều kiện mở, điều kiện hoàn thành.
defined('MOODLE_INTERNAL') || die();
$info = get_fast_modinfo($course);
$tracked = [];
foreach ($info->get_cms() as $c) {
    if (!in_array($c->modname, ['subsection', 'label'], true)) {
        $tracked[$c->id] = $c->name;
    }
}
$sections = [];
foreach ($info->get_section_info_all() as $sec) {
    if (!method_exists($sec, 'is_delegated') || !$sec->is_delegated()) {
        $sections[$sec->id] = get_section_name($course, $sec);
    }
}
$datefields = ['assign' => ['allowsubmissionsfromdate', 'duedate', 'Mở nộp từ', 'Hạn nộp'], 'quiz' => ['timeopen', 'timeclose', 'Mở từ', 'Đóng lúc'],
    'choice' => ['timeopen', 'timeclose', 'Mở từ', 'Đóng lúc'], 'feedback' => ['timeopen', 'timeclose', 'Mở từ', 'Đóng lúc'],
    'scorm' => ['timeopen', 'timeclose', 'Mở từ', 'Đóng lúc'], 'forum' => [null, 'duedate', '', 'Hạn đăng bài']];
$dt = fn($t) => $t ? userdate((int) $t, '%Y-%m-%dT%H:%M', 99, false) : '';
$rl = ['keep' => 'Giữ nguyên', 'none' => 'Không theo dõi', 'view' => 'Xem là xong', 'manual' => 'Học viên tự đánh dấu',
    'grade' => 'Có điểm', 'pass' => 'Đạt điểm qua môn'];
?>
<h2>Hoạt động</h2>
<p class="cz__lead">Mỗi dòng là một hoạt động. Bấm <b>Chi tiết</b> để đổi module, vị trí, ngày mở/hạn, điều kiện mở khoá và cách tính hoàn thành. Phần nâng cao hơn nữa mở bằng <b>Cài đặt đầy đủ</b>.</p>
<form method="post" action="<?php echo s((new moodle_url($PAGE->url, ['tab' => 'act']))->out(false)); ?>">
<input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
<?php foreach ($info->get_section_info_all() as $sec) :
    if (method_exists($sec, 'is_delegated') && $sec->is_delegated()) {
        continue;
    }
    $cms = array_filter($info->sections[$sec->section] ?? [], fn($id) => $info->get_cm($id)->modname !== 'subsection');
    if (!$cms) {
        continue;
    }
    ?>
<div class="cz__sec"><?php echo s(get_section_name($course, $sec)); ?></div>
<?php foreach ($cms as $cmid) :
    $cm = $info->get_cm($cmid);
    if ($cm->deletioninprogress || $cm->modname === 'label') {
        continue;
    }
    $id = (int) $cm->id;
    $opts = $rl;
    if ($cm->modname === 'forum') {
        $opts['post'] = 'Đăng ít nhất 1 bài';
    }
    if (in_array($cm->modname, ['assign', 'feedback'], true)) {
        $opts['submit'] = 'Nộp bài / gửi phản hồi';
    }
    $avail = (string) $cm->availability;
    $cond = '';
    if ($avail !== '') {
        $j = json_decode($avail, true);
        $comp = array_values(array_filter($j['c'] ?? [], fn($c) => ($c['type'] ?? '') === 'completion'));
        $cond = $comp && isset($tracked[$comp[0]['cm']]) ? 'Mở sau khi xong: ' . $tracked[$comp[0]['cm']] : 'Có điều kiện mở (giữ nguyên)';
    }
    $df = $datefields[$cm->modname] ?? null;
    $rec = $df ? $DB->get_record($cm->modname, ['id' => $cm->instance]) : null;
    ?>
<details class="cz__a">
<summary>
  <input type="checkbox" name="vis[<?php echo $id; ?>]" value="1" <?php echo $cm->visible ? 'checked' : ''; ?> aria-label="Hiện">
  <input type="text" name="aname[<?php echo $id; ?>]" value="<?php echo s($cm->name); ?>">
  <em><?php echo s($cm->get_module_type_name()); ?></em>
  <button type="submit" name="move" value="<?php echo $id; ?>:up" title="Lên" aria-label="Lên">▲</button>
  <button type="submit" name="move" value="<?php echo $id; ?>:down" title="Xuống" aria-label="Xuống">▼</button>
  <span class="cz__more">Chi tiết</span>
</summary>
<div class="cz__g">
  <label>Module<select name="sec[<?php echo $id; ?>]"><?php foreach ($sections as $sid => $sn) : ?><option value="<?php echo $sid; ?>" <?php echo (int) $sid === (int) $cm->section ? 'selected' : ''; ?>><?php echo s($sn); ?></option><?php endforeach; ?></select></label>
  <label>Hoàn thành khi<select name="rule[<?php echo $id; ?>]"><?php foreach ($opts as $k => $l) : ?><option value="<?php echo $k; ?>"><?php echo s($l); ?></option><?php endforeach; ?></select></label>
  <label>Điều kiện mở khoá<?php echo $cond ? ' <small>(' . s($cond) . ')</small>' : ''; ?><select name="lock[<?php echo $id; ?>]"><option value="keep">Giữ nguyên</option><option value="none">Mở tự do</option><?php foreach ($tracked as $tid => $tn) : if ($tid == $id) { continue; } ?><option value="<?php echo $tid; ?>">Sau khi xong: <?php echo s($tn); ?></option><?php endforeach; ?></select></label>
  <?php if ($df && $df[0]) : ?><label><?php echo s($df[2]); ?><input type="datetime-local" name="open[<?php echo $id; ?>]" value="<?php echo $dt($rec->{$df[0]} ?? 0); ?>"></label><?php endif; ?>
  <?php if ($df) : ?><label><?php echo s($df[3]); ?><input type="datetime-local" name="close[<?php echo $id; ?>]" value="<?php echo $dt($rec->{$df[1]} ?? 0); ?>"></label><?php endif; ?>
  <label>Cài đặt chi tiết<a href="<?php echo s((new moodle_url('/local/edtech/activity.php', ['id' => $id]))->out(false)); ?>">Sửa mô tả, ngày, số lần làm, điểm đạt</a></label>
</div>
</details>
<?php endforeach; endforeach; ?>
<div class="cz__act"><button class="cz__btn" type="submit">Lưu</button></div>
</form>
<style>
.cz__a{background:#fff;border:1px solid #e3e8fb;border-radius:14px;margin:6px 0;padding:8px 12px}
.cz__a summary{display:grid;grid-template-columns:auto 1fr auto auto auto auto;gap:8px;align-items:center;cursor:pointer;list-style:none}
.cz__a summary::-webkit-details-marker{display:none}
.cz__a summary input[type=text]{padding:6px 10px;border:1.5px solid #d6defa;border-radius:10px;font-weight:700}
.cz__a summary em{font-style:normal;color:#7a7fa8;font-size:.8rem}
.cz__a summary button{border:0;background:#eef2ff;color:#3a55bd;border-radius:8px;padding:2px 8px;cursor:pointer}
.cz__more{color:#3a55bd;font-weight:800;font-size:.85rem}
.cz__a .cz__g{margin-top:12px}.cz__a select,.cz__a input[type=datetime-local]{padding:6px 10px;border:1.5px solid #d6defa;border-radius:10px;width:100%}
@media(max-width:640px){.cz__a summary{grid-template-columns:auto 1fr auto auto}.cz__a summary em,.cz__more{display:none}}
</style>
