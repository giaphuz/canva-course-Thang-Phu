<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['activedeviceslabel'] = 'Thiết bị hoạt động cho thông báo đẩy';
$string['activitiesoverview'] = 'Tổng quan về hoạt động';
$string['adodbdebugwarning'] = 'Gỡ lỗi ADOdb được bật. Nó phải bị vô hiệu hoá trong xác thực cơ sở dữ liệu bên ngoài hoặc cài đặt plugin đăng ký cơ sở dữ liệu bên ngoài.';
$string['androidappid'] = 'Mã nhận dạng duy nhất của ứng dụng Android';
$string['androidappid_desc'] = 'Cài đặt này có thể được để mặc định trừ khi bạn có ứng dụng Android tuỳ chỉnh.';
$string['apppolicy'] = 'URL chính sách ứng dụng';
$string['apppolicy_help'] = 'URL của chính sách dành cho người dùng ứng dụng được liệt kê trên trang Giới thiệu trong ứng dụng. Nếu trường này được để trống thì URL chính sách trang web sẽ được sử dụng thay thế.';
$string['apprequired'] = 'Chức năng này chỉ khả dụng khi được truy cập thông qua ứng dụng Moodle dành cho thiết bị di động hoặc máy tính để bàn.';
$string['autologinkeygenerationlockout'] = 'Việc tạo khoá tự động đăng nhập bị chặn. Bạn cần đợi {$a} phút giữa các lần yêu cầu.';
$string['autologinmintimebetweenreq'] = 'Thời gian tối thiểu giữa các yêu cầu đăng nhập tự động';
$string['autologinmintimebetweenreq_desc'] = 'Thời gian tối thiểu giữa các yêu cầu đăng nhập tự động từ ứng dụng di động. Nếu người dùng ứng dụng thường xuyên được yêu cầu nhập thông tin xác thực của họ khi xem nội dung được nhúng từ trang web thì hãy đặt giá trị thấp hơn.';
$string['autologinnotallowedtoadmins'] = 'Tự động đăng nhập không được phép đối với quản trị viên trang web.';
$string['autologout'] = 'Thực thi đăng xuất tự động cho người dùng của bạn';
$string['autologout_desc'] = 'Vì lý do bảo mật, bạn có thể thực thi đăng xuất tự động cho người dùng của mình khi họ rời khỏi hoặc đóng ứng dụng hoặc ứng dụng chuyển sang chế độ nền. Người dùng sẽ phải đăng nhập lại khi quay lại ứng dụng.';
$string['autologoutcustom'] = 'Thời gian tuỳ chỉnh sau khi người dùng rời khỏi hoặc đóng ứng dụng';
$string['autologoutinmediate'] = 'Ngay sau khi người dùng rời khỏi hoặc đóng ứng dụng';
$string['autologouttime'] = 'Hẹn giờ đăng xuất tự động';
$string['billedannually'] = 'Thanh toán hàng năm';
$string['branding'] = 'Xây dựng thương hiệu';
$string['brandingandcustomisation'] = 'Xây dựng thương hiệu và tuỳ chỉnh';
$string['brandingbrandcoloursacrosstheapp'] = 'Màu sắc thương hiệu trên ứng dụng.';
$string['brandingbrandcoloursacrosstheapplearnmore'] = 'Tìm hiểu thêm về xây dựng thương hiệu và tuỳ chỉnh trong Cổng thông tin ứng dụng Moodle.';
$string['brandinginappsportal'] = 'Định cấu hình màu sắc thương hiệu của bạn trong Cổng thông tin ứng dụng';
$string['cachedef_plugininfo'] = 'Điều này lưu trữ danh sách các plugin có tiện ích bổ sung di động';
$string['cachedef_subscriptioninfo'] = 'Điều này lưu trữ thông tin đăng ký ứng dụng Moodle.';
$string['clickheretolaunchtheapp'] = 'Bấm vào đây nếu ứng dụng không tự động mở.';
$string['currentusage'] = 'Cách sử dụng hiện tại';
$string['customisation'] = 'Tuỳ chỉnh';
$string['customlangstrings'] = 'Chuỗi ngôn ngữ tuỳ chỉnh';
$string['customlangstrings_desc'] = 'Các từ và cụm từ hiển thị trong ứng dụng có thể được tuỳ chỉnh tại đây. Nhập từng chuỗi ngôn ngữ tuỳ chỉnh trên một dòng mới với định dạng: mã định danh chuỗi, chuỗi ngôn ngữ tuỳ chỉnh và mã ngôn ngữ, được phân tách bằng ký tự ống. Ví dụ:
<pre>
core.user.student|Learner|en
core.user.student|Aprendiz|es
</pre>
Để biết danh sách đầy đủ các mã định danh chuỗi, hãy xem tài liệu.';
$string['custommenuitems'] = 'Các mục menu tuỳ chỉnh';
$string['custommenuitems_desc'] = 'Các mục bổ sung có thể được thêm vào menu chính của ứng dụng bằng cách chỉ định chúng ở đây. Nhập từng mục menu tuỳ chỉnh trên một dòng mới với định dạng: văn bản mục, URL liên kết, phương thức mở liên kết và mã ngôn ngữ (tuỳ chọn, để chỉ hiển thị mục cho người dùng ngôn ngữ được chỉ định), phân tách bằng ký tự ống.

 Các phương pháp mở liên kết là: ứng dụng (để liên kết đến một hoạt động được ứng dụng hỗ trợ), inappbrowser (để mở liên kết trong trình duyệt mà không rời khỏi ứng dụng), trình duyệt (để mở liên kết trong trình duyệt mặc định của thiết bị bên ngoài ứng dụng) và được nhúng (để hiển thị liên kết trong iframe ở trang mới trong ứng dụng).

 Khi các mục thiếu bản dịch cho một ngôn ngữ nhất định, chúng sẽ sử dụng các ngôn ngữ khác làm dự phòng trừ khi "_only" được thêm vào mã ngôn ngữ.

 Ví dụ:
<pre>
Trợ giúp ứng dụng|https://someurl.xyz/help|inappbrowser
Điểm của tôi|https://someurl.xyz/local/mygrades/index.php|embedded|en
Mis calificaciones|https://someurl.xyz/local/mygrades/index.php|embedded|es
Bạn sẽ chỉ thấy phần này bằng tiếng Anh|https://someurl.xyz/english|browser|en_only
</pre>';
$string['customusermenuitems'] = 'Các mục menu người dùng tuỳ chỉnh';
$string['customusermenuitems_desc'] = 'Các mục bổ sung có thể được thêm vào menu người dùng của ứng dụng bằng cách chỉ định chúng ở đây. Nhập từng mục menu người dùng tuỳ chỉnh trên một dòng mới với định dạng: văn bản mục, URL liên kết, phương thức mở liên kết và mã ngôn ngữ (tuỳ chọn, để chỉ hiển thị mục cho người dùng ngôn ngữ đã chỉ định), phân tách bằng ký tự ống.

 Các phương pháp mở liên kết là: ứng dụng (để liên kết đến một hoạt động được ứng dụng hỗ trợ), inappbrowser (để mở liên kết trong trình duyệt mà không rời khỏi ứng dụng), trình duyệt (để mở liên kết trong trình duyệt mặc định của thiết bị bên ngoài ứng dụng) và được nhúng (để hiển thị liên kết trong iframe ở trang mới trong ứng dụng).

 Khi các mục thiếu bản dịch cho một ngôn ngữ nhất định, chúng sẽ sử dụng các ngôn ngữ khác làm dự phòng trừ khi "_only" được thêm vào mã ngôn ngữ.

 Ví dụ:
