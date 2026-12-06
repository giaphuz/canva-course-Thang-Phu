<?php
// Chỉnh câu chữ tiếng Việt của Moodle cho khoá Canva. Chép vào <moodledata>/lang/vi_local/ bằng deploy.py, rồi purge_caches.php.
defined('MOODLE_INTERNAL') || die();

$string['attemptquiz'] = 'Làm bài kiểm tra';
$string['attemptquiznow'] = 'Làm bài ngay';
$string['continueattemptquiz'] = 'Làm tiếp bài đang dở';
$string['reattemptquiz'] = 'Làm lại bài kiểm tra';
$string['summaryofattemptscaption'] = 'Tóm tắt lần làm {$a}';
$string['summaryofattempts'] = 'Tóm tắt các lần làm trước';
$string['finishattemptdots'] = 'Nộp bài…';
$string['submitallandfinish'] = 'Nộp tất cả và kết thúc';
$string['finishreview'] = 'Xem xong';
$string['questionname'] = 'Câu hỏi';
$string['quizquestion'] = 'Câu hỏi';
$string['previewquizstart'] = 'Xem thử bài kiểm tra';
$string['previewquiznow'] = 'Xem thử bài kiểm tra ngay';

// Câu đã có trên máy giaphuz (build/vi_local_strings.php), gộp vào để deploy.py không ghi đè mất.
$string['attemptsubmitted'] = 'Đã nộp bài.';
$string['submission_confirmation'] = 'Nộp tất cả câu trả lời và kết thúc?';
$string['submission_confirmation_unanswered'] = 'Số câu chưa trả lời: {$a}';

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['activitydate:due'] = 'Đến hạn:';
$string['addarandomquestion_success'] = 'Câu hỏi ngẫu nhiên đã được thêm vào';
$string['addmoreoverallfeedbacks'] = 'Thêm {no} trường phản hồi khác';
$string['addnewgroupoverride'] = 'Thêm ghi đè nhóm';
$string['addnewuseroverride'] = 'Thêm ghi đè người dùng';
$string['addpagebreakafter'] = 'Thêm ngắt trang sau câu hỏi {$a}';
$string['age'] = 'tuổi tác';
$string['allowedattemptsperstudent'] = 'Số lần thử được phép cho mỗi học sinh';
$string['alwayslatest'] = 'Luôn mới nhất';
$string['asshownoneditscreen'] = 'Như được hiển thị trên màn hình chỉnh sửa';
$string['attemptgradeddelay'] = 'Cố gắng trì hoãn thông báo đã xếp loại';
$string['attemptgradeddelay_desc'] = 'Việc trì hoãn được áp dụng trước khi gửi thông báo chấm điểm bài thi để giáo viên có thời gian chỉnh sửa điểm.';
$string['autosaveperiod'] = 'Độ trễ tự động lưu';
$string['autosaveperiod_desc'] = 'Các câu trả lời có thể được lưu tự động trong quá trình thử bài kiểm tra. Các phản hồi sẽ được lưu bất cứ khi nào có thay đổi và sau thời gian trì hoãn này. Có một sự đánh đổi: độ trễ ngắn hơn sẽ làm tăng tải máy chủ nhưng làm giảm khả năng học sinh bị mất bài. Nếu bạn định làm cho độ trễ này ngắn hơn nhiều, bạn nên thay đổi giá trị dần dần và theo dõi tải của máy chủ. Nếu tải quá cao, hãy trì hoãn lại lâu hơn. Đặt độ trễ thành 0 sẽ tắt tính năng tự động lưu.';
$string['averageattemptsperstudent'] = 'Số lần cố gắng trung bình của mỗi học sinh';
$string['banknotfound'] = 'Không tìm thấy ngân hàng câu hỏi, vui lòng tìm kiếm lại';
$string['cachedef_overrides'] = 'Thông tin ghi đè của người dùng và nhóm';
$string['cachedef_quiz_overrides'] = 'Thông tin ghi đè của người dùng và nhóm';
$string['cannotcreatepath'] = 'Không thể tạo đường dẫn ({$a})';
$string['cannotfindprevattempt'] = 'Không thể tìm thấy nỗ lực trước đó để xây dựng tiếp.';
$string['cannotloadtypeinfo'] = 'Không thể tải thông tin câu hỏi cụ thể của loại câu hỏi';
$string['cannotremoveallsectionslots'] = 'Bạn đã chọn tất cả các câu hỏi trong tiêu đề phần \'{$a}\'. Không được phép loại bỏ tất cả các câu hỏi dưới một tiêu đề phần.';
$string['cannotstartmissingquestion'] = 'Không thể bắt đầu thử bài kiểm tra này. Định nghĩa bài kiểm tra bao gồm một câu hỏi không tồn tại.';
$string['completiondetail:minattempts'] = 'Hãy thử: {$a}';
$string['configintro'] = 'Các giá trị bạn đặt ở đây xác định các giá trị mặc định được sử dụng trong biểu mẫu cài đặt khi bạn tạo bài kiểm tra mới. Bạn cũng có thể định cấu hình cài đặt bài kiểm tra nào được coi là nâng cao.';
$string['configintroglobal'] = 'Các cài đặt này kiểm soát hành vi trên toàn hệ thống của hoạt động Câu hỏi.';
$string['configmaximumgrade'] = 'Điểm mặc định mà điểm bài kiểm tra được chia theo tỷ lệ.';
$string['confignavmethod'] = 'Trong Điều hướng miễn phí, các câu hỏi có thể được trả lời theo bất kỳ thứ tự nào bằng cách sử dụng điều hướng. Trong Tuần tự, các câu hỏi phải được trả lời theo trình tự nghiêm ngặt.';
$string['configoutcomesadvanced'] = 'Nếu tuỳ chọn này được bật thì kết quả học tập trên biểu mẫu chỉnh sửa bài kiểm tra là cài đặt nâng cao.';
$string['configpenaltyscheme'] = 'Hình phạt được trừ cho mỗi phản hồi sai trong chế độ thích ứng.';
$string['configpopup'] = 'Buộc cố gắng mở trong cửa sổ bật lên và sử dụng các thủ thuật JavaScript để cố gắng hạn chế sao chép và dán, v.v. trong các lần thử bài kiểm tra.';
$string['configshowblocks'] = 'Hiển thị các khối trong các lần thử bài kiểm tra.';
$string['configshufflewithin'] = 'Nếu bạn bật tuỳ chọn này thì các phần tạo nên từng câu hỏi sẽ được xáo trộn ngẫu nhiên mỗi khi học sinh bắt đầu làm bài kiểm tra này, miễn là tuỳ chọn này cũng được bật trong cài đặt câu hỏi.';
$string['confirmremovesectionheading'] = 'Bạn có chắc chắn muốn xoá tiêu đề phần \'{$a}\' không?';
$string['createcategoryandaddrandomquestion'] = 'Tạo danh mục và thêm câu hỏi ngẫu nhiên';
$string['currentbank'] = 'Ngân hàng hiện tại: {$a}';
$string['dataitemneed'] = 'Bạn cần thêm ít nhất một bộ mục dữ liệu để có được câu hỏi hợp lệ';
$string['decimalplaces'] = 'Vị trí thập phân trong lớp';
$string['decimalplaces_help'] = 'Cài đặt này chỉ định số chữ số được hiển thị sau dấu thập phân khi hiển thị điểm. Nó chỉ ảnh hưởng đến việc hiển thị điểm chứ không ảnh hưởng đến điểm được lưu trữ trong cơ sở dữ liệu cũng như các phép tính nội bộ được thực hiện với độ chính xác hoàn toàn.';
$string['decimalplacesquestion'] = 'Vị trí thập phân trong dấu cho câu hỏi';
$string['decimalplacesquestion_help'] = 'Số chữ số hiển thị sau dấu thập phân khi hiển thị dấu cho từng câu hỏi.';
$string['defaultsettings'] = 'Cài đặt bài kiểm tra mặc định';
$string['delay1st2nd'] = 'Bắt buộc phải trì hoãn giữa lần thử thứ 1 và thứ 2';
$string['delaylater'] = 'Bắt buộc phải trì hoãn giữa các lần thử sau';
$string['delaylater_help'] = 'Nếu được bật, học sinh phải đợi hết thời gian quy định trước khi làm bài kiểm tra lần thứ ba và bất kỳ lần tiếp theo nào.';
$string['duedate'] = 'Ngày đến hạn';
$string['duedate_help'] = 'Đây là lúc bài kiểm tra kết thúc. Những nỗ lực vẫn sẽ được cho phép sau ngày này.';
$string['duedateafterclose'] = 'Ngày đến hạn phải trước ngày đóng.';
$string['duedatebeforeopen'] = 'Ngày đáo hạn phải sau ngày mở.';
$string['edit_slotdisplaynumber_hint'] = 'Chỉnh sửa số câu hỏi (tối đa 16 ký tự)';
$string['edit_slotdisplaynumber_label'] = 'Giá trị mới cho {$a}';
$string['editoverride'] = 'Chỉnh sửa ghi đè';
$string['errorunexpectedevent'] = 'Đã tìm thấy mã sự kiện không mong đợi {$a->event} cho câu hỏi {$a->questionid} trong lần thử {$a->attemptid}.';
$string['eventattemptquestionrestarted'] = 'Câu hỏi thi thử đã được khởi động lại';
$string['eventoverridecreated'] = 'Đã tạo ghi đè câu hỏi';
$string['eventoverridedeleted'] = 'Đã xoá ghi đè câu hỏi';
$string['eventoverrideupdated'] = 'Đã cập nhật ghi đè câu hỏi';
$string['eventpagebreakcreated'] = 'Đã tạo ngắt trang';
$string['eventpagebreakdeleted'] = 'Đã xoá ngắt trang';
$string['eventquizattemptgraded'] = 'Bài kiểm tra đã được chấm điểm';
$string['eventquizattemptreopened'] = 'Đã mở lại bài kiểm tra';
$string['eventquizgradeitemcreated'] = 'Đã tạo mục điểm bài kiểm tra';
$string['eventquizgradeitemdeleted'] = 'Mục điểm bài kiểm tra đã bị xoá';
$string['eventquizgradeitemorderchanged'] = 'Thứ tự hạng mục bài kiểm tra đã thay đổi';
$string['eventquizgradeitemupdated'] = 'Đã cập nhật mục điểm bài kiểm tra';
$string['eventquizgradeupdated'] = 'Đã cập nhật điểm bài kiểm tra';
$string['eventquizrepaginated'] = 'Bài kiểm tra được đánh số trang lại';
$string['eventsectionbreakcreated'] = 'Đã tạo ngắt phần';
$string['eventsectionbreakdeleted'] = 'Đã xoá phần ngắt';
$string['eventsectionshuffleupdated'] = 'Đã cập nhật ngẫu nhiên phần';
$string['eventsectiontitleupdated'] = 'Đã cập nhật tiêu đề phần';
$string['eventslotcreated'] = 'Đã tạo vị trí';
$string['eventslotdeleted'] = 'Đã xoá vị trí';
$string['eventslotdisplayedquestionnumberupdated'] = 'Đã cập nhật ô hiển thị số câu hỏi';
$string['eventslotfilterconditionupdated'] = 'Đã cập nhật tình trạng bộ lọc khe';
$string['eventslotgradeitemupdated'] = 'Đã cập nhật mục hạng vị trí';
$string['eventslotmarkupdated'] = 'Đã cập nhật dấu vị trí';
$string['eventslotmoved'] = 'Đã di chuyển vị trí';
$string['eventslotrequirepreviousupdated'] = 'Khe yêu cầu cập nhật trước đó';
$string['eventslotversionupdated'] = 'Đã cập nhật phiên bản slot';
$string['gobacktoquiz'] = 'Quay lại';
$string['graceperiod'] = 'Thời gian gia hạn nộp hồ sơ';
$string['graceperiod_desc'] = 'Nếu việc cần làm khi hết thời gian được đặt thành \'Có thời gian gia hạn...\' thì đây là lượng thời gian bổ sung mặc định được phép.';
$string['graceperiod_help'] = 'Nếu việc cần làm khi hết thời gian được đặt thành \'Có thời gian gia hạn...\' thì đây là lượng thời gian bổ sung được phép.';
$string['graceperiodmin'] = 'Thời gian gia hạn gửi lần cuối';
$string['graceperiodmin_desc'] = 'Có một vấn đề tiềm ẩn ngay ở cuối bài kiểm tra. Một mặt, chúng tôi muốn cho phép học sinh tiếp tục làm bài cho đến giây cuối cùng - với sự trợ giúp của bộ đếm thời gian tự động gửi bài kiểm tra khi hết thời gian. Mặt khác, máy chủ khi đó có thể bị quá tải và mất một thời gian để xử lý các phản hồi. Do đó, chúng tôi sẽ chấp nhận phản hồi cho đến thời điểm này sau khi hết thời gian, để chúng không bị phạt do máy chủ chạy chậm. Tuy nhiên, học sinh đó có thể gian lận và có được ngần ấy giây để trả lời câu hỏi. Bạn phải đánh đổi dựa trên mức độ bạn tin tưởng vào hiệu suất của máy chủ trong các câu đố.';
$string['graceperiodtoosmall'] = 'Thời gian ân hạn phải lớn hơn {$a}.';
$string['gradeitemdefaultname'] = 'Vật phẩm cấp mới {$a}';
$string['gradeitemdelete'] = 'Xoá mục điểm {$a}';
$string['gradeitemedit'] = 'Chỉnh sửa tên hạng mục {$a}';
$string['gradeitemmarkscheme'] = 'Chỉ định các hạng mục';
$string['gradeitemnewname'] = 'Tên mới cho hạng mục {$a}';
$string['gradeitemnoneselected'] = '[không có]';
$string['gradeitemnoslots'] = 'Bài kiểm tra này chưa có câu hỏi nào. Vui lòng thêm câu hỏi trước, sau đó quay lại đây để thiết lập các mục xếp hạng.';
$string['gradeitemsautosetup'] = 'Thiết lập điểm cho từng phần';
$string['gradeitemsetup'] = 'Thiết lập hạng mục';
$string['gradeitemsnoneyet'] = 'Tạo các mục điểm trong bài kiểm tra của bạn. Phân bổ các câu hỏi hoặc phần câu hỏi cho các mục điểm này để chia kết quả điểm thành các lĩnh vực khác nhau.';
$string['gradeitemsremoveall'] = 'Đặt lại thiết lập';
$string['gradeitemsremoveallconfirm'] = 'Đặt lại thiết lập điểm hạng?';
$string['gradeitemsremoveallmessage'] = 'Thao tác này sẽ xoá tất cả các điểm cũng như bỏ gán các câu hỏi và phần khỏi chúng.<br><br>Hành động này sẽ không ảnh hưởng đến bản thân các câu hỏi và phần cũng như các lần thử hiện có trong bài kiểm tra.';
$string['gradeitemsremovealltitle'] = 'Đặt lại thiết lập mục điểm';
$string['gradingdetailspenalty'] = 'Bài nộp này đã bị phạt {$a}.';
$string['groupoverrides'] = 'Ghi đè nhóm';
$string['groupoverridesdeleted'] = 'Đã xoá ghi đè nhóm';
$string['howquestionsbehave_desc'] = 'Cài đặt mặc định về cách các câu hỏi hoạt động trong bài kiểm tra.';
$string['import_help'] = 'Chức năng này cho phép bạn nhập câu hỏi từ các tệp văn bản bên ngoài.

 Nếu tệp của bạn chứa các ký tự không phải mã ascii thì tệp đó phải sử dụng mã hoá UTF-8. Hãy đặc biệt thận trọng với các tệp được tạo bởi các ứng dụng Microsoft Office, vì những tệp này thường sử dụng mã hoá đặc biệt và sẽ không được xử lý chính xác.

 Các định dạng Nhập và Xuất là tài nguyên có thể cắm được. Các định dạng tuỳ chọn khác có thể có sẵn trong cơ sở dữ liệu Mô-đun và Plugin.';
