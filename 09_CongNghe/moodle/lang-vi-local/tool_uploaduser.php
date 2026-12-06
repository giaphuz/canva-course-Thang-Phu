<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['allowsuspends'] = 'Cho phép tạm dừng và kích hoạt tài khoản';
$string['assignedsysrole'] = 'Vai trò hệ thống được chỉ định {$a}';
$string['clidefault'] = 'Mặc định:';
$string['clierrorargument'] = 'Giá trị của đối số --{$a->name} không hợp lệ. Giá trị được phép: {$a->values}';
$string['clifile'] = 'Đường dẫn đến tệp CSV chứa dữ liệu người dùng. Yêu cầu.';
$string['clifilenotreadable'] = 'Tệp {$a} không tồn tại hoặc không thể đọc được';
$string['clihelp'] = 'In ra sự trợ giúp này.';
$string['climissingargument'] = 'Đối số --{$a} là bắt buộc';
$string['clititle'] = 'Dòng lệnh Tải lên công cụ người dùng.';
$string['clivalidationerror'] = 'Lỗi xác thực:';
$string['csvcontainserrors'] = 'Đã tìm thấy lỗi trong tệp CSV. Các hàng không hợp lệ sẽ bị bỏ qua.';
$string['csvdelimiter'] = 'Dấu phân cách CSV';
$string['duplicateemail'] = 'Đã phát hiện nhiều người dùng có email {$a}';
$string['duplicatevalueupload'] = 'Giá trị này đã được sử dụng trong tệp người dùng được tải lên.';
$string['errormnetadd'] = 'Không thể thêm người dùng từ xa';
$string['errorprefix'] = 'Lỗi:';
$string['examplecsv'] = 'Tệp văn bản ví dụ';
$string['examplecsv_help'] = 'Để sử dụng tệp văn bản mẫu, hãy tải xuống rồi mở tệp bằng trình chỉnh sửa văn bản hoặc bảng tính. Giữ nguyên dòng đầu tiên, sau đó chỉnh sửa các dòng (bản ghi) sau và thêm dữ liệu người dùng của bạn, thêm nhiều dòng nếu cần. Lưu tệp dưới dạng CSV sau đó tải nó lên.

 Tệp văn bản mẫu cũng có thể được sử dụng để thử nghiệm vì bạn có thể xem trước dữ liệu người dùng và có thể chọn huỷ hành động trước khi tài khoản người dùng được tạo.';
