<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['above'] = 'Ở trên';
$string['actions'] = 'hành động';
$string['appliesto'] = 'Áp dụng cho';
$string['backdrop'] = 'Hiển thị với phông nền';
$string['backdrop_help'] = 'Bạn có thể sử dụng phông nền để làm nổi bật phần trang mà bạn đang trỏ tới.

 Lưu ý: Phông nền không tương thích với một số phần của trang như thanh điều hướng.
';
$string['below'] = 'Dưới đây';
$string['block'] = 'Chặn';
$string['block_named'] = 'Khối có tên \'{$a}\'';
$string['cachedef_stepdata'] = 'Danh sách các bước tham quan của người dùng';
$string['cachedef_tourdata'] = 'Danh sách thông tin chuyến tham quan của người dùng đã bật được tìm nạp trên mỗi trang';
$string['confirmstepremovalquestion'] = 'Bạn có chắc chắn muốn xoá bước này không?';
$string['confirmstepremovaltitle'] = 'Xác nhận xoá bước';
$string['confirmtourremovalquestion'] = 'Bạn có chắc chắn muốn xoá chuyến tham quan này không?';
$string['confirmtourremovaltitle'] = 'Xác nhận xoá chuyến tham quan';
$string['content'] = 'Nội dung';
$string['content_heading'] = 'Nội dung';
$string['content_help'] = 'Nội dung mô tả bước này có thể được thêm dưới dạng văn bản thuần tuý, được đính kèm trong các thẻ đa ngôn ngữ (để sử dụng với bộ lọc nội dung đa ngôn ngữ) nếu được yêu cầu.';
$string['content_type'] = 'Loại nội dung';
$string['content_type_help'] = '* Thủ công - nội dung được nhập bằng trình soạn thảo văn bản
* ID chuỗi ngôn ngữ - ở định dạng chuỗi định danh, thành phần (không có khoảng trắng sau dấu phẩy)';
$string['content_type_langstring'] = 'ID chuỗi ngôn ngữ';
$string['content_type_manual'] = 'Hướng dẫn sử dụng';
$string['cssselector'] = 'Bộ chọn CSS';
$string['defaultvalue'] = 'Mặc định ({$a})';
$string['delay'] = 'Trì hoãn trước khi hiển thị bước';
$string['delay_help'] = 'Bạn có thể tuỳ ý chọn thêm độ trễ trước khi bước này được hiển thị.

 Độ trễ này tính bằng mili giây.';
$string['description'] = 'Mô tả';
$string['description_help'] = 'Mô tả chuyến tham quan có thể được thêm dưới dạng văn bản thuần tuý, kèm theo các thẻ đa ngôn ngữ (để sử dụng với bộ lọc nội dung đa ngôn ngữ) nếu được yêu cầu.

 Ngoài ra, ID chuỗi ngôn ngữ có thể được nhập vào định dạng định danh, thành phần (không có dấu ngoặc hoặc dấu cách sau dấu phẩy).';
$string['displaystepnumbers'] = 'Hiển thị số bước';
$string['displaystepnumbers_help'] = 'Có hiển thị số bước hay không, ví dụ: 1/4, 2/4, v.v. để biểu thị độ dài chuyến tham quan của người dùng.';
$string['done'] = 'Xong';
$string['duplicatetour'] = 'Chuyến tham quan trùng lặp';
$string['duplicatetour_name'] = '{$a} (bản sao)';
$string['editstep'] = 'Đang chỉnh sửa "{$a}"';
$string['enabled'] = 'Đã bật';
$string['endonesteptour'] = 'Hiểu rồi';
$string['endtour'] = 'Kết thúc chuyến tham quan';
$string['endtourlabel'] = 'Nhãn của nút kết thúc chuyến tham quan';
$string['endtourlabel_help'] = 'Bạn có thể tuỳ ý chỉ định nhãn tuỳ chỉnh cho nút kết thúc chuyến tham quan. Nhãn mặc định là \'Đã hiểu\' cho các chuyến tham quan một bước và \'Kết thúc chuyến tham quan\' cho các chuyến tham quan nhiều bước.

 Ngoài ra, ID chuỗi ngôn ngữ có thể được nhập vào định dạng định danh, thành phần (không có dấu ngoặc hoặc dấu cách sau dấu phẩy).';
