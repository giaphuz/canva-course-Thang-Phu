<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['actionsmenu'] = 'Trình đơn tác vụ';
$string['atmaxentry'] = 'Bạn đã nhập số lượng mục tối đa được phép!';
$string['availabletags_help'] = 'Thẻ là phần giữ chỗ trong mẫu, sẽ được thay thế bằng dữ liệu hoặc các mục khác, chẳng hạn như biểu tượng chỉnh sửa, khi các mục được chỉnh sửa hoặc xem.

 Các trường có định dạng [[fieldname]]. Tất cả các thẻ khác có định dạng ##sometag##.

 Chỉ những thẻ nằm trong danh sách "Thẻ có sẵn" mới có thể được sử dụng cho mẫu hiện tại.';
$string['availabletodatevalidation'] = 'Có sẵn cho đến nay không thể có trước có sẵn từ ngày.';
$string['cannotaccesspresentsother'] = 'Bạn không được phép truy cập các cài đặt trước từ người dùng khác';
$string['cannotadd'] = 'Không thể thêm mục!';
$string['cannotapplypreset'] = 'Lỗi khi áp dụng cài đặt trước.';
$string['cannotdeletepreset'] = 'Lỗi xoá giá trị đặt trước';
$string['cannotoverwritepreset'] = 'Lỗi ghi đè giá trị đặt trước';
$string['cannotunziptopreset'] = 'Không thể giải nén vào thư mục cài sẵn';
$string['choosepreset'] = 'tập tin cài sẵn';
$string['completiondetail:entries'] = 'Tạo các mục: {$a}';
$string['completionentriescount'] = 'Thêm mục';
$string['completionentriesdesc'] = 'Số lượng mục tối thiểu được yêu cầu: {$a}';
$string['configenablerssfeeds'] = 'Việc chuyển đổi này sẽ cho phép khả năng cung cấp nguồn cấp dữ liệu RSS cho tất cả các cơ sở dữ liệu. Bạn vẫn cần bật nguồn cấp dữ liệu theo cách thủ công trong cài đặt cho từng cơ sở dữ liệu.';
$string['confirmdeleterecord'] = 'Bạn có chắc chắn muốn xoá mục này?';
$string['confirmdeleterecords'] = 'Bạn có chắc chắn muốn xoá các mục này?';
$string['createactivity'] = 'Tạo các trường của riêng bạn để thu thập dữ liệu hoặc sử dụng giá trị đặt trước đã bao gồm các trường.';
$string['createfields'] = 'Tạo các trường để thu thập các loại dữ liệu khác nhau.';
$string['createtemplates'] = 'Mẫu xác định giao diện hoạt động của bạn. Sau khi bạn tạo trường, các mẫu sẽ được tạo tự động. Ngoài ra, bạn có thể sử dụng giá trị đặt sẵn, bao gồm các trường và mẫu.';
$string['csvimport_help'] = 'Các mục nhập có thể được nhập qua tệp văn bản thuần tuý với danh sách tên trường ở dòng đầu tiên, sau đó là dữ liệu, với một bản ghi trên mỗi dòng.';
$string['csvwithselecteddelimiter'] = '<abbr title="Comma Separated Values">CSV</abbr>';
$string['data:approve'] = 'Phê duyệt và hoàn tác các mục đã được phê duyệt';
$string['data:exportallentries'] = 'Xuất tất cả các mục cơ sở dữ liệu';
$string['data:exportentry'] = 'Xuất một mục cơ sở dữ liệu';
$string['data:exportownentry'] = 'Xuất mục nhập cơ sở dữ liệu riêng';
$string['data:manageuserpresets'] = 'Quản lý cài đặt trước';
$string['datemodified'] = 'Chỉnh sửa lần cuối:';
$string['delcheck'] = 'Hộp kiểm xoá hàng loạt';
$string['deleteconfirm'] = 'Xoá giá trị đặt trước {$a}?';
$string['deleteentry'] = 'Xoá mục nhập';
$string['directorynotapreset'] = '{$a->directory} Không phải là cài đặt trước: thiếu tệp: {$a->missing_files}';
$string['disapprove'] = 'Hoàn tác phê duyệt';
$string['duedate'] = 'Ngày đến hạn';
$string['editfield'] = 'Chỉnh sửa trường';
$string['editpreset'] = 'Chỉnh sửa giá trị đặt trước';
$string['emptyadd'] = 'Mẫu Thêm trống, tạo biểu mẫu mặc định...';
$string['emptypresetname'] = 'Tên hoặc tập tin đặt trước không được để trống';
$string['enabletemplateeditorcheck'] = 'Bạn có chắc chắn muốn bật trình chỉnh sửa không? Điều này có thể dẫn đến nội dung bị thay đổi khi mẫu được lưu.';
$string['entrieslefttoadd'] = 'Bạn phải thêm {$a->entriesleft} thêm mục/mục nhập để hoàn thành hoạt động này.';
$string['entrieslefttoaddtoview'] = 'Bạn phải thêm {$a->entrieslefttoview} thêm mục/mục nhập trước khi có thể xem mục nhập của những người tham gia khác.';
$string['errordatafilenotfound'] = 'Không thể nhập tập tin. Các loại tệp được chấp nhận là CSV hoặc ZIP chứa tệp CSV ở định dạng được sử dụng để xuất các mục nhập.';
$string['errorpresetexists'] = 'Giá trị đặt trước có tên này đã tồn tại.';
$string['errorpresetexistsbutnotoverwrite'] = 'Giá trị đặt trước có tên này đã tồn tại. Chọn một tên khác.';
$string['errorpresetnotfound'] = 'Không tìm thấy cài đặt trước có tên {$a}.';
$string['example'] = 'Ví dụ mô-đun cơ sở dữ liệu';
$string['exportaszip_help'] = 'Tính năng xuất dưới dạng zip cho phép bạn lưu các mẫu và trường dưới dạng zip cài sẵn để tải xuống. Sau đó, zip có thể được nhập vào khoá học khác.';
$string['exportentries'] = 'Xuất các mục';
$string['exportownentries'] = 'Chỉ xuất các mục của riêng bạn? ({$a->mine}/{$a->all})';
$string['exportpreset'] = 'Xuất giá trị đặt trước';
$string['fielddelimiter'] = 'Dấu phân cách trường';
$string['fieldenclosure'] = 'Bao vây hiện trường';
$string['fieldmappings'] = 'Ánh xạ trường';
$string['fieldmappings_help'] = 'Menu này cho phép bạn giữ dữ liệu từ cơ sở dữ liệu hiện có. Để bảo toàn dữ liệu trong một trường, bạn phải ánh xạ nó tới một trường mới, nơi dữ liệu sẽ xuất hiện. Bất kỳ trường nào cũng có thể để trống và không có thông tin nào được sao chép vào đó. Bất kỳ trường cũ nào không được ánh xạ tới trường mới sẽ bị mất và tất cả dữ liệu của trường đó sẽ bị xoá.
Bạn chỉ có thể ánh xạ các trường cùng loại, vì vậy mỗi menu thả xuống sẽ có các trường khác nhau trong đó. Ngoài ra, bạn phải cẩn thận không thử ánh xạ một trường cũ sang nhiều trường mới.';
$string['fieldshelp'] = 'Tạo các trường để thu thập các loại dữ liệu khác nhau. Các trường xác định cấu trúc của các mục trong cơ sở dữ liệu của bạn.';
$string['fieldsinformationtags'] = 'Thông tin hiện trường';
$string['fieldsnavigation'] = 'Điều hướng cấp ba của trường';
$string['fieldtagdescription'] = '{$a} mô tả';
$string['fieldtagid'] = '{$a} ID';
$string['fieldtagname'] = '{$a} tên';
$string['fromfile_help'] = 'Tính năng nhập từ tệp zip cho phép bạn duyệt tìm và tải lên tệp zip và trường được cài sẵn.';
$string['headeraddtemplate'] = 'Xác định giao diện để thêm hoặc chỉnh sửa các mục.';
$string['headerasearchtemplate'] = 'Xác định giao diện cho tìm kiếm nâng cao.';
$string['headercsstemplate'] = 'Thêm CSS tuỳ chỉnh vào mẫu.';
$string['headerjstemplate'] = 'Thêm JavaScript tuỳ chỉnh cho các mẫu mục nhập Danh sách, Đơn hoặc Thêm.';
$string['headerlisttemplate'] = 'Xác định giao diện của chế độ xem Danh sách.';
$string['headerrsstemplate'] = 'Xác định sự xuất hiện của các mục trong nguồn cấp dữ liệu RSS.';
$string['headersingletemplate'] = 'Xác định giao diện của Chế độ xem đơn.';
$string['id'] = 'ID mục nhập';
$string['importandapply'] = 'Nhập cài đặt trước và áp dụng';
$string['importapreset'] = 'Nhập giá trị đặt trước';
$string['importentries'] = 'Nhập mục nhập';
$string['importpreset'] = 'Nhập giá trị đặt trước';
$string['importpreset_desc'] = 'Giá trị đặt trước sẽ được áp dụng cho hoạt động này, tạo các trường và mẫu.
Nó sẽ không xuất hiện trong danh sách cài đặt trước.';
$string['importpresetmissingcapability'] = 'Bạn không có quyền nhập giá trị đặt trước.';
$string['importsuccess'] = 'Đã áp dụng giá trị đặt trước.';
$string['includefiles'] = 'Bao gồm các tập tin khi xuất';
$string['indicator:cognitivedepth'] = 'Cơ sở dữ liệu nhận thức';
$string['indicator:cognitivedepth_help'] = 'Chỉ số này dựa trên độ sâu nhận thức mà học sinh đạt được trong hoạt động Cơ sở dữ liệu.';
$string['indicator:cognitivedepthdef'] = 'Cơ sở dữ liệu nhận thức';
$string['indicator:cognitivedepthdef_help'] = 'Người tham gia đã đạt đến tỷ lệ phần trăm tương tác nhận thức do các hoạt động Cơ sở dữ liệu cung cấp trong khoảng thời gian phân tích này (Cấp độ = Không xem, Xem, Gửi)';
$string['indicator:socialbreadth'] = 'Cơ sở dữ liệu xã hội';
$string['indicator:socialbreadth_help'] = 'Chỉ số này dựa trên phạm vi xã hội mà học sinh đạt được trong hoạt động Cơ sở dữ liệu.';
$string['indicator:socialbreadthdef'] = 'Cơ sở dữ liệu xã hội';
$string['indicator:socialbreadthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác xã hội này do các hoạt động Cơ sở dữ liệu cung cấp trong khoảng thời gian phân tích này (Cấp độ = Không tham gia, Một mình người tham gia)';
$string['insufficiententries'] = 'cần thêm mục để xem cơ sở dữ liệu này';
$string['invalidpreset'] = '{$a} không phải là cài đặt trước.';
$string['latlongdownloadallhint'] = 'Liên kết tải xuống cho tất cả các mục dưới dạng KML';
$string['latlongkmllabelling'] = 'Cách gắn nhãn các mục trong tệp KML (Google Earth)';
$string['latlonglinkservicesdisplayed'] = 'Dịch vụ liên kết để hiển thị';
$string['listview'] = 'Chế độ xem danh sách';
$string['manageapproved'] = 'Cho phép chỉnh sửa các mục đã được phê duyệt';
$string['manageapproved_help'] = 'Cho phép học sinh chỉnh sửa hoặc xoá bài viết của mình sau khi được phê duyệt. Các mục đã chỉnh sửa sẽ cần phải được phê duyệt lại.';
$string['managefields'] = 'Quản lý các trường';
$string['mapexistingfield'] = 'Bản đồ tới {$a}';
$string['mapping:applypresets'] = 'Áp dụng giá trị đặt trước';
$string['mapping:dialogtitle:usepreset'] = 'Áp dụng giá trị đặt trước {$a}?';
$string['mapping:fieldstocreate'] = 'Các trường sẽ được tạo: {$a}';
$string['mapping:fieldstodelete'] = 'Các trường hiện có cần xoá: {$a}';
$string['mapping:mapfields'] = 'Các trường bản đồ';
$string['mapping:warningmessagedelete'] = 'Nếu các trường cần xoá có cùng loại với các trường mới trong cài đặt sẵn mà bạn đang áp dụng, thì bạn có thể ánh xạ chúng trong các trường Bản đồ.';
$string['mapping:warningmessagedeleteandcreate'] = 'Nếu các trường cần xoá có cùng loại với các trường sẽ được tạo, bạn có thể ánh xạ chúng trong các trường Bản đồ.';
$string['mappingwarning'] = 'Tất cả các trường cũ không được ánh xạ tới trường mới sẽ bị mất và tất cả dữ liệu trong trường đó sẽ bị xoá.';
$string['maxentries'] = 'Số lượng mục tối đa';
$string['maxentries_help'] = 'Số lượng bài dự thi tối đa mà một học sinh được phép gửi cho hoạt động này.';
$string['missingdata'] = 'ID dữ liệu hoặc đối tượng phải được cung cấp cho lớp trường.';
$string['missingfield'] = 'Lỗi lập trình viên: Bạn phải chỉ định trường và/hoặc dữ liệu khi xác định lớp trường.';
$string['missingfieldtype'] = 'Không tìm thấy loại trường cho {$a->name}';
$string['missingfieldtypeimport'] = 'Các trường sau không được nhập vì loại trường tương ứng của chúng chưa được cài đặt:';
$string['missingfieldtypes'] = 'Các trường sau chưa được cài đặt loại trường tương ứng và sẽ không được đưa vào biểu mẫu Thêm mục nhập. Bạn cần kiểm tra mẫu Thêm mục nhập và xoá mọi tên trường.';
$string['modulename_help'] = '#### Các tính năng chính
* Xác định thông tin mà mỗi mục nên bao gồm, chẳng hạn như văn bản, ngày tháng, hình ảnh hoặc liên kết
* Tuỳ chỉnh cách hiển thị các mục
* Cho phép học sinh thêm mục, xếp hạng hoặc nhận xét về tác phẩm của nhau
* Phê duyệt các mục trước khi chúng hiển thị hoặc xuất bản chúng trực tiếp

 #### Các cách sử dụng it
* Tạo bộ sưu tập các bài viết có tóm tắt do học sinh viết
* Xây dựng bộ sưu tập hình ảnh có chú thích
* Phát triển một bộ tài nguyên có thể tìm kiếm theo tác giả, chủ đề hoặc từ khoá
* Hiển thị tác phẩm do học sinh tạo để đánh giá và đánh giá ngang hàng';
$string['modulename_summary'] = 'Xây dựng một bộ sưu tập các mục được chia sẻ và có thể tìm kiếm được, như thư mục hoặc thư viện, mà học sinh có thể đóng góp.';
$string['modulename_tip'] = 'Để bắt đầu nhanh, hãy sử dụng một trong các cài đặt sẵn có sẵn như thư viện hình ảnh, tạp chí hoặc danh sách tài nguyên.';
$string['multientry'] = 'Mục nhập lặp lại';
$string['myentries'] = 'Mục nhập của tôi';
$string['newentry'] = 'Mục mới';
$string['newfield_help'] = 'Một trường cho phép nhập dữ liệu. Mỗi mục trong hoạt động cơ sở dữ liệu có thể có nhiều trường thuộc nhiều loại, chẳng hạn như trường ngày, cho phép người tham gia chọn ngày, tháng và năm từ menu thả xuống, trường hình ảnh, cho phép người tham gia tải lên tệp hình ảnh hoặc trường hộp kiểm, cho phép người tham gia chọn một hoặc nhiều tuỳ chọn.

 Mỗi trường phải có một tên trường duy nhất. Mô tả trường là tuỳ chọn.';
$string['nodefinedfields'] = 'Giá trị đặt trước mới không có trường được xác định!';
$string['nofields'] = 'Chưa có trường nào';
$string['nomatch'] = 'Không tìm thấy mục phù hợp!';
$string['nopreviewavailable'] = 'Không có bản xem trước nào cho {$a}';
$string['norecords'] = 'Chưa có mục nào';
$string['notapproved'] = 'Đang chờ phê duyệt';
$string['notapprovederror'] = 'Mục nhập chưa được phê duyệt.';
$string['notemplates'] = 'Chưa có mẫu nào';
$string['notinjectivemap'] = 'Không phải là bản đồ tiêm chích';
$string['numberofentriestoapprove'] = 'Bài dự thi cần phê duyệt: {$a}';
$string['numberrssarticles'] = 'Các mục trong nguồn cấp dữ liệu RSS';
$string['numrecords'] = '{$a} mục';
$string['ods'] = '<abbr title="OpenDocument Spreadsheet">ODS</abbr>&nbsp;(OpenOffice)';
$string['otherfields'] = 'Tất cả các lĩnh vực khác';
$string['overrwritedesc'] = 'Thay thế giá trị đặt trước hiện có bằng tên này và ghi đè nội dung của nó';
$string['overwrite'] = 'Ghi đè';
$string['overwritesettings'] = 'Ghi đè các cài đặt hiện tại như nhận xét, xếp hạng, v.v.';
$string['page-mod-data-x'] = 'Bất kỳ trang mô-đun hoạt động cơ sở dữ liệu nào';
$string['pagesize'] = 'Mục nhập trên mỗi trang';
$string['portfolionotfile'] = 'Xuất sang danh mục đầu tư thay vì tệp (chỉ csv và Leap2a)';
$string['presetdeleted'] = 'Đặt trước đã bị xoá.';
$string['presetinfo'] = 'Việc lưu làm giá trị đặt trước sẽ xuất bản mẫu này. Những người dùng khác có thể sử dụng nó trong cơ sở dữ liệu của họ.';
$string['presetnotselected'] = 'Không có giá trị đặt trước nào được chọn.';
$string['presets'] = 'cài đặt trước';
$string['presetshelp'] = 'Chọn một cài đặt trước để sử dụng làm điểm bắt đầu.';
$string['preview'] = 'Xem trước {$a}';
$string['previewaction'] = 'Xem trước';
$string['privacy:metadata:data_content:fieldid'] = 'ID định nghĩa trường';
$string['recordapproved'] = 'Mục nhập đã được phê duyệt';
$string['recorddeleted'] = 'Đã xoá mục nhập';
$string['recorddisapproved'] = 'Mục nhập không được chấp thuận';
$string['recordsnotsaved'] = 'Không có mục nào được lưu. Vui lòng kiểm tra định dạng của tập tin được tải lên.';
$string['recordssaved'] = 'mục đã lưu';
$string['requireapproval_help'] = 'Giáo viên phải phê duyệt các mục trước khi chúng hiển thị cho mọi người.';
$string['requiredentries'] = 'Các mục cần thiết để hoàn thành (cũ)';
$string['requiredentries_help'] = 'Nếu được đặt, một thông báo sẽ hiển thị cho biết số lượng mục nhập cần thiết để hoàn thành. Lưu ý rằng cài đặt này không được kết nối với việc hoàn thành hoạt động.

 Đối với các mục nhập cần thiết để hoàn thành hoạt động, nên sử dụng cài đặt hoàn thành Hoạt động mới \'Yêu cầu mục nhập\'. Để xoá hoàn toàn cài đặt này, hãy đặt thành không, sau đó lưu thay đổi.
Thay vào đó, vui lòng sử dụng các trường bắt buộc Mục nhập trong phần Hoàn thành hoạt động.';
$string['requiredentriestoview'] = 'Yêu cầu nhập thông tin trước khi xem';
$string['requiredentriestoview_help'] = 'Số lượng mục mà một học sinh phải thêm trước khi họ có thể xem các mục từ các học sinh khác.

 Điều này không tương thích với bộ lọc tự động liên kết cơ sở dữ liệu.';
$string['requiredentrieswarning'] = 'Cài đặt này đã được thay thế bằng cài đặt hoàn thành Hoạt động "Yêu cầu mục nhập"';
$string['resetalltemplates'] = 'Đặt lại tất cả các mẫu';
$string['resetalltemplatesconfirm'] = 'Bạn sắp xoá tất cả các mẫu cho cài đặt trước hiện tại của mình. Nếu sau này bạn muốn khôi phục các mẫu, bạn cần chọn lại cài đặt trước trong tab \'Cài đặt trước\'.';
$string['resetalltemplatesconfirmtitle'] = 'Đặt lại tất cả các mẫu?';
$string['resettemplateconfirm'] = 'Thao tác này sẽ xoá vĩnh viễn {$a} cho cài đặt trước hiện tại của bạn.';
$string['resettemplateconfirmtitle'] = 'Đặt lại mẫu?';
$string['resizingimages'] = 'Đang thay đổi kích thước hình thu nhỏ của hình ảnh...';
$string['rssglobaldisabled'] = 'Bị vô hiệu hoá. Xem các biến cấu hình trang web.';
$string['saveaspreset'] = 'Xuất bản cài sẵn trên trang web này';
$string['saveaspreset_help'] = 'Tính năng lưu dưới dạng đặt trước xuất bản các mẫu và trường dưới dạng đặt trước mà những người khác trên trang web có thể sử dụng. (Bạn có thể xoá nó khỏi danh sách cài đặt trước bất kỳ lúc nào.)';
$string['saveaspresetmissingcapability'] = 'Người dùng không có quyền lưu cơ sở dữ liệu làm cài đặt trước.';
$string['savedataaspreset'] = 'Lưu tất cả các trường và mẫu và xuất bản dưới dạng cài sẵn trên trang này';
$string['savesuccess'] = 'Đã lưu giá trị đặt trước. <a href="{$a->url}">Xem trước cài sẵn</a>';
$string['search:entry'] = 'Cơ sở dữ liệu - mục';
$string['searchresults'] = 'Các bài viết có chứa "{$a}"';
$string['selectfordeletion'] = 'Chọn mục để xoá';
$string['showall'] = 'Hiển thị tất cả các mục';
$string['showmore'] = 'Hiển thị thêm';
$string['singleview'] = 'Chế độ xem đơn';
$string['startbuilding'] = 'Bắt đầu xây dựng hoạt động của bạn';
$string['subplugintype_datapreset'] = 'cài sẵn';
$string['subplugintype_datapreset_plural'] = 'cài đặt trước';
$string['templatereset'] = 'Đặt lại mẫu';
$string['templateresetall'] = 'Đặt lại tất cả các mẫu';
$string['templatesnavigation'] = 'Mẫu điều hướng cấp ba';
$string['textarea'] = 'Vùng văn bản';
$string['totalentries'] = 'Tổng số mục';
$string['undefinedprocessactionmethod'] = 'Không có phương thức hành động nào được xác định trong Data_Preset để xử lý hành động "{$a}".';
$string['unknown'] = 'Trường không xác định';
$string['uploadrecords'] = 'Nhập mục nhập';
$string['uploadrecords_help'] = 'Nhập các mục nhập mà bạn đã xuất từ cơ sở dữ liệu khác, qua CSV hoặc ZIP chứa tệp CSV (nếu tệp được bao gồm trong quá trình xuất).

 Ngoài ra, để tạo tệp CSV để nhập, hãy thêm một mục nhập vào cơ sở dữ liệu rồi xuất nó. Chỉnh sửa tệp CSV và thêm nhiều mục nhập hơn.';
$string['usepredefinedset'] = 'Sử dụng bộ được xác định trước';
$string['usepreset'] = 'Sử dụng cài đặt trước này';
$string['usestandard'] = 'Sử dụng cài đặt trước';
$string['usestandard_help'] = 'Để sử dụng cài đặt trước có sẵn cho toàn bộ trang web, hãy chọn cài đặt đó từ danh sách. (Nếu bạn đã thêm một giá trị đặt sẵn vào danh sách bằng tính năng lưu làm giá trị đặt sẵn thì bạn có tuỳ chọn xoá nó.)';
$string['viewentries'] = 'Xem các mục';
$string['viewnavigation'] = 'Chế độ xem điều hướng bậc ba';
$string['viewtemplates'] = 'Xem mẫu';
$string['viewtodatevalidation'] = 'Ngày chỉ đọc cho đến nay không thể trước ngày chỉ đọc.';
