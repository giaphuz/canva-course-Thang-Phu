<?php
// Bản dịch tiếng Việt bổ sung cho những chữ còn tiếng Anh trên giao diện học viên (gói tiếng Việt chính thức của
// Moodle 5.3 chưa dịch). Ghi vào $CFG->dataroot/lang/vi_local/ (cơ chế "tuỳ chỉnh ngôn ngữ" chuẩn của Moodle).
//
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe/moodle/build/vi_local_strings.php
//
// Lưu ý: nếu sau này dùng Quản trị site › Ngôn ngữ › Tuỳ chỉnh ngôn ngữ rồi "Lưu vào gói", hãy chạy lại script này.

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');

$t = [
    'moodle' => [
        'loginenterpassword' => 'Nhập mật khẩu',
        'loginenterusernameoremail' => 'Nhập tên tài khoản hoặc email',
        'loginforgotpassword' => 'Quên mật khẩu?',
        'loginseparatoror' => 'HOẶC',
        'showless' => 'Thu gọn',
        'showmore' => 'Xem thêm',
        'statusdone' => 'Đã xong',
    ],
    'blog' => ['myprofilesiteblogs' => 'Xem các bài blog của trang'],
    'completion' => [
        'completionrequirements' => 'Điều kiện hoàn thành:',
        'detail_desc:receivegrade' => 'Có điểm',
        'detail_desc:receivepassgrade' => 'Đạt điểm qua',
        'done' => 'Đã xong',
        'todo' => 'Cần làm',
    ],
    'course' => [
        'completion_manual:done' => 'Đã xong',
        'completion_manual:markdone' => 'Đánh dấu đã xong',
        'completionrequirements' => 'Điều kiện hoàn thành của {$a}',
    ],
    // Bảng điều khiển: "Tổng quan về khoá học" và "Mốc thời gian".
    'block_myoverview' => [
        'zero_default_title' => 'Bạn chưa vào khoá học nào.',
        'zero_default_intro' => 'Khi đơn vào khoá được duyệt, khoá sẽ hiện ở đây. Xem và gửi đơn vào các khoá ở mục Tổng quan khoá học trên thanh trên cùng.',
        'allincludinghidden' => 'Tất cả (kể cả đã ẩn)',
        'card' => 'Thẻ',
        'list' => 'Danh sách',
        'summary' => 'Tóm tắt',
        'inprogress' => 'Đang học',
        'future' => 'Sắp diễn ra',
        'past' => 'Đã kết thúc',
        'favourites' => 'Đã gắn sao',
        'searchcourses' => 'Tìm khoá học',
        'sortbytitle' => 'Xếp theo tên khoá',
        'sortbylastaccessed' => 'Xếp theo lần vào gần nhất',
        'lastaccessed' => 'Lần vào gần nhất',
        'completepercent' => 'Đã học {$a}%',
    ],
    'block_recentlyaccesseditems' => [
        'pluginname' => 'Mới mở gần đây',
        'moreitems' => 'Xem thêm',
        'noitems' => 'Chưa mở hoạt động nào',
    ],
    'calendar' => ['fullcalendar' => 'Xem cả lịch'],
    'block_timeline' => [
        'nocoursesinprogress' => 'Chưa có khoá đang học',
        'next7days' => '7 ngày tới',
        'next30days' => '30 ngày tới',
        'next3months' => '3 tháng tới',
        'next6months' => '6 tháng tới',
        'overdue' => 'Quá hạn',
        'all' => 'Tất cả',
        'sortbydates' => 'Xếp theo ngày',
        'sortbycourses' => 'Xếp theo khoá',
        'searchevents' => 'Tìm theo loại hoạt động hoặc tên',
        'noevents' => 'Không có việc nào cần làm',
        'moreactivities' => 'Xem thêm hoạt động',
    ],
    // Thư xác nhận khi đổi địa chỉ email (gói tiếng Việt gốc chưa dịch).
    'auth' => [
        'emailupdatetitle' => 'Xác nhận đổi email tại {$a->site}',
        'emailupdatemessage' => 'Chào {$a->firstname},

Bạn vừa yêu cầu đổi địa chỉ email của tài khoản tại {$a->site}.

Để xác nhận, bạn bấm vào liên kết dưới đây:

<a href="{$a->url}">Xác nhận đổi email</a>


Liên kết chỉ dùng được trong <strong>10 phút</strong>. Nếu bạn không yêu cầu đổi email, hãy bỏ qua thư này.

{$a->supportemail}',
    ],
    'form' => ['togglesensitive' => 'Hiện/ẩn mật khẩu'],
    'grades' => [
        'contributiontocoursetotal' => 'Đóng góp vào tổng điểm khoá',
        'pass' => 'Đạt',
        'showcontributiontocoursetotal' => 'Hiện phần đóng góp vào tổng điểm khoá',
    ],
    'h5p' => ['showless' => 'Thu gọn', 'showmore' => 'Xem thêm'],
    'message' => [
        'nopermissiontosend' => 'Bạn không có quyền gửi tin nhắn trong cuộc trò chuyện này',
        'privacy_desc' => 'Bạn có thể giới hạn ai được nhắn tin cho bạn',
        'shownotificationwindownonew' => 'Mở cửa sổ thông báo (không có thông báo mới)',
        'shownotificationwindowwithcount' => 'Mở cửa sổ thông báo ({$a} thông báo mới)',
        'togglemessagemenu' => 'Mở/đóng ngăn tin nhắn',
    ],
    'availability_completion' => [
        'requires_complete' => '<strong>{$a}</strong>',
        'requires_not_complete_pass' => 'Hoạt động <strong>{$a}</strong> chưa hoàn thành nhưng đã đạt',
        'requires_not_complete_fail' => 'Hoạt động <strong>{$a}</strong> chưa hoàn thành và chưa đạt',
        'requires_previous_complete' => '<strong>hoạt động ngay trước</strong>',
    ],
    // Câu điều kiện mở bài ngắn lại: "Mở khi xong: ① Chào bạn!…" thay cho "Không hiện hữu trừ khi: Hoạt động … đã hoàn thành".
    'availability' => ['list_root_and' => 'Mở khi xong:', 'list_root_or' => 'Mở khi xong một trong:'],
    'availability_date' => [
        'full_from_date' => 'Từ ngày <strong>{$a}</strong>',
        'short_from' => 'Mở từ <strong>{$a}</strong>',
        'short_from_date' => 'Mở từ <strong>{$a}</strong>',
    ],
    'qtype_multichoice' => ['clearchoice' => 'Bỏ chọn', 'correctansweris' => 'Đáp án đúng là: {$a}'],
    'qtype_match' => ['correctansweris' => 'Đáp án đúng là: {$a}'],
    'qtype_shortanswer' => ['correctansweris' => 'Đáp án đúng là: {$a}'],
    'qtype_ddwtos' => ['correctansweris' => 'Đáp án đúng là: {$a}'],
    'qtype_gapselect' => ['correctansweris' => 'Đáp án đúng là: {$a}'],
    'qtype_ddimageortext' => ['correctansweris' => 'Đáp án đúng là: {$a}'],
    'qtype_ddmarker' => ['correctansweris' => 'Đáp án đúng là: {$a}'],
    'qbehaviour_adaptive' => ['notcomplete' => 'Chưa xong'],
    'qbehaviour_immediatefeedback' => ['notcomplete' => 'Chưa xong'],
    'quiz' => [
        'attemptquiz' => 'Làm bài kiểm tra',
        'attemptsubmitted' => 'Đã nộp bài.',
        'submission_confirmation' => 'Nộp tất cả câu trả lời và kết thúc?',
        'submission_confirmation_unanswered' => 'Số câu chưa trả lời: {$a}',
        'summaryofattemptscaption' => 'Tóm tắt lần làm {$a}',
    ],
    'quiz_overview' => ['done' => 'Đã xong'],
    'tool_dataprivacy' => ['dataretentionsummary' => 'Thời gian lưu dữ liệu'],
    'tool_lp' => ['learningplans' => 'Kế hoạch học tập', 'pluginname' => 'Kế hoạch học tập'],
    'competency' => ['userplans' => 'Kế hoạch học tập'],
    'gradereport_overview' => ['gradesoverview' => 'Tổng quan điểm'],
    'report_usersessions' => ['navigationlink' => 'Phiên đăng nhập'],
    // Bản gốc gõ sai "công đó"; viết lại ngắn, dễ hiểu.
    'choice' => ['publishinfonever' => 'Chỉ bạn và người dạy thấy lựa chọn của bạn.'],
    'customcert' => [
        'mycertificates' => 'Chứng nhận của tôi',
        'emailstudentcertificatelinktext' => 'Xem chứng nhận',
        'getcustomcert' => 'Xem chứng nhận',
    ],
    'interactivevideo' => [
        'changeplaybackspeed' => 'Tốc độ phát',
        'chapterlist' => 'Danh sách chương',
        'chaptermetadata' => 'Thông tin chương',
        'chapters' => 'Chương',
        'closechapterpanel' => 'Đóng mục lục chương',
        'completiondetail:percentage' => 'Hoàn thành {$a}% câu tương tác',
        'completionmarkincomplete' => 'Đã xong',
        'playbackcontrols' => 'Điều khiển phát video',
        'sharethismoment' => 'Chia sẻ thời điểm này (S)',
        'showless' => 'Thu gọn',
        'showmore' => 'Xem thêm',
        'startscreen' => 'Màn hình bắt đầu',
        'todo' => 'Cần làm',
        'togglechapter' => 'Mở/đóng mục lục chương (C)',
        'togglefullscreen' => 'Toàn màn hình (F)',
        // Nút và chú thích trên trình phát và cửa sổ câu hỏi trong video.
        'autoplayblocked' => 'Trình duyệt chặn tự phát. Bấm nút phát để xem.',
        'close' => 'Đóng',
        'completed' => 'Đã xong',
        'copied' => 'Đã sao chép!',
        'copiedtoclipboard' => 'Đã sao chép liên kết!',
        'forward' => 'Tua tới',
        'forwardtooltip' => 'Tua tới (mũi tên phải)',
        'fullscreen' => 'Toàn màn hình',
        'mute' => 'Tắt tiếng',
        'next' => 'Tiếp',
        'pause' => 'Tạm dừng',
        'pausetooltip' => 'Tạm dừng (phím cách)',
        'play' => 'Phát',
        'playbackrate' => 'Tốc độ phát',
        'playpause' => 'Phát / tạm dừng',
        'playtooltip' => 'Phát (phím cách)',
        'playvideo' => 'Phát video',
        'previous' => 'Trước',
        'progress' => 'Tiến độ',
        'progressbar' => 'Thanh thời gian',
        'replay' => 'Xem lại',
        'rewind' => 'Tua lại',
        'rewindtooltip' => 'Tua lại (mũi tên trái)',
        'share' => 'Chia sẻ',
        'skip' => 'Bỏ qua',
        'unmute' => 'Bật tiếng',
        // Khoá dùng sao và XP của riêng khoá (bảng "Hôm nay"), nên không báo "nhận XP" của trình phát: thông báo trung tính.
        'xpearned' => 'Đã ghi nhận câu trả lời của bạn!',
        'xplost' => 'Đã cập nhật kết quả của bạn.',
    ],
    'ivplugin_richtext' => ['speed' => 'Tốc độ phát'],
    'block_completion_progress' => ['showallinfo' => 'Xem đầy đủ thông tin', 'pluginname' => 'Tiến độ hoàn thành',
        'config_default_title' => 'Tiến độ hoàn thành', 'progressbar' => 'Tiến độ hoàn thành', 'overview' => 'Tiến độ từng học viên',
        'mouse_over_prompt' => 'Rê chuột hoặc chạm vào thanh để xem chi tiết.', 'now_indicator' => 'HÔM NAY',
        'progress' => 'Tiến độ', 'submitted' => 'Đã nộp', 'time_expected' => 'Hạn dự kiến', 'lastonline' => 'Lần vào khoá gần nhất',
        'no_visible_activities_message' => 'Chưa có hoạt động nào đang mở.', 'progresscachetime' => 'Tính {$a} trước'],
    'question' => ['questionbank_plural' => 'Ngân hàng câu hỏi'],
    'qbank' => ['modulenameplural' => 'Ngân hàng câu hỏi'],
    'block_xp' => [
        'congratulationsyouleveledup' => 'Chúc mừng!',
        'coolthanks' => 'Tuyệt, cảm ơn!',
        'youleveledupexcl' => 'Bạn đã lên cấp!',
    ],
    'theme_boost' => [
        'colourmode:auto' => 'Theo máy',
        'colourmode:dark' => 'Tối',
        'colourmode:light' => 'Sáng',
        'colourmodeselected' => 'Chế độ màu: {$a}',
    ],
    'theme_boost_union' => ['loginpagelabel_welcome' => 'Chào bạn!'],
    'checklist' => ['or' => 'HOẶC'],
    // Bản tiếng Việt gốc dùng {$a} nên tiêu đề thư thử hiện nguyên chữ "{$a}".
    'admin' => ['testoutgoingmailconf_subject' => '{$a->site}: thư thử. {$a->additional} Gửi lúc: {$a->time}',
        'confirmationpending' => 'Chờ xác nhận email',
        // Chế độ bảo trì bật trên web (Quản trị trang → Máy chủ → Chế độ bảo trì).
        'sitemaintenance' => 'Ếch Tếch đang bảo trì khoá Canva một chút. Bài học, sao, chuỗi ngày học và huy hiệu của bạn vẫn được giữ nguyên. Bạn quay lại sau vài phút nhé!'],
];

