<?php
// Nội dung chữ (HTML) cho các trang dựng bằng build_course.php.
// Phần ghi "DEMO" là nội dung giữ chỗ: nhóm nội dung thay bằng bản chính thức sau.
// Trang dùng class edtech-doc (CSS nằm trong local_edtech/styles.css), không dùng <style> riêng.

defined('MOODLE_INTERNAL') || die();

/** Ảnh ếch Tếch trong plugin (đường dẫn tương đối, chạy với mọi tên miền). */
function edtech_frog(string $pose, int $w = 140, string $class = 'edtech-doc__frog'): string {
    return '<img class="' . $class . '" src="/local/edtech/pix/frog/' . $pose . '.webp" alt="" width="' . $w . '">';
}

/** Nhãn DEMO. */
function edtech_demo(string $text = 'DEMO'): string {
    return '<span class="edtech-demo">' . $text . '</span>';
}

/** Điền ảnh huy hiệu thật (tìm theo tên trong khoá) vào các chỗ giữ chỗ của trang hướng dẫn. */
function edtech_fill_badges(string $html): string {
    global $DB;
    $course = (int) $DB->get_field('course', 'id', ['shortname' => 'CANVA-EDTECH-01']);
    $ctx = \context_course::instance($course);
    $find = function(string $like) use ($DB, $course) {
        $rec = $DB->get_record_select('badge', 'courseid = ? AND status IN (1, 3) AND ' . $DB->sql_like('name', '?'), [$course, $like],
            'id', 'id', IGNORE_MULTIPLE);
        return $rec ? (int) $rec->id : 0;
    };
    $map = ['/pluginfile.php/BADGE_SILVER' => 'Sao bạc · Bài 0.1%', '/pluginfile.php/BADGE_GOLD' => 'Huy hiệu vàng · Module 0%',
        '/pluginfile.php/BADGE_STREAK7' => 'Chuỗi 7 ngày học', '/pluginfile.php/BADGE_COURSE' => 'Hoàn thành khóa học%'];
    foreach ($map as $placeholder => $like) {
        $id = $find($like);
        if ($id) {
            $url = \moodle_url::make_pluginfile_url($ctx->id, 'badges', 'badgeimage', $id, '/', 'f1', false)->out_as_local_url(false);
            $html = str_replace($placeholder, $url, $html);
        }
    }
    return $html;
}

$C = [];

$C['section0_summary'] = '<div class="edtech-doc edtech-doc--compact"><p>Bắt đầu ở đây: làm quen với ếch Tếch, xem cách dùng khoá, chọn lộ trình và làm '
    . '<b>bài tự kiểm tra đầu vào</b>. Học xong từng mục mới mở mục tiếp theo.</p></div>';

$C['welcome_label'] = '<div class="edtech-doc edtech-welcome">' . edtech_frog('wave', 150)
    . '<div><p class="edtech-doc__eyebrow">Chào mừng bạn đến với khoá Canva</p>'
    . '<h3>Học thiết kế bằng cách làm ra sản phẩm của chính bạn</h3>'
    . '<p>Mình là <b>Ếch Tếch</b>, linh vật của CLB EdTech Bách Khoa. Khoá này giúp bạn làm slide, poster, bài đăng, CV và infographic '
    . 'bằng Canva: gọn mắt hơn, nhanh hơn và mang dấu ấn riêng. Mỗi bài cho ra một sản phẩm thật.</p>'
    . '<p class="edtech-doc__steps"><span>① Giới thiệu bản thân</span><span>② Xem cách dùng khoá</span><span>③ Đọc lộ trình</span>'
    . '<span>④ Chọn lộ trình</span><span>⑤ Tự kiểm tra đầu vào</span></p></div></div>';

$C['survey_intro'] = '<p>Ếch Tếch muốn biết bạn là ai để gọi tên và gợi ý bài phù hợp. Mất khoảng 2 phút. '
    . 'Câu trả lời chỉ ban tổ chức khoá xem được.</p>';

$C['features_intro'] = '<p>Mọi tính năng của khoá trong một trang: video tương tác và phụ đề, kiểm tra nhanh, sao và XP, ôn tập kiểu Anki, chuỗi ngày học, '
    . 'thẻ bảo vệ, bảng xếp hạng, huy hiệu, chứng nhận, bài đọc dạng PDF, sáng/tối, trang cá nhân.</p>';

