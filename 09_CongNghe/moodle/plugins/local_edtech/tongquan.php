<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Tổng quan khoá học: trang giới thiệu khoá (bỏ đăng ký / đăng nhập) + hướng dẫn dùng khoá, nằm trong khung Moodle.
 *
 * Nội dung giới thiệu đọc thẳng từ landing/index.html (một nguồn duy nhất), CSS của trang đó được "đóng khung" vào .edt-ov
 * để không đụng giao diện Moodle.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

use local_edtech\local\requests;
use local_edtech\local\util;

require_once(__DIR__ . '/../../config.php');

require_login(null, false);

$url = new moodle_url('/local/edtech/tongquan.php');
$PAGE->set_url($url);
$PAGE->set_context(context_system::instance());
$PAGE->set_pagelayout('standard');
$PAGE->set_title('Tổng quan khoá học');
$PAGE->set_heading('Tổng quan khoá học');
$PAGE->add_body_class('edtech-overview-page');

/**
 * Gắn mọi bộ chọn CSS vào trong $scope; [data-theme="dark"] đổi thành chế độ tối của Moodle.
 *
 * @param string $css
 * @param string $scope
 * @return string
 */
function local_edtech_scope_css(string $css, string $scope): string {
    $css = preg_replace('~/\*.*?\*/~s', '', $css);
    $out = '';
    $i = 0;
    $n = strlen($css);
    while ($i < $n) {
        $open = strpos($css, '{', $i);
        if ($open === false) {
            break;
        }
        $sel = trim(substr($css, $i, $open - $i));
        $depth = 1;
        $j = $open + 1;
        while ($j < $n && $depth) {
            if ($css[$j] === '{') {
                $depth++;
            } else if ($css[$j] === '}') {
                $depth--;
            }
            $j++;
        }
        $body = substr($css, $open + 1, $j - $open - 2);
        $i = $j;
        if (strpos($sel, '@media') === 0) {
            if (strpos($sel, 'prefers-color-scheme') === false) {
                $out .= $sel . '{' . local_edtech_scope_css($body, $scope) . '}';
            }
        } else if (strpos($sel, '@') === 0) {
            $out .= $sel . '{' . $body . '}';
        } else {
            $parts = [];
            foreach (explode(',', $sel) as $one) {
                $one = trim($one);
                if (preg_match('~^\[data-theme="dark"\]\s*(.*)$~s', $one, $m)) {
                    $parts[] = 'html[data-bs-theme="dark"] ' . $scope . ($m[1] !== '' ? ' ' . $m[1] : '');
                } else if (preg_match('~^\[data-theme="light"\]~', $one)) {
                    $parts[] = $scope;
                } else if (preg_match('~^(?::root|html|body)(?![\w-])\s*(.*)$~s', $one, $m)) {
                    $parts[] = $scope . ($m[1] !== '' ? ' ' . $m[1] : '');
                } else {
                    $parts[] = $scope . ' ' . $one;
                }
            }
            $out .= implode(',', array_unique($parts)) . '{' . $body . '}';
        }
    }
    return $out;
}

$dir = __DIR__ . '/landing/';
$html = (string) @file_get_contents($dir . 'index.html');
$tokens = (string) @file_get_contents($dir . 'edtech-tokens.css');
preg_match('~<style>(.*?)</style>~s', $html, $mstyle);
preg_match('~<main id="main">(.*?)</main>~s', $html, $mmain);
preg_match_all('~<script>(.*?)</script>~s', $html, $mscript);
$main = $mmain[1] ?? '';
$script = end($mscript[1]) ?: '';

$courseurl = (new moodle_url('/course/view.php', ['id' => util::courseid()]))->out(false);

