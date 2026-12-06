<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['ca_file'] = 'Đường dẫn tệp của Cơ quan cấp chứng chỉ (CA)';
$string['ca_file_help'] = 'Vị trí của tệp Cơ quan cấp chứng chỉ trên hệ thống tệp cục bộ';
$string['clustermode'] = 'Chế độ cụm';
$string['clustermode_help'] = 'Việc bật chế độ cụm sẽ chạy chức năng Redis Cluster, cho phép máy chủ của bạn phục vụ nhiều máy chủ để xử lý đồng thời các yêu cầu.';
$string['clustermodeunavailable'] = 'Cụm Redis hiện không khả dụng. Vui lòng đảm bảo rằng tiện ích mở rộng PHP Redis hỗ trợ chức năng Redis Cluster.';
$string['compressor_none'] = 'Không nén.';
$string['compressor_php_gzip'] = 'Sử dụng nén gzip.';
$string['compressor_php_zstd'] = 'Sử dụng nén Zstandard.';
$string['connectiontimeout'] = 'Hết thời gian kết nối';
$string['connectiontimeout_help'] = 'Điều này đặt thời gian chờ khi cố gắng kết nối với máy chủ Redis.';
$string['encrypt_connection'] = 'Sử dụng mã hoá Bảo mật lớp vận chuyển (TLS)';
$string['encrypt_connection_help'] = 'Sử dụng Bảo mật lớp vận chuyển (TLS) để kết nối với Redis. Không sử dụng \'tls://\' trong tên máy chủ cho Redis; thay vào đó hãy sử dụng tuỳ chọn này.';
$string['password'] = 'Mật khẩu';
$string['password_help'] = 'Điều này đặt mật khẩu của máy chủ Redis.';
$string['pluginname'] = 'làm lại';
$string['prefix'] = 'Tiền tố khoá';
$string['prefix_help'] = 'Tiền tố này được sử dụng cho tất cả các tên khoá trên máy chủ Redis.
* Nếu bạn chỉ có một phiên bản Moodle sử dụng máy chủ này, bạn có thể để giá trị này mặc định.
* Do hạn chế về độ dài khoá, cho phép tối đa 5 ký tự.';
$string['prefixinvalid'] = 'Tiền tố không hợp lệ. Bạn chỉ có thể sử dụng a-z A-Z 0-9-_.';
$string['privacy:metadata:redis'] = 'Plugin kho lưu trữ bộ đệm Redis lưu trữ dữ liệu ngắn gọn như một phần của chức năng bộ nhớ đệm. Dữ liệu này được lưu trữ trên máy chủ Redis nơi dữ liệu thường xuyên bị xoá.';
$string['privacy:metadata:redis:data'] = 'Các dữ liệu khác nhau được lưu trữ trong bộ đệm';
$string['readtimeout'] = 'Đọc thời gian chờ';
$string['readtimeout_help'] = 'Điều này đặt số giây để chờ đọc từ máy chủ Redis.';
$string['serializer_igbinary'] = 'Bộ nối tiếp Igbinary';
$string['serializer_php'] = 'Trình tuần tự hoá PHP mặc định';
$string['server'] = '(Các) máy chủ';
$string['server_help'] = 'Máy chủ Redis để sử dụng để thử nghiệm.

 Một số giá trị ví dụ:

 * testredis.abc.com - Để kết nối với máy chủ Redis theo tên máy chủ (Cổng 6379 theo mặc định).
* testredis.abc.com:1234 - Để kết nối với máy chủ Redis theo tên máy chủ có cổng cụ thể.
* 1.2.3.4 - Để kết nối với máy chủ Redis theo địa chỉ IP (Cổng 6379 theo mặc định).
* 1.2.3.4:1234 - Để kết nối với máy chủ Redis bằng địa chỉ IP với một cổng cụ thể.
* unix:///var/redis.sock - Để kết nối với máy chủ Redis bằng ổ cắm Unix.
* /var/redis.sock - Để kết nối với máy chủ Redis bằng ổ cắm Unix (định dạng thay thế).

 Nếu chế độ cụm được bật, hãy chỉ định các máy chủ được phân tách bằng một dòng mới, ví dụ:<br>
172.23.0.11<br>
172.23.0.12<br>
172.23.0.13<br>

 Để biết thêm thông tin, hãy xem <a href="https://redis.io/docs/reference/clients/#accepting-client-connections">Chấp nhận kết nối máy khách</a> và <a href="https://redis.io/resources/clients/#php">Redis máy khách PHP</a>.';
$string['task_ttl'] = 'Giải phóng bộ nhớ được sử dụng bởi các mục đã hết hạn trong bộ đệm Redis';
$string['test_clustermode'] = 'Chế độ cụm';
$string['test_clustermode_desc'] = 'Bật Kiểm tra ở chế độ Cụm Redis.';
$string['test_password'] = 'Kiểm tra mật khẩu máy chủ';
$string['test_password_desc'] = 'Redis kiểm tra mật khẩu máy chủ.';
$string['test_serializer'] = 'Bộ nối tiếp';
$string['test_serializer_desc'] = 'Serializer để sử dụng để thử nghiệm.';
$string['test_server'] = 'Máy chủ thử nghiệm';
$string['test_server_desc'] = 'Máy chủ Redis để sử dụng để thử nghiệm.

 Một số giá trị ví dụ:

 * testredis.abc.com - Để kết nối với máy chủ Redis theo tên máy chủ (Cổng 6379 theo mặc định).
* testredis.abc.com:1234 - Để kết nối với máy chủ Redis theo tên máy chủ có cổng cụ thể.
* 1.2.3.4 - Để kết nối với máy chủ Redis theo địa chỉ IP (Cổng 6379 theo mặc định).
* 1.2.3.4:1234 - Để kết nối với máy chủ Redis bằng địa chỉ IP với một cổng cụ thể.
* unix:///var/redis.sock - Để kết nối với máy chủ Redis bằng ổ cắm Unix.
* /var/redis.sock - Để kết nối với máy chủ Redis bằng ổ cắm Unix (định dạng thay thế).

 Nếu chế độ cụm được bật, hãy chỉ định các máy chủ được phân tách bằng một dòng mới, ví dụ:<br>
172.23.0.11<br>
172.23.0.12<br>
172.23.0.13<br>

 Để biết thêm thông tin, hãy xem <a href="https://redis.io/docs/reference/clients/#accepting-client-connections">Chấp nhận kết nối máy khách</a> và <a href="https://redis.io/resources/clients/#php">Redis máy khách PHP</a>.';
$string['test_ttl'] = 'Kiểm tra thời gian tồn tại (TTL)';
$string['test_ttl_desc'] = 'Chạy kiểm tra hiệu suất bằng bộ đệm yêu cầu TTL (bộ chậm hơn).';
$string['usecompressor'] = 'Sử dụng máy nén';
$string['usecompressor_help'] = 'Chỉ định máy nén sẽ sử dụng sau khi tuần tự hoá. Nó được thực hiện ở cấp độ API Moodle Cache, không phải ở cấp độ php-redis.';
$string['useserializer'] = 'Sử dụng trình tuần tự hoá';
$string['useserializer_help'] = 'Chỉ định bộ tuần tự hoá sẽ được sử dụng để tuần tự hoá.
Các bộ nối tiếp hợp lệ là Redis::SERIALIZER_PHP hoặc Redis::SERIALIZER_IGBINARY.
Cái sau chỉ được hỗ trợ khi phpredis được định cấu hình với tuỳ chọn --enable-redis-igbinary và tiện ích mở rộng igbinary được tải.';
