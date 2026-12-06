<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['check_antivirus_details'] = 'Trạng thái này kiểm tra xem có phát hiện lỗi gần đây hay không dựa trên ngưỡng được đặt trong cài đặt chống vi-rút chính.';
$string['check_antivirus_error'] = '{$a->errors} lỗi đã được phát hiện trong {$a->lookback} gần đây nhất';
$string['check_antivirus_info'] = 'Hiện tại không có trình quét chống vi-rút nào được bật';
$string['check_antivirus_logstore_not_supported'] = 'Không thể xác minh trạng thái của trình quét chống vi-rút do loại cửa hàng nhật ký đã chọn';
$string['check_antivirus_name'] = 'Chống virus';
$string['check_antivirus_ok'] = '{$a->scanners} đã bật (các) trình quét chống vi-rút, không phát hiện thấy sự cố nào trong {$a->lookback} gần đây nhất';
$string['check_configrw_details'] = '<p>Chúng tôi khuyên bạn nên thay đổi quyền của tệp <code>config.php</code> sau khi cài đặt để máy chủ web không thể sửa đổi tệp.
Xin lưu ý rằng biện pháp này không cải thiện đáng kể tính bảo mật của máy chủ, mặc dù nó có thể làm chậm hoặc hạn chế các hoạt động khai thác chung.</p>';
$string['check_configrw_name'] = 'Có thể ghi config.php';
$string['check_configrw_ok'] = 'config.php không thể được sửa đổi bởi các tập lệnh PHP.';
$string['check_configrw_warning'] = 'Các tập lệnh PHP có thể sửa đổi config.php.';
$string['check_cookiesecure_details'] = '<p>Nếu giao tiếp https được bật, bạn nên bật gửi cookie an toàn. Bạn nên chuyển hướng vĩnh viễn từ http sang https và lý tưởng nhất là phân phát cả tiêu đề HSTS.</p>';
$string['check_cookiesecure_error'] = 'Vui lòng bật cookie an toàn';
$string['check_cookiesecure_http'] = 'Bạn phải bật https để sử dụng cookie an toàn';
$string['check_cookiesecure_name'] = 'Cookie an toàn';
$string['check_cookiesecure_ok'] = 'Đã bật cookie an toàn.';
$string['check_crawlers_details'] = '<p>Cài đặt "Mở cho công cụ tìm kiếm" cho phép các công cụ tìm kiếm tham gia các khoá học với quyền truy cập của khách. Không có ích gì khi bật cài đặt này nếu không được phép đăng nhập với tư cách khách.</p>';
$string['check_crawlers_error'] = 'Quyền truy cập của công cụ tìm kiếm được cho phép nhưng quyền truy cập của khách bị vô hiệu hoá.';
$string['check_crawlers_info'] = 'Công cụ tìm kiếm có thể nhập với tư cách là khách.';
$string['check_crawlers_name'] = 'Mở cho các công cụ tìm kiếm';
$string['check_crawlers_ok'] = 'Truy cập công cụ tìm kiếm không được kích hoạt.';
$string['check_defaultuserrole_details'] = '<p>Tất cả người dùng đã đăng nhập đều được cấp các khả năng của vai trò người dùng mặc định. Vui lòng đảm bảo rằng không có khả năng rủi ro nào được phép trong vai trò này.</p>
<p>Loại cũ duy nhất được hỗ trợ cho vai trò người dùng mặc định là <em>Người dùng được xác thực</em>. Không được bật khả năng xem khoá học.</p>
<p>Vui lòng kiểm tra xem tuỳ chọn phê duyệt yêu cầu xoá dữ liệu tự động (tool_dataprivacy | autodatadeletionapproval) có được bật hay không. Người dùng có thể yêu cầu xoá một lượng lớn dữ liệu.</p>';
$string['check_defaultuserrole_error'] = 'Vai trò người dùng mặc định "{$a}" được xác định không chính xác!';
$string['check_defaultuserrole_name'] = 'Vai trò mặc định cho tất cả người dùng';
$string['check_defaultuserrole_notset'] = 'Vai trò mặc định không được đặt.';
$string['check_defaultuserrole_ok'] = 'Vai trò mặc định cho tất cả người dùng được định nghĩa là OK.';
$string['check_dirindex_info'] = 'Không nên bật chỉ mục thư mục';
$string['check_displayerrors_details'] = '<p>Bật cài đặt PHP <code>display_errors</code> không được khuyến nghị trên các trang web sản xuất vì thông báo lỗi có thể tiết lộ thông tin nhạy cảm về máy chủ của bạn.</p>';
$string['check_displayerrors_error'] = 'Cài đặt PHP để hiển thị lỗi được bật. Chúng tôi khuyên bạn nên tắt tính năng này.';
$string['check_displayerrors_name'] = 'Hiển thị lỗi PHP';
$string['check_displayerrors_ok'] = 'Hiển thị lỗi PHP bị vô hiệu hoá.';
$string['check_dotfiles_info'] = 'Tất cả các dotfile ngoại trừ /.well-known/* không được công khai';
$string['check_emailchangeconfirmation_details'] = '<p>Chúng tôi khuyên bạn nên thực hiện bước xác nhận email khi người dùng thay đổi địa chỉ email trong hồ sơ của họ. Nếu bị tắt, những kẻ gửi thư rác có thể cố gắng khai thác máy chủ để gửi thư rác.</p>
<p>Trường email cũng có thể bị khoá khỏi các plugin xác thực, khả năng này không được xem xét ở đây.</p>';
$string['check_emailchangeconfirmation_error'] = 'Người dùng có thể nhập bất kỳ địa chỉ email nào.';
$string['check_emailchangeconfirmation_info'] = 'Người dùng chỉ có thể nhập địa chỉ email từ các miền được phép.';
$string['check_emailchangeconfirmation_name'] = 'Xác nhận thay đổi email';
$string['check_emailchangeconfirmation_ok'] = 'Xác nhận thay đổi địa chỉ email trong hồ sơ người dùng.';
$string['check_embed_details'] = '<p>Việc nhúng đối tượng không giới hạn là rất nguy hiểm - bất kỳ người dùng đã đăng ký nào cũng có thể thực hiện một cuộc tấn công XSS chống lại những người dùng máy chủ khác. Cài đặt này phải bị tắt trên máy chủ sản xuất.</p>';
$string['check_embed_error'] = 'Đã bật tính năng nhúng đối tượng không giới hạn - điều này rất nguy hiểm đối với phần lớn máy chủ.';
$string['check_embed_name'] = 'Cho phép NHÚNG và ĐỐI TƯỢNG';
$string['check_embed_ok'] = 'Không được phép nhúng đối tượng không giới hạn.';
$string['check_frontpagerole_details'] = '<p>Vai trò trang chủ mặc định của trang web được trao cho tất cả người dùng đã được xác thực đối với các hoạt động của trang chủ. Vui lòng đảm bảo rằng vai trò này không được phép có khả năng rủi ro.</p>
<p>Chúng tôi khuyên bạn nên tạo một vai trò đặc biệt cho mục đích này và không sử dụng vai trò loại kế thừa.</p>';
$string['check_frontpagerole_error'] = 'Đã phát hiện thấy vai trò trang chủ của trang web được xác định không chính xác "{$a}"!';
$string['check_frontpagerole_name'] = 'Vai trò trang chủ của trang web';
$string['check_frontpagerole_notset'] = 'Vai trò trang chủ của trang web chưa được đặt.';
$string['check_frontpagerole_ok'] = 'Định nghĩa vai trò trang chủ của trang web là ổn.';
$string['check_guestrole_details'] = '<p>Vai trò khách được sử dụng cho khách, người dùng chưa đăng nhập và quyền truy cập khoá học khách tạm thời. Vui lòng đảm bảo rằng không có khả năng rủi ro nào được phép trong vai trò này.</p>
<p>Loại kế thừa duy nhất được hỗ trợ cho vai trò khách là <em>Guest</em>.</p>';
$string['check_guestrole_error'] = 'Vai trò khách "{$a}" được xác định không chính xác!';
$string['check_guestrole_name'] = 'Vai trò khách mời';
$string['check_guestrole_notset'] = 'Vai trò khách chưa được thiết lập.';
$string['check_guestrole_ok'] = 'Định nghĩa vai trò khách là OK.';
$string['check_nodemodules_details'] = '<p>Thư mục <code>{$a->path}</code> chứa các mô-đun Node.js và các phần phụ thuộc của chúng, thường được cài đặt bởi tiện ích NPM. Các mô-đun này có thể cần thiết cho việc phát triển Moodle cục bộ, chẳng hạn như để sử dụng khung công tác grunt. Chúng không cần thiết để chạy một trang Moodle trong quá trình sản xuất và chúng có thể chứa mã nguy hiểm tiềm ẩn khiến trang web của bạn bị tấn công từ xa.</p><p>Bạn nên xoá thư mục nếu trang web đó có sẵn thông qua một URL công khai hoặc ít nhất là cấm truy cập web vào nó trong cấu hình máy chủ web của bạn.</p>';
$string['check_nodemodules_info'] = 'Thư mục node_modules không được xuất hiện trên các trang công cộng.';
$string['check_nodemodules_name'] = 'Thư mục mô-đun Node.js';
$string['check_openprofiles_details'] = 'Hồ sơ người dùng mở có thể bị những kẻ gửi thư rác lạm dụng. Chúng tôi khuyên bạn nên bật <code>Buộc người dùng đăng nhập vào hồ sơ</code> hoặc <code>Buộc người dùng đăng nhập</code>.';
$string['check_openprofiles_error'] = 'Bất cứ ai cũng có thể xem hồ sơ người dùng mà không cần đăng nhập.';
$string['check_openprofiles_name'] = 'Mở hồ sơ người dùng';
$string['check_openprofiles_ok'] = 'Cần phải đăng nhập trước khi xem hồ sơ người dùng.';
$string['check_passwordpolicy_details'] = '<p>Bạn nên đặt chính sách mật khẩu vì đoán mật khẩu thường là cách dễ nhất để có được quyền truy cập trái phép.
Tuy nhiên, đừng đưa ra yêu cầu quá khắt khe, vì điều này có thể khiến người dùng không thể nhớ mật khẩu của mình và quên hoặc ghi lại mật khẩu.</p>';
$string['check_passwordpolicy_error'] = 'Chính sách mật khẩu chưa được đặt.';
$string['check_passwordpolicy_name'] = 'Chính sách mật khẩu';
$string['check_passwordpolicy_ok'] = 'Chính sách mật khẩu đã được bật.';
$string['check_preventexecpath_details'] = '<p>Cho phép đặt đường dẫn thực thi thông qua GUI quản trị là một phương tiện để leo thang đặc quyền. Điều này phải được bắt buộc trong config.php:</p><p><code>$CFG->preventexecpath = true;</code></p>';
$string['check_preventexecpath_name'] = 'Đường dẫn thực thi';
$string['check_preventexecpath_ok'] = 'Đường dẫn thực thi chỉ có thể thiết lập được trong config.php.';
$string['check_preventexecpath_warning'] = 'Đường dẫn thực thi có thể được đặt trong GUI quản trị.';
$string['check_publicpaths_403'] = ' (Trả về 403, lý tưởng nhất là 404)';
$string['check_publicpaths_generic'] = 'Tệp {$a} không được công khai';
$string['check_publicpaths_name'] = 'Kiểm tra tất cả các đường dẫn công khai/riêng tư';
$string['check_publicpaths_ok'] = 'Tất cả các đường dẫn nội bộ không thể truy cập công khai';
$string['check_publicpaths_warning'] = 'Một số đường dẫn nội bộ có thể truy cập công khai';
$string['check_riskadmin_detailsok'] = '<p>Vui lòng xác minh danh sách quản trị viên hệ thống sau:</p>{$a}';
$string['check_riskadmin_detailswarning'] = '<p>Vui lòng xác minh danh sách quản trị viên hệ thống sau:</p>{$a->admins}
<p>Chỉ nên chỉ định vai trò quản trị viên trong ngữ cảnh hệ thống. Những người dùng sau đây được phân công vai trò quản trị viên (không được hỗ trợ) trong các bối cảnh khác:</p>{$a->unsupported}';
$string['check_riskadmin_name'] = 'Quản trị viên';
$string['check_riskadmin_ok'] = 'Đã tìm thấy {$a} quản trị viên máy chủ.';
$string['check_riskadmin_unassign'] = '<a href="{$a->url}">{$a->fullname} ({$a->email}) xem xét phân công vai trò</a>';
$string['check_riskadmin_warning'] = 'Đã tìm thấy {$a->admincount} quản trị viên máy chủ và {$a->unsupcount} phân công vai trò quản trị viên không được hỗ trợ.';
$string['check_riskbackup_details_overriddenroles'] = '<p>Các phần ghi đè hoạt động này cung cấp cho người dùng khả năng đưa dữ liệu người dùng vào bản sao lưu. Hãy đảm bảo rằng sự cho phép này là cần thiết.</p> {$a}';
$string['check_riskbackup_details_systemroles'] = '<p>Các vai trò hệ thống sau hiện cho phép người dùng đưa dữ liệu người dùng vào bản sao lưu.  Hãy đảm bảo rằng sự cho phép này là cần thiết.</p> {$a}';
$string['check_riskbackup_details_users'] = '<p>Do các vai trò trên hoặc ghi đè cục bộ, các tài khoản người dùng sau hiện có quyền tạo bản sao lưu chứa dữ liệu riêng tư từ bất kỳ người dùng nào đã đăng ký khoá học của họ.  Đảm bảo rằng chúng (a) đáng tin cậy và (b) được bảo vệ bằng mật khẩu mạnh:</p> {$a}';
$string['check_riskbackup_detailsok'] = 'Không có vai trò nào cho phép sao lưu dữ liệu người dùng một cách rõ ràng.  Tuy nhiên, hãy lưu ý rằng quản trị viên có khả năng "làm bất cứ điều gì" vẫn có khả năng thực hiện được việc này.';
$string['check_riskbackup_editoverride'] = '<a href="{$a->url}">{$a->name} trong {$a->contextname}</a>';
$string['check_riskbackup_editrole'] = '<a href="{$a->url}">{$a->name}</a>';
$string['check_riskbackup_name'] = 'Sao lưu dữ liệu người dùng';
$string['check_riskbackup_ok'] = 'Không có vai trò nào cho phép sao lưu dữ liệu người dùng một cách rõ ràng';
$string['check_riskbackup_unassign'] = '<a href="{$a->url}">{$a->fullname} ({$a->email}) trong {$a->contextname}</a>';
$string['check_riskbackup_warning'] = 'Đã tìm thấy {$a->rolecount} vai trò, {$a->overridecount} ghi đè và {$a->usercount} người dùng có khả năng sao lưu dữ liệu người dùng.';
$string['check_riskxss_details'] = '<p>RISK_XSS biểu thị tất cả các khả năng nguy hiểm mà chỉ người dùng đáng tin cậy mới có thể sử dụng.</p>
<p>Vui lòng xác minh danh sách người dùng sau và đảm bảo rằng bạn hoàn toàn tin tưởng họ trên máy chủ này:</p><p>{$a}</p>';
$string['check_riskxss_name'] = 'Người dùng đáng tin cậy XSS';
$string['check_riskxss_warning'] = 'RISK_XSS - đã tìm thấy {$a} người dùng phải đáng tin cậy.';
$string['check_securitymessages_action_enable'] = 'Kích hoạt';
$string['check_securitymessages_action_enable_notification'] = 'Bật thông báo';
$string['check_securitymessages_action_enableandlock'] = 'Kích hoạt và khoá';
$string['check_securitymessages_action_lock'] = 'Khoá';
$string['check_securitymessages_details'] = '<p>Chúng tôi khuyên bạn nên bật các thông báo tin nhắn quan trọng về bảo mật để người dùng không thể từ chối nhận chúng. Điều này bao gồm các cảnh báo đăng nhập mới được gửi qua email và thông báo đẩy trên thiết bị di động.</p>';
$string['check_securitymessages_error'] = 'Các thông báo tin nhắn bảo mật sau đây không bị bắt buộc phải bật: {$a}';
$string['check_securitymessages_name'] = 'Thông báo tin nhắn bảo mật';
$string['check_securitymessages_notification_disabled'] = 'thông báo bị vô hiệu hoá';
$string['check_securitymessages_notification_enabled'] = 'Đã bật thông báo';
$string['check_securitymessages_ok'] = 'Tất cả các thông báo tin nhắn quan trọng về bảo mật đều bị buộc phải bật.';
$string['check_unsecuredataroot_details'] = '<p>Không được truy cập thư mục dataroot qua web. Cách tốt nhất để đảm bảo không thể truy cập được thư mục này là sử dụng một thư mục bên ngoài thư mục web công cộng.</p>
<p>Nếu di chuyển thư mục, bạn cần cập nhật cài đặt <code>$CFG->dataroot</code> trong <code>config.php</code> tương ứng.</p>';
$string['check_unsecuredataroot_error'] = 'Thư mục gốc dữ liệu của bạn <code>{$a}</code> nằm sai vị trí và bị lộ trên web!';
$string['check_unsecuredataroot_name'] = 'Cơ sở dữ liệu không an toàn';
$string['check_unsecuredataroot_ok'] = 'Thư mục Dataroot không thể truy cập được qua web.';
$string['check_unsecuredataroot_warning'] = 'Thư mục gốc dữ liệu của bạn <code>{$a}</code> nằm sai vị trí và có thể bị lộ trên web.';
$string['check_upgradefile_info'] = 'Tệp ghi chú nâng cấp không được công khai';
$string['check_vendordir_details'] = '<p>Thư mục <code>{$a->path}</code> chứa nhiều thư viện của bên thứ ba và các phần phụ thuộc của chúng, thường được cài đặt bởi Trình soạn thảo PHP. Những thư viện này có thể cần thiết cho việc phát triển Moodle cục bộ, chẳng hạn như để cài đặt khung công tác PHPUnit. Chúng không cần thiết để chạy một trang Moodle trong quá trình sản xuất và chúng có thể chứa mã nguy hiểm tiềm ẩn khiến trang web của bạn bị tấn công từ xa.</p><p>Bạn nên xoá thư mục nếu trang web đó có sẵn thông qua một URL công khai hoặc ít nhất là cấm truy cập web vào nó trong cấu hình máy chủ web của bạn.</p>';
$string['check_vendordir_info'] = 'Thư mục nhà cung cấp không nên có mặt trên các trang web công cộng.';
$string['check_vendordir_name'] = 'Thư mục nhà cung cấp';
$string['check_webcron_details'] = '<p>Chạy cron từ trình duyệt web có thể tiết lộ thông tin đặc quyền cho người dùng ẩn danh. Bạn chỉ nên chạy cron từ dòng lệnh hoặc đặt mật khẩu cron để truy cập từ xa.</p>';
$string['check_webcron_name'] = 'cron web';
$string['check_webcron_ok'] = 'Người dùng ẩn danh không thể truy cập cron.';
$string['check_webcron_warning'] = 'Người dùng ẩn danh có thể truy cập cron.';
$string['configuration'] = 'Cấu hình';
$string['description'] = 'Mô tả';
$string['details'] = 'Chi tiết';
$string['eventreportviewed'] = 'Đã xem báo cáo kiểm tra bảo mật';
$string['issue'] = 'vấn đề';
$string['privacy:metadata'] = 'Plugin tổng quan về bảo mật không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['security:view'] = 'Xem báo cáo bảo mật';
$string['timewarning'] = 'Quá trình xử lý dữ liệu có thể mất nhiều thời gian, hãy kiên nhẫn...';
