# Đưa Moodle trên máy này ra https://lms.ncthang.id.vn bằng Cloudflare Tunnel (cố định, thay cho link trycloudflare).
# Chạy từng khối trong PowerShell. Bước 1 và 5 cần bạn thao tác (đăng nhập Cloudflare, mở PowerShell quyền Admin).
# Không có bí mật nào trong file này; chứng chỉ tunnel nằm ở %USERPROFILE%\.cloudflared (đừng đưa vào git).

$cf  = "C:\Users\THANG\Downloads\Canva\tools\cloudflared\cloudflared.exe"
$host_name = "lms.ncthang.id.vn"

# 1) Đăng nhập Cloudflare: mở trình duyệt, chọn tên miền ncthang.id.vn rồi bấm Authorize.
& $cf tunnel login

# 2) Tạo tunnel và trỏ tên miền về tunnel (Cloudflare tự tạo bản ghi CNAME).
& $cf tunnel create edtech-lms
& $cf tunnel route dns edtech-lms $host_name

# 3) Cấu hình: mọi truy cập vào lms.ncthang.id.vn đi vào Apache cục bộ.
$id = (& $cf tunnel list -o json | ConvertFrom-Json | Where-Object name -eq "edtech-lms").id
$cfg = @"
tunnel: $id
credentials-file: $env:USERPROFILE\.cloudflared\$id.json
ingress:
  - hostname: $host_name
    service: http://localhost:80
  - service: http_status:404
"@
[IO.File]::WriteAllText("$env:USERPROFILE\.cloudflared\config.yml", $cfg, (New-Object Text.UTF8Encoding($false)))

# 4) Moodle: thêm khối này vào C:\wamp64\www\moodle\config.php (trước dòng require_once setup.php),
#    ngay cạnh khối trycloudflare hiện có:
#
#    if (isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] === 'lms.ncthang.id.vn') {
#        $CFG->wwwroot = 'https://lms.ncthang.id.vn';
#        $CFG->sslproxy = true;
#    }
#
#    Lưu ý: Apache đang nhận Host = lms.ncthang.id.vn nên cần vhost hoặc alias cùng DocumentRoot
#    C:/wamp64/www/moodle/public (quyền "Require all granted" vì tunnel đi qua localhost).

# 5) Chạy tunnel thành dịch vụ Windows để PC khởi động là có web (PowerShell Admin).
#    & $cf service install
#    Start-Service Cloudflared

# Chạy thử không cần dịch vụ:
#    & $cf tunnel run edtech-lms
