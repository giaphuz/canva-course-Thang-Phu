<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['multilangupgradeinfo'] = '<p>Cú pháp bộ lọc đa ngôn ngữ đã được thay đổi trong phiên bản 1.8 nên thẻ &lt;lang&gt; không còn được hỗ trợ nữa.</p>
<p>Ví dụ: &lt;span lang="en" class="multilang"&gt;Xin chào!&lt;/span&gt;&lt;span lang="es" class="multilang"&gt;Hola!&lt;/span&gt;</p>
<p>Bạn có muốn nâng cấp cú pháp trong tất cả các văn bản hiện có bây giờ?</p>';
$string['pluginname'] = 'Nâng cấp đa ngôn ngữ';
$string['privacy:metadata'] = 'Plugin nâng cấp Multilang không lưu trữ bất kỳ dữ liệu cá nhân nào.';