$C['features'] = '<div class="edtech-doc">'
    . '<div class="edtech-doc__hero">' . edtech_frog('magnifier', 130) . '<div><p class="edtech-doc__eyebrow">Hướng dẫn sử dụng</p>'
    . '<h2>Khoá học hoạt động thế nào?</h2><p>Đọc lướt 5 phút. Bạn có thể quay lại trang này bất cứ lúc nào từ mục lục bên trái.</p></div></div>'

    . '<p class="edtech-doc__callout"><b>5 điều cần nhớ:</b> (1) học xong mục trước thì mục sau mới mở; (2) làm đúng ngay <b>lần đầu</b> để nhận sao; '
    . '(3) vào học mỗi ngày một chút để giữ <b>chuỗi</b>; (4) <b>XP</b> quyết định cấp độ và thứ hạng tháng; (5) kẹt thì bấm nút <b>Góp ý</b> ở góc dưới bên phải.</p>'

    . '<h3>1. Bố cục màn hình</h3>'
    . '<div class="edtech-doc__grid">'
    . '<div class="edtech-doc__card"><b>Cột trái · Mục lục</b><p>Mở đầu khoá học, Module 0, 1, 2, 3 và thử thách. Mục có ổ khoá <i class="edt-i3d edt-i3d--khoa" aria-hidden="true"></i> sẽ mở khi bạn học xong mục trước. Bấm nút « để ẩn/hiện.</p></div>'
    . '<div class="edtech-doc__card"><b>Ở giữa · Bài học</b><p>Chỉ hiện nội dung của mục bạn chọn. Khi chưa chọn bài, ếch Tếch đứng đây nhắc bạn và có nút <b>Tiếp tục học</b>. Học xong phần đang mở, nút dẫn bạn tới Phòng tranh.</p></div>'
    . '<div class="edtech-doc__card"><b>Cột phải · Góc học tập</b><p>Ô ôn tập nhanh, chuỗi ngày học, sao, thẻ bảo vệ, huy hiệu, bảng xếp hạng, cấp độ và XP. Bấm nút ở mép phải để ẩn khi cần tập trung.</p></div>'
    . '<div class="edtech-doc__card"><b>Góc trên bên phải</b><p>Ảnh đại diện (trang cá nhân, đăng xuất), bánh răng (âm thanh, cỡ chữ, chuyển động), nút sáng/tối. Trên điện thoại, mục lục và góc học tập nằm sau hai nút ở hai mép màn hình.</p></div>'
    . '</div>'

    . '<h3>2. Video tương tác</h3>'
    . '<ul><li><b>Câu hỏi trong video</b>: video tự dừng, bạn trả lời xong thì chọn mức <b>Lại / Khó / Được / Dễ</b> (để hẹn ngày ôn lại) rồi bấm <b>Tiếp tục xem video</b>. Đúng ngay lần đầu được <i class="edt-i3d edt-i3d--sao" aria-hidden="true"></i> sao.</li>'
    . '<li><b>Mục lục chương</b>: bấm một chương để nhảy tới đoạn đó.</li>'
    . '<li><b>Phụ đề tiếng Việt</b>: bấm nút <b>Phụ đề</b> trên thanh điều khiển để bật hoặc tắt (máy nhớ lựa chọn, vẫn hiện khi xem toàn màn hình).</li>'
    . '<li><b>Khung lời thoại</b> bên phải video: chữ sáng lên theo lời nói, bấm một câu để tua tới đoạn đó, có ô tìm kiếm.</li>'
    . '<li>Chỉnh <b>tốc độ</b> (0,5× đến 2×), <b>âm lượng</b>, <b>toàn màn hình</b>.</li></ul>'

    . '<h3>3. Bài đọc, phòng lab và tải PDF</h3>'
    . '<ul><li>Mỗi <b>bài đọc</b> có hai nút ngay dưới tiêu đề: <b>Xem PDF</b> (mở tab mới) và <b>Tải PDF</b> (lưu về máy để đọc offline hoặc in). Lần đầu mở một bài có thể mất vài giây.</li>'
    . '<li>Ở <b>phòng lab</b> và trò chơi: làm xong thì nút <b>Học tiếp</b> ở góc trên sáng lên, bấm để sang bước kế tiếp.</li></ul>'

    . '<h3>4. Sao và XP: hai loại điểm khác nhau</h3>'
    . '<p><b>Sao <i class="edt-i3d edt-i3d--sao" aria-hidden="true"></i></b> là điểm để <b>tiêu</b> (đổi thẻ bảo vệ chuỗi). <b>XP</b> là điểm <b>thành tích</b>: quyết định cấp độ và thứ hạng bảng tháng, không bị trừ khi bạn đổi thẻ.</p>'
    . '<table class="edtech-doc__table"><thead><tr><th>Việc bạn làm</th><th>Sao</th><th>XP</th></tr></thead><tbody>'
    . '<tr><td>Trả lời đúng một câu ở <b>lần làm đầu</b> (kiểm tra nhanh hoặc câu hỏi trong video)</td><td>+10</td><td>+10</td></tr>'
    . '<tr><td>Đúng <b>hết</b> bài kiểm tra nhanh ngay lần đầu</td><td>+10 thưởng thêm</td><td>+10</td></tr>'
    . '<tr><td>Làm lại bài kiểm tra nhanh</td><td>0</td><td>+5 (ít hơn lần đầu, để học thật chứ không "cày")</td></tr>'
    . '<tr><td>Ôn tập nhanh</td><td>+1 mỗi thẻ, tối đa 10 sao mỗi ngày</td><td>0</td></tr>'
    . '<tr><td>Giữ chuỗi trong ngày (học đủ số phút)</td><td>0</td><td>+5</td></tr>'
    . '<tr><td>Xong một bài học · xong một module</td><td>0</td><td>+50 · +50</td></tr>'
    . '<tr><td>Hoàn thành khoá · hoàn thành xuất sắc</td><td>0</td><td>+100 · +100</td></tr>'
    . '</tbody></table>'
    . '<p class="edtech-doc__note">Trả lời sai không được sao hay XP. Xem chi tiết điểm của tháng ở trang Bảng xếp hạng (nút "Cách tính XP").</p>'

    . '<h3>5. Cấp độ</h3>'
    . '<p>XP cộng dồn suốt khoá và không bị mất. Bảy cấp: <b>Tập sự</b> (0) → <b>Học việc</b> (100) → <b>Thợ Canva</b> (250) → <b>Thợ lành nghề</b> (500) → '
    . '<b>Nhà thiết kế</b> (900) → <b>Chuyên gia</b> (1400) → <b>Bậc thầy Canva</b> (2000 XP). Thanh tiến độ cấp ở cột phải và Trang cá nhân cho biết còn bao nhiêu XP nữa để lên cấp.</p>'

    . '<h3>6. Ôn tập nhanh (giống Anki)</h3>'
    . '<p>Câu hỏi bạn đã làm sẽ quay lại ở cột phải <b>đúng lúc bạn sắp quên</b>. Sau mỗi câu, bạn tự chọn mức:</p>'
    . '<table class="edtech-doc__table"><thead><tr><th>Bạn chọn</th><th>Lần ôn đầu</th><th>Các lần sau</th></tr></thead><tbody>'
    . '<tr><td><b class="c-again">Lại</b> (quên rồi)</td><td>10 phút nữa</td><td>10 phút nữa, đếm lại từ đầu</td></tr>'
    . '<tr><td><b class="c-hard">Khó</b></td><td>1 ngày</td><td>khoảng cách cũ × 1,2</td></tr>'
    . '<tr><td><b class="c-good">Được</b></td><td>3 ngày</td><td>khoảng cách cũ × 2,5</td></tr>'
    . '<tr><td><b class="c-easy">Dễ</b></td><td>5 ngày</td><td>khoảng cách cũ × 3,25</td></tr>'
    . '</tbody></table><p class="edtech-doc__note">Ví dụ chọn "Được" liên tục: 3 ngày → 7–8 ngày → 19 ngày → 47 ngày → tối đa 60 ngày. Chọn "Khó" hay "Lại" nhiều thì câu đó quay lại dày hơn.</p>'

    . '<h3>7. Chuỗi ngày học <i class="edt-i3d edt-i3d--lua" aria-hidden="true"></i> và thẻ bảo vệ <i class="edt-i3d edt-i3d--khien" aria-hidden="true"></i></h3>'
    . '<ul><li>Mỗi ngày học đủ <b>một nửa</b> số phút mục tiêu của lộ trình bạn chọn là giữ được chuỗi (lộ trình Tự do: học ít nhất <b>5 phút</b> mỗi ngày).</li>'
    . '<li>Thời gian học được tính khi bạn đang mở bài trong khoá và có thao tác (hoặc đang xem video).</li>'
    . '<li>Bỏ lỡ một ngày: nếu có <b>thẻ bảo vệ</b>, thẻ tự dùng và chuỗi giữ nguyên; nếu không, chuỗi về 0.</li>'
    . '<li>Đổi thẻ ở cột phải: <b>100 <i class="edt-i3d edt-i3d--sao" aria-hidden="true"></i> một thẻ</b>, giữ tối đa <b>2 thẻ</b>.</li>'
    . '<li><b>Đổi lộ trình</b>: bấm "Đổi lộ trình" ở Trang cá nhân. Lộ trình mới có hiệu lực từ <b>ngày hôm sau</b> và mỗi <b>7 ngày</b> đổi được một lần.</li></ul>'

    . '<h3>8. Bảng xếp hạng</h3>'
    . '<p>Cả khoá dùng <b>một bảng chung theo tháng</b>, xếp theo <b>XP kiếm được trong tháng</b>, nên người mới vào giữa tháng vẫn có cơ hội. Bằng XP thì chuỗi dài hơn đứng trên, rồi ai đạt mức đó trước. '
    . 'Có ba thẻ: <b>Tháng này</b>, <b>Tháng trước</b> và <b>Bảng vàng</b> (những người từng lên top). Sang tháng, bảng làm mới nhưng cấp độ vẫn giữ. '
    . 'Ngày 1 hằng tháng, <b>top 5</b> và <b>người tiến bộ nhất</b> nhận thư chúc mừng cùng phần thưởng qua email.</p>'

    . '<h3>9. Huy hiệu và chứng nhận</h3>'
    . '<div class="edtech-doc__badges"><figure><img src="/pluginfile.php/BADGE_SILVER" alt="" width="72"><figcaption><b>Sao bạc</b> khi xong một bài học</figcaption></figure>'
    . '<figure><img src="/pluginfile.php/BADGE_GOLD" alt="" width="72"><figcaption><b>Huy hiệu vàng</b> khi xong một module</figcaption></figure>'
    . '<figure><img src="/pluginfile.php/BADGE_STREAK7" alt="" width="72"><figcaption><b>Chuỗi 7 ngày</b> (và Chuỗi 30 ngày)</figcaption></figure>'
    . '<figure><img src="/pluginfile.php/BADGE_COURSE" alt="" width="72"><figcaption><b>Hoàn thành khoá</b> khi thử thách cuối đạt từ 70 điểm</figcaption></figure></div>'
    . '<ul><li>Còn có huy hiệu <b>Chăm ôn tập</b> (ôn đủ 50 thẻ) và <b>Thiết kế xuất sắc</b> (giáo viên trao cho sản phẩm nổi bật).</li>'
    . '<li><b>Chứng nhận</b> (PDF, kèm thư chúc mừng gửi qua email): <b>hoàn thành khoá</b> khi thử thách cuối khoá từ <b>70/100</b> điểm; <b>hoàn thành xuất sắc</b> từ <b>85/100</b> điểm. '
    . 'Cần xác nhận Gmail để nhận chứng nhận. Xem lại ở Trang cá nhân.</li></ul>'

    . '<h3>10. Sáng/tối, âm thanh, cỡ chữ</h3>'
    . '<ul><li>Nút Sáng/Tối ở góc trên: sáng, tối hoặc theo máy.</li>'
    . '<li>Bánh răng: bật/tắt và chỉnh âm lượng <b>nhạc nền</b>, <b>âm thanh hiệu ứng</b>, <b>tiếng ếch Tếch</b>; đổi cỡ chữ; giảm chuyển động; bật/tắt email nhắc học lúc 19:30.</li></ul>'

    . '<h3>11. Trang cá nhân</h3>'
    . '<p>Bấm ảnh đại diện → <b>Trang cá nhân & thành tích</b>: cấp độ và XP, chuỗi, kỷ lục, sao, thẻ bảo vệ, huy hiệu, chứng nhận, lịch học 12 tuần, hạng của bạn và nút <b>Đổi lộ trình</b>.</p>'

    . '<h3>12. Cần giúp?</h3>'
    . '<p>Hỏi bài ở <b>Diễn đàn Hỏi đáp</b>. Góp ý, báo lỗi hay nhờ trợ giúp: bấm nút <b>Góp ý</b> có hình ếch ở góc dưới bên phải màn hình.</p>'
    . '</div>';

