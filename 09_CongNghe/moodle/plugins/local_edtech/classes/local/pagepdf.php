<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Bản PDF của các bài đọc (hoạt động Trang): xem trong trình duyệt hoặc tải về.
 *
 * PDF dựng bằng Chrome / Edge không giao diện có sẵn trên máy chủ (in trang ra PDF) nên giữ đúng hình thức của bài.
 * Mỗi bài dựng một lần rồi lưu trong kho tệp của Moodle; bài được sửa (hoặc đổi VERSION) thì dựng lại.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class pagepdf {

    /** Tăng số này khi đổi khuôn PDF để mọi bài được dựng lại. */
    const VERSION = 2;

    /** Chrome hoặc Edge trên máy chủ (đường dẫn), null nếu không có. */
    public static function browser(): ?string {
        $configured = (string) get_config('local_edtech', 'pdfbrowser');
        $candidates = array_filter([$configured,
            'C:/Program Files/Google/Chrome/Application/chrome.exe',
            'C:/Program Files (x86)/Google/Chrome/Application/chrome.exe',
            'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',
            'C:/Program Files/Microsoft/Edge/Application/msedge.exe',
            '/usr/bin/google-chrome', '/usr/bin/chromium', '/usr/bin/chromium-browser']);
        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }
        return null;
    }

    /** Người này có xem được bản PDF của hoạt động Trang này không. */
    public static function available(\cm_info $cm): bool {
        return $cm->modname === 'page' && $cm->uservisible && self::browser() !== null;
    }

    /**
     * Tệp PDF của bài (dựng nếu chưa có hoặc bài đã đổi).
     *
     * @return \stored_file|null null nếu không dựng được
     */
    public static function get(\stdClass $course, \cm_info $cm): ?\stored_file {
        global $DB;
        $page = $DB->get_record('page', ['id' => $cm->instance], '*', MUST_EXIST);
        $context = \context_module::instance($cm->id);
        $stamp = $page->timemodified . '-' . self::VERSION;
        $fs = get_file_storage();
        $find = function() use ($fs, $context, $cm, $stamp) {
            foreach ($fs->get_area_files($context->id, 'local_edtech', 'pagepdf', $cm->id, 'id DESC', false) as $f) {
                return $f->get_source() === $stamp ? $f : null;
            }
            return null;
        };
        if ($file = $find()) {
            return $file;
        }
        $lock = \core\lock\lock_config::get_lock_factory('local_edtech_pagepdf')->get_lock('cm' . $cm->id, 90);
        if (!$lock) {
            return null;
        }
        try {
            if ($file = $find()) {
                return $file;
            }
            $pdf = self::render($course, $cm, $page, $context);
            if ($pdf === null) {
                return null;
            }
            $fs->delete_area_files($context->id, 'local_edtech', 'pagepdf', $cm->id);
            return $fs->create_file_from_string(['contextid' => $context->id, 'component' => 'local_edtech', 'filearea' => 'pagepdf',
                'itemid' => $cm->id, 'filepath' => '/', 'filename' => self::filename($page), 'source' => $stamp], $pdf);
        } finally {
            $lock->release();
        }
    }

    /** Tên tệp: tên bài không dấu, bỏ ký tự lạ. */
    public static function filename(\stdClass $page): string {
        $name = \core_text::specialtoascii(format_string($page->name));
        $name = trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-');
        return ($name !== '' ? \core_text::substr($name, 0, 80) : 'bai-hoc') . '.pdf';
    }

    /** Dựng PDF; trả về nội dung tệp hoặc null nếu trình duyệt lỗi. */
    protected static function render(\stdClass $course, \cm_info $cm, \stdClass $page, \context $context): ?string {
        global $CFG, $PAGE;
        $browser = self::browser();
        if (!$browser) {
            return null;
        }
        // Chrome chạy ngay trên máy chủ nên lấy CSS và ảnh qua địa chỉ nội bộ (nhanh, không đi vòng Internet).
        $local = 'http://127.0.0.1:' . ((int) ($_SERVER['SERVER_PORT'] ?? 0) ?: 80) . (string) parse_url($CFG->wwwroot, PHP_URL_PATH);
        $fix = fn(string $s): string => str_replace($CFG->wwwroot, $local, $s);

        $content = format_text(file_rewrite_pluginfile_urls($page->content, 'pluginfile.php', $context->id, 'mod_page', 'content', $page->revision),
            $page->contentformat, ['context' => $context, 'noclean' => true, 'filter' => false]);
        $content = preg_replace('/<details(?![^>]*\bopen\b)/i', '<details open', $content);
        $links = '';
        foreach ($PAGE->theme->css_urls($PAGE) as $url) {
            $links .= '<link rel="stylesheet" href="' . s($fix($url->out(false))) . '">' . "\n";
        }
        $html = '<!doctype html><html lang="vi"><head><meta charset="utf-8"><base href="' . s($local) . '/">'
            . '<title>' . s(format_string($page->name)) . '</title>' . $links . '<style>'
            . '@page{size:A4;margin:14mm 12mm}'
            . 'html,body{background:#fff!important;margin:0;padding:0}'
            . '*{-webkit-print-color-adjust:exact;print-color-adjust:exact}'
            . '#region-main{max-width:none!important;padding:0!important;margin:0!important}'
            . '.edt-pdf__head{margin:0 0 14px;padding:0 0 10px;border-bottom:2px solid #e5e5e5}'
            . '.edt-pdf__head small{display:block;color:#6f6f6f;font-weight:700;letter-spacing:.04em;text-transform:uppercase}'
            . '.edt-pdf__head h1{margin:4px 0 0;font-size:1.5rem;font-weight:900}'
            . '.edt-pdf__foot{margin-top:18px;padding-top:8px;border-top:1px solid #e5e5e5;color:#6f6f6f;font-size:.8rem}'
            . 'h2,h3,h4{break-after:avoid}table,svg,details,.cv-card,.cv-ask,.cv-warn,.cv-pro,.cv-goal{break-inside:avoid}'
            . 'details>summary{font-weight:800}'
            . '</style></head><body class="path-mod path-mod-page"><div id="region-main"><div class="box generalbox edt-pdf">'
            . '<div class="edt-pdf__head"><small>' . s(format_string($course->fullname)) . '</small><h1>' . s(format_string($page->name)) . '</h1></div>'
            . $fix($content)
            . '<div class="edt-pdf__foot">Khoá học miễn phí của CLB EdTech Bách Khoa · ' . userdate(time(), '%d/%m/%Y') . '</div>'
            . '</div></div></body></html>';

        $dir = make_request_directory();
        $in = $dir . '/in.html';
        $out = $dir . '/out.pdf';
        file_put_contents($in, $html);
        $cmd = [$browser, '--headless=new', '--no-sandbox', '--disable-gpu', '--hide-scrollbars', '--no-pdf-header-footer',
            '--virtual-time-budget=12000', '--user-data-dir=' . $dir . '/profile', '--print-to-pdf=' . $out,
            'file:///' . ltrim(str_replace('\\', '/', $in), '/')];
        $proc = @proc_open($cmd, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
        if (!is_resource($proc)) {
            return null;
        }
        fclose($pipes[0]);
        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);
        $deadline = time() + 60;
        while (time() < $deadline) {
            $status = proc_get_status($proc);
            if (!$status['running']) {
                break;
            }
            // Đọc bỏ đầu ra để Chrome không nghẽn ống.
            fread($pipes[1], 8192);
            fread($pipes[2], 8192);
            usleep(200000);
        }
        $status = proc_get_status($proc);
        if ($status['running']) {
            proc_terminate($proc);
        }
        fclose($pipes[1]);
        fclose($pipes[2]);
        proc_close($proc);
        $pdf = is_file($out) ? file_get_contents($out) : '';
        return ($pdf !== '' && strncmp($pdf, '%PDF', 4) === 0) ? $pdf : null;
    }
}
