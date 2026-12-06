<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['activeparticipantnumberaverage'] = 'Số người tham gia hoạt động gần đây trung bình ({$a})';
$string['activeusersnumber'] = 'Số người dùng hoạt động gần đây ({$a})';
$string['aiusagedata'] = 'Dữ liệu sử dụng AI';
$string['aiusagestats'] = 'Số liệu thống kê sử dụng AI ({$a->timefrom} - {$a->timeto})';
$string['analyticsactions'] = 'Số hành động được thực hiện trên các dự đoán được tạo ({$a})';
$string['analyticsactionsnotuseful'] = 'Số hành động đánh dấu một dự đoán là không hữu ích ({$a})';
$string['analyticsenabledmodels'] = 'Số lượng mô hình dự đoán được kích hoạt ({$a})';
$string['analyticspredictions'] = 'Số lượng dự đoán được tạo ({$a})';
$string['average_time'] = 'Thời gian xử lý trung bình ({$a})';
$string['coursesnodates'] = 'Số khoá học không ấn định ngày kết thúc ({$a})';
$string['dbtype'] = 'Loại cơ sở dữ liệu ({$a})';
$string['defaulthomepage'] = 'Trang bắt đầu cho người dùng ({$a})';
$string['diskusagesize'] = 'Kích thước sử dụng đĩa ({$a} MB)';
$string['errorotherhubsnotsupported'] = 'Trang này không còn có thể được sử dụng để đăng ký với các thư mục trang web tuỳ chỉnh.';
$string['errorregistrationupdate'] = 'Đã xảy ra lỗi trong quá trình cập nhật đăng ký ({$a})';
$string['errorws'] = '{$a}';
$string['errorwstokenreset'] = '{$a}. Mã thông báo đăng ký trên trang web này đã được đặt lại. Bây giờ bạn có thể đăng ký lại trang web của mình.';
$string['experttipsandinsights'] = 'Lời khuyên và hiểu biết của chuyên gia';
$string['experttipsandinsightsdesc'] = 'Có, hãy đăng ký cho tôi các mẹo, chiến lược và thông tin chi tiết độc quyền từ các chuyên gia và Đối tác được chứng nhận của Moodle. Cập nhật tuỳ chọn của bạn hoặc huỷ đăng ký bất kỳ lúc nào, như được đề cập trong <a href="{$a}">Thông báo về quyền riêng tư</a> của chúng tôi.';
$string['fail_count'] = 'Số lần thất bại ({$a})';
$string['mobilenotificationsenabled'] = 'Đã bật thông báo trên thiết bị di động ({$a})';
$string['mobileservicesenabled'] = 'Đã bật dịch vụ di động ({$a})';
$string['models'] = 'Người mẫu';
$string['noaiusagedata'] = 'Dữ liệu sử dụng AI (không có)';
$string['organisationname'] = 'Tên tổ chức';
$string['organisationname_help'] = 'Tên tổ chức được hiển thị trong danh sách trang web nếu bạn chọn liệt kê trang web của mình một cách công khai.';
$string['pluginusagedata'] = 'Dữ liệu sử dụng plugin được thu thập từ: <a href="{$a->overview}">Tổng quan về plugin</a>, <a href="{$a->activities}">Quản lý hoạt động</a> và <a href="{$a->blocks}">Quản lý khối</a>';
$string['policyagreed'] = 'Thông báo về quyền riêng tư và thoả thuận xử lý dữ liệu';
$string['policyagreeddesc'] = 'Tôi đồng ý với <a href="{$a}" target="_blank">Thông báo về quyền riêng tư và thoả thuận xử lý dữ liệu</a>';
$string['predominant_error'] = 'Lỗi HTTP phổ biến ({$a})';
$string['primaryauthtype'] = 'Loại xác thực chính ({$a})';
$string['registeredactiveuserdevices'] = 'Số người dùng đang hoạt động có thiết bị di động đã đăng ký đang nhận thông báo ({$a})';
$string['registeredcourses'] = 'Các khoá học đã đăng ký';
$string['registereduserdevices'] = 'Số người dùng có thiết bị di động đã đăng ký ({$a})';
$string['registerwithmoodleorgcomplete'] = 'Hoàn tất đăng ký trang web của bạn';
$string['registerwithmoodleorginfo'] = 'Đăng ký trang web của bạn bao gồm việc gửi định kỳ <a href="{$a->moreinformation}" class="focus-expand">số liệu thống kê trang web ẩn danh</a> tới Moodle HQ. Điều này giúp chúng tôi hiểu rõ hơn về cách bạn đang sử dụng Moodle và đưa ra quyết định về các tính năng và plugin mới.

 Ngoài ra, nó cho phép bạn:

 * Luôn cập nhật các bản cập nhật quan trọng, như bảo mật cảnh báo và các bản phát hành mới có sẵn