$string['event_step_shown'] = 'Bước hiển thị';
$string['event_tour_ended'] = 'Chuyến tham quan đã kết thúc';
$string['event_tour_reset'] = 'Đặt lại chuyến tham quan';
$string['event_tour_started'] = 'Chuyến tham quan đã bắt đầu';
$string['exporttour'] = 'Tour xuất khẩu';
$string['filter_accessdate'] = 'Ngày truy cập';
$string['filter_accessdate_enabled'] = 'Bật bộ lọc ngày truy cập';
$string['filter_accessdate_enabled_help'] = 'Chỉ hiển thị chuyến tham quan cho người dùng mới hoặc người dùng đã truy cập trang web gần đây.';
$string['filter_category'] = 'Danh mục';
$string['filter_category_help'] = 'Hiển thị chuyến tham quan này trên các trang được liên kết với các khoá học trong danh mục đã chọn.';
$string['filter_course'] = 'Các khoá học đã chọn';
$string['filter_course_error_course_selection'] = 'Bạn phải chọn ít nhất một khoá học';
$string['filter_course_help'] = 'Tuỳ thuộc vào giá trị của bộ lọc Khoá học:

 * **Chỉ các khoá học đã chọn**: Hiển thị chuyến tham quan này trên các trang được liên kết với các khoá học đã chọn.
* **Tất cả các khoá học ngoại trừ đã chọn**: Không hiển thị chuyến tham quan này trên các trang được liên kết với các khoá học đã chọn.';
$string['filter_course_operator'] = 'Khoá học';
$string['filter_course_operator_all'] = 'Tất cả các khoá học';
$string['filter_course_operator_except'] = 'Tất cả các khoá học ngoại trừ được chọn';
$string['filter_course_operator_help'] = '
Chuyến tham quan có thể được cấu hình để chỉ xuất hiện trên một số khoá học nhất định.

 * **Tất cả các khoá học**: Hiển thị chuyến tham quan này bất kể khoá học nào.
* **Chỉ các khoá học đã chọn**: Chỉ hiển thị chuyến tham quan này trên các trang được liên kết với (các) khoá học đã chọn bên dưới.
* **Tất cả các khoá học ngoại trừ đã chọn**: Không hiển thị chuyến tham quan này trên các trang được liên kết với (các) khoá học đã chọn bên dưới.';
$string['filter_course_operator_select'] = 'Chỉ các khoá học được chọn';
$string['filter_courseformat'] = 'Định dạng khoá học';
$string['filter_courseformat_help'] = 'Hiển thị chuyến tham quan trên trang được liên kết với khoá học bằng định dạng khoá học đã chọn.';
$string['filter_cssselector'] = 'Bộ chọn CSS';
$string['filter_cssselector_help'] = 'Chỉ hiển thị chuyến tham quan khi tìm thấy bộ chọn CSS được chỉ định trên trang.';
$string['filter_date_account_creation'] = 'Ngày tạo tài khoản người dùng trong vòng';
$string['filter_date_first_login'] = 'Ngày truy cập đầu tiên của người dùng trong vòng';
$string['filter_date_last_login'] = 'Ngày truy cập cuối cùng của người dùng trong vòng';
$string['filter_exclude_category'] = 'Loại trừ danh mục';
$string['filter_exclude_category_help'] = 'Không hiển thị chuyến tham quan này trên các trang được liên kết với các danh mục khoá học đã chọn.

 Nếu bạn chọn danh mục chính, các danh mục phụ liên quan sẽ tự động được chọn và không thể chọn riêng lẻ.

 Bỏ chọn danh mục chính để chọn lại danh mục phụ.';