// Đường dẫn ảnh: trang này ở /local/edtech/ (trang tĩnh ở /local/edtech/landing/).
$main = str_replace(['src="../pix/', 'src="chung-nhan.png"'], ['src="pix/', 'src="landing/chung-nhan.png"'], $main);
// Tên lớp "block" trùng với khối của Moodle.
$main = preg_replace('~<section class="block~', '<section class="ovb', $main);
// Mục "Các khoá của CLB": trạng thái của người xem với từng khoá + gửi đơn.
$catalog = local_edtech_overview_catalog();
$mainstate = requests::user_state((int) $USER->id, util::courseid())['state'];

// Nút đầu trang: đã vào khoá thì Vào học, chưa thì tới mục gửi đơn.
$ctas = '<div class="ctas">'
    . ($mainstate === 'enrolled'
        ? '<a class="edtech-btn edtech-btn--primary" href="' . s($courseurl) . '">Vào học</a>'
        : '<a class="edtech-btn edtech-btn--primary" href="#cac-khoa">' . ($mainstate === 'none' ? 'Gửi đơn vào khoá' : 'Xem đơn của bạn') . '</a>')
    . '<a class="edtech-btn edtech-btn--ghost" href="#huong-dan">Cách dùng khoá học</a></div>';
$main = preg_replace('~<div class="ctas">.*?</div>~s', $ctas, $main, 1);
// Bỏ khối kêu gọi đăng ký cuối trang.
$main = preg_replace('~<!-- =+ FINAL CTA =+ -->\s*<section class="final">.*?</section>~s', '', $main);
$main = preg_replace('~<section class="final">.*?</section>~s', '', $main);
// Không còn liên kết nào tới đăng ký / đăng nhập.
$main = preg_replace('~<a[^>]*data-auth="[^"]*"[^>]*>.*?</a>~s', '', $main);

// Hướng dẫn dùng khoá đặt trước phần Câu hỏi hay gặp.
$guide = $OUTPUT->render_from_template('local_edtech/overview_guide', [
    'courseurl' => $courseurl,
    'frogmag' => util::frog_url('magnifier'),
    'frogmega' => util::frog_url('megaphone'),
    'badges' => local_edtech_overview_badges(),
]);
$faqpos = strpos($main, '<!-- ============ FAQ');
$main = $faqpos !== false ? substr($main, 0, $faqpos) . $guide . substr($main, $faqpos) : $main . $guide;

// Mục lục nhỏ ngay dưới phần đầu trang.
$toc = '<nav class="ov-toc" aria-label="Trong trang này"><div class="wrap">'
    . '<a href="#cac-khoa">Các khoá</a><a href="#hoc-gi">Học gì</a><a href="#lo-trinh">Lộ trình</a><a href="#cach-hoc">Cách học</a>'
    . '<a href="#huong-dan">Cách dùng khoá</a><a href="#cau-hoi">Câu hỏi</a></div></nav>';
// Người chưa vào khoá nào: khung "đơn của bạn" đứng đầu trang, trước phần giới thiệu.
$main = local_edtech_overview_status() . $main;

/**
 * Khung trạng thái đơn ở đầu trang (rỗng nếu người xem đã vào khoá hoặc là người duyệt).
 *
 * @return string
 */