<pre>
Trợ giúp ứng dụng|https://someurl.xyz/help|inappbrowser
Điểm của tôi|https://someurl.xyz/local/mygrades/index.php|embedded|en
Mis calificaciones|https://someurl.xyz/local/mygrades/index.php|embedded|es
Bạn sẽ chỉ thấy phần này bằng tiếng Anh|https://someurl.xyz/english|browser|en_only
</pre>';
$string['darkmode'] = 'Chế độ tối';
$string['devicelimitnotrack'] = 'Giới hạn trên mỗi thiết bị (không theo dõi mức sử dụng)';
$string['disabledfeatures'] = 'tính năng bị vô hiệu hoá';
$string['disabledfeatures_desc'] = 'Chọn ở đây các tính năng bạn muốn tắt trong Ứng dụng dành cho thiết bị di động cho trang web của mình. Xin lưu ý rằng một số tính năng được liệt kê ở đây có thể đã bị tắt thông qua các cài đặt trang web khác. Bạn sẽ phải đăng xuất và đăng nhập lại vào ứng dụng để xem những thay đổi.';
$string['disabledfeatures_singular'] = 'Tính năng bị tắt';
$string['displayerrorswarning'] = 'Hiển thị thông báo gỡ lỗi (debugdisplay) được bật. Nó nên bị vô hiệu hoá.';
$string['downloadcourse'] = 'Tải về khoá học';
$string['downloadcourses'] = 'Tải về các khoá học';
$string['enabledeeplinkautologin'] = 'Tự động đăng nhập liên kết sâu';
$string['enabledeeplinkautologin_desc'] = 'Tự động đăng nhập người dùng vào trang web của họ trong ứng dụng di động khi họ mở một liên kết sâu chứa mã thông báo xác thực hợp lệ.';
$string['enablesmartappbanners'] = 'Bật biểu ngữ ứng dụng';
$string['enablesmartappbanners_desc'] = 'Nếu được bật, biểu ngữ quảng cáo ứng dụng dành cho thiết bị di động sẽ được hiển thị khi truy cập trang web bằng trình duyệt dành cho thiết bị di động.';
$string['enhanced'] = 'Cao cấp';
$string['feature'] = 'tính năng';
$string['featurecomparison'] = 'So sánh tính năng';
$string['filetypeexclusionlist'] = 'Danh sách loại trừ loại tệp';
$string['filetypeexclusionlist_desc'] = 'Chọn tất cả các loại tệp không được sử dụng trên thiết bị di động. Những tệp như vậy sẽ được liệt kê trong khoá học, sau đó nếu người dùng cố mở chúng, một cảnh báo sẽ hiển thị cho biết loại tệp này không dành cho sử dụng trên thiết bị di động. Sau đó, người dùng có thể huỷ hoặc bỏ qua cảnh báo và vẫn mở tệp.';
$string['filetypeexclusionlistplaceholder'] = 'Danh sách loại trừ loại tệp di động';
$string['forcedurlscheme'] = 'Nếu bạn chỉ muốn cho phép mở ứng dụng có thương hiệu tuỳ chỉnh của mình qua cửa sổ trình duyệt thì hãy chỉ định lược đồ URL của ứng dụng đó tại đây. Nếu bạn chỉ muốn cho phép ứng dụng chính thức thì hãy đặt giá trị mặc định. Để trống trường nếu bạn muốn cho phép bất kỳ ứng dụng nào.';
$string['forcedurlscheme_key'] = 'Lược đồ URL';
$string['forcelogout'] = 'Buộc đăng xuất';
$string['forcelogout_desc'] = 'Nếu được bật, người dùng sẽ luôn bị đăng xuất hoàn toàn ngay cả khi chuyển đổi tài khoản. Sau đó, họ phải nhập lại mật khẩu vào lần tiếp theo họ muốn truy cập trang web.';
$string['fullaccessfeatures'] = 'Bạn có toàn quyền truy cập vào {$a} tính năng';
$string['getmoodleonyourmobile'] = 'Tải ứng dụng di động';
$string['getmorefromcurrentsetup'] = 'Nhận được nhiều hơn từ thiết lập hiện tại của bạn';
$string['h5poffline'] = 'Xem nội dung H5P ngoại tuyến';
$string['httpsrequired'] = 'Yêu cầu HTTPS';
$string['insecurealgorithmwarning'] = 'Có vẻ như chứng chỉ HTTPS sử dụng thuật toán không an toàn để ký (SHA-1). Vui lòng thử cập nhật chứng chỉ.';
$string['invalidcertificatechainwarning'] = 'Có vẻ như chuỗi chứng chỉ không hợp lệ. Chứng chỉ này có thể hoạt động cho trình duyệt nhưng không hoạt động cho ứng dụng dành cho thiết bị di động.';
$string['invalidcertificateexpiredatewarning'] = 'Có vẻ như chứng chỉ HTTPS cho trang web đã hết hạn.';
$string['invalidcertificatestartdatewarning'] = 'Có vẻ như chứng chỉ HTTPS cho trang web vẫn chưa hợp lệ (có ngày bắt đầu trong tương lai).';
$string['invalidprivatetoken'] = 'Mã thông báo riêng tư không hợp lệ. Mã thông báo không được để trống hoặc được chuyển qua tham số GET.';
$string['invaliduserquotawarning'] = 'Hạn ngạch người dùng (userquota) được đặt thành số không hợp lệ. Nó phải được đặt thành một số hợp lệ (giá trị số nguyên) trong cài đặt bảo mật trang web.';
$string['iosappid'] = 'Mã định danh duy nhất của ứng dụng iOS';
$string['iosappid_desc'] = 'Cài đặt này có thể được để mặc định trừ khi bạn có ứng dụng iOS tuỳ chỉnh.';
$string['launchviasiteinbrowser'] = 'Khởi chạy qua trang web trong trình duyệt hệ thống';
$string['learnmore'] = 'Tìm hiểu thêm';
$string['learnmoreplan'] = 'Để tìm hiểu thêm về ứng dụng Moodle và các gói của nó, hãy xem <a href="{$a->url}" target="{$a->target}">Tài liệu về các gói ứng dụng Moodle{$a->icon}</a>.';
$string['limitedcustomlangstrings'] = 'Tổng số <strong>Chuỗi ngôn ngữ tuỳ chỉnh</strong> trong gói <strong>{$a->plan}</strong> của bạn: {$a->limit}. <a href="{$a->url}">Xem chi tiết kế hoạch</a>.';
$string['limiteddisabledfeatures'] = 'Tổng số <strong>Tính năng bị tắt</strong> trong gói <strong>{$a->plan}</strong> của bạn: {$a->limit}. <a href="{$a->url}">Xem chi tiết kế hoạch</a>.';
$string['limitedfeatures'] = 'Tính năng hạn chế';
$string['limitedmenuitems'] = 'Tổng số mục trên cả <strong>Mục menu tuỳ chỉnh</strong> và <strong>Mục menu người dùng tuỳ chỉnh</strong> trong gói <strong>{$a->plan}</strong> của bạn: {$a->limit}. <a href="{$a->url}">Xem chi tiết kế hoạch</a>.';
$string['limitnewdevices'] = 'Các thiết bị mới được thêm vượt quá giới hạn sẽ không nhận được thông báo đẩy.';
$string['limitreached'] = 'Đã đạt đến giới hạn';
$string['limitreachedmonthly'] = 'Bạn đã đạt đến giới hạn thiết bị hàng tháng cho thông báo đẩy';
$string['limitreachedpushnotifications'] = '🚨 Đã đạt đến giới hạn thiết bị thông báo đẩy';
$string['loginintheapp'] = 'Thông qua ứng dụng';
$string['logininthebrowser'] = 'Qua cửa sổ trình duyệt (đối với plugin SSO)';
$string['loginintheembeddedbrowser'] = 'Thông qua trình duyệt được nhúng (đối với plugin SSO)';
$string['logocanappearapp'] = 'Logo của bạn cũng có thể xuất hiện trong ứng dụng Moodle';
$string['logocanappearapp_desc'] = 'Mang đến cho người học trải nghiệm thương hiệu nhất quán trên trang web và thiết bị di động của bạn với gói Premium.';
$string['logointheapp'] = 'Logo trong ứng dụng';
$string['logointheapp_description'] = 'Bạn đã thiết lập logo của mình nhưng người học vẫn chưa thấy nó trong ứng dụng Moodle.';
$string['logoutconfirmation'] = 'Bạn có chắc chắn muốn đăng xuất khỏi ứng dụng di động trên thiết bị di động của mình không? Bằng cách đăng xuất, bạn sẽ cần nhập lại tên người dùng và mật khẩu của mình trong ứng dụng di động trên tất cả các thiết bị mà bạn đã cài đặt ứng dụng.';
$string['lookingforcsscustomisation'] = 'Bạn đang tìm kiếm tuỳ chỉnh CSS?';
$string['lookingforcustomisationfeatures'] = 'Bạn đang tìm kiếm các tính năng tuỳ chỉnh?';
$string['lookingforqrcodelogin'] = 'Bạn đang tìm kiếm thông tin đăng nhập bằng mã QR?';
$string['mainmenu'] = 'Thực đơn chính';
$string['manage'] = 'Quản lý';
$string['managefiletypes'] = 'Quản lý các loại tập tin';
$string['matomocantrackapp'] = 'Matomo cũng có thể theo dõi ứng dụng Moodle';
$string['matomocantrackapp_desc'] = 'Bạn đã thiết lập Matomo cho trang web của mình. Với gói Premium, phiên bản Matomo của bạn cũng có thể theo dõi cách người học sử dụng ứng dụng Moodle.';
$string['matomointheapp'] = 'Matomo trong ứng dụng';
$string['matomointheapp_description'] = 'Matomo được thiết lập trên trang web của bạn nhưng nó chưa theo dõi ứng dụng Moodle của bạn.';
$string['messagegreeting'] = 'Bạn nhận được thông báo này vì bạn là quản trị viên của {$a}.';
$string['messageprovider:pushlimitreached'] = 'Đã đạt đến giới hạn gói thông báo đẩy';
$string['messageprovider:pushlimitreached_help'] = 'Thông báo này được gửi khi số lượng thiết bị có thể nhận thông báo đẩy đạt đến giới hạn hàng tháng. Sau khi đạt đến giới hạn, thông báo đẩy sẽ không được gửi đến các thiết bị mới cho đến tháng tiếp theo hoặc cho đến khi gói được nâng cấp.';
$string['minimumversion'] = 'Nếu phiên bản ứng dụng được chỉ định (3.8.0 trở lên), mọi người dùng sử dụng phiên bản ứng dụng cũ hơn sẽ được nhắc nâng cấp ứng dụng của họ trước khi được phép truy cập vào trang web.';
$string['minimumversion_key'] = 'Yêu cầu phiên bản ứng dụng tối thiểu';
$string['missedadditionalusers'] = 'Người dùng bổ sung sẽ không nhận được thông báo đẩy trong tháng này.';
$string['missedusers'] = 'Người dùng đã ngừng nhận thông báo đẩy trong tháng này: {$a}.';
$string['mobileapp'] = 'Ứng dụng di động';
$string['mobileappearance'] = 'Giao diện di động';
$string['mobileappenabled'] = 'Trang web này đã bật quyền truy cập ứng dụng di động.<br /><a href="{$a}">Tải xuống ứng dụng di động</a>.';
$string['mobileappsubscription'] = 'Đăng ký ứng dụng Moodle';
$string['mobileauthentication'] = 'Xác thực di động';
$string['mobilefeatures'] = 'Tính năng di động';
$string['mobilenotificationsdisabledwarning'] = 'Thông báo di động không được kích hoạt. Chúng phải được bật trong cài đặt Thông báo.';
$string['mobilesettings'] = 'Cài đặt di động';
$string['modulenavigation'] = 'Điều hướng hoạt động tuyến tính';
$string['moodleappsportalfeatureswarning'] = 'Xin lưu ý rằng một số tính năng có thể bị hạn chế tuỳ theo đăng ký ứng dụng Moodle của bạn. Để biết chi tiết, hãy truy cập <a href="{$a}" target="_blank">Cổng thông tin ứng dụng Moodle</a>.';
$string['movedcsstopremiumfeatures'] = 'CSS dành cho tuỳ chỉnh ứng dụng dành cho thiết bị di động đã được chuyển sang phần <a href="{$a->url}">{$a->urlname}</a>.';
$string['moveddisabledtopremiumfeatures'] = 'Các tính năng như tính năng bị tắt, mục menu tuỳ chỉnh và tuỳ chỉnh ngôn ngữ đã được chuyển sang phần <a href="{$a->url}">{$a->urlname}</a>.';
$string['movedqrtopremiumfeatures'] = 'Quyền truy cập mã QR đã được chuyển đến phần <a href="{$a->url}">{$a->urlname}</a>. Phần này bao gồm cả mã QR cơ bản (miễn phí) và đăng nhập mã QR tự động ({$a->upgradename}).';
$string['new'] = '(Mới! ⭐️)';
$string['nosubsblocked'] = 'Máy chủ Moodle của bạn có thể đang chặn các kết nối gửi tới Cổng thông tin ứng dụng Moodle.';
$string['nosubscouldntretrieve'] = 'Chúng tôi không thể truy xuất chi tiết gói của bạn';
$string['nosubsoerror'] = 'Không thể kết nối với Cổng thông tin ứng dụng Moodle. Gói, giới hạn tính năng và dữ liệu sử dụng của bạn tạm thời không khả dụng. Điều này không ảnh hưởng đến đăng ký đang hoạt động của bạn.';
$string['nosubstryagain'] = 'Thử lại';
$string['nosubsviewplan'] = 'Xem kế hoạch của bạn trên Cổng thông tin ứng dụng Moodle';
$string['nosubswhyhappen'] = 'Tại sao điều này có thể xảy ra?';
$string['notifications'] = 'Thông báo';
$string['notificationsactivedevices'] = 'Thiết bị hoạt động';
$string['notificationscurrentactivedevices'] = 'Thiết bị nhận được thông báo trong tháng này';
$string['notificationsignorednotifications'] = 'Thông báo chưa được gửi';
$string['notificationslimitreached'] = 'Đã đạt đến giới hạn thiết bị hàng tháng. Một số người dùng không nhận được thông báo đẩy. Nâng cấp gói của bạn để đảm bảo tất cả người dùng đều nhận được thông báo trên thiết bị di động.';
$string['notificationsmissingwarning'] = 'Không thể truy xuất số liệu thống kê thông báo ứng dụng Moodle. Đảm bảo bật thông báo trên thiết bị di động trong <a href="{$a}">Quản trị trang web > Nhắn tin > Di động</a>.';
$string['notificationsnewdevices'] = 'Thiết bị mới';
$string['notificationsseemore'] = 'Lưu ý: Số liệu thống kê sử dụng ứng dụng Moodle không được tính theo thời gian thực. Để truy cập số liệu thống kê chi tiết hơn, bao gồm dữ liệu từ các tháng trước, vui lòng đăng nhập vào <a href="{$a}" target="_blank">Cổng ứng dụng Moodle</a>.';
$string['notificationssentnotifications'] = 'Đã gửi thông báo';
$string['oauth2identityproviders'] = 'Nhà cung cấp danh tính OAuth 2';
$string['offlineuse'] = 'Sử dụng ngoại tuyến';
$string['planbenefits'] = 'Lợi ích kế hoạch {$a} của bạn';
$string['plancontinues'] = 'Kế hoạch {$a} của bạn tiếp tục mà không có thay đổi';
$string['plandetails'] = 'Đăng ký ứng dụng Moodle của bạn';
$string['planexpireson'] = 'Hết hạn vào {$a}.';
$string['planfeatures'] = '{$a} tính năng';
$string['planlastchecked'] = 'Trạng thái kế hoạch được kiểm tra lần cuối vào {$a}.';
$string['planneverchecked'] = 'Tình trạng kế hoạch chưa bao giờ được kiểm tra.';
$string['pluginname'] = 'Công cụ ứng dụng Moodle';
$string['pluginnotenabledorconfigured'] = 'Plugin chưa được kích hoạt hoặc định cấu hình.';
$string['premiumfeatureonly'] = 'Chỉ tính năng cao cấp';
$string['premiumfeatures'] = 'Tính năng cao cấp';
$string['premiumonly'] = 'Chỉ trả phí';
$string['privacy:metadata:core_userkey'] = 'Khoá của người dùng được sử dụng để tạo khoá đăng nhập tự động cho người dùng hiện tại.';
$string['privacy:metadata:preference:tool_mobile_autologin_request_last'] = 'Ngày yêu cầu khoá đăng nhập tự động gần đây nhất. Giữa mỗi yêu cầu cần có 6 phút.';
$string['qrcodedisabled'] = 'Truy cập qua mã QR bị vô hiệu hoá';
$string['qrcodeformobileappaccess'] = 'Mã QR để truy cập ứng dụng di động';
$string['qrcodeformobileapploginabout'] = 'Quét mã QR bằng ứng dụng di động của bạn và bạn sẽ tự động đăng nhập. Mã QR sẽ hết hạn sau {$a}.';
$string['qrcodeformobileappurlabout'] = 'Quét mã QR bằng ứng dụng di động của bạn để điền URL trang web vào ứng dụng của bạn.';
$string['qrcodetype'] = 'Truy cập mã QR';
$string['qrcodetype_desc'] = 'Người dùng di động có thể quét mã QR để điền URL của trang web. Đối với các trang web bảo mật (HTTPS), mã cũng cho phép đăng nhập tự động mà không cần người dùng phải nhập tên người dùng và mật khẩu.';
$string['qrcodetypelogin'] = 'Mã QR với đăng nhập tự động';
$string['qrcodetypeloginonlypremium'] = 'Mã QR đăng nhập tự động chỉ có ở bản Premium. Nâng cấp để sử dụng mã QR với đăng nhập tự động. <a href="{$a->url}">Xem chi tiết kế hoạch</a>.';
$string['qrcodetypeurl'] = 'Mã QR với URL trang web (miễn phí)';
$string['qrkeyttl'] = 'Thời lượng khoá xác thực QR';
$string['qrkeyttl_desc'] = 'Khoảng thời gian mà mã QR để đăng nhập tự động có hiệu lực.';
$string['qrsameipcheck'] = 'Xác thực QR cùng kiểm tra IP';
$string['qrsameipcheck_desc'] = 'Liệu người dùng có phải sử dụng cùng một mạng để tạo và quét mã QR để đăng nhập hay không. Chỉ tắt nó nếu người dùng báo cáo sự cố với thông tin đăng nhập QR.';
$string['qrsiteadminsnotallowed'] = 'Vì lý do bảo mật, quản trị viên trang web không được phép đăng nhập qua mã QR hoặc nếu bạn đăng nhập với tư cách người dùng khác.';
$string['readingthisemailgettheapp'] = 'Bạn đang đọc điều này trong một email? <a href="{$a}">Tải xuống ứng dụng di động và nhận thông báo trên thiết bị di động của bạn</a>.';
$string['refreshplanstatus'] = 'Làm mới trạng thái kế hoạch';
$string['register'] = 'Đăng ký';
$string['remoteaddons'] = 'Tiện ích bổ sung từ xa';
$string['responsivemainmenuitems'] = 'Các mục menu đáp ứng';
$string['scanqrcode'] = 'Quét mã QR';
$string['scriptallowlist'] = 'Miền JavaScript được phép';
$string['scriptallowlist_desc'] = 'Nhập các miền mà ứng dụng Moodle cho phép tải các tệp JavaScript bên ngoài khi được phát hiện trong nội dung HTML do người dùng tạo.<br>
Mỗi miền phải được viết trên một dòng riêng biệt. Các tập lệnh có nguồn thuộc một trong các miền được liệt kê sẽ được phép tải. Các tập lệnh từ các miền khác sẽ tiếp tục bị chặn.<br>
JavaScript nội tuyến luôn bị chặn và không được phép.';
$string['sectionnavigation'] = 'Điều hướng phần tuyến tính';
$string['selfsignedoruntrustedcertificatewarning'] = 'Có vẻ như chứng chỉ HTTPS là tự ký hoặc không đáng tin cậy. Ứng dụng di động sẽ chỉ hoạt động với các trang web đáng tin cậy. Vui lòng sử dụng bất kỳ trình kiểm tra SSL trực tuyến nào để chẩn đoán sự cố. Nếu nó cho biết chứng chỉ của bạn ổn, bạn có thể bỏ qua cảnh báo này.';
$string['setuplink'] = 'Trang tải ứng dụng';
$string['setuplink_desc'] = 'URL của trang có các tuỳ chọn tải xuống ứng dụng dành cho thiết bị di động từ App Store và Google Play. Liên kết trang tải xuống ứng dụng được hiển thị ở chân trang và trong hồ sơ của người dùng. Để trống để không hiển thị liên kết.';
$string['shortentext'] = 'Rút ngắn văn bản trên màn hình nhỏ';
$string['showingcacheddata'] = 'Đồng bộ hoá lần cuối: {$a->since} ngày trước ({$a->date}).';
$string['showinglivedata'] = 'Xem dữ liệu trực tiếp trong <a href="{$a}" target="_blank">Cổng ứng dụng Moodle</a>.';
$string['showlogoinappheader'] = 'Hiển thị logo trong tiêu đề ứng dụng';
$string['showlogoinappheader_desc'] = 'Hiển thị logo trang web trong tiêu đề trang chủ và trang tổng quan của ứng dụng di động thay vì tên trang web. Yêu cầu tải lên logo trong Quản trị trang web > Giao diện.';
$string['siteplugins'] = 'Plugin trang web';
$string['smartappbanners'] = 'Biểu ngữ ứng dụng';
$string['statisticstemporarilyunavailable'] = 'Thống kê thông báo tạm thời không có sẵn. Thông báo vẫn được gửi như bình thường. Kiểm tra lại sớm.';
$string['subscription'] = 'Đăng ký';
$string['subscriptioncreated'] = 'Ngày bắt đầu';
$string['subscriptionerrorrequest'] = 'Đã xảy ra lỗi không mong muốn khi cố truy xuất thông tin đăng ký ứng dụng Moodle của bạn.';
$string['subscriptionexpiration'] = 'Ngày hết hạn';
$string['subscriptionfeaturenotapplied'] = 'Tính năng này được định cấu hình trên trang web của bạn nhưng nó không được bao gồm trong gói ứng dụng Moodle của bạn. Vì vậy, cài đặt sẽ không có hiệu lực.';
$string['subscriptionfeatures'] = 'Tính năng đăng ký';
$string['subscriptionlimitsurpassed'] = 'Đã vượt quá giới hạn đăng ký';
$string['subscriptionregister'] = 'Để biết chi tiết về các gói ứng dụng khác nhau và để truy cập số liệu thống kê sử dụng ứng dụng Moodle, vui lòng truy cập <a href="{$a}" target="_blank">Cổng ứng dụng Moodle</a>.';
$string['subscriptionsseemore'] = 'Lưu ý: Thông tin hiển thị không được cập nhật theo thời gian thực. Bạn có thể cần phải đăng xuất và đăng nhập lại để xem thông tin cập nhật. Để biết thông tin về việc nâng cấp gói ứng dụng của bạn, vui lòng đăng nhập vào <a href="{$a}" target="_blank">Cổng ứng dụng Moodle</a>.';
$string['switchaccount'] = 'Chuyển đổi tài khoản';
$string['tasknotifypushnotificationlimittoadmins'] = 'Thông báo cho quản trị viên khi đạt đến giới hạn thông báo đẩy ứng dụng di động';
$string['taskrefreshsubscriptioncache'] = 'Làm mới bộ đệm thông tin đăng ký ứng dụng Moodle';
$string['typeoflogin'] = 'Kiểu đăng nhập';
$string['typeoflogin_desc'] = 'Nếu trang web sử dụng phương thức xác thực Đăng nhập một lần (SSO), hãy chọn qua cửa sổ trình duyệt hoặc qua trình duyệt được nhúng. Trình duyệt được nhúng mang lại trải nghiệm người dùng tốt hơn, mặc dù trình duyệt này không hoạt động với tất cả plugin SSO.';
$string['upgradeforunlimit'] = 'Nâng cấp lên {$a} để truy cập không giới hạn.';
$string['upgradeplanlimits'] = 'Một số tính năng có sẵn với các giới hạn đối với gói {$a}.';
$string['upgraderemovelimits'] = 'Nâng cấp lên {$a} và xoá mọi giới hạn';
$string['upgradetosubscription'] = 'Nâng cấp lên {$a}';
$string['upgradeyourplan'] = '(Nâng cấp gói của bạn! 🚀)';
$string['upgradeyourplanaction'] = 'Nâng cấp kế hoạch của bạn';
$string['viewqrcode'] = 'Xem mã QR';