$string['filter_header'] = 'Bộ lọc chuyến tham quan';
$string['filter_help'] = 'Chọn các điều kiện mà chuyến tham quan sẽ được hiển thị. Tất cả các bộ lọc phải phù hợp để hiển thị chuyến tham quan cho người dùng.';
$string['filter_role'] = 'Vai trò';
$string['filter_role_help'] = 'Chuyến tham quan có thể bị hạn chế đối với những người dùng có vai trò đã chọn trong bối cảnh chuyến tham quan được hiển thị. Ví dụ: việc hạn chế chuyến tham quan Trang tổng quan đối với những người dùng có vai trò là sinh viên sẽ không có tác dụng nếu người dùng có vai trò là sinh viên trong một khoá học (như thường lệ). Chuyến tham quan Trang tổng quan chỉ có thể được giới hạn ở những người dùng có vai trò hệ thống.';
$string['filter_theme'] = 'chủ đề';
$string['filter_theme_help'] = 'Hiển thị chuyến tham quan khi người dùng đang sử dụng một trong các chủ đề đã chọn.';
$string['importtour'] = 'Tour du lịch nhập khẩu';
$string['invalid_lang_id'] = 'ID chuỗi ngôn ngữ không hợp lệ';
$string['left'] = 'trái';
$string['modifyshippedtourwarning'] = 'Đây là chuyến tham quan dành cho người dùng được thực hiện cùng với Moodle. Mọi sửa đổi bạn thực hiện có thể bị ghi đè trong quá trình nâng cấp trang web tiếp theo của bạn.';
$string['moodle_language_identifier'] = 'ID chuỗi ngôn ngữ';
$string['movestepdown'] = 'Di chuyển bước xuống';
$string['movestepup'] = 'Tiến bước lên';
$string['movetourdown'] = 'Di chuyển chuyến tham quan xuống';
$string['movetourup'] = 'Di chuyển chuyến tham quan lên';
$string['name'] = 'Tên';
$string['name_help'] = 'Tên của chuyến tham quan có thể được thêm dưới dạng văn bản thuần tuý, kèm theo các thẻ đa ngôn ngữ (để sử dụng với bộ lọc nội dung đa ngôn ngữ) nếu được yêu cầu.

 Ngoài ra, ID chuỗi ngôn ngữ có thể được nhập vào định dạng định danh, thành phần (không có dấu ngoặc hoặc dấu cách sau dấu phẩy).';
$string['newstep'] = 'Bước mới';
$string['newtour'] = 'Tạo chuyến tham quan mới';
$string['next'] = 'Tiếp theo';
$string['nextstep_sequence'] = 'Tiếp theo ({$a->position}/{$a->total})';
$string['options_heading'] = 'Tuỳ chọn';
$string['orphan'] = 'Hiển thị nếu không tìm thấy mục tiêu';
$string['orphan_help'] = 'Hiển thị bước nếu không thể tìm thấy mục tiêu trên trang.';
$string['pathmatch'] = 'Áp dụng cho kết quả khớp URL';
$string['pathmatch_help'] = 'Chuyến tham quan sẽ được hiển thị trên bất kỳ trang nào có URL khớp với giá trị này.

 Bạn có thể sử dụng ký tự % làm ký tự đại diện để có ý nghĩa gì đó.
Một số giá trị ví dụ bao gồm:

 * /my/% - để khớp với Trang tổng quan
* /course/view.php?id=2 - để khớp với một khoá học cụ thể
* /mod/forum/view.php% - để khớp với danh sách thảo luận diễn đàn
* /user/profile.php% - để khớp với trang hồ sơ người dùng

 Nếu bạn muốn hiển thị chuyến tham quan trên trang chủ, bạn có thể sử dụng giá trị: "FRONTPAGE".';
$string['pausetour'] = 'Tạm dừng';
$string['placement'] = 'Vị trí';
$string['placement_help'] = 'Một bậc thang có thể được đặt phía trên, phía dưới, bên trái hoặc bên phải mục tiêu. Nên sử dụng mức trên hoặc dưới vì những mức này sẽ điều chỉnh tốt hơn cho màn hình trên thiết bị di động.

 Nếu bước này không vừa trên một trang cụ thể ở vị trí được chỉ định, nó sẽ tự động được đặt ở nơi khác.';
