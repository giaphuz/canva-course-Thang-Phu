<?php
// Việt hoá chuỗi tiếng Anh còn sót. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php --lang.
defined('MOODLE_INTERNAL') || die();

$string['highestattempt'] = 'Lần làm cao nhất';
$string['browsemode'] = 'Chế độ xem trước';
$string['normalmode'] = 'Chế độ làm bài';
$string['preview'] = 'Xem trước';
$string['enter'] = 'Vào làm bài';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['advanced'] = 'Thông số';
$string['aicchacpkeepsessiondata'] = 'Dữ liệu phiên AICC HACP';
$string['aicchacpkeepsessiondata_desc'] = 'Khoảng thời gian tính bằng ngày để giữ dữ liệu phiên AICC HACP bên ngoài (cài đặt cao sẽ lấp đầy bảng bằng dữ liệu cũ nhưng có thể hữu ích khi gỡ lỗi)';
$string['aicchacptimeout'] = 'Hết thời gian chờ AICC HACP';
$string['aicchacptimeout_desc'] = 'Khoảng thời gian tính bằng phút mà phiên AICC HACP bên ngoài có thể vẫn mở';
$string['aiccuserid'] = 'AICC vượt qua ID người dùng dạng số';
$string['aliasonly'] = 'Khi chọn tệp imsmanifest.xml từ kho lưu trữ, bạn phải sử dụng bí danh/phím tắt cho tệp này.';
$string['allattempts'] = 'Tất cả các lần thử SCORM';
$string['allowapidebug'] = 'Kích hoạt gỡ lỗi và theo dõi API (đặt mặt nạ chụp bằng apidebugmask)';
$string['allowedattemptsstudent'] = 'Số lần thử được phép cho mỗi học sinh';
$string['allowtypeaicchacp'] = 'Kích hoạt AICC HACP bên ngoài';
$string['allowtypeaicchacp_desc'] = 'Nếu được bật, tính năng này cho phép giao tiếp bên ngoài AICC HACP mà không yêu cầu người dùng đăng nhập đối với các yêu cầu đăng bài từ gói AICC bên ngoài';
$string['allowtypeexternalaicc'] = 'Bật URL AICC trực tiếp';
$string['apidebugmask'] = 'Mặt nạ chụp gỡ lỗi API - sử dụng biểu thức chính quy đơn giản trên &lt;username&gt;:&lt;activityname&gt; ví dụ: quản trị viên:.* sẽ chỉ gỡ lỗi cho người dùng quản trị viên';
$string['asset'] = 'Tài sản';
$string['assetlaunched'] = 'Nội dung - Đã xem';
$string['attemptstatusall'] = 'Trang tổng quan và trang nhập';
$string['attemptstatusentry'] = 'Chỉ trang nhập';
$string['attr_error'] = 'Giá trị không hợp lệ cho thuộc tính ({$a->attr}) trong thẻ {$a->tag}.';
$string['autocommit'] = 'Tự động cam kết';
$string['autocommit_help'] = 'Nếu được bật, dữ liệu SCORM sẽ tự động được lưu vào cơ sở dữ liệu. Điều này hữu ích cho các đối tượng SCORM không lưu dữ liệu thường xuyên.';
$string['autocontinuedesc'] = 'Nếu được bật, các đối tượng học tập tiếp theo sẽ tự động được khởi chạy, nếu không thì phải sử dụng nút Tiếp tục.';
$string['averageattemptperstudent'] = 'Số lần cố gắng trung bình của mỗi học sinh';
$string['badimsmanifestlocation'] = 'Đã tìm thấy tệp imsmanifest.xml nhưng tệp này không có trong thư mục gốc của tệp zip của bạn, vui lòng đóng gói lại SCORM của bạn';
$string['badmanifest'] = 'Một số lỗi biểu hiện: xem nhật ký lỗi';
$string['browsemodewithname'] = 'Chế độ xem trước: {$a}';
$string['browserepository'] = 'Duyệt kho lưu trữ';
$string['cachedef_elements'] = 'Bộ đệm phần tử';
$string['cannotaccess'] = 'Bạn không thể gọi tập lệnh này theo cách đó';
$string['collapsetocwinsize'] = 'Thu gọn TOC khi kích thước cửa sổ bên dưới';
$string['collapsetocwinsizedesc'] = 'Cài đặt này cho phép bạn chỉ định kích thước cửa sổ bên dưới mà TOC sẽ tự động thu gọn.';
$string['completiondetail:completionscore'] = 'Nhận được điểm {$a} trở lên';
$string['completionstatusallscos'] = 'Tất cả SCO phải trả về trạng thái hoàn thành';
$string['completionstatusallscos_help'] = 'Một số gói SCORM chứa nhiều thành phần hoặc "scos" - khi tính năng này được bật, tất cả các scos trong gói phải trả về Lesson_status có liên quan để hoạt động này được gắn cờ hoàn tất.';
$string['completionstatusrequired_help'] = 'Việc kiểm tra một hoặc nhiều trạng thái sẽ yêu cầu người dùng đạt được ít nhất một trong các trạng thái đã kiểm tra để được đánh dấu là hoàn thành trong hoạt động SCORM này, cũng như mọi yêu cầu Hoàn thành hoạt động khác.';
$string['crontask'] = 'Xử lý nền cho SCORM';
$string['datadir'] = 'Lỗi hệ thống tập tin: Không thể tạo thư mục dữ liệu khoá học';
$string['details'] = 'Theo dõi chi tiết';
$string['displayattemptstatus_help'] = 'Tuỳ chọn này cho phép tóm tắt những nỗ lực của người dùng để hiển thị trong khối tổng quan về khoá học trong Bảng điều khiển và/hoặc trang nhập SCORM.';
$string['displayattemptstatusdesc'] = 'Liệu bản tóm tắt các lần thử của người dùng có được hiển thị trong khối tổng quan về khoá học trong Bảng điều khiển và/hoặc trang nhập SCORM hay không.';
$string['displaycoursestructure'] = 'Hiển thị cấu trúc nội dung trên trang nhập';
$string['displaycoursestructure_help'] = 'Nếu được bật, mục lục sẽ được hiển thị trên trang phác thảo SCORM.';
$string['displaycoursestructuredesc'] = 'Nếu được bật, mục lục sẽ được hiển thị trên trang phác thảo SCORM.';
$string['displaydesc'] = 'Có hiển thị gói SCORM trong cửa sổ mới hay không.';
$string['domxml'] = 'Thư viện bên ngoài DOMXML';
$string['errorlogs'] = 'Nhật ký lỗi';
$string['eventinteractionsviewed'] = 'Tương tác đã xem';
$string['eventtracksviewed'] = 'Các bản nhạc đã xem';
$string['external'] = 'Cập nhật thời gian gói bên ngoài';
$string['floating'] = 'Nổi';
$string['forcecompleteddesc'] = 'Tuỳ chọn này đặt giá trị mặc định cho cài đặt buộc hoàn thành';
$string['forcejavascript_desc'] = 'Nếu được bật (được khuyến nghị), điều này sẽ ngăn quyền truy cập vào các đối tượng SCORM khi JavaScript không được hỗ trợ/bật trong trình duyệt của người dùng. Nếu bị tắt, người dùng có thể xem SCORM nhưng giao tiếp API sẽ không thành công và không có thông tin điểm nào được lưu.';
$string['forcejavascriptmessage'] = 'Cần có JavaScript để xem đối tượng này, vui lòng bật JavaScript trong trình duyệt của bạn và thử lại.';
$string['forcenewattempts_help'] = 'Có 3 lựa chọn:

 * Không - Nếu lần thử trước đó đã hoàn thành, đạt hoặc không thành công, học sinh sẽ được cung cấp tuỳ chọn để vào chế độ xem lại hoặc bắt đầu lần thử mới.
