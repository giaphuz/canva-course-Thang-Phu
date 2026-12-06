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
 * Mỗi câu hỏi trắc nghiệm người học đã làm trong bài kiểm tra nhanh trở thành một thẻ.
 * Sau khi trả lời thẻ, người học tự chọn: Lại / Khó / Được / Dễ.
 *
 *   Lần ôn đầu (reps = 0): Lại 10 phút · Khó 1 ngày · Được 3 ngày · Dễ 5 ngày
 *   Các lần sau (khoảng cách I ngày, hệ số dễ E mặc định 2,5):
 *     Lại  -> 10 phút, E - 0,20, đếm lại từ đầu
 *     Khó  -> I x 1,2 (ít nhất 1 ngày), E - 0,15
 *     Được -> I x E
 *     Dễ   -> I x E x 1,3, E + 0,15
 *   E không thấp hơn 1,3; khoảng cách tối đa 60 ngày. Ôn tập không cộng sao.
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

    /** Các mức tự đánh giá. */
    const GRADES = ['again', 'hard', 'good', 'easy'];

    /** Thêm thẻ khi người học làm một câu hỏi lần đầu (true nếu vừa tạo). Sai thì 10 phút sau gặp lại, đúng thì ngày mai. */
    public static function add_card(int $userid, int $questionid, bool $correct): bool {
        global $DB;
        if ($DB->record_exists('local_edtech_srs', ['userid' => $userid, 'questionid' => $questionid])) {
            return false;
        }
        try {
            $DB->insert_record('local_edtech_srs', (object) [
                'userid' => $userid, 'questionid' => $questionid, 'ease' => 2.5, 'ivl' => 0,
                'due' => time() + ($correct ? self::DAY : 10) * 60, 'reps' => 0, 'lapses' => 0,
                'lastreview' => 0, 'timecreated' => time(),
            ]);
        } catch (\dml_write_exception $e) {
            return false;
        }
        return true;
    }

    /** Số thẻ luôn đến hạn ở chế độ xem thử. */
    const DEMODUE = 3;

    /**
     * Chế độ xem thử (cài đặt local_edtech/srsdemousers: danh sách id người dùng, cách nhau dấu phẩy):
     * luôn giữ ít nhất 3 thẻ đến hạn để xem và thử tính năng ôn tập. Thiếu thẻ thì tạo từ câu hỏi
     * trắc nghiệm / đúng-sai trong các bài kiểm tra nhanh của khoá; thẻ đã có thì kéo hạn về "bây giờ".
     */
    public static function ensure_demo(int $userid): void {
        global $DB;
        $ids = array_filter(array_map('intval', explode(',', (string) get_config('local_edtech', 'srsdemousers'))));
        if (!$ids || !in_array($userid, $ids, true)) {
            return;
        }
        $now = time();
        $due = $DB->count_records_select('local_edtech_srs', 'userid = ? AND due <= ?', [$userid, $now]);
        if ($due >= self::DEMODUE) {
            return;
        }
        $need = self::DEMODUE - $due;
        // Thẻ có sẵn chưa đến hạn: kéo hạn về bây giờ.
        foreach ($DB->get_records_select('local_edtech_srs', 'userid = ? AND due > ?', [$userid, $now], 'due ASC', 'id', 0, $need) as $c) {
            $DB->set_field('local_edtech_srs', 'due', $now, ['id' => $c->id]);
            $need--;
        }
        if ($need <= 0) {
            return;
        }
        // Chưa đủ: tạo thẻ mới từ câu hỏi của khoá (chỉ loại ôn được: trắc nghiệm, đúng-sai).
        $sql = "SELECT DISTINCT qv.questionid
                  FROM {quiz} qz
                  JOIN {quiz_slots} s ON s.quizid = qz.id
                  JOIN {question_references} qr ON qr.itemid = s.id AND qr.component = 'mod_quiz' AND qr.questionarea = 'slot'
                  JOIN {question_versions} qv ON qv.questionbankentryid = qr.questionbankentryid
                  JOIN {question} q ON q.id = qv.questionid
                 WHERE qz.course = ? AND q.qtype IN ('multichoice', 'truefalse')
                   AND NOT EXISTS (SELECT 1 FROM {local_edtech_srs} c WHERE c.userid = ? AND c.questionid = qv.questionid)";
        $qids = array_keys($DB->get_records_sql($sql, [util::courseid(), $userid]));
        shuffle($qids);
        foreach (array_slice($qids, 0, $need) as $qid) {
            self::add_card($userid, (int) $qid, true);
            $DB->set_field('local_edtech_srs', 'due', $now, ['userid' => $userid, 'questionid' => $qid]);
        }
    }

    /** Số thẻ đến hạn. */
    public static function due_count(int $userid): int {
        global $DB;
        self::ensure_demo($userid);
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
        self::ensure_demo($userid);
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
        global $CFG;
        require_once($CFG->libdir . '/questionlib.php');
        try {
            $q = \question_bank::load_question($card->questionid);
        } catch (\Throwable $e) {
            return null;
        }
        $type = $q->get_type_name();
        $context = \context::instance_by_id($q->contextid, IGNORE_MISSING) ?: \context_system::instance();
        $clean = function(string $html, $format) use ($context): string {
            $html = preg_replace('~<img[^>]*>~i', '', $html);
            return format_text($html, $format, ['context' => $context, 'para' => false, 'filter' => true]);
        };
        $options = [];
        if ($type === 'multichoice') {
            foreach ($q->answers as $answer) {
                $options[] = ['id' => (int) $answer->id, 'text' => $clean($answer->answer, $answer->answerformat),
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
        $preview = self::grade_preview($card);
        return [
            'id' => (int) $card->id,
            'question' => $clean($q->questiontext, $q->questiontextformat),
            'mode' => $mode,
            'options' => $options,
            'grades' => $preview,
            'reps' => (int) $card->reps,
        ];
    }

    /** +1 sao cho một lượt ôn (tối đa N sao/ngày, cài đặt srsstarmax), không có XP; đủ lượt thì trao "Chăm ôn tập". */
    public static function review_star(int $userid): bool {
        global $DB;
        $day = util::daykey() * 100;
        $done = $DB->count_records_select('local_edtech_stars', "userid = ? AND reason = 'srsrev' AND refid >= ? AND refid < ?",
            [$userid, $day, $day + 100]);
        $max = min(99, util::setting('srsstarmax', 10));
        $amount = util::setting('srsstar', 1);
        if ($done >= $max || !state::award_stars($userid, $amount, 'srsrev', $day + $done, false)) {
            return false;
        }
        achievements::check_review($userid);
        return true;
    }

    /** Nhãn tiếng Việt cho mức tự đánh giá. */
    public static function grade_label(string $grade): string {
        return ['again' => 'Lại', 'hard' => 'Khó', 'good' => 'Được', 'easy' => 'Dễ'][$grade] ?? $grade;
    }

    /** Tính lịch mới cho thẻ (không ghi vào CSDL). */
    public static function schedule(\stdClass $card, string $grade): \stdClass {
        $new = clone $card;
        $ease = (float) $card->ease;
        $ivl = (int) $card->ivl;
        $reps = (int) $card->reps;
        switch ($grade) {
            case 'again':
                $new->ivl = 10;
                $new->ease = max(1.3, $ease - 0.2);
                $new->reps = 0;
                $new->lapses = (int) $card->lapses + 1;
                break;
            case 'hard':
                $new->ivl = $reps === 0 ? self::DAY : max(self::DAY, (int) round($ivl * 1.2));
                $new->ease = max(1.3, $ease - 0.15);
                $new->reps = $reps + 1;
                break;
            case 'easy':
                $new->ivl = $reps === 0 ? 5 * self::DAY : (int) round(max($ivl, self::DAY) * $ease * 1.3);
                $new->ease = $ease + 0.15;
                $new->reps = $reps + 1;
                break;
            default: // Được.
                $new->ivl = $reps === 0 ? 3 * self::DAY : (int) round(max($ivl, self::DAY) * $ease);
                $new->reps = $reps + 1;
        }
        $new->ivl = min(self::MAXIVL, (int) $new->ivl);
        $new->due = time() + $new->ivl * 60;
        $new->lastreview = time();
        return $new;
    }

    /** Nút tự đánh giá kèm khoảng gặp lại; $card null = thẻ mới chưa ôn lần nào. */
    public static function grade_preview(?\stdClass $card): array {
        $card = $card ?? (object) ['ease' => 2.5, 'ivl' => 0, 'reps' => 0, 'lapses' => 0];
        $out = [];
        foreach (self::GRADES as $g) {
            $out[] = ['grade' => $g, 'label' => self::grade_label($g), 'interval' => util::format_minutes(self::schedule($card, $g)->ivl)];
        }
        return $out;
    }

    /**
     * Học viên tự chọn độ khó ngay sau khi trả lời (trang xem lại bài kiểm tra, câu hỏi trong video):
     * xếp lịch ôn của câu đó theo lựa chọn. Chỉ áp dụng cho thẻ chưa ôn/chọn lần nào (lastreview = 0).
     *
     * @return \stdClass|null thẻ sau khi xếp lịch, null nếu không có thẻ hoặc đã chọn rồi
     */
    public static function rate(int $userid, int $questionid, string $grade): ?\stdClass {
        global $DB;
        $card = $DB->get_record('local_edtech_srs', ['userid' => $userid, 'questionid' => $questionid]);
        if (!$card || (int) $card->lastreview > 0) {
            return null;
        }
        return self::answer($userid, (int) $card->id, $grade, false);
    }

    /**
     * Ghi kết quả tự đánh giá. $review = true (ô Ôn tập nhanh): +1 sao mỗi thẻ, tối đa 10 sao/ngày, không có XP;
     * false (chọn độ khó ngay sau khi trả lời): chỉ xếp lịch.
     */
    public static function answer(int $userid, int $cardid, string $grade, bool $review = true): ?\stdClass {
        global $DB;
        if (!in_array($grade, self::GRADES, true)) {
            return null;
        }
        $card = $DB->get_record('local_edtech_srs', ['id' => $cardid, 'userid' => $userid]);
        if (!$card) {
            return null;
        }
        $new = self::schedule($card, $grade);
        $DB->update_record('local_edtech_srs', $new);
        if ($review) {
            self::review_star($userid);
        }
        return $new;
    }
}