* Kích hoạt thông báo đẩy trên thiết bị di động cho <a href="{$a->moodleapp}">Moodle App</a>.
* Tăng khả năng hiển thị trang web của bạn bằng cách đưa nó vào danh sách các trang Moodle đã đăng ký ở quốc gia của bạn (tuỳ chọn).';
$string['registerwithmoodleorginfoapp'] = 'Giới thiệu về ứng dụng Moodle';
$string['registerwithmoodleorginfosites'] = 'Khám phá các trang web khác ở đất nước của tôi';
$string['registerwithmoodleorginfostats'] = 'Xem số liệu thống kê Moodle toàn cầu';
$string['registerwithmoodleorgremove'] = 'Bạn sắp huỷ đăng ký trang web của mình. Bạn sẽ không còn nhận được thông báo cảnh báo bảo mật nữa và người dùng sẽ không thể nhận thông báo đẩy từ trang web của bạn tới ứng dụng Moodle của họ nữa. Tuy nhiên, bạn sẽ có thể đăng ký lại bất cứ lúc nào! Bạn có chắc chắn muốn tiếp tục không?';
$string['registerwithmoodleorgupdate'] = 'Cập nhật đăng ký trang web của bạn';
$string['registrationconfirmedpending'] = 'Cảm ơn bạn đã đăng ký trang web của bạn. Moodle không thể gửi chi tiết đăng ký đầy đủ của trang web của bạn tới trung tâm ngay bây giờ, vì vậy thao tác này sẽ được thử lại tự động ở chế độ nền.';
$string['sitecommnews'] = 'bản tin Moodle';
$string['sitecommnews_help'] = 'Bạn có tuỳ chọn đăng ký nhận bản tin Moodle của chúng tôi. Bạn có thể huỷ đăng ký bất cứ lúc nào.';
$string['sitecommnewsno'] = 'Không, tôi không muốn nhận bất kỳ email nào';
$string['sitecommnewsyes'] = 'Có, tôi muốn nhận bản tin Moodle';
$string['siteorganisationtype'] = 'Loại tổ chức';
$string['siteorganisationtype:charityornotforprofit'] = 'Từ thiện hay không vì lợi nhuận';
$string['siteorganisationtype:charterschool'] = 'Trường bán công';
$string['siteorganisationtype:college'] = 'đại học';
$string['siteorganisationtype:collegedepartment'] = 'khoa đại học';
$string['siteorganisationtype:commercialcourseprovider'] = 'Nhà cung cấp khoá học thương mại';
$string['siteorganisationtype:companydepartment'] = 'Bộ phận công ty';
$string['siteorganisationtype:companyinternal'] = 'Nội bộ công ty';
$string['siteorganisationtype:donotshare'] = 'Không chia sẻ';
$string['siteorganisationtype:government'] = 'Chính phủ';
$string['siteorganisationtype:highschool'] = 'Trường trung học';
$string['siteorganisationtype:highschooldepartment'] = 'Khoa trung học';
$string['siteorganisationtype:highschooldistrict'] = 'Khu trung học';
$string['siteorganisationtype:hospital'] = 'bệnh viện';
$string['siteorganisationtype:independentteacher'] = 'Giáo viên độc lập';
$string['siteorganisationtype:other'] = 'Khác';
$string['siteorganisationtype:primaryschool'] = 'trường tiểu học';
$string['siteorganisationtype:schooldistrict'] = 'khu học chánh';
$string['siteorganisationtype:universitydepartment'] = 'khoa đại học';
$string['siteorganisationtype:wholeuniversity'] = 'Toàn trường đại học';
$string['siteorganisationtype_help'] = 'Việc cung cấp loại tổ chức của bạn sẽ giúp chúng tôi hiểu rõ hơn về các loại tổ chức sử dụng Moodle và nhu cầu của họ.';
$string['siteprivacy_help'] = 'Bạn có thể chọn để trang web của mình được liệt kê công khai trong danh sách các trang web đã đăng ký, có hoặc không có liên kết đến trang web của bạn.';
$string['sitereleasenum'] = 'Phát hành Moodle ({$a})';
$string['sitetheme'] = 'Chủ đề trang web ({$a})';
$string['skipregistration'] = 'Bỏ qua';
$string['success_count'] = 'Số thành công ({$a})';
$string['time_range'] = 'Phạm vi thời gian';
$string['timefrom'] = 'Thời gian từ ({$a})';
$string['timeto'] = 'Đã đến lúc ({$a})';
$string['updatesiteregistration'] = 'Cập nhật đăng ký';
$string['usedifferentemail'] = 'Sử dụng email khác';
