<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Đĩa lưu trữ tệp mặc định
    |--------------------------------------------------------------------------
    |
    | Tại đây bạn có thể chỉ định đĩa lưu trữ tệp mặc định được framework sử dụng.
    | Đĩa "local" cũng như nhiều đĩa lưu trữ đám mây khác đều sẵn sàng phục vụ
    | việc lưu trữ tệp cho ứng dụng.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Cấu hình các đĩa lưu trữ tệp
    |--------------------------------------------------------------------------
    |
    | Dưới đây bạn có thể cấu hình nhiều đĩa lưu trữ tùy nhu cầu, thậm chí nhiều
    | đĩa dùng chung một driver. Cấu hình mẫu cho hầu hết các driver lưu trữ
    | được hỗ trợ đã được thiết lập sẵn để tham khảo.
    |
    | Các driver được hỗ trợ: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        // Đĩa lưu trữ hình ảnh xe tải lên công khai tại public/uploads
        'vehicle_uploads' => [
            'driver' => 'local',
            'root' => public_path('uploads'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/uploads',
            'visibility' => 'public',
            'throw' => true,
            'report' => true,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Liên kết tượng trưng (Symbolic Links)
    |--------------------------------------------------------------------------
    |
    | Tại đây bạn có thể cấu hình các liên kết tượng trưng sẽ được tạo khi chạy
    | lệnh Artisan `storage:link`. Key của mảng là vị trí liên kết và value là
    | thư mục đích trỏ tới.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
