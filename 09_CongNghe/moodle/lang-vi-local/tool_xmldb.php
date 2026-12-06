<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['actual'] = 'thực tế';
$string['addpersistent'] = 'Thêm các trường liên tục bắt buộc';
$string['aftertable'] = 'Sau bảng:';
$string['back'] = 'Quay lại';
$string['backtomainview'] = 'Quay lại phần chính';
$string['cannotuseidfield'] = 'Không thể chèn trường "id". Đó là một cột tự động số';
$string['change'] = 'Thay đổi';
$string['charincorrectlength'] = 'Độ dài không chính xác cho trường char';
$string['check_bigints'] = 'Tìm số nguyên cơ sở dữ liệu không chính xác';
$string['check_defaults'] = 'Tìm kiếm các giá trị mặc định không nhất quán';
$string['check_foreign_keys'] = 'Tìm kiếm vi phạm khoá ngoại';
$string['check_indexes'] = 'Tìm kiếm các chỉ mục cơ sở dữ liệu bị thiếu';
$string['checkbigints'] = 'Kiểm tra số nguyên';
$string['checkdefaults'] = 'Kiểm tra mặc định';
$string['checkforeignkeys'] = 'Kiểm tra khoá ngoại';
$string['checkindexes'] = 'Kiểm tra chỉ mục';
$string['completelogbelow'] = '(xem nhật ký đầy đủ của tìm kiếm bên dưới)';
$string['confirmcheckbigints'] = 'Chức năng này tìm kiếm <a href="https://tracker.moodle.org/browse/MDL-11038">các trường số nguyên có khả năng không chính xác</a> trong máy chủ Moodle của bạn, tạo ra (nhưng không thực thi!) các câu lệnh SQL cần thiết để tất cả các số nguyên trong cơ sở dữ liệu của bạn được xác định chính xác.

 Sau khi được tạo, bạn có thể sao chép các câu lệnh và thực thi chúng một cách an toàn trong giao diện SQL yêu thích của mình (hãy nhớ sao lưu dữ liệu của bạn trước).

 Bạn nên chạy phiên bản (+) mới nhất có sẵn của bản phát hành Moodle của bạn trước khi thực hiện tìm kiếm các số nguyên không chính xác.

 Chức năng này không thực hiện bất kỳ hành động nào đối với cơ sở dữ liệu (nó chỉ đọc từ cơ sở dữ liệu), do đó có thể được thực thi một cách an toàn bất kỳ lúc nào.';
$string['confirmcheckdefaults'] = 'Chức năng này tìm kiếm các giá trị mặc định không nhất quán trong máy chủ Moodle của bạn, tạo ra (nhưng không thực thi!) các câu lệnh SQL cần thiết để có tất cả các giá trị mặc định được xác định đúng.

 Sau khi được tạo, bạn có thể sao chép các câu lệnh và thực thi chúng một cách an toàn trong giao diện SQL yêu thích của mình (hãy nhớ sao lưu dữ liệu của bạn trước).

 Bạn nên chạy phiên bản (+) mới nhất có sẵn của bản phát hành Moodle của bạn trước khi thực hiện tìm kiếm các giá trị mặc định không nhất quán.

 Chức năng này không thực hiện bất kỳ hành động nào đối với cơ sở dữ liệu (nó chỉ đọc từ cơ sở dữ liệu), do đó có thể được thực thi một cách an toàn bất kỳ lúc nào.';
$string['confirmcheckforeignkeys'] = 'Chức năng này tìm kiếm các vi phạm tiềm ẩn đối với khoá ngoại được xác định trong định nghĩa install.xml. (Moodle hiện không tạo ra các ràng buộc khoá ngoại thực tế trong cơ sở dữ liệu, đó là lý do tại sao dữ liệu không hợp lệ có thể xuất hiện.)

 Bạn nên chạy phiên bản (+ phiên bản) mới nhất có sẵn của bản phát hành Moodle của bạn trước khi thực hiện tìm kiếm các vi phạm tiềm ẩn đối với khoá ngoại.

 Chức năng này không thực hiện bất kỳ hành động nào đối với cơ sở dữ liệu (nó chỉ đọc từ cơ sở dữ liệu), do đó có thể được thực thi một cách an toàn bất kỳ lúc nào.';
