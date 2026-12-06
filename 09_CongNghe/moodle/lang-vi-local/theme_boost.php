<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['advancedsettings'] = 'Cài đặt nâng cao';
$string['aigeneratedimage'] = 'Hình ảnh do AI tạo ra';
$string['backgroundimage'] = 'Hình nền';
$string['backgroundimage_desc'] = 'Hình ảnh để hiển thị làm nền của trang web. Hình nền bạn tải lên ở đây sẽ ghi đè hình nền trong các tệp cài sẵn chủ đề của bạn.';
$string['bootswatch'] = 'Đồng hồ khởi động';
$string['bootswatch_desc'] = 'Bootwatch là một tập hợp các biến Bootstrap và css để tạo kiểu cho Bootstrap';
$string['brandcolor'] = 'Màu sắc thương hiệu';
$string['brandcolor_desc'] = 'Màu nhấn.';
$string['choosereadme'] = 'Boost là một chủ đề hiện đại có khả năng tuỳ biến cao. Chủ đề này dự định sẽ được sử dụng trực tiếp hoặc làm chủ đề gốc khi tạo chủ đề mới bằng Bootstrap 4.';
$string['colourmode:auto'] = 'Hệ thống';
$string['colourmode:dark'] = 'Tối';
$string['colourmode:light'] = 'Ánh sáng';
$string['colourmodeselected'] = 'Chế độ màu: {$a}';
$string['configtitle'] = 'Tăng cường';
$string['defaultcolourmode'] = 'Chế độ màu mặc định';
$string['defaultcolourmode_desc'] = 'Chế độ màu được sử dụng bởi những người chưa chọn. \'Hệ thống\' tuân theo bảng màu được đặt trên thiết bị hoặc trình duyệt của họ. Mặc dù chế độ màu đang ở giai đoạn thử nghiệm nhưng chế độ này được đặt thành \'Sáng\' để mọi người chỉ được hiển thị chế độ tối sau khi họ chọn chế độ đó.';
$string['enablecolourmodes'] = 'Bật chế độ màu';
$string['enablecolourmodes_desc'] = 'Cho phép mọi người chuyển đổi trang web giữa bảng màu sáng và tối. Khi bị tắt, trang web luôn hiển thị ở chế độ sáng.

 Tính năng này đang thử nghiệm. Các plugin chỉ được hiển thị ở chế độ màu tối nếu chúng lấy màu từ chủ đề, vì vậy các trang của plugin chưa được kiểm tra có thể được hiển thị với nền sáng hoặc có văn bản khó đọc trên chúng.';
$string['experimentalsettings'] = 'Cài đặt thử nghiệm';
$string['generalsettings'] = 'Cài đặt chung';
$string['loginbackgroundimage'] = 'Hình nền trang đăng nhập';
$string['loginbackgroundimage_desc'] = 'Hình ảnh hiển thị làm nền cho trang đăng nhập.';
$string['nobootswatch'] = 'không có';
$string['pluginname'] = 'Tăng cường';
$string['preset'] = 'Đặt trước chủ đề';
$string['preset_desc'] = 'Chọn một cài đặt trước để thay đổi rộng rãi giao diện của chủ đề.';
$string['presetfiles'] = 'Các tập tin cài sẵn chủ đề bổ sung';
$string['presetfiles_desc'] = 'Các tập tin cài sẵn có thể được sử dụng để thay đổi đáng kể diện mạo của một chủ đề.';
$string['privacy:colourmode:auto'] = 'Ưu tiên hiện tại là tuân theo chế độ màu của thiết bị hoặc trình duyệt.';
$string['privacy:colourmode:dark'] = 'Ưu tiên hiện tại là dành cho chế độ màu tối.';
$string['privacy:colourmode:light'] = 'Ưu tiên hiện tại là dành cho chế độ màu sáng.';
$string['privacy:drawerblockclosed'] = 'Tuỳ chọn hiện tại cho ngăn kéo khối đã bị đóng.';
$string['privacy:drawerblockopen'] = 'Tuỳ chọn hiện tại cho ngăn kéo khối đang mở.';
$string['privacy:drawerindexclosed'] = 'Tuỳ chọn hiện tại cho ngăn chỉ mục đã bị đóng.';
$string['privacy:drawerindexopen'] = 'Tuỳ chọn hiện tại cho ngăn chỉ mục đang mở.';
$string['privacy:metadata'] = 'Chủ đề Boost không lưu trữ bất kỳ dữ liệu cá nhân nào về bất kỳ người dùng nào.';
$string['privacy:metadata:preference:colourmode'] = 'Sở thích của người dùng đối với chế độ màu sáng hoặc tối.';
$string['privacy:metadata:preference:draweropenblock'] = 'Sở thích của người dùng là ẩn hoặc hiển thị ngăn kéo có các khối.';
$string['privacy:metadata:preference:draweropenindex'] = 'Tuỳ chọn của người dùng là ẩn hoặc hiển thị ngăn có chỉ mục khoá học.';
$string['privacy:metadata:preference:draweropennav'] = 'Tuỳ chọn ẩn hoặc hiển thị điều hướng menu ngăn kéo của người dùng.';
$string['rawscss'] = 'SCSS thô';
$string['rawscss_desc'] = 'Sử dụng trường này để cung cấp mã SCSS hoặc CSS sẽ được chèn vào cuối biểu định kiểu.';
$string['rawscsspre'] = 'SCSS ban đầu thô';
$string['rawscsspre_desc'] = 'Trong trường này, bạn có thể cung cấp mã SCSS khởi tạo, mã này sẽ được đưa vào trước mọi thứ khác. Hầu hết bạn sẽ sử dụng cài đặt này để xác định các biến.';
$string['region-side-pre'] = 'Đúng';
$string['showfooter'] = 'Hiển thị chân trang';
$string['unaddableblocks'] = 'Khối không cần thiết';
$string['unaddableblocks_desc'] = 'Các khối được chỉ định là không cần thiết khi sử dụng chủ đề này và sẽ không được liệt kê trong menu \'Thêm khối\'.';
