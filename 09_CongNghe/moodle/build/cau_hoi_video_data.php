<?php
// Câu hỏi lồng trong video tương tác (H5P MultiChoice). Dùng chung cho build_course.php (tạo gói H5P trong video)
// và cau_hoi_video_on_tap.php (tạo câu tương ứng trong ngân hàng câu hỏi để đưa vào Ôn tập nhanh).
// Mỗi câu: t = giây xuất hiện trong video, name, q = câu hỏi, a = [đáp án, đúng?, nhận xét].

return [
    // Bài 0.1 (video thật, bài soạn M00_BaiSoan_0.1): câu hiện ngay khi cảnh vừa dạy kết thúc ('at' = cảnh kế tiếp,
    // t do build/video_bai.php tính từ mốc cảnh và ghi lại vào đây).
    '01' => [
        ['t' => 16.5, 'at' => 'D10', 'name' => '0.1 · Khoá lớp nền',
            'q' => 'Làm thế nào để khóa một lớp nền để không bị kéo nhầm khi chọn nhiều thành phần phía trên?', 'a' => [
            ['Nhóm lớp nền với các thành phần phía trên', false, 'Nhóm làm các thành phần đi cùng nhau, lớp nền vẫn bị kéo theo.'],
            ['Chọn lớp nền rồi bấm biểu tượng ổ khóa', true, 'Đúng! Khóa ngăn lớp nền bị chọn hoặc kéo nhầm.'],
            ['Đưa lớp nền ra sau cùng bằng Vị trí', false, 'Đưa ra sau chỉ đổi thứ tự lớp, vẫn có thể kéo nhầm.'],
            ['Giảm độ trong suốt của lớp nền về 0', false, 'Lớp nền sẽ biến mất mà vẫn chọn được.']]],
        ['t' => 28.5, 'at' => 'D15', 'name' => '0.1 · Phím tắt nhóm',
            'q' => 'Đã chọn tiêu đề và khối nội dung. Phím tắt nào nhóm chúng lại để kéo đi cùng nhau?', 'a' => [
            ['Ctrl + G', true, 'Chuẩn! Nhóm xong, kéo là cả nhóm di chuyển cùng nhau.'],
            ['Ctrl + C', false, 'Ctrl + C là sao chép.'], ['Ctrl + V', false, 'Ctrl + V là dán.'],
            ['Ctrl + Z', false, 'Ctrl + Z là quay lại bước trước.']]],
        ['t' => 34.5, 'at' => 'D17', 'name' => '0.1 · Định dạng tải về',
            'q' => 'Vì sao bài nộp trong khoá cần thêm tệp PDF (thiết lập sẵn Kỹ thuật số)?', 'a' => [
            ['PDF giữ chữ ở dạng văn bản thật, bôi đen được', true, 'Đúng! Mỗi lần nộp bài, tải cả PNG và PDF.'],
            ['PDF nhẹ hơn PNG nên tải lên nhanh hơn', false, 'Lý do chính là chữ trong PDF vẫn là văn bản thật.'],
            ['Chỉ PDF mới giữ được màu', false, 'PNG cũng giữ màu; PDF giữ chữ ở dạng văn bản.'],
            ['Canva tự lưu thiết kế dưới dạng PDF', false, 'Canva tự lưu thiết kế, còn PDF là để giữ chữ dạng văn bản khi nộp.']]],
    ],
    // Video mục ② Hướng dẫn sử dụng khoá học (04_VideoHoanChinh/MV/V0_...): câu hiện ngay sau phần vừa dạy ('at' = cảnh kế tiếp).
    'hd' => [
        ['t' => 0, 'at' => 'D08', 'name' => '② · Sao và XP',
            'q' => 'Khi bạn trả lời sai một câu hỏi, bạn nhận được gì?', 'a' => [
            ['Không nhận sao và không nhận XP', true, 'Đúng! Chỉ trả lời đúng ngay lần đầu mới có sao và XP.'],
            ['Nhận một nửa số sao', false, 'Không có điểm một nửa: trả lời sai thì không nhận gì.'],
            ['Nhận XP nhưng không có sao', false, 'Sai thì cả sao lẫn XP đều không có.'],
            ['Bị trừ XP', false, 'XP không bao giờ bị trừ, kể cả khi bạn tiêu sao.']]],
        ['t' => 0, 'at' => 'D10', 'name' => '② · Ôn tập nhanh',
            'q' => 'Ở Ôn tập nhanh, bạn chọn mức Được ở lần ôn đầu thì câu đó quay lại sau bao lâu?', 'a' => [
            ['3 ngày', true, 'Chính xác! Chọn Được lần đầu, câu quay lại sau 3 ngày.'],
            ['10 phút', false, '10 phút là khi bạn chọn Lại.'],
            ['1 ngày', false, '1 ngày là khi bạn chọn Khó.'],
            ['5 ngày', false, '5 ngày là khi bạn chọn Dễ.']]],
        ['t' => 0, 'at' => 'D11', 'name' => '② · Đổi lộ trình',
            'q' => 'Bạn đổi lộ trình học thì lộ trình mới có hiệu lực khi nào?', 'a' => [
            ['Từ ngày hôm sau', true, 'Đúng! Và mỗi 7 ngày đổi được một lần.'],
            ['Ngay lập tức', false, 'Lộ trình mới chỉ có hiệu lực từ ngày hôm sau.'],
            ['Sau đúng 7 ngày', false, '7 ngày là khoảng cách giữa hai lần đổi, không phải thời gian chờ.'],
            ['Từ đầu tháng sau', false, 'Không cần chờ đến đầu tháng: chỉ từ ngày hôm sau.']]],
    ],
    // Bài 0.2 (video thật, bài soạn M00_BaiSoan_0.2): câu hiện ngay sau phần vừa dạy.
    '02' => [
        ['t' => 10.5, 'at' => 'D05', 'name' => '0.2 · Cỡ tiêu đề',
            'q' => 'Khi chọn cỡ chữ, tiêu đề nên lớn khoảng bao nhiêu lần chữ nội dung?', 'a' => [
            ['Khoảng 2 đến 3 lần, rồi chỉnh theo độ dài tiêu đề', true, 'Đúng! Tiêu đề lớn và đậm để mắt nhận ra tên sự kiện trước.'],
            ['Bằng chữ nội dung, chỉ cần in đậm', false, 'Chỉ in đậm thì tiêu đề vẫn lẫn với các dải chữ.'],
            ['Càng lớn càng tốt, chiếm nửa poster', false, 'Quá lớn sẽ lấn chỗ của ngày giờ, địa điểm và ba ý chính.'],
            ['Nhỏ hơn chữ nội dung cho gọn', false, 'Tiêu đề nhỏ thì người xem không biết đọc gì trước.']]],
        ['t' => 28.5, 'at' => 'D10', 'name' => '0.2 · Số font',
            'q' => 'Theo bài, một poster gọn mắt nên dùng tối đa bao nhiêu font?', 'a' => [
            ['2 font: kiểu đậm cho tiêu đề, một kiểu dễ đọc cho nội dung', true, 'Chuẩn! Ít font mà nhất quán, kèm 3 đến 4 màu.'],
            ['1 font duy nhất là bắt buộc', false, 'Được phép 2 font; quan trọng là mỗi font có vai trò rõ.'],
            ['4 font cho sinh động', false, 'Nhiều font làm poster rối, mắt không biết theo nhóm nào.'],
            ['Không giới hạn, miễn đẹp', false, 'Bài khuyên tối đa 2 font để chữ đọc như một nhóm.']]],
        ['t' => 40.5, 'at' => 'D12', 'name' => '0.2 · Ưu tiên khi rối mắt',
            'q' => 'Khi một thiết kế rối mắt, hai yếu tố nào nên ưu tiên chỉnh đầu tiên?', 'a' => [
            ['Phân cấp thị giác và căn lề', true, 'Đúng! Có phân cấp và lề chung thì đã dễ đọc hơn hẳn, trước khi tính đến màu.'],
            ['Hiệu ứng đổ bóng và viền chữ', false, 'Thêm hiệu ứng thường làm rối hơn.'],
            ['Đổi sang mẫu khác hoàn toàn', false, 'Sửa theo thứ tự: phân cấp, căn lề, khoảng trắng, rồi mới màu và font.'],
            ['Tăng độ bão hòa màu', false, 'Màu là bước cuối; trước hết cần điểm nhìn và lề chung.']]],
    ],
];
