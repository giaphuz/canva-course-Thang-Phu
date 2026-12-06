<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['addedcluster'] = 'Đã thêm một cụm';
$string['addedendofcluster'] = 'Đã thêm phần cuối của cụm';
$string['addnewgroupoverride'] = 'Thêm ghi đè nhóm';
$string['addnewuseroverride'] = 'Thêm ghi đè người dùng';
$string['allotheranswersjump'] = 'Tất cả các câu trả lời khác nhảy';
$string['allowedattempts'] = 'Số lần thử được phép cho mỗi học sinh';
$string['allowofflineattempts_help'] = 'Nếu được bật, người dùng ứng dụng dành cho thiết bị di động có thể tải xuống bài học và thử ngoại tuyến.
Tất cả các câu trả lời có thể có và câu trả lời đúng cũng sẽ được tải xuống.
Lưu ý: Không thể học ngoại tuyến nếu có giới hạn thời gian.';
$string['anchortitle'] = 'Bắt đầu nội dung chính';
$string['and'] = 'VÀ';
$string['averageattempts'] = 'Số lần cố gắng trung bình của mỗi học sinh';
$string['cachedef_overrides'] = 'Thông tin ghi đè của người dùng và nhóm';
$string['cannotfindpagerecord'] = 'Thêm cuối nhánh: không tìm thấy bản ghi trang';
$string['cannotfindtimer'] = 'Lỗi: không tìm thấy bản ghi Lesson_timer';
$string['casesensitive_help'] = 'Đánh dấu vào hộp kiểm để sử dụng biểu thức thông thường để phân tích câu trả lời.';
$string['cluster'] = 'Cụm';
$string['completionendreached'] = 'Đã đạt được yêu cầu cuối cùng';
$string['conditionsfordependency'] = '(Các) điều kiện cho sự phụ thuộc';
$string['configmediaclose'] = 'Hiển thị nút đóng như một phần của cửa sổ bật lên được tạo cho tệp phương tiện được liên kết';
$string['configmediaheight'] = 'Đặt chiều cao của cửa sổ bật lên được hiển thị cho tệp phương tiện được liên kết';
$string['configmediawidth'] = 'Đặt độ rộng của cửa sổ bật lên được hiển thị cho tệp phương tiện được liên kết';
$string['deletedefaults'] = 'Đã xoá {$a} x bài học mặc định';
$string['dependencyon_help'] = 'Cài đặt này cho phép quyền truy cập vào bài học này tuỳ thuộc vào kết quả học tập của học sinh trong bài học khác trong cùng khoá học. Bất kỳ sự kết hợp nào giữa thời gian đã sử dụng, thời gian đã hoàn thành hoặc "điểm tốt hơn" đều có thể được sử dụng.';
$string['displayleftif'] = 'Điểm tối thiểu để hiển thị menu';
$string['displayleftif_help'] = 'Cài đặt này xác định liệu học sinh có phải đạt được một điểm nhất định hay không trước khi xem menu bài học. Điều này buộc học sinh phải học hết toàn bộ bài học trong lần thử đầu tiên, sau đó sau khi đạt được điểm yêu cầu, họ có thể sử dụng menu để xem lại.';
$string['displaymode'] = 'Chế độ hiển thị';
$string['displayreview_help'] = 'Nếu được bật, khi trả lời sai một câu hỏi, học sinh sẽ có tuỳ chọn làm lại câu hỏi đó mà không tính điểm hoặc tiếp tục bài học. Nếu học sinh nhấp chuột để chuyển sang câu hỏi khác thì câu trả lời đã chọn (sai) sẽ được áp dụng. Theo mặc định, việc nhảy câu trả lời sai được đặt thành "trang này" và có điểm 0, vì vậy bạn nên đặt câu trả lời sai nhảy sang một trang khác để tránh nhầm lẫn với học sinh của mình.';
$string['duedate'] = 'Ngày đến hạn';
$string['editcluster'] = 'Chỉnh sửa một cụm';
$string['editendofbranch'] = 'Chỉnh sửa phần cuối của trang chi nhánh';
$string['editendofcluster'] = 'Chỉnh sửa phần cuối của trang cụm';
$string['editinglesson'] = 'Chỉnh sửa bài học';
$string['editlesson'] = 'Chỉnh sửa bài học';
$string['editoverride'] = 'Chỉnh sửa ghi đè';
$string['endofcluster'] = 'Kết thúc cụm';
$string['eventessayassessed'] = 'Bài luận được đánh giá';
$string['eventhighscoreadded'] = 'Đã thêm điểm cao cho bài học';
$string['eventhighscoresviewed'] = 'Bài học đạt điểm cao đã xem';
$string['eventlessonresumed'] = 'Bài học tiếp tục';
$string['eventoverridecreated'] = 'Đã tạo ghi đè bài học';
$string['eventoverridedeleted'] = 'Ghi đè bài học đã bị xoá';
$string['eventoverrideupdated'] = 'Đã cập nhật ghi đè bài học';
$string['flowcontrol'] = 'Kiểm soát dòng chảy';
$string['groupoverrides'] = 'Ghi đè nhóm';
$string['groupoverridesdeleted'] = 'Đã xoá ghi đè nhóm';
$string['handlingofretakes_help'] = 'Cách tính điểm khi học sinh học bài nhiều lần:

 * Điểm cao nhất trong tất cả các lần thử
