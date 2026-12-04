<?php
// Thêm phông Be Vietnam Pro vào bộ phông PDF của Moodle (TCPDF) để chứng nhận in tên đúng phông của khoá.
//
//   C:\wamp64\bin\php\php8.3.28\php.exe 09_CongNghe/moodle/build/install_pdf_fonts.php
//
// Moodle chỉ dùng thư mục phông riêng ($CFG->dataroot/fonts) khi trong đó có đủ phông chuẩn, nên script chép phông chuẩn
// của TCPDF sang trước, rồi chuyển các file .ttf trong 06_TaiNguyenChung/ThuongHieu/Font/BeVietnamPro sang định dạng TCPDF.
// Tên phông dùng trong chứng nhận: bevietnampro (thường), bevietnamprob (đậm), bevietnamproextrab (rất đậm),
// bevietnampromedium, bevietnamprosemib.

define('CLI_SCRIPT', true);
require((getenv('MOODLE_DIR') ?: 'C:/wamp64/www/moodle') . '/config.php');

$custom = rtrim($CFG->dataroot, '/\\') . '/fonts/';
$standard = $CFG->dirroot . '/lib/tcpdf/fonts/';
if (!is_dir($custom)) {
    mkdir($custom, $CFG->directorypermissions, true);
}
$copied = 0;
foreach (scandir($standard) as $file) {
    if (is_file($standard . $file) && !file_exists($custom . $file)) {
        copy($standard . $file, $custom . $file);
        $copied++;
    }
}
mtrace("Đã chép {$copied} file phông chuẩn vào {$custom}");

require_once($CFG->libdir . '/pdflib.php');
if (rtrim(str_replace('\\', '/', K_PATH_FONTS), '/') !== rtrim(str_replace('\\', '/', $custom), '/')) {
    cli_error('Moodle chưa dùng thư mục phông riêng: ' . K_PATH_FONTS);
}

$src = realpath(__DIR__ . '/../../../06_TaiNguyenChung/ThuongHieu/Font/BeVietnamPro') . '/';
$map = ['Regular' => 'bevietnampro', 'Bold' => 'bevietnamprob', 'ExtraBold' => 'bevietnamproextrab',
    'Medium' => 'bevietnampromedium', 'SemiBold' => 'bevietnamprosemib'];
$tmp = make_request_directory();
foreach ($map as $style => $name) {
    $ttf = $src . "BeVietnamPro-{$style}.ttf";
    if (!file_exists($ttf)) {
        mtrace("  thiếu {$ttf}");
        continue;
    }
    copy($ttf, "{$tmp}/{$name}.ttf");
    $result = TCPDF_FONTS::addTTFfont("{$tmp}/{$name}.ttf", 'TrueTypeUnicode', '', 32, $custom);
    mtrace("  {$style} -> " . ($result ?: 'LỖI'));
}
mtrace('Xong. Chọn phông "BeVietnamPro" trong phần tử chữ của chứng nhận (customcert).');
