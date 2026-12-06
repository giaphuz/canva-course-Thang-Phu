<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['auth_ldap_ad_create_req'] = 'Không thể tạo tài khoản mới trong Active Directory. Đảm bảo bạn đáp ứng tất cả các yêu cầu để tính năng này hoạt động (kết nối LDAPS, ràng buộc người dùng với các quyền thích hợp, v.v.)';
$string['auth_ldap_attrcreators'] = 'Danh sách các nhóm hoặc bối cảnh mà các thành viên được phép tạo thuộc tính. Tách nhiều nhóm bằng dấu \';\'. Thông thường những cái gì đó như \'cn=teachers,ou=staff,o=myorg\'';
$string['auth_ldap_attrcreators_key'] = 'Người tạo thuộc tính';
$string['auth_ldap_auth_user_create_key'] = 'Tạo người dùng bên ngoài';
$string['auth_ldap_bind_dn_key'] = 'Tên đặc biệt';
$string['auth_ldap_bind_pw_key'] = 'Mật khẩu';
$string['auth_ldap_changepasswordurl_key'] = 'URL thay đổi mật khẩu';
$string['auth_ldap_contexts_key'] = 'Bối cảnh';
$string['auth_ldap_create_context_key'] = 'Bối cảnh cho người dùng mới';
$string['auth_ldap_create_error'] = 'Lỗi tạo người dùng trong LDAP.';
$string['auth_ldap_expiration_key'] = 'Hết hạn';
$string['auth_ldap_expiration_warning_key'] = 'Cảnh báo hết hạn';
$string['auth_ldap_expireattr_key'] = 'Thuộc tính hết hạn';
$string['auth_ldap_gracelogin_key'] = 'Thuộc tính đăng nhập Grace';
$string['auth_ldap_gracelogins_key'] = 'Đăng nhập ân hạn';
$string['auth_ldap_groupecreators'] = 'Danh sách các nhóm hoặc bối cảnh mà các thành viên được phép tạo nhóm. Tách nhiều nhóm bằng dấu \';\'. Thông thường đại loại như \'cn=teachers,ou=staff,o=myorg\'';
$string['auth_ldap_groupecreators_key'] = 'Người tạo nhóm';
$string['auth_ldap_host_url_key'] = 'URL máy chủ';
$string['auth_ldap_ldap_encoding'] = 'Mã hoá được máy chủ LDAP sử dụng, rất có thể là utf-8. Nếu chọn LDAP v2, Active Directory sẽ sử dụng mã hoá được cấu hình của nó, chẳng hạn như cp1252 hoặc cp1250.';
$string['auth_ldap_ldap_encoding_key'] = 'mã hoá LDAP';
$string['auth_ldap_memberattribute_isdn'] = 'Ghi đè xử lý các giá trị thuộc tính thành viên';
$string['auth_ldap_memberattribute_isdn_key'] = 'Thuộc tính thành viên sử dụng dn';
$string['auth_ldap_memberattribute_key'] = 'Thuộc tính thành viên';
$string['auth_ldap_no_mbstring'] = 'Bạn cần phần mở rộng mbstring để tạo người dùng trong Active Directory.';
$string['auth_ldap_noconnect'] = 'Mô-đun LDAP không thể kết nối với máy chủ: {$a}';
$string['auth_ldap_noconnect_all'] = 'Mô-đun LDAP không thể kết nối với bất kỳ máy chủ nào: {$a}';
$string['auth_ldap_noextension'] = 'Mô-đun LDAP PHP dường như không có mặt. Hãy đảm bảo nó đã được cài đặt và kích hoạt nếu bạn muốn sử dụng plugin xác thực này.';
$string['auth_ldap_objectclass_key'] = 'Lớp đối tượng';
$string['auth_ldap_opt_deref_key'] = 'Bí danh tham chiếu';
$string['auth_ldap_passtype'] = 'Chỉ định định dạng của mật khẩu mới hoặc đã thay đổi trong máy chủ LDAP.';
$string['auth_ldap_passtype_key'] = 'Định dạng mật khẩu';
$string['auth_ldap_preventpassindb'] = 'Chọn có để ngăn mật khẩu được lưu trữ trong cơ sở dữ liệu của Moodle.';
$string['auth_ldap_preventpassindb_key'] = 'Ngăn chặn việc lưu mật khẩu vào bộ nhớ đệm';
$string['auth_ldap_rolecontext'] = '{$a->localname} bối cảnh';
$string['auth_ldap_rolecontext_help'] = 'Ngữ cảnh LDAP được sử dụng để chọn ánh xạ <i>{$a->localname}</i>. Tách nhiều nhóm bằng dấu \';\'. Thông thường những nội dung như "cn={$a->shortname},ou=first-ou-with-role-groups,o=myorg; cn={$a->shortname},ou=second-ou-with-role-groups,o=myorg".';
$string['auth_ldap_search_sub_key'] = 'Tìm kiếm ngữ cảnh phụ';
$string['auth_ldap_suspended_attribute'] = 'Tuỳ chọn: Khi được cung cấp, thuộc tính này sẽ được sử dụng để bật/tạm dừng tài khoản người dùng được tạo cục bộ.';
$string['auth_ldap_suspended_attribute_key'] = 'Thuộc tính bị treo';
$string['auth_ldap_unsupportedusertype'] = 'xác thực: ldap user_create() không hỗ trợ loại người dùng đã chọn: {$a}';
$string['auth_ldap_user_attribute_key'] = 'Thuộc tính người dùng';
$string['auth_ldap_user_exists'] = 'Tên người dùng LDAP đã tồn tại.';
$string['auth_ldap_user_type_key'] = 'Loại người dùng';
$string['auth_ldap_usertypeundefined'] = 'config.user_type không được xác định hoặc hàm ldap_expirationtime2unix không hỗ trợ loại đã chọn!';
$string['auth_ldap_usertypeundefined2'] = 'config.user_type không được xác định hoặc hàm ldap_unixi2expirationtime không hỗ trợ loại đã chọn!';
$string['auth_ldap_version_key'] = 'Phiên bản';
$string['auth_ldapnotinstalled'] = 'Không thể sử dụng xác thực LDAP. Mô-đun LDAP PHP chưa được cài đặt.';
$string['auth_ntlmsso'] = 'Trình quản lý mạng LAN công nghệ mới (NTLM) SSO';
$string['auth_ntlmsso_enabled'] = 'Đặt thành có để thử Đăng nhập một lần (SSO) bằng miền NTLM. Lưu ý rằng điều này yêu cầu thiết lập bổ sung trên máy chủ để hoạt động. Để biết chi tiết, hãy xem tài liệu <a href="https://docs.moodle.org/en/NTLM_authentication">NTLM xác thực</a>.';
$string['auth_ntlmsso_enabled_key'] = 'Kích hoạt';
$string['auth_ntlmsso_ie_fastpath'] = 'Đặt để bật đường dẫn nhanh NTLM SSO (bỏ qua các bước nhất định nếu trình duyệt của khách hàng là MS Internet Explorer).';
$string['auth_ntlmsso_ie_fastpath_attempt'] = 'Hãy thử NTLM với tất cả các trình duyệt';
$string['auth_ntlmsso_ie_fastpath_key'] = 'Đường dẫn nhanh Microsoft Internet Explorer (MS IE)';
$string['auth_ntlmsso_ie_fastpath_yesattempt'] = 'Có, hãy thử NTLM với các trình duyệt khác';
$string['auth_ntlmsso_ie_fastpath_yesform'] = 'Có, tất cả các trình duyệt khác đều sử dụng hình thức đăng nhập tiêu chuẩn';
$string['auth_ntlmsso_maybeinvalidformat'] = 'Không thể trích xuất tên người dùng từ tiêu đề REMOTE_USER. Định dạng được cấu hình có đúng không?';
$string['auth_ntlmsso_missing_username'] = 'Bạn cần chỉ định ít nhất %username% ở định dạng tên người dùng từ xa';
$string['auth_ntlmsso_remoteuserformat'] = 'Nếu bạn đã chọn \'NTLM\' trong \'Loại xác thực\', bạn có thể chỉ định định dạng tên người dùng từ xa tại đây. Nếu bạn để trống phần này, định dạng DOMAIN\\tên người dùng mặc định sẽ được sử dụng. Bạn có thể sử dụng trình giữ chỗ <b>%domain%</b> tuỳ chọn để chỉ định vị trí tên miền xuất hiện và trình giữ chỗ <b>%username%</b> bắt buộc để chỉ định vị trí tên người dùng xuất hiện. <br /><br />Một số định dạng được sử dụng rộng rãi là <tt>%domain%\\%username%</tt> (Mặc định của MS Windows), <tt>%domain%/%username%</tt>, <tt>%domain%+%username%</tt> và chỉ <tt>%username%</tt> (nếu không có phần miền).';
$string['auth_ntlmsso_remoteuserformat_key'] = 'Định dạng tên người dùng từ xa';
$string['auth_ntlmsso_subnet'] = 'Nếu được đặt, nó sẽ chỉ thử SSO với các máy khách trong mạng con này. Định dạng: xxx.xxx.xxx.xxx/bitmask. Phân tách nhiều mạng con bằng \',\' (dấu phẩy).';
$string['auth_ntlmsso_subnet_key'] = 'Mạng con';
$string['auth_ntlmsso_type'] = 'Phương thức xác thực được định cấu hình trong máy chủ web để xác thực người dùng. Nếu nghi ngờ, hãy chọn NTLM.';
$string['auth_ntlmsso_type_key'] = 'Loại xác thực';
$string['cannotmaprole'] = 'Không thể ánh xạ vai trò "{$a->rolename}" vì tên ngắn "{$a->shortname}" quá dài và/hoặc chứa dấu gạch nối. Để cho phép ánh xạ tên ngắn, tên ngắn cần được giảm xuống tối đa {$a->charlimit} ký tự và xoá mọi dấu gạch nối. <a href="{$a->link}">Chỉnh sửa vai trò</a>';
$string['connectingldap'] = 'Đang kết nối với máy chủ LDAP...
';
$string['connectingldapsuccess'] = 'Kết nối với máy chủ LDAP của bạn đã thành công';
$string['creatingtemptable'] = 'Tạo bảng tạm thời {$a}
';
$string['diag_contextnotfound'] = 'Ngữ cảnh {$a} không tồn tại hoặc không thể đọc được bằng bind DN.';
$string['diag_emptycontext'] = 'Đã tìm thấy bối cảnh trống.';
$string['diag_genericerror'] = 'Lỗi LDAP {$a->code} đọc {$a->subject}: {$a->message}.';
$string['diag_rolegroupnotfound'] = 'Nhóm {$a->group} cho vai trò {$a->localname} không tồn tại hoặc không thể đọc được bằng bind DN.';
$string['diag_toooldversion'] = 'Rất khó có khả năng máy chủ LDAP hiện đại sử dụng giao thức LDAPv2. Cài đặt sai có thể làm hỏng giá trị trong trường người dùng. Hãy kiểm tra với quản trị viên LDAP của bạn.';
$string['didntfindexpiretime'] = 'pass_expire() không tìm thấy thời gian hết hạn.';
$string['didntgetusersfromldap'] = 'Không nhận được bất kỳ người dùng nào từ LDAP -- lỗi? -- đang thoát
';
$string['gotcountrecordsfromldap'] = 'Đã nhận được {$a} bản ghi từ LDAP
';
$string['invalidusererrors'] = 'Cảnh báo: Đã bỏ qua việc tạo {$a} tài khoản người dùng.

 ';
