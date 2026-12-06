<?php
// Người dùng: tìm, xác nhận, khoá/mở khoá, mở hồ sơ. Thay cho "Quản trị > Thành viên > Danh sách người dùng".
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/users.php', 'Người dùng', true);

$do = optional_param('do', '', PARAM_ALPHA);
$uid = optional_param('uid', 0, PARAM_INT);
if ($do && $uid && confirm_sesskey() && $uid !== (int) $USER->id) {
    $target = $DB->get_record('user', ['id' => $uid, 'deleted' => 0], '*', MUST_EXIST);
    if (!is_siteadmin($target)) {
        if ($do === 'confirm') {
            $DB->set_field('user', 'confirmed', 1, ['id' => $uid]);
        } else if ($do === 'suspend' || $do === 'unsuspend') {
            $DB->set_field('user', 'suspended', $do === 'suspend' ? 1 : 0, ['id' => $uid]);
            if ($do === 'suspend') {
                \core\session\manager::destroy_user_sessions($uid);
            }
        }
    }
    redirect($PAGE->url);
}
$q = optional_param('q', '', PARAM_TEXT);
$sql = "deleted = 0 AND id <> :guest";
$params = ['guest' => $CFG->siteguest];
if ($q !== '') {
    $sql .= " AND (" . $DB->sql_like('email', ':q1', false) . " OR " . $DB->sql_like($DB->sql_concat('firstname', "' '", 'lastname'), ':q2', false) . " OR " . $DB->sql_like('username', ':q3', false) . ")";
    $params += ['q1' => "%$q%", 'q2' => "%$q%", 'q3' => "%$q%"];
}
$users = $DB->get_records_select('user', $sql, $params, 'timecreated DESC', 'id,username,firstname,lastname,email,auth,confirmed,suspended,lastaccess,timecreated', 0, 100);
$authname = ['email' => 'Email và mật khẩu', 'oauth2' => 'Google', 'manual' => 'Tạo tay'];
echo $OUTPUT->header();
echo edt_manage_head('Người dùng', 'Tối đa 100 người mới nhất. Tìm theo tên hoặc email để thấy người khác.');
?>
<form method="get" class="mg__f"><input class="mg__q" name="q" value="<?php echo s($q); ?>" placeholder="Tìm theo tên, email, tên đăng nhập"> <button class="mg__b pri">Tìm</button>
<a class="mg__b" href="<?php echo s((new moodle_url('/local/edtech/newusers.php'))->out(false)); ?>">Tạo tài khoản</a>
<a class="mg__b" href="<?php echo s((new moodle_url('/local/edtech/newusers.php', ['tab' => 'csv']))->out(false)); ?>">Nhập từ CSV</a></form>
<table class="mg__t"><tr><th>Người dùng</th><th>Đăng nhập bằng</th><th>Tình trạng</th><th>Vào gần nhất</th><th></th></tr>
<?php foreach ($users as $u) :
    $self = (int) $u->id === (int) $USER->id || is_siteadmin($u);
    $act = fn($d, $l, $c = '') => '<a class="mg__b ' . $c . '" href="' . s((new moodle_url($PAGE->url, ['do' => $d, 'uid' => $u->id, 'sesskey' => sesskey()]))->out(false)) . '">' . $l . '</a> ';
    ?>
<tr><td><strong><?php echo s(fullname($u)); ?></strong><br><small><?php echo s($u->email); ?></small></td>
<td><?php echo s($authname[$u->auth] ?? $u->auth); ?></td>
<td><?php echo $u->suspended ? '<span class="mg__chip bad">Đã khoá</span>' : ($u->confirmed ? '<span class="mg__chip ok">Hoạt động</span>' : '<span class="mg__chip warn">Chưa xác nhận email</span>'); ?></td>
<td><?php echo $u->lastaccess ? userdate($u->lastaccess, '%d/%m/%Y') : 'Chưa vào'; ?></td>
<td><?php
if (!$self) {
    echo !$u->confirmed ? $act('confirm', 'Xác nhận', 'pri') : '';
    echo $u->suspended ? $act('unsuspend', 'Mở khoá') : $act('suspend', 'Khoá', 'dan');
}
?><a class="mg__b" href="<?php echo s((new moodle_url('/local/edtech/edituser.php', ['id' => $u->id]))->out(false)); ?>">Sửa hồ sơ</a></td></tr>
<?php endforeach; ?></table></div>
<?php
echo $OUTPUT->footer();
