<?php
// Mọi cài đặt Moodle trong một chỗ: thẻ theo nhóm, gõ từ khoá để lọc. Thay cho menu Quản trị nhiều tầng.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
require_once($CFG->libdir . '/adminlib.php');
[$course, $context] = edt_manage_setup('/local/edtech/allsettings.php', 'Mọi cài đặt', true);

$root = admin_get_root(true, false);
$groups = [];
$walk = function ($node, string $path) use (&$walk, &$groups) {
    foreach ($node->children as $c) {
        if ($c instanceof admin_category) {
            $walk($c, $path === '' ? $c->visiblename : $path . ' › ' . $c->visiblename);
        } else if (($c instanceof admin_settingpage || $c instanceof admin_externalpage) && !$c->hidden && $c->check_access()) {
            $url = $c instanceof admin_settingpage ? new moodle_url('/admin/settings.php', ['section' => $c->name]) : new moodle_url($c->url);
            $groups[$path === '' ? 'Khác' : $path][] = [$c->visiblename, $url->out(false)];
        }
    }
};
$walk($root, '');
$top = [];
foreach ($groups as $path => $items) {
    $top[explode(' › ', $path)[0]][$path] = $items;
}
// Các cài đặt hay dùng nhất, đặt tên bằng tiếng Việt thường; chỉ hiện nếu trang đó có thật và được phép vào.
$common = ['frontpagesettings' => 'Tên và mô tả trang web', 'outgoingmailconfig' => 'Email gửi đi (SMTP)', 'langsettings' => 'Ngôn ngữ',
    'locationsettings' => 'Múi giờ và quốc gia', 'manageauths' => 'Cách đăng nhập', 'sitepolicies' => 'Mật khẩu và bảo mật',
    'managemessageoutputs' => 'Thông báo gửi qua đâu', 'themesettings' => 'Giao diện chung', 'maintenancemode' => 'Chế độ bảo trì',
    'purgecaches' => 'Xoá bộ nhớ đệm', 'pluginsoverview' => 'Các plugin đang cài', 'backupgeneralsettings' => 'Sao lưu mặc định'];
$quick = [];
foreach ($common as $sec => $label) {
    $node = $root->locate($sec);
    if ($node && !$node->hidden && $node->check_access()) {
        $quick[] = [$label, $node instanceof admin_settingpage ? (new moodle_url('/admin/settings.php', ['section' => $sec]))->out(false) : (new moodle_url($node->url))->out(false)];
    }
}
echo $OUTPUT->header();
echo edt_manage_head('Mọi cài đặt', 'Gõ từ khoá để lọc, ví dụ "đăng nhập", "email", "điểm", "giao diện".');
?>
<?php if ($quick) : ?><div class="mg__card"><strong>Hay dùng</strong><div class="mg__pills"><?php foreach ($quick as [$n, $u]) : ?><a class="mg__b pri" href="<?php echo s($u); ?>"><?php echo s($n); ?></a><?php endforeach; ?></div></div><?php endif; ?>
<input class="mg__q" id="mgq" type="search" placeholder="Tìm cài đặt..." aria-label="Tìm cài đặt" autofocus>
<?php foreach ($top as $name => $subs) : ?>
<details class="mg__card mg__g" open><summary><strong><?php echo s($name); ?></strong></summary>
<?php foreach ($subs as $path => $items) : ?>
<div class="mg__sub"><?php if (strpos($path, ' › ') !== false) : ?><small><?php echo s(substr($path, strlen($name) + 3)); ?></small><?php endif; ?>
<div class="mg__pills"><?php foreach ($items as [$n, $u]) : ?><a class="mg__b" href="<?php echo s($u); ?>"><?php echo s($n); ?></a><?php endforeach; ?></div></div>
<?php endforeach; ?></details>
<?php endforeach; ?>
<style>.mg__pills{display:flex;flex-wrap:wrap;gap:6px;margin:6px 0 10px}.mg__sub small{color:#7a7fa8;font-weight:800}.mg__g summary{cursor:pointer;margin-bottom:6px}.mg__b[hidden]{display:none}</style>
<script>
document.getElementById('mgq').addEventListener('input',function(e){
  var v=e.target.value.toLowerCase();
  document.querySelectorAll('.mg__pills a').forEach(function(a){a.hidden=v&&a.textContent.toLowerCase().indexOf(v)<0;});
  document.querySelectorAll('.mg__g').forEach(function(d){var any=d.querySelector('.mg__pills a:not([hidden])');d.hidden=!any;if(v&&any)d.open=true;});
});
</script></div>
<?php
echo $OUTPUT->footer();
