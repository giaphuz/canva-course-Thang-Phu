<?php
// Tạo tài khoản: một người (nhập tay) hoặc cả danh sách từ file CSV. Quản trị viên chọn vai trò và ghi danh luôn vào khoá.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
require_once($CFG->dirroot . '/user/lib.php');

use local_edtech\local\state;

[$course, $context] = edt_manage_setup('/local/edtech/newusers.php', 'Tạo tài khoản', true);

// File CSV mẫu để tải về.
if (optional_param('sample', 0, PARAM_BOOL)) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="mau-tai-khoan.csv"');
    echo "\xEF\xBB\xBF" . "email,ho,ten,mat_khau,vai_tro\r\nnguyenvana@gmail.com,Nguyễn Văn,An,,học viên\r\ntranthib@gmail.com,Trần Thị,Bình,MatKhau123,giáo viên\r\n";
    exit;
}

/** Sinh mật khẩu ngẫu nhiên đủ mạnh theo chính sách mặc định của Moodle. */
$genpass = function (): string {
    $a = 'abcdefghijkmnpqrstuvwxyz';
    $b = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
    $c = '23456789';
    $s = '*-#';
    $pw = $a[random_int(0, strlen($a) - 1)] . $b[random_int(0, strlen($b) - 1)] . $c[random_int(0, strlen($c) - 1)] . $s[random_int(0, strlen($s) - 1)];
    $all = $a . $b . $c;
    for ($i = 0; $i < 6; $i++) {
        $pw .= $all[random_int(0, strlen($all) - 1)];
    }
    return str_shuffle($pw);
};

/**
 * Tạo một tài khoản và ghi danh. Trả về [trạng thái, ghi chú, mật khẩu].
 * Trạng thái: ok | skip | err.
 */
$make = function (string $email, string $last, string $first, string $pass, string $role, bool $enrol) use ($DB, $CFG, $genpass): array {
    $email = trim(core_text::strtolower($email));
    if (!validate_email($email)) {
        return ['err', 'Email không hợp lệ', ''];
    }
    if (trim($first) === '' && trim($last) === '') {
        return ['err', 'Thiếu họ tên', ''];
    }
    if ($DB->record_exists_select('user', 'deleted = 0 AND (LOWER(email) = ? OR username = ?)', [$email, $email])) {
        return ['skip', 'Email đã có tài khoản', ''];
    }
    $generated = $pass === '';
    if ($generated) {
        $pass = $genpass();
    }
    $errmsg = '';
    if (!check_password_policy($pass, $errmsg)) {
        return ['err', 'Mật khẩu chưa đủ mạnh: ' . strip_tags($errmsg), ''];
    }
    $user = (object) ['username' => $email, 'auth' => 'manual', 'confirmed' => 1, 'mnethostid' => $CFG->mnet_localhost_id, 'email' => $email,
        'firstname' => trim($first) !== '' ? trim($first) : trim($last), 'lastname' => trim($first) !== '' ? trim($last) : '.',
        'password' => $pass, 'lang' => $CFG->lang, 'timecreated' => time(), 'timemodified' => time()];
    $id = user_create_user($user, true, false);
    $user->id = $id;
    set_user_preference('auth_forcepasswordchange', 1, $id);
    $teacher = $role === 'teacher';
    $st = state::get($id);
    $st->role = $teacher ? 'teacher' : 'student';
    $st->rolestatus = 'approved';
    state::save($st);
    if (class_exists('\local_edtech\local\verify')) {
        \local_edtech\local\verify::mark($id, true);
    }
    $note = 'Đã tạo';
    if ($enrol) {
        $note .= \local_edtech\observer::enrol($id, $teacher ? 'teacher' : 'student') ? ' và ghi danh vào khoá' : ' (chưa ghi danh được)';
    }
    return ['ok', $note, $generated ? $pass : '(mật khẩu bạn đặt)'];
};

