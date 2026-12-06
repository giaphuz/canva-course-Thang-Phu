<?php
// Cài đặt khoá nâng cao: tên viết tắt, danh mục, ngôn ngữ, nhóm, điểm, tệp, hoàn thành, và mã tham gia lớp (tự ghi danh).
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
require_once($CFG->dirroot . '/course/lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/coursesettings.php', 'Cài đặt khoá nâng cao');

$self = $DB->get_record('enrol', ['courseid' => $course->id, 'enrol' => 'self']);
$cats = core_course_category::make_categories_list('moodle/course:create');
$langs = ['' => 'Theo cài đặt của từng người'] + get_string_manager()->get_list_of_translations();
$sizes = [0 => 'Mức tối đa của máy chủ', 1048576 => '1 MB', 5242880 => '5 MB', 10485760 => '10 MB', 52428800 => '50 MB', 104857600 => '100 MB'];
$error = '';

if (data_submitted() && confirm_sesskey()) {
    $short = trim(optional_param('shortname', $course->shortname, PARAM_TEXT));
    if ($short === '' || $DB->record_exists_select('course', 'shortname = ? AND id <> ?', [$short, $course->id])) {
        $error = 'Tên viết tắt đang trống hoặc trùng với khoá khác.';
    } else {
        $upd = (object) [
            'id' => $course->id,
            'shortname' => $short,
            'idnumber' => trim(optional_param('idnumber', '', PARAM_RAW_TRIMMED)),
            'lang' => optional_param('lang', '', PARAM_LANG),
            'groupmode' => optional_param('groupmode', 0, PARAM_INT),
            'groupmodeforce' => optional_param('groupmodeforce', 0, PARAM_BOOL),
            'showgrades' => optional_param('showgrades', 0, PARAM_BOOL),
            'showreports' => optional_param('showreports', 0, PARAM_BOOL),
            'showactivitydates' => optional_param('showactivitydates', 0, PARAM_BOOL),
            'enablecompletion' => optional_param('enablecompletion', 0, PARAM_BOOL),
            'newsitems' => max(0, min(10, optional_param('newsitems', 0, PARAM_INT))),
            'maxbytes' => optional_param('maxbytes', 0, PARAM_INT),
        ];
        $cat = optional_param('category', 0, PARAM_INT);
        if ($cat && isset($cats[$cat])) {
            $upd->category = $cat;
        }
        update_course($upd);
        if ($self) {
            $en = optional_param('selfenable', 0, PARAM_BOOL);
            $DB->update_record('enrol', (object) [
                'id' => $self->id, 'status' => $en ? ENROL_INSTANCE_ENABLED : ENROL_INSTANCE_DISABLED,
                'password' => trim(optional_param('selfkey', '', PARAM_RAW_TRIMMED)),
                'customint3' => max(0, optional_param('selfmax', 0, PARAM_INT)), 'timemodified' => time(),
            ]);
        }
        redirect($PAGE->url, 'Đã lưu cài đặt khoá.', null, \core\output\notification::NOTIFY_SUCCESS);
    }
}
$c = $DB->get_record('course', ['id' => $course->id], '*', MUST_EXIST);
$sel = function (string $name, array $opts, $cur) {
    $h = '<select name="' . $name . '">';
    foreach ($opts as $k => $l) {
        $h .= '<option value="' . s((string) $k) . '"' . ((string) $cur === (string) $k ? ' selected' : '') . '>' . s($l) . '</option>';
    }
    return $h . '</select>';
};
$yn = [1 => 'Có', 0 => 'Không'];
echo $OUTPUT->header();
echo edt_manage_head('Cài đặt khoá nâng cao', 'Những thiết lập ít khi đổi nhưng quan trọng. Tên khoá, ngày học và mô tả chỉnh ở <a href="' . s((new moodle_url('/local/edtech/customize.php', ['tab' => 'site']))->out(false)) . '">Tên, ngày, đăng ký</a>.');
if ($error !== '') {
    echo '<p class="mg__chip bad" style="padding:8px 14px">' . s($error) . '</p>';
}
?>
<form method="post"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
<div class="mg__card"><strong>Nhận diện khoá</strong><div class="mg__g2" style="margin-top:10px">
<label class="mg__fl">Tên viết tắt<input name="shortname" value="<?php echo s($c->shortname); ?>" required></label>
<label class="mg__fl">Mã khoá (tuỳ chọn)<input name="idnumber" value="<?php echo s($c->idnumber); ?>"></label>
<label class="mg__fl">Danh mục<?php echo $sel('category', $cats, $c->category); ?></label>
<label class="mg__fl">Ngôn ngữ cố định cho khoá<?php echo $sel('lang', $langs, $c->lang); ?></label>
</div></div>
<div class="mg__card"><strong>Học viên nhìn thấy gì</strong><div class="mg__g2" style="margin-top:10px">
<label class="mg__fl">Cho học viên xem điểm của mình<?php echo $sel('showgrades', $yn, $c->showgrades); ?></label>
<label class="mg__fl">Cho học viên xem báo cáo hoạt động<?php echo $sel('showreports', $yn, $c->showreports); ?></label>
<label class="mg__fl">Hiện ngày mở/hạn trên từng hoạt động<?php echo $sel('showactivitydates', $yn, $c->showactivitydates); ?></label>
<label class="mg__fl">Theo dõi hoàn thành hoạt động<?php echo $sel('enablecompletion', $yn, $c->enablecompletion); ?></label>
<label class="mg__fl">Số tin thông báo hiện ở đầu khoá (0 là ẩn)<input type="number" min="0" max="10" name="newsitems" value="<?php echo (int) $c->newsitems; ?>"></label>
<label class="mg__fl">Dung lượng tệp tối đa<?php echo $sel('maxbytes', $sizes + [(int) $c->maxbytes => $c->maxbytes ? display_size($c->maxbytes) : ''], $c->maxbytes); ?></label>
</div></div>
<div class="mg__card"><strong>Nhóm</strong><div class="mg__g2" style="margin-top:10px">
<label class="mg__fl">Chế độ nhóm mặc định<?php echo $sel('groupmode', [0 => 'Không chia nhóm', 1 => 'Các nhóm tách biệt', 2 => 'Các nhóm thấy nhau'], $c->groupmode); ?></label>
<label class="mg__fl">Áp chế độ này cho mọi hoạt động<?php echo $sel('groupmodeforce', $yn, $c->groupmodeforce); ?></label>
</div></div>
<?php if ($self) : ?>
<div class="mg__card"><strong>Học viên tự tham gia lớp</strong><div class="mg__g2" style="margin-top:10px">
<label class="mg__fl">Cho tự ghi danh<?php echo $sel('selfenable', $yn, $self->status == ENROL_INSTANCE_ENABLED ? 1 : 0); ?></label>
<label class="mg__fl">Mã tham gia (để trống là không cần mã)<input name="selfkey" value="<?php echo s((string) $self->password); ?>"></label>
<label class="mg__fl">Số học viên tối đa (0 là không giới hạn)<input type="number" min="0" name="selfmax" value="<?php echo (int) $self->customint3; ?>"></label>
</div></div>
<?php endif; ?>
<button class="mg__b pri" style="padding:10px 22px">Lưu</button>
<a class="mg__b" href="<?php echo s((new moodle_url('/course/edit.php', ['id' => $course->id]))->out(false)); ?>">Mở trang cài đặt đầy đủ của Moodle</a>
</form></div>
<?php
echo $OUTPUT->footer();