* Khi lần thử trước đó hoàn thành, đạt hoặc không thành công - Điều này phụ thuộc vào gói SCORM thiết lập trạng thái \'đã hoàn thành\', \'đạt\' hoặc \'không thành công\'.
* Luôn luôn - Mỗi lần tham gia lại hoạt động SCORM sẽ tạo ra một lần thử mới và học sinh sẽ không bị đưa trở lại điểm giống như lần thử trước đó.';
$string['found'] = 'Đã tìm thấy bản kê khai';
$string['frameheight'] = 'Chiều cao của khung sân khấu hoặc cửa sổ.';
$string['framewidth'] = 'Chiều rộng của khung sân khấu hoặc cửa sổ.';
$string['grademethoddesc'] = 'Phương pháp chấm điểm xác định cách xác định điểm cho một lần thực hiện hoạt động.';
$string['gradescoes'] = 'Đối tượng học tập';
$string['hidetoc'] = 'Hiển thị cấu trúc nội dung trong trình phát';
$string['hidetoc_help'] = 'Cách hiển thị mục lục trong trình phát SCORM';
$string['hidetocdesc'] = 'Cài đặt này chỉ định cách hiển thị mục lục trong trình phát SCORM.';
$string['indicator:cognitivedepth'] = 'SCORM nhận thức';
$string['indicator:cognitivedepth_help'] = 'Chỉ số này dựa trên mức độ nhận thức sâu sắc mà học sinh đạt được trong hoạt động SCORM.';
$string['indicator:cognitivedepthdef'] = 'SCORM nhận thức';
$string['indicator:cognitivedepthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác nhận thức do các hoạt động SCORM mang lại trong khoảng thời gian phân tích này (Cấp độ = Không xem, Xem, Gửi, Xem phản hồi)';
$string['indicator:socialbreadth'] = 'SCORM xã hội';
$string['indicator:socialbreadth_help'] = 'Chỉ số này dựa trên phạm vi xã hội mà học sinh đạt được trong hoạt động SCORM.';
$string['indicator:socialbreadthdef'] = 'SCORM xã hội';
$string['indicator:socialbreadthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác xã hội do các hoạt động SCORM mang lại trong khoảng thời gian phân tích này (Cấp độ = Không tham gia, Một mình người tham gia)';
$string['invalidmanifestname'] = 'Chỉ có thể chọn tệp imsmanifest.xml hoặc .zip';
$string['invalidmanifestresource'] = 'CẢNH BÁO: Các tài nguyên sau đã được tham chiếu trong bảng kê khai của bạn nhưng không thể tìm thấy:';
$string['largetrackupgrade'] = 'Bước nâng cấp tiếp theo này có thể mất một chút thời gian để hoàn thành, trang web của bạn có {$a} bản ghi theo dõi SCORM cần được di chuyển sang cấu trúc bảng mới, vui lòng kiên nhẫn vì thanh tiến trình không thể hiển thị.';
$string['lastattemptlock_help'] = 'Nếu được bật, học sinh sẽ không thể khởi chạy trình phát SCORM sau khi sử dụng hết tất cả các lần thử được phân bổ của mình.';
$string['lastattemptlockdesc'] = 'Nếu được bật, học sinh sẽ không thể khởi chạy trình phát SCORM sau khi sử dụng hết tất cả các lần thử được phân bổ của mình.';
$string['leavepage'] = 'Rời khỏi trang';
$string['masteryoverride'] = 'Trạng thái ghi đè điểm thành thạo';
$string['masteryoverride_help'] = 'Nếu được bật và điểm thành thạo được cung cấp, khi LMSFinish được gọi và điểm thô đã được đặt, trạng thái sẽ được tính toán lại bằng cách sử dụng điểm thô và điểm thành thạo, đồng thời mọi trạng thái do SCORM cung cấp (bao gồm cả "chưa hoàn thành") sẽ bị ghi đè.';
$string['masteryoverridedesc'] = 'Tuỳ chọn này đặt mặc định cho cài đặt ghi đè điểm thành thạo';
$string['maximumattemptsdesc'] = 'Tuỳ chọn này đặt số lần thử tối đa mặc định cho một hoạt động';
$string['maximumgradedesc'] = 'Tuỳ chọn này đặt điểm tối đa mặc định cho một hoạt động';
$string['minimumscoregreater'] = 'Điểm tối thiểu phải lớn hơn 0.';
$string['missing_attribute'] = 'Thiếu thuộc tính {$a->attr} trong thẻ {$a->tag}';
$string['missingparam'] = 'Một tham số bắt buộc bị thiếu hoặc sai';
$string['modulename_summary'] = 'Tải lên và hiển thị nội dung Mô hình tham chiếu đối tượng nội dung có thể chia sẻ (SCORM) hiện có. SCORM thường được sử dụng với chương trình học của bên thứ ba.';
$string['nav_help'] = 'Cài đặt này chỉ định hiển thị hay ẩn các nút điều hướng và vị trí của chúng.

 Có 3 tuỳ chọn:

 * Không - Các nút điều hướng không được hiển thị
* Dưới nội dung - Các nút điều hướng được hiển thị bên dưới nội dung gói SCORM
* Nổi - Các nút điều hướng được hiển thị nổi, với vị trí từ trên xuống và từ bên trái được xác định theo gói.';
$string['networkdropped'] = 'Có vẻ như bạn có kết nối Internet không ổn định hoặc phiên của bạn đã hết thời gian chờ. Tiến trình của bạn có thể không được lưu. Vui lòng thoát và khởi chạy lại hoạt động này.';
$string['networkdroppedmobile'] = 'Có vẻ như bạn có kết nối Internet không ổn định hoặc phiên của bạn đã hết thời gian chờ. Tiến trình của bạn có thể không được lưu. Vui lòng thoát và khởi chạy lại hoạt động này. Bạn có thể muốn quay lại hoạt động này trong ứng dụng di động để có kết nối ổn định hơn.';
$string['no_attributes'] = 'Thẻ {$a->tag} phải có thuộc tính';
$string['no_children'] = 'Tag {$a->tag} phải có con';
$string['nomanifest'] = 'Gói tệp không chính xác - thiếu cấu trúc imsmanifest.xml hoặc AICC';
$string['not_corr_type'] = 'Nhập không khớp cho thẻ {$a->tag}';
$string['objectives'] = 'Mục tiêu';
$string['packagedir'] = 'Lỗi hệ thống tập tin: Không thể tạo thư mục gói';
$string['packageurl_help'] = 'Cài đặt này cho phép chỉ định URL cho gói SCORM thay vì chọn tệp qua bộ chọn tệp.';
$string['php5'] = 'PHP 5 (thư viện gốc DOMXML)';
$string['position_error'] = 'Thẻ {$a->tag} không được là con của thẻ {$a->parent}';
$string['preferencespage'] = 'Tuỳ chọn chỉ dành cho trang này';
$string['preferencesuser'] = 'Tuỳ chọn cho báo cáo này';
$string['privacy:metadata:aicc:data'] = 'Dữ liệu cá nhân được truyền qua hệ thống con AICC/SCORM.';
$string['privacy:metadata:aicc:externalpurpose'] = 'Plugin này gửi dữ liệu ra bên ngoài bằng AICC HACP.';
$string['privacy:metadata:aicc_session:timecreated'] = 'Thời điểm phần tử được theo dõi được tạo';
$string['privacy:metadata:attempt'] = 'Số lần thử';
$string['privacy:metadata:scoes_track:element'] = 'Tên phần tử cần theo dõi';
$string['privacy:metadata:scoes_track:value'] = 'Giá trị của phần tử đã cho';
$string['privacy:metadata:scorm_attempt'] = 'Các nỗ lực SCORM được thực hiện bởi người dùng';
$string['privacy:metadata:timemodified'] = 'Thời điểm phần tử được theo dõi được sửa đổi lần cuối';
$string['protectpackagedownloads_desc'] = 'Nếu được bật, các gói SCORM chỉ có thể được tải xuống nếu người dùng có khả năng khoá học:quản lý hoạt động. Nếu bị tắt, các gói SCORM luôn có thể được tải xuống (bằng thiết bị di động hoặc các phương tiện khác).';
$string['regular'] = 'Bản kê khai thông thường';
$string['reportcountallattempts'] = '{$a->nbattempts} lần thử cho {$a->nbusers} người dùng, trong tổng số {$a->nbresults} kết quả';
$string['reportcountattempts'] = '{$a->nbresults} kết quả ({$a->nbusers} người dùng)';
$string['repositorynotsupported'] = 'Kho lưu trữ này không hỗ trợ liên kết trực tiếp đến tệp imsmanifest.xml.';
$string['scormloggingoff'] = 'Ghi nhật ký API bị tắt';
$string['scormloggingon'] = 'Ghi nhật ký API đang bật';
$string['scormtype_help'] = '* Gói đã tải lên - Tải lên tệp SCORM trực tiếp từ máy tính của bạn.
* Bản kê khai SCORM bên ngoài - Liên kết tới tệp imsmanifest.xml từ xa. (Sử dụng \'Gói đã tải xuống\' cho các URL tên miền chéo để tránh các vấn đề về lưu điểm.)
* Gói đã tải xuống - Liên kết tới tệp ZIP từ xa. Hệ thống lưu trữ một bản sao cục bộ và tự động cập nhật nó khi tệp nguồn thay đổi.
* URL AICC bên ngoài - Liên kết tới URL khởi chạy cho một hoạt động AICC.';
$string['skipviewdesc'] = 'Tuỳ chọn này đặt mặc định về thời điểm bỏ qua cấu trúc nội dung cho một trang';
$string['slashargs'] = 'CẢNH BÁO: đối số dấu gạch chéo bị tắt trên trang này và các đối tượng có thể không hoạt động như mong đợi!';
$string['stagesize'] = 'Kích thước sân khấu';
$string['stagesize_help'] = 'Hai cài đặt này chỉ định chiều rộng và chiều cao khung/cửa sổ cho các đối tượng học tập.';
$string['studentattempted'] = 'Sinh viên đã cố gắng';
$string['tag_error'] = 'Thẻ không xác định ({$a->tag}) có nội dung này: {$a->value}';
$string['toggletableofcontents'] = 'Chuyển đổi mục lục';
$string['too_many_attributes'] = 'Thẻ {$a->tag} có quá nhiều thuộc tính';
$string['too_many_children'] = 'Thẻ {$a->tag} có quá nhiều con';
$string['totalattempts'] = 'Tổng số lần thử';
$string['trackcorrectcount'] = 'đếm đúng';
$string['trackid_help'] = 'Đây là mã định danh do gói SCORM của bạn đặt cho câu hỏi này, đặc tả SCORM không cho phép cung cấp toàn bộ văn bản câu hỏi.';
$string['trackingloose'] = 'CẢNH BÁO: Dữ liệu theo dõi của gói hàng này sẽ bị mất!';
$string['tracklatency'] = 'Độ trễ';
$string['tracklatency_help'] = 'Khoảng thời gian trôi qua kể từ khi người học đưa ra câu hỏi để trả lời cho đến thời điểm người học trả lời lần đầu tiên.';
$string['trackpattern'] = 'mẫu';
$string['trackscoremax_help'] = 'Giá trị tối đa có thể được chỉ định cho điểm thô';
$string['trackscoremin_help'] = 'Giá trị tối thiểu có thể được chỉ định cho điểm thô';
$string['trackscoreraw_help'] = 'Số phản ánh hiệu suất của người học so với phạm vi được giới hạn bởi các giá trị tối thiểu và tối đa';
$string['tracksuspenddata_help'] = 'Cung cấp không gian để lưu trữ và truy xuất dữ liệu giữa các buổi học';
$string['trackweight'] = 'cân nặng';
$string['trackweight_help'] = 'Trọng số được gán cho câu hỏi khi tính điểm.';
$string['typeaiccurl'] = 'URL AICC bên ngoài';
$string['typeexternal'] = 'Bản kê khai SCORM bên ngoài';
$string['undercontent'] = 'Dưới nội dung';
$string['unstablenetwork'] = 'Mạng không ổn định';
$string['updatefreq_error'] = 'Chỉ có thể đặt tần suất tự động cập nhật khi tệp gói được lưu trữ bên ngoài';
$string['updatefreqdesc'] = 'Tuỳ chọn này đặt tần suất tự động cập nhật mặc định của một hoạt động';
$string['validation'] = 'Kết quả xác thực';
$string['validationtype'] = 'Tuỳ chọn này đặt thư viện DOMXML được sử dụng để xác thực Bản kê khai SCORM. Nếu bạn không biết hãy để lại lựa chọn đã chọn.';
$string['versionwarning'] = 'Phiên bản tệp kê khai cũ hơn 1.3, cảnh báo ở thẻ {$a->tag}';
$string['whatgrade_help'] = 'Nếu được phép thực hiện nhiều lần, cài đặt này sẽ chỉ định liệu lần thử hoàn thành cao nhất, trung bình (trung bình), đầu tiên hay cuối cùng được ghi vào sổ điểm. Tuỳ chọn lần thử hoàn thành cuối cùng không bao gồm các lần thử có trạng thái \'không thành công\'.

 Lưu ý về việc xử lý nhiều lần thử:

 * Tuỳ chọn bắt đầu một lần thử mới được cung cấp bởi hộp kiểm phía trên nút Enter trên trang cấu trúc nội dung, vì vậy hãy đảm bảo rằng bạn đang cấp quyền truy cập vào trang đó nếu bạn muốn cho phép nhiều lần thử.
* Một số gói SCORM rất thông minh về những lần thử mới, nhiều gói thì không. Điều này có nghĩa là nếu người học nhập lại lần thử hiện có, nếu nội dung SCORM không có logic bên trong để tránh ghi đè các lần thử trước đó thì chúng có thể bị ghi đè, ngay cả khi lần thử đó đã \'hoàn thành\' hoặc \'đạt\'.
* Cài đặt "Bắt buộc hoàn thành", "Bắt buộc thử mới" và "Khoá sau lần thử cuối cùng" cũng cung cấp khả năng quản lý tốt hơn cho nhiều lần thử.';
$string['youmustselectastatus'] = 'Bạn phải chọn một trạng thái để yêu cầu';
