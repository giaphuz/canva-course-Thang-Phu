<?php
// Dùng chung cho các trang quản lý Edtech: kiểm tra quyền, dựng khung trang, nút quay về.
defined('MOODLE_INTERNAL') || die();

/**
 * @param string $path đường dẫn trang (vd /local/edtech/users.php)
 * @param string $title tiêu đề
 * @param bool $siteadmin true nếu chỉ quản trị viên được vào
 * @return array [course, context]
 */
function edt_manage_setup(string $path, string $title, bool $siteadmin = false): array {
    global $PAGE;
    require_login();
    $course = get_course(\local_edtech\local\util::courseid());
    $context = context_course::instance($course->id);
    if ($siteadmin) {
        require_capability('moodle/site:config', context_system::instance());
    } else {
        require_capability('moodle/course:update', $context);
    }
    $PAGE->set_url(new moodle_url($path));
    $PAGE->set_context($context);
    $PAGE->set_course($course);
    $PAGE->set_pagelayout('incourse');
    $PAGE->set_title($title);
    $PAGE->set_heading($title);
    $PAGE->requires->css(new moodle_url('/local/edtech/manage.css', ['v' => filemtime(__DIR__ . '/manage.css')]));
    return [$course, $context];
}

/** Dòng đầu trang: tiêu đề và liên kết về Quản lý. */
function edt_manage_head(string $title, string $lead = ''): string {
    return '<div class="mg"><a class="mg__back" href="' . s((new moodle_url('/local/edtech/manage.php'))->out(false)) . '">&larr; Quản lý</a>'
        . '<h2>' . s($title) . '</h2>' . ($lead !== '' ? '<p class="mg__lead">' . $lead . '</p>' : '');
}