$tab = optional_param('tab', 'one', PARAM_ALPHA);
$results = [];
$error = '';
if (data_submitted() && confirm_sesskey()) {
    $enrol = optional_param('enrol', 0, PARAM_BOOL);
    if ($tab === 'one') {
        $role = optional_param('role', 'student', PARAM_ALPHA) === 'teacher' ? 'teacher' : 'student';
        $results[] = [optional_param('email', '', PARAM_RAW_TRIMMED)] + $make(optional_param('email', '', PARAM_RAW_TRIMMED), optional_param('last', '', PARAM_TEXT),
            optional_param('first', '', PARAM_TEXT), optional_param('pass', '', PARAM_RAW), $role, $enrol);
    } else if (!empty($_FILES['csv']['tmp_name']) && (is_uploaded_file($_FILES['csv']['tmp_name']) || (defined('CLI_SCRIPT') && CLI_SCRIPT))) {
        $raw = file_get_contents($_FILES['csv']['tmp_name']);
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', (string) $raw);
        if (!mb_check_encoding($raw, 'UTF-8')) {
            $raw = mb_convert_encoding($raw, 'UTF-8', 'Windows-1258');
        }
        $lines = preg_split('/\r\n|\r|\n/', trim($raw));
        $delim = substr_count($lines[0] ?? '', ';') > substr_count($lines[0] ?? '', ',') ? ';' : ',';
        $rows = array_map(fn($l) => str_getcsv($l, $delim), array_filter($lines, fn($l) => trim($l) !== ''));
        $map = ['email' => 0, 'last' => 1, 'first' => 2, 'pass' => 3, 'role' => 4];
        $alias = ['email' => 'email', 'ho' => 'last', 'lastname' => 'last', 'họ' => 'last', 'ten' => 'first', 'tên' => 'first', 'firstname' => 'first',
            'mat_khau' => 'pass', 'matkhau' => 'pass', 'password' => 'pass', 'mật khẩu' => 'pass', 'vai_tro' => 'role', 'vaitro' => 'role', 'role' => 'role', 'vai trò' => 'role'];
        $head = array_map(fn($h) => core_text::strtolower(trim($h)), $rows[0] ?? []);
        if (in_array('email', $head, true)) {
            $map = [];
            foreach ($head as $i => $h) {
                if (isset($alias[$h])) {
                    $map[$alias[$h]] = $i;
                }
            }
            array_shift($rows);
        }
        if (count($rows) > 500) {
            $error = 'File có quá 500 dòng. Hãy chia nhỏ rồi nhập từng phần.';
        } else if (!isset($map['email'])) {
            $error = 'Không tìm thấy cột email. Dòng đầu cần có tên cột, ví dụ: email,ho,ten,mat_khau,vai_tro.';
        } else {
            core_php_time_limit::raise(300);
            foreach ($rows as $r) {
                $get = fn($k) => isset($map[$k], $r[$map[$k]]) ? trim((string) $r[$map[$k]]) : '';
                $rl = core_text::strtolower($get('role'));
                $isteacher = core_text::strpos($rl, 'giáo') !== false || core_text::strpos($rl, 'giao vien') !== false || core_text::strpos($rl, 'teacher') !== false;
                $results[] = [$get('email')] + $make($get('email'), $get('last'), $get('first'), $get('pass'), $isteacher ? 'teacher' : 'student', $enrol);
            }
        }
    } else {
        $error = 'Chưa chọn file CSV.';
    }
}

$u = fn(array $q) => s((new moodle_url('/local/edtech/newusers.php', $q))->out(false));
echo $OUTPUT->header();
echo edt_manage_head('Tạo tài khoản', 'Tạo từng người hoặc nhập cả danh sách từ file CSV. Tài khoản được xác nhận sẵn và đổi mật khẩu ở lần đăng nhập đầu.');
?>
<nav class="mg__tabs"><a class="<?php echo $tab === 'one' ? 'on' : ''; ?>" href="<?php echo $u(['tab' => 'one']); ?>">Tạo một tài khoản</a>
<a class="<?php echo $tab === 'csv' ? 'on' : ''; ?>" href="<?php echo $u(['tab' => 'csv']); ?>">Nhập từ file CSV</a></nav>
<?php if ($error !== '') : ?><p class="mg__chip bad" style="padding:8px 14px"><?php echo s($error); ?></p><?php endif; ?>
<?php if ($tab === 'one') : ?>
<form method="post" class="mg__card"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="tab" value="one">
<div class="mg__g2">
<label class="mg__fl">Email (cũng là tên đăng nhập)<input type="email" name="email" required></label>
<label class="mg__fl">Họ và tên đệm<input name="last" placeholder="Nguyễn Văn" required></label>
<label class="mg__fl">Tên<input name="first" placeholder="An" required></label>
<label class="mg__fl">Mật khẩu (để trống để tự tạo)<input name="pass" autocomplete="new-password"></label>
<label class="mg__fl">Vai trò<select name="role"><option value="student">Học viên</option><option value="teacher">Giáo viên</option></select></label>
</div>
<p><label><input type="checkbox" name="enrol" value="1" checked> Ghi danh luôn vào khoá <b><?php echo s(format_string($course->shortname)); ?></b></label></p>
<button class="mg__b pri">Tạo tài khoản</button></form>
<?php else : ?>
<form method="post" enctype="multipart/form-data" class="mg__card"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="tab" value="csv">
<p>File CSV (UTF-8, tối đa 500 dòng) có các cột: <b>email, ho, ten, mat_khau, vai_tro</b>. Cột <i>mat_khau</i> để trống thì tự tạo mật khẩu; <i>vai_tro</i> ghi "học viên" hoặc "giáo viên" (trống là học viên).
 <a href="<?php echo $u(['sample' => 1]); ?>">Tải file mẫu</a></p>
<input type="file" name="csv" accept=".csv,text/csv" required>
<p><label><input type="checkbox" name="enrol" value="1" checked> Ghi danh luôn vào khoá <b><?php echo s(format_string($course->shortname)); ?></b></label></p>
<button class="mg__b pri">Nhập danh sách</button></form>
<?php endif; ?>
<?php if ($results) :
    $names = ['ok' => ['Đã tạo', 'ok'], 'skip' => ['Bỏ qua', 'warn'], 'err' => ['Lỗi', 'bad']];
    ?>
<div class="mg__card"><strong>Kết quả</strong> <small>(lưu lại mật khẩu ngay: trang này không hiện lại)</small>
<table class="mg__t"><tr><th>Email</th><th>Kết quả</th><th>Ghi chú</th><th>Mật khẩu</th></tr>
<?php foreach ($results as [$em, $st, $note, $pw]) : ?>
<tr><td><?php echo s($em); ?></td><td><span class="mg__chip <?php echo $names[$st][1]; ?>"><?php echo $names[$st][0]; ?></span></td><td><?php echo s($note); ?></td><td><code><?php echo s($pw); ?></code></td></tr>
<?php endforeach; ?></table></div>
<?php endif; ?>
</div>
<?php
echo $OUTPUT->footer();