function local_edtech_overview_status(): string {
    global $OUTPUT, $USER;
    if (is_siteadmin() || requests::approver_courses()) {
        return '';
    }
    $byState = ['pending' => [], 'waitlist' => [], 'rejected' => []];
    $enrolled = false;
    foreach (requests::catalog() as $row) {
        $c = $row['course'];
        $st = requests::user_state((int) $USER->id, (int) $c->id);
        if ($st['state'] === 'enrolled') {
            $enrolled = true;
        } else if (isset($byState[$st['state']])) {
            $byState[$st['state']][] = ['name' => format_string($c->fullname), 'date' => userdate((int) $st['request']->timecreated, '%d/%m/%Y'),
                'reason' => $st['state'] === 'rejected' ? (string) $st['request']->reason : ''];
        }
    }
    if ($enrolled && !$byState['pending'] && !$byState['waitlist']) {
        return '';
    }
    $chips = ['pending' => ['pending', 'Chờ duyệt'], 'waitlist' => ['wait', 'Danh sách chờ'], 'rejected' => ['no', 'Chưa được duyệt']];
    $items = [];
    foreach ($byState as $state => $list) {
        foreach ($list as $it) {
            $items[] = $it + ['chip' => $chips[$state][1], 'chipclass' => $chips[$state][0]];
        }
    }
    $mail = s($USER->email);
    if ($byState['pending']) {
        $data = ['kind' => 'pending', 'step' => 3, 'title' => 'Đơn của bạn đang chờ giáo viên duyệt',
            'text' => 'Bạn chưa vào học được ngay: giáo viên hoặc ban quản trị của khoá sẽ xem đơn rồi duyệt. '
                . 'Khi được duyệt, bạn nhận thông báo ở chuông thông báo trên web và email gửi về <b>' . $mail . '</b>, rồi vào học luôn.',
            'frog' => util::frog_url('letter'), 'primarylabel' => 'Xem hoặc sửa đơn', 'primaryurl' => '#cac-khoa'];
    } else if ($byState['waitlist']) {
        $data = ['kind' => 'waitlist', 'step' => 3, 'title' => 'Khoá đã đủ chỗ, bạn đang ở danh sách chờ',
            'text' => 'Khi khoá có thêm chỗ, giáo viên sẽ duyệt tiếp danh sách chờ theo thứ tự gửi đơn. '
                . 'Bạn sẽ nhận thông báo và email về <b>' . $mail . '</b>.',
            'frog' => util::frog_url('book'), 'primarylabel' => 'Xem đơn của bạn', 'primaryurl' => '#cac-khoa'];
    } else if ($byState['rejected']) {
        $data = ['kind' => 'rejected', 'step' => 2, 'title' => 'Đơn của bạn chưa được duyệt lần này',
            'text' => 'Bạn có thể gửi lại đơn (ghi rõ ai giới thiệu bạn) hoặc chọn khoá khác đang nhận đơn.',
            'frog' => util::frog_url('back'), 'primarylabel' => 'Gửi lại đơn', 'primaryurl' => '#cac-khoa'];
    } else {
        $data = ['kind' => 'none', 'step' => 2, 'title' => 'Bạn chưa gửi đơn vào khoá nào',
            'text' => 'Chọn khoá ở mục <b>Các khoá của CLB</b> rồi bấm <b>Gửi đơn vào khoá</b>. Giáo viên duyệt xong là bạn vào học.',
            'frog' => util::frog_url('wave'), 'primarylabel' => 'Chọn khoá và gửi đơn', 'primaryurl' => '#cac-khoa'];
    }
    $data['items'] = $items;
    $data['hasitems'] = (bool) $items;
    $data['justsent'] = optional_param('sent', 0, PARAM_BOOL);
    return $OUTPUT->render_from_template('local_edtech/overview_status', $data);
}

// Mục lục rồi đến "Các khoá của CLB", ngay dưới phần đầu trang. (Dùng hàm thay chuỗi để ký tự $ trong nội dung không bị hiểu nhầm.)
$main = preg_replace_callback('~(<section class="hero"[^>]*>.*?</section>)~s', fn($m) => $m[1] . $toc . $catalog, $main, 1);

/**
 * HTML mục "Các khoá của CLB".
 *
 * @return string
 */
