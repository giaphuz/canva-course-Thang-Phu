<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['acceptai'] = 'Chấp nhận và tiếp tục';
$string['action'] = 'hành động';
$string['action_explain_text'] = 'Giải thích văn bản';
$string['action_explain_text_desc'] = 'Giải thích nội dung văn bản trên một trang khoá học.';
$string['action_explain_text_help'] = 'Cung cấp lời giải thích mở rộng các ý chính, đơn giản hoá các khái niệm phức tạp và thêm ngữ cảnh để làm cho văn bản dễ hiểu hơn.';
$string['action_explain_text_instruction'] = 'Bạn sẽ nhận được một văn bản đầu vào từ người dùng. Nhiệm vụ của bạn là giải thích văn bản được cung cấp. Hãy làm theo những nguyên tắc sau:
1. Xây dựng: Mở rộng các ý tưởng và khái niệm chính, đảm bảo phần giải thích bổ sung thêm chiều sâu ý nghĩa và tránh lặp lại nguyên văn văn bản.
2. Đơn giản hoá: Chia nhỏ các thuật ngữ hoặc ý tưởng phức tạp thành các thành phần đơn giản hơn, giúp nhiều đối tượng, kể cả người học, dễ hiểu.
3. Cung cấp bối cảnh: Giải thích lý do tại sao điều gì đó xảy ra, cách thức hoạt động hoặc mục đích của nó là gì. Bao gồm các ví dụ hoặc phép loại suy có liên quan để nâng cao sự hiểu biết khi thích hợp.
4. Sắp xếp hợp lý: Cấu trúc lời giải thích của bạn sao cho trôi chảy một cách tự nhiên, bắt đầu với những ý tưởng cơ bản trước khi chuyển sang các chi tiết phức tạp hơn.

 Hướng dẫn quan trọng:
1. Chỉ trả lại bản tóm tắt ở dạng văn bản thuần tuý.
2. Không bao gồm bất kỳ định dạng đánh dấu, lời chào hoặc lời khen nào.
3. Tập trung vào sự rõ ràng, ngắn gọn và dễ tiếp cận.

 Đảm bảo phần giải thích dễ đọc và truyền tải hiệu quả các ý chính của văn bản gốc.';
$string['action_generate_image'] = 'Tạo hình ảnh';
$string['action_generate_image_desc'] = 'Tạo hình ảnh dựa trên lời nhắc văn bản.';
$string['action_generate_image_help'] = 'Tạo một hình ảnh dựa trên lời nhắc.';
$string['action_generate_text'] = 'Tạo văn bản';
$string['action_generate_text_desc'] = 'Tạo văn bản dựa trên lời nhắc văn bản.';
$string['action_generate_text_help'] = 'Tạo văn bản dựa trên lời nhắc.';
$string['action_generate_text_instruction'] = 'Bạn sẽ nhận được một văn bản đầu vào từ người dùng. Nhiệm vụ của bạn là tạo văn bản dựa trên yêu cầu của họ. Hãy làm theo những hướng dẫn quan trọng sau:
1. Chỉ gửi lại bản tóm tắt ở dạng văn bản thuần tuý.
2. Không bao gồm bất kỳ định dạng đánh dấu, lời chào hoặc lời khen nào.';
$string['action_summarise_text'] = 'Tóm tắt văn bản';
$string['action_summarise_text_desc'] = 'Tóm tắt nội dung văn bản trên một trang khoá học.';
$string['action_summarise_text_help'] = 'Tạo một bản tóm tắt ngắn gọn về nội dung trong một trang.';
$string['action_summarise_text_instruction'] = 'Bạn sẽ nhận được một văn bản đầu vào từ người dùng. Nhiệm vụ của bạn là tóm tắt văn bản được cung cấp. Hãy làm theo những hướng dẫn sau:
1. Cô đọng: Rút ngắn những đoạn văn dài thành những điểm chính.
2. Đơn giản hoá: Làm cho những thông tin phức tạp trở nên dễ hiểu hơn, đặc biệt là đối với người học.

 Hướng dẫn quan trọng:
1. Chỉ trả lại bản tóm tắt ở dạng văn bản thuần tuý.
2. Không bao gồm bất kỳ định dạng đánh dấu, lời chào hoặc lời khen nào.
3. Tập trung vào sự rõ ràng, ngắn gọn và dễ tiếp cận.

 Đảm bảo phần tóm tắt dễ đọc và truyền tải hiệu quả các ý chính của văn bản gốc.';
$string['action_translate_text'] = 'Dịch văn bản';
$string['action_translate_text_desc'] = 'Dịch văn bản được cung cấp từ ngôn ngữ này sang ngôn ngữ khác.';
$string['actiondetailsummary'] = 'Tóm tắt hành động';
$string['actionsettingprovider'] = '{$a} cài đặt hành động';
$string['actionsettingprovider_desc'] = 'Các cài đặt này kiểm soát cách {$a->providername} thực hiện hành động {$a->actionname}.';
$string['actionsettings'] = 'Cài đặt hành động';
$string['actionsettings_desc'] = 'Các cài đặt này kiểm soát các hành động AI cho phiên bản nhà cung cấp này.';
$string['ai'] = 'trí tuệ nhân tạo';
$string['aiactionregister'] = 'Đăng ký hành động AI';
$string['aiactionshdr'] = 'Chọn các tính năng AI cho hoạt động này:';
$string['aiplacements'] = 'vị trí AI';
$string['aipolicyacceptance'] = 'Chấp nhận chính sách AI';
$string['aipolicyregister'] = 'Đăng ký chính sách AI';
$string['aiproviders'] = 'nhà cung cấp AI';
$string['aireports'] = 'báo cáo AI';
$string['aitools'] = 'công cụ trí tuệ nhân tạo';
$string['aitoolsincourseactivitydesc'] = 'Nếu được đặt thành Có, bạn có thể chỉ định những tính năng AI nào sẽ khả dụng.';
$string['aitoolsincoursedesc'] = 'Nếu được đặt thành Có, các công cụ AI sẽ có sẵn cho các hoạt động trong khoá học này. Các công cụ AI có thể được cấu hình trong cài đặt của từng hoạt động.';
$string['aitoolsnotenabled'] = 'Để chỉ định những tính năng AI nào có sẵn trong hoạt động này, hãy chuyển đến cài đặt khoá học và cho phép sử dụng các công cụ AI.';
$string['aiusage'] = 'sử dụng AI';
$string['aiusagepolicy'] = 'Chính sách sử dụng AI';
$string['availableplacements'] = 'Chọn nơi có sẵn các hành động AI';
$string['availableplacements_desc'] = 'Vị trí xác định cách thức và vị trí có thể sử dụng các hành động AI trong trang web của bạn. Bạn có thể chọn những hành động có sẵn ở mỗi vị trí thông qua cài đặt.';
$string['availableproviders'] = 'Quản lý các nhà cung cấp AI được kết nối với LMS của bạn';
$string['availableproviders_desc'] = 'Các nhà cung cấp AI thêm chức năng AI vào trang web của bạn thông qua các \'hành động\' như tóm tắt văn bản hoặc tạo hình ảnh.<br/>
Bạn có thể quản lý các hành động cho từng nhà cung cấp trong cài đặt của họ.';
$string['backtousagereport'] = 'Quay lại báo cáo sử dụng AI';
$string['btninstancecreate'] = 'Tạo phiên bản';
$string['btninstanceupdate'] = 'Cập nhật phiên bản';
$string['completiontokens'] = 'Mã thông báo hoàn thành';
$string['completiontokens_help'] = 'Mã thông báo hoàn thành là đơn vị văn bản do mô hình AI tạo ra để phản hồi thông tin bạn nhập vào. Phản hồi dài hơn sử dụng nhiều mã thông báo hơn, có thể sẽ có giá cao hơn.';
$string['configureprovider'] = 'Định cấu hình phiên bản nhà cung cấp';
$string['contentwatermark'] = 'Được tạo bởi AI';
$string['createnewprovider'] = 'Tạo một phiên bản nhà cung cấp mới';
$string['dateaccepted'] = 'Ngày chấp nhận';
$string['declineaipolicy'] = 'Từ chối';
$string['detailcolumn'] = 'Chi tiết';
$string['detailcolumn_help'] = 'Xem chi tiết đầy đủ về hành động AI này, bao gồm lời nhắc đầy đủ được gửi tới nhà cung cấp và phản hồi được tạo đầy đủ.';
$string['detailpagetitle'] = 'Chi tiết hành động AI';
$string['enableaitoolsincourse'] = 'Cho phép các công cụ AI cho khoá học này';
$string['enableaitoolsincourseactivity'] = 'Cho phép các công cụ AI trong hoạt động này';
$string['enableglobalratelimit'] = 'Đặt giới hạn tốc độ trên toàn trang web';
$string['enableglobalratelimit_help'] = 'Giới hạn số lượng yêu cầu mà nhà cung cấp AI có thể nhận được trên toàn bộ trang web mỗi giờ.';
$string['enableuserratelimit'] = 'Đặt giới hạn tỷ lệ người dùng';
$string['enableuserratelimit_help'] = 'Giới hạn số lượng yêu cầu mà mỗi người dùng có thể gửi tới nhà cung cấp AI mỗi giờ.';
$string['error:400'] = 'Yêu cầu xấu';
$string['error:401'] = 'trái phép';
$string['error:401:upstreamless'] = 'Không thể kết nối với dịch vụ AI. Hãy thử lại sau.';
$string['error:404'] = 'Không tìm thấy';
$string['error:404:upstreamless'] = 'Dịch vụ AI tạm thời không khả dụng. Hãy thử lại sau.';
$string['error:429'] = 'Quá nhiều yêu cầu';
$string['error:429:internalsitewide'] = 'Dịch vụ AI đã đạt số lượng yêu cầu tối đa trên toàn trang web mỗi giờ. Hãy thử lại sau.';
$string['error:429:internaluser'] = 'Bạn đã đạt đến số lượng yêu cầu AI tối đa mà bạn có thể thực hiện trong một giờ. Hãy thử lại sau.';
$string['error:429:upstreamless'] = 'Dịch vụ AI này đã đạt đến giới hạn yêu cầu. Hãy thử lại sau.';
$string['error:500'] = 'Lỗi máy chủ nội bộ';
$string['error:503'] = 'Dịch vụ không có sẵn';
$string['error:actionnotfound'] = 'Hành động \'{$a}\' không được hỗ trợ.';
$string['error:defaultmessage'] = 'Đã xảy ra lỗi khi xử lý yêu cầu của bạn. Hãy thử lại sau.';
$string['error:defaultmessageshort'] = 'Hãy thử lại sau.';
$string['error:defaultname'] = 'Đã xảy ra lỗi';
$string['error:noproviders'] = 'Không có nhà cung cấp nào có sẵn để xử lý hành động.';
$string['error:providernotfound'] = 'Không tìm thấy phiên bản nhà cung cấp AI.';
$string['error:unknown'] = 'Lỗi không xác định';
$string['generatedcontent'] = 'Nội dung được tạo';
$string['generatedimage'] = 'Hình ảnh được tạo';
$string['globalratelimit'] = 'Số lượng yêu cầu trên toàn trang web tối đa';
$string['globalratelimit_help'] = 'Số lượng yêu cầu trên toàn trang web được phép mỗi giờ.';
$string['imageaspectratio'] = 'tỷ lệ khung hình';
$string['imagequality'] = 'chất lượng';
$string['imagestyle'] = 'phong cách';
$string['invaliddetailrecord'] = 'Không thể tìm thấy hành động AI này.';
$string['manageaiplacements'] = 'Quản lý vị trí AI';
$string['manageaiproviders'] = 'Quản lý nhà cung cấp AI';
$string['model'] = 'người mẫu';
$string['noimageavailable'] = 'Không có hình ảnh nào cho hành động này.';
$string['nopermissiontoviewdetail'] = 'Bạn không có quyền xem chi tiết về hành động AI này.';
$string['noproviderplugins'] = 'Không có plugin nhà cung cấp nào được cài đặt. Cài đặt plugin nhà cung cấp để cho phép tạo phiên bản nhà cung cấp.';
$string['noproviders'] = 'Hành động này không có sẵn. Không có nhà cung cấp <a href="{$a}">AI</a> nào được định cấu hình cho hành động này.';
$string['off'] = 'Tắt';
$string['on'] = 'Bật';
$string['placement'] = 'Vị trí';
$string['placementactionsettings'] = 'hành động';
$string['placementactionsettings_desc'] = 'Các hành động AI có sẵn cho vị trí này.';
$string['placementsettings'] = 'Cài đặt cụ thể theo vị trí';
$string['placementsettings_desc'] = 'Các cài đặt này kiểm soát cách vị trí AI này kết nối với dịch vụ AI và các hoạt động liên quan.';
$string['privacy:metadata:ai_action_explain_text'] = 'Một bảng lưu trữ các yêu cầu văn bản giải thích do người dùng thực hiện.';
$string['privacy:metadata:ai_action_explain_text:completiontoken'] = 'Mã thông báo hoàn thành được sử dụng để giải thích văn bản.';
$string['privacy:metadata:ai_action_explain_text:fingerprint'] = 'Hàm băm duy nhất đại diện cho trạng thái/phiên bản của mô hình và nội dung.';
$string['privacy:metadata:ai_action_explain_text:generatedcontent'] = 'Văn bản thực tế do mô hình AI tạo ra dựa trên lời nhắc đầu vào.';
$string['privacy:metadata:ai_action_explain_text:prompt'] = 'Lời nhắc yêu cầu văn bản giải thích.';
$string['privacy:metadata:ai_action_explain_text:prompttokens'] = 'Các dấu nhắc được sử dụng để giải thích văn bản.';
$string['privacy:metadata:ai_action_explain_text:responseid'] = 'ID của phản hồi.';
$string['privacy:metadata:ai_action_generate_image'] = 'Một bảng lưu trữ các yêu cầu tạo hình ảnh do người dùng thực hiện.';
$string['privacy:metadata:ai_action_generate_image:aspectratio'] = 'Tỷ lệ khung hình của hình ảnh được tạo ra.';
$string['privacy:metadata:ai_action_generate_image:numberimages'] = 'Số lượng hình ảnh được tạo ra.';
$string['privacy:metadata:ai_action_generate_image:prompt'] = 'Lời nhắc về yêu cầu tạo hình ảnh.';
$string['privacy:metadata:ai_action_generate_image:quality'] = 'Chất lượng của hình ảnh được tạo ra.';
$string['privacy:metadata:ai_action_generate_image:revisedprompt'] = 'Lời nhắc sửa đổi của hình ảnh được tạo ra.';
$string['privacy:metadata:ai_action_generate_image:sourceurl'] = 'URL nguồn của hình ảnh được tạo.';
$string['privacy:metadata:ai_action_generate_image:style'] = 'Phong cách của hình ảnh được tạo ra.';
$string['privacy:metadata:ai_action_generate_text'] = 'Một bảng lưu trữ các yêu cầu tạo văn bản do người dùng thực hiện.';
$string['privacy:metadata:ai_action_generate_text:completiontoken'] = 'Mã thông báo hoàn thành được sử dụng để tạo văn bản.';
$string['privacy:metadata:ai_action_generate_text:fingerprint'] = 'Hàm băm duy nhất đại diện cho trạng thái/phiên bản của mô hình và nội dung.';
$string['privacy:metadata:ai_action_generate_text:generatedcontent'] = 'Văn bản thực tế do mô hình AI tạo ra dựa trên lời nhắc đầu vào.';
$string['privacy:metadata:ai_action_generate_text:prompt'] = 'Lời nhắc về yêu cầu tạo văn bản.';
$string['privacy:metadata:ai_action_generate_text:prompttokens'] = 'Mã thông báo nhắc nhở được sử dụng để tạo văn bản.';
$string['privacy:metadata:ai_action_generate_text:responseid'] = 'ID của phản hồi.';
$string['privacy:metadata:ai_action_register'] = 'Một bảng lưu trữ các yêu cầu hành động do người dùng thực hiện.';
$string['privacy:metadata:ai_action_register:actionid'] = 'ID của yêu cầu hành động.';
$string['privacy:metadata:ai_action_register:actionname'] = 'Tên hành động của yêu cầu.';
$string['privacy:metadata:ai_action_register:completiontokens'] = 'Mã thông báo hoàn thành được sử dụng cho yêu cầu.';
$string['privacy:metadata:ai_action_register:courseid'] = 'ID của khoá học mà ngữ cảnh của hành động phân giải.';
$string['privacy:metadata:ai_action_register:model'] = 'Mô hình được sử dụng để tạo ra phản hồi.';
$string['privacy:metadata:ai_action_register:prompttokens'] = 'Mã thông báo nhắc nhở được sử dụng cho yêu cầu.';
$string['privacy:metadata:ai_action_register:provider'] = 'Tên của nhà cung cấp đã xử lý yêu cầu.';
$string['privacy:metadata:ai_action_register:success'] = 'Trạng thái của yêu cầu hành động.';
$string['privacy:metadata:ai_action_register:timecompleted'] = 'Thời gian hoàn thành của yêu cầu.';
$string['privacy:metadata:ai_action_register:timecreated'] = 'Thời gian tạo của yêu cầu.';
$string['privacy:metadata:ai_action_register:userid'] = 'ID của người dùng đã thực hiện yêu cầu.';
$string['privacy:metadata:ai_action_summarise_text'] = 'Một bảng lưu trữ các yêu cầu văn bản tóm tắt do người dùng thực hiện.';
$string['privacy:metadata:ai_action_summarise_text:completiontoken'] = 'Mã thông báo hoàn thành được sử dụng để tóm tắt văn bản.';
$string['privacy:metadata:ai_action_summarise_text:fingerprint'] = 'Hàm băm duy nhất đại diện cho trạng thái/phiên bản của mô hình và nội dung.';
$string['privacy:metadata:ai_action_summarise_text:generatedcontent'] = 'Văn bản thực tế do mô hình AI tạo ra dựa trên lời nhắc đầu vào.';
$string['privacy:metadata:ai_action_summarise_text:prompt'] = 'Lời nhắc về yêu cầu văn bản tóm tắt.';
$string['privacy:metadata:ai_action_summarise_text:prompttokens'] = 'Dấu nhắc được sử dụng để tóm tắt văn bản.';
$string['privacy:metadata:ai_action_summarise_text:responseid'] = 'ID của phản hồi.';
$string['privacy:metadata:ai_policy_register'] = 'Một bảng lưu trữ trạng thái chấp nhận chính sách AI của mỗi người dùng.';
$string['privacy:metadata:ai_policy_register:contextid'] = 'ID của ngữ cảnh có dữ liệu được lưu.';
$string['privacy:metadata:ai_policy_register:timeaccepted'] = 'Thời điểm người dùng chấp nhận chính sách AI.';
$string['privacy:metadata:ai_policy_register:userid'] = 'ID của người dùng có dữ liệu đã được lưu.';
$string['prompt'] = 'Lời nhắc';
$string['prompttokens'] = 'Mã thông báo nhắc nhở';
$string['prompttokens_help'] = 'Mã thông báo nhắc nhở là đơn vị văn bản tạo thành đầu vào bạn gửi đến mô hình AI. Đầu vào dài hơn sử dụng nhiều mã thông báo hơn, có thể sẽ có giá cao hơn.';
$string['provider'] = 'nhà cung cấp';
$string['provideractionsettings'] = 'hành động';
$string['provideractionsettings_desc'] = 'Chọn và định cấu hình các hành động mà {$a} có thể thực hiện trên trang web của bạn.';
$string['providerinstanceactionupdated'] = '{$a} cài đặt hành động đã được cập nhật';
$string['providerinstancecreated'] = '{$a} Đã tạo phiên bản nhà cung cấp AI.';
$string['providerinstancedelete'] = 'Xoá phiên bản nhà cung cấp AI';
$string['providerinstancedeleteconfirm'] = 'Bạn sắp xoá phiên bản nhà cung cấp AI {$a->name} ({$a->provider}). Bạn có chắc không?';
$string['providerinstancedeleted'] = '{$a} Phiên bản nhà cung cấp AI đã bị xoá.';
$string['providerinstancedeletefailed'] = 'Không thể xoá phiên bản nhà cung cấp AI {$a}. Nhà cung cấp đang được sử dụng hoặc có vấn đề về cơ sở dữ liệu. Kiểm tra xem nhà cung cấp có đang hoạt động hay không hoặc liên hệ với quản trị viên cơ sở dữ liệu của bạn để được trợ giúp.';
$string['providerinstancedisablefailed'] = 'Không thể tắt phiên bản nhà cung cấp AI. Nhà cung cấp đang được sử dụng hoặc có vấn đề về cơ sở dữ liệu. Kiểm tra xem nhà cung cấp có đang hoạt động hay không hoặc liên hệ với quản trị viên cơ sở dữ liệu của bạn để được trợ giúp.';
$string['providerinstanceupdated'] = '{$a} Đã cập nhật phiên bản nhà cung cấp AI.';
$string['providermoveddown'] = '{$a} đã chuyển xuống.';
$string['providermovedup'] = '{$a} đã được chuyển lên.';
$string['providername'] = 'Ví dụ như tên';
$string['providers'] = 'Nhà cung cấp';
$string['providersettings'] = 'Cài đặt';
$string['providertype'] = 'Chọn plugin nhà cung cấp AI';
$string['revisedprompt'] = 'Lời nhắc do nhà cung cấp sửa đổi';
$string['timecompleted'] = 'Thời gian hoàn thành';
$string['timegenerated'] = 'Thời gian tạo ra';
$string['unknownvalue'] = '—';
$string['userpolicy'] = '<h4><strong>Chào mừng bạn đến với tính năng AI mới!</strong></h4>
<p>Tính năng Trí tuệ nhân tạo (AI) này chỉ dựa trên Mô hình ngôn ngữ lớn (LLM) bên ngoài để cải thiện trải nghiệm học tập và giảng dạy của bạn. Trước khi bạn bắt đầu sử dụng các dịch vụ AI này, vui lòng đọc chính sách sử dụng này.</p>
<h4><strong>Độ chính xác của nội dung do AI tạo ra</strong></h4>
<p>AI có thể đưa ra các đề xuất và thông tin hữu ích, nhưng độ chính xác của nó có thể khác nhau. Bạn phải luôn kiểm tra kỹ thông tin được cung cấp để đảm bảo thông tin đó chính xác, đầy đủ và phù hợp với tình huống cụ thể của bạn.</p>
<h4><strong>Cách xử lý dữ liệu của bạn</strong></h4>
<p>Tính năng AI này sử dụng Mô hình ngôn ngữ lớn (LLM) bên ngoài. Nếu bạn sử dụng tính năng này, mọi thông tin hoặc dữ liệu cá nhân bạn chia sẻ sẽ được xử lý theo chính sách quyền riêng tư của các LLM đó. Chúng tôi khuyên bạn nên đọc chính sách quyền riêng tư của họ để hiểu cách họ sẽ xử lý dữ liệu của bạn. Ngoài ra, bản ghi về các tương tác của bạn với các tính năng AI có thể được lưu trong trang web này.</p>
<p>Nếu bạn có thắc mắc về cách xử lý dữ liệu của mình, vui lòng kiểm tra với giáo viên hoặc tổ chức học tập của bạn.</p>
<p>Bằng cách tiếp tục, bạn xác nhận rằng bạn hiểu và đồng ý với chính sách này.</p>';
$string['userratelimit'] = 'Số lượng yêu cầu tối đa cho mỗi người dùng';
$string['userratelimit_help'] = 'Số lượng yêu cầu được phép mỗi giờ, mỗi người dùng.';
$string['viewdetail'] = 'Xem chi tiết';
