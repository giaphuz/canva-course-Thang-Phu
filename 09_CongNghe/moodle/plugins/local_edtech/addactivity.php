<?php
// Thêm hoạt động mới: chọn loại bằng thẻ lớn và module muốn thêm vào, rồi mở đúng form tạo của Moodle.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/addactivity.php', 'Thêm hoạt động');

$types = [
    ['page', 'Trang bài học', 'Chữ, ảnh, video nhúng: một bài đọc.', 'file-text'],
    ['interactivevideo', 'Video tương tác', 'Video có câu hỏi và điểm dừng.', 'play'],
    ['quiz', 'Bài kiểm tra', 'Trắc nghiệm, chấm điểm tự động.', 'brain'],
    ['assign', 'Bài tập nộp bài', 'Học viên nộp file hoặc chữ, giáo viên chấm.', 'pencil-ruler'],
    ['checklist', 'Phiếu tự kiểm tra', 'Danh sách việc để học viên tự tick.', 'list-checks'],
    ['forum', 'Diễn đàn', 'Hỏi đáp, thảo luận, khoe sản phẩm.', 'message-circle'],
    ['feedback', 'Khảo sát', 'Thu ý kiến học viên.', 'chart-column'],
    ['choice', 'Bình chọn', 'Một câu hỏi, chọn một đáp án.', 'target'],
    ['scorm', 'Gói SCORM', 'Tải gói bài học SCORM có sẵn.', 'graduation-cap'],
    ['h5pactivity', 'Bài H5P', 'Nội dung tương tác H5P.', 'sparkles'],
    ['resource', 'Tệp', 'Cho tải một file PDF, ảnh, tài liệu.', 'book-open'],
    ['url', 'Liên kết', 'Dẫn tới một trang web bên ngoài.', 'arrow-right'],
];
$have = $DB->get_fieldset_select('modules', 'name', 'visible = 1');
$sections = [];
foreach (get_fast_modinfo($course)->get_section_info_all() as $sec) {
    if (!method_exists($sec, 'is_delegated') || !$sec->is_delegated()) {
        $sections[$sec->section] = get_section_name($course, $sec);
    }
}
$sel = optional_param('section', 1, PARAM_INT);
echo $OUTPUT->header();
echo edt_manage_head('Thêm hoạt động', 'Chọn module muốn thêm vào, rồi bấm loại hoạt động. Moodle sẽ mở form tạo đúng loại đó.');
?>
<div style="display:none"><?php echo $OUTPUT->render_from_template('local_edtech/icons', []); ?></div>
<form method="get" class="mg__card"><label class="mg__fl" style="max-width:420px">Thêm vào module
<select name="section" onchange="this.form.submit()"><?php foreach ($sections as $n => $name) : ?><option value="<?php echo $n; ?>" <?php echo (int) $n === $sel ? 'selected' : ''; ?>><?php echo s($name); ?></option><?php endforeach; ?></select></label></form>
<div class="mg__grid">
<?php foreach ($types as [$mod, $name, $desc, $icon]) :
    if (!in_array($mod, $have, true)) {
        continue;
    }
    $url = new moodle_url('/course/modedit.php', ['add' => $mod, 'course' => $course->id, 'section' => $sel, 'return' => 0]);
    ?>
<a class="mg__c" href="<?php echo s($url->out(false)); ?>"><span class="mg__i"><svg aria-hidden="true"><use href="#edt-i-<?php echo $icon; ?>"/></svg></span><strong><?php echo s($name); ?></strong><small><?php echo s($desc); ?></small></a>
<?php endforeach; ?>
</div></div>
<?php
echo $OUTPUT->footer();
