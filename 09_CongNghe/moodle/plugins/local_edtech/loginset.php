<?php
// Cách đăng nhập: bật/tắt Google, đăng ký bằng email, yêu cầu xác nhận email. Thay cho "Quản trị > Plugin > Xác thực" và "Dịch vụ OAuth 2".
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/loginset.php', 'Cách đăng nhập', true);

$issuer = \core\oauth2\issuer::get_record(['id' => 1]);
if (data_submitted() && confirm_sesskey()) {
    if ($issuer) {
        $issuer->set('enabled', optional_param('google', 0, PARAM_BOOL));
        $issuer->set('showonloginpage', optional_param('google', 0, PARAM_BOOL) ? 1 : 0);
        $issuer->set('requireconfirmation', optional_param('needconfirm', 0, PARAM_BOOL));
        $issuer->update();
    }
    set_config('selfsignup', optional_param('selfsignup', 0, PARAM_BOOL), 'local_edtech');
    redirect($PAGE->url, 'Đã lưu.', null, \core\output\notification::NOTIFY_SUCCESS);
}
$rows = [
    ['selfsignup', 'Cho phép tự đăng ký', 'Khung Đăng ký trên trang giới thiệu. Tắt để tạm đóng đăng ký.', (bool) get_config('local_edtech', 'selfsignup')],
    ['google', 'Đăng nhập bằng Google', 'Hiện nút Google ở khung đăng nhập.', $issuer && $issuer->get('enabled')],
    ['needconfirm', 'Bắt người dùng Google xác nhận email trước', 'Bật: ai đã đăng ký bằng email nhưng chưa xác nhận sẽ bị Google từ chối. Tắt: Google đã xác minh email nên vào được luôn.', $issuer && $issuer->get('requireconfirmation')],
];
echo $OUTPUT->header();
echo edt_manage_head('Cách đăng nhập', 'Bật hoặc tắt từng cách người dùng vào khoá. Bấm Lưu để áp dụng.');
?>
<form method="post" class="mg__card"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
<?php foreach ($rows as [$name, $label, $desc, $on]) : ?>
<div class="mg__sw"><div><strong><?php echo s($label); ?></strong><p><?php echo s($desc); ?></p></div>
<input type="checkbox" name="<?php echo $name; ?>" value="1" <?php echo $on ? 'checked' : ''; ?> style="width:22px;height:22px" aria-label="<?php echo s($label); ?>"></div>
<?php endforeach; ?>
<p style="margin-top:12px"><button class="mg__b pri">Lưu</button></p></form></div>
<?php
echo $OUTPUT->footer();
