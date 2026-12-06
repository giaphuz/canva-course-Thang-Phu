<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addcriterion'] = 'Thêm tiêu chí';
$string['addedtobackpack'] = 'Đã thêm huy hiệu vào ba lô';
$string['alignment'] = 'Căn chỉnh';
$string['allmethodbadges'] = 'Tất cả các huy hiệu được chọn đã giành được';
$string['allmethodcohort'] = 'Tư cách thành viên trong tất cả các nhóm đã chọn';
$string['anymethodcohort'] = 'Tư cách thành viên trong bất kỳ nhóm thuần tập nào đã chọn';
$string['awardedto'] = 'Được trao cho {$a}';
$string['backpackapiurl'] = 'URL API ba lô';
$string['backpackbadgessettings'] = 'Thay đổi cài đặt ba lô';
$string['backpackbadgessummary'] = 'Bạn có {$a->totalbadges} huy hiệu được hiển thị từ {$a->totalcollections} bộ sưu tập.';
$string['backpackconnected'] = 'Ba lô được kết nối';
$string['backpackconnection_connected'] = 'Ba lô của bạn';
$string['backpackconnectionconnect'] = 'Kết nối với ba lô';
$string['backpackconnectionnottested'] = 'Không thể kiểm tra kết nối cho ba lô này vì chỉ có ba lô Open Badges v2.0 mới hỗ trợ kết nối này.';
$string['backpackconnectionok'] = 'Kết nối ba lô được thiết lập thành công';
$string['backpackconnectionunexpectedmessage'] = 'Ba lô trả về lỗi: "{$a}".';
$string['backpackconnectionunexpectedresult'] = 'Đã xảy ra sự cố khi kết nối với ba lô của bạn. Nhà cung cấp ba lô của bạn đang gửi tin nhắn này: \'{$a}\'.';
$string['backpackdisconnected'] = 'Ba lô bị ngắt kết nối';
$string['backpackemail_required'] = 'Địa chỉ email không được để trống';
$string['backpackemailverifyemailbody'] = 'Xin chào {$a->userfirstname},

 Bạn gần như đã hoàn tất việc kết nối với ba lô đeo huy hiệu của mình trên \'{$a->sitename}\'.

 Để hoàn tất kết nối với ba lô của bạn, hãy xác minh địa chỉ email của bạn thông qua nút sau:

 {$a->buttonlink}

 Nếu nút này không hoạt động, bạn có thể sao chép và dán URL sau vào trình duyệt của mình:
{$a->link}


Nếu bạn không cố gắng kết nối với ba lô huy hiệu của mình, bạn có thể yên tâm bỏ qua email này.

 Để được trợ giúp thêm, vui lòng liên hệ với bộ phận hỗ trợ trang web của bạn,

 {$a->admin}';