// Trang bảo trì khi nâng cấp / khôi phục bằng lệnh (admin/cli/maintenance.php --enable): Moodle lấy từ tệp mẫu này
// trong moodledata. Để trống "Thông báo bảo trì" trong cài đặt thì Moodle mới dùng tệp mẫu.
copy(__DIR__ . '/bao-tri.html', $CFG->dataroot . '/climaintenance.template.html');
echo "Đã cài trang bảo trì: {$CFG->dataroot}/climaintenance.template.html\n";

$dir = $CFG->dataroot . '/lang/vi_local/';
if (!is_dir($dir)) {
    mkdir($dir, $CFG->directorypermissions, true);
}
$total = 0;
foreach ($t as $file => $strings) {
    $path = $dir . $file . '.php';
    $string = [];
    if (file_exists($path)) {
        include($path);
    }
    $merged = array_merge($string, $strings);
    ksort($merged);
    $out = "<?php\n// Bản dịch bổ sung cho khoá Canva (09_CongNghe/moodle/build/vi_local_strings.php).\n\n"
        . "defined('MOODLE_INTERNAL') || die();\n\n";
    foreach ($merged as $key => $value) {
        $out .= '$string[' . var_export($key, true) . '] = ' . var_export($value, true) . ";\n";
    }
    file_put_contents($path, $out);
    $total += count($strings);
}

// Mô tả khối cấp độ (Level Up XP) của khoá đang là câu tiếng Anh mặc định.
if ($DB->get_manager()->table_exists('block_xp_config')) {
    $DB->set_field('block_xp_config', 'blockdescription', 'Xem video, làm bài và góp ý ở Phòng tranh để nhận XP và lên cấp!',
        ['courseid' => 5]);
}

get_string_manager()->reset_caches(true);
mtrace("Đã ghi {$total} chuỗi vào {$dir} và làm mới bộ nhớ đệm chuỗi.");