function local_edtech_overview_catalog(): string {
    global $OUTPUT, $USER, $CFG;
    $items = [];
    $now = time();
    $fmt = fn($t) => userdate($t, '%d/%m/%Y');
    foreach (requests::catalog() as $row) {
        $c = $row['course'];
        $cfg = $row['cfg'];
        $cid = (int) $c->id;
        $st = requests::user_state((int) $USER->id, $cid);
        $req = $st['request'];
        $window = requests::window($cfg);
        $n = requests::count_students($cid);
        $full = $cfg->maxstudents && $n >= $cfg->maxstudents;
        $windowtext = [
            'open' => $cfg->timeclose ? 'Nhận đơn đến ' . $fmt($cfg->timeclose) : 'Đang nhận đơn',
            'notyet' => 'Mở nhận đơn từ ' . $fmt($cfg->timeopen),
            'ended' => 'Đã hết hạn nhận đơn',
            'off' => 'Tạm đóng nhận đơn',
        ][$window];
        $seat = $cfg->maxstudents ? ($full ? 'Đã đủ ' . $cfg->maxstudents . ' chỗ' : 'Còn ' . ($cfg->maxstudents - $n) . ' / ' . $cfg->maxstudents . ' chỗ') : '';
        $image = '';
        try {
            $image = (string) \core_course\external\course_summary_exporter::get_course_image(get_course($cid));
        } catch (\Throwable $e) {
            $image = '';
        }
        $summary = trim(html_to_text(format_text($c->summary, $c->summaryformat, ['context' => context_course::instance($cid)]), 0, false));
        $chip = [
            'enrolled' => ['ok', 'Đang học'],
            'pending' => ['pending', 'Đang chờ duyệt'],
            'waitlist' => ['wait', 'Danh sách chờ'],
            'rejected' => ['no', 'Chưa được duyệt'],
            'none' => $window === 'open' ? ['open', $full ? 'Hết chỗ · nhận danh sách chờ' : 'Đang nhận đơn'] : ['off', $windowtext],
        ][$st['state']];
        $canform = in_array($st['state'], ['pending', 'waitlist'], true)
            || (in_array($st['state'], ['none', 'rejected'], true) && $window === 'open');
        $items[] = [
            'id' => $cid,
            'focus' => $cid === optional_param('course', 0, PARAM_INT),
            'name' => format_string($c->fullname),
            'summary' => \core_text::strlen($summary) > 170 ? \core_text::substr($summary, 0, 167) . '…' : $summary,
            'image' => $image,
            'initial' => \core_text::strtoupper(\core_text::substr(format_string($c->fullname), 0, 1)),
            'isdemo' => !empty($cfg->isdemo),
            'ismain' => $cid === util::courseid(),
            'chipclass' => $chip[0],
            'chiptext' => $chip[1],
            'meta' => implode(' · ', array_filter([in_array($st['state'], ['pending', 'waitlist', 'rejected'], true) ? $windowtext : '', $seat])),
            'enrolled' => $st['state'] === 'enrolled',
            'courseurl' => (new moodle_url('/course/view.php', ['id' => $cid]))->out(false),
            'haspending' => in_array($st['state'], ['pending', 'waitlist'], true),
            'sentdate' => $req ? $fmt((int) $req->timecreated) : '',
            'requestid' => $req ? (int) $req->id : 0,
            'rejected' => $st['state'] === 'rejected',
            'reason' => $req && $st['state'] === 'rejected' ? (string) $req->reason : '',
            'canform' => $canform,
            'formlabel' => in_array($st['state'], ['pending', 'waitlist'], true) ? 'Sửa ghi chú'
                : ($st['state'] === 'rejected' ? 'Gửi lại đơn' : ($full ? 'Vào danh sách chờ'
                    : (($cfg->approvalmode ?? 'manual') === 'auto' ? 'Vào học ngay' : 'Gửi đơn vào khoá'))),
            'note' => $req && in_array($st['state'], ['pending', 'waitlist'], true) ? (string) $req->note : '',
            'showcode' => ($cfg->approvalmode ?? 'manual') !== 'auto',
            'code' => $req && in_array($st['state'], ['pending', 'waitlist'], true) ? (string) $req->code : '',
            'codehint' => ($cfg->approvalmode ?? 'manual') === 'code' ? 'Có mã thì vào học ngay, không có thì chờ duyệt.' : 'Thầy cô hoặc CLB gửi mã thì nhập để được duyệt nhanh.',
            'sources' => array_map(fn($k, $v) => ['value' => $k, 'label' => $v,
                'selected' => $req && in_array($st['state'], ['pending', 'waitlist'], true) && $req->source === $k],
                array_keys(requests::SOURCES), requests::SOURCES),
            'closednote' => !$canform && $st['state'] === 'rejected' ? $windowtext : '',
        ];
    }
    if (!$items) {
        return '';
    }
    $approve = requests::approver_courses();
    $pending = $approve ? requests::count_pending(array_keys($approve)) : 0;
    return $OUTPUT->render_from_template('local_edtech/overview_courses', [
        'courses' => $items,
        'sesskey' => sesskey(),
        'actionurl' => (new moodle_url('/local/edtech/request.php'))->out(false),
        'approver' => (bool) $approve,
        'pending' => $pending,
        'requestsurl' => (new moodle_url('/local/edtech/requests.php'))->out(false),
        'sent' => optional_param('sent', 0, PARAM_BOOL),
    ]);
}