$C['guide'] = '<div class="edtech-doc">'
    . '<div class="edtech-doc__hero">' . edtech_frog('book', 130) . '<div><p class="edtech-doc__eyebrow">Hướng dẫn học tập</p>'
    . '<h2>Lộ trình khoá học và cách học mỗi bài</h2><p>Khoá miễn phí, học online, mỗi bài ra một sản phẩm. Hoàn thành mục trước thì mục sau mới mở.</p></div></div>'

    . '<h3>Bản đồ khoá học</h3>'
    . '<ol class="edtech-doc__map">'
    . '<li><b>Mở đầu khoá học</b><span>Làm quen, chọn lộ trình, tự kiểm tra đầu vào</span></li>'
    . '<li><b>Module 0 · Nền tảng</b><span>0.1 Thao tác nền · 0.2 Bốn nguyên tắc nhìn</span></li>'
    . '<li class="is-soon"><b>Module 1 · Poster và bài đăng</b><span>1.1 – 1.4: poster tuyển thành viên, poster sự kiện, chữ làm điểm nhấn, xuất file và đổi cỡ</span></li>'
    . '<li class="is-soon"><b>Module 2 · Slide thuyết trình</b><span>2.1 Bộ 8 slide · 2.2 Slide số liệu và quy trình</span></li>'
    . '<li class="is-soon"><b>Module 3 · CV và infographic</b><span>3.1 CV một trang · 3.2 Infographic · game ôn tập</span></li>'
    . '<li class="is-soon"><b>Thử thách cuối khoá</b><span>Một infographic chủ đề tự chọn, từ 70/100 điểm nhận chứng nhận</span></li>'
    . '</ol>'
    . '<p class="edtech-doc__callout"><i class="edt-i3d edt-i3d--khoa" aria-hidden="true"></i> <b>Bản demo:</b> hiện mở đến hết Module 0. Module 1–3 và thử thách đã hiện tên bài để bạn xem trước, sẽ mở khi nội dung hoàn tất. '
    . 'Xong Module 0 bạn nhận <b>chứng nhận Module 0 (bản demo)</b>. Bản chính thức: chứng nhận cấp khi xong cả khoá.</p>'

    . '<h3>Mỗi bài học gồm 5 bước</h3>'
    . '<ol class="edtech-doc__steplist">'
    . '<li><b>Xem video tương tác</b> (10–14 phút, có câu hỏi giữa video và lời thoại bên phải).</li>'
    . '<li><b>Đọc tóm tắt</b> các thao tác và lý do đằng sau.</li>'
    . '<li><b>Kiểm tra nhanh</b> 3 câu: đúng 2/3 là qua, làm lại thoải mái (sao chỉ tính lần đầu).</li>'
    . '<li><b>Làm theo phiếu hướng dẫn</b>: tự đánh dấu từng bước trên file mẫu Canva.</li>'
    . '<li><b>Nộp sản phẩm</b> của bạn. Xong bài nhận <b>sao bạc</b>; xong module nhận <b>huy hiệu vàng</b>.</li>'
    . '</ol>'
    . '<p>Bài tự kiểm tra đầu vào từ <b>70 điểm</b> trở lên: khi Module 1 mở, bạn được đi thẳng Module 1, bỏ qua Module 0.</p>'

    . '<h3>Chọn lộ trình cá nhân</h3>'
    . '<p>Toàn khoá khoảng <b>11,5 giờ</b>: 10 bài × ~50 phút (video 12, đọc 5, kiểm tra 3, thực hành 25, tự chấm 5), tự kiểm tra 25 phút, '
    . 'mở đầu 15 phút, thử thách cuối khoá ~100 phút, cộng thời gian ôn tập. Chia cho số ngày của lộ trình rồi làm tròn để dễ nhớ:</p>'
    . '<table class="edtech-doc__table"><thead><tr><th>Lộ trình</th><th>Mục tiêu mỗi ngày</th><th>Giữ chuỗi khi học ít nhất</th><th>Nhịp gợi ý</th></tr></thead><tbody>'
    . '<tr><td><b>1 tháng</b></td><td>25 phút</td><td>13 phút</td><td>khoảng 1 bài mỗi 2 ngày</td></tr>'
    . '<tr><td><b>3 tháng</b></td><td>10 phút</td><td>5 phút</td><td>khoảng 1 bài mỗi 5 ngày</td></tr>'
    . '<tr><td><b>6 tháng</b></td><td>5 phút</td><td>3 phút</td><td>khoảng 1 bài mỗi 10 ngày</td></tr>'
    . '<tr><td><b>Tự do</b></td><td>tuỳ bạn</td><td>5 phút mỗi ngày</td><td>học khi rảnh</td></tr>'
    . '</tbody></table>'
    . '<p class="edtech-doc__note">"Giữ chuỗi" = một nửa mục tiêu, làm tròn lên. Lộ trình Tự do cần học ít nhất 5 phút mỗi ngày. '
    . 'Đổi lộ trình ở <b>Trang cá nhân</b> (nút "Đổi lộ trình"): có hiệu lực từ ngày hôm sau, mỗi 7 ngày đổi được một lần. '
    . 'Bảng xếp hạng là một bảng chung theo XP của tháng, không tách theo lộ trình.</p>'

    . '<h3>Mẹo học hiệu quả</h3>'
    . '<ul><li>Học đều mỗi ngày một chút tốt hơn học dồn: chuỗi <i class="edt-i3d edt-i3d--lua" aria-hidden="true"></i> giúp bạn giữ nhịp.</li>'
    . '<li>Ôn ở ô <b>Ôn tập nhanh</b> mỗi lần vào khoá: chỉ mất 1–2 phút.</li>'
    . '<li>Khoe sản phẩm ở <b>Phòng tranh</b>, góp ý cho bạn khác để nhìn ra lỗi của chính mình.</li></ul>'
    . '</div>';