$string['confirmcheckindexes'] = 'Chức năng này sẽ tìm kiếm các chỉ mục có thể bị thiếu trong máy chủ Moodle của bạn, tạo ra (nhưng không thực thi!) các câu lệnh SQL cần thiết để giữ cho mọi thứ luôn được cập nhật.

 Sau khi được tạo, bạn có thể sao chép các câu lệnh và thực thi chúng một cách an toàn trong giao diện SQL yêu thích của mình (hãy nhớ sao lưu dữ liệu của bạn trước).

 Bạn nên chạy phiên bản (+) mới nhất có sẵn của bản phát hành Moodle của bạn trước khi thực hiện tìm kiếm các chỉ mục bị thiếu.

 Chức năng này không thực hiện bất kỳ hành động nào đối với cơ sở dữ liệu (nó chỉ đọc từ cơ sở dữ liệu), do đó có thể được thực thi một cách an toàn bất kỳ lúc nào.';
$string['confirmdeletefield'] = 'Bạn có chắc chắn muốn xoá trường này không:';
$string['confirmdeleteindex'] = 'Bạn có chắc chắn muốn xoá chỉ mục:';
$string['confirmdeletekey'] = 'Bạn có hoàn toàn chắc chắn rằng bạn muốn xoá khoá:';
$string['confirmdeletetable'] = 'Bạn có chắc chắn muốn xoá bảng:';
$string['confirmdeletexmlfile'] = 'Bạn có hoàn toàn chắc chắn rằng bạn muốn xoá tập tin:';
$string['confirmrevertchanges'] = 'Bạn có hoàn toàn chắc chắn rằng bạn muốn hoàn nguyên các thay đổi được thực hiện trên:';
$string['create'] = 'Tạo';
$string['createtable'] = 'Tạo bảng:';
$string['defaultincorrect'] = 'Mặc định không chính xác';
$string['delete'] = 'Xoá';
$string['delete_field'] = 'Xoá trường';
$string['delete_index'] = 'Xoá chỉ mục';
$string['delete_key'] = 'Xoá phím';
$string['delete_table'] = 'Xoá bảng';
$string['delete_xml_file'] = 'Xoá tệp XML';
$string['doc'] = 'bác sĩ';
$string['docindex'] = 'Chỉ số tài liệu:';
$string['documentationintro'] = 'Tài liệu này được tạo tự động từ định nghĩa cơ sở dữ liệu XMLDB. Nó chỉ có sẵn bằng tiếng Anh.';
$string['down'] = 'xuống';
$string['duplicate'] = 'trùng lặp';
$string['duplicatefieldname'] = 'Đã tồn tại một trường khác có tên đó';
$string['duplicatefieldsused'] = 'Các trường trùng lặp được sử dụng';
$string['duplicateindexname'] = 'Tên chỉ mục trùng lặp';
$string['duplicatekeyname'] = 'Một khoá khác có tên đó tồn tại';
$string['duplicatetablename'] = 'Một bảng khác có tên đó tồn tại';
$string['edit'] = 'Chỉnh sửa';
$string['edit_field'] = 'Chỉnh sửa trường';
$string['edit_field_save'] = 'Lưu trường';
$string['edit_index'] = 'Chỉnh sửa chỉ mục';
$string['edit_index_save'] = 'Lưu chỉ mục';
$string['edit_key'] = 'Chỉnh sửa phím';
$string['edit_key_save'] = 'Lưu khoá';
$string['edit_table'] = 'Chỉnh sửa bảng';
$string['edit_table_save'] = 'Lưu bảng';
$string['edit_xml_file'] = 'Chỉnh sửa tệp XML';
$string['enumvaluesincorrect'] = 'Giá trị không chính xác cho trường enum';
$string['expected'] = 'Dự kiến';
$string['extensionrequired'] = 'Rất tiếc - cần có phần mở rộng PHP \'{$a}\' cho hành động này. Vui lòng cài đặt tiện ích mở rộng nếu bạn muốn sử dụng tính năng này.';
$string['extraindexesfound'] = 'Đã tìm thấy chỉ mục bổ sung';
$string['field'] = 'trường';
$string['fieldnameempty'] = 'Trường tên trống';
$string['fields'] = 'Trường';
$string['fieldsnotintable'] = 'Trường không tồn tại trong bảng';
$string['fieldsusedinindex'] = 'Trường này được sử dụng làm chỉ mục';
$string['fieldsusedinkey'] = 'Trường này được sử dụng làm khoá.';
$string['filemodifiedoutfromeditor'] = 'Cảnh báo: Tệp được sửa đổi cục bộ trong khi sử dụng Trình soạn thảo XMLDB. Việc lưu sẽ ghi đè lên những thay đổi cục bộ.';
$string['filenotwriteable'] = 'Tập tin không thể ghi được';
$string['fkunknownfield'] = 'Khoá ngoại {$a->keyname} trên bảng {$a->tablename} trỏ đến trường không tồn tại {$a->reffield} trong bảng được tham chiếu {$a->reftable}.';
$string['fkunknowntable'] = 'Khoá ngoại {$a->keyname} trên bảng {$a->tablename} trỏ đến bảng không tồn tại {$a->reftable}.';
$string['fkviolationdetails'] = 'Khoá ngoại {$a->keyname} trên bảng {$a->tablename} bị vi phạm bởi {$a->numviolations} trong số {$a->numrows} hàng.';
$string['float2numbernote'] = 'Lưu ý: Mặc dù các trường "float" được XMLDB hỗ trợ 100% nhưng thay vào đó, bạn nên di chuyển sang các trường "số".';
$string['floatincorrectdecimals'] = 'Số thập phân không chính xác cho trường float';
$string['floatincorrectlength'] = 'Độ dài không chính xác cho trường float';
$string['generate_all_documentation'] = 'Tất cả các tài liệu';
$string['generate_documentation'] = 'Tài liệu';
$string['gotolastused'] = 'Chuyển đến tập tin được sử dụng lần cuối';
$string['incorrectfieldname'] = 'Tên không chính xác';
$string['incorrectindexname'] = 'Tên chỉ mục không chính xác';
$string['incorrectkeyname'] = 'Tên khoá không chính xác';
$string['incorrecttablename'] = 'Tên bảng không chính xác';
$string['index'] = 'chỉ mục';
$string['indexes'] = 'Chỉ mục';
$string['indexnameempty'] = 'Tên chỉ mục trống';
$string['integerincorrectlength'] = 'Độ dài không chính xác cho trường số nguyên';
$string['key'] = 'Chìa khoá';
$string['keynameempty'] = 'Tên khoá không được để trống';
$string['keys'] = 'Phím';
$string['listreservedwords'] = 'Danh sách các từ dành riêng<br />(được sử dụng để cập nhật <a href="https://docs.moodle.org/en/XMLDB_reserved_words" target="_blank">XMLDB các từ dành riêng</a>)';
$string['load'] = 'Tải';
$string['main_view'] = 'Chế độ xem chính';
$string['masterprimaryuniqueordernomatch'] = 'Các trường trong khoá ngoại của bạn phải được liệt kê theo cùng thứ tự như chúng được liệt kê trong KHÓA ĐỘC ĐÁO trên bảng được tham chiếu.';
$string['missing'] = 'Thiếu';
$string['missingindexes'] = 'Tìm thấy chỉ mục bị thiếu';
$string['mustselectonefield'] = 'Bạn phải chọn một trường để xem các hành động liên quan đến trường!';
$string['mustselectoneindex'] = 'Bạn phải chọn một chỉ mục để xem các hành động liên quan đến chỉ mục!';
$string['mustselectonekey'] = 'Bạn phải chọn một phím để xem các hành động liên quan chính!';
$string['new_table_from_mysql'] = 'Bảng mới từ MySQL';
$string['newfield'] = 'Trường mới';
$string['newindex'] = 'Chỉ mục mới';
$string['newkey'] = 'Chìa khoá mới';
$string['newtable'] = 'Bảng mới';
$string['newtablefrommysql'] = 'Bảng mới từ MySQL';
$string['nofieldsspecified'] = 'Không có trường nào được chỉ định';
$string['nomasterprimaryuniquefound'] = '(Các) cột mà tham chiếu khoá ngoại của bạn phải được bao gồm trong KEY chính hoặc duy nhất trong bảng được tham chiếu. Lưu ý rằng cột có CHỈ SỐ ĐỘC ĐÁO là không đủ tốt.';
$string['nomissingorextraindexesfound'] = 'Không tìm thấy chỉ mục nào bị thiếu hoặc bổ sung nên không cần thực hiện thêm hành động nào.';
$string['noreffieldsspecified'] = 'Không có trường tham chiếu nào được chỉ định';
$string['noreftablespecified'] = 'Không tìm thấy bảng tham chiếu được chỉ định';
$string['noviolatedforeignkeysfound'] = 'Không tìm thấy khoá ngoại bị vi phạm';
$string['nowrongdefaultsfound'] = 'Không tìm thấy giá trị mặc định không nhất quán. Cơ sở dữ liệu của bạn không cần thực hiện thêm bất kỳ hành động nào.';
$string['nowrongintsfound'] = 'Không có số nguyên không chính xác đã được tìm thấy. Cơ sở dữ liệu của bạn không cần thực hiện thêm bất kỳ hành động nào.';
$string['numberincorrectdecimals'] = 'Số thập phân không chính xác cho trường số';
$string['numberincorrectlength'] = 'Độ dài không chính xác cho trường số';
$string['numberincorrectwholepart'] = 'Phần nguyên quá lớn đối với trường số';
$string['pendingchanges'] = 'Lưu ý: Bạn đã thực hiện các thay đổi đối với tệp này. Họ có thể được cứu bất cứ lúc nào.';
$string['pendingchangescannotbesaved'] = 'Có những thay đổi trong tập tin này nhưng chúng không thể được lưu lại! Vui lòng xác minh rằng cả thư mục và "install.xml" trong đó đều có quyền ghi cho máy chủ web.';
$string['pendingchangescannotbesavedreload'] = 'Có những thay đổi trong tập tin này nhưng chúng không thể được lưu lại! Vui lòng xác minh rằng cả thư mục và "install.xml" trong đó đều có quyền ghi cho máy chủ web. Sau đó tải lại trang này và bạn sẽ có thể lưu những thay đổi đó.';
$string['persistentfieldscomplete'] = 'Các trường sau đã được thêm vào: ';
$string['persistentfieldsconfirm'] = 'Bạn có muốn thêm các trường sau:';
$string['persistentfieldsexist'] = 'Các trường sau đã tồn tại: ';
$string['primarykeyonlyallownotnullfields'] = 'Khoá chính không thể rỗng';
$string['privacy:metadata'] = 'Plugin soạn thảo XMLDB không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['reconcile_files'] = 'Tìm kiếm các tệp XMLDB cần đối chiếu';
$string['reconcile_files_intro'] = 'Chức năng này xem xét nội dung của tất cả các tệp XMLDB để xác minh rằng chúng khớp với kết quả tạo ra chúng từ trình soạn thảo XMLDB.

 Một danh sách các tệp cần được đối chiếu (tái tạo) sẽ được hiển thị và trình soạn thảo XMLDB có thể được sử dụng để sửa chúng.';
