<?php
// Hộp tin nhắn: danh sách cuộc trò chuyện bên trái, nội dung và ô trả lời bên phải; nhắn tin mới cho bất kỳ học viên nào.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/messages.php', 'Tin nhắn');
if (empty($CFG->messaging)) {
    throw new moodle_exception('disabled', 'message');
}
$conv = optional_param('c', 0, PARAM_INT);
$to = optional_param('to', 0, PARAM_INT);

if (data_submitted() && confirm_sesskey()) {
    $text = trim(optional_param('text', '', PARAM_TEXT));
    $cid = optional_param('c', 0, PARAM_INT);
    if (!$cid && $to && $to != $USER->id && $DB->record_exists('user', ['id' => $to, 'deleted' => 0])) {
        $existing = \core_message\api::get_conversation_between_users([$USER->id, $to]);
        $cid = $existing ?: \core_message\api::create_conversation(\core_message\api::MESSAGE_CONVERSATION_TYPE_INDIVIDUAL, [$USER->id, $to])->id;
    }
    if ($cid && $text !== '') {
        \core_message\api::send_message_to_conversation($USER->id, (int) $cid, $text, FORMAT_MOODLE);
    }
    redirect(new moodle_url('/local/edtech/messages.php', ['c' => $cid]));
}
$convs = \core_message\api::get_conversations($USER->id, 0, 50);
if ($to && !$conv) {
    $found = \core_message\api::get_conversation_between_users([$USER->id, $to]);
    $conv = $found ?: 0;
}
$thread = null;
$title = '';
if ($conv) {
    \core_message\api::mark_all_messages_as_read($USER->id, $conv);
    $thread = \core_message\api::get_conversation_messages($USER->id, $conv, 0, 60, 'timecreated DESC');
    $thread['messages'] = array_reverse($thread['messages'] ?? []);
    foreach ($convs as $cv) {
        if ((int) $cv->id === $conv) {
            $title = $cv->name;
        }
    }
}
$people = get_enrolled_users($context, '', 0, 'u.id,u.firstname,u.lastname,u.firstnamephonetic,u.lastnamephonetic,u.middlename,u.alternatename', 'u.lastname,u.firstname');
unset($people[$USER->id]);
$ts = fn($t) => userdate($t, '%d/%m %H:%M');
echo $OUTPUT->header();
echo edt_manage_head('Tin nhắn', 'Nhắn riêng với học viên. Học viên nhận được thông báo trong Moodle.');
?>
<style>
.msg{display:grid;grid-template-columns:300px 1fr;gap:12px;align-items:start}
.msg__l{display:grid;gap:6px;max-height:560px;overflow:auto}
.msg__c{display:block;padding:10px 12px;background:#fff;border:1px solid #e3e8fb;border-radius:14px;color:#14173f !important;text-decoration:none !important}
.msg__c.on{border-color:#3a55bd;background:#eef2ff}.msg__c b{display:block;font-weight:900}.msg__c small{color:#7a7fa8;font-weight:700}
.msg__u{display:inline-block;min-width:20px;padding:0 6px;border-radius:999px;background:#3a55bd;color:#fff;font-size:.72rem;text-align:center}
.msg__t{display:grid;gap:8px;max-height:430px;overflow:auto;padding:4px}
.msg__m{max-width:78%;padding:8px 12px;border-radius:16px;background:#fff;border:1px solid #e3e8fb;justify-self:start}
.msg__m.me{justify-self:end;background:#3a55bd;color:#fff;border-color:#3a55bd}.msg__m small{display:block;opacity:.7;font-size:.68rem;margin-top:2px}
@media(max-width:760px){.msg{grid-template-columns:1fr}}
</style>
<div class="msg">
<div>
<form method="post" class="mg__card" style="padding:10px"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
<label class="mg__fl">Nhắn học viên mới
<select name="to" required><option value="">Chọn học viên</option><?php foreach ($people as $p) : ?><option value="<?php echo $p->id; ?>"><?php echo s(fullname($p)); ?></option><?php endforeach; ?></select></label>
<input class="mg__q" style="margin:8px 0 0" name="text" placeholder="Nội dung tin nhắn" required><button class="mg__b pri" style="margin-top:6px">Gửi</button></form>
<div class="msg__l">
<?php if (!$convs) : ?><p class="mg__empty">Chưa có cuộc trò chuyện nào.</p><?php endif; ?>
<?php foreach ($convs as $cv) :
    $last = !empty($cv->messages) ? end($cv->messages) : null;
    $who = $cv->name !== '' && $cv->name !== null ? $cv->name : implode(', ', array_map(fn($m) => $m->fullname, array_filter($cv->members ?? [], fn($m) => $m->id != $USER->id)));
    ?>
<a class="msg__c <?php echo (int) $cv->id === $conv ? 'on' : ''; ?>" href="<?php echo s((new moodle_url('/local/edtech/messages.php', ['c' => $cv->id]))->out(false)); ?>">
<b><?php echo s($who); ?> <?php echo !empty($cv->unreadcount) ? '<span class="msg__u">' . (int) $cv->unreadcount . '</span>' : ''; ?></b>
<small><?php echo $last ? s(core_text::substr(strip_tags($last->text), 0, 60)) : ''; ?></small></a>
<?php endforeach; ?>
</div></div>
<div class="mg__card">
<?php if (!$thread) : ?><p class="mg__empty">Chọn một cuộc trò chuyện, hoặc nhắn học viên mới ở bên trái.</p>
<?php else : ?>
<div class="msg__t">
<?php if (!$thread['messages']) : ?><p class="mg__empty">Chưa có tin nhắn.</p><?php endif; ?>
<?php foreach ($thread['messages'] as $m) : ?>
<div class="msg__m <?php echo (int) $m->useridfrom === (int) $USER->id ? 'me' : ''; ?>"><?php echo s(strip_tags($m->text)); ?><small><?php echo $ts($m->timecreated); ?></small></div>
<?php endforeach; ?></div>
<form method="post" style="margin-top:10px;display:flex;gap:8px"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="c" value="<?php echo $conv; ?>">
<input class="mg__q" style="margin:0;max-width:none;flex:1" name="text" placeholder="Viết trả lời..." required autofocus><button class="mg__b pri">Gửi</button></form>
<?php endif; ?>
</div></div></div>
<?php
echo $OUTPUT->footer();