$string['pluginname'] = 'Tham quan người dùng';
$string['privacy:metadata:preference:completed'] = 'Thời gian cuối cùng người dùng hoàn thành chuyến tham quan của người dùng.';
$string['privacy:metadata:preference:requested'] = 'Thời gian lần cuối cùng người dùng yêu cầu chuyến tham quan người dùng theo cách thủ công.';
$string['privacy:request:preference:completed'] = 'Lần cuối cùng bạn đánh dấu chuyến tham quan người dùng "{$a->name}" là đã hoàn thành vào {$a->time}';
$string['privacy:request:preference:requested'] = 'Lần cuối cùng bạn yêu cầu chuyến tham quan người dùng "{$a->name}" là vào {$a->time}';
$string['reflex'] = 'Tiếp tục nhấp chuột';
$string['reflex_help'] = 'Tiến hành bước tiếp theo khi mục tiêu được nhấp vào.';
$string['resettouronpage'] = 'Đặt lại chuyến tham quan của người dùng trên trang này';
$string['resumetour'] = 'Tiếp tục';
$string['right'] = 'Đúng';
$string['select_block'] = 'Chọn một khối';
$string['selector_defaulttitle'] = 'Nhập tiêu đề mô tả';
$string['selectordisplayname'] = 'Bộ chọn CSS khớp với \'{$a}\'';
$string['selecttype'] = 'Chọn loại bước';
$string['sharedtourslink'] = 'Kho lưu trữ chuyến tham quan';
$string['showtoureachtime'] = 'mỗi lần một bộ lọc phù hợp với nó';
$string['showtouruntilcomplete'] = 'cho đến khi nó được đóng lại';
$string['showtourwhen'] = 'Hiển thị chuyến tham quan';
$string['skip'] = 'Bỏ qua';
$string['skip_tour'] = 'Bỏ qua chuyến tham quan';
$string['target'] = 'Mục tiêu';
$string['target_block'] = 'Chặn';
$string['target_heading'] = 'Mục tiêu bước';
$string['target_selector'] = 'Bộ chọn';
$string['target_selector_targetvalue'] = 'Bộ chọn CSS';
$string['target_selector_targetvalue_help'] = 'Bộ chọn CSS có thể được sử dụng để nhắm mục tiêu hầu hết mọi thành phần trên trang. Bạn có thể dễ dàng tìm thấy bộ chọn thích hợp bằng cách sử dụng các công cụ dành cho nhà phát triển cho trình duyệt web của mình.';
$string['target_unattached'] = 'Hiển thị ở giữa trang';
$string['targettype'] = 'Loại mục tiêu';
$string['targettype_help'] = 'Mỗi bước được liên kết với một phần của trang - mục tiêu. Các loại mục tiêu là:

 * Khối - để hiển thị một bước bên cạnh một khối được chỉ định
* Bộ chọn CSS - để xác định chính xác vùng mục tiêu bằng CSS
* Hiển thị ở giữa trang - cho một bước không cần liên kết với một phần cụ thể của trang';
$string['title'] = 'Tiêu đề';
$string['title_help'] = 'Tiêu đề của một bước có thể được thêm dưới dạng văn bản thuần tuý, kèm theo các thẻ đa ngôn ngữ (để sử dụng với bộ lọc nội dung đa ngôn ngữ) nếu được yêu cầu.

 Ngoài ra, ID chuỗi ngôn ngữ có thể được nhập vào định dạng định danh, thành phần (không có dấu ngoặc hoặc dấu cách sau dấu phẩy).';
