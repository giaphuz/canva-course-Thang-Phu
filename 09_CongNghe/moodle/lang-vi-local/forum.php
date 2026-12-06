<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['actionsforgraderinterface'] = 'Các hành động dành cho giao diện của trình chấm điểm';
$string['actionsforpost'] = 'Hành động cho bài đăng';
$string['addreply'] = 'Thêm câu trả lời';
$string['announcementsettings'] = 'Cài đặt diễn đàn thông báo mặc định';
$string['announcementsettings_help'] = 'Các cài đặt này xác định giá trị mặc định cho tất cả các diễn đàn thông báo.';
$string['blockafter'] = 'Ngưỡng chặn bài đăng';
$string['browsediscussions'] = 'Duyệt thảo luận';
$string['cachedef_forum_count_discussions'] = 'Số lượng thảo luận trên diễn đàn';
$string['cannotaddteacherforumto'] = 'Không thể thêm phiên bản diễn đàn giáo viên đã chuyển đổi vào phần 0 trong khoá học';
$string['cannotcreateinstanceforteacher'] = 'Không thể tạo phiên bản mô-đun khoá học mới cho diễn đàn giáo viên';
$string['cannotfindorcreateforum'] = 'Không thể tìm hoặc tạo diễn đàn thông báo chính cho trang web';
$string['cannotfindparentpost'] = 'Không thể tìm thấy cha mẹ hàng đầu của bài đăng {$a}';
$string['cannotpurgecachedrss'] = 'Không thể lọc các nguồn cấp RSS được lưu trong bộ nhớ đệm cho (các) diễn đàn nguồn và/hoặc đích - hãy kiểm tra quyền truy cập diễn đàn tệp của bạn';
$string['cannotuseseperategroupsandsingletopic'] = 'Không thể sử dụng các nhóm riêng biệt chỉ bằng một cuộc thảo luận đơn giản.';
$string['cannotusesingletopicandseperategroups'] = 'Không thể sử dụng một cuộc thảo luận đơn giản với các nhóm riêng biệt.';
$string['charactercount'] = 'Số ký tự';
$string['cleanreadtime'] = 'Đánh dấu bài viết cũ là giờ đọc';
$string['completionpostsinforums'] = 'Đăng bài trên diễn đàn';
$string['configdigestmailtime'] = 'Những người chọn gửi email cho họ ở dạng thông báo sẽ được gửi email thông báo hàng ngày. Cài đặt này kiểm soát thời gian trong ngày mà thư hàng ngày sẽ được gửi (cron tiếp theo chạy sau giờ này sẽ gửi nó).';
$string['configoldpostdays'] = 'Số ngày cũ bất kỳ bài viết nào được coi là đã đọc.';
$string['configrssarticlesdefault'] = 'Nếu nguồn cấp dữ liệu RSS được bật, hãy đặt số lượng bài viết mặc định (thảo luận hoặc bài đăng).';
$string['configrsstypedefault'] = 'Nếu nguồn cấp RSS được bật, hãy đặt loại hoạt động mặc định.';
$string['crontask'] = 'Gửi thư và công việc bảo trì diễn đàn';
$string['cutoffdate'] = 'Ngày kết thúc';
$string['cutoffdatereached'] = 'Đã đến ngày hết hạn đăng bài lên diễn đàn này nên bạn không thể đăng bài lên diễn đàn được nữa.';
$string['cutoffdatevalidation'] = 'Ngày hết hạn không thể sớm hơn ngày đến hạn.';
$string['digestmailpost'] = 'Thay đổi tuỳ chọn thông báo diễn đàn của bạn';
$string['digestmailpostlink'] = 'Thay đổi tuỳ chọn thông báo diễn đàn của bạn: {$a}';
$string['digesttype'] = 'Loại thông báo';
$string['discussionsstartedincourse'] = 'Các cuộc thảo luận đã bắt đầu vào {$a}';
$string['duedate_help'] = 'Đây là thời điểm đăng bài trên diễn đàn. Mặc dù ngày này được hiển thị trong lịch là ngày hết hạn của diễn đàn nhưng việc đăng bài vẫn được phép sau ngày này. Đặt ngày giới hạn diễn đàn để ngăn việc đăng bài lên diễn đàn sau một ngày nhất định.';
$string['editdiscussion'] = 'Chỉnh sửa thảo luận';
$string['editdiscussiontopic'] = 'Chỉnh sửa chủ đề thảo luận';
$string['emaildigestoffshort'] = 'Không có thông báo';
$string['emaildigestsubjectsshort'] = 'Chỉ đối tượng';
$string['emaildigesttype'] = 'Tuỳ chọn thông báo email';
$string['emaildigesttype_help'] = 'Loại thông báo mà bạn sẽ nhận được cho mỗi diễn đàn.

 * Mặc định - làm theo cài đặt thông báo có trong hồ sơ người dùng của bạn. Nếu bạn cập nhật hồ sơ của mình thì thay đổi đó cũng sẽ được phản ánh ở đây;