* Điểm trung bình của tất cả các lần thử';
$string['importquestions_help'] = 'Tính năng này cho phép nhập các câu hỏi ở nhiều định dạng khác nhau qua tệp văn bản.';
$string['inactiveoverridehelp'] = '* Ghi đè này không hoạt động vì quyền truy cập của người dùng vào hoạt động bị hạn chế. Điều này có thể do sự phân công nhóm hoặc vai trò, các hạn chế truy cập khác hoặc hoạt động bị ẩn.';
$string['indicator:cognitivedepth'] = 'Bài học nhận thức';
$string['indicator:cognitivedepth_help'] = 'Chỉ số này dựa trên chiều sâu nhận thức mà học sinh đạt được trong hoạt động Bài học.';
$string['indicator:cognitivedepthdef'] = 'Bài học nhận thức';
$string['indicator:cognitivedepthdef_help'] = 'Người tham gia đã đạt đến tỷ lệ phần trăm tương tác nhận thức do các hoạt động Bài học mang lại trong khoảng thời gian phân tích này (Cấp độ = Không xem, Xem, Gửi, Xem phản hồi, Nhận xét về phản hồi, Gửi lại sau khi xem phản hồi)';
$string['indicator:socialbreadth'] = 'Bài học xã hội';
$string['indicator:socialbreadth_help'] = 'Chỉ số này dựa trên phạm vi xã hội mà học sinh đạt được trong hoạt động Bài học.';
$string['indicator:socialbreadthdef'] = 'Bài học xã hội';
$string['indicator:socialbreadthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác xã hội do các hoạt động Bài học mang lại trong khoảng thời gian phân tích này (Cấp độ = Không tham gia, Người tham gia một mình, Người tham gia cùng với người khác)';
$string['invalidoverrideid'] = 'Id ghi đè không hợp lệ';
$string['lesson:manageoverrides'] = 'Quản lý ghi đè bài học';
$string['lessonbeingpreviewed'] = 'Bài học hiện đang được xem trước.';
$string['linkedmedia'] = 'Phương tiện được liên kết';
$string['manageoverrides'] = 'Quản lý ghi đè';
$string['mediafile'] = 'Phương tiện được liên kết';
$string['mediafile_help'] = 'Một tập tin media có thể được tải lên để sử dụng trong bài học. Sau đó, liên kết \'Nhấp vào đây để xem\' sẽ được hiển thị trong một khối có tên là \'Phương tiện được liên kết\' trên mỗi trang của bài học.';
$string['modulename_help'] = '#### Các tính năng chính
* Tạo các trang có văn bản, hình ảnh, video và câu hỏi
* Thiết kế các bài học tuyến tính hoặc có nhiều đường dẫn
* Hướng dẫn học sinh đi theo các đường dẫn khác nhau tuỳ thuộc vào câu trả lời của họ

 #### Các cách sử dụng nó
* Phát triển các bài tập dựa trên tình huống để giải quyết vấn đề
* Xây dựng tính tương tác nghiên cứu điển hình trong đó sự lựa chọn của học sinh dẫn đến những kết quả khác nhau
* Tạo một hướng dẫn phù hợp tuỳ thuộc vào câu trả lời đúng hay sai';
$string['modulename_summary'] = 'Tạo các tình huống phân nhánh trong đó học sinh đi theo các con đường khác nhau dựa trên câu trả lời cho các câu hỏi của họ.';
$string['modulename_tip'] = 'Vạch ra tiến trình Bài học của bạn trước khi xây dựng nó. Lập kế hoạch trước cho các trang và đường dẫn giúp việc xây dựng Bài học của bạn dễ dàng hơn nhiều.';
$string['nooverridecreated'] = 'Không có ghi đè nào được tạo.';
$string['nooverridedata'] = 'Bạn phải ghi đè ít nhất một trong các cài đặt bài học.';
$string['notenoughtimespent'] = 'Bạn đã hoàn thành bài học này trong {$a->timespent}, ít hơn thời gian yêu cầu là {$a->timerequired}. Bạn có thể cần phải thử lại bài học.';
$string['numberofpagestoshow_help'] = 'Cài đặt này chỉ định số trang hiển thị trong một bài học. Nó chỉ áp dụng cho những bài học có các trang được hiển thị theo thứ tự ngẫu nhiên (khi "Hành động sau khi trả lời đúng" được đặt thành "Hiển thị một trang chưa xem" hoặc "Hiển thị một trang chưa được trả lời"). Nếu được đặt thành 0 thì tất cả các trang sẽ được hiển thị.';
$string['onpostperpage'] = 'Mỗi lớp chỉ đăng một bài';
$string['override'] = 'ghi đè';
$string['overridedeletegroupsure'] = 'Bạn có chắc chắn muốn xoá phần ghi đè cho nhóm {$a} không?';
$string['overridedeleteusersure'] = 'Bạn có chắc chắn muốn xoá ghi đè cho người dùng {$a} không?';
$string['overridegroup'] = 'Ghi đè nhóm';
$string['overridereason'] = 'Lý do ghi đè';
$string['overridereason_help'] = 'Tuỳ chọn ghi lại lý do ghi đè này.';
$string['overrides'] = 'Ghi đè';
$string['overrideuser'] = 'Ghi đè người dùng';
$string['overrideusereventname'] = '{$a->lesson} - Ghi đè';
$string['privacy:metadata:attempts'] = 'Bản ghi số lần thử trang';
$string['privacy:metadata:overrides'] = 'Bản ghi ghi đè mỗi bài học';
$string['privacy:metadata:overrides:reason'] = 'Ghi chú tuỳ chọn ghi lại lý do ghi đè bài học.';
$string['privacy:metadata:userpref:lessonview'] = 'Chế độ hiển thị ưa thích khi soạn bài';
$string['removeallgroupoverrides'] = 'All group overrides';
$string['removealluseroverrides'] = 'All user overrides';
$string['retakesallowedinfo'] = 'Bài học này cho phép học sinh thử làm nhiều lần.';
$string['saveoverrideandstay'] = 'Lưu và nhập ghi đè khác';
$string['score_help'] = 'Nếu tính năng chấm điểm tuỳ chỉnh được bật trong cài đặt bài học, giá trị số nguyên (dương hoặc âm) có thể được nhập cho mỗi câu trả lời.';
$string['selectreport'] = 'Chọn báo cáo';
$string['studentswhoattempted'] = 'Những học sinh đã cố gắng';
$string['totalattepmts'] = 'Tổng số lần thử';
$string['useroverrides'] = 'Ghi đè người dùng';
$string['useroverridesdeleted'] = 'Đã xoá ghi đè của người dùng';
$string['view'] = 'Xem';
$string['viewreports'] = 'Xem {$a->attempts} đã hoàn thành {$a->student} lần thử';
