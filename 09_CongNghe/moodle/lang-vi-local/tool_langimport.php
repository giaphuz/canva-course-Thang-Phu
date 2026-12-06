<?php
// Tiếng Việt bổ sung cho Moodle (khoá Canva). Chép vào <moodledata>/lang/vi_local/ bằng deploy.py.
defined('MOODLE_INTERNAL') || die();

// ---- Dịch máy bổ sung (chưa có trong gói tiếng Việt gốc); chỉnh tay ở phía trên, phần này sẽ được sinh lại ----
$string['downloadnotavailable'] = 'Không thể kết nối với máy chủ tải xuống. Không thể cài đặt hoặc cập nhật gói ngôn ngữ tự động. Vui lòng tải xuống (các) tệp ZIP thích hợp từ <a href="{$a->src}">{$a->src}</a> và giải nén chúng theo cách thủ công vào thư mục dữ liệu của bạn <code>{$a->dest}</code>';
$string['installfailed'] = 'Cài đặt gói ngôn ngữ không thành công!';
$string['installfinished'] = 'Quá trình cài đặt gói ngôn ngữ đã hoàn tất.';
$string['installpending'] = 'Các gói ngôn ngữ sau sẽ sớm được cài đặt: {$a}.';
$string['installscheduled'] = 'Gói ngôn ngữ được lên lịch để cài đặt.';
$string['langimportdisabled'] = 'Tính năng nhập ngôn ngữ đã bị tắt. Bạn phải cập nhật gói ngôn ngữ của mình theo cách thủ công ở cấp hệ thống tệp. Đừng quên xoá bộ đệm chuỗi sau khi bạn làm như vậy.';
$string['langpackinstalledevent'] = 'Đã cài đặt gói ngôn ngữ';
$string['langpacknotremoved'] = 'Đã xảy ra lỗi; gói ngôn ngữ \'{$a}\' chưa được gỡ cài đặt hoàn toàn. Vui lòng kiểm tra quyền của tập tin.';
$string['langpackremovedevent'] = 'Đã gỡ cài đặt gói ngôn ngữ';
$string['langpackupdated'] = 'Gói ngôn ngữ \'{$a}\' đã được cập nhật thành công';
$string['langpackupdatedevent'] = 'Đã cập nhật gói ngôn ngữ';
$string['langpackuptodate'] = 'Gói ngôn ngữ \'{$a}\' được cập nhật';
$string['langunsupported'] = '<p>Máy chủ của bạn dường như không hỗ trợ đầy đủ các ngôn ngữ sau:</p><ul>{$a->missinglocales}</ul><p>Thay vào đó, ngôn ngữ chung ({$a->globallocale}) sẽ được sử dụng để định dạng một số chuỗi nhất định như ngày hoặc số.</p>';
$string['missingcfglangotherroot'] = 'Thiếu giá trị cấu hình $CFG->langotherroot';
$string['missinglangparent'] = 'Thiếu ngôn ngữ gốc <em>{$a->parent}</em> của <em>{$a->lang}</em>.';
$string['noenglishuninstall'] = 'Không thể gỡ cài đặt gói ngôn ngữ tiếng Anh.';
$string['noenglishuninstalltitle'] = 'Không thể gỡ cài đặt';
$string['nolangupdateneeded'] = 'Tất cả các gói ngôn ngữ của bạn đều được cập nhật, không cần cập nhật';
$string['privacy:metadata'] = 'Plugin gói ngôn ngữ không lưu trữ bất kỳ dữ liệu cá nhân nào.';
$string['purgestringcaches'] = 'Xoá bộ đệm chuỗi';
$string['search'] = 'Tìm kiếm gói ngôn ngữ có sẵn';
$string['selectlangs'] = 'Chọn ngôn ngữ để gỡ cài đặt';
$string['updatelangsnote'] = 'Việc cập nhật tất cả các gói ngôn ngữ đã cài đặt bằng cách nhấp vào nút có thể mất nhiều thời gian và dẫn đến hết thời gian chờ. Thay vào đó, bạn nên sử dụng tác vụ đã lên lịch \'{$a->taskname}\' (chạy theo mặc định hàng ngày).';