$string['reconcile_files_no'] = 'Tất cả các tập tin đều ổn. Không cần phải hoà giải.';
$string['reconcile_files_yes'] = 'Tìm thấy các tập tin để đối chiếu: ';
$string['reconcilefiles'] = 'Hoà hợp các tệp XMLDB';
$string['reserved'] = 'Đã đặt trước';
$string['reservedwords'] = 'Từ dành riêng';
$string['revert'] = 'Hoàn nguyên';
$string['revert_changes'] = 'Hoàn nguyên các thay đổi';
$string['save'] = 'Lưu';
$string['searchresults'] = 'Kết quả tìm kiếm';
$string['selectaction'] = 'Chọn hành động:';
$string['selectdb'] = 'Chọn cơ sở dữ liệu:';
$string['selectfieldkeyindex'] = 'Chọn trường/khoá/chỉ mục:';
$string['selectonecommand'] = 'Vui lòng chọn một hành động từ danh sách để xem mã PHP';
$string['selectonefieldkeyindex'] = 'Vui lòng chọn một trường/khoá/chỉ mục từ danh sách để xem mã PHP';
$string['selecttable'] = 'Chọn bảng:';
$string['table'] = 'Bảng';
$string['tablenameempty'] = 'Tên bảng không được để trống';
$string['tables'] = 'Bàn';
$string['unknownfield'] = 'Đề cập đến một trường không xác định';
$string['unknowntable'] = 'Đề cập đến một bảng không xác định';
$string['unload'] = 'Dỡ bỏ';
$string['up'] = 'Lên';
$string['view'] = 'Xem';
$string['view_reserved_words'] = 'Xem các từ dành riêng';
$string['view_structure_php'] = 'Xem cấu trúc PHP';
$string['view_structure_sql'] = 'Xem cấu trúc SQL';
$string['view_table_php'] = 'Xem bảng PHP';
$string['view_table_sql'] = 'Xem bảng SQL';
$string['viewedited'] = 'Xem đã chỉnh sửa';
$string['vieworiginal'] = 'Xem bản gốc';
$string['viewphpcode'] = 'Xem mã PHP';
$string['viewsqlcode'] = 'Xem mã SQL';
$string['viewxml'] = 'XML';
$string['violatedforeignkeys'] = 'Khoá ngoại bị vi phạm';
$string['violatedforeignkeysfound'] = 'Đã tìm thấy khoá ngoại bị vi phạm';
$string['violations'] = 'Vi phạm';
$string['wrong'] = 'sai';
$string['wrongdefaults'] = 'Đã tìm thấy mặc định sai';
$string['wrongints'] = 'Đã tìm thấy số nguyên sai';
$string['wronglengthforenum'] = 'Độ dài không chính xác cho trường enum';
$string['wrongnumberofreffields'] = 'Số trường tham chiếu sai';
$string['wrongreservedwords'] = 'Các từ dành riêng hiện đang được sử dụng<br />(lưu ý rằng tên bảng không quan trọng nếu sử dụng tiền tố $CFG->)';
$string['yesextraindexesfound'] = 'Các chỉ mục bổ sung sau đây đã được tìm thấy.';
$string['yesmissingindexesfound'] = '<p>Một số chỉ mục bị thiếu đã được tìm thấy trong cơ sở dữ liệu của bạn. Dưới đây là thông tin chi tiết của chúng và các câu lệnh SQL cần thiết để thực thi trong giao diện SQL yêu thích của bạn để tạo chúng. Hãy nhớ sao lưu dữ liệu của bạn trước!</p>
<p>Bạn nên thực thi lại tiện ích này để kiểm tra xem không còn tìm thấy chỉ mục nào bị thiếu nữa.</p>';
$string['yeswrongdefaultsfound'] = '<p>Đã tìm thấy một số giá trị mặc định không nhất quán trong cơ sở dữ liệu của bạn. Dưới đây là thông tin chi tiết và các câu lệnh SQL cần thiết để thực thi trong giao diện SQL yêu thích của bạn để khắc phục chúng. Hãy nhớ sao lưu dữ liệu của bạn trước!</p>
<p>Bạn nên thực thi lại tiện ích này để kiểm tra xem không còn tìm thấy giá trị mặc định không nhất quán nào nữa.</p>';
$string['yeswrongintsfound'] = '<p>Một số số nguyên không chính xác đã được tìm thấy trong cơ sở dữ liệu của bạn. Dưới đây là thông tin chi tiết và các câu lệnh SQL cần thiết để thực thi trong giao diện SQL yêu thích của bạn để khắc phục chúng. Hãy nhớ sao lưu dữ liệu của bạn trước!</p>
<p>Bạn nên thực hiện lại tiện ích này để kiểm tra xem không còn tìm thấy số nguyên sai nào nữa.</p>';
