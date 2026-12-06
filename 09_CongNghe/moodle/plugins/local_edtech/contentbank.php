<?php
// Kho nội dung của khoá: danh sách tệp H5P và nội dung tương tác, xem, đổi tên, xoá. Tải lên mở bằng trang gốc.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/contentbank.php', 'Kho nội dung');
require_capability('moodle/contentbank:access', $context);
$cb = new \core_contentbank\contentbank();
if (!$cb->is_context_allowed($context)) {
    throw new moodle_exception('contextnotallowed', 'core_contentbank');
}
if (data_submitted() && confirm_sesskey()) {
    $do = optional_param('do', '', PARAM_ALPHA);
    try {
        $content = $cb->get_content_from_id(required_param('cid', PARAM_INT));
        if ((int) $content->get_content()->contextid === (int) $context->id) {
            $type = $content->get_content_type_instance();
            if ($do === 'del' && $type->can_delete($content)) {
                $type->delete_content($content);
                redirect($PAGE->url, 'Đã xoá nội dung.', null, \core\output\notification::NOTIFY_SUCCESS);
            } else if ($do === 'rename' && $type->can_manage($content)) {
                $content->set_name(optional_param('name', $content->get_name(), PARAM_TEXT));
                redirect($PAGE->url, 'Đã đổi tên.', null, \core\output\notification::NOTIFY_SUCCESS);
            }
        }
    } catch (moodle_exception $e) {
        redirect($PAGE->url, 'Không thực hiện được: ' . $e->getMessage());
    }
    redirect($PAGE->url);
}
$items = $cb->search_contents(optional_param('q', '', PARAM_TEXT) ?: null, $context->id);
$u = fn(string $p, array $q = []) => s((new moodle_url($p, $q))->out(false));
echo $OUTPUT->header();
echo edt_manage_head('Kho nội dung', 'Bài H5P và nội dung tương tác dùng lại được trong khoá. Chèn vào bài học bằng hoạt động H5P.');
?>
<form method="get" style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px">
<input class="mg__q" style="margin:0" name="q" value="<?php echo s(optional_param('q', '', PARAM_TEXT)); ?>" placeholder="Tìm theo tên">
<button class="mg__b">Tìm</button>
<a class="mg__b pri" href="<?php echo $u('/contentbank/index.php', ['contextid' => $context->id]); ?>">Tải nội dung lên</a></form>
<?php if (!$items) : ?><p class="mg__empty">Chưa có nội dung nào. Bấm <b>Tải nội dung lên</b> để thêm tệp H5P.</p><?php else : ?>
<table class="mg__t"><tr><th>Tên</th><th>Loại</th><th>Ngày tạo</th><th></th></tr>
<?php foreach ($items as $c) :
    $type = $c->get_content_type_instance();
    $canmanage = $type->can_manage($c);
    $file = $c->get_file();
    ?>
<tr><td><form method="post" style="display:flex;gap:6px"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="rename"><input type="hidden" name="cid" value="<?php echo (int) $c->get_id(); ?>">
<input class="mg__gi" style="width:100%;text-align:left" name="name" value="<?php echo s($c->get_name()); ?>" <?php echo $canmanage ? '' : 'readonly'; ?>><?php echo $canmanage ? '<button class="mg__b">Lưu tên</button>' : ''; ?></form></td>
<td><span class="mg__chip"><?php echo s(get_string('pluginname', $c->get_content_type())); ?></span><?php echo $file ? ' <small>' . display_size($file->get_filesize()) . '</small>' : ''; ?></td>
<td><?php echo userdate($c->get_content()->timecreated, '%d/%m/%Y'); ?></td>
<td><a class="mg__b pri" href="<?php echo $u('/contentbank/view.php', ['id' => $c->get_id()]); ?>">Xem</a>
<?php if ($type->can_delete($c)) : ?><form method="post" style="display:inline" onsubmit="return confirm('Xoá nội dung này? Hoạt động đang dùng nó có thể báo lỗi.')"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="del"><input type="hidden" name="cid" value="<?php echo (int) $c->get_id(); ?>"><button class="mg__b dan">Xoá</button></form><?php endif; ?></td></tr>
<?php endforeach; ?></table><?php endif; ?>
</div>
<?php
echo $OUTPUT->footer();
