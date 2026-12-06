<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['bind_dn'] = 'Nếu bạn muốn sử dụng người dùng liên kết để tìm kiếm người dùng, hãy chỉ định nó ở đây. Đại loại như \'cn=ldapuser,ou=public,o=org\'';
$string['bind_dn_key'] = 'Liên kết tên phân biệt người dùng';
$string['bind_pw'] = 'Mật khẩu cho người dùng liên kết';
$string['bind_settings'] = 'Cài đặt liên kết';
$string['contexts'] = 'Bối cảnh LDAP';
$string['course_fullname'] = 'Tuỳ chọn: Thuộc tính LDAP để lấy tên đầy đủ từ';
$string['course_idnumber'] = 'Thuộc tính LDAP để lấy số ID khoá học. Thường là \'cn\' hoặc \'uid\'.';
$string['course_search_sub'] = 'Tìm kiếm thành viên nhóm từ bối cảnh phụ';
$string['course_search_sub_key'] = 'Tìm kiếm ngữ cảnh phụ';
$string['course_shortname'] = 'Tuỳ chọn: Thuộc tính LDAP để lấy tên viết tắt từ';
$string['course_summary'] = 'Tuỳ chọn: Thuộc tính LDAP để lấy bản tóm tắt từ';
$string['explodegroupusertypenotsupported'] = 'ldap_explode_group() không hỗ trợ loại người dùng đã chọn: {$a} 
';
$string['group_memberofattribute'] = 'Tên của thuộc tính chỉ định nhóm mà một người dùng hoặc nhóm nhất định thuộc về (ví dụ: memberOf, groupMembership, v.v.)';
$string['group_memberofattribute_key'] = 'Thuộc tính \'Thành viên của\'';
$string['host_url'] = 'Chỉ định máy chủ LDAP ở dạng URL như \'ldap://ldap.myorg.com/\' hoặc \'ldaps://ldap.myorg.com/\'';
$string['idnumber_attribute'] = 'Nếu thành viên nhóm chứa các tên phân biệt, hãy chỉ định cùng thuộc tính mà bạn đã sử dụng để ánh xạ \'Số ID\' của người dùng trong cài đặt xác thực LDAP.';
$string['idnumber_attribute_key'] = 'Thuộc tính số ID';
$string['ldap:manage'] = 'Quản lý các phiên bản đăng ký LDAP';
$string['ldap_encoding'] = 'Chỉ định mã hoá được máy chủ LDAP sử dụng; rất có thể là utf-8. Microsoft Active Directory (AD) v2 sử dụng mã hoá nền tảng mặc định như cp1252, cp1250, v.v.';
$string['ldap_encoding_key'] = 'mã hoá LDAP';
$string['memberattribute'] = 'Thuộc tính thành viên LDAP';
$string['memberattribute_isdn_key'] = 'Thuộc tính thành viên sử dụng dn';
$string['nosuchrole'] = 'Không có vai trò như vậy: \'{$a}\'
';
$string['objectclass'] = 'objectClass được sử dụng để tìm kiếm các khoá học. Thường là \'nhóm\' hoặc \'posixGroup\'';
$string['objectclass_key'] = 'Lớp đối tượng';
$string['opt_deref'] = 'Nếu thành viên nhóm chứa các tên phân biệt, hãy chỉ định cách xử lý bí danh trong quá trình tìm kiếm. Chọn một trong các giá trị sau: \'Không\' (LDAP_DEREF_NEVER) hoặc \'Có\' (LDAP_DEREF_ALWAYS).';
$string['opt_deref_key'] = 'Bí danh tham chiếu';
$string['pluginname_desc'] = '<p>Bạn có thể sử dụng máy chủ Giao thức truy cập thư mục hạng nhẹ (LDAP) để kiểm soát việc đăng ký. Giả sử cây LDAP của bạn chứa các nhóm ánh xạ tới các khoá học và mỗi nhóm/khoá học đó có các mục nhập thành viên để ánh xạ tới sinh viên. Ngoài ra, các khoá học được xác định là nhóm trong LDAP, trong đó mỗi nhóm có nhiều trường thành viên (<em>member</em> hoặc <em>memberUid</em>) chứa thông tin nhận dạng duy nhất của người dùng.</p><p>Để sử dụng đăng ký LDAP, người dùng <strong>phải</strong> có trường số ID hợp lệ. Các nhóm LDAP phải có số ID đó trong các trường thành viên để người dùng có thể đăng ký vào khoá học. Tính năng này hoạt động tốt với Xác thực LDAP.</p><p>Việc đăng ký được cập nhật khi người dùng đăng nhập. Bạn cũng có thể chạy tập lệnh <em>enrol/ldap/cli/sync.php</em> để tiếp tục đồng bộ hoá việc đăng ký.</p><p>Plugin này cũng có thể được đặt để tự động tạo các khoá học mới khi các nhóm mới xuất hiện trong LDAP.</p>';
$string['role_mapping'] = '<p>Đối với mỗi vai trò, bạn cần chỉ định tất cả bối cảnh LDAP nơi đặt các nhóm đại diện cho các khoá học. Phân tách các ngữ cảnh khác nhau bằng dấu chấm phẩy (;).</p><p>Bạn cũng cần chỉ định thuộc tính mà máy chủ LDAP của bạn sử dụng để giữ các thành viên của một nhóm. Đây thường là \'thành viên\' hoặc \'memberUid\'.</p>';
$string['role_mapping_attribute'] = 'Thuộc tính thành viên LDAP cho {$a}';
$string['role_mapping_context'] = 'Bối cảnh LDAP cho {$a}';
$string['role_mapping_key'] = 'Ánh xạ vai trò từ LDAP ';
$string['roles'] = 'Ánh xạ vai trò';
$string['syncenrolmentstask'] = 'Đồng bộ hoá nhiệm vụ đăng ký LDAP';
$string['user_attribute'] = 'Nếu thành viên nhóm chứa các tên phân biệt, hãy chỉ định thuộc tính được sử dụng để đặt tên/tìm kiếm người dùng. Nếu bạn đang sử dụng xác thực LDAP, giá trị này phải khớp với thuộc tính được chỉ định trong ánh xạ \'Số ID\' trong plugin xác thực LDAP.';
$string['user_attribute_key'] = 'Thuộc tính số ID';
$string['user_contexts'] = 'Nếu thành viên nhóm chứa các tên phân biệt, hãy chỉ định danh sách ngữ cảnh nơi người dùng được đặt. Phân tách các ngữ cảnh khác nhau bằng dấu chấm phẩy (;). Ví dụ: \'ou=users,o=org; ou=others,o=org\'.';
$string['user_contexts_key'] = 'Bối cảnh';
$string['user_search_sub'] = 'Nếu thành viên nhóm chứa các tên phân biệt, hãy chỉ định xem việc tìm kiếm người dùng có được thực hiện trong các ngữ cảnh phụ hay không.';
$string['user_search_sub_key'] = 'Tìm kiếm ngữ cảnh phụ';
$string['version'] = 'Phiên bản giao thức LDAP mà máy chủ của bạn đang sử dụng';
