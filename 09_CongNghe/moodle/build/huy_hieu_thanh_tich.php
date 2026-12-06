<?php
// Tạo 3 huy hiệu thành tích (thói quen học) cho khoá Canva: Chuỗi 7 ngày học, Chuỗi 30 ngày học, Chăm ôn tập.
// Không kèm XP; local_edtech\local\achievements tự trao (điều kiện "trao tay" chỉ để huy hiệu bật được).
// Ảnh: 06_TaiNguyenChung/HuyHieu/v2/{chuoi-7, chuoi-30, cham-on}.png (node 09_CongNghe/tools/render_assets.js --badges2).
// Chạy lại được: huy hiệu đã có thì chỉ cập nhật ảnh, mô tả; sau đó trao bù cho ai đã đạt.
//
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe\moodle\build\huy_hieu_thanh_tich.php

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');
require_once($CFG->libdir . '/badgeslib.php');
require_once($CFG->dirroot . '/badges/criteria/award_criteria.php');

use local_edtech\local\achievements;

$admin = get_admin();
\core\session\manager::set_user($admin);
$courseid = \local_edtech\local\util::courseid();
$dir = realpath(__DIR__ . '/../../../06_TaiNguyenChung/HuyHieu/v2');
$teacher = (int) $DB->get_field('role', 'id', ['shortname' => 'editingteacher'], MUST_EXIST);

$list = [
    [achievements::STREAK7, 'chuoi-7', 'Giữ chuỗi ngày học 7 ngày liền. Học đều mỗi ngày một chút là nhớ lâu!'],
    [achievements::STREAK30, 'chuoi-30', 'Giữ chuỗi ngày học 30 ngày liền: thói quen học đã thành nếp.'],
    [achievements::REVIEW, 'cham-on', 'Ôn ' . achievements::REVIEWNEED . ' thẻ ở ô Ôn tập nhanh (tính các lượt ôn có sao).'],
];
foreach ($list as [$name, $file, $desc]) {
    $now = time();
    $id = $DB->get_field('badge', 'id', ['courseid' => $courseid, 'name' => $name]);
    if (!$id) {
        $id = $DB->insert_record('badge', (object) [
            'name' => $name, 'description' => $desc, 'timecreated' => $now, 'timemodified' => $now,
            'usercreated' => $admin->id, 'usermodified' => $admin->id, 'issuername' => 'CLB EdTech Bách Khoa',
            'issuerurl' => $CFG->wwwroot, 'issuercontact' => '', 'expiredate' => null, 'expireperiod' => null,
            'type' => BADGE_TYPE_COURSE, 'courseid' => $courseid,
            'messagesubject' => 'Chúc mừng! Bạn nhận huy hiệu ' . $name,
            'message' => 'Chúc mừng %username%! Bạn vừa nhận huy hiệu "%badgename%" của khoá Canva. Xem ở trang cá nhân: %badgelink%',
            'attachment' => 1, 'notification' => 0, 'status' => BADGE_STATUS_INACTIVE, 'version' => '1', 'language' => 'vi',
            'imagecaption' => '',
        ]);
        mtrace("+ Tạo huy hiệu: $name");
    }
    $badge = new badge($id);
    // Moodle xoá tệp ảnh sau khi nạp: đưa bản sao tạm, giữ ảnh gốc.
    $tmp = make_request_directory() . '/' . $file . '.png';
    copy($dir . DIRECTORY_SEPARATOR . $file . '.png', $tmp);
    badges_process_badge_image($badge, $tmp);
    $DB->set_field('badge', 'description', $desc, ['id' => $id]);
    if (!$DB->record_exists('badge_criteria', ['badgeid' => $id])) {
        award_criteria::build(['criteriatype' => BADGE_CRITERIA_TYPE_OVERALL, 'badgeid' => $id])
            ->save(['agg' => BADGE_CRITERIA_AGGREGATION_ALL]);
        award_criteria::build(['criteriatype' => BADGE_CRITERIA_TYPE_MANUAL, 'badgeid' => $id])
            ->save(['agg' => BADGE_CRITERIA_AGGREGATION_ANY, 'role_' . $teacher => $teacher]);
    }
    $badge = new badge($id);
    if (!$badge->is_active()) {
        $badge->set_status(BADGE_STATUS_ACTIVE);
    }
}

// Trao bù cho ai đã đạt.
$given = 0;
foreach ($DB->get_records('local_edtech_state', null, '', 'userid, beststreak') as $st) {
    foreach ([[7, achievements::STREAK7], [30, achievements::STREAK30]] as [$need, $name]) {
        if ((int) $st->beststreak >= $need && achievements::give((int) $st->userid, $name)) {
            $given++;
        }
    }
}
foreach ($DB->get_fieldset_sql("SELECT DISTINCT userid FROM {local_edtech_stars} WHERE reason = 'srsrev'") as $userid) {
    $before = $DB->count_records('badge_issued', ['userid' => $userid]);
    achievements::check_review((int) $userid);
    $given += $DB->count_records('badge_issued', ['userid' => $userid]) - $before;
}
mtrace("Xong. Trao bù $given huy hiệu.");
