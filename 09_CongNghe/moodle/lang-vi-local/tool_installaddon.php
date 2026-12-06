<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['acknowledgement'] = 'Lời cảm ơn';
$string['acknowledgementtext'] = 'Tôi hiểu rằng trách nhiệm của tôi là phải sao lưu toàn bộ trang web này trước khi cài đặt các plugin bổ sung. Tôi chấp nhận và hiểu rằng các plugin (đặc biệt chứ không chỉ những plugin có nguồn gốc từ các nguồn không chính thức) có thể chứa lỗ hổng bảo mật, có thể khiến trang web không khả dụng hoặc gây rò rỉ hoặc mất dữ liệu riêng tư.';
$string['activitychooserfootertext'] = 'Duyệt thêm các hoạt động trên';
$string['featuredisabled'] = 'Trình cài đặt plugin bị vô hiệu hoá trên trang web này.';
$string['installaddon'] = 'Cài đặt plugin!';
$string['installfromrepo'] = 'Cài đặt plugin từ thư mục plugin của Moodle';
$string['installfromrepo_help'] = 'Bạn sẽ được chuyển hướng tới thư mục plugin của Moodle để tìm kiếm và cài đặt plugin. Lưu ý rằng tên đầy đủ của trang web, URL và phiên bản Moodle cũng sẽ được gửi để giúp bạn thực hiện quá trình cài đặt dễ dàng hơn.';
$string['installfromzip'] = 'Cài đặt plugin từ tệp ZIP';
$string['installfromzip_help'] = 'Tải lên gói ZIP plugin để cài đặt nó trên trang web của bạn. Gói ZIP phải có cấu trúc giống như gói plugin được tải xuống từ Moodle Marketplace.';
$string['installfromzipfile'] = 'gói ZIP';
$string['installfromzipfile_help'] = 'Gói ZIP của plugin chỉ được chứa một thư mục, được đặt tên trùng với tên của plugin. ZIP sẽ được trích xuất vào vị trí thích hợp cho loại plugin. Nếu gói đã được tải xuống từ Moodle Marketplace thì nó sẽ có cấu trúc này.';
$string['installfromzipinvalid'] = 'Gói ZIP của plugin chỉ được chứa một thư mục, được đặt tên trùng với tên của plugin. Tệp được cung cấp không phải là gói ZIP plugin hợp lệ.';
$string['installfromziprootdir'] = 'Đổi tên thư mục gốc';
$string['installfromziprootdir_help'] = 'Một số gói ZIP, chẳng hạn như các gói do Github tạo, có thể chứa tên thư mục gốc không chính xác. Nếu vậy, tên chính xác có thể được nhập vào đây.';
$string['installfromzipsubmit'] = 'Cài đặt plugin từ tệp ZIP';
$string['installfromziptype'] = 'Loại plugin';
$string['installfromziptype_help'] = 'Đối với các plugin khai báo chính xác tên thành phần của chúng, trình cài đặt có thể tự động phát hiện loại plugin. Nếu quá trình tự động phát hiện không thành công, hãy chọn đúng loại plugin theo cách thủ công. Cảnh báo: Quy trình cài đặt có thể thất bại nặng nề nếu chỉ định loại plugin không chính xác.';
$string['marketplaceadminlinktext'] = 'Duyệt các plugin mới';
$string['marketplacefindplugins'] = 'Tìm plugin trong Moodle Marketplace';
$string['marketplacefindpluginsintro'] = 'Để cài đặt một plugin, hãy tải xuống tệp ZIP của nó từ Moodle Marketplace, sau đó quay lại đây để tải nó lên.';
$string['marketplacelink'] = 'Thị trường Moodle';
$string['permcheck'] = 'Đảm bảo rằng vị trí gốc của loại plugin có thể được ghi bởi quy trình máy chủ web.';
$string['permcheckerror'] = 'Lỗi khi kiểm tra quyền ghi';
$string['permcheckprogress'] = 'Đang kiểm tra quyền ghi ...';
$string['permcheckrepeat'] = 'Kiểm tra lại';
$string['permcheckresultno'] = 'Vị trí loại plugin <em>{$a->path}</em> không thể ghi được';
$string['permcheckresultyes'] = 'Vị trí loại plugin <em>{$a->path}</em> có thể ghi được';
$string['pluginname'] = 'Trình cài đặt plugin';
$string['privacy:metadata'] = 'Plugin cài đặt Plugin không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['remoterequestalreadyinstalled'] = 'Có yêu cầu cài đặt phiên bản plugin {$a->name} ({$a->component}) {$a->version} từ thư mục plugin Moodle trên trang này. Tuy nhiên, plugin này <strong>đã được cài đặt</strong> trên trang web.';
$string['remoterequestconfirm'] = 'Có yêu cầu cài đặt phiên bản plugin <strong>{$a->name}</strong> ({$a->component}) {$a->version} từ thư mục plugin Moodle trên trang này. Nếu bạn tiếp tục, gói ZIP của plugin sẽ được tải xuống để xác thực. Sẽ không có gì được cài đặt.';
$string['remoterequestinvalid'] = 'Có một yêu cầu cài đặt một plugin từ thư mục plugin của Moodle trên trang này. Rất tiếc, yêu cầu không hợp lệ nên không thể cài đặt plugin.';
$string['remoterequestnoninstallable'] = 'Có yêu cầu cài đặt phiên bản plugin {$a->name} ({$a->component}) {$a->version} từ thư mục plugin Moodle trên trang này. Tuy nhiên, quá trình kiểm tra trước cài đặt plugin không thành công (mã lý do: {$a->reason}).';
$string['remoterequestpermcheck'] = 'Có yêu cầu cài đặt phiên bản plugin {$a->name} ({$a->component}) {$a->version} từ thư mục plugin Moodle trên trang này. Tuy nhiên, vị trí <strong>{$a->typepath}</strong> là <strong>không thể ghi</strong>. Bạn cần cấp quyền truy cập ghi cho người dùng máy chủ web vào vị trí, sau đó nhấn nút tiếp tục để lặp lại kiểm tra.';
$string['remoterequestpluginfoexception'] = 'Rất tiếc... Đã xảy ra lỗi khi cố lấy thông tin về phiên bản plugin {$a->name} ({$a->component}) {$a->version}. Không thể cài đặt plugin. Bật chế độ gỡ lỗi để xem chi tiết lỗi.';
$string['seedocumentation'] = 'Xem tài liệu';
$string['typedetectionfailed'] = 'Không thể phát hiện loại plugin. Vui lòng chọn loại plugin theo cách thủ công.';
$string['typedetectionmismatch'] = 'Loại plugin đã chọn không khớp với loại được plugin khai báo: {$a}';
