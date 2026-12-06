<?php
// Cài đặt từng hoạt động: chọn một hoạt động rồi sửa tên, mô tả, ngày, số lần làm, cách tính điểm... bằng ô nhập tiếng Việt.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->libdir . '/gradelib.php');
$cmid = optional_param('id', 0, PARAM_INT);
[$course, $context] = edt_manage_setup('/local/edtech/activity.php' . ($cmid ? '?id=' . $cmid : ''), 'Cài đặt hoạt động');
$PAGE->set_url(new moodle_url('/local/edtech/activity.php', $cmid ? ['id' => $cmid] : []));

$yn = [1 => 'Có', 0 => 'Không'];
// Trường theo từng loại: [cột, nhãn, kiểu, tuỳ chọn/ghi chú]. Kiểu: date, num, min (giây ↔ phút), bool, sel, text, html, url.
$spec = [
    'assign' => [
        ['allowsubmissionsfromdate', 'Mở nộp bài từ', 'date'], ['duedate', 'Hạn nộp', 'date'],
        ['cutoffdate', 'Hạn cuối (sau hạn này không nộp được)', 'date'], ['gradingduedate', 'Hạn chấm bài', 'date'],
        ['maxattempts', 'Số lần nộp lại tối đa (-1 là không giới hạn)', 'num'],
        ['submissiondrafts', 'Cho lưu nháp trước khi nộp', 'bool'], ['alwaysshowdescription', 'Luôn hiện mô tả cho học viên', 'bool'],
        ['sendnotifications', 'Báo giáo viên khi có bài nộp', 'bool'],
    ],
    'quiz' => [
        ['timeopen', 'Mở từ', 'date'], ['timeclose', 'Đóng lúc', 'date'], ['timelimit', 'Thời gian làm bài (phút, 0 là không giới hạn)', 'min'],
        ['attempts', 'Số lần làm tối đa (0 là không giới hạn)', 'num'],
        ['grademethod', 'Điểm cuối cùng tính theo', 'sel', [1 => 'Lần cao nhất', 2 => 'Trung bình các lần', 3 => 'Lần đầu', 4 => 'Lần cuối']],
        ['shuffleanswers', 'Đảo thứ tự đáp án', 'bool'],
        ['preferredbehaviour', 'Cách hiện kết quả', 'sel', ['deferredfeedback' => 'Sau khi nộp cả bài', 'immediatefeedback' => 'Ngay sau từng câu', 'adaptivenopenalty' => 'Cho thử lại từng câu']],
    ],
    'forum' => [
        ['type', 'Kiểu diễn đàn', 'sel', ['general' => 'Thảo luận chung', 'eachuser' => 'Mỗi người một chủ đề', 'qanda' => 'Hỏi và đáp']],
        ['duedate', 'Hạn đăng bài', 'date'], ['cutoffdate', 'Đóng đăng bài lúc', 'date'],
    ],
    'choice' => [
        ['timeopen', 'Mở từ', 'date'], ['timeclose', 'Đóng lúc', 'date'], ['allowmultiple', 'Cho chọn nhiều đáp án', 'bool'],
        ['allowupdate', 'Cho đổi câu trả lời', 'bool'],
        ['showresults', 'Khi nào hiện kết quả', 'sel', [0 => 'Không hiện', 1 => 'Sau khi trả lời', 2 => 'Sau khi đóng', 3 => 'Luôn hiện']],
    ],
    'feedback' => [
        ['timeopen', 'Mở từ', 'date'], ['timeclose', 'Đóng lúc', 'date'],
        ['anonymous', 'Ẩn danh', 'sel', [1 => 'Ẩn tên người trả lời', 2 => 'Hiện tên']], ['multiple_submit', 'Cho gửi nhiều lần', 'bool'],
        ['publish_stats', 'Cho học viên xem thống kê', 'bool'],
    ],
    'scorm' => [
        ['timeopen', 'Mở từ', 'date'], ['timeclose', 'Đóng lúc', 'date'], ['maxattempt', 'Số lần học tối đa (0 là không giới hạn)', 'num'],
        ['whatgrade', 'Điểm tính theo', 'sel', [0 => 'Lần cao nhất', 1 => 'Trung bình', 2 => 'Lần đầu', 3 => 'Lần cuối']],
        ['skipview', 'Bỏ qua trang giới thiệu', 'sel', [0 => 'Không', 1 => 'Chỉ lần đầu', 2 => 'Luôn bỏ qua']],
    ],
    'page' => [['content', 'Nội dung trang (có thể dùng HTML)', 'html']],
    'url' => [['externalurl', 'Địa chỉ liên kết', 'url']],
];
$gradepassmods = ['assign', 'quiz', 'scorm', 'h5pactivity', 'lesson'];
$dt = fn($t) => $t ? userdate((int) $t, '%Y-%m-%dT%H:%M', 99, false) : '';
$info = get_fast_modinfo($course);

