<?php
// Sửa hồ sơ: người dùng sửa của mình, quản trị viên sửa của bất kỳ ai. Gửi email đặt lại mật khẩu bằng một nút.
require_once(__DIR__ . '/../../config.php');
require_once($CFG->dirroot . '/user/lib.php');
require_once($CFG->dirroot . '/login/lib.php');

require_login();
$id = optional_param('id', $USER->id, PARAM_INT);
$self = (int) $id === (int) $USER->id;
if (!$self) {
    require_capability('moodle/user:update', context_system::instance());
}
$user = core_user::get_user($id, '*', MUST_EXIST);
$PAGE->set_url(new moodle_url('/local/edtech/edituser.php', ['id' => $id]));
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Sửa hồ sơ');
$PAGE->set_heading('Sửa hồ sơ');
$PAGE->requires->css(new moodle_url('/local/edtech/manage.css', ['v' => filemtime(__DIR__ . '/manage.css')]));
$back = $self ? new moodle_url('/local/edtech/profile.php') : new moodle_url('/local/edtech/users.php');

$msg = '';
if (data_submitted() && confirm_sesskey()) {
    if (optional_param('resetpw', 0, PARAM_BOOL) && $user->auth === 'email' || optional_param('resetpw', 0, PARAM_BOOL) && $user->auth === 'manual') {
        [$status, $notice] = core_login_process_password_reset($user->username, null);
        $msg = $status === 'emailresetconfirmationsent' ? 'Đã gửi email đặt lại mật khẩu tới ' . $user->email . '.' : strip_tags((string) $notice);
    } else {
        $upd = (object) ['id' => $id];
        foreach (['firstname', 'lastname', 'city', 'phone2', 'department', 'institution'] as $f) {
            $upd->$f = clean_param(optional_param($f, '', PARAM_TEXT), PARAM_TEXT);
        }
        $upd->description = optional_param('description', '', PARAM_TEXT);
        $upd->descriptionformat = FORMAT_PLAIN;
        if (!$self || has_capability('moodle/user:update', context_system::instance())) {
            $email = optional_param('email', $user->email, PARAM_EMAIL);
            if ($email && $email !== $user->email && !$DB->record_exists_select('user', 'LOWER(email) = LOWER(:e) AND id <> :i AND deleted = 0', ['e' => $email, 'i' => $id])) {
                $upd->email = $email;
            }
        }
        if ($upd->firstname !== '' && $upd->lastname !== '') {
            user_update_user($upd, false, true);
            $msg = 'Đã lưu.';
        } else {
            $msg = 'Cần nhập họ và tên.';
        }
    }
    $user = core_user::get_user($id, '*', MUST_EXIST);
}
require_once(__DIR__ . '/manage_lib.php');
echo $OUTPUT->header();
echo '<div class="mg"><a class="mg__back" href="' . s($back->out(false)) . '">&larr; Quay lại</a><h2>Sửa hồ sơ</h2>';
if ($msg) {
    echo '<div class="mg__card" style="border-color:#3a55bd"><strong>' . s($msg) . '</strong></div>';
}
$canemail = !$self || is_siteadmin();
$f = fn($n, $l, $v, $ro = false) => '<label class="mg__fl">' . s($l) . '<input type="text" name="' . $n . '" value="' . s($v) . '"' . ($ro ? ' readonly' : '') . '></label>';
?>
<form method="post" class="mg__card"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
<div class="mg__g2">
<?php echo $f('firstname', 'Tên', $user->firstname), $f('lastname', 'Họ', $user->lastname);
echo '<label class="mg__fl">Email<input type="email" name="email" value="' . s($user->email) . '"' . ($canemail ? '' : ' readonly') . '></label>';
echo $f('city', 'Thành phố', $user->city), $f('institution', 'Trường', $user->institution), $f('department', 'Lớp, khoa', $user->department), $f('phone2', 'Điện thoại', $user->phone2); ?>
<label class="mg__fl" style="grid-column:1/-1">Giới thiệu bản thân<textarea name="description" rows="3"><?php echo s(strip_tags($user->description)); ?></textarea></label>
</div>
<p><button class="mg__b pri">Lưu</button></p></form>
<?php if (in_array($user->auth, ['email', 'manual'], true)) : ?>
<form method="post" class="mg__card"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="resetpw" value="1">
<strong>Mật khẩu</strong><p class="mg__lead">Gửi email cho <?php echo s($user->email); ?> kèm liên kết đặt mật khẩu mới.</p><button class="mg__b">Gửi email đặt lại mật khẩu</button></form>
<?php else : ?><p class="mg__lead">Tài khoản này đăng nhập bằng Google nên không có mật khẩu riêng.</p><?php endif; ?>
</div>
<?php
echo $OUTPUT->footer();