$string['tour1_content_addingblocks'] = 'Trên thực tế, hãy suy nghĩ cẩn thận về việc đưa bất kỳ khối nào vào trang của bạn. Các khối không được hiển thị trong ứng dụng Moodle, do đó, theo nguyên tắc chung, sẽ tốt hơn nhiều nếu đảm bảo trang web của bạn hoạt động tốt mà không có bất kỳ khối nào.';
$string['tour1_content_blockregion'] = 'Vẫn còn một khu vực khối ở đây. Chúng tôi khuyên bạn nên xoá hoàn toàn các khối Điều hướng và Quản trị vì tất cả chức năng đều nằm ở nơi khác trong chủ đề Boost.';
$string['tour1_content_customisation'] = 'Để tuỳ chỉnh giao diện trang web của bạn và trang chủ trang web, hãy sử dụng menu cài đặt ở góc của tiêu đề này. Hãy thử bật tính năng chỉnh sửa ngay bây giờ.';
$string['tour1_content_end'] = 'Đây là phần cuối của chuyến tham quan người dùng của bạn. Nó sẽ không hiển thị lại trừ khi bạn đặt lại bằng liên kết ở chân trang. Là quản trị viên, bạn cũng có thể tạo các chuyến tham quan của riêng mình như thế này!';
$string['tour1_content_navigation'] = 'Điều hướng chính hiện được thực hiện thông qua ngăn điều hướng này. Nội dung cập nhật tuỳ thuộc vào vị trí của bạn trong trang web. Sử dụng nút ở trên cùng để ẩn hoặc hiển thị nó.';
$string['tour1_content_welcome'] = 'Chào mừng đến với chủ đề Boost. Nếu bạn đã nâng cấp từ phiên bản cũ hơn, bạn có thể thấy một số điều hơi khác với chủ đề này.';
$string['tour1_title_addingblocks'] = 'Thêm khối';
$string['tour1_title_blockregion'] = 'Khối vùng';
$string['tour1_title_customisation'] = 'Tuỳ chỉnh';
$string['tour1_title_end'] = 'Kết thúc chuyến tham quan';
$string['tour1_title_navigation'] = 'Điều hướng';
$string['tour1_title_welcome'] = 'Chào mừng';
$string['tour2_content_addblock'] = 'Nếu bật tính năng chỉnh sửa, bạn có thể thêm các khối từ ngăn điều hướng. Tuy nhiên, hãy suy nghĩ cẩn thận về việc đưa bất kỳ khối nào vào trang của bạn. Các khối không được hiển thị trong ứng dụng Moodle, vì vậy để có trải nghiệm người dùng tốt nhất, tốt hơn là đảm bảo khoá học của bạn hoạt động tốt mà không có bất kỳ khối nào.';
$string['tour2_content_addingblocks'] = 'Bạn có thể thêm khối vào trang này bằng nút này. Tuy nhiên, hãy suy nghĩ cẩn thận về việc đưa bất kỳ khối nào vào trang của bạn. Các khối không được hiển thị trong ứng dụng Moodle, vì vậy để có trải nghiệm người dùng tốt nhất, tốt hơn là đảm bảo khoá học của bạn hoạt động tốt mà không có bất kỳ khối nào.';
$string['tour2_content_customisation'] = 'Để thay đổi bất kỳ cài đặt khoá học nào, hãy sử dụng menu cài đặt ở góc của tiêu đề này. Bạn cũng sẽ tìm thấy menu cài đặt tương tự trên trang chủ của mọi hoạt động. Hãy thử bật tính năng chỉnh sửa ngay bây giờ.';
$string['tour2_content_end'] = 'Đây là phần cuối của chuyến tham quan người dùng của bạn. Nó sẽ không hiển thị lại trừ khi bạn đặt lại bằng liên kết ở chân trang. Quản trị viên trang web cũng có thể tạo thêm các chuyến tham quan cho trang web này nếu được yêu cầu.';
$string['tour2_content_navigation'] = 'Việc điều hướng hiện được thực hiện thông qua ngăn điều hướng này. Sử dụng nút ở trên cùng để ẩn hoặc hiển thị nó. Bạn sẽ thấy có các liên kết cho các phần trong khoá học của bạn.';
$string['tour2_content_opendrawer'] = 'Hãy thử mở ngăn điều hướng ngay bây giờ.';
$string['tour2_content_participants'] = 'Xem người tham gia tại đây. Đây cũng là nơi bạn có thể thêm hoặc xoá học sinh.';
$string['tour2_content_welcome'] = 'Chào mừng đến với chủ đề Boost. Nếu trang web của bạn đã được nâng cấp từ phiên bản cũ hơn, bạn có thể thấy mọi thứ trông hơi khác ở đây trên trang khoá học.';
$string['tour2_title_addblock'] = 'Thêm một khối';
$string['tour2_title_addingblocks'] = 'Thêm khối';
$string['tour2_title_customisation'] = 'Tuỳ chỉnh';
$string['tour2_title_end'] = 'Kết thúc chuyến tham quan';
$string['tour2_title_navigation'] = 'Điều hướng';
$string['tour2_title_opendrawer'] = 'Mở ngăn điều hướng';
$string['tour2_title_participants'] = 'Người tham gia khoá học';
$string['tour2_title_welcome'] = 'Chào mừng';
$string['tour3_content_dashboard'] = 'Trang tổng quan mới của bạn có nhiều tính năng giúp bạn dễ dàng truy cập những thông tin quan trọng nhất đối với bạn.';
$string['tour3_content_displayoptions'] = 'Các khoá học có thể được sắp xếp theo tên khoá học, tên viết tắt của khoá học hoặc ngày truy cập cuối cùng.

 Bạn cũng có thể chọn hiển thị các khoá học trong danh sách, với thông tin tóm tắt hoặc chế độ xem \'thẻ\' mặc định.';