* Không có thông báo - bạn sẽ nhận được một e-mail cho mỗi bài đăng trên diễn đàn;
* Thông báo - bài đăng hoàn chỉnh - bạn sẽ nhận được một e-mail thông báo mỗi ngày chứa nội dung đầy đủ của mỗi bài đăng trên diễn đàn;
* Thông báo - chỉ chủ đề - bạn sẽ nhận được một e-mail thông báo mỗi ngày chỉ chứa chủ đề của mỗi bài đăng trên diễn đàn.
';
$string['errordiscussionnotfound'] = 'Không tìm thấy cuộc thảo luận';
$string['erroremptymessage'] = 'Tin nhắn bài viết không được để trống';
$string['erroremptysubject'] = 'Chủ đề bài viết không được để trống.';
$string['errorforumnotfound'] = 'Không tìm thấy diễn đàn chứa cuộc thảo luận này';
$string['eventdiscussionlockupdated'] = 'Đã cập nhật khoá thảo luận';
$string['eventforumsubscriptionupdated'] = 'Đã cập nhật chế độ đăng ký';
$string['exportattachmentname'] = 'Xuất tệp đính kèm {$a} sang danh mục đầu tư';
$string['exportdiscussion'] = 'Xuất toàn bộ cuộc thảo luận sang danh mục đầu tư';
$string['exporthumandates_help'] = 'Liệu ngày nên được xuất ở định dạng mà con người có thể đọc được hay dưới dạng dấu thời gian (chuỗi số).';
$string['exportstriphtml_help'] = 'Liệu các thẻ HTML như p và br có nên bị xoá khỏi thông báo bài đăng trên diễn đàn hay không.';
$string['forcedreadtracking'] = 'Cho phép theo dõi đọc bắt buộc';
$string['forcedreadtracking_desc'] = 'Cho phép đặt diễn đàn ở chế độ theo dõi đọc bắt buộc. Sẽ làm giảm hiệu suất của một số người dùng, đặc biệt là trong các khoá học có nhiều diễn đàn và bài đăng. Khi tắt, mọi diễn đàn trước đây được đặt thành Bắt buộc đều được coi là tuỳ chọn.';
$string['forum:canmailnow'] = 'Có thể đăng lên diễn đàn Q và A mà không bị trễ thời gian chỉnh sửa';
$string['forum:canoverridecutoff'] = 'Đăng lên diễn đàn sau ngày hết hạn';
$string['forum:deleteownpost'] = 'Xoá bài viết của chính mình (trong thời hạn)';
$string['forum:exportownpost'] = 'Xuất bài viết riêng';
$string['forum:postwithoutthrottling'] = 'Miễn ngưỡng đăng bài';
$string['forum:viewallratings'] = 'Xem tất cả xếp hạng thô được đưa ra bởi các cá nhân';
$string['forumblockingalmosttoomanyposts'] = 'Bạn đang tiến đến ngưỡng đăng bài. Bạn đã đăng {$a->numposts} lần trong {$a->blockperiod} gần đây nhất và giới hạn là {$a->blockafter} bài đăng.';
$string['forumgradingpanel'] = 'Bảng xếp hạng diễn đàn';
$string['forumsubjecthidden'] = 'Chủ đề (ẩn)';
$string['gotoalldiscussions'] = 'Đi đến tất cả các cuộc thảo luận';
$string['gradeforrating'] = 'Điểm đánh giá: {$a->str_long_grade}';
$string['gradeforratinghidden'] = 'Điểm xếp hạng bị ẩn';
$string['hidegraderpanel'] = 'Ẩn bảng chấm điểm';
$string['indicator:cognitivedepth'] = 'Diễn đàn nhận thức';
$string['indicator:cognitivedepth_help'] = 'Chỉ số này dựa trên chiều sâu nhận thức mà học sinh đạt được trong hoạt động Diễn đàn.';
$string['indicator:cognitivedepthdef'] = 'Diễn đàn nhận thức';
$string['indicator:cognitivedepthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác nhận thức do các hoạt động của Diễn đàn mang lại trong khoảng thời gian phân tích này (Cấp độ = Không xem, Xem, Gửi, Xem phản hồi, Nhận xét về phản hồi, Gửi lại sau khi xem phản hồi)';
$string['indicator:socialbreadth'] = 'Diễn đàn xã hội';
$string['indicator:socialbreadth_help'] = 'Chỉ số này dựa trên phạm vi xã hội mà sinh viên đạt được trong hoạt động Diễn đàn.';
$string['indicator:socialbreadthdef'] = 'Diễn đàn xã hội';
$string['indicator:socialbreadthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác xã hội do các hoạt động của Diễn đàn mang lại trong khoảng thời gian phân tích này (Cấp độ = Không tham gia, Người tham gia một mình, Người tham gia với người khác)';
$string['introblog'] = 'Các bài đăng trong diễn đàn này được sao chép tự động vào đây từ blog của người dùng trong khoá học này vì các mục blog đó không còn tồn tại nữa';
$string['invaliddigestsetting'] = 'Cài đặt thông báo thư không hợp lệ đã được cung cấp';
$string['invalidparentpostid'] = 'ID bài đăng gốc không chính xác';
$string['markasreadonnotification_help'] = 'Khi bạn được thông báo về một bài đăng trên diễn đàn, bạn có thể chọn xem có nên đánh dấu bài đăng là đã đọc nhằm mục đích theo dõi diễn đàn hay không.';
$string['messageinboundthresholdhit'] = 'Không thể gửi câu trả lời của bạn. Bạn đã vượt quá ngưỡng đăng bài được đặt cho diễn đàn này.';
$string['messageprovider:digests'] = 'Thông báo diễn đàn đã đăng ký';
$string['missingsearchterms'] = 'Các thuật ngữ tìm kiếm sau đây chỉ xuất hiện trong phần đánh dấu HTML của thông báo này:';
$string['modenestedv2'] = 'Hiển thị câu trả lời ở dạng lồng nhau thử nghiệm';
$string['modulename_help'] = '#### Các tính năng chính
* Bao gồm văn bản, hình ảnh hoặc tệp trong bài đăng trên diễn đàn
* Cho phép người tham gia đăng ký diễn đàn để họ nhận được thông báo về bài đăng mới
* Chấm điểm mức độ tham gia chung của học sinh trên diễn đàn hoặc chấm điểm từng bài đăng riêng lẻ

 #### Cách sử dụng
* Chạy bảng câu hỏi và trả lời nơi học sinh hỏi và trả lời câu hỏi của nhau
* Tổ chức các cuộc thảo luận liên quan đến bài đọc trong khoá học
* Tạo không gian xã hội nơi học sinh làm quen với nhau
* Tiếp tục tranh luận trong lớp sau buổi học trực tiếp';
$string['modulename_summary'] = 'Tạo các cuộc thảo luận trực tuyến nơi người tham gia có thể đăng và trả lời.';
$string['namenews_help'] = 'Diễn đàn thông báo khoá học là một diễn đàn đặc biệt để thông báo và được tạo tự động khi khoá học được tạo. Một khoá học chỉ có thể có một diễn đàn thông báo. Chỉ giáo viên và quản trị viên mới có thể đăng thông báo. Khối "Thông báo mới nhất" sẽ hiển thị các thông báo gần đây.';
$string['nextdiscussion'] = 'Cuộc thảo luận tiếp theo';
$string['noguestpost:title'] = 'Đăng nhập để tiếp tục';
$string['nonextdiscussion'] = 'Không có cuộc thảo luận tiếp theo';
$string['noprevdiscussion'] = 'Không có cuộc thảo luận trước đó';
$string['page-mod-forum-discuss'] = 'Trang chủ đề thảo luận mô-đun diễn đàn';
$string['page-mod-forum-view'] = 'Trang chính mô-đun diễn đàn';
$string['page-mod-forum-x'] = 'Bất kỳ trang mô-đun diễn đàn nào';
$string['permalink'] = 'Liên kết cố định';
$string['permanentlinktoparentpost'] = 'Liên kết cố định tới phụ huynh của bài viết này';
$string['permanentlinktopost'] = 'Liên kết cố định tới bài viết này';
$string['post'] = 'bài đăng';
$string['postmailreply'] = 'Để trả lời hãy nhấp vào liên kết này: {$a}';
$string['postsmadeincourse'] = 'Bài đăng được thực hiện trong {$a}';
$string['prevdiscussion'] = 'Cuộc thảo luận trước đó';
$string['privacy:digesttypenone'] = 'Chúng tôi không giữ bất kỳ dữ liệu nào liên quan đến loại thông báo diễn đàn ưa thích cho diễn đàn này.';
$string['privacy:digesttypepreference'] = 'Bạn đã chọn nhận loại thông báo diễn đàn sau: "{$a->type}".';
$string['privacy:discussionsubscriptionpreference'] = 'Bạn đã chọn tuỳ chọn đăng ký thảo luận sau cho diễn đàn này: "{$a->preference}"';
$string['privacy:metadata:core_rating'] = 'Diễn đàn sử dụng hệ thống con xếp hạng để hỗ trợ việc xếp hạng bài viết.';
$string['privacy:metadata:core_tag'] = 'Diễn đàn sử dụng hệ thống con thẻ để hỗ trợ gắn thẻ bài viết.';
$string['privacy:metadata:forum_digests'] = 'Thông tin về các tuỳ chọn thông báo cho mỗi diễn đàn.';
$string['privacy:metadata:forum_digests:maildigest'] = 'Ưu tiên tiêu hoá.';
$string['privacy:metadata:forum_digests:userid'] = 'ID của người dùng với tuỳ chọn thông báo.';
$string['privacy:metadata:forum_discussion_subs'] = 'Thông tin về việc đăng ký tham gia các cuộc thảo luận trên diễn đàn cá nhân';
$string['privacy:metadata:forum_discussions'] = 'Thông tin về các cuộc thảo luận diễn đàn cá nhân mà người dùng đã tạo';
$string['privacy:metadata:forum_grades'] = 'Dữ liệu xếp hạng cho diễn đàn';
$string['privacy:metadata:forum_posts'] = 'Thông tin về các tuỳ chọn thông báo cho mỗi diễn đàn.';
$string['privacy:metadata:forum_posts:parent'] = 'Bài đăng của phụ huynh đã được trả lời.';
$string['privacy:metadata:forum_posts:subject'] = 'Chủ đề của bài viết diễn đàn.';
$string['privacy:metadata:forum_queue'] = 'Nhật ký tạm thời của các bài viết sẽ được gửi dưới dạng thông báo';
$string['privacy:metadata:forum_track_prefs:userid'] = 'ID của người dùng mà tuỳ chọn theo dõi diễn đàn này liên quan đến.';
$string['privacy:metadata:preference:autosubscribe'] = 'Có đăng ký tham gia các cuộc thảo luận khi trả lời các bài đăng trong đó hay không.';
$string['privacy:metadata:preference:forum_discussionlistsortorder'] = 'Thứ tự sắp xếp ưu tiên của danh sách thảo luận';
$string['privacy:metadata:preference:maildigest'] = 'Tuỳ chọn thông báo thư trên toàn trang web';
$string['privacy:metadata:preference:markasreadonnotification'] = 'Có đánh dấu các bài đăng trên diễn đàn là đã đọc khi nhận chúng dưới dạng tin nhắn hay không.';
$string['privacy:metadata:preference:trackforums'] = 'Có bật theo dõi đọc hay không.';
$string['prunediscussion'] = 'Chia nhỏ cuộc thảo luận';
$string['replypostdiscussion'] = 'Trả lời thảo luận';
$string['resetdigests'] = 'Tất cả các tuỳ chọn thông báo diễn đàn cho mỗi người dùng';
$string['resettrackprefs'] = 'Tất cả các tuỳ chọn theo dõi diễn đàn';
$string['rssarticles'] = 'Số lượng bài viết RSS gần đây';
$string['rssarticles_help'] = 'Cài đặt này chỉ định số lượng bài viết (thảo luận hoặc bài đăng) để đưa vào nguồn cấp dữ liệu RSS. Từ 5 đến 20 thường được chấp nhận.';
$string['rsstype'] = 'Nguồn cấp dữ liệu RSS cho hoạt động này';
$string['rsstype_help'] = 'Để bật nguồn cấp dữ liệu RSS cho hoạt động này, hãy chọn các cuộc thảo luận hoặc bài đăng để đưa vào nguồn cấp dữ liệu.';
$string['rsstypedefault'] = 'Loại nguồn cấp dữ liệu RSS';
$string['sendstudentnotificationsdefault_help'] = 'Đặt giá trị mặc định cho hộp kiểm "Thông báo cho học viên" trên biểu mẫu chấm điểm.';
$string['showgraderpanel'] = 'Hiển thị bảng chấm điểm';
$string['showimmediately'] = 'Hiển thị câu trả lời ngay sau khi đăng';
$string['showimmediately_help'] = 'Hiển thị câu trả lời từ những người tham gia khác mà không bị trễ thời gian chỉnh sửa ({$a} phút). Người tham gia vẫn có thể thay đổi bài đăng của họ trong thời gian này.';
$string['smallmessagedigest'] = 'Thông báo diễn đàn chứa {$a} tin nhắn';
$string['subplugintype_forumreport'] = 'Báo cáo diễn đàn';
$string['subplugintype_forumreport_plural'] = 'Báo cáo diễn đàn';
$string['subscribedtoforum'] = 'Đã đăng ký {$a}';
$string['subscribetoforum'] = 'Đăng ký diễn đàn {$a}';
$string['subscriptionmodeconfirm'] = 'Bạn có chắc chắn muốn thay đổi chế độ đăng ký thành {$a} không?';
$string['togglesettingsdrawer'] = 'Chuyển đổi ngăn cài đặt';
$string['trackedforforum'] = 'Đang theo dõi cho {$a}';
$string['trackforforum'] = 'Theo dõi bài viết mới cho diễn đàn {$a}';
$string['trackingtype_help'] = 'Tính năng theo dõi lượt đọc cho phép người tham gia kiểm tra những bài đăng nào họ chưa xem bằng cách đánh dấu bất kỳ bài đăng mới nào.

 Nếu được đặt thành tuỳ chọn, người tham gia có thể chọn bật hoặc tắt tính năng theo dõi cho diễn đàn. (Người dùng cũng phải bật theo dõi diễn đàn trong tuỳ chọn diễn đàn của họ.)

 Nếu quản trị viên trang web bật \'Cho phép theo dõi đọc bắt buộc\' thì sẽ có một tuỳ chọn khác - bắt buộc. Điều này có nghĩa là tính năng theo dõi luôn được bật, bất kể tuỳ chọn diễn đàn của người dùng như thế nào.';
$string['unsubscribeallempty'] = 'Bạn chưa đăng ký vào bất kỳ diễn đàn nào. Để tắt tất cả thông báo từ máy chủ này, hãy đi tới Nhắn tin trong Cài đặt hồ sơ của tôi.';
$string['unsubscribedfromforum'] = 'Đã huỷ đăng ký từ {$a}';
$string['unsubscribefromforum'] = 'Huỷ đăng ký khỏi diễn đàn {$a}';
$string['untrackedforforum'] = 'Đang theo dõi cho {$a}';
$string['untrackforforum'] = 'Không theo dõi bài viết mới của diễn đàn {$a}';
$string['useexperimentalui'] = 'Sử dụng chế độ xem thảo luận lồng nhau thử nghiệm';
$string['usermarksread'] = 'Đánh dấu đọc tin nhắn thủ công';
$string['viewparentpost'] = 'Xem bài đăng của phụ huynh';
$string['warnafter'] = 'Ngưỡng đăng cảnh báo';
$string['wordcount'] = 'Đếm từ';