$string['inactiveoverridehelp'] = '* Ghi đè này không hoạt động vì quyền truy cập của người dùng vào hoạt động bị hạn chế. Điều này có thể do sự phân công nhóm hoặc vai trò, các hạn chế truy cập khác hoặc hoạt động bị ẩn.';
$string['indicator:cognitivedepth'] = 'Câu đố nhận thức';
$string['indicator:cognitivedepth_help'] = 'Chỉ số này dựa trên chiều sâu nhận thức mà học sinh đạt được trong hoạt động Câu đố.';
$string['indicator:cognitivedepthdef'] = 'Câu đố nhận thức';
$string['indicator:cognitivedepthdef_help'] = 'Người tham gia đã đạt đến tỷ lệ phần trăm tương tác nhận thức do hoạt động Câu hỏi mang lại trong khoảng thời gian phân tích này (Cấp độ = Không xem, Xem, Gửi, Xem phản hồi, Nhận xét về phản hồi, Gửi lại sau khi xem phản hồi)';
$string['indicator:socialbreadth'] = 'Câu đố xã hội';
$string['indicator:socialbreadth_help'] = 'Chỉ số này dựa trên phạm vi xã hội mà học sinh đạt được trong hoạt động Câu đố.';
$string['indicator:socialbreadthdef'] = 'Câu đố xã hội';
$string['indicator:socialbreadthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác xã hội do các hoạt động Câu đố mang lại trong khoảng thời gian phân tích này (Cấp độ = Không tham gia, Người tham gia một mình, Người tham gia cùng với người khác)';
$string['infoshort'] = 'tôi';
$string['initialnumfeedbacks'] = 'Số trường phản hồi tổng thể ban đầu';
$string['initialnumfeedbacks_desc'] = 'Khi tạo một bài kiểm tra mới, hãy cung cấp nhiều hộp phản hồi tổng thể trống này. Khi bài kiểm tra đã được tạo, biểu mẫu sẽ hiển thị số trường bắt buộc cho số lượng phản hồi trong bài kiểm tra. Cài đặt phải có ít nhất là 1.';
$string['invalidoverrideid'] = 'ID ghi đè không hợp lệ.';
$string['invalidrandomslot'] = 'Id vùng câu hỏi ngẫu nhiên không hợp lệ.';
$string['lastautosave'] = 'Lần lưu cuối cùng: {$a}';
$string['layoutasshownwithpages'] = 'Bố cục trang như hình. <small>(Tự động trang mới mỗi {$a} câu hỏi.)</small>';
$string['marks_help'] = 'Điểm đạt được cho mỗi câu hỏi và tổng điểm của bài thi. Bạn chỉ có thể chọn Điểm nếu Điểm tối đa được chọn.';
$string['maxmarks'] = 'Điểm tối đa';
$string['maxmarks_help'] = 'Điểm tối đa có sẵn cho mỗi câu hỏi.';
$string['messageprovider:attempt_grading_complete'] = 'Thông báo rằng nỗ lực của bạn đã được chấm điểm';
$string['messageprovider:quiz_open_soon'] = 'Bài kiểm tra sắp mở';
$string['missingcategory'] = 'Thiếu danh mục câu hỏi';
$string['modulename_summary'] = 'Tạo nhiều bài đánh giá khác nhau, từ bài kiểm tra trắc nghiệm đơn giản đến bài kiểm tra phức tạp với phản hồi chi tiết.';
$string['modulename_tip'] = 'Trước tiên, hãy tạo câu hỏi của bạn trong ngân hàng câu hỏi để dễ dàng sử dụng lại chúng trong nhiều câu hỏi.';
$string['movequestionnumber'] = 'Di chuyển câu hỏi: {$a}';
$string['navmethod_free'] = 'miễn phí';
$string['navmethod_help'] = 'Khi bật điều hướng tuần tự, học sinh phải thực hiện bài kiểm tra theo thứ tự và không được quay lại trang trước cũng như không được bỏ qua phần trước.';
$string['navmethod_seq'] = 'tuần tự';
$string['noduedate'] = 'Không có ngày đáo hạn';
$string['nogradewarning'] = 'Bài kiểm tra này không được chấm điểm nên bạn không thể đặt phản hồi tổng thể khác nhau tuỳ theo cấp độ.';
$string['nooverridedata'] = 'Bạn phải ghi đè ít nhất một trong các cài đặt bài kiểm tra.';
$string['noquestionintext'] = 'Văn bản câu hỏi không chứa bất kỳ câu hỏi nhúng nào';
$string['notifyattemptsgradedtask'] = 'Gửi thông báo chấm điểm bài kiểm tra';
$string['numberabbr'] = '#';
$string['orderandpaging'] = 'Đặt hàng và phân trang';
$string['orderandpaging_help'] = 'Các số 10, 20, 30,… đối diện mỗi câu chỉ ra thứ tự của các câu hỏi. Các con số tăng dần theo từng bước 10 để chừa khoảng trống cho các câu hỏi bổ sung được chèn vào. Để sắp xếp lại các câu hỏi, hãy thay đổi số sau đó nhấn vào nút "Sắp xếp lại câu hỏi".

 Để thêm ngắt trang sau các câu hỏi cụ thể, hãy đánh dấu vào hộp kiểm bên cạnh câu hỏi rồi nhấp vào nút "Thêm trang mới sau các câu hỏi đã chọn".

 Để sắp xếp các câu hỏi trên một số trang, hãy nhấp vào nút Đánh lại và chọn số lượng câu hỏi mong muốn trên mỗi trang.';
$string['orderingquiz'] = 'Đặt hàng và phân trang';
$string['orderingquizx'] = 'Đặt hàng và phân trang: {$a}';
$string['outcomesadvanced'] = 'Kết quả học tập là cài đặt nâng cao';
$string['overallfeedback_help'] = 'Phản hồi tổng thể là văn bản được hiển thị sau khi thực hiện một bài kiểm tra. Bằng cách chỉ định ranh giới điểm bổ sung (dưới dạng phần trăm hoặc dưới dạng số), văn bản được hiển thị có thể phụ thuộc vào điểm đạt được.';
$string['overduehandlinggraceperiod'] = 'Có một khoảng thời gian gia hạn khi các nỗ lực mở có thể được gửi nhưng không có thêm câu hỏi nào được trả lời';
$string['override'] = 'ghi đè';
$string['overridecannotchange'] = 'Không thể thay đổi người dùng hoặc nhóm sau khi tạo ghi đè.';
$string['overridecannotsetbothgroupanduser'] = 'Không thể đặt cả nhóm và người dùng cùng một lúc.';
$string['overridedeletegroupsure'] = 'Bạn có chắc chắn muốn xoá phần ghi đè cho nhóm {$a} không?';
$string['overridedeleteusersure'] = 'Bạn có chắc chắn muốn xoá ghi đè cho người dùng {$a} không?';
$string['overridegroup'] = 'Ghi đè nhóm';
$string['overrideinvalidattempts'] = 'Giá trị số lần thử phải lớn hơn 0.';
$string['overrideinvalidexistingid'] = 'Ghi đè hiện tại không tồn tại.';
$string['overrideinvalidgroup'] = 'Nhóm đã cho không tồn tại.';
$string['overrideinvalidquiz'] = 'Bộ ID bài kiểm tra không tồn tại.';
$string['overrideinvalidtimelimit'] = 'Giới hạn thời gian phải lớn hơn 0.';
$string['overrideinvaliduser'] = 'Người dùng đưa ra không tồn tại.';
$string['overridemissingdelete'] = 'Không thể xoá (các) ID ghi đè {$a} vì chúng không tồn tại hoặc không phải là một phần của bài kiểm tra nhất định.';
$string['overridemultiplerecordsexist'] = 'Không thể thực hiện ghi đè nhiều lần cho cùng một người dùng/nhóm.';
$string['overridemustsetuserorgroup'] = 'Một người dùng hoặc nhóm phải được thiết lập.';
$string['overridereason'] = 'Lý do ghi đè';
$string['overridereason_help'] = 'Tuỳ chọn ghi lại lý do ghi đè này.';
$string['overrides'] = 'Ghi đè';
$string['overridesforquiz'] = 'Ghi đè cài đặt: {$a}';
$string['overridesnoneforgroups'] = 'Không có ghi đè nhóm nào cho bài kiểm tra này.';
$string['overridesnoneforusers'] = 'Không có ghi đè người dùng nào cho bài kiểm tra này.';
$string['overridessummary'] = 'Đã tồn tại phần ghi đè cài đặt ({$a})';
$string['overridessummarythisgroup'] = 'Đã tồn tại ghi đè cài đặt ({$a}) cho nhóm này';
$string['overridessummaryyourgroups'] = 'Đã tồn tại phần ghi đè cài đặt ({$a}) cho nhóm của bạn';
$string['overrideuser'] = 'Ghi đè người dùng';
$string['overrideusereventname'] = '{$a->quiz} - Ghi đè';
$string['pageshort'] = 'P';
$string['parentcategory'] = 'Danh mục gốc';
$string['parsingquestions'] = 'Phân tích câu hỏi từ tệp nhập.';
$string['penaltyscheme_help'] = 'Nếu được bật, điểm phạt cuối cùng sẽ được trừ cho câu hỏi trả lời sai. Số tiền phạt được chỉ định trong cài đặt câu hỏi. Cài đặt này chỉ áp dụng nếu chế độ thích ứng được bật.';
$string['precreateattempts'] = 'Các lần thử tạo trước';
$string['precreateattempts_desc'] = 'Các nỗ lực tạo trước giúp tối ưu hoá hiệu suất trang web. Ngoài việc bật cài đặt này, bạn cần đặt khoảng thời gian thử tạo trước. Lưu ý: Cài đặt chỉ áp dụng cho các câu hỏi có thời gian mở bài.';
$string['precreateattempts_help'] = 'Các nỗ lực tạo trước giúp tối ưu hoá hiệu suất trang web. Không thể sửa đổi câu hỏi trắc nghiệm sau khi bài kiểm tra đã được thực hiện.';
$string['precreateoff'] = 'Không tạo trước các lần thử';
$string['precreateperiod'] = 'Khoảng thời gian thử tạo trước';
$string['precreateperiod_desc'] = 'Nếu trang web của bạn có các câu đố có thời gian mở và nhiều học sinh bắt đầu cùng lúc, bạn có thể cải thiện hiệu suất bằng cách tạo trước các bài thi. Chọn khoảng thời gian trước khi bài kiểm tra mở ra để tạo trước các lần thử. Nên sử dụng khoảng thời gian ngắn hơn vì không thể sửa đổi các câu hỏi trong bài kiểm tra sau khi bài kiểm tra đã được thực hiện. Theo mặc định, các nỗ lực được tạo bởi một tác vụ đã lên lịch chạy mỗi giờ. Để tạo trước các lần thử khi hệ thống yên tĩnh chẳng hạn như qua đêm, hãy đặt khoảng thời gian thành 12 giờ và điều chỉnh tác vụ đã lên lịch để chạy trong những giờ yên tĩnh hơn.';
$string['precreatetask'] = 'Các lần thử tạo trước';
$string['precreateusedefault'] = 'Sử dụng mặc định trên toàn trang web ({$a})';
$string['precreateyes'] = 'Có, {$a} giờ trước giờ mở bài kiểm tra';
$string['preprocesserror'] = 'Đã xảy ra lỗi trong quá trình xử lý trước!';
$string['privacy:metadata:core_question'] = 'Hoạt động đố vui lưu trữ thông tin sử dụng câu hỏi trong hệ thống con core_question.';
$string['privacy:metadata:quiz_attempts:gradednotificationsenttime'] = 'Thời điểm người dùng được thông báo rằng việc chấm điểm thủ công của họ đã hoàn tất';
$string['privacy:metadata:quiz_attempts:preview'] = 'Đây có phải là bản xem trước của bài kiểm tra hay không.';
$string['privacy:metadata:quiz_grades'] = 'Thông tin chi tiết về điểm tổng thể của bài kiểm tra này.';
$string['privacy:metadata:quiz_grades:grade'] = 'Tổng điểm của bài kiểm tra này.';
$string['privacy:metadata:quiz_overrides'] = 'Thông tin chi tiết về ghi đè cho bài kiểm tra này';
$string['privacy:metadata:quiz_overrides:duedate'] = 'Ngày hết hạn mới cho bài kiểm tra.';
$string['privacy:metadata:quiz_overrides:quiz'] = 'Bài kiểm tra có thông tin ghi đè';
$string['privacy:metadata:quiz_overrides:reason'] = 'Ghi chú tuỳ chọn ghi lại lý do ghi đè bài kiểm tra.';
$string['privacy:metadata:quiz_overrides:userid'] = 'Người dùng bị ghi đè';
$string['qbrief'] = 'Hỏi {$a}';
$string['questionbehaviour'] = 'Hành vi đặt câu hỏi';
$string['questiondraftonly'] = 'Câu hỏi {$a} đang ở trạng thái nháp. Để sử dụng nó trong bài kiểm tra, hãy vào ngân hàng câu hỏi và thay đổi trạng thái thành sẵn sàng.';
$string['questiondraftwillnotwork'] = 'Câu hỏi này đang ở trạng thái nháp. Để sử dụng nó trong bài kiểm tra, hãy vào ngân hàng câu hỏi và thay đổi trạng thái thành sẵn sàng.';
$string['questionnonav'] = '<span class="accesshide">Câu hỏi </span>{$a->number}<span class="accesshide"> {$a->attributes}</span>';
$string['questionnonavinfo'] = '<span class="accesshide">Thông tin </span>{$a->number}<span class="accesshide"> {$a->attributes}</span>';
$string['questionposition'] = 'Vị trí mới để đặt câu hỏi {$a}';
$string['questionsetpreview'] = 'Xem trước bộ câu hỏi';
$string['questiontextisempty'] = '[Văn bản câu hỏi trống]';
$string['questionversion'] = 'v{$a}';
$string['questionversionlatest'] = 'v{$a} (mới nhất)';
$string['quiz:customisequestionnumbers'] = 'Tuỳ chỉnh số câu hỏi hiển thị';
$string['quiz:emailnotifyattemptgraded'] = 'Nhận thông báo khi nỗ lực của bạn đã được chấm điểm';
$string['quiz:manageoverrides'] = 'Quản lý ghi đè cài đặt bài kiểm tra';
$string['quiz:reopenattempts'] = 'Mở lại các lần thử bài kiểm tra chưa bao giờ gửi';
$string['quiz:viewoverrides'] = 'Xem ghi đè cài đặt bài kiểm tra';
$string['quizclose_help'] = 'Sau thời gian kết thúc, học viên sẽ không thể bắt đầu những lần thi mới. ';
$string['quizduein'] = 'Bài kiểm tra sẽ kết thúc vào {$a}';
$string['quizeventduedate'] = '{$a} sắp đến hạn';
$string['quizfinishedearly'] = 'Bài kiểm tra đã kết thúc sớm {$a}';
$string['quizfinishedlate'] = 'Bài kiểm tra đã kết thúc muộn {$a}';
$string['quizinvalidquestions'] = 'Bài kiểm tra này có các câu hỏi có loại không hợp lệ. Loại câu hỏi bị thiếu phải được cài đặt lại hoặc loại bỏ các câu hỏi bị ảnh hưởng trước khi có thể sử dụng bài kiểm tra.';
$string['quizopendatesoonhtml'] = '<p>Xin chào {$a->firstname},</p>
<p>Bài kiểm tra <strong>{$a->quizname}</strong> tất nhiên {$a->coursename} sắp mở.
<p><strong>Mở: {$a->timeopen}</strong></p>
<p><strong>Đóng: {$a->timeclose}</strong></p>
<p><strong>Thời hạn: {$a->duedate}</strong></p>
<p><a href="{$a->url}">Đi làm bài kiểm tra</a></p>';
$string['quizopendatesoonsubject'] = 'Mở vào {$a->timeopen}: {$a->quizname}';
$string['quizopenwillclose'] = 'Bài kiểm tra này đang mở và sẽ kết thúc vào {$a} lúc';
$string['quizoverdue'] = 'Bài kiểm tra đã quá hạn';
$string['quizsetupnavigation'] = 'Điều hướng thiết lập bài kiểm tra';
$string['randomcatwithsubcat'] = '{$a} và các danh mục phụ';
$string['randomcoursecatwithsubcat'] = 'Bất kỳ danh mục nào trong danh mục khoá học {$a}';
$string['randomcoursewithsubcat'] = 'Bất kỳ danh mục nào trong khoá học này';
$string['randomfaultynosubcat'] = 'Câu hỏi sai';
$string['randommodulewithsubcat'] = 'Bất kỳ thể loại nào của bài kiểm tra này';
$string['randomqname'] = 'Câu hỏi ngẫu nhiên dựa trên điều kiện lọc';
$string['randomqnamecat'] = 'Ngẫu nhiên ({$a->category}) dựa trên điều kiện lọc';
$string['randomqnamecattags'] = 'Ngẫu nhiên ({$a->category}) dựa trên điều kiện lọc với các thẻ: {$a->tags}';
$string['randomqnametags'] = 'Câu hỏi ngẫu nhiên dựa trên điều kiện lọc với thẻ: {$a}';
$string['randomsystemwithsubcat'] = 'Bất kỳ danh mục cấp hệ thống nào';
$string['removeallgroupoverrides'] = 'All group overrides';
$string['removealluseroverrides'] = 'All user overrides';
$string['removepagebreakafter'] = 'Xoá ngắt trang sau câu hỏi {$a}';
$string['reopenattempt'] = 'Mở lại';
$string['reopenattemptareyousuremessage'] = 'Thao tác này sẽ mở lại lần thử {$a->attemptnumber} trước {$a->attemptuser}.';
$string['reopenattemptareyousuretitle'] = 'Thử mở lại?';
$string['reopenattemptwrongstate'] = 'Cố gắng mở lại {$a->attemptid} ở trạng thái không đúng ({$a->state}).';
$string['reopenedattemptwillbeinprogress'] = 'Nỗ lực sẽ vẫn mở và có thể được tiếp tục.';
$string['reopenedattemptwillbeinprogressuntil'] = 'Lần thử sẽ vẫn mở và có thể được tiếp tục cho đến khi bài kiểm tra kết thúc vào {$a}.';
$string['reopenedattemptwillbesubmitted'] = 'Bài thi sẽ được gửi ngay lập tức để chấm điểm.';
$string['reportattemptsthatare'] = 'Những nỗ lực đó';
$string['reportnotfound'] = 'Báo cáo không xác định ({$a})';
$string['reportshowonlyfinished'] = 'Hiển thị tối đa một lần thử đã hoàn thành cho mỗi người dùng ({$a})';
$string['requiresubnet_help'] = 'Quyền truy cập bài kiểm tra có thể bị hạn chế đối với các mạng con cụ thể trên mạng LAN hoặc Internet bằng cách chỉ định danh sách số địa chỉ IP một phần hoặc toàn bộ được phân tách bằng dấu phẩy. Điều này có thể hữu ích cho một bài kiểm tra được giám sát (được giám sát), để đảm bảo rằng chỉ những người ở một địa điểm nhất định mới có thể truy cập bài kiểm tra.';
$string['restorenotag'] = 'Không thể tìm thấy thẻ khớp với \'{$a->tagname}\' khi khôi phục câu hỏi ngẫu nhiên vào ID vị trí câu đố {$a->slotid}. Thẻ đã bị xoá khỏi điều kiện lọc của câu hỏi.';
$string['reviewoptionsheading_help'] = 'Các tuỳ chọn này kiểm soát thông tin mà học sinh có thể thấy khi họ xem lại bài kiểm tra hoặc xem báo cáo bài kiểm tra.

 **Trong quá trình thử** cài đặt chỉ liên quan đến một số hành vi, như \'tương tác với nhiều lần thử\', có thể hiển thị phản hồi trong quá trình thử.

 **Ngay sau khi thử** cài đặt áp dụng trong hai phút đầu tiên sau khi nhấp vào \'Gửi tất cả và kết thúc\'.

 **Sau đó, trong khi bài kiểm tra vẫn đang mở** các cài đặt sẽ áp dụng sau thời điểm này và trước ngày kết thúc bài kiểm tra.

 **Sau khi đóng bài kiểm tra** các cài đặt sẽ áp dụng sau khi ngày đóng bài kiểm tra đã trôi qua. Nếu bài kiểm tra không có ngày kết thúc thì sẽ không bao giờ đạt được trạng thái này.';
$string['sameasoverall'] = 'Tương tự đối với điểm tổng thể';
$string['savemanualgradingfailed'] = 'Sửa đổi chưa được lưu. Vui lòng kiểm tra tin nhắn bên dưới và thử lại.';
$string['saveoverrideandstay'] = 'Lưu và nhập ghi đè khác';
$string['searchbyname'] = 'Tìm kiếm theo tên...';
$string['sectionheadingedit'] = 'Chỉnh sửa tiêu đề \'{$a}\'';
$string['sectionheadingremove'] = 'Xoá tiêu đề \'{$a}\'';
$string['sectionnoname'] = 'Phần không có tiêu đề';
$string['selectmultipleitems'] = 'Chọn nhiều mục';
$string['selectquestionbank'] = 'Chọn ngân hàng câu hỏi';
$string['selectquestionslot'] = 'Chọn câu hỏi {$a}';
$string['sendnotificationopendatesoon'] = 'Thông báo cho người dùng về ngày mở bài kiểm tra sắp đến';
$string['showblocks'] = 'Hiển thị các khối trong các lần thử bài kiểm tra';
$string['showblocks_help'] = 'Nếu được đặt thành có thì các khối thông thường sẽ được hiển thị trong các lần thử bài kiểm tra';
$string['shufflewithin_help'] = 'Nếu được bật, các phần tạo nên mỗi câu hỏi sẽ được xáo trộn ngẫu nhiên mỗi khi học sinh làm bài kiểm tra, miễn là tuỳ chọn này cũng được bật trong cài đặt câu hỏi. Cài đặt này chỉ áp dụng cho các câu hỏi có nhiều phần, chẳng hạn như câu hỏi trắc nghiệm hoặc câu hỏi ghép.';
$string['specificapathnotonquestion'] = 'Đường dẫn tệp được chỉ định không có trong câu hỏi được chỉ định';
$string['statenotstarted'] = 'Chưa bắt đầu';
$string['stateoptions'] = 'Tuỳ chọn trạng thái thử';
$string['stateoptions_help'] = '* Chưa bắt đầu: Bài thi được tạo tự động trước khi bài kiểm tra được mở. Học sinh vẫn chưa bắt đầu thử.
* Đang tiến hành: Học sinh đã bắt đầu thử. Họ vẫn còn thời gian để nộp nó.
* Quá hạn: Bài thi đã được mở lâu hơn thời gian cho phép. Học sinh vẫn có thể nộp nó trong thời gian gia hạn.
* Đã gửi: Học sinh đã hoàn thành bài thi và gửi câu trả lời của mình. Nó được xếp hàng để đánh dấu tự động.
* Đã hoàn thành: Bài thi đã được gửi và mọi hoạt động đánh dấu tự động đều hoàn tất.
* Chưa bao giờ nộp: Học sinh đã bắt đầu dự thi nhưng không nộp trong thời hạn hoặc thời gian gia hạn.';
$string['statesubmitted'] = 'Đã gửi';
$string['stoponerror'] = 'Dừng do lỗi';
$string['studentswhoattempted'] = 'Những học sinh đã cố gắng';
$string['timelimit_help'] = 'Nếu được bật, giới hạn thời gian sẽ được nêu trên trang bài kiểm tra ban đầu và đồng hồ đếm ngược sẽ được hiển thị trong khối điều hướng bài kiểm tra.';
$string['timestr'] = '%H:%M:%S trên %d/%m/%y';
$string['totalattempts'] = 'Tổng số lần thử';
$string['totalmarks'] = 'Tổng số điểm';
$string['updatefilterconditon'] = 'Cập nhật điều kiện lọc';
$string['updatefilterconditon_success'] = 'Đã cập nhật thành công các điều kiện lọc';
$string['updatequizslotswithrandomxofy'] = 'Cập nhật các ô câu đố với dữ liệu câu hỏi "ngẫu nhiên" ({$a->done}/{$a->total})';
$string['upgradesure'] = '<div>Đặc biệt, mô-đun câu đố sẽ thực hiện một sự thay đổi lớn đối với các bảng câu đố và bản nâng cấp này vẫn chưa được thử nghiệm đầy đủ. Bạn nên sao lưu các bảng cơ sở dữ liệu của mình trước khi tiếp tục.</div>';
$string['useroverrides'] = 'Ghi đè người dùng';
$string['useroverridesdeleted'] = 'Đã xoá ghi đè của người dùng';