$string['tour3_content_overview'] = 'Khối tổng quan về Khoá học hiển thị tất cả các khoá học mà bạn đã đăng ký.

 Bạn có thể chọn hiển thị các khoá học hiện đang diễn ra, trong quá khứ hoặc tương lai hoặc các khoá học mà bạn đã gắn dấu sao.';
$string['tour3_content_recentcourses'] = 'Khối khoá học được truy cập gần đây hiển thị các khoá học mà bạn truy cập lần cuối, cho phép bạn quay lại ngay.';
$string['tour3_content_starring'] = 'Bạn có thể chọn gắn dấu sao cho một khoá học để làm nổi bật khoá học đó hoặc ẩn một khoá học không còn quan trọng đối với bạn nữa.

 Những hành động này chỉ ảnh hưởng đến tầm nhìn của bạn.

 Bạn cũng có thể chọn hiển thị các khoá học trong danh sách hoặc với thông tin tóm tắt hoặc chế độ xem \'thẻ\' mặc định.';
$string['tour3_content_timeline'] = 'Khối Dòng thời gian hiển thị các sự kiện quan trọng sắp tới của bạn.

 Bạn có thể chọn hiển thị các hoạt động trong tuần, tháng tiếp theo hoặc xa hơn trong tương lai.

 Bạn cũng có thể hiển thị các mục quá hạn.';
$string['tour3_title_dashboard'] = 'Trang tổng quan của bạn';
$string['tour3_title_displayoptions'] = 'Tuỳ chọn hiển thị';
$string['tour3_title_overview'] = 'Tổng quan về khoá học';
$string['tour3_title_recentcourses'] = 'Các khoá học được truy cập gần đây';
$string['tour3_title_starring'] = 'Gắn dấu sao và ẩn các khoá học';
$string['tour3_title_timeline'] = 'Khối dòng thời gian';
$string['tour4_content_groupconvo'] = 'Nếu bạn là thành viên của một nhóm đã bật tính năng nhắn tin nhóm, bạn sẽ thấy các cuộc trò chuyện nhóm tại đây.

 Cuộc trò chuyện nhóm trong khoá học cho phép bạn tương tác với những người khác trong nhóm của mình ở một địa điểm riêng tư và thuận tiện.';
$string['tour4_content_icon'] = 'Bạn có thể truy cập tin nhắn của mình từ bất kỳ trang nào bằng biểu tượng này.

 Nếu bạn có tin nhắn chưa đọc, số lượng tin nhắn chưa đọc cũng sẽ hiển thị ở đây.

 Nhấp vào biểu tượng để mở ngăn nhắn tin và tiếp tục chuyến tham quan.';
