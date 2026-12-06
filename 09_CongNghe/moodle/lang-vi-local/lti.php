<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['accept_grades_admin_help'] = 'Chỉ định xem nhà cung cấp công cụ có thể thêm, cập nhật, đọc và xoá các lớp liên quan đến các phiên bản của công cụ này hay không.

 Một số nhà cung cấp công cụ hỗ trợ báo cáo điểm trở lại Moodle dựa trên các hành động được thực hiện trong công cụ, tạo ra trải nghiệm
tích hợp hơn.';
$string['accept_grades_from_tool'] = 'Cho phép {$a} thêm điểm vào sổ điểm';
$string['accept_grades_help'] = 'Chỉ định xem nhà cung cấp công cụ có thể thêm, cập nhật, đọc và xoá các lớp chỉ được liên kết với phiên bản công cụ bên ngoài này hay không.

 Một số nhà cung cấp công cụ hỗ trợ báo cáo điểm trở lại Moodle dựa trên các hành động được thực hiện trong công cụ, tạo ra trải nghiệm tích hợp hơn.

 Lưu ý rằng cài đặt này có thể bị ghi đè trong cấu hình công cụ.';
$string['add_ltilegacy'] = 'Thêm LTI kế thừa';
$string['addnewapp'] = 'Kích hoạt ứng dụng bên ngoài';
$string['addtool'] = 'Thêm công cụ';
$string['baseurl'] = 'URL cơ sở/tên đăng ký công cụ';
$string['basiclti_base_string'] = 'Chuỗi cơ sở LTI OAuth';
$string['basiclti_endpoint'] = 'Điểm cuối khởi chạy LTI';
$string['basiclti_parameters'] = 'Thông số khởi chạy LTI';
$string['basicltifieldset'] = 'Tập trường mẫu tuỳ chỉnh';
$string['basicltisettings'] = 'Cài đặt Khả năng tương tác Công cụ Học tập Cơ bản (LTI)';
$string['cachedef_keyset'] = 'Lưu trữ thông tin keyset của các công cụ';
$string['cleanaccesstokens'] = 'Công cụ bên ngoài loại bỏ mã thông báo truy cập đã hết hạn';
$string['clientidadmin_help'] = 'ID khách hàng là giá trị duy nhất được sử dụng để xác định một công cụ. Nó được tạo tự động cho mỗi công cụ sử dụng hồ sơ bảo mật JWT được giới thiệu trong LTI 1.3 và phải là một phần chi tiết được chuyển đến nhà cung cấp công cụ để họ có thể định cấu hình kết nối ở cuối.';
$string['configpassword'] = 'Mật khẩu công cụ từ xa mặc định';
$string['configpreferheight'] = 'Chiều cao ưa thích mặc định';
$string['configpreferwidget'] = 'Đặt tiện ích làm khởi chạy mặc định';
$string['configpreferwidth'] = 'Chiều rộng ưa thích mặc định';
$string['configtoolurl'] = 'URL công cụ từ xa mặc định';
$string['configtypes'] = 'Kích hoạt ứng dụng LTI';
$string['contentitem_deeplinking'] = 'Hỗ trợ liên kết sâu (Thông báo mục nội dung)';
$string['contentitem_multiple_description'] = 'Các mục sau đây sẽ được thêm vào khoá học của bạn:';
$string['contentselected'] = 'Nội dung đã chọn';
$string['courseexternaltooladd'] = 'Thêm công cụ bên ngoài LTI mới';
$string['courseexternaltooladdsuccess'] = '{$a} đã thêm.';
$string['courseexternaltooledit'] = 'Chỉnh sửa {$a}';
$string['courseexternaltooleditsuccess'] = 'Đã lưu các thay đổi.';
$string['courseexternaltooliconalt'] = 'Biểu tượng cho {$a}';
$string['courseexternaltools'] = 'Công cụ bên ngoài LTI';
$string['courseexternaltoolsinfo'] = 'Công cụ bên ngoài LTI là các ứng dụng bổ sung mà bạn có thể tích hợp vào khoá học của mình, chẳng hạn như nội dung tương tác hoặc bài đánh giá. Sinh viên của bạn có thể truy cập và sử dụng chúng mà không cần rời khỏi khoá học của bạn.';
$string['courseexternaltoolsnoeditpermissions'] = 'Bạn không có quyền chỉnh sửa công cụ này';
$string['courseexternaltoolsnoviewpermissions'] = 'Xem các công cụ bên ngoài của khoá học';
$string['coursemisconf'] = 'Khoá học bị định cấu hình sai';
$string['coursetooldeleted'] = '{$a} đã xoá';
$string['curllibrarymissing'] = 'Cần có phần mở rộng cURL PHP cho công cụ Bên ngoài.';
$string['custom'] = 'Thông số tuỳ chỉnh';
$string['custom_help'] = 'Thông số tuỳ chỉnh là các cài đặt được nhà cung cấp công cụ sử dụng. Ví dụ: thông số tuỳ chỉnh có thể được sử dụng để hiển thị
một tài nguyên cụ thể từ nhà cung cấp.  Mỗi tham số phải được nhập trên một dòng riêng biệt bằng định dạng "name=value"; ví dụ: "chương=3".

 Việc giữ nguyên trường này là an toàn trừ khi có chỉ dẫn của nhà cung cấp công cụ.';