$C['path_intro'] = '<p>Chọn nhịp học hợp với bạn. Lộ trình quyết định số phút cần học mỗi ngày để giữ chuỗi. '
    . 'Đổi lại được (có hiệu lực từ hôm sau, mỗi 7 ngày một lần) ở Trang cá nhân.</p>';

$C['iv_v1_intro'] = '<p>' . edtech_demo('VIDEO DEMO') . ' Video mở đầu 2 phút: khoá học dạy gì, cách học từng bài, thử thách cuối khoá. '
    . 'Video thật do nhóm nội dung cung cấp sau.</p>';
$C['iv_01_intro'] = '<p>' . edtech_demo('VIDEO DEMO') . ' Bài 0.1 gồm 5 đoạn có mục lục: tìm và chọn mẫu, lớp (Layers), thước kẻ và đường gióng, '
    . 'nhóm và phím tắt, lưu và tải về. Có 3 câu hỏi trong video.</p>';
$C['iv_02_intro'] = '<p>' . edtech_demo('VIDEO DEMO') . ' Bài 0.2: bốn nguyên tắc nhìn (phân cấp, căn lề, khoảng trắng, màu và font) qua so sánh trước và sau. '
    . 'Có 2 câu hỏi trong video.</p>';
$C['iv_endscreen'] = '<p>Xong video! Đọc tóm tắt rồi làm bài kiểm tra nhanh để nhận sao nhé.</p>';

$C['m0_summary_prefix'] = '';

$C['game_intro'] = '<p>' . edtech_demo('TRÒ CHƠI DEMO') . ' 6 câu hỏi chọn nhanh ôn lại Module 0. Trả lời đúng thì tự qua câu tiếp, '
    . 'có âm thanh vui. Chơi lại bao nhiêu lần cũng được (không bắt buộc để nhận chứng nhận).</p>';

$C['cert_intro'] = '<p>' . edtech_demo('BẢN DEMO') . ' Chứng nhận được cấp ngay khi bạn hoàn thành Module 0 (hai bài 0.1 và 0.2). '
    . 'Hệ thống gửi bản PDF qua email và bạn tải được ở đây. Bản chính thức sau này: chứng nhận cấp khi xong cả khoá học.</p>';

$C['soon_prefix'] = '<p class="edtech-soon"><i class="edt-i3d edt-i3d--khoa" aria-hidden="true"></i> Sắp mở. Bản demo mở đến hết Module 0; bạn xem trước được tên các bài bên dưới.</p>';

return $C;
