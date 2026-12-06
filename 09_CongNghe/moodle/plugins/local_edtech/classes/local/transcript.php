<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Lời thoại video dạng WebVTT.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class transcript {

    /**
     * Tách WebVTT thành các câu thoại. Câu có mốc từng chữ kiểu karaoke của WebVTT ("<00:00:01.200>chữ") thì kèm
     * 'w' => [[giây, chữ], ...] để tô sáng đúng chữ đang đọc.
     *
     * @return array<int, array{s: float, e: float, t: string, w?: array}>
     */
    public static function parse(string $vtt): array {
        $vtt = str_replace(["\r\n", "\r"], "\n", $vtt);
        $blocks = preg_split("/\n{2,}/", trim($vtt));
        $cues = [];
        foreach ($blocks as $block) {
            $lines = explode("\n", trim($block));
            $i = 0;
            if (isset($lines[0]) && (str_starts_with($lines[0], 'WEBVTT') || str_starts_with($lines[0], 'NOTE')
                    || str_starts_with($lines[0], 'STYLE'))) {
                continue;
            }
            if (isset($lines[0]) && strpos($lines[0], '-->') === false) {
                $i = 1; // Dòng số thứ tự / mã câu.
            }
            if (!isset($lines[$i]) || !preg_match('/([\d:.,]+)\s*-->\s*([\d:.,]+)/', $lines[$i], $m)) {
                continue;
            }
            $text = trim(implode(' ', array_slice($lines, $i + 1)));
            if ($text === '') {
                continue;
            }
            $start = self::seconds($m[1]);
            $cue = ['s' => $start, 'e' => self::seconds($m[2]),
                't' => trim(preg_replace('/\s+/u', ' ', strip_tags(preg_replace('/<[\d:.]+>/', ' ', $text))))];
            if (preg_match('/<\d+:\d+[\d:.]*>/', $text)) {
                $words = [];
                $parts = preg_split('/<([\d:.]+)>/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
                $at = $start;
                foreach ($parts as $k => $part) {
                    if ($k % 2 === 1) {
                        $at = self::seconds($part);
                        continue;
                    }
                    foreach (preg_split('/\s+/u', trim(strip_tags($part)), -1, PREG_SPLIT_NO_EMPTY) as $word) {
                        $words[] = [$at, $word];
                    }
                }
                $cue['w'] = $words;
            }
            $cues[] = $cue;
        }
        return $cues;
    }

    /** "00:01:02.500" -> 62.5 */
    public static function seconds(string $stamp): float {
        $parts = array_reverse(explode(':', str_replace(',', '.', $stamp)));
        $sec = 0.0;
        foreach ($parts as $i => $p) {
            $sec += (float) $p * (60 ** $i);
        }
        return round($sec, 3);
    }

    /** Lưu lời thoại cho một video. */
    public static function save(int $cmid, string $vtt): void {
        global $DB;
        $rec = $DB->get_record('local_edtech_transcript', ['cmid' => $cmid]);
        if ($rec) {
            $rec->vtt = $vtt;
            $rec->timemodified = time();
            $DB->update_record('local_edtech_transcript', $rec);
        } else {
            $DB->insert_record('local_edtech_transcript', (object) ['cmid' => $cmid, 'vtt' => $vtt, 'timemodified' => time()]);
        }
    }
}
