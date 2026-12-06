<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

namespace local_edtech\local;

/**
 * Ôn tập lặp lại ngắt quãng (kiểu Anki, biến thể SM-2).
 *
 * Mỗi câu hỏi trắc nghiệm người học đã làm (trong bài kiểm tra nhanh hoặc trong video tương tác) trở thành một thẻ.
 * Người học tự chọn độ khó trên 5 mức: Rất khó / Khó / Vừa / Dễ / Rất dễ.
 *
 *   Lần chọn đầu (ngay sau lần làm đầu tiên): Rất khó 10 phút, Khó 1 ngày, Vừa 3 ngày, Dễ 7 ngày, Rất dễ 14 ngày
 *   Các lần ôn sau (khoảng cách I phút, hệ số dễ E mặc định 2,5):
 *     Rất khó -> 10 phút, E - 0,20, đếm lại từ đầu
 *     Khó     -> I x 1,2 (ít nhất 1 ngày), E - 0,15
 *     Vừa     -> I x E
 *     Dễ      -> I x E x 1,3, E + 0,15
 *     Rất dễ  -> I x E x 1,6, E + 0,25
 *   E không thấp hơn 1,3; khoảng cách tối đa 60 ngày. Làm lại câu hỏi ngay trong bài học hoặc video
 *   không hỏi độ khó và không đổi lịch; chỉ lần chọn đầu và các lần ở mục Ôn tập mới đổi lịch. Ôn tập không cộng sao.
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class srs {

    /** Phút trong một ngày. */
    const DAY = 1440;

    /** Khoảng cách tối đa (phút). */
    const MAXIVL = 60 * 1440;

    /** Các mức độ khó (chỉ chữ cái, dùng làm tham số dịch vụ web). */
    const GRADES = ['vhard', 'hard', 'ok', 'easy', 'veasy'];

    /** Nguồn thẻ: câu hỏi quiz. */
    const SRC_QUIZ = 'q';

    /** Nguồn thẻ: câu hỏi trong video tương tác (mã là mã mục của video). */
    const SRC_VIDEO = 'v';

    /**
     * Thêm thẻ khi người học làm một câu hỏi lần đầu. Sai thì 10 phút sau gặp lại, đúng thì ngày mai
     * (đến khi người học chọn độ khó). Đã có thẻ thì không làm gì: làm lại không đổi lịch.
     *
     * @return bool true nếu vừa tạo thẻ mới
     */
    public static function add_card(int $userid, int $questionid, bool $correct, string $source = self::SRC_QUIZ): bool {
        global $DB;
        if ($DB->record_exists('local_edtech_srs', ['userid' => $userid, 'source' => $source, 'questionid' => $questionid])) {
            return false;
        }
        try {
            $DB->insert_record('local_edtech_srs', (object) [
                'userid' => $userid, 'source' => $source, 'questionid' => $questionid, 'ease' => 2.5, 'ivl' => 0,
                'due' => time() + ($correct ? self::DAY : 10) * 60, 'reps' => 0, 'lapses' => 0,
                'lastreview' => 0, 'timecreated' => time(),
            ]);
        } catch (\dml_write_exception $e) {
            return false;
        }
        return true;
    }

    /**
     * Các thẻ chưa chọn độ khó lần nào, theo nguồn và mã câu hỏi.
     *
     * @param int[] $ids
     * @return \stdClass[] khoá là mã câu hỏi
     */
    public static function unrated(int $userid, string $source, array $ids): array {
        global $DB;
        if (!$ids) {
            return [];
        }
        [$insql, $params] = $DB->get_in_or_equal(array_map('intval', $ids), SQL_PARAMS_NAMED);
        $params += ['userid' => $userid, 'source' => $source];
        $rows = $DB->get_records_select('local_edtech_srs',
            "userid = :userid AND source = :source AND lastreview = 0 AND questionid $insql", $params);
        $out = [];
        foreach ($rows as $row) {
            $out[(int) $row->questionid] = $row;
        }
        return $out;
    }

    /** Số thẻ đến hạn. */
    public static function due_count(int $userid): int {
        global $DB;
        return $DB->count_records_select('local_edtech_srs', 'userid = ? AND due <= ?', [$userid, time()]);
    }

    /** Tổng số thẻ. */
    public static function total(int $userid): int {
        global $DB;
        return $DB->count_records('local_edtech_srs', ['userid' => $userid]);
    }

    /** Thời điểm thẻ gần nhất đến hạn (0 nếu chưa có thẻ). */
    public static function next_due(int $userid): int {
        global $DB;
        return (int) $DB->get_field_sql('SELECT MIN(due) FROM {local_edtech_srs} WHERE userid = ?', [$userid]);
    }

    /**
     * Thẻ đến hạn tiếp theo đã chuyển thành dữ liệu hiển thị, bỏ qua thẻ của câu hỏi đã xoá hoặc không hỗ trợ.
     *
     * @return array|null
     */
    public static function next_card(int $userid): ?array {
        global $DB;
        $cards = $DB->get_records_select('local_edtech_srs', 'userid = ? AND due <= ?', [$userid, time()], 'due ASC', '*', 0, 5);
        foreach ($cards as $card) {
            $data = self::export($card);
            if ($data) {
                return $data;
            }
            // Câu hỏi không còn: dời thẻ thật xa để không chặn hàng đợi.
            $DB->set_field('local_edtech_srs', 'due', time() + self::MAXIVL, ['id' => $card->id]);
        }
        return null;
    }

    /**
     * Chuyển một thẻ thành câu hỏi để hiển thị.
     *
     * @return array|null
     */
    public static function export(\stdClass $card): ?array {
        $q = ($card->source ?? self::SRC_QUIZ) === self::SRC_VIDEO ? self::video_question((int) $card->questionid)
            : self::quiz_question((int) $card->questionid);
        if (!$q) {
            return null;
        }
        return [
            'id' => (int) $card->id,
            'question' => $q['question'],
            'mode' => $q['mode'],
            'options' => $q['options'],
            'grades' => self::grades_for($card),
            'reps' => (int) $card->reps,
        ];
    }

    /** Năm mức độ khó kèm lần ôn sau (theo lịch tính từ thẻ này). */
    public static function grades_for(\stdClass $card): array {
        $preview = [];
        foreach (self::GRADES as $g) {
            $preview[] = ['grade' => $g, 'label' => self::grade_label($g), 'interval' => util::format_minutes(self::schedule($card, $g)->ivl)];
        }
        return $preview;
    }

    /** Làm sạch HTML của câu hỏi: bỏ ảnh, giữ công thức và định dạng. */
    protected static function clean(string $html, $format, \context $context): string {
        $html = preg_replace('~<img[^>]*>~i', '', $html);
        return format_text($html, $format, ['context' => $context, 'para' => false, 'filter' => true]);
    }

    /** Câu hỏi quiz: trắc nghiệm hoặc đúng/sai. */
    protected static function quiz_question(int $questionid): ?array {
        global $CFG;
        require_once($CFG->libdir . '/questionlib.php');
        try {
            $q = \question_bank::load_question($questionid);
        } catch (\Throwable $e) {
            return null;
        }
        $type = $q->get_type_name();
        $context = \context::instance_by_id($q->contextid, IGNORE_MISSING) ?: \context_system::instance();
        $options = [];
        if ($type === 'multichoice') {
            foreach ($q->answers as $answer) {
                $options[] = ['id' => (int) $answer->id, 'text' => self::clean($answer->answer, $answer->answerformat, $context),
                    'correct' => $answer->fraction > 0.0];
            }
            shuffle($options);
            $mode = ($q instanceof \qtype_multichoice_multi_question) ? 'multi' : 'single';
        } else if ($type === 'truefalse') {
            $options[] = ['id' => 1, 'text' => 'Đúng', 'correct' => (bool) $q->rightanswer];
            $options[] = ['id' => 0, 'text' => 'Sai', 'correct' => !$q->rightanswer];
            $mode = 'single';
        } else {
            return null;
        }
        return ['question' => self::clean($q->questiontext, $q->questiontextformat, $context), 'mode' => $mode, 'options' => $options];
    }

    /**
     * Câu hỏi H5P trắc nghiệm (H5P.MultiChoice) nằm trong video tương tác, đọc từ gói .h5p trong ngân hàng nội dung.
     * Loại câu hỏi khác thì trả về null (không vào bộ ôn tập).
     */
    protected static function video_question(int $itemid): ?array {
        global $DB;
        static $cache = [];
        if (array_key_exists($itemid, $cache)) {
            return $cache[$itemid];
        }
        $cache[$itemid] = null;
        $item = $DB->get_record('interactivevideo_items', ['id' => $itemid, 'type' => 'contentbank'], 'id, contentid');
        $content = $item ? $DB->get_record('contentbank_content', ['id' => $item->contentid]) : false;
        if (!$content) {
            return null;
        }
        $files = get_file_storage()->get_area_files($content->contextid, 'contentbank', 'public', $content->id, 'id', false);
        $file = $files ? reset($files) : null;
        if (!$file || !class_exists('\ZipArchive')) {
            return null;
        }
        $tmp = $file->copy_content_to_temp();
        $zip = new \ZipArchive();
        if (!$tmp || $zip->open($tmp) !== true) {
            return null;
        }
        $meta = json_decode((string) $zip->getFromName('h5p.json'), true);
        $json = json_decode((string) $zip->getFromName('content/content.json'), true);
        $zip->close();
        @unlink($tmp);
        if (($meta['mainLibrary'] ?? '') !== 'H5P.MultiChoice' || empty($json['answers']) || !is_array($json['answers'])) {
            return null;
        }
        $context = \context_system::instance();
        $options = [];
        $right = 0;
        foreach (array_values($json['answers']) as $i => $answer) {
            $ok = !empty($answer['correct']);
            $right += $ok ? 1 : 0;
            $options[] = ['id' => $i + 1, 'text' => self::clean((string) ($answer['text'] ?? ''), FORMAT_HTML, $context), 'correct' => $ok];
        }
        if ($right === 0) {
            return null;
        }
        shuffle($options);
        return $cache[$itemid] = ['question' => self::clean((string) ($json['question'] ?? ''), FORMAT_HTML, $context),
            'mode' => $right > 1 ? 'multi' : 'single', 'options' => $options];
    }

    /** Nhãn tiếng Việt cho mức độ khó. */
    public static function grade_label(string $grade): string {
        return ['vhard' => 'Rất khó', 'hard' => 'Khó', 'ok' => 'Vừa', 'easy' => 'Dễ', 'veasy' => 'Rất dễ'][$grade] ?? $grade;
    }

    /** Tính lịch mới cho thẻ (không ghi vào CSDL). */
    public static function schedule(\stdClass $card, string $grade): \stdClass {
        $new = clone $card;
        $ease = (float) $card->ease;
        $ivl = (int) $card->ivl;
        $reps = (int) $card->reps;
        $base = max($ivl, self::DAY);
        if ($grade === 'vhard') {
            $new->ivl = 10;
            $new->ease = max(1.3, $ease - 0.2);
            $new->reps = 0;
            $new->lapses = (int) $card->lapses + ($reps > 0 ? 1 : 0);
        } else if ($reps === 0) {
            // Lần chọn đầu, hoặc ôn lại sau khi quên: mốc cố định.
            $new->ivl = ['hard' => self::DAY, 'ok' => 3 * self::DAY, 'easy' => 7 * self::DAY, 'veasy' => 14 * self::DAY][$grade] ?? self::DAY;
            $new->ease = $grade === 'hard' ? max(1.3, $ease - 0.15) : ($grade === 'easy' ? $ease + 0.15 : ($grade === 'veasy' ? $ease + 0.25 : $ease));
            $new->reps = 1;
        } else {
            switch ($grade) {
                case 'hard':
                    $new->ivl = max(self::DAY, (int) round($ivl * 1.2));
                    $new->ease = max(1.3, $ease - 0.15);
                    break;
                case 'easy':
                    $new->ivl = (int) round($base * $ease * 1.3);
                    $new->ease = $ease + 0.15;
                    break;
                case 'veasy':
                    $new->ivl = (int) round($base * $ease * 1.6);
                    $new->ease = $ease + 0.25;
                    break;
                default: // Vừa.
                    $new->ivl = (int) round($base * $ease);
            }
            $new->reps = $reps + 1;
        }
        $new->ivl = min(self::MAXIVL, (int) $new->ivl);
        $new->due = time() + $new->ivl * 60;
        $new->lastreview = time();
        return $new;
    }

    /**
     * Ghi độ khó người học chọn khi ôn một thẻ đã đến hạn.
     */
    public static function answer(int $userid, int $cardid, string $grade): ?\stdClass {
        global $DB;
        if (!in_array($grade, self::GRADES, true)) {
            return null;
        }
        $card = $DB->get_record('local_edtech_srs', ['id' => $cardid, 'userid' => $userid]);
        if (!$card || (int) $card->due > time()) {
            return null;
        }
        $new = self::schedule($card, $grade);
        $DB->update_record('local_edtech_srs', $new);
        return $new;
    }

    /**
     * Ghi độ khó ngay sau lần làm đầu tiên (ở trang xem lại bài quiz hoặc ngay trong video). Mỗi thẻ chỉ chọn được một lần:
     * làm lại câu hỏi trong bài học hoặc video không hỏi và không đổi lịch.
     */
    public static function rate_first(int $userid, int $cardid, string $grade): ?\stdClass {
        global $DB;
        if (!in_array($grade, self::GRADES, true)) {
            return null;
        }
        $card = $DB->get_record('local_edtech_srs', ['id' => $cardid, 'userid' => $userid]);
        if (!$card || (int) $card->lastreview !== 0) {
            return null;
        }
        $new = self::schedule($card, $grade);
        $DB->update_record('local_edtech_srs', $new);
        return $new;
    }
}
