<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Tên kết nối hàng đợi (Queue) mặc định
    |--------------------------------------------------------------------------
    |
    | Hệ thống hàng đợi của Laravel hỗ trợ nhiều backend thông qua một API
    | thống nhất, cho phép sử dụng cú pháp giống nhau cho từng loại backend.
    | Kết nối hàng đợi mặc định được thiết lập bên dưới.
    |
    */

    'default' => env('QUEUE_CONNECTION', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Cấu hình các kết nối hàng đợi
    |--------------------------------------------------------------------------
    |
    | Tại đây bạn có thể cấu hình tùy chọn kết nối cho từng backend hàng đợi
    | mà ứng dụng sử dụng. Cấu hình mẫu đã được cung cấp cho mọi backend được
    | Laravel hỗ trợ và bạn có thể tự thêm mới.
    |
    | Các driver: "sync", "database", "beanstalkd", "sqs", "redis",
    |             "deferred", "background", "failover", "null"
    |
    */

    'connections' => [

        'sync' => [
            'driver' => 'sync',
        ],

        'database' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => env('DB_QUEUE', 'default'),
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 90),
            'after_commit' => false,
        ],

        'beanstalkd' => [
            'driver' => 'beanstalkd',
            'host' => env('BEANSTALKD_QUEUE_HOST', 'localhost'),
            'queue' => env('BEANSTALKD_QUEUE', 'default'),
            'retry_after' => (int) env('BEANSTALKD_QUEUE_RETRY_AFTER', 90),
            'block_for' => 0,
            'after_commit' => false,
        ],

        'sqs' => [
            'driver' => 'sqs',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'prefix' => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            'queue' => env('SQS_QUEUE', 'default'),
            'suffix' => env('SQS_SUFFIX'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'after_commit' => false,
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_QUEUE_CONNECTION', 'default'),
            'queue' => env('REDIS_QUEUE', 'default'),
            'retry_after' => (int) env('REDIS_QUEUE_RETRY_AFTER', 90),
            'block_for' => null,
            'after_commit' => false,
        ],

        'deferred' => [
            'driver' => 'deferred',
        ],

        'background' => [
            'driver' => 'background',
        ],

        'failover' => [
            'driver' => 'failover',
            'connections' => [
                'database',
                'deferred',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Xử lý hàng loạt tác vụ (Job Batching)
    |--------------------------------------------------------------------------
    |
    | Các tùy chọn sau cấu hình cơ sở dữ liệu và bảng lưu trữ thông tin các
    | lô tác vụ (job batches). Bạn có thể thay đổi sang bất kỳ kết nối và
    | bảng nào đã được định nghĩa trong ứng dụng.
    |
    */

    'batching' => [
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'job_batches',
    ],

    /*
    |--------------------------------------------------------------------------
    | Lưu trữ tác vụ hàng đợi bị lỗi
    |--------------------------------------------------------------------------
    |
    | Các tùy chọn này cấu hình cách ghi nhận các tác vụ hàng đợi thất bại để
    | bạn kiểm soát nơi lưu trữ. Laravel hỗ trợ lưu tác vụ lỗi vào tệp đơn
    | giản hoặc vào cơ sở dữ liệu.
    |
    | Các driver được hỗ trợ: "database-uuids", "dynamodb", "file", "null"
    |
    */

    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'failed_jobs',
    ],

];