// ---- Danh sách hoạt động ----
if (!$cmid) {
    echo $OUTPUT->header();
    echo edt_manage_head('Cài đặt từng hoạt động', 'Chọn một hoạt động để sửa tên, mô tả, ngày hạn, số lần làm và cách tính điểm.');
    $any = false;
    foreach ($info->get_section_info_all() as $sec) {
        if (method_exists($sec, 'is_delegated') && $sec->is_delegated()) {
            continue;
        }
        $cms = array_filter($info->sections[$sec->section] ?? [], fn($id) => !in_array($info->get_cm($id)->modname, ['subsection'], true));
        if (!$cms) {
            continue;
        }
        $any = true;
        echo '<h3 style="margin:18px 0 8px;font-weight:900;color:#3a55bd">' . s(get_section_name($course, $sec)) . '</h3><div class="mg__list">';
        foreach ($cms as $id) {
            $cm = $info->get_cm($id);
            if ($cm->deletioninprogress) {
                continue;
            }
            $u = new moodle_url('/local/edtech/activity.php', ['id' => $cm->id]);
            echo '<a class="mg__row mg__row--t" style="grid-template-columns:1fr auto auto" href="' . s($u->out(false)) . '"><strong>' . s($cm->name ?: $cm->get_module_type_name()) . '</strong>'
                . '<span class="mg__chip">' . s($cm->get_module_type_name()) . '</span>'
                . '<span class="mg__chip ' . ($cm->visible ? 'ok' : 'warn') . '">' . ($cm->visible ? 'Đang hiện' : 'Đang ẩn') . '</span></a>';
        }
        echo '</div>';
    }
    if (!$any) {
        echo '<p class="mg__empty">Khoá chưa có hoạt động nào.</p>';
    }
    echo '</div>';
    echo $OUTPUT->footer();
    exit;
}

// ---- Một hoạt động ----
$cm = $info->get_cm($cmid);
if ($cm->course != $course->id || $cm->deletioninprogress) {
    throw new moodle_exception('invalidcoursemodule');
}
$mod = $cm->modname;
$rec = $DB->get_record($mod, ['id' => $cm->instance], '*', MUST_EXIST);
$fields = $spec[$mod] ?? [];
$hasgp = in_array($mod, $gradepassmods, true);
$gi = $hasgp ? grade_item::fetch(['itemtype' => 'mod', 'itemmodule' => $mod, 'iteminstance' => $cm->instance, 'itemnumber' => 0, 'courseid' => $course->id]) : null;
$error = '';

