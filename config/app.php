<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Tên ứng dụng
    |--------------------------------------------------------------------------
    |
    | Giá trị này là tên ứng dụng của bạn, được framework sử dụng khi cần
    | hiển thị tên ứng dụng trong thông báo hoặc các thành phần giao diện khác.
    |
    */

    'name' => env('APP_NAME', 'Laravel'),

    /*
    |--------------------------------------------------------------------------
    | Môi trường ứng dụng
    |--------------------------------------------------------------------------
    |
    | Giá trị này xác định "môi trường" mà ứng dụng đang chạy. Điều này giúp
    | quyết định cách cấu hình các dịch vụ mà ứng dụng sử dụng. Thiết lập
    | giá trị này trong tệp ".env" của bạn.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Chế độ gỡ lỗi (Debug)
    |--------------------------------------------------------------------------
    |
    | Khi ứng dụng ở chế độ debug, thông báo lỗi chi tiết kèm stack trace sẽ
    | được hiển thị cho mọi lỗi phát sinh. Nếu tắt, một trang báo lỗi chung
    | đơn giản sẽ được hiển thị.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Đường dẫn gốc của ứng dụng (URL)
    |--------------------------------------------------------------------------
    |
    | URL này được console sử dụng để tạo các đường dẫn chính xác khi dùng
    | công cụ dòng lệnh Artisan. Bạn nên đặt giá trị này trỏ về thư mục gốc
    | của ứng dụng để sử dụng trong các lệnh Artisan.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Múi giờ ứng dụng
    |--------------------------------------------------------------------------
    |
    | Tại đây bạn có thể chỉ định múi giờ mặc định cho ứng dụng, được sử dụng
    | bởi các hàm ngày giờ của PHP. Múi giờ mặc định là "UTC" vì phù hợp với
    | hầu hết các trường hợp sử dụng.
    |
    */

    'timezone' => 'UTC',

    /*
    |--------------------------------------------------------------------------
    | Cấu hình ngôn ngữ ứng dụng
    |--------------------------------------------------------------------------
    |
    | Ngôn ngữ (locale) mặc định sẽ được sử dụng bởi các phương thức dịch và
    | bản địa hóa của Laravel. Bạn có thể thiết lập tùy chọn này thành bất kỳ
    | mã ngôn ngữ nào mà ứng dụng có cung cấp chuỗi dịch.
    |
    */

    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    /*
    |--------------------------------------------------------------------------
    | Khóa mã hóa ứng dụng
    |--------------------------------------------------------------------------
    |
    | Khóa này được dịch vụ mã hóa của Laravel sử dụng và nên được đặt thành
    | một chuỗi ngẫu nhiên dài 32 ký tự để đảm bảo mọi giá trị mã hóa đều
    | an toàn. Hãy thiết lập khóa này trước khi triển khai ứng dụng.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Trình điều khiển chế độ bảo trì
    |--------------------------------------------------------------------------
    |
    | Các tùy chọn này xác định driver dùng để kiểm tra và quản lý trạng thái
    | "chế độ bảo trì" của Laravel. Driver "cache" cho phép đồng bộ trạng thái
    | bảo trì trên nhiều máy chủ khác nhau.
    |
    | Các driver được hỗ trợ: "file", "cache"
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
