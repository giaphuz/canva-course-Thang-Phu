<?php
// Nhóm lớp: tạo nhóm, thêm/xoá thành viên, xoá nhóm.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
require_once($CFG->dirroot . '/group/lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/groups.php', 'Nhóm lớp');
require_capability('moodle/course:managegroups', $context);

$msg = '';
if (data_submitted() && confirm_sesskey()) {
    $do = optional_param('do', '', PARAM_ALPHA);
    $gid = optional_param('gid', 0, PARAM_INT);
    if ($do === 'create') {
        $name = trim(optional_param('name', '', PARAM_TEXT));
        if ($name !== '') {
            groups_create_group((object) ['courseid' => $course->id, 'name' => $name]);
            $msg = 'Đã tạo nhóm.';
        }
    } else if ($gid && $DB->record_exists('groups', ['id' => $gid, 'courseid' => $course->id])) {
        if ($do === 'delete') {
            groups_delete_group($gid);
            $msg = 'Đã xoá nhóm.';
        } else if ($do === 'add') {
            groups_add_member($gid, required_param('uid', PARAM_INT));
        } else if ($do === 'remove') {
            groups_remove_member($gid, required_param('uid', PARAM_INT));
        }
    }
    redirect($PAGE->url, $msg);
}
$people = get_enrolled_users($context, '', 0, 'u.id,u.firstname,u.lastname,u.firstnamephonetic,u.lastnamephonetic,u.middlename,u.alternatename', 'u.lastname,u.firstname');
$groups = $DB->get_records('groups', ['courseid' => $course->id], 'name');
$form = fn($do, $gid, $extra, $label, $cls = '') => '<form method="post" style="display:inline"><input type="hidden" name="sesskey" value="' . sesskey() . '"><input type="hidden" name="do" value="' . $do . '"><input type="hidden" name="gid" value="' . $gid . '">' . $extra . '<button class="mg__b ' . $cls . '">' . $label . '</button></form> ';
echo $OUTPUT->header();
echo edt_manage_head('Nhóm lớp', 'Chia học viên thành nhóm để theo dõi hoặc chấm theo nhóm.');
?>
<form method="post" class="mg__card"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="create">
<input class="mg__q" style="margin:0" name="name" placeholder="Tên nhóm mới" required> <button class="mg__b pri">Tạo nhóm</button></form>
<?php if (!$groups) : ?><p class="mg__empty">Chưa có nhóm nào.</p><?php endif; ?>
<?php foreach ($groups as $g) :
    $members = groups_get_members($g->id, 'u.id,u.firstname,u.lastname,u.firstnamephonetic,u.lastnamephonetic,u.middlename,u.alternatename');
    ?>
<div class="mg__card"><strong><?php echo s($g->name); ?></strong> <span class="mg__chip"><?php echo count($members); ?> người</span>
<div style="margin:8px 0"><?php foreach ($members as $m) : ?><span class="mg__chip" style="margin:2px"><?php echo s(fullname($m)); ?></span><?php echo $form('remove', $g->id, '<input type="hidden" name="uid" value="' . $m->id . '">', 'Bỏ'); endforeach; ?></div>
<form method="post" style="display:inline"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="add"><input type="hidden" name="gid" value="<?php echo $g->id; ?>">
<select name="uid"><?php foreach ($people as $p) : if (isset($members[$p->id])) { continue; } ?><option value="<?php echo $p->id; ?>"><?php echo s(fullname($p)); ?></option><?php endforeach; ?></select>
<button class="mg__b">Thêm vào nhóm</button></form> <?php echo $form('delete', $g->id, '', 'Xoá nhóm', 'dan'); ?></div>
<?php endforeach; ?>
</div>
<?php
echo $OUTPUT->footer();
