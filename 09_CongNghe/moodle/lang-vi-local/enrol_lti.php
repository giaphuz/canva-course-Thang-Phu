<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addcontent'] = 'Thêm nội dung';
$string['adddeployment:deploymentid'] = 'ID triển khai';
$string['adddeployment:deploymentid_help'] = 'Mỗi lần triển khai công cụ (trang này) trong một nền tảng sẽ được chỉ định một ID triển khai duy nhất cho đăng ký. ID triển khai phải được đăng ký với công cụ (trang web này) trước khi cho phép khởi chạy từ quá trình triển khai công cụ tương ứng.';
$string['adddeployment:invaliddeploymentiderror'] = 'ID triển khai không hợp lệ. ID triển khai đã tồn tại để đăng ký ứng dụng này.';
$string['adddeployment:name'] = 'Tên triển khai';
$string['addtocourse'] = 'Thêm vào khoá học';
$string['addtogradebook'] = 'Thêm vào sổ điểm';
$string['allowframeembedding'] = 'Lưu ý: Bạn nên bật cài đặt quản trị trang \'Cho phép nhúng khung\' để các công cụ được hiển thị trong khung thay vì trong cửa sổ mới.';
$string['cartridgeurl'] = 'URL hộp mực';
$string['cookiesarerequired'] = 'Cookie bị chặn bởi trình duyệt của bạn';
$string['cookiesarerequiredinfo'] = 'Không thể khởi chạy công cụ này vì có vẻ như trình duyệt của bạn đang chặn cookie của bên thứ ba.
<br><br>
Để sử dụng công cụ này, hãy thử thay đổi cài đặt cookie trình duyệt của bạn hoặc sử dụng một trình duyệt khác.';
$string['copiedtoclipboard'] = '{$a} được sao chép vào bảng nhớ tạm';
$string['copytoclipboard'] = 'Sao chép vào khay nhớ tạm';
$string['couldnotestablishproxy'] = 'Không thể thiết lập proxy với người tiêu dùng.';
$string['customproperties'] = 'Thuộc tính tuỳ chỉnh';
$string['deeplinkingurl'] = 'URL liên kết sâu';
$string['deletedactivity'] = 'Hoạt động đã xoá';
$string['deletedactivityalt'] = 'Hoạt động được chia sẻ bởi phiên bản này đã bị xoá';
$string['deletedactivitydescription'] = 'Hoạt động được chia sẻ bởi phiên bản này đã bị xoá. Bạn có thể chọn một hoạt động khác để chia sẻ bằng cách chỉnh sửa phiên bản hoặc nếu không còn cần thiết, bạn chỉ cần xoá phiên bản. Việc xoá phiên bản sẽ xoá mọi đăng ký người dùng liên quan.';
$string['deploymentadd'] = 'Thêm triển khai';
$string['deploymentaddnotice'] = 'Đã thêm triển khai';
$string['deploymentdelete'] = 'Xoá triển khai';
$string['deploymentdeleteconfirm'] = 'Cảnh báo: Việc xoá quá trình triển khai sẽ dẫn đến mất quyền truy cập đối với bất kỳ người dùng nào theo các liên kết tài nguyên gắn liền với việc triển khai công cụ này trong nền tảng. Các dịch vụ đồng bộ hoá thành viên và cấp bậc cũng sẽ bị xoá đối với các tài nguyên này. Bạn có chắc chắn muốn xoá ID triển khai \'{$a}\' không?';
$string['deploymentdeletenotice'] = 'Đã xoá triển khai';
$string['deploymentid'] = 'ID triển khai';
$string['deployments'] = 'Triển khai';
$string['deploymentsinfo'] = 'ID triển khai được nền tảng tạo ra khi công cụ này được cung cấp trong ngữ cảnh. Điều này có thể xảy ra tại thời điểm đăng ký hoặc sau đó khi công cụ này được cung cấp cho một khoá học hoặc danh mục cụ thể. ID triển khai phải được nhập vào đây trước khi cho phép khởi chạy từ quá trình triển khai công cụ.';
$string['details'] = 'Chi tiết';
$string['editplatformdetails'] = 'Chỉnh sửa chi tiết nền tảng';
$string['endpointltiversionnotice'] = 'Các điểm cuối của công cụ bên dưới chỉ dành cho thiết lập LTI 1.3 thủ công. Đối với các phiên bản cũ hơn (1.1/2.0), thông tin chi tiết dành cho người tiêu dùng có thể được tìm thấy trên trang \'Được xuất bản dưới dạng công cụ LTI\', có thể truy cập được thông qua điều hướng khoá học.';
$string['enrolisdisabled'] = 'Plugin \'Xuất bản dưới dạng công cụ LTI\' đã bị tắt.';
$string['enrolltiversionincorrect'] = 'Tài nguyên không được thiết lập để sử dụng trên LTI cũ (phiên bản 1.1/2.0). Vui lòng liên hệ với quản trị viên của công cụ này.';
$string['existingregistrationerror'] = 'Đăng ký đã tồn tại cho tổ chức phát hành và ID khách hàng này.';
$string['gradesync_help'] = 'Liệu điểm từ công cụ có được gửi đến hệ thống từ xa hay không (người tiêu dùng LTI).';
$string['invalidexpiredregistrationurl'] = 'URL đăng ký không hợp lệ hoặc đã hết hạn. Vui lòng kiểm tra URL và thử lại.';
$string['invalidtoolconsumer'] = 'Người tiêu dùng công cụ không hợp lệ.';
$string['jwksurl'] = 'URL JWKS';
$string['launchdetails_help'] = 'Cần có URL hộp mực (còn gọi là URL cấu hình) cùng với URL bí mật hoặc URL khởi chạy để định cấu hình công cụ.';
$string['loginurl'] = 'Bắt đầu URL đăng nhập';
$string['lti13'] = 'Lợi thế LTI';
$string['lti13launchdetails'] = 'Chi tiết ra mắt';
$string['lti13launchdetails_help'] = 'URL khởi chạy và thuộc tính tuỳ chỉnh chỉ được yêu cầu khi định cấu hình liên kết tài nguyên trong nền tảng theo cách thủ công. Nếu có thể, giáo viên nên ưu tiên quá trình lựa chọn nội dung (liên kết sâu) để tạo liên kết tài nguyên.';
$string['lti:config'] = 'Định cấu hình phiên bản \'Xuất bản dưới dạng công cụ LTI\'';
$string['lti:unenrol'] = 'Huỷ đăng ký người dùng khỏi khoá học';
$string['ltiadvdynregerror:invalidopenidconfigjson'] = 'Đã xảy ra sự cố khi tìm nạp cấu hình OpenID từ nền tảng. Kết quả không hợp lệ JSON. Điều này cũng có thể do cấu hình máy chủ bị chặn. Vui lòng đảm bảo rằng trang web của bạn được định cấu hình để kết nối với miền nền tảng và thử lại bằng URL đăng ký mới.';
$string['ltiadvlauncherror:invaliddeployment'] = 'Dữ liệu khởi chạy hoặc cấu hình công cụ không hợp lệ. Không thể tìm thấy việc triển khai (ID triển khai: {$a}).';
$string['ltiadvlauncherror:invalidid'] = 'Dữ liệu khởi chạy không hợp lệ. Tài nguyên \'{$a}\' không có sẵn hoặc không tồn tại.';
$string['ltiadvlauncherror:invalidregistration'] = 'Dữ liệu khởi chạy hoặc cấu hình công cụ không hợp lệ. Không thể tìm thấy đăng ký nền tảng (nhà phát hành: {$a->platform}, ID khách hàng: {$a->clientid}).';
$string['ltiadvlauncherror:missingid'] = 'Dữ liệu khởi chạy không hợp lệ. Cần có trường yêu cầu tuỳ chỉnh \'id\' để khởi chạy một hoạt động hoặc tài nguyên qua LTI Advantage.';
$string['ltilegacy'] = 'LTI kế thừa (1.1/2.0)';
$string['ltilegacydeprecatednotice'] = 'Các công cụ LTI (1.1/2.0) cũ không được dùng nữa. Nội dung bây giờ sẽ được chia sẻ bằng LTI Advantage.';
$string['ltiversion'] = 'phiên bản LTI';
$string['ltiversion_help'] = 'Phiên bản LTI sẽ được sử dụng để truy cập nội dung đã xuất bản.

 LTI Advantage cho phép xuất bản nội dung lên các nền tảng đã đăng ký trước mà không cần thực hiện thay đổi trên nền tảng mỗi khi nội dung mới được xuất bản. Hợp đồng bảo mật nằm giữa nền tảng và công cụ.

 Phiên bản kế thừa (1.1 và 2.0), yêu cầu người dùng phải tạo đăng ký công cụ mới cho từng phần nội dung mới được xuất bản vì mỗi phần nội dung được xuất bản đều có hợp đồng bảo mật riêng với trang web của người tiêu dùng và phải được thiết lập theo từng trường hợp.';
