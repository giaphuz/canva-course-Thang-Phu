<?php
// Gửi thông báo cho cả lớp (hoặc chỉ học viên chưa vào học gần đây) bằng một form.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/announce.php', 'Gửi thông báo');

$students = get_enrolled_users($context, 'moodle/course:isincompletionreports', 0, 'u.*');
$msg = '';
if (data_submitted() && confirm_sesskey()) {
    $subject = trim(optional_param('subject', '', PARAM_TEXT));
    $body = trim(optional_param('body', '', PARAM_TEXT));
    $who = optional_param('who', 'all', PARAM_ALPHA);
    if ($subject === '' || $body === '') {
        $msg = 'Cần nhập tiêu đề và nội dung.';
    } else {
        $n = 0;
        foreach ($students as $u) {
            if ($who === 'idle' && $u->lastaccess > strtotime('-7 days')) {
                continue;
            }
            $m = new \core\message\message();
            $m->component = 'moodle';
            $m->name = 'instantmessage';
            $m->userfrom = $USER;
            $m->userto = $u;
            $m->subject = $subject;
            $m->fullmessage = $body;
            $m->fullmessageformat = FORMAT_PLAIN;
            $m->fullmessagehtml = '<p>' . nl2br(s($body)) . '</p>';
            $m->smallmessage = $subject;
            $m->notification = 1;
            $m->courseid = $course->id;
            $m->contexturl = (new moodle_url('/local/edtech/home.php'))->out(false);
            $m->contexturlname = 'Vào học';
            message_send($m);
            $n++;
        }
        $msg = "Đã gửi cho $n học viên.";
    }
}
echo $OUTPUT->header();
echo edt_manage_head('Gửi thông báo', 'Học viên nhận ở chuông thông báo trên web và qua email nếu họ bật.');
if ($msg) {
    echo '<div class="mg__card" style="border-color:#3a55bd"><strong>' . s($msg) . '</strong></div>';
}
?>
<form method="post" class="mg__card"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
<div class="mg__g2"><label class="mg__fl">Gửi cho<select name="who"><option value="all">Tất cả <?php echo count($students); ?> học viên</option><option value="idle">Chỉ người chưa vào học 7 ngày qua</option></select></label>
<label class="mg__fl">Tiêu đề<input type="text" name="subject" maxlength="120" required></label>
<label class="mg__fl" style="grid-column:1/-1">Nội dung<textarea name="body" rows="5" required></textarea></label></div>
<p><button class="mg__b pri">Gửi</button></p></form></div>
<?php
echo $OUTPUT->footer();
