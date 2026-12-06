<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['copied'] = 'Đã sao chép!';
$string['copy'] = 'Sao chép';
$string['copytoclipboard'] = 'Sao chép vào khay nhớ tạm';
$string['installer'] = '<h1>Thiết lập thư viện thành phần</h1>
<div class="alert alert-warning">Trước khi bạn có thể xem nội dung của thư viện thành phần, bạn cần có quyền truy cập shell vào bản cài đặt Moodle của mình và có thể ghi vào thư mục /admin/tool/comComponentlibrary và cài đặt npm trên máy chủ Moodle của bạn.</div>
<p>Cài đặt NVM và Node: <a target="_blank" href="https://moodledev.io/general/development/tools/nodejs">https://moodledev.io/general/development/tools/nodejs</a></p>
<p>Nếu đáp ứng các yêu cầu này, bạn có thể điều hướng đến thư mục gốc Moodle của mình và chạy:</p>
<pre>$ npm install</pre>
<pre>$ npm install grunt</pre>
<p>Điều này sẽ tìm nạp tất cả các gói cần thiết để xây dựng tài liệu thư viện thành phần.</p>
<p>Sau khi chúng được cài đặt, bạn có thể chạy:</p>
<pre>$ grunt thư viện thành phần</pre>
<p>Để biết thêm thông tin, hãy xem tệp README.md trong plugin này.</p>';
$string['pluginname'] = 'Thư viện thành phần giao diện người dùng';
$string['privacy:metadata'] = 'Plugin thư viện Thành phần không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['runjsdoc'] = 'Tài liệu JavaScript được tạo riêng cho thư viện thành phần. Để tạo nó, vui lòng chạy `grunt jsdoc`';
$string['showboth'] = 'Hiển thị với cả hai';
$string['showdefault'] = 'Hiển thị mặc định';
$string['showhelp'] = 'Hiển thị với sự trợ giúp';
$string['showmixed'] = 'Hiển thị hỗn hợp';
$string['showrequired'] = 'Hiển thị với yêu cầu';
$string['toggleviewinfo'] = 'Chuyển đổi chế độ xem của phiên bản biểu mẫu này';