$string['managedeployments'] = 'Quản lý triển khai';
$string['membersync_help'] = 'Liệu tác vụ đã lên lịch có đồng bộ hoá những người dùng đã đăng ký trong hệ thống từ xa với các lượt đăng ký trong khoá học này hay không, tạo tài khoản cho từng người dùng từ xa nếu cần và đăng ký hoặc huỷ đăng ký họ theo yêu cầu.

 Nếu được đặt thành không, tại thời điểm người dùng từ xa truy cập công cụ, một tài khoản sẽ được tạo cho họ và họ sẽ tự động được đăng ký.';
$string['membersyncmodeenrolandunenrol'] = 'Đăng ký người dùng mới và huỷ đăng ký người dùng bị thiếu';
$string['membersyncmodeunenrolmissing'] = 'Huỷ đăng ký người dùng bị thiếu';
$string['moodle'] = 'Moodle';
$string['nodeployments'] = 'Không tìm thấy triển khai công cụ nào';
$string['nopublishedcontent'] = 'Chưa có tài nguyên hoặc hoạt động nào được công bố';
$string['noregisteredplatforms'] = 'Không có nền tảng đã đăng ký';
$string['opensslconfiginvalid'] = 'LTI 1.3 yêu cầu openssl.cnf hợp lệ phải được định cấu hình và có sẵn cho máy chủ web của bạn. Vui lòng liên hệ với quản trị viên trang web để định cấu hình và bật openssl cho trang web này.';
$string['platformdetails'] = 'Chi tiết nền tảng';
$string['platformdetailsinfo'] = 'Khi công cụ đã được thiết lập trên nền tảng, thông tin chi tiết từ nền tảng phải được ghi lại tại đây để hoàn tất đăng ký.
<ul>
<li>Đối với đăng ký động, thông tin này sẽ được đặt tự động và không cần thay đổi gì thêm.</li>
<li>Đối với đăng ký thủ công, thông tin này phải được sao chép thủ công từ nền tảng.</li>
</ul>';
$string['pluginname'] = 'Xuất bản dưới dạng công cụ LTI';
$string['pluginname_desc'] = 'Plugin \'Xuất bản dưới dạng công cụ LTI\', cùng với plugin xác thực LTI, cho phép người dùng từ xa truy cập các khoá học và hoạt động đã chọn. Nói cách khác, Moodle hoạt động như một nhà cung cấp công cụ LTI.';
$string['privacy:metadata:enrol_lti_users'] = 'Danh sách người dùng đăng ký thông qua nhà cung cấp LTI';
$string['provisioningmode'] = 'Chế độ cung cấp';
$string['provisioningmode_help'] = 'Cài đặt này xác định cách xử lý tài khoản trong lần khởi chạy đầu tiên. Một số chế độ được hỗ trợ:
<ul>
<li>Chỉ tài khoản mới (tự động). Tài khoản sẽ được tạo tự động cho người dùng khởi chạy từ nền tảng. Đây là mặc định cho các lần ra mắt của sinh viên.</li>
<li>Tài khoản hiện có và tài khoản mới (nhắc nhở). Người dùng sẽ được lựa chọn phải làm gì. Họ có thể quyết định liên kết tài khoản hiện có hoặc tạo tài khoản mới cho họ. Đây là tuỳ chọn linh hoạt nhất và là tuỳ chọn mặc định cho việc khởi chạy của giáo viên.</li>
<li>Chỉ các tài khoản hiện có (nhắc nhở). Người dùng sẽ được yêu cầu liên kết tài khoản hiện có và không thể truy cập tài nguyên công cụ nếu không làm như vậy.</li>
</ul>';
$string['provisioningmodestudentlaunch'] = 'Lần đầu tiên sinh viên khởi chạy chế độ cung cấp';
$string['provisioningmodeteacherlaunch'] = 'Giáo viên lần đầu tiên khởi chạy chế độ cung cấp';
$string['publishedcontent'] = 'Nội dung được xuất bản';
$string['publishedcontent_help'] = 'Tài nguyên hoặc hoạt động đã xuất bản có thể được sử dụng trong các nền tảng đã đăng ký thông qua quy trình chọn nội dung (liên kết sâu). Ngoài ra, liên kết tài nguyên có thể được tạo thủ công trong nền tảng bằng cách sử dụng URL khởi chạy và các thuộc tính tuỳ chỉnh được cung cấp.';
$string['registeredplatforms'] = 'Nền tảng đã đăng ký';
$string['registeredplatformsltiversionnotice'] = 'Các nền tảng được liệt kê bên dưới được đăng ký cho giao tiếp LTI 1.3. Đối với các phiên bản cũ hơn, không cần phải đăng ký người tiêu dùng.';
$string['registerplatform:accesstokenurl'] = 'URL mã thông báo truy cập';
$string['registerplatform:accesstokenurl_help'] = 'URL mà công cụ sẽ gửi yêu cầu mã thông báo truy cập tới. Sẽ được cung cấp bởi nền tảng.';
$string['registerplatform:authrequesturl'] = 'URL yêu cầu xác thực';
$string['registerplatform:authrequesturl_help'] = 'URL mà công cụ sẽ gửi yêu cầu xác thực OpenID Connect tới. Sẽ được cung cấp bởi nền tảng.';
$string['registerplatform:clientid'] = 'ID khách hàng';
$string['registerplatform:clientid_help'] = 'Một chuỗi được sử dụng để xác định việc đăng ký công cụ trên nền tảng. Sẽ được cung cấp bởi nền tảng.';
$string['registerplatform:duplicateregistrationerror'] = 'ID khách hàng không hợp lệ. ID khách hàng này đã được đăng ký cho ID nền tảng được cung cấp.';
$string['registerplatform:invalidurlerror'] = 'URL không hợp lệ. Bạn đã thêm http:// hay https:// chưa?';
$string['registerplatform:jwksurl'] = 'URL bộ khoá công khai';
$string['registerplatform:jwksurl_help'] = 'Bộ khoá công khai hoặc URL JWKS, được sử dụng để lấy khoá chung của nền tảng. Sẽ được cung cấp bởi nền tảng.';
$string['registerplatform:name'] = 'Tên nền tảng';
$string['registerplatform:name_help'] = 'Một tên ngắn mô tả nền tảng. Điều này có thể được thay đổi bất cứ lúc nào.';
$string['registerplatform:platformid'] = 'ID nền tảng (nhà phát hành)';
$string['registerplatform:platformid_help'] = 'URL xác định nền tảng học tập của bên thứ ba. Sẽ được cung cấp bởi nền tảng.';
$string['registerplatformadd'] = 'Đăng ký một nền tảng';
$string['registerplatformaddnotice'] = 'Đã thêm đăng ký nền tảng';
$string['registerplatformdelete'] = 'Xoá đăng ký nền tảng';
$string['registerplatformdeleteconfirm'] = 'Bạn có chắc chắn muốn xoá đăng ký nền tảng \'{$a}\' không? Thao tác này cũng sẽ xoá tất cả hoạt động triển khai công cụ được lưu trữ theo đăng ký này.';
$string['registerplatformdeletenotice'] = 'Đã xoá đăng ký nền tảng';
$string['registerplatformedit'] = 'Chỉnh sửa đăng ký';
$string['registerplatformeditnotice'] = 'Đã cập nhật đăng ký nền tảng';
$string['registration'] = 'Đăng ký công cụ xuất bản';
$string['registrationdeeplinklabel'] = 'Thêm nội dung từ {$a}';
$string['registrationdynamic'] = 'Đăng ký động';
$string['registrationmanual'] = 'Đăng ký thủ công';
$string['registrationresourcelinklabel'] = 'Khởi chạy nội dung từ {$a}';
$string['registrationstatus'] = 'Trạng thái';
$string['registrationstatusactive'] = 'Đang hoạt động';
$string['registrationstatuspending'] = 'Đang chờ xử lý';
$string['registrationurl'] = 'URL đăng ký';
$string['registrationurl_help'] = 'Nếu sử dụng URL đăng ký (còn gọi là URL proxy), thì công cụ này sẽ được cấu hình tự động.';
$string['registrationurlinfomessage'] = 'Nếu nền tảng hỗ trợ đăng ký động, hãy sử dụng URL đăng ký bên dưới. Để biết thêm thông tin về đăng ký động, hãy xem tài liệu <a href="{$a}">Xuất bản dưới dạng công cụ LTI</a>.';
$string['returnurlnotset'] = 'URL trả về chưa được đặt.';
$string['secret_help'] = 'Một chuỗi ký tự được chia sẻ với hệ thống từ xa (người tiêu dùng LTI) để cung cấp quyền truy cập vào công cụ.';
$string['sharedexternaltools'] = 'Được xuất bản dưới dạng công cụ LTI';
$string['successfulregistration'] = 'Đăng ký thành công';
$string['tasksyncgrades'] = 'Xuất bản dưới dạng đồng bộ hoá cấp công cụ LTI';
$string['tasksyncmembers'] = 'Xuất bản dưới dạng đồng bộ hoá người dùng công cụ LTI';
$string['tooldetails'] = 'Chi tiết công cụ';
$string['toolsprovided_help'] = 'Một công cụ có thể được chia sẻ với một trang web khác bằng cách cung cấp chi tiết khởi chạy hoặc URL đăng ký.';
$string['viewplatformdetails'] = 'Xem chi tiết nền tảng';
$string['viewtoolendpoints'] = 'Xem điểm cuối của công cụ';
