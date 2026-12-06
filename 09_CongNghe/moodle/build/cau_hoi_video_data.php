<?php
// Câu hỏi lồng trong video tương tác (H5P MultiChoice). Dùng chung cho build_course.php (tạo gói H5P trong video)
// và cau_hoi_video_on_tap.php (tạo câu tương ứng trong ngân hàng câu hỏi để đưa vào Ôn tập nhanh).
// Mỗi câu: t = giây xuất hiện trong video, name, q = câu hỏi, a = [đáp án, đúng?, nhận xét].

return [
    'v1' => [
        ['t' => 22.5, 'name' => 'V1 · Thử thách cuối khoá', 'q' => 'Thử thách cuối khoá của khoá học là gì?', 'a' => [
            ['Một infographic chủ đề tự chọn, đạt từ 70 điểm nhận chứng nhận', true, 'Chính xác!'],
            ['Một bài thi trắc nghiệm 50 câu', false, ''], ['Một video giới thiệu bản thân', false, ''], ['Không có thử thách cuối khoá', false, '']]],
    ],
    '01' => [
        ['t' => 16.5, 'name' => '0.1 · Khoá lớp nền', 'q' => 'Làm thế nào để khoá một lớp nền để không kéo nhầm khi chỉnh thiết kế?', 'a' => [
            ['Chọn lớp nền rồi bấm biểu tượng ổ khoá (Khoá) trên thanh công cụ', true, 'Đúng! Lớp đã khoá sẽ không bị kéo nhầm.'],
            ['Bấm Ctrl + G', false, 'Ctrl + G là nhóm thành phần.'], ['Đưa lớp nền ra sau cùng là đủ', false, ''],
            ['Xoá ảnh nền rồi chèn lại', false, '']]],
        ['t' => 28.5, 'name' => '0.1 · Phím tắt nhóm', 'q' => 'Phím tắt nào dùng để nhóm (Group) nhiều thành phần lại với nhau?', 'a' => [
            ['Ctrl + G', true, 'Chuẩn!'], ['Ctrl + D', false, 'Ctrl + D là nhân bản.'], ['Ctrl + Z', false, 'Ctrl + Z là hoàn tác.'],
            ['Ctrl + B', false, '']]],
        ['t' => 34.5, 'name' => '0.1 · Định dạng tải về', 'q' => 'Muốn đăng thiết kế lên mạng xã hội, nên tải về định dạng nào?', 'a' => [
            ['PNG', true, 'Đúng! PDF hợp để in.'], ['PDF in', false, 'PDF hợp để in.'], ['MP4', false, ''], ['SVG', false, '']]],
    ],
    '02' => [
        ['t' => 10.5, 'name' => '0.2 · Ưu tiên khi rối mắt', 'q' => 'Khi một thiết kế rối mắt, hai yếu tố nào nên ưu tiên chỉnh đầu tiên? (DEMO)', 'a' => [
            ['Phân cấp và căn lề', true, 'Đúng! Rõ thứ tự đọc và thẳng hàng là gọn hẳn.'], ['Thêm hiệu ứng và sticker', false, ''],
            ['Đổi sang font viết tay', false, ''], ['Tăng thêm màu cho nổi', false, '']]],
        ['t' => 28.5, 'name' => '0.2 · Số font', 'q' => 'Một thiết kế gọn mắt nên dùng tối đa bao nhiêu font?', 'a' => [
            ['2 font', true, 'Chuẩn! Ít mà nhất quán.'], ['1 font là bắt buộc', false, ''], ['4 font', false, ''], ['Không giới hạn', false, '']]],
    ],
];