$string['custominstr'] = 'Thông số tuỳ chỉnh';
$string['debuglaunchoff'] = 'Khởi động bình thường';
$string['debuglaunchon'] = 'Khởi chạy gỡ lỗi';
$string['default_launch_container'] = 'Vùng chứa khởi chạy mặc định';
$string['default_launch_container_help'] = 'Vùng chứa khởi chạy ảnh hưởng đến việc hiển thị công cụ khi khởi chạy từ khoá học. Một số vùng khởi chạy cung cấp nhiều không gian màn hình hơn cho công cụ và những vùng khác mang lại cảm giác tích hợp hơn với môi trường Moodle.

 * **Mặc định** - Sử dụng vùng khởi chạy được chỉ định bởi cấu hình công cụ.
* **Nhúng** - Công cụ này được hiển thị trong cửa sổ Moodle hiện có, theo cách tương tự như hầu hết các loại Hoạt động khác.
* **Nhúng, không có khối** - Công cụ này được hiển thị trong cửa sổ Moodle hiện có, chỉ với các điều khiển điều hướng
ở đầu trang.
* **Cửa sổ mới** - Công cụ mở trong một cửa sổ mới, chiếm toàn bộ không gian có sẵn.
Tuỳ thuộc vào trình duyệt, nó sẽ mở trong tab mới hoặc cửa sổ bật lên.
Có thể trình duyệt sẽ ngăn không cho cửa sổ mới mở.';
$string['delegate'] = 'Uỷ quyền cho giáo viên';
$string['delegate_tool'] = 'Như được chỉ định trong định nghĩa Liên kết sâu hoặc Uỷ quyền cho giáo viên';
$string['deletecoursetool'] = 'Xoá {$a}';
$string['deletecoursetoolconfirm'] = 'Thao tác này sẽ xoá {$a} khỏi các công cụ LTI có sẵn trong khoá học của bạn.';
$string['deletecoursetoolwithusageconfirm'] = '{$a} hiện đang được sử dụng trong ít nhất một hoạt động trong khoá học của bạn. Nếu bạn xoá công cụ này, các hoạt động sử dụng nó sẽ không còn hoạt động.<br><br>Bạn có chắc chắn muốn xoá {$a} không?';
$string['display_description'] = 'Hiển thị mô tả hoạt động khi học sinh truy cập công cụ';
$string['display_description_help'] = 'Nội dung từ công cụ này được hiển thị được nhúng trong một trang trong khoá học. Cài đặt này xác định xem mô tả hoạt động có được hiển thị trên trang đó hay không.';
$string['display_name'] = 'Hiển thị tên hoạt động khi học sinh truy cập vào công cụ';
$string['display_name_help'] = 'Nội dung từ công cụ này được hiển thị được nhúng trong một trang trong khoá học. Cài đặt này xác định xem tên hoạt động có được hiển thị trên trang đó hay không.';
$string['dontshowinactivitychooser'] = 'Không hiển thị trong bộ chọn hoạt động';
$string['dynreg_update_notools'] = 'Không có công cụ trong ngữ cảnh.';
$string['editmanualinstancedeprecationwarning'] = 'Các hoạt động của công cụ bên ngoài được định cấu hình thủ công không còn được hỗ trợ. Đừng lo lắng, hoạt động này sẽ vẫn hoạt động như cũ nhưng bạn không thể thay đổi cấu hình công cụ ở đây nữa.
<br><br>
Để thực hiện bất kỳ thay đổi nào đối với công cụ hoặc để tạo hoạt động mới với công cụ đó, công cụ này cần được thêm vào khoá học của bạn trong Khoá học > Khác > Công cụ bên ngoài LTI. Sau đó, bạn sẽ có thể tạo các hoạt động mới bằng cách chọn công cụ trực tiếp trong bộ chọn Hoạt động.
<br><br>
Bạn có thể đọc thêm về cách thêm các công cụ bên ngoài LTI trong tài liệu <a href="{$a}" target="_blank">Công cụ bên ngoài</a>.';
$string['embed'] = 'Nhúng';
$string['embed_no_blocks'] = 'Nhúng, không có khối';
$string['enableemailnotification_help'] = 'Nếu được bật, sinh viên sẽ nhận được thông báo qua email khi bài nộp công cụ của họ được chấm điểm.';
$string['enterkeyandsecret'] = 'Nhập khoá tiêu dùng và bí mật chung của bạn';
$string['enterkeyandsecret_help'] = 'Nếu bạn được cấp khoá tiêu dùng và/hoặc bí mật chung, hãy nhập chúng vào đây';
$string['entitycourseexternaltools'] = 'Công cụ bên ngoài LTI';
$string['errorbadurl'] = 'URL không phải là URL công cụ hoặc hộp mực hợp lệ.';
$string['errorincorrectconsumerkey'] = 'Khoá tiêu dùng không chính xác.';
$string['errorinvalidmediatype'] = 'Loại phương tiện không hợp lệ: {$a}';
$string['errorinvalidresponseformat'] = 'Định dạng phản hồi Mục nội dung không hợp lệ.';
$string['extensions'] = 'Dịch vụ mở rộng LTI';
$string['external_tool_type_help'] = '* **Tự động, dựa trên URL công cụ** - Cấu hình công cụ tốt nhất được chọn tự động. Nếu URL công cụ không được nhận dạng, có thể cần phải nhập chi tiết cấu hình công cụ theo cách thủ công.
* **Một công cụ được cấu hình sẵn cụ thể** - Cấu hình công cụ cho công cụ được chỉ định sẽ được sử dụng khi liên lạc với nhà cung cấp công cụ bên ngoài. Nếu URL công cụ có vẻ không thuộc về nhà cung cấp công cụ thì cảnh báo sẽ được hiển thị. Không phải lúc nào cũng cần nhập URL công cụ.
* **Cấu hình tuỳ chỉnh** - Có thể cần phải nhập khoá người dùng và bí mật chung theo cách thủ công. Khoá tiêu dùng và bí mật chung có thể được lấy từ nhà cung cấp công cụ. Tuy nhiên, không phải tất cả các công cụ đều yêu cầu khoá tiêu dùng và bí mật chung, trong trường hợp đó các trường có thể để trống.

 ### Chỉnh sửa công cụ được cấu hình sẵn

 Ba biểu tượng có sẵn sau menu thả xuống công cụ được cấu hình sẵn:

 * **Thêm** - Tạo cấu hình công cụ ở cấp độ khoá học. Tất cả các phiên bản công cụ bên ngoài trong khoá học này có thể sử dụng cấu hình công cụ.