if (data_submitted() && confirm_sesskey()) {
    $do = optional_param('do', 'save', PARAM_ALPHA);
    if ($do === 'delete') {
        course_delete_module($cm->id);
        redirect(new moodle_url('/local/edtech/activity.php'), 'Đã xoá hoạt động.', null, \core\output\notification::NOTIFY_SUCCESS);
    }
    if ($do === 'copy') {
        duplicate_module($course, get_coursemodule_from_id('', $cm->id, $course->id, false, MUST_EXIST));
        redirect(new moodle_url('/local/edtech/activity.php'), 'Đã nhân đôi hoạt động (bản sao nằm ngay dưới).', null, \core\output\notification::NOTIFY_SUCCESS);
    }
    $upd = (object) ['id' => $rec->id, 'timemodified' => time()];
    if ($mod !== 'label') {
        $nm = trim(optional_param('f_name', '', PARAM_TEXT));
        if ($nm !== '') {
            $upd->name = $nm;
        }
    }
    if (property_exists($rec, 'intro')) {
        $intro = optional_param('f_intro', '', PARAM_RAW);
        $upd->intro = trim($intro) !== '' && strip_tags($intro) === $intro ? text_to_html($intro, true, false, true) : clean_text($intro, FORMAT_HTML);
        $upd->introformat = FORMAT_HTML;
    }
    foreach ($fields as $f) {
        [$col, , $kind] = $f;
        $raw = optional_param('f_' . $col, null, PARAM_RAW_TRIMMED);
        if ($raw === null) {
            continue;
        }
        switch ($kind) {
            case 'date':
                $upd->$col = $raw === '' ? 0 : (int) strtotime($raw);
                break;
            case 'min':
                $upd->$col = max(0, (int) round((float) $raw * 60));
                break;
            case 'num':
            case 'bool':
                $upd->$col = (int) $raw;
                break;
            case 'sel':
                $upd->$col = array_key_exists($raw, $f[3]) ? (is_int(array_key_first($f[3])) ? (int) $raw : $raw) : $rec->$col;
                break;
            case 'html':
                $upd->$col = clean_text($raw, FORMAT_HTML);
                if (property_exists($rec, 'contentformat')) {
                    $upd->contentformat = FORMAT_HTML;
                }
                break;
            case 'url':
                $upd->$col = clean_param($raw, PARAM_URL);
                break;
        }
    }
    foreach ([['timeopen', 'timeclose'], ['allowsubmissionsfromdate', 'duedate']] as [$a, $b]) {
        if (!empty($upd->$a) && !empty($upd->$b) && $upd->$b < $upd->$a) {
            $error = 'Ngày đóng/hạn phải sau ngày mở.';
        }
    }
    if ($error === '') {
        $DB->update_record($mod, $upd);
        $wantvis = optional_param('f_visible', 0, PARAM_BOOL);
        if ((bool) $cm->visible !== (bool) $wantvis) {
            set_coursemodule_visible($cm->id, (int) $wantvis);
        }
        if ($gi) {
            $gp = optional_param('f_gradepass', null, PARAM_RAW_TRIMMED);
            if ($gp !== null && $gp !== '') {
                $gi->gradepass = min((float) $gp, (float) $gi->grademax);
                $gi->update();
            }
        }
        $lib = $CFG->dirroot . '/mod/' . $mod . '/lib.php';
        if (is_readable($lib)) {
            require_once($lib);
            $fn = $mod . '_refresh_events';
            if (function_exists($fn)) {
                try {
                    $fn($course->id);
                } catch (Throwable $e) {
                    debugging($e->getMessage(), DEBUG_DEVELOPER);
                }
            }
        }
        rebuild_course_cache($course->id, true);
        redirect($PAGE->url, 'Đã lưu cài đặt hoạt động.', null, \core\output\notification::NOTIFY_SUCCESS);
    }
    $rec = (object) array_merge((array) $rec, (array) $upd);
}

