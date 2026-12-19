<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Trình điều khiển phiên làm việc (Session) mặc định
    |--------------------------------------------------------------------------
    |
    | Tùy chọn này xác định driver session mặc định được dùng cho các yêu cầu
    | gửi đến. Laravel hỗ trợ nhiều phương thức lưu trữ dữ liệu session, trong
    | đó lưu bằng database là lựa chọn mặc định phù hợp.
    |
    | Hỗ trợ: "file", "cookie", "database", "memcached",
    |         "redis", "dynamodb", "array"
    |
    */

    'driver' => env('SESSION_DRIVER', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Thời gian tồn tại của phiên làm việc
    |--------------------------------------------------------------------------
    |
    | Tại đây bạn có thể chỉ định số phút mà session được phép duy trì khi
    | không có hoạt động trước khi hết hạn. Nếu muốn session hết hạn ngay khi
    | đóng trình duyệt, hãy cấu hình tùy chọn expire_on_close bên dưới.
    |
    */

    'lifetime' => (int) env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    /*
    |--------------------------------------------------------------------------
    | Mã hóa dữ liệu phiên làm việc
    |--------------------------------------------------------------------------
    |
    | Tùy chọn này cho phép bạn dễ dàng yêu cầu mã hóa toàn bộ dữ liệu session
    | trước khi lưu trữ. Quá trình mã hóa được Laravel thực hiện tự động và
    | bạn vẫn sử dụng session như bình thường.
    |
    */

    'encrypt' => env('SESSION_ENCRYPT', false),

    /*
    |--------------------------------------------------------------------------
    | Vị trí lưu tệp phiên làm việc
    |--------------------------------------------------------------------------
    |
    | Khi sử dụng driver session "file", các tệp session sẽ được lưu trên đĩa.
    | Thư mục lưu trữ mặc định được cấu hình tại đây; tuy nhiên bạn có thể
    | thay đổi sang vị trí lưu trữ khác nếu muốn.
    |
    */

    'files' => storage_path('framework/sessions'),

    /*
    |--------------------------------------------------------------------------
    | Kết nối cơ sở dữ liệu cho phiên làm việc
    |--------------------------------------------------------------------------
    |
    | Khi sử dụng driver session "database" hoặc "redis", bạn có thể chỉ định
    | tên kết nối dùng để quản lý các session. Giá trị này cần tương ứng với
    | một kết nối trong cấu hình cơ sở dữ liệu.
    |
    */

    'connection' => env('SESSION_CONNECTION'),

    /*
    |--------------------------------------------------------------------------
    | Bảng cơ sở dữ liệu lưu phiên làm việc
    |--------------------------------------------------------------------------
    |
    | Khi dùng driver session "database", bạn có thể chỉ định tên bảng dùng
    | để lưu session. Giá trị mặc định đã được thiết lập sẵn, tuy nhiên bạn
    | có thể đổi sang tên bảng khác nếu cần.
    |
    */

    'table' => env('SESSION_TABLE', 'sessions'),

    /*
    |--------------------------------------------------------------------------
    | Kho Cache lưu phiên làm việc
    |--------------------------------------------------------------------------
    |
    | Khi sử dụng các backend session dựa trên cache của framework, bạn có thể
    | chọn kho cache dùng để lưu dữ liệu session giữa các request. Giá trị
    | này phải khớp với một kho cache đã được định nghĩa.
    |
    | Áp dụng cho: "dynamodb", "memcached", "redis"
    |
    */

    'store' => env('SESSION_STORE'),

    /*
    |--------------------------------------------------------------------------
    | Tỷ lệ dọn dẹp phiên làm việc hết hạn
    |--------------------------------------------------------------------------
    |
    | Một số driver session cần dọn dẹp thủ công nơi lưu trữ để xóa bỏ các
    | session cũ. Đây là xác suất việc dọn dẹp diễn ra trên mỗi request.
    | Mặc định tỷ lệ là 2 trên 100.
    |
    */

    'lottery' => [2, 100],

    /*
    |--------------------------------------------------------------------------
    | Tên Cookie của phiên làm việc
    |--------------------------------------------------------------------------
    |
    | Tại đây bạn có thể đổi tên cookie session do framework tạo ra. Thông
    | thường bạn không cần thay đổi giá trị này vì việc đổi tên không mang
    | lại cải thiện đáng kể về bảo mật.
    |
    */

    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug((string) env('APP_NAME', 'laravel')).'-session'
    ),

    /*
    |--------------------------------------------------------------------------
    | Đường dẫn Cookie của phiên làm việc
    |--------------------------------------------------------------------------
    |
    | Đường dẫn cookie session xác định phạm vi đường dẫn mà cookie có hiệu
    | lực. Thông thường là đường dẫn gốc của ứng dụng, nhưng bạn có thể thay
    | đổi khi cần thiết.
    |
    */

    'path' => env('SESSION_PATH', '/'),

    /*
    |--------------------------------------------------------------------------
    | Tên miền Cookie của phiên làm việc
    |--------------------------------------------------------------------------
    |
    | Giá trị này xác định tên miền và tên miền phụ mà cookie session có hiệu
    | lực. Mặc định cookie chỉ khả dụng cho tên miền gốc không bao gồm tên
    | miền phụ. Thông thường không nên thay đổi tùy chọn này.
    |
    */

    'domain' => env('SESSION_DOMAIN'),

    /*
    |--------------------------------------------------------------------------
    | Cookie chỉ truyền qua HTTPS
    |--------------------------------------------------------------------------
    |
    | Khi bật true, cookie session chỉ được gửi về máy chủ nếu trình duyệt
    | đang kết nối qua HTTPS. Điều này giúp ngăn cookie bị gửi đi khi đường
    | truyền không an toàn.
    |
    */

    'secure' => env('SESSION_SECURE_COOKIE'),

    /*
    |--------------------------------------------------------------------------
    | Cookie chỉ truy cập qua HTTP (HttpOnly)
    |--------------------------------------------------------------------------
    |
    | Khi bật true, JavaScript sẽ không thể đọc được giá trị cookie và cookie
    | chỉ có thể được truy cập thông qua giao thức HTTP. Thông thường bạn
    | không nên tắt tùy chọn này.
    |
    */

    'http_only' => env('SESSION_HTTP_ONLY', true),

    /*
    |--------------------------------------------------------------------------
    | Chính sách Same-Site cho Cookie
    |--------------------------------------------------------------------------
    |
    | Tùy chọn này xác định cách cookie hoạt động khi có request liên trang
    | (cross-site), giúp giảm thiểu tấn công CSRF. Mặc định đặt là "lax" để
    | cho phép các request liên trang an toàn.
    |
    | Tham khảo: https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Set-Cookie#samesitesamesite-value
    |
    | Hỗ trợ: "lax", "strict", "none", null
    |
    */

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    /*
    |--------------------------------------------------------------------------
    | Cookie phân vùng (Partitioned Cookies)
    |--------------------------------------------------------------------------
    |
    | Khi bật true, cookie sẽ gắn với trang cấp cao nhất trong ngữ cảnh
    | cross-site. Trình duyệt chỉ chấp nhận partitioned cookie khi có cờ
    | "secure" và thuộc tính Same-Site được đặt là "none".
    |
    */

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

];