$string['tour4_content_messaging'] = 'Các tính năng nhắn tin mới bao gồm nhắn tin nhóm trong một khoá học và kiểm soát tốt hơn những ai có thể nhắn tin cho bạn.';
$string['tour4_content_settings'] = 'Bạn có thể truy cập cài đặt nhắn tin của mình thông qua biểu tượng răng cưa. Cài đặt quyền riêng tư mới cho phép bạn hạn chế những người có thể nhắn tin cho bạn.';
$string['tour4_content_starred'] = 'Bạn có thể chọn gắn dấu sao cho các cuộc trò chuyện cụ thể để dễ tìm thấy chúng hơn.';
$string['tour4_title_groupconvo'] = 'Tin nhắn nhóm';
$string['tour4_title_icon'] = 'Nhắn tin';
$string['tour4_title_messaging'] = 'Giao diện nhắn tin mới';
$string['tour4_title_settings'] = 'Cài đặt nhắn tin';
$string['tour4_title_starred'] = 'Được gắn dấu sao';
$string['tour_activityinfo_activity_student_content'] = 'Ngày hoạt động cộng với những việc cần làm để hoàn thành hoạt động được hiển thị trên trang hoạt động.';
$string['tour_activityinfo_activity_student_title'] = 'Mới: Thông tin hoạt động';
$string['tour_activityinfo_activity_teacher_content'] = 'Ngày hoạt động và điều kiện hoàn thành hiện được hiển thị cho sinh viên trên mỗi trang hoạt động (và tuỳ chọn trên trang khoá học).

 Đối với các hoạt động yêu cầu học sinh đánh dấu thủ công một hoạt động là đã hoàn thành, nút \'Đánh dấu là xong\' sẽ hiển thị trên trang hoạt động.';