/**
 * Ảnh huy hiệu thật của khoá (sao bạc, huy hiệu vàng) và huy hiệu thực hành.
 *
 * @return array
 */
function local_edtech_overview_badges(): array {
    global $DB;
    $courseid = util::courseid();
    $ctx = context_course::instance($courseid, IGNORE_MISSING);
    $img = function(string $like) use ($DB, $courseid, $ctx): string {
        if (!$ctx) {
            return '';
        }
        $id = $DB->get_field_sql('SELECT MIN(id) FROM {badge} WHERE courseid = ? AND ' . $DB->sql_like('name', '?'),
            [$courseid, $like]);
        return $id ? moodle_url::make_pluginfile_url($ctx->id, 'badges', 'badgeimage', $id, '/', 'f1', false)->out(false) . '?v=2' : '';
    };
    return [
        ['img' => $img('Sao bạc%'), 'name' => 'Sao bạc', 'desc' => 'khi xong một bài học'],
        ['img' => $img('Huy hiệu vàng%'), 'name' => 'Huy hiệu vàng', 'desc' => 'khi xong một module'],
        ['img' => $img('Chuỗi 7 ngày%'), 'name' => 'Chuỗi 7 ngày', 'desc' => 'học đủ 7 ngày liên tiếp (còn có Chuỗi 30 ngày)'],
        ['img' => $img('Hoàn thành khóa học%'), 'name' => 'Hoàn thành khoá', 'desc' => 'khi thử thách cuối khoá đạt từ 70 điểm'],
    ];
}

$css = local_edtech_scope_css($tokens, '.edt-ov') . local_edtech_scope_css($mstyle[1] ?? '', '.edt-ov');
$rev = (int) get_config('local_edtech', 'version');

echo $OUTPUT->header();
echo '<style>' . $css . '</style>';
echo '<link rel="stylesheet" href="overview.css?v=' . $rev . '-' . (int) @filemtime(__DIR__ . '/overview.css') . '">';
echo '<div class="edt-ov">' . $main . '</div>';
// Phần tử giữ chỗ cho đoạn script của trang giới thiệu (nút sáng/tối, thanh trên, nút dính đáy không dùng ở đây).
echo '<div hidden><button id="themeBtn" type="button"></button><div id="nav"></div><div id="stick"></div></div>';
echo '<script>' . $script . '</script>';
// Mở trang kèm #cac-khoa (sau khi gửi đơn, bị chặn vào khoá): cuộn tới đó khi ảnh đã tải xong.
echo '<script>addEventListener("load",function(){var e=location.hash&&document.getElementById(location.hash.slice(1));'
    . 'if(e){e.scrollIntoView({behavior:"instant",block:"start"});}});</script>';
echo $OUTPUT->footer();
