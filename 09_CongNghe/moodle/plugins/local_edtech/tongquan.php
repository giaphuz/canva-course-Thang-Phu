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
// Bỏ nút đăng ký ở đầu trang: thay bằng Vào học + xem hướng dẫn.
$ctas = '<div class="ctas">'
    . '<a class="edtech-btn edtech-btn--primary" href="' . s($courseurl) . '">Vào học</a>'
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
    . '<a href="#hoc-gi">Học gì</a><a href="#lo-trinh">Lộ trình</a><a href="#cach-hoc">Cách học</a>'
    . '<a href="#huong-dan">Cách dùng khoá</a><a href="#cau-hoi">Câu hỏi</a></div></nav>';
$main = preg_replace('~(<section class="hero"[^>]*>.*?</section>)~s', '$1' . $toc, $main, 1);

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
        return $id ? moodle_url::make_pluginfile_url($ctx->id, 'badges', 'badgeimage', $id, '/', 'f1', false)->out(false) : '';
    };
    return [
        ['img' => $img('Sao bạc%'), 'name' => 'Sao bạc', 'desc' => 'khi xong một bài học'],
        ['img' => $img('Huy hiệu vàng%'), 'name' => 'Huy hiệu vàng', 'desc' => 'khi xong một module'],
        ['img' => (new moodle_url('/local/edtech/pix/badge-practice.png'))->out(false), 'name' => 'Huy hiệu thực hành',
            'desc' => 'dự trù, sẽ mở sau'],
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
echo $OUTPUT->footer();