$string['infoprefix'] = 'Thông tin:';
$string['invalidtheme'] = 'Chủ đề "{$a}" chưa được cài đặt và sẽ bị bỏ qua.';
$string['invalidupdatetype'] = 'Không thể chọn tuỳ chọn này với loại tải lên đã chọn.';
$string['invaliduserdatavalues'] = 'Đã tìm thấy dữ liệu không chính xác ({$a->values}) cho người dùng {$a->username}. Dữ liệu này đã được sửa hoặc xoá.';
$string['linex'] = 'Dòng {$a}';
$string['matchemail'] = 'Trùng khớp về địa chỉ email';
$string['notheme'] = 'Không có chủ đề nào được xác định cho người dùng này.';
$string['pluginname'] = 'Tải lên của người dùng';
$string['privacy:metadata'] = 'Plugin tải lên người dùng không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['requiredtemplate'] = 'Bắt buộc. Bạn có thể sử dụng cú pháp mẫu tại đây (%l = họ, %f = tên, %u = tên người dùng). Xem trợ giúp để biết chi tiết và ví dụ.';
$string['unassignedsysrole'] = 'Vai trò hệ thống chưa được chỉ định {$a}';
$string['uploadpicture_baduserfield'] = 'Thuộc tính người dùng được chỉ định không hợp lệ. Xin vui lòng thử lại.';
$string['uploadpicture_cannotmovezip'] = 'Không thể di chuyển tệp zip vào thư mục tạm thời.';
$string['uploadpicture_cannotprocessdir'] = 'Không thể xử lý các tập tin được giải nén.';
$string['uploadpicture_cannotsave'] = 'Không thể lưu ảnh cho người dùng {$a}. Kiểm tra tập tin ảnh gốc.';
$string['uploadpicture_cannotunzip'] = 'Không thể giải nén tập tin hình ảnh.';
$string['uploadpicture_invalidfilename'] = 'Tệp ảnh {$a} có các ký tự không hợp lệ trong tên của nó. Bỏ qua.';
$string['uploadpicture_overwrite'] = 'Ghi đè lên hình ảnh người dùng hiện có?';
$string['uploadpicture_userfield'] = 'Thuộc tính người dùng sẽ sử dụng để khớp với hình ảnh:';
$string['uploadpicture_usernotfound'] = 'Người dùng có giá trị \'{$a->userfield}\' là \'{$a->uservalue}\' không tồn tại. Bỏ qua.';
$string['uploadpicture_userskipped'] = 'Bỏ qua người dùng {$a} (đã có ảnh).';
$string['uploadpicture_userupdated'] = 'Hình ảnh được cập nhật cho người dùng {$a}.';
$string['uploadpictures'] = 'Tải lên hình ảnh người dùng';
$string['uploadpictures_help'] = 'Hình ảnh của người dùng có thể được tải lên dưới dạng tệp zip của tệp hình ảnh. Các tệp hình ảnh phải được đặt tên là selected-user-attribute.extension, ví dụ user1234.jpg cho người dùng có tên người dùng user1234.';
$string['uploaduser:uploaduserpictures'] = 'Tải lên hình ảnh người dùng';
$string['uploadusers_help'] = 'Người dùng có thể được tải lên (và tuỳ chọn đăng ký các khoá học) thông qua tệp văn bản. Định dạng của tệp phải như sau:

 * Mỗi dòng của tệp chứa một bản ghi
* Mỗi bản ghi là một chuỗi dữ liệu được phân tách bằng dấu phân cách đã chọn
* Bản ghi đầu tiên chứa danh sách các tên trường xác định định dạng của phần còn lại của tệp
* Tên trường bắt buộc là tên người dùng, mật khẩu, tên, họ, email';
$string['uploaduserspreview'] = 'Tải lên bản xem trước của người dùng';
$string['uploadusersresult'] = 'Tải lên kết quả của người dùng';
$string['useraccountuptodate'] = 'Người dùng cập nhật';
$string['usersweakpassword'] = 'Người dùng có mật khẩu yếu';
$string['userthemesnotallowed'] = 'Chủ đề người dùng không được bật nên mọi nội dung có trong tệp người dùng tải lên sẽ bị bỏ qua.';
$string['uubulk'] = 'Chọn cho các hành động của người dùng hàng loạt';
$string['uulegacy1role'] = '(Sinh viên gốc) loạiN=1';
$string['uulegacy2role'] = '(Giáo viên gốc) loạiN=2';
$string['uulegacy3role'] = '(Bản gốc giáo viên không biên tập) typeN=3';
$string['uunoemailduplicates'] = 'Ngăn chặn trùng lặp địa chỉ email';
$string['uuoptype_addinc'] = 'Thêm tất cả, nối số vào tên người dùng nếu cần';
$string['uuoptype_addnew'] = 'Chỉ thêm mới, bỏ qua người dùng hiện tại';
$string['uuoptype_addupdate'] = 'Thêm mới và cập nhật người dùng hiện có';
$string['uuoptype_update'] = 'Chỉ cập nhật người dùng hiện tại';
$string['uupasswordcron'] = 'Được tạo bằng cron';
$string['uustandardusernames'] = 'Chuẩn hoá tên người dùng';
$string['uuupdateall'] = 'Ghi đè bằng tệp và mặc định';
$string['uuupdatefromfile'] = 'Ghi đè bằng tập tin';
$string['uuupdatemissing'] = 'Điền vào phần còn thiếu trong tệp và mặc định';
$string['uuusernametemplate'] = 'Mẫu tên người dùng';
$string['warningprefix'] = 'Cảnh báo:';