* **Chỉnh sửa** - Chọn công cụ cấp độ khoá học từ menu thả xuống, sau đó nhấp vào biểu tượng này. Các chi tiết về cấu hình công cụ có thể được chỉnh sửa.
* **Xoá** - Xoá công cụ cấp độ khoá học đã chọn.';
$string['filter_basiclti_configlink'] = 'Định cấu hình các trang web ưa thích của bạn và mật khẩu của chúng';
$string['fixexistingconf'] = 'Sử dụng cấu hình hiện có cho phiên bản bị định cấu hình sai';
$string['fixnewconf'] = 'Xác định cấu hình mới cho phiên bản bị định cấu hình sai';
$string['force_ssl'] = 'Buộc SSL';
$string['force_ssl_help'] = 'Việc chọn tuỳ chọn này sẽ buộc tất cả các lần khởi chạy tới nhà cung cấp công cụ này phải sử dụng SSL.

 Ngoài ra, tất cả các yêu cầu dịch vụ web từ nhà cung cấp công cụ sẽ sử dụng SSL.

 Nếu sử dụng tuỳ chọn này, hãy xác nhận rằng trang Moodle này và nhà cung cấp công cụ hỗ trợ SSL.';
$string['grading'] = 'Định tuyến lớp';
$string['icon_url_help'] = 'URL biểu tượng cho phép sửa đổi biểu tượng hiển thị trong danh sách khoá học cho hoạt động này. Thay vì sử dụng biểu tượng
LTI mặc định, một biểu tượng truyền tải loại hoạt động có thể được chỉ định.';
$string['indicator:cognitivedepth'] = 'LTI nhận thức';
$string['indicator:cognitivedepth_help'] = 'Chỉ số này dựa trên chiều sâu nhận thức mà học sinh đạt được trong hoạt động LTI.';
$string['indicator:cognitivedepthdef'] = 'LTI nhận thức';
$string['indicator:cognitivedepthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác nhận thức do các hoạt động LTI mang lại trong khoảng thời gian phân tích này (Cấp độ = Không xem, Xem, Gửi, Xem phản hồi)';
$string['indicator:socialbreadth'] = 'LTI xã hội';
$string['indicator:socialbreadth_help'] = 'Chỉ số này dựa trên phạm vi xã hội mà học sinh đạt được trong hoạt động LTI.';
$string['indicator:socialbreadthdef'] = 'LTI xã hội';
$string['indicator:socialbreadthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác xã hội do các hoạt động LTI mang lại trong khoảng thời gian phân tích này (Cấp độ = Không tham gia, Người tham gia một mình, Người tham gia với người khác)';
$string['initiatelogin_help'] = 'URL công cụ mà yêu cầu bắt đầu đăng nhập sẽ được gửi tới.  URL này là bắt buộc trước khi có thể gửi tin nhắn thành công tới công cụ.';
$string['keytype'] = 'Loại khoá công khai';
$string['keytype_keyset'] = 'URL bộ khoá';
$string['keytype_rsa'] = 'Khoá RSA';
$string['launch_url_help'] = 'URL công cụ cho biết địa chỉ web của Công cụ bên ngoài và có thể chứa thông tin bổ sung, chẳng hạn như tài nguyên cần hiển thị.
Nếu bạn không chắc chắn nên nhập gì cho URL công cụ, vui lòng kiểm tra với nhà cung cấp công cụ để biết thêm thông tin.

 Bạn có thể nhập URL hộp mực nếu có và phần còn lại của chi tiết biểu mẫu sẽ tự động điền.

 Nếu bạn đã chọn một công cụ được cấu hình sẵn, bạn có thể không cần nhập URL công cụ. Nếu liên kết công cụ được sử dụng để chỉ khởi chạy
vào hệ thống của nhà cung cấp công cụ chứ không truy cập vào một tài nguyên cụ thể thì trường hợp này có thể sẽ xảy ra.';
$string['launchinpopup'] = 'Khởi động vùng chứa';
$string['launchinpopup_help'] = 'Vùng chứa khởi chạy ảnh hưởng đến việc hiển thị công cụ khi khởi chạy từ khoá học. Một số vùng khởi chạy cung cấp nhiều không gian màn hình hơn cho công cụ và những vùng khác mang lại cảm giác tích hợp hơn với môi trường Moodle.

 * **Mặc định** - Sử dụng vùng khởi chạy được chỉ định bởi cấu hình công cụ.
* **Nhúng** - Công cụ này được hiển thị trong cửa sổ Moodle hiện có, theo cách tương tự như hầu hết các loại Hoạt động khác.
* **Nhúng, không có khối** - Công cụ này được hiển thị trong cửa sổ Moodle hiện có, chỉ với các điều khiển điều hướng
ở đầu trang.
* **Cửa sổ mới** - Công cụ mở trong một cửa sổ mới, chiếm toàn bộ không gian có sẵn.
Tuỳ thuộc vào trình duyệt, nó sẽ mở trong tab mới hoặc cửa sổ bật lên.
Có thể trình duyệt sẽ ngăn không cho cửa sổ mới mở.';
$string['lti:addcoursetool'] = 'Thêm cấu hình công cụ dành riêng cho khoá học';
$string['lti:addmanualinstanceprohibitederror'] = 'Việc tạo các công cụ thủ công mà không có định nghĩa công cụ khoá học không còn được hỗ trợ. Vui lòng tạo một công cụ khoá học trước rồi sử dụng công cụ đó để tạo các phiên bản hoạt động.';
$string['lti:requesttooladd'] = 'Yêu cầu một công cụ được cấu hình trên toàn trang web';
$string['lti_launch_error_unsigned_help'] = '<p>Lỗi này có thể là do thiếu khoá người dùng và bí mật chung của nhà cung cấp công cụ.</p>
<p>Nếu bạn có khoá người dùng và bí mật chung, bạn có thể nhập khoá đó khi chỉnh sửa phiên bản công cụ bên ngoài (đảm bảo hiển thị các tuỳ chọn nâng cao).</p>
<p>Ngoài ra, bạn có thể <a href="{$a->course_tool_editor}">tạo cấu hình nhà cung cấp công cụ cấp khoá học</a>.</p>';
$string['ltiunknownserviceapicall'] = 'Cuộc gọi API dịch vụ không xác định LTI.';
$string['ltiversion_help'] = 'Phiên bản LTI đang được sử dụng để ký tin nhắn và yêu cầu dịch vụ: LTI 1.0/1.1 và LTI 2.0 sử dụng hồ sơ bảo mật OAuth 1.0A; LTI 1.3.0 sử dụng JWT.';
$string['main_admin_help'] = 'Các công cụ bên ngoài cho phép người dùng Moodle tương tác với các tài nguyên học tập được lưu trữ từ xa. Thông qua giao thức khởi chạy đặc biệt, công cụ từ xa có quyền truy cập vào thông tin chung về người dùng khởi chạy. Ví dụ: tên tổ chức, ID khoá học, ID người dùng và các thông tin khác như tên hoặc địa chỉ email của người dùng.

 Các công cụ được liệt kê trên trang này được chia thành ba loại:

 * **Đang hoạt động** - Các nhà cung cấp công cụ này đã được quản trị viên phê duyệt và định cấu hình. Chúng có thể được sử dụng trong bất kỳ khoá học nào trên trang web này. Nếu nhập khoá người dùng và bí mật chung, mối quan hệ tin cậy sẽ được thiết lập giữa trang này và công cụ từ xa, cung cấp kênh liên lạc an toàn.
* **Đang chờ xử lý** - Các nhà cung cấp công cụ này đến thông qua quá trình nhập gói nhưng chưa được quản trị viên định cấu hình. Giáo viên vẫn có thể sử dụng các công cụ từ các nhà cung cấp này nếu họ có khoá tiêu dùng và bí mật chung hoặc nếu không bắt buộc.
* **Bị từ chối** - Những nhà cung cấp công cụ này bị gắn cờ là những nhà cung cấp công cụ mà quản trị viên không có ý định cung cấp trên trang web. Giáo viên vẫn có thể sử dụng các công cụ từ các nhà cung cấp này nếu họ có khoá tiêu dùng và bí mật chung hoặc nếu không bắt buộc.';
$string['miscellaneous'] = 'Linh tinh';
$string['misconfiguredtools'] = 'Đã phát hiện các phiên bản công cụ bị định cấu hình sai';
$string['missingparameterserror'] = 'Trang bị định cấu hình sai: "{$a}"';
$string['modulename_help'] = 'Mô-đun hoạt động của công cụ bên ngoài cho phép sinh viên tương tác với các tài nguyên học tập và hoạt động trên các trang web khác. Ví dụ: một công cụ bên ngoài có thể cung cấp quyền truy cập vào loại hoạt động mới hoặc tài liệu học tập từ nhà xuất bản.

 Để tạo hoạt động công cụ bên ngoài, cần có nhà cung cấp công cụ hỗ trợ LTI (Khả năng tương tác của Công cụ Học tập). Giáo viên có thể tạo hoạt động bằng công cụ bên ngoài hoặc sử dụng công cụ do quản trị viên trang web định cấu hình.

 Các hoạt động của công cụ bên ngoài khác với tài nguyên URL ở một số điểm:

 * Các công cụ bên ngoài nhận biết ngữ cảnh, tức là chúng có quyền truy cập vào thông tin về người dùng đã khởi chạy công cụ, chẳng hạn như tổ chức, khoá học và tên
* Các công cụ bên ngoài hỗ trợ đọc, cập nhật và xoá điểm liên quan đến phiên bản hoạt động
* Cấu hình công cụ bên ngoài tạo mối quan hệ tin cậy giữa bạn trang web và nhà cung cấp công cụ, cho phép liên lạc an toàn giữa họ';
$string['modulename_shortcut_link'] = 'mod/lti/xem/tuỳ chỉnh';
$string['modulenamepluralformatted'] = 'Công cụ bên ngoài';
$string['no_tp_configured'] = 'Không có cấu hình đăng ký công cụ bên ngoài nào chưa được đăng ký.';
$string['noattempts'] = 'Không có nỗ lực nào được thực hiện trên phiên bản công cụ này';
$string['nocourseexternaltoolsnotice'] = 'Chưa có công cụ bên ngoài LTI nào.';
$string['noltis'] = 'Không có trường hợp công cụ bên ngoài';
$string['organizationidguid_help'] = 'Mã định danh duy nhất cho phiên bản Moodle này được chuyển tới công cụ dưới dạng GUID phiên bản nền tảng.

 Nếu trường này được để trống, giá trị mặc định sẽ được sử dụng.';
$string['organizationurl_help'] = 'URL cơ sở của phiên bản Moodle này.

 Nếu trường này được để trống, giá trị mặc định sẽ được sử dụng dựa trên cấu hình trang web.';
$string['pagesize'] = 'Bài gửi được hiển thị trên mỗi trang';
$string['parameter'] = 'Thông số công cụ';
$string['parameter_help'] = 'Tham số công cụ là các cài đặt được nhà cung cấp công cụ yêu cầu chuyển qua proxy công cụ được chấp nhận.';
$string['password'] = 'Bí mật được chia sẻ';
$string['password_admin'] = 'Bí mật được chia sẻ';
$string['password_admin_help'] = 'Bí mật được chia sẻ có thể được coi là mật khẩu được sử dụng để xác thực quyền truy cập vào công cụ. Nó phải được cung cấp
cùng với khoá tiêu dùng từ nhà cung cấp công cụ.

 Các công cụ không yêu cầu liên lạc an toàn từ Moodle và không cung cấp các dịch vụ bổ sung (chẳng hạn như báo cáo điểm)
có thể không yêu cầu bí mật chung.';
$string['password_help'] = 'Đối với các công cụ được định cấu hình trước, không cần thiết phải nhập bí mật chung ở đây vì bí mật chung sẽ được
cung cấp như một phần của quy trình định cấu hình.

 Phải nhập trường này nếu tạo liên kết đến nhà cung cấp công cụ chưa được định cấu hình.
Nếu nhà cung cấp công cụ được sử dụng nhiều lần trong khoá học này thì việc thêm cấu hình công cụ của khoá học là một ý tưởng hay.

 Bí mật được chia sẻ có thể được coi là mật khẩu dùng để xác thực quyền truy cập vào công cụ. Nó phải được cung cấp
cùng với khoá tiêu dùng từ nhà cung cấp công cụ.

 Các công cụ không yêu cầu liên lạc an toàn từ Moodle và không cung cấp các dịch vụ bổ sung (chẳng hạn như báo cáo điểm)
có thể không yêu cầu bí mật chung.';
$string['preferheight'] = 'Chiều cao ưa thích';
$string['preferwidget'] = 'Ưu tiên khởi chạy widget';
$string['preferwidth'] = 'Chiều rộng ưa thích';
$string['privacy:metadata:coursefullname'] = 'Tên đầy đủ của khoá học mà người dùng đang truy cập LTI Consumer từ';
$string['privacy:metadata:courseid'] = 'ID của khoá học mà người dùng đang truy cập LTI Consumer từ';
$string['privacy:metadata:courseidnumber'] = 'Số ID của khoá học mà người dùng đang truy cập LTI Consumer từ đó';
$string['privacy:metadata:courseshortname'] = 'Tên viết tắt của khoá học mà người dùng đang truy cập LTI Consumer từ';
$string['privacy:metadata:email'] = 'Địa chỉ email của người dùng truy cập LTI Consumer';
$string['privacy:metadata:externalpurpose'] = 'Người tiêu dùng LTI cung cấp thông tin người dùng và ngữ cảnh cho Nhà cung cấp công cụ LTI.';
$string['privacy:metadata:firstname'] = 'Tên của người dùng truy cập LTI Consumer';
$string['privacy:metadata:fullname'] = 'Họ và tên người dùng truy cập LTI Consumer';
$string['privacy:metadata:lastname'] = 'Họ của người dùng truy cập LTI Consumer';
$string['privacy:metadata:lti_tool_proxies'] = 'Proxy LTI';
$string['privacy:metadata:lti_tool_proxies:name'] = 'Tên proxy LTI';
$string['privacy:metadata:role'] = 'Vai trò trong khoá học đối với người dùng truy cập LTI Consumer';
$string['privacy:metadata:userid'] = 'ID của người dùng truy cập LTI Consumer';
$string['privacy:metadata:useridnumber'] = 'Số ID của người dùng truy cập LTI Consumer';
$string['privacy:metadata:username'] = 'Tên người dùng truy cập LTI Consumer';
$string['publickey'] = 'Khoá công khai';
$string['publickey_help'] = 'Khoá chung (ở định dạng PEM) do công cụ cung cấp để cho phép xác minh chữ ký của các tin nhắn đến và yêu cầu dịch vụ.';
$string['publickeyset'] = 'Bộ khoá công khai';
$string['publickeyset_help'] = 'Bộ khoá công khai từ đó trang web này sẽ truy xuất khoá chung của công cụ để cho phép xác minh chữ ký của các tin nhắn đến và yêu cầu dịch vụ.';
$string['registrationname'] = 'Tên nhà cung cấp công cụ';
$string['registrationname_help'] = 'Nhập tên của nhà cung cấp công cụ đang được đăng ký.';
$string['registrationurl_help'] = 'URL đăng ký phải có sẵn từ nhà cung cấp công cụ làm vị trí gửi yêu cầu đăng ký.';
$string['resourcekey'] = 'Khoá tiêu dùng';
$string['resourcekey_admin'] = 'Khoá tiêu dùng';
$string['resourcekey_admin_help'] = 'Khoá người tiêu dùng có thể được coi là tên người dùng được sử dụng để xác thực quyền truy cập vào công cụ.
Nhà cung cấp công cụ có thể sử dụng nó để nhận dạng duy nhất trang Moodle mà từ đó người dùng khởi chạy công cụ.

 Khoá tiêu dùng phải do nhà cung cấp công cụ cung cấp. Phương thức lấy khoá tiêu dùng khác nhau giữa các nhà cung cấp công cụ 
. Đó có thể là một quy trình tự động hoặc có thể yêu cầu đối thoại với nhà cung cấp công cụ.

 Các công cụ không yêu cầu liên lạc an toàn từ Moodle và không cung cấp các dịch vụ bổ sung (chẳng hạn như báo cáo điểm)
có thể không yêu cầu khoá tài nguyên.';
$string['resourcekey_help'] = 'Đối với các công cụ được định cấu hình trước, không cần thiết phải nhập khoá tài nguyên tại đây vì khoá tiêu dùng sẽ được cung cấp như một phần của quy trình định cấu hình.

 Phải nhập trường này nếu tạo liên kết đến nhà cung cấp công cụ chưa được định cấu hình.
Nếu nhà cung cấp công cụ được sử dụng nhiều lần trong khoá học này thì việc thêm cấu hình công cụ của khoá học là một ý tưởng hay.

 Khoá người tiêu dùng có thể được coi là tên người dùng được sử dụng để xác thực quyền truy cập vào công cụ.
Nhà cung cấp công cụ có thể sử dụng nó để nhận dạng duy nhất trang Moodle mà từ đó người dùng khởi chạy công cụ.

 Khoá tiêu dùng phải do nhà cung cấp công cụ cung cấp. Phương thức lấy khoá tiêu dùng khác nhau giữa các nhà cung cấp công cụ 
. Đó có thể là một quy trình tự động hoặc có thể yêu cầu đối thoại với nhà cung cấp công cụ.

 Các công cụ không yêu cầu liên lạc an toàn từ Moodle và không cung cấp các dịch vụ bổ sung (chẳng hạn như báo cáo điểm)
có thể không yêu cầu khoá tài nguyên.';
$string['restricttocategory'] = 'Giới hạn danh mục';
$string['restricttocategory_help'] = 'Để hạn chế việc sử dụng công cụ này cho các khoá học trong một danh mục, hãy chọn danh mục hoặc các danh mục từ danh sách.';
$string['secure_launch_url_help'] = 'Tương tự như URL công cụ nhưng được sử dụng thay cho URL công cụ nếu yêu cầu tính bảo mật cao. Moodle sẽ sử dụng URL công cụ bảo mật thay vì URL công cụ nếu trang Moodle được truy cập thông qua SSL hoặc nếu cấu hình công cụ được đặt thành luôn khởi chạy thông qua SSL.

 URL công cụ cũng có thể được đặt thành địa chỉ https để buộc khởi chạy thông qua SSL và trường này có thể để trống.';
$string['selectcontentvalidationerror'] = 'Bạn cần chọn nội dung cho hoạt động này.';
$string['services_help'] = 'Chọn những dịch vụ mà bạn muốn cung cấp cho nhà cung cấp công cụ.  Có thể chọn nhiều dịch vụ.';
$string['share_email'] = 'Chia sẻ email của trình khởi chạy với công cụ';
$string['share_email_admin'] = 'Chia sẻ email của trình khởi chạy với công cụ';
$string['share_email_admin_help'] = 'Chỉ định xem địa chỉ email của người dùng khởi chạy công cụ có được chia sẻ với nhà cung cấp công cụ hay không.
Nhà cung cấp công cụ có thể cần địa chỉ e-mail của trình khởi chạy để phân biệt những người dùng có cùng tên trong giao diện người dùng hoặc gửi e-mail
cho người dùng dựa trên các hành động trong công cụ.';
$string['share_email_help'] = 'Chỉ định xem địa chỉ email của người dùng khởi chạy công cụ có được chia sẻ với nhà cung cấp công cụ hay không.

 Nhà cung cấp công cụ có thể cần địa chỉ email của trình khởi chạy để phân biệt những người dùng có cùng tên hoặc gửi email đến người dùng dựa trên các hành động trong công cụ.

 Lưu ý rằng cài đặt này có thể bị ghi đè trong cấu hình công cụ.';
$string['share_name'] = 'Chia sẻ tên launcher với công cụ';
$string['share_name_admin'] = 'Chia sẻ tên của trình khởi chạy với công cụ';
$string['share_name_admin_help'] = 'Chỉ định xem có nên chia sẻ tên đầy đủ của người dùng khởi chạy công cụ với nhà cung cấp công cụ hay không.
Nhà cung cấp công cụ có thể cần tên của trình khởi chạy để hiển thị thông tin có ý nghĩa trong công cụ.';
$string['share_name_help'] = 'Chỉ định xem có nên chia sẻ tên đầy đủ của người dùng khởi chạy công cụ với nhà cung cấp công cụ hay không.

 Nhà cung cấp công cụ có thể cần tên của trình khởi chạy để hiển thị thông tin có ý nghĩa trong công cụ.

 Lưu ý rằng cài đặt này có thể bị ghi đè trong cấu hình công cụ.';
$string['share_roster'] = 'Cho phép công cụ truy cập vào danh sách của khoá học này';
$string['share_roster_admin'] = 'Công cụ có thể truy cập danh sách khoá học';
$string['share_roster_admin_help'] = 'Chỉ định xem công cụ có thể truy cập vào danh sách người dùng đã đăng ký các khoá học mà công cụ này được khởi chạy hay không.';
$string['share_roster_help'] = 'Chỉ định xem công cụ có thể truy cập danh sách người dùng đã đăng ký khoá học này hay không.

 Lưu ý rằng cài đặt này có thể bị ghi đè trong cấu hình công cụ.';
$string['show_in_course_activity_chooser'] = 'Hiển thị trong trình chọn hoạt động và dưới dạng công cụ được cấu hình sẵn';
$string['show_in_course_lti1_help'] = 'Công cụ này có thể được hiển thị trong bộ chọn hoạt động để giáo viên chọn thêm vào khoá học. Ngoài ra, nó có thể được hiển thị trong menu thả xuống công cụ được cấu hình sẵn khi thêm công cụ bên ngoài vào khoá học. Một tuỳ chọn khác là cấu hình công cụ chỉ được sử dụng nếu URL công cụ chính xác được nhập khi thêm công cụ bên ngoài vào khoá học.';
$string['show_in_course_lti2_help'] = 'Công cụ này có thể được hiển thị trong bộ chọn hoạt động để giáo viên chọn để thêm vào khoá học hoặc trong menu thả xuống công cụ được cấu hình sẵn khi thêm công cụ bên ngoài vào khoá học.';
$string['showinactivitychooser'] = 'Hiển thị trong bộ chọn hoạt động';
$string['sitehost'] = 'Tên máy chủ trang web';
$string['size'] = 'Thông số kích thước';
$string['successfullyfetchedtoolconfigurationfromcontent'] = 'Đã tìm nạp thành công cấu hình công cụ từ nội dung đã chọn.';
$string['tooldetailspublickeyseturl'] = 'URL bộ khoá công khai';
$string['toolproxy_help'] = 'Đăng ký công cụ bên ngoài cho phép quản trị viên trang Moodle định cấu hình các công cụ bên ngoài từ proxy công cụ thu được từ nhà cung cấp công cụ hỗ trợ LTI 2.0. URL đăng ký do nhà cung cấp công cụ cung cấp là tất cả những gì cần thiết để bắt đầu quá trình. Các khả năng và dịch vụ được cung cấp cho nhà cung cấp công cụ sẽ được chọn khi định cấu hình đăng ký mới.

 Đăng ký công cụ được liệt kê trên trang này được chia thành bốn loại:

 * **Đã định cấu hình** - Các đăng ký công cụ này đã được thiết lập nhưng quá trình đăng ký vẫn chưa bắt đầu.
* **Đang chờ xử lý** - Quá trình đăng ký các công cụ này đã được bắt đầu nhưng chưa hoàn tất. Mở và lưu cài đặt để di chuyển nó
trở lại danh mục \'Đã định cấu hình\'.
* **Chấp nhận** - Những đăng ký công cụ này đã được phê duyệt; các tài nguyên được chỉ định trong proxy công cụ sẽ xuất hiện trên trang công cụ được định cấu hình sẵn
với trạng thái ban đầu là \'Đang chờ xử lý\'.
* **Bị từ chối** - Những đăng ký công cụ này là những đăng ký đã bị từ chối trong quá trình đăng ký. Mở và lưu cài đặt để di chuyển nó
trở lại danh mục \'Đã định cấu hình\' để quá trình đăng ký có thể được bắt đầu lại.';
$string['tooltypenotfounderror'] = 'Công cụ LTI được sử dụng trong hoạt động này đã bị xoá. Nếu bạn cần trợ giúp, hãy liên hệ với giáo viên hoặc quản trị viên trang web của bạn.';
$string['toolurl_contentitemselectionrequest_help'] = 'URL chọn nội dung sẽ được sử dụng để khởi chạy trang chọn nội dung từ nhà cung cấp công cụ. Nếu trống, URL Công cụ sẽ được sử dụng';
$string['toolurl_help'] = 'URL công cụ được sử dụng để khớp URL công cụ với cấu hình công cụ chính xác. Tiền tố URL bằng http(s) là tuỳ chọn.

 Ngoài ra, URL cơ sở được sử dụng làm URL công cụ nếu URL công cụ không được chỉ định trong phiên bản công cụ bên ngoài.

 Ví dụ: URL cơ sở của *tool.com* sẽ khớp với các mục sau:

 * tool.com
* tool.com/quizzes
* tool.com/quizzes/quiz.php?id=10
* www.tool.com/quizzes

 URL cơ sở của *www.tool.com/quizzes* sẽ khớp với các mục sau:

 * www.tool.com/quizzes
* tool.com/quizzes
* tool.com/quizzes/take.php?id=10

 URL cơ sở của *quiz.tool.com* sẽ khớp như sau:

 * quiz.tool.com
* quiz.tool.com/take.php?id=10

 Nếu hai cấu hình công cụ khác nhau dành cho cùng một miền thì kết quả phù hợp cụ thể nhất sẽ được sử dụng.

 Bạn cũng có thể chèn URL hộp mực nếu có và thông tin chi tiết về công cụ sẽ được tự động điền.';
$string['typename_help'] = 'Tên công cụ được sử dụng để xác định nhà cung cấp công cụ trong Moodle. Tên đã nhập sẽ hiển thị với giáo viên khi thêm các công cụ bên ngoài vào khoá học.';
$string['usage'] = 'Số lần sử dụng';
