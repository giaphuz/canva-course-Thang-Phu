<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['actionrules'] = 'Quy tắc hành động';
$string['actionrules_help'] = 'Quy tắc hành động cho phép tạo điều kiện xác định thời điểm và số điểm cho học sinh.

 Đối với mỗi hành động, các điều kiện được đánh giá theo thứ tự xuất hiện trên màn hình. Ngay khi một điều kiện được thoả mãn, điểm của nó sẽ được tính và các điều kiện khác sẽ không được đánh giá trong cùng một hành động.

 Giới hạn có thể được đặt theo các điều kiện riêng lẻ. Khi một điều kiện đã đạt đến giới hạn thì sẽ không có điểm nào được tính và toàn bộ hành động sẽ bị bỏ qua.

 [Tìm hiểu thêm](https://docs.levelup.plus/xp/docs/action-rules?ref=blockxp_help)';
$string['actionrulesintro'] = 'Thuộc tính điểm cho học sinh đối với các hành động mà họ thực hiện.';
$string['actions'] = 'hành động';
$string['activityname'] = 'Tên hoạt động';
$string['activityname_help'] = 'Văn bản mà tên hoạt động phải chứa hoặc bằng. Đây không phải là trường hợp nhạy cảm.';
$string['activityoresourceis'] = 'Hoạt động hoặc tài nguyên là {$a}';
$string['addacondition'] = 'Thêm một điều kiện';
$string['addaction'] = 'Thêm hành động';
$string['addanaction'] = 'Thêm một hành động';
$string['addarule'] = 'Thêm quy tắc';
$string['addclient'] = 'Thêm khách hàng';
$string['addcondition'] = 'Thêm điều kiện';
$string['addcourses'] = 'Thêm khoá học';
$string['addinstructions'] = 'Thêm thông tin khác';
$string['additionalresources'] = 'Tài nguyên bổ sung';
$string['addlevel'] = 'Thêm cấp độ';
$string['addondeactivated'] = 'XP+ bị vô hiệu hoá';
$string['addondeactivatedinfo'] = 'Các plugin XP không tương thích với nhau, dẫn đến XP+ bị vô hiệu hoá. Dự kiến ​​sẽ có phiên bản {$a->localxpversion} của Tăng cấp XP+ (local_xp).';
$string['addoninstallationerror'] = 'Chúng tôi đang phát hiện sự cố với tiện ích bổ sung (local_xp), có vẻ như tiện ích bổ sung này không được cài đặt đúng cách. Quản trị viên nên hoàn tất cài đặt của nó.';
$string['addonnotactivated'] = 'Tiện ích bổ sung không được kích hoạt.';
$string['addrulesformhelp'] = 'Cột cuối cùng xác định số điểm kinh nghiệm đạt được khi đáp ứng các tiêu chí.';
$string['adminaisettings'] = 'cài đặt AI';
$string['adminaisettings_desc'] = 'Định cấu hình cách các ứng dụng và trợ lý AI kết nối với Level Up XP thông qua MCP. [Đọc tài liệu](https://docs.levelup.plus/xp/docs/ai-mcp)';
$string['admindefaultactionrulesintro'] = 'Các quy tắc hành động sau đây sẽ được sử dụng làm mặc định.';
$string['admindefaultrulesintro'] = 'Các quy tắc sau sẽ được sử dụng làm mặc định cho các khoá học mà khối được thêm vào.';
$string['admindefaultsettingsintro'] = 'Các cài đặt bên dưới sẽ được sử dụng làm mặc định khi khối mới được thêm vào khoá học. Một số cài đặt có thể bị khoá, trong trường hợp đó giá trị của chúng được thực thi nghiêm ngặt trong tất cả các phiên bản của plugin.';
$string['admindefaultvisualsintro'] = 'Phần sau đây sẽ được sử dụng làm mặc định khi khối mới được thêm vào khoá học.';
$string['adminnoticeaddondeactivatedmessage'] = 'Tăng cấp XP+ đã bị vô hiệu hoá!

 Bạn nhận được thông báo này như một lời cảnh báo vì Level Up XP+ đã bị vô hiệu hoá để ngăn chặn các sự cố tiềm ẩn. Hai plugin Tăng cấp XP (block_xp) và Tăng cấp XP+ (local_xp) hiện không tương thích với nhau. Sự cố này xảy ra khi XP đã được nâng cấp lên phiên bản chính mới trong khi XP+ vẫn lỗi thời.

 Sự không khớp này có thể dẫn đến mất chức năng, lỗi và các hậu quả không mong muốn khác. Để giải quyết vấn đề này, bạn phải nâng cấp Level Up XP+.

 - Phiên bản Tăng cấp XP (block_xp): {$a->blockxpversion}
- Phiên bản Tăng cấp XP+ (local_xp): {$a->localxpversion}
- Phiên bản dự kiến Tăng cấp XP+: {$a->localxpversionexpected}

 Tài nguyên bổ sung:

 - [Tài liệu nâng cấp](https://docs.levelup.plus/xp/docs/upgrade)
- [Tài liệu đã vô hiệu hoá XP+](https://docs.levelup.plus/xp/docs/addon-deactivated)
- [Tài liệu tương thích](https://docs.levelup.plus/xp/docs/requirements-compatibility)';
$string['adminnoticeaddondeactivatedsubject'] = 'Plugin XP+ đã bị vô hiệu hoá!';
$string['adminnoticefooter'] = 'Thông báo này đã được gửi đến tất cả các quản trị viên. Để tắt tất cả thông báo của quản trị viên, vui lòng truy cập cài đặt quản trị viên của Level Up XP.';
$string['adminnoticeoutofsyncmessage'] = 'Thông báo về sự không tương thích giữa Tăng cấp XP và Tăng cấp XP+!

 Bạn nhận được thông báo này như một lời cảnh báo vì hai plugin Tăng cấp XP (block_xp) và Tăng cấp XP+ (local_xp) hiện "không đồng bộ" và không tương thích với nhau. Sự cố này xảy ra khi XP đã được nâng cấp lên phiên bản chính mới trong khi XP+ vẫn lỗi thời.

 Sự không khớp này có thể dẫn đến mất chức năng, lỗi và các hậu quả không mong muốn khác. Để giải quyết vấn đề này, bạn phải nâng cấp Level Up XP+.

 **Quan trọng!** Trong tương lai, nếu các plugin này không đồng bộ, Level Up XP+ sẽ tự động tắt. Để ngăn điều này xảy ra, hãy đảm bảo bạn không nâng cấp Level Up XP lên phiên bản chính mới mà không nâng cấp Level Up XP+.

 - Phiên bản Tăng cấp XP (block_xp): {$a->blockxpversion}
- Phiên bản Tăng cấp XP+ (local_xp): {$a->localxpversion}
- Phiên bản dự kiến Tăng cấp XP+: {$a->localxpversionexpected}

 Tài nguyên bổ sung:

 - [Tài liệu nâng cấp](https://docs.levelup.plus/xp/docs/upgrade)
- [Tài liệu về khả năng tương thích](https://docs.levelup.plus/xp/docs/requirements-compatibility)';
$string['adminnoticeoutofsyncsubject'] = 'Thông báo về tính không tương thích của các plugin XP!';
$string['adminnotices'] = 'Thông báo của quản trị viên';
$string['adminnotices_desc'] = 'Khi được bật, quản trị viên trang web đôi khi có thể nhận được thông báo quan trọng về tính tương thích, bảo mật và tính khả dụng của các phiên bản mới hơn của Level Up XP và XP+.';
$string['adminnoticeupdatesmessage'] = 'Hiện có các bản cập nhật Tăng cấp XP sau đây:

 {$a}

 Tài nguyên bổ sung:

 - [Tài liệu nâng cấp](https://docs.levelup.plus/xp/docs/upgrade)';
$string['adminnoticeupdatessubject'] = 'Đã có bản cập nhật Tăng cấp XP';
$string['adminscanearnxp'] = 'Quản trị viên có thể kiếm được điểm';
$string['adminscanearnxp_desc'] = 'Theo mặc định, quản trị viên không được đưa vào nhóm người dùng có thể kiếm điểm. Điều này là do quản trị viên luôn có quyền _block/xp:earnxp_, cho phép họ liên tục thu thập điểm ở mọi nơi. Bạn có thể sử dụng cài đặt này để cho phép quản trị viên cũng kiếm được điểm.';
$string['ai'] = 'trí tuệ nhân tạo';
$string['aiaccessrevoked'] = 'Mọi quyền truy cập AI hiện có đều bị thu hồi.';
$string['aiactiveaccess'] = 'Tài khoản của bạn có quyền truy cập AI đang hoạt động. Quyền truy cập này có thể vẫn còn trong Moodle sau khi bạn ngắt kết nối trợ lý AI.';
$string['aichatgptinstructions'] = '1. Trong ChatGPT, mở Tuỳ chỉnh, sau đó mở Plugin.
2. Chọn Tạo ứng dụng MCP.
3. Đặt tên cho ứng dụng là “Tăng cấp XP” và nhập URL máy chủ MCP này trong Kết nối:

 `{$a->mcpurl}`

 4. Chọn Tạo, sau đó đăng nhập vào Moodle và cấp phép kết nối.
5. Kích hoạt plugin Tăng cấp XP trong các cuộc trò chuyện mà bạn muốn ChatGPT sử dụng.

 Để biết thêm thông tin, hãy đọc [tài liệu](https://docs.levelup.plus/xp/docs/ai-mcp/connect) của chúng tôi.';
$string['aiclaudeinstructions'] = '1. Trong Claude, mở Tuỳ chỉnh, sau đó mở Trình kết nối.
2. Chọn Thêm trình kết nối tuỳ chỉnh. Nếu không có sẵn, hãy yêu cầu quản trị viên không gian làm việc Claude của bạn thêm nó.
3. Đặt tên cho trình kết nối là “Tăng cấp XP” và nhập URL máy chủ MCP từ xa này:

 `{$a->mcpurl}`

 4. Thêm trình kết nối, sau đó đăng nhập vào Moodle và cấp phép kết nối.
5. Kích hoạt trình kết nối Tăng cấp XP trong các cuộc trò chuyện mà bạn muốn Claude sử dụng.

 Để biết thêm thông tin, hãy đọc [tài liệu](https://docs.levelup.plus/xp/docs/ai-mcp/connect) của chúng tôi.';
$string['aiconnect'] = 'Kết nối trợ lý AI';
$string['aiconnectintro'] = 'Dưới đây là các tuỳ chọn kết nối được quản trị viên của bạn cung cấp.';
$string['aicurrentaccess'] = 'Quyền truy cập AI hiện tại';
$string['aicustomassistant'] = 'Hướng dẫn trợ lý tuỳ chỉnh';
$string['ainoactiveaccess'] = 'Tài khoản của bạn hiện không có quyền truy cập AI đang hoạt động.';
$string['ainoproviders'] = 'Không có tuỳ chọn kết nối AI nào được cấu hình. Hãy liên hệ với quản trị viên của bạn để được hướng dẫn.';
$string['aipageintro'] = 'Kết nối trợ lý AI để đặt câu hỏi về Level Up XP, khám phá cách cấu hình khoá học của bạn, hiểu tiến độ của người học và nhận những ý tưởng thiết thực để cải thiện hoạt động chơi game của bạn.';
$string['aipagetitle'] = 'Sử dụng AI với Level Up XP';
$string['aipagetitle_help'] = 'Sau khi được kết nối, trợ lý AI có thể sử dụng các công cụ Tăng cấp XP do quản trị viên của bạn cung cấp.

 Bạn có thể yêu cầu nó giải thích cách người học kiếm được điểm và tiến bộ qua các cấp độ, tóm tắt khoá học có liên quan và thông tin về người học, giúp bạn hiểu thiết lập hiện tại của mình và đề xuất cải tiến dựa trên mục tiêu của bạn.

 Thông tin có sẵn cho trợ lý tuỳ thuộc vào quyền Moodle của bạn và các công cụ được bật trên trang web của bạn.

 [Tìm hiểu thêm](https://docs.levelup.plus/xp/docs/ai-mcp?ref=blockxp_help)';
$string['aipermissions'] = 'Quyền AI';
$string['aipermissionsintro'] = 'Quản trị viên của bạn đặt các quyền này cho trợ lý AI. Quyền Moodle của bạn cũng được áp dụng.';
$string['airevokeallaccess'] = 'Thu hồi tất cả quyền truy cập AI';
$string['airevokeallaccessconfirm'] = 'Bạn có muốn thu hồi tất cả quyền truy cập AI không? Tất cả trợ lý AI có quyền truy cập vào tài khoản của bạn sẽ mất quyền truy cập.';
$string['aistartingprompt'] = 'Lời nhắc bắt đầu';
$string['aistartingpromptcourse'] = 'Tên khoá học của tôi là "{$a}".';
$string['aistartingpromptintro'] = 'Sử dụng lời nhắc sau để tìm hiểu những gì trợ lý AI có thể làm và cách trợ lý có thể trợ giúp.';
$string['aistartingpromptoverall'] = 'Tôi đang làm việc trên bối cảnh tổng thể.';
$string['aistartingprompttext'] = 'Hãy giúp tôi bắt đầu với Level Up XP. Trước tiên, hãy cho tôi biết bạn có thể giúp tôi điều gì dựa trên các công cụ, thông tin và quyền mà bạn có. Sau đó, hãy cung cấp cho tôi thông tin tổng quan ngắn gọn về quá trình thiết lập Level Up XP hiện tại và đề xuất ba câu hỏi hữu ích mà tôi có thể hỏi tiếp theo.';
$string['allcoursesreset'] = 'Tất cả các khoá học đã được thiết lập lại.';
$string['alreadyused'] = 'Đã sử dụng';
$string['anonymity'] = 'ẩn danh';
$string['anonymity_help'] = 'Cài đặt này kiểm soát liệu người tham gia có thể nhìn thấy tên và hình đại diện của nhau hay không.';
$string['appauthorisation'] = 'Uỷ quyền ứng dụng';
$string['appauthorisationerror'] = 'Lỗi uỷ quyền ứng dụng';
$string['apply'] = 'Áp dụng';
$string['apppermissionchange'] = 'Cho điểm và gửi thông báo cho người học.';
$string['apppermissionpersonal'] = 'Đọc thông tin người học và hoạt động XP.';
$string['apppermissionread'] = 'Đọc thông tin về khoá học và Tăng cấp XP.';
$string['appwantstoaccessyouraccount'] = '{$a} muốn có quyền truy cập vào tài khoản của bạn.';
$string['appwillbeallowedto'] = 'Ứng dụng này có thể:';
$string['authorisationurl'] = 'URL uỷ quyền';
$string['authorise'] = 'Uỷ quyền';
$string['authorisewillredirectto'] = 'Việc uỷ quyền sẽ chuyển hướng đến:';
$string['availabilityinfonotincourse'] = 'Yêu cầu phải phù hợp với bối cảnh của một khoá học.';
$string['awardaxpwhen'] = '<strong>{$a}</strong> điểm được tích lũy khi:';
$string['badgeaward'] = 'Huy hiệu để trao giải';
$string['badgeawarddesc'] = 'Huy hiệu để trao khi người dùng đạt được cấp độ.';
$string['basepoints'] = 'Điểm cơ sở';
$string['basepointslineardesc'] = 'Mức tăng tối thiểu giữa mỗi cấp độ.';
$string['basepointsrelativedesc'] = 'Số điểm để bắt đầu.';
$string['basexp'] = 'Cơ sở thuật toán';
$string['blockappearance'] = 'Khối xuất hiện';
$string['blockappearancemovedtopluginsettings'] = 'Cài đặt giao diện khối đã được chuyển đến trang cài đặt của plugin.';
$string['cachedef_block_count'] = 'Số lượng trường hợp chặn';
$string['cachedef_filters'] = 'Bộ lọc cấp độ';
$string['cachedef_metadata'] = 'Siêu dữ liệu';
$string['cachedef_ruleevent_eventslist'] = 'Danh sách một số sự kiện';
$string['canjoinfromdatex'] = 'Bạn sẽ có thể tham gia từ {$a}.';
$string['cannotbesetindefaults'] = 'Điều này không thể được đặt trong các giá trị mặc định.';
$string['cannotearnpoints'] = 'Không thể kiếm được điểm.';
$string['cannotshowblockconfig'] = 'Tôi thường hiển thị cài đặt giao diện ở đây nhưng tôi không thể tìm thấy khối của bạn. Để thay đổi giao diện của khối, hãy quay lại [đây]({$a}) (hoặc nơi bạn đã thêm khối), bật chế độ chỉnh sửa và làm theo tuỳ chọn "Định cấu hình" trong menu thả xuống của khối. Nếu bạn không thể tìm thấy khối, hãy thêm nó vào khoá học của bạn một lần nữa.';
$string['cannotshowblockconfigsys'] = 'Tôi thường hiển thị cài đặt giao diện ở đây nhưng tôi không thể tìm thấy khối của bạn. Nó có thể bị thiếu trên [trang trước]({$a->fp}) và [trang tổng quan mặc định]({$a->mysys}) của người dùng của bạn hoặc hiện diện ở cả hai. Để chỉnh sửa cài đặt từ đây, hãy đảm bảo cài đặt đó chỉ xuất hiện ở một trong số chúng.';
$string['certificateobtained'] = 'Chứng chỉ đạt được';
$string['changecourse'] = 'Thay đổi khoá học';
$string['changelevelformhelp'] = 'Nếu bạn thay đổi số cấp độ, huy hiệu cấp độ tuỳ chỉnh sẽ tạm thời bị vô hiệu hoá để ngăn các cấp độ không có huy hiệu. Nếu bạn thay đổi số cấp độ, hãy truy cập trang \'Hình ảnh\' để bật lại huy hiệu tuỳ chỉnh sau khi bạn đã lưu biểu mẫu này.';
$string['changetocourse'] = 'Thay đổi khoá học';
$string['changetositewide'] = 'Quay lại toàn bộ trang web';
$string['cheatguard'] = 'Bảo vệ gian lận';
$string['cheatguardrequiresshorttimelimit'] = 'Khung thời gian trên vài giờ không được hỗ trợ.';
$string['cheatguardsettingsmovednotice'] = 'Cài đặt chống gian lận đã được chuyển đến [trang quy tắc sự kiện]({$a->url}).';
$string['checkaddoncompatibility'] = 'Khả năng tương thích bổ trợ Tăng cấp XP';
$string['chooseacondition'] = 'Chọn một điều kiện';
$string['cimd'] = 'CIMD';
$string['clearfilter'] = 'Xoá bộ lọc';
$string['clicktoselectcm'] = 'Bấm để chọn một hoạt động hoặc tài nguyên';
$string['clientid'] = 'ID khách hàng';
$string['cmselector'] = 'Bộ chọn mô-đun khoá học';
$string['coefxp'] = 'Hệ số thuật toán';
$string['colon'] = '{$a->a}: {$a->b}';
$string['comparisonmethod'] = 'Phương pháp so sánh';
$string['compatibilitycheck'] = 'Kiểm tra tính tương thích';
$string['completionrules'] = 'Quy tắc hoàn thành';
$string['completionrules_help'] = '
Các quy tắc hoàn thành được chia thành ba loại: hoàn thành hoạt động, hoàn thành phần và hoàn thành khoá học. Việc thêm điều kiện vào các danh mục sẽ xác định thời điểm và số điểm được thưởng.

 Các quy tắc được đánh giá theo thứ tự hiển thị trên màn hình. Ngay sau khi đáp ứng một điều kiện, điểm tương ứng sẽ được trao và các quy tắc khác sẽ không được đánh giá.

 [Tìm hiểu thêm](https://docs.levelup.plus/xp/docs/completion-rules?ref=blockxp_help)
';
$string['completionrulesintro'] = 'Ghi điểm cho sinh viên khi họ hoàn thành các hoạt động, phần hoặc khoá học.';
$string['completionruleslegacyusednotice'] = 'Bạn hiện có "Quy tắc sự kiện" sử dụng các điều kiện hoàn thành. Chúng tôi đặc biệt khuyên bạn nên xoá chúng để thay thế bằng các phương pháp bên dưới vì việc sử dụng cả "Quy tắc sự kiện" và "Quy tắc hoàn thành" có thể nhân đôi số điểm được thưởng.';
$string['condition'] = 'tình trạng';
$string['conditions'] = 'Điều kiện';
$string['configblockrankingsnapshot'] = 'Hiển thị ảnh chụp nhanh bảng xếp hạng';
$string['configblockrankingsnapshot_help'] = 'Ảnh chụp nhanh bảng xếp hạng hiển thị thứ hạng của người dùng. Nó cũng sẽ cố gắng hiển thị hai người xung quanh người dùng. Tính năng này yêu cầu bật bảng xếp hạng và hiển thị thứ hạng của bảng xếp hạng.';
$string['configdescription'] = 'Giới thiệu';
$string['configdescription_help'] = 'Một thông báo giới thiệu ngắn được hiển thị trong khối. Học sinh có khả năng loại bỏ tin nhắn, trong trường hợp đó các em sẽ không nhìn thấy tin nhắn đó nữa.';
$string['configheader'] = 'Cài đặt';
$string['configrecentactivity'] = 'Hiển thị phần thưởng gần đây';
$string['configrecentactivity_help'] = 'Khi được bật, khối sẽ hiển thị một danh sách ngắn các sự kiện gần đây đã thưởng điểm cho học sinh.';
$string['configtitle'] = 'Tiêu đề';
$string['configtitle_help'] = 'Tiêu đề của khối.';
$string['congratulationsyouleveledup'] = 'Chúc mừng!';
$string['contactadminforinstructions'] = 'Quản trị viên của bạn chưa cung cấp hướng dẫn kết nối trợ lý AI. Hỏi họ cách kết nối.';
$string['coolthanks'] = 'Tuyệt, cảm ơn!';
$string['copiedexcl'] = 'Đã sao chép!';
$string['coursea'] = 'Khoá học "{$a}"';
$string['courselog'] = 'Nhật ký';
$string['courselogintro'] = 'Nhật ký hiển thị các hành động được quan sát và số điểm chúng được thưởng.';
$string['coursereport'] = 'Báo cáo';
$string['coursereportintro'] = 'Báo cáo cung cấp thông tin chi tiết về từng người tham gia và hỗ trợ hành động riêng lẻ hoặc toàn bộ.';
$string['courserules'] = 'Nội quy khoá học';
$string['courseselectedcolon'] = 'Khoá học đã chọn:';
$string['coursesettings'] = 'Cài đặt khoá học';
$string['coursevisuals'] = 'Hình ảnh khoá học';
$string['currencysign'] = 'Ký hiệu điểm';
$string['currencysign_help'] = 'Với cài đặt này, bạn có thể thay đổi ý nghĩa của các điểm. Nó sẽ được hiển thị bên cạnh số điểm mà mỗi người dùng có để thay thế cho tham chiếu đến _điểm kinh nghiệm_.

 Chọn một trong các biểu tượng được cung cấp hoặc tải lên biểu tượng của riêng bạn!';
$string['currencysignxp'] = 'XP (Điểm kinh nghiệm)';
$string['currentgrants'] = 'Các khoản tài trợ hiện tại';
$string['currentgrantsinfo'] = '{$a->users} người dùng với {$a->grants} trợ cấp hiện tại';
$string['customizelevels'] = 'Tuỳ chỉnh các cấp độ';
$string['dangerzone'] = 'Vùng nguy hiểm';
$string['dataformat'] = 'định dạng';
$string['defaultactionrules'] = 'Quy tắc hành động mặc định';
$string['defaultlevels'] = 'Mức mặc định';
$string['defaultrules'] = 'Quy tắc mặc định';
$string['defaultrulesformhelp'] = 'Đó là những quy tắc mặc định được plugin cung cấp, chúng tự động cho điểm mặc định và bỏ qua một số sự kiện thừa. Các quy tắc của riêng bạn được ưu tiên hơn chúng.';
$string['defaultsettings'] = 'Cài đặt mặc định';
$string['defaultvisuals'] = 'Giao diện mặc định';
$string['deletecondition'] = 'Xoá điều kiện';
$string['deleteoauthclientconfirm'] = 'Bạn có muốn xoá ứng dụng khách OAuth này không? Việc này không thể hoàn tác được và tất cả các mã thông báo liên quan cũng sẽ bị xoá.';
$string['deleterule'] = 'Xoá quy tắc';
$string['description'] = 'Mô tả';
$string['difference'] = 'Khác biệt.';
$string['difficulty'] = 'Phương pháp tính điểm';
$string['difficultyflat'] = 'bằng nhau';
$string['difficultyflatdesc'] = 'Tất cả các cấp độ đều yêu cầu số điểm như nhau để đạt được.';
$string['difficultylinear'] = 'tăng dần';
$string['difficultylineardesc'] = 'Mức độ dần dần mất nhiều thời gian hơn để đạt được.';
$string['difficultylinearincrdesc'] = 'Số điểm được sử dụng cho độ khó lũy tiến.';
$string['difficultypointincrease'] = 'Tăng điểm';
$string['difficultyrelative'] = 'Ném tuyết';
$string['difficultyrelativedesc'] = 'Các cấp độ trở nên khó đạt được hơn theo cấp số nhân.';
$string['difficultyrelativeincrdesc'] = 'Tỷ lệ phần trăm số điểm tăng lên so với cấp độ trước đó.';
$string['discoverlevelupplus'] = 'Làm được nhiều hơn với Tăng cấp XP+';
$string['dismissnotice'] = 'Loại bỏ thông báo';
$string['displayeveryone'] = 'Hiển thị mọi người';
$string['displaynneighbours'] = 'Hiển thị {$a} hàng xóm';
$string['displayoneneigbour'] = 'Hiển thị một hàng xóm';
$string['displayparticipantsidentity'] = 'Hiển thị danh tính người tham gia';
$string['displayrank'] = 'Xếp hạng hiển thị';
$string['displayrelativerank'] = 'Hiển thị thứ hạng tương đối';
$string['documentation'] = 'Tài liệu';
$string['drops'] = 'Giọt';
$string['drops_help'] = '
Trong trò chơi điện tử, một số nhân vật có thể _thả_ vật phẩm hoặc điểm kinh nghiệm xuống đất để người chơi nhặt. Những vật phẩm và điểm này thường được gọi là giọt.

 Trong Level Up XP, phần giảm là các mã ngắn (ví dụ: `[xpdrop id=1 secret=abcdef]`) mà người hướng dẫn có thể đặt vào nội dung Moodle thông thường. Khi người dùng gặp phải, những giọt này sẽ được _nhặt_ và một số điểm nhất định sẽ được thưởng.

 Hiện tại, người dùng không thể nhìn thấy các giọt và thưởng điểm một cách thụ động trong lần đầu tiên gặp phải.

 Giọt có thể được sử dụng để trao điểm một cách khéo léo khi học sinh sử dụng một loại nội dung nhất định. Dưới đây là một số ý tưởng:

 - Đặt một phần phản hồi của một bài kiểm tra chỉ hiển thị cho điểm hoàn hảo
- Đặt một phần nội dung sâu để thưởng cho việc tiêu thụ của họ
- Đặt một phần thảo luận trên diễn đàn thú vị
- Đặt một phần vào trang khó truy cập trong mô-đun bài học

 [Thêm thông tin](https://docs.levelup.plus/xp/docs/how-to/use-drops?ref=blockxp_help)
';
$string['dropsintro'] = 'Drops là các đoạn mã được đặt trực tiếp trong nội dung để trao điểm khi người dùng gặp phải.';
$string['editcondition'] = 'Chỉnh sửa điều kiện';
$string['editingdefaultsettingsincoursemodenotice'] = '**Chú ý!** Bạn không sửa đổi cài đặt hiện đang hoạt động, thay vào đó bạn đang chỉnh sửa các giá trị mặc định. Để thay đổi cài đặt của khoá học, hãy nhấp vào liên kết "Cài đặt" từ chính khối XP.';
$string['editingdefaultsettingsinwholesitemodenotice'] = '**Chú ý!** Bạn không sửa đổi cài đặt hiện đang hoạt động, thay vào đó bạn đang chỉnh sửa các giá trị mặc định. Vì Level Up XP được sử dụng trên toàn trang web, nên ý định của bạn rất có thể là thay đổi cài đặt trên toàn trang web. [Điều hướng tại đây]({$a->url}) để thay đổi các cài đặt đó hoặc nhấp vào liên kết "Cài đặt" từ chính khối XP.';
$string['editinstructions'] = 'Chỉnh sửa thông tin';
$string['editlimits'] = 'Chỉnh sửa giới hạn';
$string['embedleaderboard'] = 'Nhúng bảng xếp hạng';
$string['enablechatgpt'] = 'Cho phép kết nối ChatGPT';
$string['enablechatgpt_desc'] = 'Cho phép người dùng kết nối ChatGPT với Level Up XP. Người dùng sẽ được hiển thị hướng dẫn thiết lập và đăng ký OAuth được xử lý tự động.';
$string['enablecheatguard'] = 'Kích hoạt tính năng bảo vệ gian lận';
$string['enablecheatguard_help'] = 'Trình bảo vệ gian lận cung cấp một cơ chế đơn giản, ít tốn kém để ngăn chặn học sinh lạm dụng hệ thống bằng các kỹ thuật rõ ràng, chẳng hạn như làm mới cùng một trang không ngừng hoặc lặp đi lặp lại cùng một hành động.

 [Thông tin thêm](https://docs.levelup.plus/xp/docs/getting-started/cheat-guard?ref=blockxp_help)
';
$string['enableclaude'] = 'Cho phép kết nối Claude';
$string['enableclaude_desc'] = 'Cho phép người dùng kết nối Claude với Level Up XP. Người dùng sẽ được hiển thị hướng dẫn thiết lập và đăng ký OAuth được xử lý tự động.';
$string['enableglobalworld'] = 'Mức độ tổng thể';
$string['enableglobalworlddesc'] = 'Khi sử dụng Tăng cấp XP "Trong khoá học", cài đặt này cũng cho phép thêm khối vào bảng điều khiển hoặc trang chủ trang web. Ở đó, nó kết hợp điểm từ các khoá học đã chọn để hiển thị cấp độ tổng thể và bảng xếp hạng. [Tìm hiểu thêm](https://docs.levelup.plus/xp/docs/global-level)';
$string['enableinfos'] = 'Kích hoạt trang thông tin';
$string['enableinfos_help'] = 'Khi được đặt thành \'Không\', sinh viên sẽ không thể xem trang thông tin.';
$string['enableladder'] = 'Kích hoạt bảng xếp hạng';
$string['enableladder_help'] = 'Khi được đặt thành \'Không\', học sinh sẽ không thể xem bảng xếp hạng.';
$string['enablelevelupnotif'] = 'Bật thông báo tăng cấp';
$string['enablelevelupnotif_help'] = 'Khi được đặt thành \'Có\', học sinh sẽ được hiển thị một cửa sổ bật lên chúc mừng họ đã đạt được cấp độ mới.';
$string['enablelogging'] = 'Bật ghi nhật ký';
$string['enablemcp'] = 'Cho phép truy cập MCP';
$string['enablemcp_desc'] = 'Cho phép người dùng được uỷ quyền kết nối các ứng dụng và trợ lý AI với Tăng cấp XP thông qua MCP. Người dùng phải có khả năng `local/xp:usemcp` và các kết nối phải sử dụng ứng dụng khách OAuth được uỷ quyền.';
$string['enablexpgain'] = 'Cho phép tăng điểm';
$string['enablexpgain_help'] = 'Khi được đặt thành \'Không\', không ai sẽ kiếm được điểm trong khoá học. Điều này rất hữu ích để đóng băng số điểm đạt được hoặc kích hoạt nó tại một thời điểm nhất định.

 Xin lưu ý rằng điều này cũng có thể được kiểm soát chi tiết hơn bằng cách sử dụng khả năng _block/xp:earnxp_.';
$string['entersearchterm'] = 'Nhập cụm từ tìm kiếm';
$string['envcheckaddonincompatibilitymessage'] = 'Plugin Tăng cấp XP+ (local_xp) không tương thích với Tăng cấp XP (block_xp). Điều này sẽ dẫn đến việc XP+ bị vô hiệu hoá. Để ngăn chặn điều này, vui lòng nâng cấp cả hai plugin. Để biết thêm thông tin, vui lòng truy cập https://docs.levelup.plus/xp/docs/compatibility.';
$string['erroraddondeactivated'] = 'Tăng cấp XP+ đã bị vô hiệu hoá. Vui lòng tham khảo [tài liệu]({$a->docsurl}) để biết thêm thông tin.';
$string['errorcontextcoursemismatchforwholesite'] = 'Trang Tăng cấp XP này không còn tồn tại tại địa chỉ này. Nếu bạn đã sử dụng liên kết hoặc dấu trang, cài đặt có thể đã thay đổi sau khi liên kết hoặc dấu trang được tạo.';
$string['errorcontextcoursemismatchpercourse'] = 'Trang Tăng cấp XP này không còn tồn tại tại địa chỉ này. Nếu bạn đã sử dụng liên kết hoặc dấu trang, cài đặt có thể đã thay đổi sau khi liên kết hoặc dấu trang được tạo. Mở Level Up XP từ một khoá học.';
$string['errorfeaturenotenabled'] = 'Tính năng này không được kích hoạt.';
$string['errorformvalues'] = 'Có một số vấn đề về giá trị biểu mẫu, vui lòng khắc phục chúng.';
$string['errorlevelsincorrect'] = 'Số cấp độ tối thiểu là 2';
$string['errornotalllevelsbadgesprovided'] = 'Không phải tất cả các huy hiệu cấp độ đã được cung cấp. Thiếu: {$a}';
$string['errorunknownevent'] = 'Lỗi: sự kiện không xác định';
$string['errorunknownmodule'] = 'Lỗi: mô-đun không xác định';
$string['errorxprequiredlowerthanpreviouslevel'] = 'Điểm yêu cầu thấp hơn hoặc bằng mức trước đó.';
$string['event_user_leveledup'] = 'Người dùng đã lên cấp';
$string['eventis'] = 'Sự kiện là {$a}';
$string['eventname'] = 'Tên sự kiện';
$string['eventproperty'] = 'Thuộc tính sự kiện';
$string['eventsrules'] = 'Quy tắc sự kiện';
$string['eventsrules_help'] = 'Plugin này đang sử dụng các sự kiện để quy điểm cho các hành động do sinh viên thực hiện.
Bạn có thể sử dụng biểu mẫu bên dưới để thêm quy tắc của riêng mình và sửa đổi các quy tắc mặc định.

 Bạn nên kiểm tra trang _Log_ của plugin để xác định sự kiện nào được kích hoạt khi học viên thực hiện các hành động trong khoá học.

 Tài nguyên bổ sung:

 - [Điểm kinh nghiệm được tính như thế nào?](https://docs.levelup.plus/xp/docs/getting-started/points-calcation?ref=blockxp_help)
- [Khắc phục sự cố quy tắc](https://docs.levelup.plus/xp/docs/troubleshooting/event-rule-not-working?ref=blockxp_help)
';
$string['eventsrulesintro'] = 'Quan sát các sự kiện và ghi điểm cho học sinh khi chúng xảy ra. Bây giờ chúng tôi khuyên bạn nên sử dụng quy tắc "Hành động" và "Hoàn thành" mới hơn.';
$string['eventtime'] = 'Thời gian sự kiện';
$string['export'] = 'Xuất khẩu';
$string['exportdata'] = 'Xuất dữ liệu';
$string['filterbyrule'] = 'Lọc theo quy tắc';
$string['filterbyuser'] = 'Lọc theo người dùng';
$string['filterellipsis'] = 'Lọc...';
$string['filtermodules'] = 'Mô-đun lọc';
$string['filterparticipants'] = 'Lọc người tham gia';
$string['for1day'] = 'Trong 1 ngày';
$string['for1month'] = 'Trong một tháng';
$string['for1week'] = 'Trong một tuần';
$string['for3days'] = 'Trong 3 ngày';
$string['forever'] = 'mãi mãi';
$string['forthewholesite'] = 'Đối với toàn bộ trang web';
$string['give'] = 'cho';
$string['globalpoints'] = 'Điểm tổng hợp';
$string['globalpointsempty'] = 'Không có khoá học nào được chọn';
$string['globalpointsemptyintro'] = 'Thêm các khoá học để chọn điểm đến từ đâu.';
$string['globalpointsintro'] = 'Tổng số điểm của mỗi người dùng trong ngữ cảnh này là tổng số điểm của họ từ tất cả các khoá học đóng góp. Tổng số thay đổi khi điểm của người dùng trong khoá học đóng góp thay đổi.';
$string['gotofullladder'] = 'Đi tới bảng xếp hạng đầy đủ';
$string['graderules'] = 'Quy tắc xếp hạng';
$string['graderules_help'] = '
Học sinh sẽ nhận được số điểm bằng số điểm của mình.
Điểm 5/10 và điểm 5/100 đều cho học sinh 5 điểm.
Khi điểm của học sinh thay đổi nhiều lần, học sinh đó sẽ được tích điểm bằng số điểm tối đa mà học sinh đó đã nhận được.
Học sinh không bao giờ bị trừ điểm, điểm âm sẽ bị bỏ qua.

 Ví dụ: Alice nộp bài và nhận được điểm 40/100. Trong _Tăng cấp XP_, Alice nhận được 40 điểm cho điểm của mình.
Alice làm lại bài tập của mình, nhưng lần này điểm của cô bị hạ xuống còn 25/100. Điểm của Alice trong _Tăng cấp XP_ không thay đổi.
Đối với lần thử cuối cùng, Alice đạt điểm 60/100, cô kiếm thêm 20 điểm trong _Tăng cấp XP_, tổng số điểm cô kiếm được là 60.

 [Thêm tại tài liệu về _Tăng cấp XP_](https://docs.levelup.plus/xp/docs/how-to/grade-based-rewards?ref=blockxp_help)
';
$string['graderulesintro'] = 'Quy tắc chấm điểm cho phép người dùng nhận được số điểm bằng với số điểm họ nhận được.';
$string['grid'] = 'Lưới';
$string['hasbadgeaward'] = 'Huy hiệu cho bộ giải thưởng';
$string['hasdescription'] = 'Bộ mô tả';
$string['hasname'] = 'Đặt tên';
$string['hasnobadgeaward'] = 'Không có huy hiệu để trao giải';
$string['hasnodescription'] = 'Không có mô tả';
$string['hasnoname'] = 'Không có tên';
$string['hasnopopupmessage'] = 'Không có thông báo bật lên';
$string['haspopupmessage'] = 'Bộ thông báo bật lên';
$string['hideparticipantsidentity'] = 'Ẩn danh tính người tham gia';
$string['hiderank'] = 'Ẩn thứ hạng';
$string['importpoints'] = 'Nhập điểm';
$string['importpoints_help'] = 'Việc nhập có thể được sử dụng để _tăng_ điểm của học sinh hoặc để _ghi đè_ chúng bằng giá trị được cung cấp.

 Lưu ý rằng việc nhập __không__ sử dụng cùng định dạng với báo cáo đã xuất. Định dạng bắt buộc được mô tả trong [tài liệu](https://docs.levelup.plus/xp/docs/how-to/import-points/importing-points-from-csv?ref=blockxp_help), trong đó có [tệp mẫu](https://docs.levelup.plus/xp/docs/how-to/import-points/importing-points-from-csv?ref=blockxp_help#sample-file).';
$string['importpointsintro'] = 'Nhập điểm từ tệp CSV và tuỳ chọn gửi tin nhắn đến người nhận.';
$string['incourses'] = 'Trong các khoá học';
$string['ineffective'] = 'Không hiệu quả';
$string['infos'] = 'Thông tin';
$string['infos_help'] = 'Trang thông tin cung cấp cho học sinh cái nhìn tổng quan về các cấp độ và số điểm cần thiết để đạt được chúng. Nó cũng hiển thị tên của từng cấp độ cũng như mô tả cấp độ.';
$string['infosintro'] = 'Trang thông tin hiển thị danh sách các cấp độ và một số chi tiết của chúng.';
$string['installed'] = 'Đã cài đặt';
$string['instructions'] = 'Hướng dẫn';
$string['instructions_help'] = 'Các hướng dẫn sẽ được hiển thị trên trang thông tin. Bạn có thể sử dụng chúng để chia sẻ thông tin và hướng dẫn về cấp độ, cách nhận điểm, v.v.';
$string['intotal'] = 'Tổng cộng';
$string['invalid'] = 'không hợp lệ';
$string['invalidhint'] = 'Lý do không hợp lệ';
$string['invalidoauthrequest'] = 'Yêu cầu OAuth không hợp lệ: {$a}';
$string['invalidxp'] = 'Giá trị điểm không hợp lệ';
$string['join'] = 'Tham gia';
$string['joinleadeboardconfirmnote'] = 'Thật tuyệt vời, chúng tôi rất vui mừng khi có bạn tham gia!

 Xin lưu ý rằng sau khi tham gia, bạn sẽ phải chờ một khoảng thời gian chờ đợi trước khi có thể rời khỏi bảng xếp hạng nếu bạn thay đổi ý định.';
$string['joinleadeboardlockednote'] = 'Bạn không thể tham gia bảng xếp hạng.';
$string['joinleaderboard'] = 'Tham gia bảng xếp hạng';
$string['keeplogs'] = 'Giữ nhật ký';
$string['keeplogsdesc'] = 'Khoảng thời gian sau đó nhật ký sẽ bị xoá khỏi cơ sở dữ liệu. Nhật ký đóng một vai trò quan trọng, chúng được sử dụng để theo dõi điểm thưởng, xác định hoạt động gần đây và nhiều thứ khác. Việc xoá nhật ký có thể ảnh hưởng đến cách phân bổ điểm theo thời gian.';
$string['ladder'] = 'Bảng xếp hạng';
$string['ladder_help'] = 'Bảng xếp hạng xếp hạng sinh viên dựa trên điểm của họ. Khi được sử dụng trong khoá học có nhóm, nó có thể tạo thứ hạng cho từng nhóm sinh viên.

 Có sẵn một số tuỳ chọn để tuỳ chỉnh bảng xếp hạng và trải nghiệm mà nó sẽ mang lại cho người tham gia.';
$string['ladderadditionalcols'] = 'Cột bổ sung';
$string['ladderadditionalcols_help'] = 'Cài đặt này xác định cột bổ sung nào được hiển thị trên bảng xếp hạng. Nhấn phím CTRL hoặc CMD trong khi bấm để chọn nhiều cột hoặc để bỏ chọn một cột đã chọn.';
$string['ladderempty'] = 'Bảng xếp hạng hiện đang trống, hãy nhớ quay lại sau!';
$string['ladderintro'] = 'Bảng xếp hạng hiển thị thứ hạng của các cá nhân dựa trên tổng số điểm của họ.';
$string['ladderiso'] = 'Cô lập người tham gia';
$string['ladderiso_help'] = 'Tạo bảng xếp hạng riêng cho các nhóm người khác nhau.

 - Mặc định (chế độ nhóm): Theo chế độ nhóm của khoá học để tạo bảng xếp hạng cho từng nhóm.
- Sử dụng nhóm: Chỉ các thành viên trong cùng một nhóm mới xuất hiện trong bảng xếp hạng của một người.

 [Thông tin thêm](https://docs.levelup.plus/xp/docs/leaderboard-isolation)';
$string['ladderisocohorts'] = 'Sử dụng nhóm thuần tập';
$string['ladderisodefault'] = 'Mặc định (chế độ nhóm)';
$string['ladderparticipation'] = 'Sự tham gia';
$string['ladderparticipation_help'] = 'Xác định xem người dùng có được yêu cầu tham gia vào bảng xếp hạng hay không hoặc họ có thể tham gia hoặc rời đi theo sở thích của mình hay không.

 - Tự động, không chọn không tham gia: Tất cả người dùng tự động tham gia bảng xếp hạng và không thể rời khỏi bảng xếp hạng.
- Tự động, có thể chọn không tham gia: Tất cả người dùng tự động tham gia bảng xếp hạng nhưng có thể chọn rời khỏi bảng xếp hạng.
- Tuỳ chọn, bằng cách chọn tham gia: Người dùng phải tham gia bảng xếp hạng một cách rõ ràng để tham gia vào đó.

 Người dùng có thể thay đổi ý định và rời khỏi hoặc tham gia lại bảng xếp hạng sau khi chọn tham gia hoặc không tham gia. Tuy nhiên, để ngăn chặn hành vi ngoài ý muốn, người dùng tham gia bảng xếp hạng không thể từ chối trong 3 ngày.

 [Thông tin thêm](https://docs.levelup.plus/xp/docs/leaderboard-opt-out)';
$string['ladderparticipationforced'] = 'Tự động, không chọn không tham gia';
$string['ladderparticipationoptin'] = 'Tuỳ chọn, bằng cách chọn tham gia';
$string['ladderparticipationoptout'] = 'Tự động, có thể chọn không tham gia';
$string['ladderparticipationreset'] = 'Xoá trạng thái tham gia đã ghi lại của mọi người.';
$string['ladderparticipationreset_help'] = 'Khi được chọn, trạng thái tham gia của tất cả người dùng sẽ bị xoá và tất cả người dùng sẽ cần phải chọn tham gia hoặc không tham gia lại.';
$string['laddersettingsmovednotice'] = 'Cài đặt bảng xếp hạng đã được chuyển đến [trang bảng xếp hạng]({$a->url}).';
$string['lastmetadatacheck'] = 'Kiểm tra siêu dữ liệu lần cuối';
$string['learnmore'] = 'Tìm hiểu thêm';
$string['leave'] = 'Rời khỏi';
$string['leaveleadeboardconfirmnote'] = 'Bạn có chắc chắn muốn rời khỏi bảng xếp hạng không?

 Sau khi rời đi, bạn sẽ mất quyền truy cập vào bảng xếp hạng, nhưng bạn luôn có thể tham gia lại sau nếu bạn thay đổi ý định.';
$string['leaveleadeboardlockednote'] = 'Bạn không thể rời khỏi bảng xếp hạng.';
$string['leaveleadeboardlockeduntilnote'] = 'Bạn không thể rời khỏi bảng xếp hạng cho đến {$a}.';
$string['leaveleaderboard'] = 'Rời khỏi bảng xếp hạng';
$string['level'] = 'Cấp độ';
$string['levelbadge'] = 'Huy hiệu cấp độ';
$string['levelbadges'] = 'Huy hiệu cấp độ';
$string['levelbadges_help'] = 'Tải lên hình ảnh để thay thế sự xuất hiện của các cấp độ cá nhân.

 Các tệp phải được đặt tên là [cấp độ].[phần mở rộng tệp], ví dụ: 1.png, 2.jpg, v.v.

 Chúng tôi khuyên dùng hình ảnh có kích thước 100x100 pixel, ở bất kỳ loại nào sau đây: GIF, JPEG, PNG và SVG.';
$string['levelbadgesformhelp'] = 'Đặt tên cho các tệp [cấp độ].[phần mở rộng tệp], ví dụ: 1.png, 2.jpg, v.v... Kích thước hình ảnh được đề xuất là 100x100.';
$string['levelcount'] = 'Số cấp độ';
$string['leveldesc'] = 'Mô tả cấp độ';
$string['leveldesc_help'] = 'Một mô tả ngắn gọn về cấp độ, điều này được hiển thị trên trang thông tin cùng với chính cấp độ đó. Bạn có thể sử dụng điều này để mô tả phần thưởng dành cho những người học đạt được cấp độ này, bao gồm các hướng dẫn về cách đạt được cấp độ này, để mô tả cấp độ đó một cách vui tươi (ví dụ: _Chỉ những tâm hồn dũng cảm nhất mới đạt được cấp độ này_), v.v.';
$string['leveldescriptiondesc'] = 'Một mô tả ngắn gọn về cấp độ, hiển thị cho học sinh trên trang thông tin.';
$string['levelname'] = 'Tên cấp độ';
$string['levelname_help'] = 'Một tên ngắn để hiển thị thay vì mặc định _Level #1_, _Level #2_, v.v. đôi khi được hiển thị. Nếu bạn đặt tên cho một số cấp độ, chúng tôi khuyên bạn nên đặt tên cho tất cả các cấp độ đó!';
$string['levelpointslength'] = 'Chiều dài';
$string['levelpointsstart'] = 'Bắt đầu';
$string['levels'] = 'Cấp độ';
$string['levelsappearance'] = 'Cấp độ xuất hiện';
$string['levelssaved'] = 'Các cấp độ đã được lưu.';
$string['levelswillbereset'] = 'Cảnh báo! Việc lưu biểu mẫu này sẽ tính toán lại cấp độ của mọi người!';
$string['levelup'] = 'Lên cấp!';
$string['levelupoptionsunavailableforlevelone'] = 'Các tuỳ chọn liên quan đến việc đạt được cấp độ không có sẵn cho cấp độ đầu tiên.';
$string['levelupplus'] = 'Tăng cấp XP+';
$string['levelx'] = 'Cấp độ #{$a}';
$string['likenotice'] = 'Bạn có thích Tăng cấp XP không? Vui lòng dành chút thời gian để <a href="{$a->moodleorg}" target="_blank">thêm nó vào plugin</a> yêu thích của bạn trên Moodle.org.';
$string['limitparticipants'] = 'Giới hạn người tham gia';
$string['limitparticipants_help'] = 'Cài đặt này kiểm soát ai được hiển thị trong bảng xếp hạng. Hàng xóm là những người tham gia được xếp hạng trên và dưới người dùng hiện tại. Ví dụ: khi chọn \'Hiển thị 2 người hàng xóm\', chỉ có hai người tham gia được xếp hạng trực tiếp cao hơn và thấp hơn người dùng hiện tại mới được hiển thị.';
$string['limits'] = 'Giới hạn';
$string['list'] = 'Danh sách';
$string['logging'] = 'Ghi nhật ký';
$string['manageoauthclients'] = 'Quản lý ứng dụng khách OAuth';
$string['manual'] = 'Hướng dẫn sử dụng';
$string['manually'] = 'thủ công';
$string['maxactionspertime'] = 'Tối đa. hành động trong khung thời gian';
$string['maxactionspertime_help'] = 'Số hành động tối đa sẽ được tính điểm trong khung thời gian nhất định. Mọi hành động tiếp theo sẽ bị bỏ qua. Khi giá trị này trống hoặc bằng 0 thì không áp dụng.';
$string['maxcolon'] = 'Tối đa:';
$string['maxlevelexcl'] = 'mức tối đa!';
$string['mcpconnectinstructions'] = 'Hướng dẫn kết nối';
$string['mcpconnectinstructions_desc'] = 'Bạn có thể thêm thông tin để giúp người dùng truy cập trợ lý AI và kết nối nó với Level Up XP. Nếu ChatGPT hoặc Claude được bật, thông tin này sẽ xuất hiện phía trên hướng dẫn dành cho những trợ lý đó. Bạn cũng có thể sử dụng thông tin này để hướng người dùng đến một đại lý tuỳ chỉnh.';
$string['mcpdisabledadminnotice'] = 'Lưu ý rằng tất cả các tính năng liên quan đến MCP hiện đã bị tắt, hãy xem cài đặt quản trị viên local_xp/enablemcp.';
$string['mcpriskpersonal'] = 'Truy cập dữ liệu cá nhân';
$string['mcpriskread'] = 'Đọc thông tin';
$string['mcprisksallowed'] = 'Quyền của công cụ MCP';
$string['mcprisksallowed_desc'] = 'Giới hạn những công cụ MCP nào có sẵn bằng cách chọn các quyền được phép. Một công cụ sẽ không khả dụng nếu nó yêu cầu quyền không được chọn. Quyền của người dùng vẫn được áp dụng. Vui lòng xem lại [danh sách đầy đủ các công cụ]({$a->toolslisturl}) và rủi ro của chúng.';
$string['mcpriskwrite'] = 'Thực hiện thay đổi hoặc kích hoạt hành động';
$string['mcptools'] = 'Công cụ MCP';
$string['mcptools_desc'] = 'Danh sách các công cụ MCP có trong Level Up XP.';
$string['mcpurl'] = 'URL máy chủ MCP';
$string['mcpurl_desc'] = 'URL để kết nối các ứng dụng và trợ lý AI với Level Up XP. Yêu cầu xác thực OAuth.';
$string['menu'] = 'Thực đơn';
$string['messageprovider:adminnotice'] = 'Thông báo của quản trị viên';
$string['missing'] = 'Thiếu';
$string['movecondition'] = 'Điều kiện di chuyển';
$string['moverule'] = 'Di chuyển quy tắc';
$string['name'] = 'Tên';
$string['namecontains'] = 'Chứa "{$a}"';
$string['nameequalsto'] = 'Bằng "{$a}"';
$string['navactionrules'] = 'Quy tắc hành động';
$string['navai'] = 'trí tuệ nhân tạo';
$string['navbardisplay'] = 'Hiển thị cấp độ trong thanh điều hướng';
$string['navbardisplay_desc'] = 'Khi được bật, cấp độ của người dùng sẽ xuất hiện ở thanh điều hướng trên cùng. Khi điểm được theo dõi riêng cho từng khoá học, cấp độ thường chỉ xuất hiện trong các khoá học. Các cài đặt plugin khác có thể thay đổi cấp độ được hiển thị và nơi nó xuất hiện. Tính năng này tuỳ thuộc vào chủ đề và có thể không hoạt động chính xác với chủ đề của bên thứ ba. [Tìm hiểu thêm](https://docs.levelup.plus/xp/docs/navbar-display)';
$string['navbarshowoverall'] = 'Cấp độ tổng thể trong thanh điều hướng';
$string['navbarshowoveralldesc'] = 'Hiển thị cấp độ tổng thể của người dùng trong thanh điều hướng trên cùng, bao gồm cả các khoá học bên trong. Điều này yêu cầu phải bật cấp độ tổng thể và hiển thị thanh điều hướng.';
$string['navcompletionrules'] = 'Hoàn thành';
$string['navdrops'] = 'Giọt';
$string['naveventrules'] = 'Quy tắc sự kiện';
$string['navgraderules'] = 'Quy tắc xếp hạng';
$string['navimport'] = 'Nhập khẩu';
$string['navinfos'] = 'Thông tin';
$string['navladder'] = 'Bảng xếp hạng';
$string['navlevels'] = 'Cấp độ';
$string['navlevelssetup'] = 'thiết lập';
$string['navpoints'] = 'Điểm';
$string['navpromo'] = 'XP+';
$string['navreport'] = 'Báo cáo';
$string['navrules'] = 'Quy tắc';
$string['navsettings'] = 'Cài đặt';
$string['navvisuals'] = 'Ngoại hình';
$string['newversioninstallednotice'] = 'Một phiên bản mới đã được cài đặt! Khám phá những tính năng mới trong [ghi chú phát hành]({$a->releasenotesurl}).';
$string['nextlevelin'] = 'cấp độ tiếp theo trong';
$string['noactionsyet'] = 'Chưa có hành động nào!';
$string['noactionsyetintro'] = 'Bắt đầu bằng cách thêm một hành động để quan sát.';
$string['noconditionsyet'] = 'Chưa có điều kiện gì cả!';
$string['noconditionsyetintro'] = 'Bắt đầu bằng cách thêm một điều kiện.';
$string['nodescription'] = 'Không có mô tả';
$string['noissuesidentified'] = 'Không có vấn đề nào được xác định';
$string['nolimit'] = 'Không giới hạn';
$string['nologsrecordedyet'] = 'Nhật ký vẫn chưa được ghi lại.';
$string['noname'] = 'Không có tên';
$string['noneareavailable'] = 'Không có sẵn.';
$string['notallowed'] = 'Không được phép';
$string['notecompatibilityissues'] = 'Xin lưu ý các vấn đề tương thích được xác định bên dưới:';
$string['notesomesettingslocked'] = 'Lưu ý rằng một số cài đặt có thể không chỉnh sửa được khi chúng đã bị quản trị viên khoá.';
$string['nothingmatchesfilter'] = 'Không có gì phù hợp với bộ lọc.';
$string['notingroupcontactsomeone'] = 'Trang này mong đợi bạn thuộc về một nhóm, nhưng hiện tại bạn không thuộc về một nhóm nào. Vui lòng liên hệ với người chịu trách nhiệm về khoá học.';
$string['notparticipating'] = 'Không tham gia';
$string['notranked'] = 'Không được xếp hạng';
$string['notyetused'] = 'Chưa được sử dụng';
$string['nperdaysmall'] = '{$a}/ngày';
$string['nperhoursmall'] = '{$a}/giờ';
$string['npermonthsmall'] = '{$a}/tháng';
$string['nperweeksmall'] = '{$a}/tuần';
$string['ntimes'] = '{$a} lần';
$string['numberoflevels'] = 'Số cấp độ';
$string['oauthclient'] = 'Ứng dụng khách OAuth';
$string['oauthclients'] = 'Ứng dụng khách OAuth';
$string['oauthclients_desc'] = 'Các ứng dụng và trợ lý AI xác thực bằng Level Up XP bằng OAuth. Máy khách OAuth có thể được tạo thủ công hoặc đăng ký tự động.';
$string['oauthclients_help'] = 'Ứng dụng khách OAuth';
$string['occasionally'] = 'Thỉnh thoảng';
$string['once'] = 'Một lần';
$string['onceperactivity'] = 'Một lần cho mỗi hoạt động';
$string['onceperassignment'] = 'Một lần cho mỗi nhiệm vụ';
$string['onceperchapter'] = 'Một lần mỗi chương';
$string['oncepercontentpiece'] = 'Một lần cho mỗi phần nội dung';
$string['oncepercourse'] = 'Một lần mỗi khoá học';
$string['onceperdiscussion'] = 'Một lần cho mỗi cuộc thảo luận';
$string['onceperforum'] = 'Một lần trên mỗi diễn đàn';
$string['onceperpage'] = 'Một lần trên mỗi trang';
$string['onceperquiz'] = 'Một lần cho mỗi bài kiểm tra';
$string['onlyauthoriseifyoutrustapp'] = 'Chỉ tiếp tục nếu bạn tin tưởng ứng dụng này.';
$string['onlyparticipantscanaccessranking'] = 'Chỉ những người tham gia bảng xếp hạng mới có thể truy cập bảng xếp hạng.';
$string['outofsync'] = 'Sự không tương thích của các plugin XP';
$string['outofsyncexcessive'] = 'Quá không đồng bộ';
$string['outofsyncexcessiveinfo'] = 'XP+ quá cũ so với XP, điều này có thể dẫn đến các sự cố không mong muốn. Trong tương lai, XP+ sẽ tự động vô hiệu hoá chính nó.';
$string['outofsyncinfo'] = 'Các plugin XP không tương thích với nhau, điều này có thể dẫn đến các sự cố không mong muốn. Trong tương lai, XP+ sẽ tự động vô hiệu hoá chính nó. Dự kiến ​​sẽ có phiên bản {$a->localxpversion} của Tăng cấp XP+ (local_xp).';
$string['overalllimit'] = 'Giới hạn tổng thể';
$string['overalllimit_help'] = 'Giới hạn tổng thể xác định số lần một điều kiện có thể cho điểm.

 Khi đạt đến giới hạn, hành động đó sẽ không được thưởng chút nào. Sử dụng giới hạn tổng thể để kiểm soát số lần tối đa điểm có thể được thưởng trong một khoảng thời gian nhất định.

 [Tìm hiểu thêm](https://docs.levelup.plus/xp/docs/action-rules/limits)';
$string['overalllimitdesc'] = 'Giới hạn tổng thể xác định số lần một điều kiện có thể cho điểm.';
$string['pagecurrentnotvisibletoviewers'] = 'Trang này hiện không hiển thị cho sinh viên.';
$string['pagecurrentvisibletoviewers'] = 'Trang này hiện được hiển thị cho sinh viên.';
$string['pagesettings'] = 'Cài đặt trang';
$string['participant'] = 'Người tham gia';
$string['participants'] = 'Người tham gia';
$string['participatesinleaderboard'] = 'Tham gia vào bảng xếp hạng.';
$string['participatesnotinleaderboard'] = 'Không tham gia vào bảng xếp hạng.';
$string['participatetolevelup'] = 'Tham gia khoá học để nhận điểm kinh nghiệm và thăng cấp!';
$string['participating'] = 'Tham gia';
$string['peractivity'] = 'Mỗi hoạt động';
$string['perassignment'] = 'Mỗi bài tập';
$string['perchapter'] = 'Mỗi chương';
$string['percontentpiece'] = 'Mỗi phần nội dung';
$string['percourse'] = 'Mỗi khoá học';
$string['percourseonly'] = 'Chỉ mỗi khoá học';
$string['perday'] = 'Mỗi ngày';
$string['perdiscussion'] = 'Mỗi cuộc thảo luận';
$string['perforum'] = 'Mỗi diễn đàn';
$string['perhour'] = 'Mỗi giờ';
$string['permonth'] = 'Mỗi tháng';
$string['perpage'] = 'trang';
$string['perpagecolon'] = 'Mỗi trang:';
$string['perquiz'] = 'Mỗi bài kiểm tra';
$string['perweek'] = 'Mỗi tuần';
$string['pickaconditiontype'] = 'Chọn loại điều kiện';
$string['pkcerequired'] = 'Yêu cầu PKCE';
$string['pluginavailabilityxpdesc'] = 'Plugin này cho phép người hướng dẫn hạn chế quyền truy cập vào các hoạt động dựa trên cấp độ của học sinh.';
$string['pluginenrolxpdesc'] = 'Plugin này cho phép đăng ký tự động vào các khoá học dựa trên cấp độ của sinh viên trong khoá học khác.';
$string['pluginname'] = 'Tăng cấp XP';
$string['pluginnotenabled'] = 'Plugin \'{$a->name}\' ({$a->component}) chưa được bật.';
$string['pluginoutdated'] = 'Plugin \'{$a->name}\' ({$a->component}) đã lỗi thời, cần có phiên bản \'{$a->release}\'.';
$string['pluginshortcodesdesc'] = 'Plugin này cho phép người hướng dẫn tuỳ chỉnh tài liệu của họ bằng cách đưa các yếu tố liên quan đến XP (điểm, cấp độ, bảng xếp hạng, ...) vào nội dung cũng như ẩn hoặc hiển thị nội dung dựa trên cấp độ của học sinh.';
$string['pluginshortcodesrequiredtousefeature'] = 'Plugin [Shortcodes](https://docs.levelup.plus/xp/docs/getting-started/installation/recommends-plugins) phải được cài đặt và kích hoạt để sử dụng tính năng này.';
$string['pluginsoutofsync'] = '__Không tương thích với plugin XP!__

 Có vấn đề về tương thích giữa Tăng cấp XP và Tăng cấp XP+. Trong tương lai, Level Up XP+ sẽ tự động tắt nếu không tương thích. Để ngăn chặn điều này, vui lòng liên hệ với quản trị viên trang web của bạn. [Đọc thêm]({$a->url})';
$string['pluginxmaybeincompatible'] = 'Phiên bản {$a->name} ({$a->component}) này có thể không tương thích với Moodle {$a->version}.';
$string['points'] = 'Điểm';
$string['pointsintimelinker'] = 'mỗi';
$string['pointsperlevel'] = 'Điểm mỗi cấp';
$string['pointsrequired'] = 'Điểm yêu cầu';
$string['pointstoaward'] = 'Điểm để trao giải';
$string['pointstoaward_help'] = 'Số điểm được trao khi đáp ứng điều kiện.';
$string['popupnotificationmessage'] = 'Tin nhắn thông báo bật lên';
$string['popupnotificationmessagedesc'] = 'Thông báo tuỳ chọn hiển thị trong thông báo bật lên chúc mừng người dùng đã đạt được cấp độ.';
$string['potentialmoodleincompatibility'] = 'Khả năng không tương thích Moodle';
$string['previewpopupnotification'] = 'Xem trước thông báo';
$string['privacy:metadata:log'] = 'Lưu trữ nhật ký sự kiện';
$string['privacy:metadata:log:eventname'] = 'Tên sự kiện';
$string['privacy:metadata:log:reason'] = 'Lý do';
$string['privacy:metadata:log:subtype'] = 'Loại phụ của lý do.';
$string['privacy:metadata:log:time'] = 'Ngày xảy ra sự việc';
$string['privacy:metadata:log:userid'] = 'Người dùng đã đạt được điểm';
$string['privacy:metadata:log:xp'] = 'Số điểm được trao cho sự kiện';
$string['privacy:metadata:logs'] = 'Lưu trữ nhật ký điểm';
$string['privacy:metadata:prefintro'] = 'Ghi lại xem người dùng có bỏ qua phần giới thiệu của khối hay không';
$string['privacy:metadata:prefladderpagesize'] = 'Kích thước trang ưa thích của người dùng khi xem bảng xếp hạng';
$string['privacy:metadata:preflevelup'] = 'Ghi lại xem người dùng có thấy thông báo tăng cấp hay không';
$string['privacy:metadata:prefnotices'] = 'Ghi lại xem người dùng có đóng thông báo hỗ trợ hay không';
$string['privacy:metadata:prefseenpromo'] = 'Ghi lại thời điểm người dùng xem trang quảng cáo';
$string['privacy:metadata:xp'] = 'Lưu trữ điểm và cấp độ của người dùng';
$string['privacy:metadata:xp:lvl'] = 'Cấp độ của người dùng';
$string['privacy:metadata:xp:userid'] = 'Người dùng';
$string['privacy:metadata:xp:xp'] = 'Điểm của người dùng';
$string['privacy:path:addon'] = 'Tiện ích bổ sung';
$string['privacy:path:level'] = 'Cấp độ';
$string['privacy:path:logs'] = 'Nhật ký';
$string['privacy:path:userflags'] = 'Cờ người dùng';
$string['progress'] = 'Tiến độ';
$string['progressbar'] = 'Thanh tiến trình';
$string['promoaskadmin'] = 'Hỏi quản trị viên của bạn về Tăng cấp XP+.';
$string['promocheatguard'] = 'Bộ bảo vệ gian lận này không được thiết kế để bảo vệ các khung thời gian dài. Vui lòng xem xét nâng cấp lên <em>Tăng cấp XP+</em> để mở khoá các khung thời gian lớn hơn và các tính năng khác. <a href="{$a->url}">Đọc thêm tại đây</a>.';
$string['promocontactintro'] = 'Liên hệ với chúng tôi để biết thêm thông tin. Chúng tôi không cắn và chúng tôi trả lời nhanh chóng!';
$string['promocontactus'] = 'Hãy liên lạc';
$string['promoemailusat'] = 'Gửi email cho chúng tôi theo địa chỉ _levelup@branchup.tech_.';
$string['promoerrorsendingemail'] = 'Ôi! Chúng tôi không thể gửi tin nhắn... vui lòng gửi email trực tiếp cho chúng tôi theo địa chỉ: {$a}. Cảm ơn!';
$string['promogetnow'] = 'Nhận XP+';
$string['promoifpreferemailusat'] = 'Chết tiệt! Nếu bạn muốn, hãy gửi email trực tiếp cho chúng tôi theo địa chỉ _{$a}_.';
$string['promointro'] = 'Tăng cấp XP+ bổ sung thêm nhiều cách để trao điểm, kiểm soát nhiều hơn đối với bảng xếp hạng và phần thưởng, báo cáo tuỳ chỉnh và tích hợp với các hệ thống khác.';
$string['promointroinstalled'] = 'Tiện ích bổ sung Level Up XP+ đã được cài đặt trên hệ thống của bạn và tất cả các tính năng của nó đã được bật.';
$string['promorulesdidyouknow'] = 'Bạn có biết rằng với <em>Tăng cấp XP+</em>, học sinh có thể nhận được điểm cho <em>hoàn thành khoá học</em> và <em>hoạt động</em> hoặc thậm chí nhận được điểm theo <em>điểm</em> của họ? <a href="{$a->url}">Khám phá thêm tại đây</a>.';
$string['promoyourmessagewassent'] = 'Cảm ơn bạn, tin nhắn của bạn đã được gửi. Chúng tôi sẽ liên hệ lại với bạn trong thời gian ngắn.';
$string['property:action'] = 'Hành động sự kiện';
$string['property:component'] = 'Thành phần sự kiện';
$string['property:crud'] = 'CRUD sự kiện';
$string['property:eventname'] = 'Tên sự kiện';
$string['property:target'] = 'Mục tiêu sự kiện';
$string['provisionstates'] = 'Tự động cấp phép người dùng';
$string['provisionstates_desc'] = 'Theo mặc định, người dùng chỉ xuất hiện trong bảng xếp hạng (và báo cáo ở chế độ toàn trang) sau khi XP phát hiện ra họ. Cấp phép người dùng là một tính năng nâng cao tự động tạo các mục nhập cho những người dùng bị thiếu được xác định một cách lỏng lẻo theo vai trò của họ. Việc này được thực hiện định kỳ thông qua một tác vụ được lên lịch chạy hàng ngày theo mặc định. [Tìm hiểu thêm](https://docs.levelup.plus/xp/docs/automatic-user-provisioning)';
$string['questpromonotice'] = 'Đưa trò chơi lên một tầm cao mới, khám phá [Nhiệm vụ thăng cấp]({$a->questurl}).';
$string['questreleasenotice'] = 'Đưa trò chơi lên một tầm cao mới, khám phá **Nhiệm vụ thăng cấp** 🥳. Biến các khoá học của bạn thành **cuộc phiêu lưu thú vị**, tràn ngập **chiến lược tái tương tác** và **lễ kỷ niệm** 🤯! Hãy xem [trang web của Quest]({$a->questurl}) và [bài đăng giới thiệu tại đây]({$a->questblogurl}) của chúng tôi. 👈';
$string['quickeditpoints'] = 'Điểm chỉnh sửa nhanh';
$string['rank'] = 'Xếp hạng';
$string['ranked'] = 'Xếp hạng';
$string['ranking'] = 'Xếp hạng';
$string['ranking_help'] = 'Thứ hạng là vị trí tuyệt đối của người dùng hiện tại trong bảng xếp hạng. Thứ hạng tương đối là sự khác biệt về điểm kinh nghiệm giữa người dùng và hàng xóm của họ.';
$string['rawlogourl'] = 'URL biểu tượng thô';
$string['reallydeleteuserstate'] = 'Xoá người dùng chỉ hữu ích khi xoá họ khỏi bảng xếp hạng. Vì bất kỳ lý do nào khác, chúng tôi khuyên bạn nên đặt điểm của họ thành 0. Lưu ý rằng việc xoá chúng không ảnh hưởng đến khả năng kiếm điểm của họ trong tương lai.

 Điều quan trọng là khi sử dụng _Tăng cấp XP_ trên toàn trang web, việc xoá chúng sẽ khiến chúng biến mất khỏi báo cáo, trong trường hợp đó bạn sẽ không thể gán lại điểm cho chúng. Tuy nhiên, nếu bạn đang sử dụng _Tăng cấp XP_ cho mỗi khoá học, học viên vẫn có thể xuất hiện trong báo cáo nếu họ đã đăng ký khoá học.

 Bạn có thực sự muốn xoá điểm của người dùng này không?';
$string['reallydeleteuserstateandlogs'] = 'Việc xoá người dùng sẽ xoá họ khỏi bảng xếp hạng và xoá tất cả nhật ký liên quan của họ.

 Xoá nhật ký có thể cho phép người dùng kiếm lại điểm cho các hành động trước đó. Nếu mục đích của bạn chỉ là đặt lại điểm của họ, thì chúng tôi khuyên bạn nên đặt điểm của họ về 0. Lưu ý rằng việc xoá người dùng không ảnh hưởng đến khả năng kiếm điểm của họ trong tương lai.

 Điều quan trọng là khi sử dụng _Tăng cấp XP_ trên toàn trang web, việc xoá chúng sẽ khiến chúng biến mất khỏi báo cáo, trong trường hợp đó bạn sẽ không thể gán lại điểm cho chúng. Tuy nhiên, nếu bạn đang sử dụng _Tăng cấp XP_ cho mỗi khoá học, học viên vẫn có thể xuất hiện trong báo cáo nếu họ đã đăng ký khoá học.

 Bạn có thực sự muốn xoá điểm và nhật ký của người dùng này không?';
$string['reallyresetallcourselevelstodefaults'] = 'Bạn có chắc chắn muốn đặt lại cấp độ trong TẤT CẢ khoá học về cấp độ mặc định không? Hành động này không thể đảo ngược.';
$string['reallyresetallcoursessettingstodefaults'] = 'Bạn có chắc chắn muốn đặt lại TẤT CẢ các khoá học về cài đặt mặc định không? Hành động này không thể đảo ngược.';
$string['reallyresetallcoursestodefaults'] = 'Bạn có chắc chắn muốn đặt lại quy tắc trong TẤT CẢ khoá học về quy tắc mặc định không? Hành động này không thể đảo ngược.';
$string['reallyresetallcoursevisualstodefaults'] = 'Bạn có chắc chắn muốn giao diện mặc định của các cấp độ trong TẤT CẢ khoá học không? Hành động này không thể đảo ngược.';
$string['reallyresetcourselevelstodefaults'] = 'Bạn có chắc chắn muốn đặt lại các cấp độ về mức mặc định không? Hành động này không thể đảo ngược.';
$string['reallyresetcourserulestodefaults'] = 'Bạn có chắc chắn muốn đặt lại quy tắc về quy tắc mặc định không? Hành động này không thể đảo ngược.';
$string['reallyresetcoursevisualstodefaults'] = 'Bạn có chắc chắn muốn đặt lại giao diện của các cấp độ về giao diện mặc định không? Hành động này không thể đảo ngược.';
$string['reallyresetdata'] = 'Bạn có chắc chắn muốn đặt lại trình độ và điểm của mọi người trong khoá học này không? Hành động này không thể đảo ngược.';
$string['reallyresetgroupdata'] = 'Thực sự đặt lại cấp độ và điểm của mọi người trong nhóm này?';
$string['reallyreverttopluginsdefaults'] = 'Thực sự đặt lại các quy tắc mặc định về giá trị mặc định do plugin đề xuất? Hành động này không thể đảo ngược.';
$string['reason'] = 'Lý do';
$string['reasonactivityviewed'] = 'Hoạt động đã xem';
$string['reasonassignfeedbackread'] = 'Đã đọc phản hồi';
$string['reasonassignsubmitted'] = 'Bài tập đã được gửi';
$string['reasonchapterread'] = 'chương đọc';
$string['reasondatabaseentrycreated'] = 'Đã tạo mục nhập cơ sở dữ liệu';
$string['reasondiscussioncreated'] = 'Đã tạo cuộc thảo luận';
$string['reasondiscussionread'] = 'Đọc thảo luận';
$string['reasondiscussionrepliedto'] = 'Đã trả lời thảo luận';
$string['reasonfeedbackanswered'] = 'Đã trả lời phản hồi';
$string['reasonglossaryentrypublished'] = 'Mục thuật ngữ được xuất bản';
$string['reasonlessoncontentviewed'] = 'Nội dung bài học đã xem';
$string['reasonlessonendreached'] = 'Bài học đã kết thúc';
$string['reasonlessonstarted'] = 'Bài học bắt đầu';
$string['reasonquizattemptfinished'] = 'Đã hoàn thành bài kiểm tra';
$string['reasonquizattemptstarted'] = 'Đã bắt đầu thử bài kiểm tra';
$string['recentrewards'] = 'Phần thưởng gần đây';
$string['recommended'] = 'Được đề xuất';
$string['recommendedplugins'] = 'Các plugin được đề xuất';
$string['redirecturls'] = 'URL chuyển hướng';
$string['releasenotes'] = 'Ghi chú phát hành';
$string['remaining'] = 'còn lại';
$string['removeall'] = 'Xoá tất cả';
$string['removefilter'] = 'Xoá bộ lọc';
$string['repeatsallowed'] = 'Cho phép lặp lại';
$string['repetitionlimit'] = 'Giới hạn lặp lại';
$string['repetitionlimit_help'] = 'Giới hạn lặp lại xác định liệu người dùng có thể lặp lại các hành động tương tự và kiếm lại điểm hay không.

 Mục đích của giới hạn tái diễn là để ngăn chặn hành vi lạm dụng và khuyến khích sự tham gia rộng rãi hơn. Ví dụ: trong một diễn đàn, bạn có thể giới hạn số lần lặp lại một lần cho mỗi cuộc thảo luận.

 Áp dụng cả giới hạn tổng thể và giới hạn lặp lại. Khi đạt đến một trong hai giới hạn, sẽ không có điểm nào được trao.

 [Tìm hiểu thêm](https://docs.levelup.plus/xp/docs/action-rules/limits)';
$string['repetitionlimitdesc'] = 'Giới hạn lặp lại xác định thời điểm người dùng có thể lặp lại các hành động tương tự để kiếm lại điểm.';
$string['repetitionlimitset'] = 'Đã đặt giới hạn lặp lại';
$string['repetitiontimeframe'] = 'Khung thời gian lặp lại';
$string['reportisempty'] = 'Báo cáo trống, sinh viên vẫn chưa kiếm được điểm.';
$string['reportisemptyenrolstudents'] = 'Báo cáo trống, học viên đã đăng ký khoá học này chưa?';
$string['requires'] = 'Yêu cầu';
$string['requiresplugin'] = 'Yêu cầu plugin \'{$a->name}\' ({$a->component}).';
$string['resetallcoursessettingstodefaults'] = 'Hãy nhấp vào liên kết này để [đặt lại tất cả các khoá học về cài đặt mặc định]({$a->url}). Nếu bạn đã thực hiện bất kỳ thay đổi nào, chúng phải được lưu trước đó. Lưu ý rằng thao tác này sẽ ghi đè cài đặt của tất cả các khoá học và không thể hoàn tác được. Điều này không ảnh hưởng đến cấp độ, giao diện và quy tắc mặc định, để đặt lại những thứ đó, vui lòng xem trang quản trị tương ứng của chúng.';
$string['resetallcoursestodefaults'] = 'Đặt lại tất cả các khoá học về mặc định';
$string['resetallcoursestodefaultsintro'] = 'Nhấp vào nút bên dưới để đặt lại tất cả các khoá học về mặc định ở trên.';
$string['resetcoursedata'] = 'Đặt lại dữ liệu khoá học';
$string['resetcourserulestodefaults'] = 'Đặt lại quy tắc khoá học về mặc định';
$string['resetcourses'] = 'Đặt lại khoá học';
$string['resetgroupdata'] = 'Đặt lại dữ liệu nhóm';
$string['resetladderparticiptionofeveryone'] = 'Đặt lại trạng thái tham gia của mọi người';
$string['resetlevelstodefaults'] = 'Đặt lại cấp độ về mặc định';
$string['resettodefaults'] = 'Đặt lại về mặc định';
$string['resetvisualstodefaults'] = 'Đặt lại giao diện về mặc định';
$string['resultsfilteredforarule'] = 'Kết quả được lọc theo quy tắc.';
$string['resultsfilteredforn'] = 'Kết quả được lọc cho {$a}.';
$string['resultsfilteredforrulen'] = 'Kết quả được lọc theo quy tắc "{$a}".';
$string['reveal'] = 'Tiết lộ';
$string['reverttopluginsdefaults'] = 'Hoàn nguyên về mặc định của plugin';
$string['reverttopluginsdefaultsintro'] = 'Sử dụng nút bên dưới nếu bạn muốn hoàn nguyên các giá trị mặc định ở trên về mặc định của plugin. Điều này không ảnh hưởng đến các quy tắc trong các khoá học hiện có.';
$string['revokegrants'] = 'Thu hồi tài trợ';
$string['revokegrantsconfirm'] = 'Bạn có muốn thu hồi tất cả các khoản cấp cho ứng dụng khách OAuth này không? Người dùng có các khoản trợ cấp hiện tại sẽ cần phải uỷ quyền lại cho khách hàng này.';
$string['reward'] = 'Phần thưởng';
$string['riskdelete'] = 'Viết';
$string['riskpersonal'] = 'cá nhân';
$string['riskpersonal_desc'] = 'Có thể truy cập thông tin cá nhân về người dùng.';
$string['riskread'] = 'Đọc';
$string['risks'] = 'Rủi ro';
$string['riskwrite'] = 'Viết';
$string['rule'] = 'quy tắc';
$string['rule:contains'] = 'chứa';
$string['rule:eq'] = 'bằng với';
$string['rule:eqs'] = 'hoàn toàn bằng';
$string['rule:gt'] = 'lớn hơn';
$string['rule:gte'] = 'lớn hơn hoặc bằng';
$string['rule:lt'] = 'ít hơn';
$string['rule:lte'] = 'nhỏ hơn hoặc bằng';
$string['rule:regex'] = 'khớp với biểu thức chính quy';
$string['ruleadded'] = 'Điều kiện đã được thêm vào.';
$string['rulecm'] = 'Hoạt động hoặc tài nguyên';
$string['rulecm_help'] = 'Điều kiện này được đáp ứng khi sự kiện xảy ra trong hoạt động hoặc tài nguyên được chỉ định.';
$string['rulecmdesc'] = 'Hoạt động hoặc tài nguyên là \'{$a->contextname}\'.';
$string['rulecmdescwithcourse'] = 'Hoạt động hoặc tài nguyên là: \'{$a->contextname}\' trong \'{$a->coursename}\'.';
$string['rulecminfo'] = 'Điều kiện này yêu cầu hành động diễn ra trong một hoạt động hoặc tài nguyên cụ thể.';
$string['ruleevent'] = 'Sự kiện cụ thể';
$string['ruleeventdesc'] = 'Sự kiện là \'{$a->eventname}\'';
$string['ruleeventinfo'] = 'Chọn hành động mà người dùng phải thực hiện trong danh sách sự kiện được tuyển chọn.';
$string['rulefilterany'] = 'bất kỳ';
$string['rulefilteranycm'] = 'Bất kỳ hoạt động nào';
$string['rulefilteranycmdesc'] = 'Điều kiện này sẽ phù hợp với bất kỳ hoạt động nào.';
$string['rulefilteranycourse'] = 'Bất kỳ khoá học nào';
$string['rulefilteranycoursedesc'] = 'Điều kiện này sẽ phù hợp với bất kỳ khoá học nào.';
$string['rulefilteranydesc'] = 'Tình trạng này phù hợp với bất cứ điều gì.';
$string['rulefilteranysection'] = 'Bất kỳ phần nào';
$string['rulefilteranysectiondesc'] = 'Điều kiện này sẽ phù hợp với bất kỳ phần nào.';
$string['rulefiltercm'] = 'Hoạt động cụ thể';
$string['rulefiltercmdesc'] = 'Nhắm mục tiêu một hoạt động hoặc tài nguyên cụ thể trong khoá học.';
$string['rulefiltercmname'] = 'Tên hoạt động';
$string['rulefiltercmnamedesc'] = 'Điều kiện dựa trên tên của hoạt động.';
$string['rulefiltercmtag'] = 'Thẻ hoạt động';
$string['rulefiltercmtagdesc'] = 'Điều kiện này sẽ phù hợp nếu hoạt động có một thẻ cụ thể.';
$string['rulefiltercmtagfield'] = 'Tên thẻ';
$string['rulefiltercmtaghelp'] = 'Nhập tên thẻ chính xác như bạn sẽ nhập khi gắn thẻ hoạt động.';
$string['rulefilternone'] = 'không có gì';
$string['rulefiltersection'] = 'Phần cụ thể';
$string['rulefiltersectiondesc'] = 'Nhắm mục tiêu một phần cụ thể trong khoá học.';
$string['rulefilterthiscourse'] = 'Khoá học này';
$string['rulefilterthiscoursedesc'] = 'Nhắm mục tiêu khoá học hiện tại.';
$string['rulefilteryalreadyusedbyaction'] = 'Hành động này đã sử dụng điều kiện này và không thể thêm nhiều lần.';
$string['ruleproperty'] = 'Thuộc tính sự kiện';
$string['rulepropertydesc'] = 'Thuộc tính \'{$a->property}\' {$a->compare} \'{$a->value}\'.';
$string['rulepropertyinfo'] = 'Điều kiện này dành cho người dùng thành thạo có hiểu biết kỹ thuật về các sự kiện và đặc tính của chúng.';
$string['ruleset'] = 'Đặt điều kiện';
$string['ruleset:all'] = 'TẤT CẢ các điều kiện đều đúng';
$string['ruleset:any'] = 'MỌI điều kiện đều đúng';
$string['ruleset:none'] = 'KHÔNG có điều kiện nào là đúng';
$string['rulesetinfo'] = 'Kết hợp nhiều điều kiện thành một.';
$string['rulesformhelp'] = '<p>Plugin này đang sử dụng các sự kiện để quy điểm cho các hành động do học sinh thực hiện. Bạn có thể sử dụng biểu mẫu bên dưới để thêm quy tắc của riêng mình và xem các quy tắc mặc định.</p>
<p>Bạn nên kiểm tra <a href="{$a->log}">log</a> của plugin để xác định những sự kiện nào được kích hoạt khi bạn thực hiện các hành động trong khoá học và cũng để đọc thêm về chính các sự kiện: <a href="{$a->list}">danh sách tất cả các sự kiện</a>, <a href="{$a->doc}">tài liệu dành cho nhà phát triển</a>.</p>
<p>Cuối cùng, xin lưu ý rằng plugin luôn bỏ qua:
<ul>
<li>Các hành động được thực hiện bởi quản trị viên, khách hoặc người dùng chưa đăng nhập.</li>
<li>Các hành động được thực hiện bởi người dùng không có khả năng <em>block/xp:earnxp</em>.</li>
<li>Các hành động lặp đi lặp lại trong một khoảng thời gian ngắn, để ngăn chặn gian lận.</li>
<li>Các sự kiện được gắn cờ là <em>ẩn danh</em>, ví dụ: trong Phản hồi ẩn danh.</li>
<li>Và các sự kiện ở trình độ học vấn không bằng <em>Tham gia</em>.</li>
</ul>
</p>';
$string['rulesscope'] = 'Phạm vi';
$string['rulesscope_help'] = 'Phạm vi của các quy tắc xác định khi nào chúng được áp dụng.

 Các quy tắc có thể được tạo theo hai phạm vi: trên toàn trang web và dành riêng cho khoá học. Bất cứ khi nào có thể, các quy tắc dành riêng cho khoá học sẽ được đánh giá trước tiên, sau đó là các quy tắc trên toàn cơ sở. Cách tiếp cận này cho phép các nhà giáo dục tạo ra các quy tắc chung có thể áp dụng trên toàn bộ trang web (toàn bộ trang web) và sau đó điều chỉnh chúng cho từng khoá học.

 - Toàn bộ trang web: Các quy tắc này có hiệu lực trên toàn bộ trang web, ngoại trừ khi áp dụng các quy tắc dành riêng cho khoá học.
- Khoá học: Những quy tắc này chỉ được áp dụng trong một khoá học cụ thể. Họ có quyền ưu tiên hơn các quy tắc trên toàn trang web.
';
$string['ruletypeanswerfeedback'] = 'Trả lời câu hỏi phản hồi';
$string['ruletypeanswerfeedbackdesc'] = 'Khi người dùng trả lời các câu hỏi trong hoạt động phản hồi.';
$string['ruletypecmcompletion'] = 'Hoàn thành hoạt động';
$string['ruletypecmcompletiondesc'] = 'Điểm thưởng khi một hoạt động được đánh dấu là hoàn thành.';
$string['ruletypecoursecompletion'] = 'Hoàn thành khoá học';
$string['ruletypecoursecompletiondesc'] = 'Điểm thưởng khi một khoá học được đánh dấu là hoàn thành.';
$string['ruletypecreatedatabaseentry'] = 'Tạo một mục cơ sở dữ liệu';
$string['ruletypecreatedatabaseentrydesc'] = 'Khi người dùng tạo mục mới trong hoạt động cơ sở dữ liệu.';
$string['ruletypecreateforumdiscussion'] = 'Tạo diễn đàn thảo luận';
$string['ruletypecreateforumdiscussiondesc'] = 'Khi người dùng tạo một cuộc thảo luận mới trong hoạt động diễn đàn.';
$string['ruletypefinishquizattempt'] = 'Hoàn thành bài kiểm tra';
$string['ruletypefinishquizattemptdesc'] = 'Khi người dùng hoàn thành một bài kiểm tra.';
$string['ruletypeobtaincertificate'] = 'Nhận được chứng chỉ';
$string['ruletypeobtaincertificatedesc'] = 'Khi người dùng được cấp chứng chỉ khoá học.';
$string['ruletypepublishglossaryentry'] = 'Xuất bản một mục chú giải thuật ngữ';
$string['ruletypepublishglossaryentrydesc'] = 'Khi mục nhập thuật ngữ của người dùng được xuất bản.';
$string['ruletypereachlessonend'] = 'Đến cuối bài học';
$string['ruletypereachlessonenddesc'] = 'Khi người dùng kết thúc hoạt động của bài học.';
$string['ruletypereadassignfeedback'] = 'Đọc phản hồi bài tập';
$string['ruletypereadassignfeedbackdesc'] = 'Khi người dùng đọc phản hồi được cung cấp cho bài tập của họ.';
$string['ruletypereadchapter'] = 'Đọc chương';
$string['ruletypereadchapterdesc'] = 'Khi người dùng mở chương của hoạt động sách.';
$string['ruletypereadforumdiscussion'] = 'Đọc thảo luận diễn đàn';
$string['ruletypereadforumdiscussiondesc'] = 'Khi người dùng xem một cuộc thảo luận trong một hoạt động diễn đàn.';
$string['ruletypereplyforumdiscussion'] = 'Trả lời thảo luận diễn đàn';
$string['ruletypereplyforumdiscussiondesc'] = 'Khi người dùng đăng phản hồi cho một cuộc thảo luận trên diễn đàn.';
$string['ruletypesectioncompletion'] = 'Hoàn thành phần';
$string['ruletypesectioncompletiondesc'] = 'Khi tất cả các hoạt động trong một phần khoá học được đánh dấu là hoàn thành.';
$string['ruletypestartlesson'] = 'Bắt đầu bài học';
$string['ruletypestartlessondesc'] = 'Khi người dùng bắt đầu một hoạt động bài học.';
$string['ruletypestartquizattempt'] = 'Bắt đầu thử bài kiểm tra';
$string['ruletypestartquizattemptdesc'] = 'Khi người dùng bắt đầu thử làm một bài kiểm tra.';
$string['ruletypesubmitassignment'] = 'Gửi bài tập';
$string['ruletypesubmitassignmentdesc'] = 'Khi người dùng nộp bài tập.';
$string['ruletypeviewactivity'] = 'Xem hoạt động';
$string['ruletypeviewactivitydesc'] = 'Khi người dùng truy cập một trang trong một hoạt động.';
$string['ruletypeviewconsumecontent'] = 'Xem nội dung';
$string['ruletypeviewconsumecontentdesc'] = 'Nói một cách rộng rãi, khi người dùng xem bất kỳ loại nội dung nào.';
$string['ruletypeviewcourse'] = 'Xem trang khoá học';
$string['ruletypeviewcoursedesc'] = 'Khi người dùng truy cập vào trang khoá học.';
$string['ruletypeviewlessoncontent'] = 'Xem nội dung bài học';
$string['ruletypeviewlessoncontentdesc'] = 'Khi người dùng xem nội dung của một trang trong hoạt động bài học.';
$string['ruletypeviewproducecontent'] = 'Viết nội dung';
$string['ruletypeviewproducecontentdesc'] = 'Nói một cách rộng rãi, khi người dùng tạo bất kỳ loại nội dung nào.';
$string['searchandselectcourse'] = 'Tìm kiếm và chọn khoá học';
$string['searchandselectmodule'] = 'Tìm kiếm và chọn một hoạt động hoặc tài nguyên';
$string['selectcourse'] = 'Chọn khoá học';
$string['send'] = 'Gửi';
$string['setpoints'] = 'Đặt điểm';
$string['settingsoutdatedxppnotice'] = 'Nếu bạn nhìn thấy các cài đặt bên dưới, điều này có nghĩa là phiên bản XP+ lỗi thời đã được cài đặt. Vui lòng yêu cầu quản trị viên của bạn giải quyết vấn đề bằng cách cài đặt các phiên bản mới nhất.';
$string['shortcode:xpbadge'] = 'Huy hiệu phù hợp với cấp độ của người dùng hiện tại.';
$string['shortcode:xpiflevel'] = 'Hiển thị nội dung khi cấp độ của người dùng hiện tại phù hợp.';
$string['shortcode:xpiflevel_help'] = '
Tham khảo các ví dụ bên dưới để định dạng mã ngắn này. Khi một cấp độ được chỉ định nghiêm ngặt, nội dung sẽ được hiển thị bất kể các quy tắc khác.
Các quy tắc _lớn_ và _nhỏ hơn_ đều phải khớp nhau thì nội dung mới được hiển thị. Hãy cẩn thận vì điều đó đôi khi có thể khiến nội dung không bao giờ được hiển thị!
Lưu ý rằng giáo viên hoặc người dùng có khả năng chỉnh sửa sẽ luôn nhìn thấy mọi thứ.

 ```
[xpiflevel 1 3 5]
    Displayed if the user\'s level is exactly 1, 3 or 5.
[/xpiflevel]

[xpiflevel >3]
    Displayed if the user\'s level is greater than 3.
[/xpiflevel]

[xpiflevel >=3]
    Displayed if the user\'s level is greater or equal to 3.
[/xpiflevel]

[xpiflevel >=10 <20 30]
    Displayed if the user\'s level is greater or equal to 10 AND is strictly less than 20
    OR is exactly equal to 30.
[/xpiflevel]

[xpiflevel <=10 >=20]
    Never displayed because the user\'s level can never be less or equal to 10 AND more or equal to 20.
[/xpiflevel]
```

 Lưu ý rằng các mã ngắn này KHÔNG THỂ được lồng vào nhau.
';
$string['shortcode:xpladder'] = 'Hiển thị một phần của bảng xếp hạng.';
$string['shortcode:xpladder_help'] = '
 Theo mặc định, một phần bảng xếp hạng xung quanh người dùng hiện tại sẽ được hiển thị.

 ```
[xpladder]
```

 Để hiển thị 10 sinh viên đứng đầu thay vì hàng xóm của người dùng hiện tại, hãy đặt tham số `top`. Bạn có thể tuỳ ý thiết lập số lượng người dùng hiển thị như sau `top=20`.

 ```
[xpladder top]
[xpladder top=15]
```

 Một liên kết tới bảng xếp hạng đầy đủ sẽ tự động hiển thị bên dưới bảng, nếu bạn không muốn hiển thị liên kết đó, hãy thêm đối số `hidelink`.

 ```
[xpladder hidelink]
```

 Theo mặc định, bảng không bao gồm cột tiến trình hiển thị thanh tiến trình. Nếu cột như vậy đã được chọn trong các cột bổ sung trong cài đặt của bảng xếp hạng, bạn có thể sử dụng đối số `withprogress` để hiển thị cột đó.

 ```
[xpladder withprogress]
```

 Lưu ý rằng khi một khoá học sử dụng nhóm, bảng xếp hạng sẽ đoán tốt nhất nhóm nào sẽ hiển thị bảng xếp hạng.
';
$string['shortcode:xplevelname'] = 'Hiển thị tên cấp độ';
$string['shortcode:xplevelname_help'] = '
Theo mặc định, thẻ hiển thị tên cấp độ của người dùng hiện tại.
Ngoài ra, bạn có thể sử dụng đối số `level` để hiển thị tên của một cấp độ cụ thể.

 ```
[xplevelname]
[xplevelname level=5]
```

 Nếu đối số `level` được cung cấp và cấp độ không tồn tại thì sẽ không có gì được hiển thị.
';
$string['shortcode:xppoints'] = 'Hiển thị một số điểm được định dạng là điểm kinh nghiệm.';
$string['shortcode:xppoints_help'] = '
Theo mặc định, phần này hiển thị số điểm của người dùng hiện tại. Ngoài ra, bạn có thể chỉ định một số để ghi đè giá trị này.

 Kiểu dáng của các điểm sẽ phụ thuộc vào việc giá trị tuỳ ý được hiển thị hay điểm của người dùng hiện tại. Đối số `plain` có thể được sử dụng để xoá mọi kiểu dáng.

 ```
[xppoints]
[xppoints 500]
[xppoints 123 plain]
```
';
$string['shortcode:xpprogressbar'] = 'Thanh tiến trình của người dùng hiện tại hướng tới cấp độ tiếp theo.';
$string['shortcodeinactiveleaderboarddisabled'] = 'Bảng xếp hạng hiện bị vô hiệu hoá, mã ngắn sẽ không hoạt động. Bạn có thể bật bảng xếp hạng trong cài đặt của nó.';
$string['shortcodexpladderembedintro'] = 'Với mã ngắn sau, bảng xếp hạng có thể được nhúng ở bất kỳ đâu trên trang web này. Bạn có thể tìm thấy thêm các tuỳ chọn và thông tin trong [tài liệu](https://docs.levelup.plus/xp/docs/leaderboard-embed).';
$string['shortcodexpteamladderembedintro'] = 'Với mã ngắn sau, bảng xếp hạng có thể được nhúng ở bất kỳ đâu trên trang web này. Bạn có thể tìm thấy thêm các tuỳ chọn và thông tin trong [tài liệu](https://docs.levelup.plus/xp/docs/leaderboard-embed).';
$string['showcustomassistant'] = 'Hiển thị trợ lý tuỳ chỉnh';
$string['showcustomassistant_desc'] = 'Hiển thị hướng dẫn cho người dùng cách truy cập trợ lý AI tuỳ chỉnh được định cấu hình và quản lý bên ngoài Level Up XP.';
$string['signedinasxony'] = 'Đã đăng nhập với tên {$a->user} trên {$a->site}';
$string['sitewide'] = 'Toàn bộ trang web';
$string['sitewideonly'] = 'Chỉ trên toàn trang web';
$string['somefeaturesrequireotherplugins'] = 'Một số tính năng yêu cầu cài đặt thêm plugin.';
$string['someoneelse'] = 'Người khác';
$string['somethinghappened'] = 'Có chuyện gì đó đã xảy ra';
$string['source'] = 'Nguồn';
$string['sourceremoveallconfirm'] = 'Xoá tất cả các khoá học khỏi lựa chọn? Điều này sẽ làm giảm điểm của tất cả người tham gia ở đây xuống 0.';
$string['sourceremoveconfirm'] = 'Xoá khoá học này khỏi lựa chọn? Điểm từ khoá học này sẽ không còn được tính vào tổng số người tham gia tại đây.';
$string['sources'] = 'Nguồn';
$string['sourceurl'] = 'URL nguồn';
$string['taskadminnotices'] = 'Thông báo của quản trị viên';
$string['taskcollectionloggerpurge'] = 'Xoá nhật ký thu thập';
$string['taskstateprovisioner'] = 'Nhà cung cấp nhà nước';
$string['taskusagereport'] = 'Báo cáo sử dụng';
$string['teamleaderboard'] = 'Bảng xếp hạng đội';
$string['teamleaderboard_help'] = 'Bảng xếp hạng đội hiển thị thứ hạng của các đội dựa trên tổng số điểm tích lũy của các thành viên.

 Các đội có thể được tạo thành từ các nhóm khoá học hoặc nhóm. Các tuỳ chọn cũng phù hợp với các quy mô nhóm khác nhau.

 [Tìm hiểu thêm](https://docs.levelup.plus/xp/docs/how-to/setup-team-leaderboard/team-leaderboard?ref=blockxp_help)';
$string['teamleaderboardintro'] = 'Bảng xếp hạng đội là bảng xếp hạng các đội dựa trên số điểm của các thành viên';
$string['teams'] = 'Đội';
$string['thankyou'] = 'Cảm ơn bạn!';
$string['timebetweensameactions'] = 'Thời gian cần thiết giữa các hành động giống hệt nhau';
$string['timebetweensameactions_help'] = 'Thời gian tối thiểu cần thiết trước khi một hành động đã xảy ra trước đó được chấp nhận lại. Một hành động được coi là giống hệt nếu nó được đặt trong cùng bối cảnh và đối tượng, việc đọc một bài đăng trên diễn đàn sẽ được coi là giống hệt nếu đọc lại cùng một bài đăng. Khi giá trị này trống hoặc bằng 0 thì không áp dụng.';
$string['timeformaxactions'] = 'Khung thời gian tối đa. hành động';
$string['timeformaxactions_help'] = 'Khung thời gian (tính bằng giây) trong đó người dùng không được vượt quá số lượng hành động tối đa.';
$string['timeframe'] = 'Khung thời gian';
$string['timesallowed'] = 'Số lần cho phép';
$string['tinytimedays'] = '{$a}d';
$string['tinytimehours'] = '{$a} giờ';
$string['tinytimeminutes'] = '{$a}m';
$string['tinytimenow'] = 'bây giờ';
$string['tinytimeolderyearformat'] = '%b %Y';
$string['tinytimeseconds'] = '{$a} giây';
$string['tinytimeweeks'] = '{$a}w';
$string['tinytimewithinayearformat'] = '%b %e';
$string['tokenurl'] = 'URL mã thông báo';
$string['tool'] = 'Công cụ';
$string['total'] = 'Tổng cộng';
$string['tryme'] = 'Hãy thử tôi';
$string['type'] = 'loại';
$string['unavailable'] = 'Không có sẵn';
$string['unavailablebecause'] = 'Điều này không có sẵn do những điều sau đây:';
$string['undo'] = 'Hoàn tác';
$string['unknown'] = 'Không xác định';
$string['unknownactivitya'] = 'Hoạt động không xác định ({$a})';
$string['unknownbadgea'] = 'Huy hiệu không xác định ({$a})';
$string['unknownconditiona'] = 'Tình trạng không xác định ({$a})';
$string['unknowneventa'] = 'Sự kiện không xác định ({$a})';
$string['unknownsectiona'] = 'Phần không xác định ({$a})';
$string['unknowntypea'] = 'Loại không xác định ({$a})';
$string['unlimitedrepeats'] = 'Lặp lại không giới hạn';
$string['unlockfeaturewithxpplus'] = 'Tính năng này yêu cầu XP+. <a href="{$a}">Tìm hiểu thêm</a>';
$string['unstableversioninstalled'] = 'Đã cài đặt phiên bản không ổn định';
$string['unstableversioninstalledinfo'] = 'Phiên bản Level Up XP (block_xp) này vẫn đang được phát triển và được coi là không ổn định, vui lòng sử dụng bản phát hành chính thức.';
$string['updateandpreview'] = 'Cập nhật và xem trước';
$string['upgradetoaddmore'] = 'Đã đạt đến giới hạn.';
$string['upgradingplugins'] = 'Nâng cấp các plugin';
$string['urlaccessdeprecated'] = 'Quyền truy cập qua URL này không được dùng nữa, vui lòng cập nhật các liên kết của bạn.';
$string['usagereport'] = 'Chia sẻ báo cáo sử dụng';
$string['usagereport_desc'] = 'Định kỳ chia sẻ thông tin sử dụng ẩn danh với nhà phát triển plugin. Thông tin này sẽ giúp hiểu rõ hơn về cách sử dụng plugin và sẽ ảnh hưởng đến sự phát triển của nó. Thông tin được chia sẻ chứa thông tin cơ bản về trang Moodle (URL, phiên bản) và thông tin sử dụng plugin (số lượng người dùng kiếm được điểm, tổng quan về cài đặt, quy tắc được sử dụng, ...).';
$string['usealgo'] = 'Sử dụng thuật toán';
$string['usecustomlevelbadges'] = 'Sử dụng huy hiệu cấp độ tuỳ chỉnh';
$string['usecustomlevelbadges_help'] = 'Khi được đặt thành có, bạn phải cung cấp hình ảnh cho từng cấp độ.';
$string['usedefaultlimits'] = 'Sử dụng giới hạn mặc định';
$string['userladderparticipation'] = 'Tham gia bảng xếp hạng';
$string['userladderparticipation_help'] = 'Xác định xem người dùng hiện có tham gia vào bảng xếp hạng hay không. Điều này không ảnh hưởng đến bảng xếp hạng của đội.';
$string['userladderparticipationlocked'] = 'Khoá sự tham gia cho đến khi';
$string['userladderparticipationlocked_help'] = 'Ngày mà người dùng có thể tự do thay đổi sở thích tham gia của mình.';
$string['usingalgo'] = 'Sử dụng thuật toán';
$string['valid'] = 'hợp lệ';
$string['value'] = 'Giá trị';
$string['valuessaved'] = 'Các giá trị đã được lưu thành công.';
$string['viewas'] = 'Xem dưới dạng';
$string['viewlogs'] = 'Xem nhật ký';
$string['viewtheladder'] = 'Xem bậc thang';
$string['visitpagetoeditdefaultactionrules'] = 'Các quy tắc hành động hiện là cách được đề xuất để đặt quy tắc, hãy truy cập [trang này]({$a}) để tuỳ chỉnh các giá trị mặc định của chúng.';
$string['visualsintro'] = 'Tuỳ chỉnh hình thức của các cấp độ và ý nghĩa của các điểm.';
$string['wewillreplyat'] = 'Chúng tôi sẽ trả lời tại: _{$a}_.';
$string['when'] = 'Khi nào';
$string['wherearexpused'] = 'Điểm được theo dõi như thế nào?';
$string['wherearexpused_desc'] = 'Với "Trong các khoá học", người dùng kiếm được điểm và thăng cấp riêng biệt trong mỗi khoá học. Mỗi khoá học có bảng xếp hạng riêng. Với "Toàn trang web", số điểm kiếm được trên toàn bộ trang web sẽ đóng góp vào tổng số điểm và cấp độ cho mỗi người dùng, cùng với bảng xếp hạng trên toàn trang web. [Tìm hiểu thêm](https://docs.levelup.plus/xp/docs/getting-started/per-course-or-site)';
$string['whoops'] = 'Rất tiếc!';
$string['xp'] = 'Điểm kinh nghiệm';
$string['xp:addinstance'] = 'Thêm một khối mới';
$string['xp:earnxp'] = 'Tích điểm';
$string['xp:manage'] = 'Quản lý tất cả các khía cạnh của điểm kinh nghiệm';
$string['xp:myaddinstance'] = 'Thêm khối vào bảng điều khiển của tôi';
$string['xp:view'] = 'Xem khối và các trang liên quan của nó';
$string['xp:viewlogs'] = 'Xem nhật ký';
$string['xp:viewreport'] = 'Xem báo cáo';
$string['xpgaindisabled'] = 'Tính năng tăng điểm bị vô hiệu hoá';
$string['xpplusrequired'] = 'Cần có XP+';
$string['xppremiumrequired'] = 'Yêu cầu XP+ Premium';
$string['xppremiumrequiredforfeature'] = 'Tính năng này yêu cầu XP+ Premium.';
$string['xprequired'] = 'Cần có XP';
$string['xptogo'] = '[[{$a}]] đi';
$string['youleveledupexcl'] = 'Bạn đã lên cấp!';
$string['youreachedlevel'] = 'Bạn đã đạt đến cấp độ:';
$string['youreachedlevela'] = 'Bạn đã đạt đến cấp độ {$a}!';
$string['yourmessage'] = 'Tin nhắn của bạn';
$string['yourownrules'] = 'Quy tắc của riêng bạn';