$string['tour_activityinfo_activity_teacher_title'] = 'Mới: Thông tin hoạt động';
$string['tour_activityinfo_course_student_content'] = 'Ngày hoạt động và/hoặc những việc cần làm để hoàn thành hoạt động được hiển thị trên trang khoá học.';
$string['tour_activityinfo_course_student_title'] = 'Mới: Thông tin hoạt động';
$string['tour_activityinfo_course_teacher_content'] = 'Cài đặt khoá học mới \'Hiển thị điều kiện hoàn thành\' và \'Hiển thị ngày hoạt động\' cho phép bạn chọn xem điều kiện hoàn thành hoạt động (nếu được đặt) và/hoặc ngày có hiển thị cho học viên trên trang khoá học hay không.';
$string['tour_activityinfo_course_teacher_title'] = 'Mới: Thông tin hoạt động';
$string['tour_final_step_content'] = 'Đây là phần cuối của chuyến tham quan người dùng của bạn. Nó sẽ không hiển thị lại trừ khi bạn đặt lại bằng liên kết ở chân trang.';
$string['tour_final_step_title'] = 'Kết thúc chuyến tham quan';
$string['tour_gradebook_action_content'] = '<div class="text-center">@@PIXICON::tour/tour_grader_report_action_menu::tool_usertours@@</div>Sắp xếp các cột và chọn cột sẽ hiển thị. Trong chế độ Chỉnh sửa, sử dụng phím tắt này để truy cập các tác vụ thường xuyên liên quan đến xem và chỉnh sửa các mục điểm.';
$string['tour_gradebook_action_title'] = 'Liên kết nhanh đến hành động';
$string['tour_gradebook_filter_content'] = '<div class="text-center">@@PIXICON::tour/tour_grader_report_initials::tool_usertours@@</div>Lọc học sinh theo tên viết tắt của họ hoặc tên của họ.';
$string['tour_gradebook_filter_title'] = 'Lọc theo tên';
$string['tour_gradebook_search_content'] = '<div class="text-center">@@PIXICON::tour/tour_grader_report_search::tool_usertours@@</div>Sử dụng hộp tìm kiếm để nhanh chóng tìm thấy những học sinh cụ thể.';
$string['tour_gradebook_search_title'] = 'Tìm kiếm sinh viên dễ dàng';
$string['tour_gradebook_tour_description'] = 'Tính năng tìm kiếm và điều hướng trong báo cáo chấm điểm của Sổ Điểm';
$string['tour_gradebook_tour_name'] = 'Báo cáo của người chấm điểm';
$string['tour_navigation_course_announcements_teacher_content'] = '@@PIXICON::tour/tour_course_admin_3::tool_usertours@@<br>Đăng tin tức quan trọng tại đây.';
$string['tour_navigation_course_announcements_teacher_title'] = 'Có điều gì muốn nói với mọi người?';
$string['tour_navigation_course_edit_teacher_content'] = '@@PIXICON::tour/tour_course_admin_1::tool_usertours@@<br>Thêm nội dung mới hoặc chỉnh sửa nội dung hiện có.';
$string['tour_navigation_course_edit_teacher_title'] = 'Kích hoạt chế độ chỉnh sửa';
$string['tour_navigation_course_index_student_content'] = '@@PIXICON::tour/tour_course_student::tool_usertours@@<br>Duyệt qua các hoạt động và theo dõi tiến trình của bạn.';
$string['tour_navigation_course_index_student_title'] = 'Tìm đường đi xung quanh';
$string['tour_navigation_course_index_teacher_content'] = '@@PIXICON::tour/tour_course_admin_2::tool_usertours@@<br>Kéo và thả các hoạt động để sắp xếp lại nội dung khoá học.';
$string['tour_navigation_course_index_teacher_title'] = 'chỉ mục khoá học';
$string['tour_navigation_course_student_tour_des'] = 'Nơi duyệt qua các hoạt động trong một khoá học';
$string['tour_navigation_course_student_tour_name'] = 'chỉ mục khoá học';
$string['tour_navigation_course_teacher_tour_des'] = 'Chế độ chỉnh sửa, kéo thả các hoạt động và đăng thông báo trong khoá học';
$string['tour_navigation_course_teacher_tour_name'] = 'Chỉnh sửa khoá học';
$string['tour_navigation_dashboard_content'] = '@@PIXICON::tour/tour_dashboard::tool_usertours@@<br>Bảng bên này có thể chứa nhiều tính năng hơn.';
$string['tour_navigation_dashboard_title'] = 'Mở rộng để khám phá';
$string['tour_navigation_dashboard_tour_des'] = 'Nơi có thể tìm thấy khối';
$string['tour_navigation_dashboard_tour_name'] = 'ngăn kéo khối';
$string['tour_navigation_mycourses_content'] = '@@PIXICON::tour/tour_mycourses::tool_usertours@@<br>Thêm, sao chép, xoá và ẩn các khoá học khỏi menu này.';
$string['tour_navigation_mycourses_endtourlabel'] = 'tôi hiểu';
$string['tour_navigation_mycourses_title'] = 'Các khoá học và danh mục';
$string['tour_navigation_mycourses_tour_des'] = 'Tuỳ chọn quản lý khoá học trên trang Khoá học của tôi';
$string['tour_navigation_mycourses_tour_name'] = 'Quản lý khoá học';
$string['tour_resetforall'] = 'Trạng thái của chuyến tham quan đã được thiết lập lại. Nó sẽ được hiển thị lại cho tất cả người dùng.';
$string['tourconfig'] = 'Tệp cấu hình chuyến tham quan cần nhập';
$string['tourisenabled'] = 'Chuyến tham quan đã được bật';
$string['tourlist_explanation'] = 'Bạn có thể tạo bao nhiêu chuyến tham quan tuỳ thích và kích hoạt chúng cho các phần khác nhau của Moodle. Chỉ có thể tạo một chuyến tham quan trên mỗi trang.';
$string['tours'] = 'Chuyến tham quan';
$string['usertours'] = 'Tham quan người dùng';
$string['usertours:managetours'] = 'Tạo, chỉnh sửa và xoá chuyến tham quan của người dùng';
$string['viewtour_edit'] = 'Bạn có thể <a href="{$a->editlink}">chỉnh sửa mặc định của chuyến tham quan</a> và <a href="{$a->resetlink}">buộc hiển thị lại chuyến tham quan</a> cho tất cả người dùng.';
$string['viewtour_info'] = 'Đây là chuyến tham quan \'{$a->tourname}\'. Nó áp dụng cho đường dẫn \'{$a->path}\'.';
