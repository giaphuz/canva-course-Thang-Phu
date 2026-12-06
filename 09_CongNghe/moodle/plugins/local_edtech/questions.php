<?php
// Ngân hàng câu hỏi: xem câu hỏi theo bộ, loại, ngày sửa, số bài dùng; bấm để xem thử hoặc sửa.
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/manage_lib.php');
[$course, $context] = edt_manage_setup('/local/edtech/questions.php', 'Ngân hàng câu hỏi');

$qtypes = ['multichoice' => 'Trắc nghiệm', 'truefalse' => 'Đúng/Sai', 'shortanswer' => 'Trả lời ngắn', 'essay' => 'Tự luận', 'match' => 'Ghép cặp',
    'numerical' => 'Số', 'calculated' => 'Tính toán', 'description' => 'Mô tả', 'ddimageortext' => 'Kéo thả'];
$rows = $DB->get_records_sql("SELECT q.id, q.name, q.qtype, q.timemodified, qc.name AS cat, qbe.id AS entryid, qv.version,
        (SELECT COUNT(1) FROM {question_references} qr WHERE qr.questionbankentryid = qbe.id) AS used
    FROM {question} q
    JOIN {question_versions} qv ON qv.questionid = q.id
    JOIN {question_bank_entries} qbe ON qbe.id = qv.questionbankentryid
    JOIN {question_categories} qc ON qc.id = qbe.questioncategoryid
    JOIN {context} ctx ON ctx.id = qc.contextid
    WHERE qv.version = (SELECT MAX(v.version) FROM {question_versions} v WHERE v.questionbankentryid = qbe.id)
      AND qc.parent <> 0 AND (ctx.contextlevel = :cm OR (ctx.contextlevel = :cs AND ctx.id = :sys))
    ORDER BY qc.name, q.name", ['cm' => CONTEXT_MODULE, 'cs' => CONTEXT_COURSE, 'sys' => $context->id]);
$by = [];
foreach ($rows as $r) {
    $by[$r->cat][] = $r;
}
echo $OUTPUT->header();
echo edt_manage_head('Ngân hàng câu hỏi', count($rows) . ' câu hỏi, nhóm theo bộ câu hỏi. Để thêm hoặc sửa nội dung câu hỏi, bấm <b>Mở trang soạn câu hỏi</b>.');
?>
<p><a class="mg__b pri" href="<?php echo s((new moodle_url('/question/edit.php', ['courseid' => $course->id]))->out(false)); ?>">Mở trang soạn câu hỏi</a></p>
<?php if (!$rows) : ?><p class="mg__empty">Chưa có câu hỏi nào.</p><?php endif; ?>
<?php foreach ($by as $cat => $list) : ?>
<div class="mg__card"><strong><?php echo s($cat); ?></strong> <span class="mg__chip"><?php echo count($list); ?> câu</span>
<table class="mg__t"><tr><th>Câu hỏi</th><th>Loại</th><th>Đã dùng</th><th>Sửa lần cuối</th></tr>
<?php foreach ($list as $q) : ?>
<tr><td><?php echo s(shorten_text($q->name, 70)); ?></td><td><?php echo s($qtypes[$q->qtype] ?? $q->qtype); ?></td>
<td><?php echo $q->used ? '<span class="mg__chip ok">' . (int) $q->used . ' bài</span>' : '<span class="mg__chip warn">Chưa dùng</span>'; ?></td>
<td><?php echo userdate($q->timemodified, '%d/%m/%Y'); ?></td></tr>
<?php endforeach; ?></table></div>
<?php endforeach; ?></div>
<?php
echo $OUTPUT->footer();
