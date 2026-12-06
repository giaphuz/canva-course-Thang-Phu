<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['check_indextoobig'] = 'Chỉ mục lớn hơn kích thước được chỉ định';
$string['check_nocore'] = 'Không thể tìm thấy chỉ mục trên máy chủ Solr';
$string['check_nosize'] = 'Không thể xác định kích thước chỉ mục trên máy chủ Solr';
$string['check_notconnected'] = 'Không thể kết nối với máy chủ Solr';
$string['check_time'] = 'Máy chủ phản hồi với trạng thái trong {$a}';
$string['connectionerror'] = 'Máy chủ Solr được chỉ định không khả dụng hoặc chỉ mục được chỉ định không tồn tại';
$string['connectionsettings'] = 'Cài đặt kết nối';
$string['errorcreatingschema'] = 'Lỗi khi tạo lược đồ Solr: {$a}';
$string['errorsolr'] = 'Công cụ tìm kiếm Solr đã báo lỗi: {$a}';
$string['errorvalidatingschema'] = 'Lỗi xác thực lược đồ Solr: trường {$a->fieldname} không tồn tại. Vui lòng <a href="{$a->setupurl}">theo liên kết này</a> để thiết lập các trường bắt buộc.';
$string['extensionerror'] = 'Phần mở rộng Apache Solr PHP chưa được cài đặt. Vui lòng kiểm tra tài liệu.';
$string['fileindexing'] = 'Bật lập chỉ mục tệp';
$string['fileindexing_help'] = 'Nếu cài đặt Solr của bạn hỗ trợ nó, tính năng này cho phép Moodle gửi các tệp để được lập chỉ mục.<br/>
Bạn sẽ cần lập chỉ mục lại tất cả nội dung trang sau khi bật tuỳ chọn này để tất cả các tệp được thêm vào.';
$string['fileindexsettings'] = 'Cài đặt lập chỉ mục tệp';
$string['indexsize'] = 'Chỉ mục đang sử dụng {$a} trên máy chủ Solr.';
$string['indexsizelimit'] = 'Giới hạn kích thước chỉ mục';
$string['indexsizelimit_desc'] = 'Hiển thị lỗi trên trang báo cáo trạng thái nếu chỉ mục tìm kiếm lớn hơn kích thước này (tính bằng byte) và cảnh báo nếu nó vượt quá 90%. Đặt thành 0 để không có giới hạn kích thước chỉ mục.';
$string['maxindexfilekb'] = 'Kích thước tệp tối đa để lập chỉ mục (kB)';
$string['maxindexfilekb_help'] = 'Các tệp lớn hơn số kilobyte này sẽ không được đưa vào lập chỉ mục tìm kiếm. Nếu được đặt thành 0, các tệp có kích thước bất kỳ sẽ được lập chỉ mục.';
$string['minimumsolr4'] = 'Solr 4.0 là phiên bản tối thiểu cần thiết cho Moodle';
$string['missingconfig'] = 'Máy chủ Apache Solr của bạn chưa được cấu hình trong Moodle.';
$string['multivaluedfield'] = 'Trường "{$a}" trả về một mảng thay vì vô hướng. Vui lòng xoá chỉ mục hiện tại, tạo chỉ mục mới và chạy setup_schema.php trước khi lập chỉ mục dữ liệu trong Solr.';
$string['nodatafromserver'] = 'Không có dữ liệu từ máy chủ';
$string['pluginname'] = 'Solr';
$string['privacy:metadata'] = 'Plugin này gửi dữ liệu ra bên ngoài tới công cụ tìm kiếm Solr được liên kết. Nó không lưu trữ dữ liệu cục bộ.';
$string['privacy:metadata:data'] = 'Dữ liệu cá nhân được truyền từ hệ thống con tìm kiếm.';
$string['schemafieldautocreated'] = 'Trường "{$a}" đã tồn tại trong lược đồ Solr. Có thể bạn đã quên chạy tập lệnh này trước khi lập chỉ mục dữ liệu và các trường được Solr tự động tạo. Vui lòng xoá chỉ mục hiện tại, tạo chỉ mục mới và chạy lại setup_schema.php trước khi lập chỉ mục dữ liệu trong Solr.';
$string['schemasetupfromsolr5'] = 'Phiên bản máy chủ Solr của bạn thấp hơn 5.0. Tập lệnh này chỉ có thể đặt lược đồ của bạn nếu phiên bản Solr của bạn là 5.0 trở lên. Bạn cần đặt thủ công các trường trong lược đồ của mình theo \\search_solr\\document::get_default_fields_def định().';
$string['searchinfo'] = 'Truy vấn tìm kiếm';
$string['searchinfo_help'] = 'Trường cần tìm kiếm có thể được chỉ định bằng cách đặt trước truy vấn tìm kiếm với \'title:\', \'content:\', \'name:\' hoặc \'intro:\'. Ví dụ: tìm kiếm \'title:news\' sẽ trả về kết quả có từ \'news\' trong tiêu đề.

 Các toán tử Boolean (\'AND\', \'OR\', \'NOT\') có thể được sử dụng để kết hợp hoặc loại trừ các từ khoá.

 Ký tự đại diện (\'*\' hoặc \'?\' ) có thể được sử dụng để thể hiện các ký tự trong truy vấn tìm kiếm.';
$string['setupok'] = 'Lược đồ đã sẵn sàng để sử dụng.';
$string['solrauthpassword'] = 'Mật khẩu xác thực HTTP';
$string['solrauthuser'] = 'Tên người dùng xác thực HTTP';
$string['solrhttpconnectionport'] = 'Cảng';
$string['solrhttpconnectiontimeout'] = 'Hết giờ';
$string['solrhttpconnectiontimeout_desc'] = 'Thời gian chờ kết nối HTTP là thời gian tối đa tính bằng giây được phép cho hoạt động truyền dữ liệu HTTP.';
$string['solrindexname'] = 'Tên chỉ mục';
$string['solrinfo'] = 'Solr';
$string['solrnotselected'] = 'Công cụ Solr không phải là công cụ tìm kiếm được định cấu hình';
$string['solrsecuremode'] = 'Chế độ bảo mật';
$string['solrserverhostname'] = 'Tên máy chủ';
$string['solrserverhostname_desc'] = 'Tên miền của máy chủ Solr.';
$string['solrsetting'] = 'cài đặt Solr';
$string['solrsslcainfo'] = 'Tên chứng chỉ SSL CA';
$string['solrsslcainfo_desc'] = 'Tên tệp chứa một hoặc nhiều chứng chỉ CA để xác minh ngang hàng';
$string['solrsslcapath'] = 'Đường dẫn chứng chỉ SSL CA';
$string['solrsslcapath_desc'] = 'Đường dẫn thư mục chứa nhiều chứng chỉ CA để xác minh ngang hàng với';
$string['solrsslcert'] = 'Chứng chỉ SSL';
$string['solrsslcert_desc'] = 'Tên tệp vào chứng chỉ riêng có định dạng PEM';
$string['solrsslkey'] = 'Khoá SSL';
$string['solrsslkey_desc'] = 'Tên tệp cho khoá riêng có định dạng PEM';
$string['solrsslkeypassword'] = 'Mật khẩu khoá SSL';
$string['solrsslkeypassword_desc'] = 'Mật khẩu cho tệp khoá riêng có định dạng PEM';
