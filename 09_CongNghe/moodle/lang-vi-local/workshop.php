<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['allocatedetails'] = 'dự kiến: {$a->expected}<br />đã gửi: {$a->submitted}<br />để phân bổ: {$a->allocate}';
$string['allocationconfigured'] = 'Đã định cấu hình phân bổ';
$string['assessmentdeleted'] = 'Đã huỷ phân bổ đánh giá';
$string['assessmentofsubmission'] = '<a href="{$a->assessmenturl}">Đánh giá</a> trong số <a href="{$a->submissionurl}">{$a->submissiontitle}</a>';
$string['assessmentreference'] = 'Đánh giá tham khảo';
$string['assessmentreferenceconflict'] = 'Không thể đánh giá một bài nộp mẫu mà bạn đã cung cấp đánh giá tham khảo.';
$string['assessmentreferenceneeded'] = 'Bạn phải đánh giá việc gửi ví dụ này để đưa ra đánh giá tham khảo. Nhấp vào nút \'Tiếp tục\' để đánh giá việc gửi.';
$string['assessmentweight'] = 'Trọng số đánh giá';
$string['calculategradinggradesdetails'] = 'dự kiến: {$a->expected}<br />được tính toán: {$a->calculated}';
$string['calculatesubmissiongradesdetails'] = 'dự kiến: {$a->expected}<br />được tính toán: {$a->calculated}';
$string['clearaggregatedgrades_help'] = 'Điểm tổng hợp để nộp và điểm để đánh giá sẽ được đặt lại. Bạn có thể tính lại các điểm này từ đầu trong giai đoạn đánh giá Chấm điểm.';
$string['clearassessments_help'] = 'Điểm được tính để nộp và điểm để đánh giá sẽ được đặt lại. Thông tin điền phiếu đánh giá vẫn được lưu giữ nhưng tất cả người đánh giá phải mở lại phiếu đánh giá và lưu lại để tính lại điểm đã cho.';
$string['clearassessmentsconfirm'] = 'Bạn có chắc chắn muốn xoá tất cả các điểm đánh giá không? Bạn sẽ không thể tự mình lấy lại thông tin, người đánh giá sẽ phải đánh giá lại các bài nộp được phân bổ.';
$string['configmaxbytes'] = 'Kích thước tệp gửi tối đa mặc định cho tất cả các hội thảo trên trang web (tuỳ thuộc vào giới hạn khoá học và các cài đặt cục bộ khác)';
$string['crontask'] = 'Xử lý nền cho mô-đun hội thảo';
$string['deadline'] = 'Thời hạn giai đoạn';
$string['err_removegrademappings'] = 'Không thể xoá ánh xạ lớp không sử dụng';
$string['eventphaseautomaticallyswitched'] = 'Tự động chuyển pha';
$string['exampleassesstaskdetails'] = 'dự kiến: {$a->expected}<br />đánh giá: {$a->assessed}';
$string['examplesbeforeassessment'] = 'Các ví dụ có sẵn sau khi nộp và phải được đánh giá trước khi đánh giá ngang hàng';
$string['examplesbeforesubmission'] = 'Các ví dụ phải được đánh giá trước khi nộp';
$string['formataggregatedgradeover'] = '<del>{$a->grade}</del><br /><ins>{$a->over}</ins>';
$string['formatpeergrade'] = '<span class="grade">{$a->grade}</span> <span class="gradinggrade">({$a->gradinggrade})</span>';
$string['formatpeergradeover'] = '<span class="grade">{$a->grade}</span> <span class="gradinggrade">(<del>{$a->gradinggrade}</del> / <ins>{$a->gradinggradeover}</ins>)</span>';
$string['formatpeergradeoverweighted'] = '<span class="grade">{$a->grade}</span> <span class="gradinggrade">(<del>{$a->gradinggrade}</del> / <ins>{$a->gradinggradeover}</ins>)</span> @ <span class="weight">{$a->weight}</span>';
$string['formatpeergradeweighted'] = '<span class="grade">{$a->grade}</span> <span class="gradinggrade">({$a->gradinggrade})</span> @ <span class="weight">{$a->weight}</span>';
$string['gradedecimals'] = 'Vị trí thập phân trong lớp';
$string['gradegivento'] = '&gt;';
$string['gradeover'] = 'Ghi đè điểm để gửi';
$string['gradereceivedfrom'] = '&lt;';
$string['gradinggradeof'] = 'Điểm đánh giá (của {$a})';
$string['gradinggradeover'] = 'Ghi đè điểm để đánh giá';
$string['indicator:cognitivedepth'] = 'Hội thảo nhận thức';
$string['indicator:cognitivedepth_help'] = 'Chỉ số này dựa trên chiều sâu nhận thức mà học sinh đạt được trong hoạt động Hội thảo.';
$string['indicator:cognitivedepthdef'] = 'Hội thảo nhận thức';
$string['indicator:cognitivedepthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác nhận thức do các hoạt động Hội thảo mang lại trong khoảng thời gian phân tích này (Cấp độ = Không xem, Xem, Gửi, Xem phản hồi, Nhận xét về phản hồi, Gửi lại sau khi xem phản hồi)';
$string['indicator:socialbreadth'] = 'Hội thảo xã hội';
$string['indicator:socialbreadth_help'] = 'Chỉ số này dựa trên phạm vi xã hội mà học sinh đạt được trong hoạt động Hội thảo.';
$string['indicator:socialbreadthdef'] = 'Hội thảo xã hội';
$string['indicator:socialbreadthdef_help'] = 'Người tham gia đã đạt được tỷ lệ phần trăm tương tác xã hội do các hoạt động Hội thảo mang lại trong khoảng thời gian phân tích này (Cấp độ = Không tham gia, Người tham gia một mình, Người tham gia với người khác)';
$string['modulename_help'] = '#### Các tính năng chính
* Cho phép học sinh gửi bất kỳ loại tệp hoặc nhập trực tiếp vào trình soạn thảo văn bản trực tuyến
* Tạo hướng dẫn đánh giá để học sinh đánh giá bài của nhau
* Cung cấp bài nộp mẫu để học sinh có thể thực hành đánh giá trước khi đánh giá bạn cùng lớp
* Tự chỉ định người đánh giá hoặc để hệ thống tự động thực hiện việc đó
* Cho học sinh hai điểm: một cho bài làm của chính họ và một cho đánh giá của họ về bài làm của các học sinh khác

 #### Cách sử dụng
* Chạy bài tập đánh giá ngang hàng cho các bài tiểu luận hoặc báo cáo
* Tạo điều kiện đánh giá ngang hàng về bài thuyết trình, thiết kế hoặc danh mục đầu tư
* Sử dụng trong một lớp học lớn hoặc Khoá học trực tuyến mở quy mô lớn (MOOC) để quản lý phản hồi và chấm điểm ở quy mô lớn';
$string['modulename_summary'] = 'Tạo điều kiện thuận lợi cho việc đánh giá đồng đẳng. Học sinh nộp bài và đánh giá bài nộp của nhau bằng cách sử dụng các tiêu chí mà bạn xác định.';
$string['noexamplesformready'] = 'Bạn phải xác định biểu mẫu đánh giá trước khi gửi ví dụ';
$string['notoverridden'] = 'Không bị ghi đè';
$string['overview_assessment_grade'] = 'Cấp đánh giá';
$string['overview_submission_grade'] = 'Điểm nộp bài';
$string['phase'] = 'Giai đoạn';
$string['privacy:metadata:aggregatedgradinggrade'] = 'Điểm tổng hợp cho tất cả các đánh giá do người dùng thực hiện trong hoạt động hội thảo nhất định';
$string['privacy:metadata:assessmentgrade'] = 'Điểm tổng hợp cho bài nộp được đề xuất bởi đánh giá này';
$string['privacy:metadata:assessmentgradinggrade'] = 'Điểm để cung cấp đánh giá này';
$string['privacy:metadata:assessmentgradinggradeover'] = 'Giá trị điểm được ghi đè theo cách thủ công để cung cấp đánh giá này';
$string['privacy:metadata:dimensiongrade'] = 'Điểm trong khía cạnh đánh giá nhất định';
$string['privacy:metadata:dimensionid'] = 'ID của khía cạnh đánh giá';
$string['privacy:metadata:example'] = 'Liệu bản ghi này có đại diện cho một lần gửi ví dụ hay không';
$string['privacy:metadata:feedbackreviewer'] = 'Phản hồi cho người dùng đưa ra đánh giá';
$string['privacy:metadata:feedbackreviewerformat'] = 'Định dạng văn bản của phản hồi dành cho người dùng đưa ra đánh giá';
$string['privacy:metadata:late'] = 'Liệu bài nộp có được nộp sau thời hạn hay không';
$string['privacy:metadata:peercomment'] = 'Nhận xét về điểm nhất định của người dùng đưa ra đánh giá';
$string['privacy:metadata:peercommentformat'] = 'Định dạng văn bản của nhận xét về điểm nhất định';
$string['privacy:metadata:preference:perpage'] = 'Số lượng bài gửi mà người dùng muốn xem trên một trang';
$string['privacy:metadata:preference:viewlet-allexamples-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Gửi mẫu\'.';
$string['privacy:metadata:preference:viewlet-allsubmissions-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Báo cáo bài gửi hội thảo\'.';
$string['privacy:metadata:preference:viewlet-assessmentform-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Biểu mẫu đánh giá\'.';
$string['privacy:metadata:preference:viewlet-assignedassessments-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Bài nộp được chỉ định để đánh giá\'.';
$string['privacy:metadata:preference:viewlet-cleargrades-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Hộp công cụ Workshop\'.';
$string['privacy:metadata:preference:viewlet-conclusion-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Kết luận\'.';
$string['privacy:metadata:preference:viewlet-examples-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Gửi mẫu để đánh giá\'.';
$string['privacy:metadata:preference:viewlet-examplesfail-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Gửi mẫu để đánh giá\'.';
$string['privacy:metadata:preference:viewlet-gradereport-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Báo cáo điểm hội thảo\'.';
$string['privacy:metadata:preference:viewlet-instructauthors-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Hướng dẫn gửi\'.';
$string['privacy:metadata:preference:viewlet-instructreviewers-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Hướng dẫn đánh giá\'.';
$string['privacy:metadata:preference:viewlet-intro-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Giới thiệu\'.';
$string['privacy:metadata:preference:viewlet-overallfeedback-collapsed'] = 'Trạng thái thu gọn/mở rộng cho chế độ xem \'Phản hồi tổng thể\'.';
$string['privacy:metadata:preference:viewlet-ownsubmission-collapsed'] = 'Trạng thái thu gọn/mở rộng cho chế độ xem \'Bài gửi của bạn\'.';
$string['privacy:metadata:preference:viewlet-publicsubmissions-collapsed'] = 'Trạng thái thu gọn/mở rộng của chế độ xem \'Bài gửi đã xuất bản\'.';
$string['privacy:metadata:preference:viewlet-yourgrades-collapsed'] = 'Trạng thái thu gọn/mở rộng cho chế độ xem \'Điểm của bạn\'.';
$string['privacy:metadata:published'] = 'Liệu bài nộp có nên được công bố cho tất cả những người tham gia sau khi hội thảo kết thúc hay không';
$string['privacy:metadata:reviewerid'] = 'ID của người dùng cung cấp đánh giá';
$string['privacy:metadata:strategy'] = 'Tên của plugin phụ chiến lược chấm điểm diễn giải các giá trị bản ghi';
$string['privacy:metadata:submissiongrade'] = 'Điểm tổng hợp cho bài nộp được viết dưới dạng số thập phân từ khoảng 0..100';
$string['privacy:metadata:submissiongradeover'] = 'Giá trị được ghi đè thủ công của điểm tổng hợp';
$string['privacy:metadata:subsystem:corefiles'] = 'Mô-đun hội thảo lưu trữ các tệp được nhúng trong/đính kèm với văn bản gửi';
$string['privacy:metadata:subsystem:coreplagiarism'] = 'Mô-đun hội thảo có hỗ trợ sẵn cho hệ thống ngăn chặn đạo văn';
$string['privacy:metadata:timeaggregated'] = 'Thời điểm điểm tổng hợp được tính lần cuối';
$string['privacy:metadata:userid'] = 'ID của người dùng được tính điểm tổng hợp';
$string['privacy:metadata:weight'] = 'Sức nặng của việc đánh giá';
$string['privacy:metadata:workshopaggregations'] = 'Giữ điểm tổng hợp để đánh giá';
$string['privacy:metadata:workshopassessments'] = 'Giữ thông tin về các đánh giá được phân bổ của các bài nộp mô-đun hội thảo';
$string['privacy:metadata:workshopgrades'] = 'Chứa thông tin về cách các biểu mẫu đánh giá được điền điểm và nhận xét';
$string['privacy:metadata:workshopsubmissions'] = 'Giữ thông tin về việc gửi mô-đun hội thảo';
$string['resetassessments_help'] = 'Bạn có thể chọn xoá các bài đánh giá vừa được phân bổ mà không ảnh hưởng đến bài nộp. Nếu bài nộp bị xoá, các đánh giá của họ sẽ bị xoá hoàn toàn và tuỳ chọn này sẽ bị bỏ qua. Lưu ý điều này cũng bao gồm các đánh giá về việc gửi ví dụ.';
$string['showingperpage'] = 'Hiển thị {$a} mục trên mỗi trang';
$string['strategy_help'] = 'Chiến lược chấm điểm xác định hình thức đánh giá được sử dụng và phương pháp chấm điểm bài nộp. Có 4 lựa chọn:

 * Chấm điểm tích lũy - Nhận xét và cho điểm về các khía cạnh cụ thể
* Nhận xét - Đưa ra nhận xét về các khía cạnh cụ thể nhưng không thể đưa ra điểm nào
* Số lỗi - Nhận xét và đánh giá có/không được đưa ra liên quan đến các khẳng định cụ thể
* Phiếu tự đánh giá - Đánh giá mức độ được đưa ra đối với các tiêu chí cụ thể';
$string['submissionendswitch_help'] = 'Nếu thời hạn nộp bài được chỉ định và hộp này được chọn, hội thảo sẽ tự động chuyển sang giai đoạn đánh giá sau thời hạn nộp bài.

 Nếu bạn bật tính năng này, bạn cũng nên thiết lập phương thức phân bổ theo lịch trình. Nếu các bài nộp không được phân bổ thì không thể thực hiện đánh giá ngay cả khi hội thảo đang trong giai đoạn đánh giá.';
$string['submissions'] = 'bài nộp';
$string['submissionsallocation'] = 'Phân bổ bài nộp';
$string['submissiontypefileavailable'] = 'Tệp đính kèm<span class="accesshide"> có sẵn</span>';
$string['submissiontypefilerequired'] = '<span class="accesshide">Đính kèm tệp </span>Bắt buộc';
$string['submissiontypetextavailable'] = 'Văn bản trực tuyến<span class="accesshide"> có sẵn</span>';
$string['submissiontypetextrequired'] = '<span class="accesshide">Văn bản trực tuyến </span>Bắt buộc';
$string['subplugintype_workshopallocation'] = 'Phương pháp phân bổ bài nộp';
$string['subplugintype_workshopallocation_plural'] = 'Phương pháp phân bổ bài nộp';
$string['switchphase20info'] = 'Bạn sắp chuyển hội thảo sang <strong>Giai đoạn gửi bài</strong>. Học sinh có thể gửi bài làm của mình trong giai đoạn này (trong ngày kiểm soát quyền truy cập bài nộp, nếu được đặt). Giáo viên có thể phân bổ bài nộp để bình duyệt.';
$string['switchphase30info'] = 'Bạn sắp chuyển hội thảo sang <strong>Giai đoạn đánh giá</strong>. Trong giai đoạn này, người đánh giá có thể đánh giá các bài nộp mà họ đã được phân bổ (trong ngày kiểm soát quyền truy cập đánh giá, nếu được đặt).';
$string['taskassesspeers'] = 'Đánh giá đồng nghiệp';
$string['toolbox'] = 'Hộp công cụ hội thảo';
$string['useexamples_help'] = 'Nếu được bật, người dùng có thể thử đánh giá một hoặc nhiều bài gửi mẫu và so sánh đánh giá của họ với đánh giá tham khảo. Điểm không được tính vào điểm đánh giá.';
$string['usepeerassessment'] = 'Sử dụng đánh giá ngang hàng';
$string['usepeerassessment_help'] = 'Nếu được bật, người dùng có thể được phân bổ bài gửi từ những người dùng khác để đánh giá và sẽ nhận được điểm đánh giá bên cạnh điểm cho bài gửi của chính họ.';
$string['userplanaccessibilitytitle'] = 'Dòng thời gian hội thảo với {$a} giai đoạn';
$string['useselfassessment_help'] = 'Nếu được bật, người dùng có thể được phân bổ bài gửi của riêng họ để đánh giá và sẽ nhận được điểm đánh giá bên cạnh điểm cho bài gửi của họ.';
$string['weightinfo'] = 'Trọng lượng: {$a}';
$string['withoutsubmission'] = 'Người phản biện không có bài nộp riêng';
$string['workshop:allocate'] = 'Phân bổ bài nộp để xem xét';
$string['workshop:overridegrades'] = 'Ghi đè điểm đã tính';
$string['workshop:peerassess'] = 'Đánh giá ngang hàng';
