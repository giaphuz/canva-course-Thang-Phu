<?php
// Gói H5P câu hỏi trắc nghiệm (H5P.MultiChoice 1.16) dùng chung cho build_course.php và video_bai.php.

/** Gói H5P chỉ chứa nội dung (thư viện đã cài trên site). */
function make_h5p(string $out, string $title, string $lib, int $maj, int $min, array $params): string {
    $zip = new ZipArchive();
    $zip->open($out, ZipArchive::CREATE | ZipArchive::OVERWRITE);
    $zip->addFromString('h5p.json', json_encode([
        'title' => $title, 'language' => 'vi', 'mainLibrary' => $lib, 'embedTypes' => ['iframe'], 'license' => 'U',
        'defaultLanguage' => 'vi', 'preloadedDependencies' => [['machineName' => $lib, 'majorVersion' => $maj, 'minorVersion' => $min]],
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    $zip->addFromString('content/content.json', json_encode($params, JSON_UNESCAPED_UNICODE));
    $zip->close();
    return $out;
}

/** Câu hỏi trắc nghiệm H5P (MultiChoice). $answers = [[text, correct, feedback], ...] */
function mc_params(string $question, array $answers): array {
    return [
        'media' => ['disableImageZooming' => false],
        'question' => '<p>' . s($question) . '</p>',
        'answers' => array_map(fn($a) => [
            'correct' => (bool) $a[1], 'text' => '<div>' . s($a[0]) . '</div>',
            'tipsAndFeedback' => ['tip' => '', 'chosenFeedback' => !empty($a[2]) ? '<div>' . s($a[2]) . '</div>' : '', 'notChosenFeedback' => ''],
        ], $answers),
        'overallFeedback' => [['from' => 0, 'to' => 100]],
        'behaviour' => ['enableRetry' => true, 'enableSolutionsButton' => true, 'enableCheckButton' => true, 'type' => 'auto',
            'singlePoint' => false, 'randomAnswers' => true, 'showSolutionsRequiresInput' => true, 'confirmCheckDialog' => false,
            'confirmRetryDialog' => false, 'autoCheck' => false, 'passPercentage' => 100, 'showScorePoints' => true],
        'UI' => ['checkAnswerButton' => 'Kiểm tra', 'submitAnswerButton' => 'Nộp', 'showSolutionButton' => 'Xem đáp án',
            'tryAgainButton' => 'Thử lại', 'tipsLabel' => 'Gợi ý', 'scoreBarLabel' => 'Bạn được :num/:total điểm',
            'tipAvailable' => 'Có gợi ý', 'feedbackAvailable' => 'Có nhận xét', 'readFeedback' => 'Đọc nhận xét',
            'wrongAnswer' => 'Chưa đúng', 'correctAnswer' => 'Đúng', 'shouldCheck' => 'Nên chọn', 'shouldNotCheck' => 'Không nên chọn',
            'noInput' => 'Chọn một đáp án trước khi kiểm tra nhé', 'a11yCheck' => 'Kiểm tra đáp án', 'a11yShowSolution' => 'Xem đáp án đúng',
            'a11yRetry' => 'Làm lại câu này'],
        'confirmCheck' => ['header' => 'Kết thúc?', 'body' => 'Bạn chắc chứ?', 'cancelLabel' => 'Huỷ', 'confirmLabel' => 'Kết thúc'],
        'confirmRetry' => ['header' => 'Làm lại?', 'body' => 'Bạn chắc chứ?', 'cancelLabel' => 'Huỷ', 'confirmLabel' => 'Làm lại'],
    ];
}

/** Gói H5P một câu trắc nghiệm: $answers = [[đáp án, đúng?, nhận xét], ...]. */
function edtech_make_h5p_mc(string $out, string $title, string $question, array $answers): string {
    return make_h5p($out, $title, 'H5P.MultiChoice', 1, 16, mc_params($question, $answers));
}