$PAGE->set_title(format_string($cm->name));
echo $OUTPUT->header();
$list = (new moodle_url('/local/edtech/activity.php'))->out(false);
echo '<div class="mg"><a class="mg__back" href="' . s($list) . '">&larr; Mọi hoạt động</a>';
echo '<h2>' . s($cm->name ?: $cm->get_module_type_name()) . ' <span class="mg__chip">' . s($cm->get_module_type_name()) . '</span></h2>';
if ($error !== '') {
    echo '<p class="mg__chip bad" style="padding:8px 14px">' . s($error) . '</p>';
}
$in = 'style="padding:8px 12px;border:2px solid #e3e8fb;border-radius:12px;font-weight:600;width:100%"';
?>
<form method="post">
<input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
<div class="mg__card"><strong>Thông tin chung</strong>
<div class="mg__g2" style="margin-top:10px">
<?php if ($mod !== 'label') : ?><label class="mg__fl">Tên hoạt động<input name="f_name" value="<?php echo s($rec->name); ?>" required></label><?php endif; ?>
<label class="mg__fl">Hiển thị với học viên<select name="f_visible" <?php echo $in; ?>><option value="1" <?php echo $cm->visible ? 'selected' : ''; ?>>Đang hiện</option><option value="0" <?php echo !$cm->visible ? 'selected' : ''; ?>>Đang ẩn</option></select></label>
</div>
<?php if (property_exists($rec, 'intro')) : ?>
<label class="mg__fl" style="margin-top:10px">Mô tả (có thể dùng thẻ HTML)<textarea name="f_intro" rows="4"><?php echo s($rec->intro); ?></textarea></label>
<?php endif; ?>
</div>
<?php
$plain = array_filter($fields, fn($f) => $f[2] !== 'html');
$long = array_filter($fields, fn($f) => $f[2] === 'html');
if ($plain || $gi) : ?>
<div class="mg__card"><strong>Thời gian, số lần làm và cách tính điểm</strong>
<div class="mg__g2" style="margin-top:10px">
<?php foreach ($plain as [$col, $label, $kind, $opt]) :
    $val = $rec->$col ?? '';
    echo '<label class="mg__fl">' . s($label);
    if ($kind === 'date') {
        echo '<input type="datetime-local" name="f_' . $col . '" value="' . $dt($val) . '">';
    } else if ($kind === 'min') {
        echo '<input type="number" min="0" step="1" name="f_' . $col . '" value="' . s((string) round(((int) $val) / 60)) . '">';
    } else if ($kind === 'num') {
        echo '<input type="number" step="1" name="f_' . $col . '" value="' . s((string) $val) . '">';
    } else if ($kind === 'bool') {
        echo '<select name="f_' . $col . '" ' . $in . '>';
        foreach ($yn as $k => $l) {
            echo '<option value="' . $k . '"' . ((int) $val === $k ? ' selected' : '') . '>' . $l . '</option>';
        }
        echo '</select>';
    } else if ($kind === 'sel') {
        echo '<select name="f_' . $col . '" ' . $in . '>';
        foreach ($opt as $k => $l) {
            echo '<option value="' . s((string) $k) . '"' . ((string) $val === (string) $k ? ' selected' : '') . '>' . s($l) . '</option>';
        }
        echo '</select>';
    } else {
        echo '<input name="f_' . $col . '" value="' . s((string) $val) . '">';
    }
    echo '</label>';
endforeach; ?>
<?php if ($gi) : ?><label class="mg__fl">Điểm đạt (tối đa <?php echo s((string) round((float) $gi->grademax, 2)); ?>)<input type="number" step="0.01" min="0" max="<?php echo s((string) $gi->grademax); ?>" name="f_gradepass" value="<?php echo s((string) round((float) $gi->gradepass, 2)); ?>"></label><?php endif; ?>
</div></div>
<?php endif; ?>
<?php foreach ($long as [$col, $label]) : ?>
<div class="mg__card"><label class="mg__fl"><?php echo s($label); ?><textarea name="f_<?php echo $col; ?>" rows="12"><?php echo s($rec->$col ?? ''); ?></textarea></label></div>
<?php endforeach; ?>
<p class="mg__lead">Cách tính hoàn thành và điều kiện mở khoá chỉnh ở
    <a href="<?php echo s((new moodle_url('/local/edtech/customize.php', ['tab' => 'act']))->out(false)); ?>">Sắp xếp hoạt động</a>.
    Các tuỳ chọn hiếm gặp có ở <a href="<?php echo s((new moodle_url('/course/modedit.php', ['update' => $cm->id]))->out(false)); ?>">trang cài đặt đầy đủ của Moodle</a>.</p>
<button class="mg__b pri" name="do" value="save" style="padding:10px 22px">Lưu</button>
<a class="mg__b" href="<?php echo s($cm->url ? $cm->url->out(false) : $list); ?>">Xem như học viên</a>
</form>
<form method="post" style="display:inline-block;margin-top:10px"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="copy"><button class="mg__b">Nhân đôi hoạt động</button></form>
<form method="post" style="display:inline-block" onsubmit="return confirm('Xoá hoạt động này? Bài làm và điểm của học viên trong hoạt động cũng bị xoá.')"><input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>"><input type="hidden" name="do" value="delete"><button class="mg__b dan">Xoá hoạt động</button></form>
</div>
<?php
echo $OUTPUT->footer();