$string['invaliduserexception'] = '
Lỗi: Không thể tạo tài khoản người dùng mới. Chi tiết và lý do:
{$a}
Bỏ qua người dùng này.

 ';
$string['ldapnotconfigured'] = 'Url máy chủ LDAP hiện chưa được định cấu hình';
$string['morethanoneuser'] = 'Đã tìm thấy nhiều bản ghi người dùng trong LDAP. Chỉ sử dụng cái đầu tiên.';
$string['needbcmath'] = 'Bạn cần tiện ích mở rộng BCMath để sử dụng tính năng kiểm tra mật khẩu đã hết hạn bằng Active Directory.';
$string['needmbstring'] = 'Bạn cần phần mở rộng mbstring để thay đổi mật khẩu trong Active Directory';
$string['nodnforusername'] = 'Lỗi trong user_update_password(). Không có DN cho: {$a->username}';
$string['noemail'] = 'Đã thử gửi email cho bạn nhưng không thành công!';
$string['notcalledfromserver'] = 'Không nên gọi từ máy chủ web!';
$string['noupdatestobedone'] = 'Không có cập nhật nào được thực hiện
';
$string['nouserentriestoremove'] = 'Không có mục nhập của người dùng nào bị xoá
';
$string['nouserentriestorevive'] = 'Không có mục nhập nào của người dùng được hồi sinh
';
$string['nouserstobeadded'] = 'Không có mục nhập người dùng nào được thêm vào';
$string['ntlmsso_attempting'] = 'Đang cố gắng đăng nhập một lần qua NTLM...';
$string['ntlmsso_failed'] = 'Tự động đăng nhập không thành công, hãy thử trang đăng nhập bình thường...';
$string['ntlmsso_isdisabled'] = 'NTLM SSO bị vô hiệu hoá.';
$string['ntlmsso_unknowntype'] = 'Loại NTLM SSO không xác định.';
$string['pagedresultsnotsupp'] = 'Kết quả phân trang LDAP không được hỗ trợ (phiên bản PHP của bạn thiếu hỗ trợ, bạn đã định cấu hình Moodle để sử dụng giao thức LDAP phiên bản 2 hoặc Moodle không thể liên hệ với máy chủ LDAP của bạn để xem liệu có hỗ trợ phân trang hay không.)';
$string['pagesize'] = 'Đảm bảo giá trị này nhỏ hơn giới hạn kích thước tập hợp kết quả máy chủ LDAP của bạn (số lượng mục nhập tối đa có thể được trả về trong một truy vấn)';
$string['pagesize_key'] = 'Kích thước trang';
$string['pluginnotenabled'] = 'Plugin chưa được kích hoạt!';
$string['privacy:metadata'] = 'Plugin xác thực máy chủ LDAP không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['renamingnotallowed'] = 'Đổi tên người dùng không được phép trong LDAP';
$string['rootdseerror'] = 'Lỗi truy vấn rootDSE cho Active Directory';
$string['start_tls'] = 'Sử dụng dịch vụ LDAP thông thường (cổng 389) với mã hoá TLS.';
$string['start_tls_key'] = 'Sử dụng Bảo mật lớp vận chuyển (TLS)';
$string['sync_updateuserchunk'] = 'Đặt giá trị này thành số lượng người dùng bạn muốn cập nhật cho mỗi giao dịch. Đặt giá trị này thành 0 sẽ cập nhật tất cả người dùng trong một giao dịch.';
$string['sync_updateuserchunk_key'] = 'Đồng bộ hoá kích thước khối cập nhật của người dùng';
$string['syncroles'] = 'Đồng bộ hoá vai trò hệ thống từ LDAP';
$string['synctask'] = 'Công việc đồng bộ hoá người dùng LDAP';
$string['systemrolemapping'] = 'Ánh xạ vai trò hệ thống';
$string['updatepasserror'] = 'Lỗi trong user_update_password(). Mã lỗi: {$a->errno}; Chuỗi lỗi: {$a->errstring}';
$string['updatepasserrorexpire'] = 'Lỗi user_update_password() khi đọc thời gian hết hạn của mật khẩu. Mã lỗi: {$a->errno}; Chuỗi lỗi: {$a->errstring}';
$string['updatepasserrorexpiregrace'] = 'Lỗi trong user_update_password() khi sửa đổi thời gian hết hạn và/hoặc thông tin đăng nhập gia hạn. Mã lỗi: {$a->errno}; Chuỗi lỗi: {$a->errstring}';
$string['updateremfail'] = 'Lỗi cập nhật bản ghi LDAP. Mã lỗi: {$a->errno}; Chuỗi lỗi: {$a->errstring}<br/>Key ({$a->key}) - giá trị moodle cũ: \'{$a->ouvalue}\' giá trị mới: \'{$a->nuvalue}\'';
$string['updateremfailamb'] = 'Không cập nhật được LDAP với trường không rõ ràng {$a->key}; giá trị moodle cũ: \'{$a->ouvalue}\', giá trị mới: \'{$a->nuvalue}\'';
$string['updateusernotfound'] = 'Không thể tìm thấy người dùng trong khi cập nhật bên ngoài. Chi tiết như sau: cơ sở tìm kiếm: \'{$a->userdn}\'; bộ lọc tìm kiếm: \'(objectClass=*)\'; thuộc tính tìm kiếm: {$a->attribs}';
$string['user_activatenotsupportusertype'] = 'xác thực: ldap user_activate() không hỗ trợ loại người dùng đã chọn: {$a}';
$string['user_disablenotsupportusertype'] = 'xác thực: ldap user_disable() không hỗ trợ loại người dùng đã chọn: {$a}';
$string['useracctctrlerror'] = 'Lỗi khi tải userAccountControl cho {$a}';
$string['userentriestoadd'] = 'Mục nhập của người dùng sẽ được thêm: {$a}
';
$string['userentriestoremove'] = 'Các mục của người dùng cần xoá: {$a}
';
$string['userentriestorevive'] = 'Các mục của người dùng cần được hồi sinh: {$a}
';
$string['userentriestoupdate'] = 'Mục nhập của người dùng cần được cập nhật: {$a}
';
$string['usernotfound'] = 'Không tìm thấy người dùng trong LDAP';