$string['backpackemailverifyemailsubject'] = '{$a}: Xác minh email ba lô huy hiệu';
$string['backpackemailverifypending'] = 'Chúng tôi đã gửi email đến <strong>{$a}</strong>. Nhấp vào liên kết xác minh trong email để kích hoạt kết nối ba lô của bạn.';
$string['backpackemailverifysuccess'] = 'Bây giờ bạn đã kết nối với ba lô của mình.';
$string['backpackemailverifytokenmismatch'] = 'Mã thông báo trong liên kết bạn đã nhấp vào không khớp với mã thông báo được lưu trữ. Đảm bảo bạn đã nhấp vào liên kết trong email gần đây nhất mà bạn nhận được.';
$string['backpackexporterror'] = 'Không thể xuất huy hiệu sang ba lô';
$string['backpackexporterrorwithinfo'] = 'Không thể xuất huy hiệu "{$a->badgename}" sang ba lô. Lỗi: {$a->error}';
$string['backpackprovider'] = 'Nhà cung cấp ba lô';
$string['backpacksettings'] = 'Cài đặt ba lô';
$string['backpackweburl'] = 'URL ba lô';
$string['badgeimageinfo'] = 'Để có kết quả tốt nhất, hãy tải lên hình ảnh hình vuông có kích thước tối thiểu 300 x 300 pixel.';
$string['badgeissued'] = 'Huy hiệu đã được cấp';
$string['badgesnavigation'] = 'Điều hướng huy hiệu';
$string['badgetags'] = 'Thẻ huy hiệu';
$string['balignment'] = 'Căn chỉnh ({$a})';
$string['canvascredentialsprovider'] = 'Thông tin xác thực canvas';
$string['canvasregions'] = 'Vùng thông tin xác thực canvas';
$string['canvasregions_desc'] = 'Bạn có thể định cấu hình nội dung của vùng Thông tin xác thực Canvas. Mỗi dòng được phân tách bằng ký tự ống và bao gồm 1) tên khu vực, 2) URL ba lô và 3) URL API ba lô.';
$string['copy'] = 'Sao chép';
$string['course'] = 'Khoá học: {$a}';
$string['coursebadgetitle'] = '{$a} huy hiệu khoá học';
$string['criteria_descr_7'] = 'Phải giành được <strong>{$a}</strong> trong số các huy hiệu sau:';
$string['criteria_descr_8'] = 'Cần phải có tư cách thành viên trong <strong>{$a}</strong> của các nhóm sau:';
$string['criteria_descr_9'] = 'Phải hoàn thành <strong>{$a}</strong> trong số các năng lực sau:';
$string['criteria_descr_short7'] = 'Hoàn thành <strong>{$a}</strong> trong số: ';
$string['criteria_descr_short8'] = 'Nhóm thành viên trong <strong>{$a}</strong> của: ';
$string['criteria_descr_short9'] = 'Hoàn thành <strong>{$a}</strong> trong số: ';
$string['defaultissuerpassword'] = 'Mật khẩu cấp huy hiệu';
$string['defaultissuerpassword_help'] = 'Cần có một tài khoản trên trang web ba lô có địa chỉ email như được chỉ định trong cài đặt địa chỉ email của nhà phát hành huy hiệu trong cài đặt Quản trị trang web / Huy hiệu / Huy hiệu. Mật khẩu của tài khoản nên được nhập vào đây.';
$string['delexternalbackpack'] = 'Xoá ba lô trang web';
$string['delexternalbackpackconfirm'] = 'Xoá ba lô trang web \'{$a}\'?';
$string['descriptioninfo'] = 'Huy hiệu này đại diện cho điều gì?';
$string['error:cannotsendtobackpack'] = '<strong>Không thể thêm huy hiệu vào ba lô</strong><br />
Nhà cung cấp ba lô của bạn đang gửi tin nhắn này: \'{$a}\'.<br /><br />
Bạn có thể thử tải huy hiệu xuống và thêm huy hiệu đó vào ba lô theo cách thủ công hoặc thử lại sau.';
$string['error:nobadges'] = 'Hiện tại không có huy hiệu nào có quyền truy cập được thêm vào làm tiêu chí. Huy hiệu trang web chỉ có thể có các huy hiệu trang web khác làm tiêu chí. Huy hiệu khoá học có thể có các huy hiệu khoá học hoặc huy hiệu trang web khác làm tiêu chí.';
$string['error:nogroupslink'] = '<p>Chỉ các bộ sưu tập công khai được hiển thị. <a href="{$a}" target="_blank" rel="nofollow">Truy cập ba lô của bạn</a> để tạo một số bộ sưu tập công cộng.</p>';
$string['error:nogroupssummary'] = '<p>Không có bộ sưu tập huy hiệu công khai nào có sẵn trong ba lô của bạn. </p>';
$string['error:relatedbadgedoesntexist'] = 'Không có huy hiệu công khai nào có mã định danh này';
$string['eventbadgearchived'] = 'Đã lưu trữ huy hiệu';
$string['eventbadgelistingviewed'] = 'Đã xem danh sách huy hiệu';
$string['existsinbackpack'] = 'Huy hiệu đã tồn tại trong ba lô';
$string['expiredin'] = 'Đã hết hạn {$a}';
$string['expiresin'] = 'Hết hạn {$a}';
$string['externalbackpack_required'] = 'Nhà cung cấp ba lô không được để trống';
$string['hostedurl'] = 'URL bên ngoài';
$string['hostedurldescription'] = 'URL bên ngoài nơi huy hiệu được lưu trữ';
$string['imageauthoremail'] = 'Email của tác giả hình ảnh';
$string['imageauthoremail_help'] = 'Nếu được chỉ định, địa chỉ email của tác giả hình ảnh huy hiệu sẽ được hiển thị trên trang huy hiệu.';
$string['imageauthorname'] = 'Tên tác giả hình ảnh';
$string['imageauthorname_help'] = 'Nếu được chỉ định, tên của tác giả hình ảnh huy hiệu sẽ được hiển thị trên trang huy hiệu.';
$string['imageauthorurl'] = 'URL của tác giả hình ảnh';
$string['imageauthorurl_help'] = 'Nếu được chỉ định, một liên kết tới trang web của tác giả hình ảnh huy hiệu sẽ được hiển thị trên trang huy hiệu. URL phải có tiền tố http:// hoặc https://.';
$string['imagecaption'] = 'Chú thích hình ảnh';
$string['imagecaption_help'] = 'Nếu được chỉ định, chú thích hình ảnh sẽ được hiển thị trên trang huy hiệu.';
$string['includeauthdetails'] = 'Kết nối với tài khoản nhà cung cấp ba lô';
$string['includeauthdetails_desc'] = 'Nhập thông tin xác thực của nhà phát hành huy hiệu để kết nối với nhà cung cấp ba lô của bạn.';
$string['includeauthdetails_help'] = 'Gửi thông tin xác thực của tổ chức phát hành của bạn cùng với mỗi huy hiệu được xuất vào ba lô này.';
$string['includeauthdetailscanvas'] = 'Kết nối với tài khoản nhà phát hành Chứng chỉ Canvas';
$string['includeauthdetailscanvas_desc'] = 'Nhập chi tiết Thông tin xác thực Canvas để kết nối tài khoản nhà phát hành của bạn.';
$string['includeauthdetailscanvas_help'] = 'Huy hiệu được xuất sang Thông tin xác thực Canvas sẽ hiển thị tổ chức của bạn là nhà phát hành. Điều này cũng cho phép bạn theo dõi ai đã nhận được huy hiệu và quản lý các bản cập nhật.';
$string['includeauthdetailscanvas_subtitle'] = '(Yêu cầu gói trả phí Chứng chỉ Canvas)';
$string['issuedby'] = 'Phát hành bởi {$a}';
$string['issuedon'] = 'Đã phát hành {$a}';
$string['issueremail_help'] = 'Địa chỉ email liên hệ của tổ chức cấp chứng thực.';
$string['issuerurl_help'] = 'Trang web của tổ chức cấp chứng thực. URL phải có tiền tố http:// hoặc https://.';
$string['listbackpacks'] = 'Danh sách ba lô';
$string['loginbackpacktitle'] = '<strong>Đăng nhập vào ba lô của bạn</strong>';
$string['managebackpacks'] = 'Quản lý ba lô';
$string['moredetails'] = 'Thêm chi tiết';
$string['namewithimagelink'] = 'Tên kèm hình ảnh và link';
$string['namewithlink'] = 'Tên có liên kết';
$string['newbackpack'] = 'Thêm một chiếc ba lô mới';
$string['newbadgedeprecated'] = 'Bạn đã được chuyển hướng từ huy hiệu/newbadge.php. Xin lưu ý rằng Badges/newbadge.php sẽ bị xoá trong thời gian tới.
<br/>Cập nhật liên kết và dấu trang để sử dụng huy hiệu/edit.php của trang hiện tại.';
$string['nobackpacks'] = 'Không có ba lô nào có sẵn';
$string['nocompetencies'] = 'Không có năng lực nào được chọn';
$string['nomatchingawards'] = 'Chưa có người nhận phù hợp nào đã giành được huy hiệu này.';
$string['nomatchingbadges'] = 'Không có huy hiệu phù hợp nào có sẵn để người dùng kiếm được.';
$string['notealignment'] = 'Các kỹ năng hoặc tiêu chuẩn bên ngoài mà huy hiệu phù hợp có thể được chỉ định. Bất kỳ kỹ năng hoặc tiêu chuẩn bên ngoài nào đều được hiển thị trên trang huy hiệu.';
$string['noteendorsement'] = 'Sự chứng thực từ bên thứ ba có thể được sử dụng để tăng thêm giá trị cho huy hiệu. Ví dụ: huy hiệu do giáo viên cấp có thể được nhà trường xác nhận hoặc huy hiệu do cơ quan trao giải địa phương cấp có thể được cơ quan trao giải quốc gia xác nhận.';
$string['noterelated'] = 'Huy hiệu có kết nối có thể được đánh dấu là có liên quan. Ví dụ: các huy hiệu có cùng tiêu chí được hiển thị bằng các ngôn ngữ khác nhau có thể được đánh dấu là có liên quan. Mọi huy hiệu liên quan đều được hiển thị trên trang huy hiệu.';
$string['oauth2issuer'] = 'Dịch vụ OAuth 2';
$string['othernavigation'] = 'Điều hướng khác ...';
$string['otherprovider'] = 'Khác';
$string['password_required'] = 'Mật khẩu không được để trống';
$string['preferences'] = 'Tuỳ chọn huy hiệu';
$string['privacy:metadata:backpack'] = 'Kỷ lục về ba lô của người dùng';
$string['privacy:metadata:backpack:backpackuid'] = 'Mã định danh duy nhất của ba lô';
$string['privacy:metadata:backpack:email'] = 'Email liên quan đến ba lô';
$string['privacy:metadata:backpack:externalbackpackid'] = 'ID của ba lô';
$string['privacy:metadata:backpack:userid'] = 'ID của người dùng có ba lô';
$string['privacy:metadata:backpackoauth2'] = 'Thông tin OAuth 2 khi người dùng kết nối với ba lô bên ngoài';
$string['privacy:metadata:backpackoauth2:issuerid'] = 'ID dịch vụ OAuth 2';
$string['privacy:metadata:backpackoauth2:scope'] = 'Danh sách phạm vi kết nối ba lô';
$string['privacy:metadata:backpackoauth2:token'] = 'Mã thông báo kết nối ba lô';
$string['privacy:metadata:backpackoauth2:userid'] = 'ID của người dùng kết nối với ba lô';
$string['privacy:metadata:backpackoauth2:usermodified'] = 'ID của người dùng đã sửa đổi kết nối';
$string['privacy:metadata:criteriamet'] = 'Tập hợp các tiêu chí đã được đáp ứng';
$string['privacy:metadata:criteriamet:datemet'] = 'Ngày đáp ứng các tiêu chí';
$string['privacy:metadata:external:backpacks'] = 'Thông tin được chia sẻ khi người dùng gửi huy hiệu của họ tới ba lô bên ngoài';
$string['privacy:metadata:external:backpacks:url'] = 'URL Moodle nơi có thể xem thông tin huy hiệu đã cấp';
$string['provider'] = 'nhà cung cấp';
$string['recipient'] = 'Người nhận huy hiệu';
$string['region'] = 'Vùng';
$string['requiredcompetency'] = 'Ít nhất một năng lực phải được thêm vào tiêu chí năng lực.';
$string['sitebackpackdeleted'] = 'Ba lô trang web đã bị xoá.';
$string['sitebackpacknotdeleted'] = 'Không thể xoá ba lô này vì hiện tại nó là mặc định của trang web.';
$string['sitebackpackwarning'] = 'Không thể kết nối với ba lô. <br/><br/>Kiểm tra xem cài đặt quản trị viên "Địa chỉ email của nhà phát hành huy hiệu" có phải là email hợp lệ cho một tài khoản trên trang web ba lô hay không. <br/><br/>Kiểm tra xem "Mật khẩu cấp huy hiệu" trên <a href="{$a->url}">trang cài đặt ba lô của trang web</a>, có phải là mật khẩu chính xác cho tài khoản trên trang web ba lô hay không. <br/><br/>Ba lô được trả về: "{$a->warning}"';
$string['sitebadgetitle'] = '{$a} huy hiệu trang web';
$string['tagarea_badge'] = 'Huy hiệu';
$string['tags'] = 'Thẻ';
$string['targetcode_help'] = 'Mã định danh chuỗi duy nhất để tham chiếu kỹ năng hoặc tiêu chuẩn bên ngoài trong khuôn khổ của nó.';
$string['targetframework'] = 'Khung';
$string['targetframework_help'] = 'Tên của kỹ năng bên ngoài hoặc khung tiêu chuẩn.';
$string['targetname_help'] = 'Kỹ năng hoặc tiêu chuẩn bên ngoài mà huy hiệu phù hợp.';
$string['targeturl_help'] = 'Liên kết tới trang mô tả kỹ năng hoặc tiêu chuẩn bên ngoài. URL phải có tiền tố http:// hoặc https://.';
$string['testbackpack'] = 'Ba lô thử nghiệm \'{$a}\'';
$string['userbadges'] = 'Huy hiệu người dùng';
$string['verifyemail'] = 'Xác minh email';
$string['wrongrole'] = 'Vai trò bạn muốn sử dụng không được chỉ định cho bạn.';
