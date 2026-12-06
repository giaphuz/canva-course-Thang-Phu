<?php
// Tab Khoá học và học tập: tên khoá, đăng ký, mục tiêu chuỗi, sao, phần thưởng.
defined('MOODLE_INTERNAL') || die();
use local_edtech\local\util;
$f = fn($n, $d) => util::setting($n, $d);
$num = [['target1m', 'Phút/ngày lộ trình 1 tháng', 25], ['target3m', 'Phút/ngày lộ trình 3 tháng', 10], ['target6m', 'Phút/ngày lộ trình 6 tháng', 5],
    ['starspercorrect', 'Sao mỗi câu đúng', 10], ['perfectbonus', 'Thưởng khi đúng hết', 10], ['freezeprice', 'Giá thẻ bảo vệ chuỗi (sao)', 100], ['maxfreezes', 'Số thẻ giữ tối đa', 2]];
?>
<h2>Khoá học và học tập</h2>
<p class="cz__lead">Tên khoá, đăng ký, chuỗi ngày học, sao và phần thưởng. Giao diện chung của site (logo, màu chủ đạo, tên site) ở <a href="<?php echo s((new moodle_url('/admin/settings.php', ['section' => 'themesettingboost_union']))->out(false)); ?>">cài đặt giao diện Moodle</a>.</p>
<form method="post" action="<?php echo s((new moodle_url($PAGE->url, ['tab' => 'site']))->out(false)); ?>">
<input type="hidden" name="sesskey" value="<?php echo sesskey(); ?>">
<div class="cz__g">
<label>Màu chủ đạo (nút, liên kết, tiêu đề)<input type="color" name="brandcolor" value="<?php echo s(get_config('local_edtech', 'brandcolor') ?: '#3a55bd'); ?>"></label>
<label>Tên site<input type="text" name="sitename" value="<?php echo s($SITE->fullname); ?>"></label>
<label><span><input type="checkbox" name="coursevisible" value="1" <?php echo $course->visible ? 'checked' : ''; ?>> Khoá đang mở cho học viên</span></label>
<label>Ngày bắt đầu<input type="datetime-local" name="startdate" value="<?php echo $course->startdate ? userdate($course->startdate, '%Y-%m-%dT%H:%M', 99, false) : ''; ?>"></label>
<label>Ngày kết thúc<input type="datetime-local" name="enddate" value="<?php echo $course->enddate ? userdate($course->enddate, '%Y-%m-%dT%H:%M', 99, false) : ''; ?>"></label>
<label style="grid-column:1/-1">Mô tả ngắn<textarea name="summary" rows="3"><?php echo s(strip_tags($course->summary)); ?></textarea></label>
<label>Tên khoá học<input type="text" name="fullname" value="<?php echo s($course->fullname); ?>"></label>
<label><span><input type="checkbox" name="selfsignup" value="1" <?php echo $f('selfsignup', 1) ? 'checked' : ''; ?>> Cho phép tự đăng ký</span></label>
<?php foreach ($num as [$k, $l, $d]) : ?>
<label><?php echo s($l); ?><input type="number" min="0" name="<?php echo $k; ?>" value="<?php echo $f($k, $d); ?>"></label>
<?php endforeach; ?>
<label style="grid-column:1/-1">Nội dung phần thưởng top 5<textarea name="rewardtext" rows="3"><?php echo s((string) get_config('local_edtech', 'rewardtext')); ?></textarea></label>
</div>
<div class="cz__act"><button class="cz__btn" type="submit">Lưu</button></div>
</form>
