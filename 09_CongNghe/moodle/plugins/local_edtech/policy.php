<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Chính sách quyền riêng tư và Điều khoản sử dụng (trang công khai, không cần đăng nhập).
 * Google cần hai đường dẫn này để mở "Đăng nhập bằng Google" cho mọi người:
 *   /local/edtech/policy.php#quyen-rieng-tu   và   /local/edtech/policy.php#dieu-khoan
 *
 * @package    local_edtech
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// phpcs:disable moodle.Files.RequireLogin.Missing -- Trang công khai cho người chưa đăng nhập.
require_once(__DIR__ . '/../../config.php');

$contact = s((string) ($CFG->supportemail ?? ''));
$home = (new moodle_url('/local/edtech/index.php', ['view' => 1]))->out(false);
$updated = '05/12/2026';

header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Chính sách quyền riêng tư và Điều khoản · Khoá học Canva</title>
<meta name="description" content="Khoá học Canva của CLB EdTech Bách Khoa thu thập dữ liệu gì, dùng để làm gì, và điều khoản sử dụng khoá học.">
<link rel="icon" href="pix/icon-192.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<style>
  /* Cùng bảng màu với landing (landing/assets/landing2.css). */
  :root { --font-sans: "Nunito", system-ui, -apple-system, "Segoe UI", sans-serif; --text: #14173f; --text-muted: #5d6590;
    --border: #dfe6fa; --surface: #fff; --bg: #fbfdff; --primary: #00c0f0; --brand-text: #3a55bd; }
  body { margin: 0; font-family: var(--font-sans); font-size: 17px; line-height: 1.7; color: var(--text); background: var(--bg); -webkit-font-smoothing: antialiased; }
  .top { position: sticky; top: 0; z-index: 2; background: color-mix(in srgb, var(--bg) 88%, transparent); backdrop-filter: blur(10px); border-bottom: 1px solid var(--border); }
  .top__in { max-width: 760px; margin: 0 auto; padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
  .top img { height: 30px; width: auto; display: block; }
  .top a.back { color: var(--brand-text); font-weight: 700; font-size: 15px; text-decoration: none; }
  main { max-width: 760px; margin: 0 auto; padding: 40px 20px 80px; }
  h1 { font-size: clamp(30px, 5vw, 40px); line-height: 1.15; letter-spacing: -0.01em; margin: 0 0 10px; font-weight: 900; }
  .meta { color: var(--text-muted); font-size: 15px; margin: 0 0 28px; }
  nav.toc { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 36px; }
  nav.toc a { padding: 8px 14px; border: 2px solid var(--border); border-bottom-width: 4px; border-radius: 14px; color: var(--text); text-decoration: none; font-weight: 800; font-size: 15px; }
  nav.toc a:hover { border-color: var(--primary); }
  section { scroll-margin-top: 80px; padding-top: 8px; }
  h2 { font-size: 26px; letter-spacing: -0.01em; margin: 32px 0 6px; font-weight: 900; }
  h3 { font-size: 18px; margin: 24px 0 4px; font-weight: 700; }
  p, li { margin: 0 0 10px; }
  ul { padding-left: 22px; margin: 0 0 12px; }
  .card { background: var(--surface); border: 2px solid var(--border); border-radius: 18px; padding: 18px 22px; margin: 16px 0; }
  a { color: var(--brand-text); }
  hr { border: 0; border-top: 1px solid var(--border); margin: 48px 0 8px; }
</style>
</head>
<body>
<header class="top"><div class="top__in">
  <a href="<?php echo s($home); ?>"><img src="pix/logo-full.png" alt="CLB EdTech Bách Khoa"></a>
  <a class="back" href="<?php echo s($home); ?>">← Về trang khoá học</a>
</div></header>
<main>
  <h1>Chính sách quyền riêng tư và Điều khoản sử dụng</h1>
  <p class="meta">Sản phẩm kết thúc học phần môn E-learning, không phải khoá học chính thức của CLB EdTech Bách Khoa · Cập nhật <?php echo $updated; ?></p>
  <p class="meta"><b>Lưu ý:</b> logo CLB được dùng khi đã xin phép. Toàn bộ thông tin trên trang (tài khoản, bài làm, điểm) sẽ bị xoá khi kết thúc học phần.</p>
  <nav class="toc" aria-label="Mục lục">
    <a href="#quyen-rieng-tu">Quyền riêng tư</a>
    <a href="#dieu-khoan">Điều khoản sử dụng</a>
    <a href="#lien-he">Liên hệ</a>
  </nav>

  <section id="quyen-rieng-tu">
    <h2>Chính sách quyền riêng tư</h2>
    <div class="card"><b>Tóm tắt:</b> chúng mình chỉ lấy những gì cần để bạn học và nhận chứng nhận. Không bán, không cho thuê, không chia sẻ dữ liệu của bạn để quảng cáo.</div>

    <h3>1. Chúng mình thu thập gì</h3>
    <ul>
      <li><b>Khi đăng ký:</b> họ tên, địa chỉ Gmail, mật khẩu (chỉ lưu dạng đã mã hoá, không ai đọc được) và vai trò bạn chọn (học viên hoặc giáo viên).</li>
      <li><b>Khi đăng nhập bằng Google:</b> Google chỉ gửi cho chúng mình <b>tên, địa chỉ email và ảnh đại diện</b> của bạn. Chúng mình không xem được mật khẩu Google, Gmail, Drive hay bất kỳ dữ liệu nào khác trong tài khoản Google của bạn.</li>
      <li><b>Khi học:</b> tiến độ bài học, câu trả lời trong bài kiểm tra và video tương tác, sản phẩm bạn nộp, điểm, sao, chuỗi ngày học, huy hiệu, chứng nhận, góp ý bạn gửi.</li>
      <li><b>Thông tin kỹ thuật:</b> cookie đăng nhập (cookie "Giữ tôi đăng nhập" lưu tối đa 30 ngày) và nhật ký truy cập để hệ thống chạy ổn định.</li>
    </ul>

    <h3>2. Dùng để làm gì</h3>
    <ul>
      <li>Tạo tài khoản, cho bạn vào học và ghi nhớ bạn đang học tới đâu.</li>
      <li>Chấm bài, cấp huy hiệu và chứng nhận mang tên bạn.</li>
      <li>Gửi thông báo về khoá học, chứng nhận và quà cho top 5 hằng tháng về Gmail của bạn.</li>
      <li>Hiện tên hiển thị của bạn trên bảng xếp hạng cho các học viên cùng lộ trình.</li>
      <li>Cải thiện khoá học từ góp ý và số liệu học tập chung.</li>
    </ul>

    <h3>3. Chia sẻ với ai</h3>
    <p>Chỉ ban tổ chức và giảng viên của khoá xem được dữ liệu học tập của bạn. Chúng mình không bán hay chia sẻ dữ liệu cho bên thứ ba, trừ khi pháp luật yêu cầu. Google chỉ tham gia ở bước đăng nhập nếu bạn chọn "Đăng nhập bằng Google".</p>

    <h3>4. Lưu trữ và bảo vệ</h3>
    <p>Dữ liệu được lưu trên máy chủ Moodle do CLB EdTech Bách Khoa quản lý, truy cập qua kết nối mã hoá (HTTPS). Mật khẩu được mã hoá một chiều. Chúng mình giữ dữ liệu trong thời gian khoá học hoạt động và xoá khi bạn yêu cầu.</p>

    <h3>5. Quyền của bạn</h3>
    <p>Bạn có thể xem và sửa thông tin cá nhân trong trang hồ sơ, hoặc gửi email để yêu cầu xuất hay xoá toàn bộ dữ liệu của mình. Nếu bạn dùng "Đăng nhập bằng Google", bạn có thể gỡ quyền truy cập bất cứ lúc nào tại <a href="https://myaccount.google.com/permissions" rel="noopener">myaccount.google.com/permissions</a>.</p>

    <h3>6. Học viên dưới 16 tuổi</h3>
    <p>Nếu bạn dưới 16 tuổi, hãy hỏi ý kiến bố mẹ hoặc người giám hộ trước khi đăng ký.</p>
  </section>

  <hr>
  <section id="dieu-khoan">
    <h2>Điều khoản sử dụng</h2>
    <ul>
      <li><b>Miễn phí.</b> Khoá học không thu phí. Chứng nhận do CLB EdTech Bách Khoa cấp, không phải văn bằng chính quy.</li>
      <li><b>Một người, một tài khoản.</b> Dùng thông tin thật, không chia sẻ tài khoản, không tạo tài khoản ảo hay tự động.</li>
      <li><b>Bài nộp là của bạn.</b> Bạn giữ quyền với sản phẩm mình làm. Khi nộp, bạn đồng ý cho giảng viên xem để chấm, và nếu bạn bật chia sẻ thì cho các học viên khác xem trong khoá.</li>
      <li><b>Tôn trọng nhau.</b> Không đăng nội dung xúc phạm, vi phạm bản quyền hay quảng cáo trong diễn đàn và phần góp ý. Ban tổ chức có thể ẩn nội dung hoặc khoá tài khoản vi phạm.</li>
      <li><b>Tài liệu khoá học</b> (video, bài đọc, mẫu) thuộc CLB EdTech Bách Khoa, chỉ dùng để học, không đăng lại hay bán.</li>
      <li><b>Canva</b> là thương hiệu của Canva Pty Ltd. Khoá học không do Canva tài trợ hay liên kết.</li>
      <li>Điều khoản có thể được cập nhật; ngày cập nhật ghi ở đầu trang.</li>
    </ul>
  </section>

  <hr>
  <section id="lien-he">
    <h2>Liên hệ</h2>
    <p>Ban tổ chức khoá học Canva, CLB EdTech Bách Khoa.<?php if ($contact !== '') : ?>
      Email: <a href="mailto:<?php echo $contact; ?>"><?php echo $contact; ?></a>.<?php endif; ?></p>
  </section>
</main>
</body>
</html>
