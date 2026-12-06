<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['admindirsettinghead'] = 'Thiết lập thư mục quản trị...';
$string['admindirsettingsub'] = 'Rất ít webhost sử dụng /admin làm URL đặc biệt để bạn truy cập bảng điều khiển
hoặc thứ gì đó.  Thật không may, điều này mâu thuẫn với vị trí tiêu chuẩn
cho các trang quản trị Moodle.  Bạn có thể khắc phục điều này bằng cách
đổi tên thư mục quản trị trong cài đặt của mình và đặt tên mới
đó vào đây.  Ví dụ: <br /> <br /><b>moodleadmin</b><br /> <br />
Điều này sẽ sửa các liên kết quản trị trong Moodle.';
$string['chooselanguagehead'] = 'Chọn một ngôn ngữ';
$string['chooselanguagesub'] = 'Vui lòng chọn ngôn ngữ để cài đặt. Ngôn ngữ này cũng sẽ được sử dụng làm ngôn ngữ mặc định cho trang web, mặc dù sau này nó có thể được thay đổi.';
$string['cliadminemail'] = 'Địa chỉ email người dùng quản trị viên mới';
$string['cliadminpassword'] = 'Mật khẩu người dùng quản trị viên mới';
$string['cliadminusername'] = 'Tên người dùng tài khoản quản trị viên';
$string['clialreadyconfigured'] = 'Tệp cấu hình config.php đã tồn tại. Vui lòng sử dụng admin/cli/install_database.php để cài đặt Moodle cho trang này.';
$string['clialreadyinstalled'] = 'Tệp cấu hình config.php đã tồn tại. Vui lòng sử dụng admin/cli/install_database.php để nâng cấp Moodle cho trang này.';
$string['cliinstallfinished'] = 'Cài đặt hoàn tất thành công.';
$string['cliinstallheader'] = 'Chương trình cài đặt dòng lệnh Moodle {$a}';
$string['climustagreelicense'] = 'Ở chế độ không tương tác, bạn phải đồng ý với giấy phép bằng cách chỉ định tuỳ chọn --agree-license';
$string['clinoreplyemail'] = 'Địa chỉ Noreply';
$string['cliskipdatabase'] = 'Bỏ qua cài đặt cơ sở dữ liệu.';
$string['clisupportemail'] = 'Địa chỉ email hỗ trợ';
$string['clitablesexist'] = 'Các bảng cơ sở dữ liệu đã có sẵn; Quá trình cài đặt Giao diện Dòng lệnh (CLI) không thể tiếp tục.';
$string['compatibilitysettingshead'] = 'Đang kiểm tra cài đặt PHP của bạn ...';
$string['compatibilitysettingssub'] = 'Máy chủ của bạn phải vượt qua tất cả các bài kiểm tra này để Moodle chạy đúng cách';
$string['configurationcompletehead'] = 'Cấu hình hoàn tất';
$string['configurationcompletesub'] = 'Moodle đã cố gắng lưu cấu hình của bạn vào một tệp trong thư mục gốc của bản cài đặt Moodle.';
$string['databasehead'] = 'Cài đặt cơ sở dữ liệu';
$string['databasehost'] = 'Máy chủ cơ sở dữ liệu';
$string['databasename'] = 'Tên cơ sở dữ liệu';
$string['databasepass'] = 'Mật khẩu cơ sở dữ liệu';
$string['databaseport'] = 'Cổng cơ sở dữ liệu';
$string['databasesocket'] = 'Ổ cắm Unix';
$string['databasetypehead'] = 'Chọn trình điều khiển cơ sở dữ liệu';
$string['databasetypesub'] = 'Moodle hỗ trợ một số loại máy chủ cơ sở dữ liệu. Vui lòng liên hệ với quản trị viên máy chủ nếu bạn không biết nên sử dụng loại nào.';
$string['databaseuser'] = 'Người dùng cơ sở dữ liệu';
$string['datarootpermission'] = 'Quyền thư mục dữ liệu';
$string['datarootpublicerror'] = '\'Thư mục dữ liệu\' bạn chỉ định có thể truy cập trực tiếp qua web, bạn phải sử dụng thư mục khác.';
$string['dbport'] = 'Cảng';
$string['directorysettingshead'] = 'Vui lòng xác nhận vị trí cài đặt Moodle này';
$string['directorysettingssub'] = '<b>Địa chỉ web:</b>
Chỉ định địa chỉ web đầy đủ nơi Moodle sẽ được truy cập.
Nếu trang web của bạn có thể truy cập được qua nhiều URL thì hãy chọn
URL tự nhiên nhất mà học sinh của bạn sẽ sử dụng.  Không bao gồm
dấu gạch chéo ở cuối.
<br />
<br />
<b>Thư mục Moodle:</b>
Chỉ định đường dẫn thư mục đầy đủ tới cài đặt này
Đảm bảo chữ hoa/thường là chính xác.
<br />
<br />
<b>Thư mục dữ liệu:</b>
Bạn cần một nơi mà Moodle có thể lưu các tệp đã tải lên.  Người dùng máy chủ web
(thường là \'nobody\' hoặc \'apache\') phải có thể đọc VÀ VIẾT được thư mục này, nhưng nó không thể truy cập được
trực tiếp qua web. Trình cài đặt sẽ cố gắng tạo nó nếu nó không tồn tại.';
$string['downloadlanguagebutton'] = 'Tải xuống gói ngôn ngữ &quot;{$a}&quot;';
$string['downloadlanguagehead'] = 'Tải xuống gói ngôn ngữ';
$string['downloadlanguagenotneeded'] = 'Bạn có thể tiếp tục quá trình cài đặt bằng gói ngôn ngữ mặc định, "{$a}".';
$string['downloadlanguagesub'] = 'Bây giờ bạn có tuỳ chọn tải xuống gói ngôn ngữ và tiếp tục quá trình cài đặt bằng ngôn ngữ này.<br /><br />Nếu bạn không thể tải xuống gói ngôn ngữ, quá trình cài đặt sẽ tiếp tục bằng tiếng Anh. (Sau khi quá trình cài đặt hoàn tất, bạn sẽ có cơ hội tải xuống và cài đặt các gói ngôn ngữ bổ sung.)';
$string['doyouagree'] = 'Bạn có đồng ý không? (có/không):';
$string['environmenthead'] = 'Kiểm tra môi trường của bạn ...';
$string['environmentsub'] = 'Chúng tôi đang kiểm tra xem các thành phần khác nhau trong hệ thống của bạn có đáp ứng yêu cầu hệ thống hay không';
$string['environmentsub2'] = 'Mỗi bản phát hành Moodle có một số yêu cầu phiên bản PHP tối thiểu và một số phần mở rộng PHP bắt buộc.
Kiểm tra toàn bộ môi trường được thực hiện trước mỗi lần cài đặt và nâng cấp. Vui lòng liên hệ với quản trị viên máy chủ nếu bạn không biết cách cài đặt phiên bản mới hoặc bật tiện ích mở rộng PHP.';
$string['errorsinenvironment'] = 'Kiểm tra môi trường không thành công!';
$string['inputdatadirectory'] = 'Thư mục dữ liệu:';
$string['inputwebadress'] = 'Địa chỉ trang web:';
$string['inputwebdirectory'] = 'Thư mục Moodle:';
$string['invaliddbprefix'] = 'Tiền tố không hợp lệ. Tiền tố chỉ có thể bao gồm các chữ cái viết thường và dấu gạch dưới.';
$string['langdownloaderror'] = 'Rất tiếc, không thể tải xuống ngôn ngữ "{$a}". Quá trình cài đặt sẽ tiếp tục bằng tiếng Anh.';
$string['langdownloadok'] = 'Ngôn ngữ "{$a}" đã được cài đặt thành công. Quá trình cài đặt sẽ tiếp tục bằng ngôn ngữ này.';
$string['mysqliextensionisnotpresentinphp'] = 'PHP chưa được cấu hình đúng cách với phần mở rộng MySQLi để nó giao tiếp với MySQL. Vui lòng kiểm tra tệp php.ini của bạn hoặc biên dịch lại PHP.';
$string['nativeauroramysql'] = 'Aurora MySQL (bản địa/auroramysql)';
$string['nativeauroramysqlhelp'] = '<p>Cơ sở dữ liệu là nơi lưu trữ hầu hết các cài đặt và dữ liệu Moodle và phải được định cấu hình tại đây.</p>
<p>Tên cơ sở dữ liệu, tên người dùng và mật khẩu là các trường bắt buộc; tiền tố bảng là tuỳ chọn.</p>
<p>Tên cơ sở dữ liệu chỉ có thể chứa các ký tự chữ và số, đô la ($) và dấu gạch dưới (_).</p>
<p>Nếu cơ sở dữ liệu hiện không tồn tại và người dùng bạn chỉ định có quyền, Moodle sẽ cố gắng tạo cơ sở dữ liệu mới với các quyền và cài đặt chính xác.</p>
<p>Trình điều khiển này không tương thích với công cụ MyISAM cũ.</p>';
$string['nativemariadb'] = 'MariaDB (bản địa/mariadb)';
$string['nativemariadbhelp'] = '<p>Cơ sở dữ liệu là nơi lưu trữ hầu hết các cài đặt và dữ liệu Moodle và phải được định cấu hình tại đây.</p>
<p>Tên cơ sở dữ liệu, tên người dùng và mật khẩu là các trường bắt buộc; tiền tố bảng là tuỳ chọn.</p>
<p>Tên cơ sở dữ liệu chỉ có thể chứa các ký tự chữ và số, đô la ($) và dấu gạch dưới (_).</p>
<p>Nếu cơ sở dữ liệu hiện không tồn tại và người dùng bạn chỉ định có quyền, Moodle sẽ cố gắng tạo cơ sở dữ liệu mới với các quyền và cài đặt chính xác.</p>
<p>Trình điều khiển này không tương thích với công cụ MyISAM cũ.</p>';
$string['nativemysqli'] = 'MySQL được cải tiến (gốc/mysqli)';
$string['nativemysqlihelp'] = '<p>Cơ sở dữ liệu là nơi lưu trữ hầu hết các cài đặt và dữ liệu Moodle và phải được định cấu hình tại đây.</p>
<p>Tên cơ sở dữ liệu, tên người dùng và mật khẩu là các trường bắt buộc; tiền tố bảng là tuỳ chọn.</p>
<p>Tên cơ sở dữ liệu chỉ có thể chứa các ký tự chữ và số, đô la ($) và dấu gạch dưới (_).</p>
<p>Nếu cơ sở dữ liệu hiện không tồn tại và người dùng bạn chỉ định có quyền, Moodle sẽ cố gắng tạo cơ sở dữ liệu mới với các quyền và cài đặt chính xác.</p>';
$string['nativepgsql'] = 'PostgreSQL (gốc/pssql)';
$string['nativepgsqlhelp'] = '<p>Cơ sở dữ liệu là nơi lưu trữ hầu hết các cài đặt và dữ liệu Moodle và phải được định cấu hình tại đây.</p>
<p>Tên cơ sở dữ liệu, tên người dùng, mật khẩu và tiền tố bảng là các trường bắt buộc.</p>
<p>Cơ sở dữ liệu phải tồn tại và người dùng phải có quyền truy cập vào cả đọc và ghi vào đó.</p>';
$string['nativesqlsrv'] = 'SQL*Server Microsoft (gốc/sqlsrv)';
$string['nativesqlsrvhelp'] = 'Bây giờ bạn cần cấu hình cơ sở dữ liệu nơi hầu hết dữ liệu Moodle sẽ được lưu trữ.
Cơ sở dữ liệu này phải đã được tạo và tên người dùng cũng như mật khẩu được tạo để truy cập nó. Tiền tố bảng là bắt buộc.';
$string['nativesqlsrvnodriver'] = 'Trình điều khiển Microsoft dành cho SQL Server dành cho PHP chưa được cài đặt hoặc không được cấu hình đúng cách.';
$string['paths'] = 'Đường dẫn';
$string['pathserrcreatedataroot'] = 'Trình cài đặt không thể tạo thư mục dữ liệu ({$a->dataroot}).';
$string['pathshead'] = 'Xác nhận đường dẫn';
$string['pathsrodataroot'] = 'Thư mục Dataroot không thể ghi được.';
$string['pathsroparentdataroot'] = 'Thư mục gốc ({$a->parent}) không thể ghi được. Trình cài đặt không thể tạo thư mục dữ liệu ({$a->dataroot}).';
$string['pathssubadmindir'] = 'Rất ít webhost sử dụng /admin làm URL đặc biệt để bạn truy cập bảng điều khiển
hoặc thứ gì đó.  Thật không may, điều này xung đột với vị trí tiêu chuẩn cho các trang quản trị Moodle.  Bạn có thể khắc phục điều này bằng cách
đổi tên thư mục quản trị trong cài đặt của mình và đặt tên mới đó vào đây.  Ví dụ: <em>moodleadmin</em>. Điều này sẽ sửa các liên kết quản trị trong Moodle.';
$string['pathssubdataroot'] = '<p>Một thư mục trong đó Moodle sẽ lưu trữ tất cả nội dung tệp được người dùng tải lên.</p>
<p>Thư mục này phải có khả năng đọc và ghi được bởi người dùng máy chủ web (thường là \'www-data\', \'nobody\' hoặc \'apache\').</p>
<p>Nó không được truy cập trực tiếp qua web.</p>
<p>Nếu thư mục hiện không tồn tại, quá trình cài đặt sẽ cố gắng tạo nó.</p>';
$string['pathssubdirroot'] = '<p>Đường dẫn đầy đủ tới thư mục chứa mã Moodle.</p>';
$string['pathssubwwwroot'] = '<p>Địa chỉ đầy đủ nơi Moodle sẽ được truy cập tức là địa chỉ mà người dùng sẽ nhập vào thanh địa chỉ của trình duyệt để truy cập Moodle.</p>
<p>Không thể truy cập Moodle bằng nhiều địa chỉ. Nếu trang web của bạn có thể truy cập được qua nhiều địa chỉ thì hãy chọn địa chỉ dễ nhất và thiết lập chuyển hướng vĩnh viễn cho từng địa chỉ khác.</p>
<p>Nếu trang web của bạn có thể truy cập được cả từ Internet và từ mạng nội bộ (đôi khi được gọi là Intranet), thì hãy sử dụng địa chỉ công khai tại đây.</p>
<p>Nếu địa chỉ hiện tại không chính xác, vui lòng thay đổi URL trong thanh địa chỉ trình duyệt của bạn và khởi động lại quá trình cài đặt.</p>';
$string['pathsunsecuredataroot'] = 'Vị trí dataroot không an toàn';
$string['pathswrongadmindir'] = 'Thư mục quản trị không tồn tại';
$string['pgsqlextensionisnotpresentinphp'] = 'PHP chưa được cấu hình đúng cách với phần mở rộng PGSQL để nó có thể giao tiếp với PostgreSQL.  Vui lòng kiểm tra tệp php.ini của bạn hoặc biên dịch lại PHP.';
$string['phpextension'] = '{$a} Tiện ích mở rộng PHP';
$string['releasenoteslink'] = 'Để biết thông tin về phiên bản Moodle này, vui lòng xem ghi chú phát hành tại {$a}';
$string['sqliteextensionisnotpresentinphp'] = 'PHP chưa được cấu hình đúng cách với phần mở rộng SQLite.  Vui lòng kiểm tra tệp php.ini của bạn hoặc biên dịch lại PHP.';
$string['upgradingqtypeplugin'] = 'Nâng cấp plugin câu hỏi/loại';
$string['webserverconfigproblemdescription'] = 'Máy chủ web của bạn không được định cấu hình để ngăn truy cập vào các tệp bên ngoài thư mục /public. Để biết chi tiết về cách định cấu hình chính xác máy chủ web của bạn, hãy xem tài liệu <a href="https://docs.moodle.org/en/Upgrading#Code_directories_restructure">Nâng cấp - Cơ cấu lại thư mục mã</a>. Sau khi được định cấu hình lại, <a href="{$a}">truy cập lại web root</a>.';
$string['webservernotconfigured'] = 'Máy chủ web chưa được cấu hình';
$string['welcomep10'] = '{$a->installername} ({$a->installerversion})';
$string['welcomep20'] = 'Bạn nhìn thấy trang này vì bạn đã cài đặt thành công và
khởi chạy gói <strong>{$a->packname} {$a->packversion}</strong> trong máy tính của bạn. Chúc mừng!';
$string['welcomep30'] = 'Bản phát hành <strong>{$a->installername}</strong> này bao gồm các ứng dụng
để tạo ra một môi trường trong đó <strong>Moodle</strong> sẽ hoạt động, cụ thể là:';
$string['welcomep40'] = 'Gói này cũng bao gồm <strong>Moodle {$a->moodlerelease} ({$a->moodleversion})</strong>.';
$string['welcomep50'] = 'Việc sử dụng tất cả các ứng dụng trong gói này chịu sự điều chỉnh của giấy phép tương ứng. Gói <strong>{$a->installername}</strong> hoàn chỉnh là <a href="https://www.opensource.org/docs/definition_plain.html">nguồn mở</a> và được phân phối theo giấy phép <a href="https://www.gnu.org/copyleft/gpl.html">GPL</a>.';
$string['welcomep60'] = 'Các trang sau đây sẽ hướng dẫn bạn một số bước dễ thực hiện để
định cấu hình và thiết lập <strong>Moodle</strong> trên máy tính của bạn. Bạn có thể chấp nhận cài đặt
mặc định hoặc tuỳ ý sửa đổi chúng cho phù hợp với nhu cầu của riêng bạn.';
$string['welcomep70'] = 'Nhấp vào nút "Tiếp theo" bên dưới để tiếp tục thiết lập <strong>Moodle</strong>.';
