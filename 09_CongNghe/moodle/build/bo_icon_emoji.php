<?php
// Bỏ emoji trong nội dung khoá (trang bài, tóm tắt phần): emoji có icon 3D tương ứng thì đổi sang icon 3D
// (edt-i3d, cùng bộ với trang khoá), còn lại thì bỏ. Chạy lại nhiều lần không sao.
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe/moodle/build/bo_icon_emoji.php            (sửa CSDL)
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe/moodle/build/bo_icon_emoji.php <tệp> ...  (sửa tệp nguồn)

/** Đổi emoji trong một đoạn HTML. */
function edtech_bo_emoji(string $html): string {
    // Câu hướng dẫn nhắc tới nút giao diện: thay bằng tên nút.
    $html = strtr($html, [
        'nút « hoặc ☰ để' => 'nút « để',
        'bánh răng ⚙️' => 'bánh răng', 'Bánh răng ⚙️' => 'Bánh răng',
        'nút sáng/tối 🌙' => 'nút sáng/tối', 'Nút 🌙/☀️ ở góc trên' => 'Nút Sáng/Tối ở góc trên',
    ]);
    $icons = ['⏱' => 'dong-ho', '🎯' => 'muc-tieu', '💬' => 'bong-den', '👑' => 'vuong-mien', '✍' => 'so-tay',
        '🔒' => 'khoa', '🔥' => 'lua', '🏆' => 'cup', '🌟' => 'sao', '⭐' => 'sao', '🛡' => 'khien'];
    foreach ($icons as $emoji => $name) {
        $html = preg_replace('/' . preg_quote($emoji, '/') . '\x{FE0F}?/u',
            '<i class="edt-i3d edt-i3d--' . $name . '" aria-hidden="true"></i>', $html);
    }
    // Không có icon tương ứng: bỏ luôn cả khoảng trắng phía sau.
    return preg_replace('/[\x{1F6E0}\x{26A0}\x{1F39E}\x{2696}\x{2699}\x{2600}\x{1F319}\x{2630}]\x{FE0F}? ?/u', '', $html);
}

if (!empty($argv[1])) {
    foreach (array_slice($argv, 1) as $path) {
        file_put_contents($path, edtech_bo_emoji(file_get_contents($path)));
        echo "Đã sửa $path\n";
    }
    return;
}

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
$courseid = (int) $DB->get_field('course', 'id', ['shortname' => 'CANVA-EDTECH-01'], MUST_EXIST);
$n = 0;
foreach ($DB->get_records('page', ['course' => $courseid], '', 'id, name, content') as $p) {
    $new = edtech_bo_emoji($p->content);
    if ($new !== $p->content) {
        $DB->set_field('page', 'content', $new, ['id' => $p->id]);
        mtrace("  trang: {$p->name}");
        $n++;
    }
}
foreach ($DB->get_records('course_sections', ['course' => $courseid], '', 'id, section, summary') as $s) {
    $new = edtech_bo_emoji((string) $s->summary);
    if ($new !== (string) $s->summary) {
        $DB->set_field('course_sections', 'summary', $new, ['id' => $s->id]);
        mtrace("  phần {$s->section}");
        $n++;
    }
}
rebuild_course_cache($courseid, true);
mtrace("Xong: sửa $n chỗ.");
