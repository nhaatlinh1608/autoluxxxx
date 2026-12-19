<?php

use Illuminate\Support\Str;

return [

    /*
    |--------------------------------------------------------------------------
    | Kho lưu trữ Cache mặc định
    |--------------------------------------------------------------------------
    |
    | Tùy chọn này điều khiển kho lưu trữ cache mặc định được framework sử dụng.
    | Kết nối này sẽ được dùng nếu không có kho nào khác được chỉ định rõ ràng
    | khi thực hiện thao tác cache trong ứng dụng.
    |
    */

    'default' => env('CACHE_STORE', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Danh sách các kho lưu trữ Cache
    |--------------------------------------------------------------------------
    |
    | Tại đây bạn có thể định nghĩa tất cả các kho cache ("stores") cho ứng dụng
    | cùng với driver tương ứng. Bạn có thể tạo nhiều kho dùng chung một driver
    | để phân nhóm các loại dữ liệu lưu trong cache.
    |
    | Các driver được hỗ trợ: "array", "database", "file", "memcached",
    |                         "redis", "dynamodb", "octane",
    |                         "failover", "null"
    |
    */

    'stores' => [

        'array' => [
            'driver' => 'array',
            'serialize' => false,
        ],

        'database' => [
            'driver' => 'database',
            'connection' => env('DB_CACHE_CONNECTION'),
            'table' => env('DB_CACHE_TABLE', 'cache'),
            'lock_connection' => env('DB_CACHE_LOCK_CONNECTION'),
            'lock_table' => env('DB_CACHE_LOCK_TABLE'),
        ],

        'file' => [
            'driver' => 'file',
            'path' => storage_path('framework/cache/data'),
            'lock_path' => storage_path('framework/cache/data'),
        ],

        'memcached' => [
            'driver' => 'memcached',
            'persistent_id' => env('MEMCACHED_PERSISTENT_ID'),
            'sasl' => [
                env('MEMCACHED_USERNAME'),
                env('MEMCACHED_PASSWORD'),
            ],
            'options' => [
                // Ví dụ tùy chọn thời gian chờ kết nối Memcached:
                // Memcached::OPT_CONNECT_TIMEOUT => 2000,
            ],
            'servers' => [
                [
                    'host' => env('MEMCACHED_HOST', '127.0.0.1'),
                    'port' => env('MEMCACHED_PORT', 11211),
                    'weight' => 100,
                ],
            ],
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_CACHE_CONNECTION', 'cache'),
            'lock_connection' => env('REDIS_CACHE_LOCK_CONNECTION', 'default'),
        ],

        'dynamodb' => [
            'driver' => 'dynamodb',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'table' => env('DYNAMODB_CACHE_TABLE', 'cache'),
            'endpoint' => env('DYNAMODB_ENDPOINT'),
        ],

        'octane' => [
            'driver' => 'octane',
        ],

        'failover' => [
            'driver' => 'failover',
            'stores' => [
                'database',
                'array',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Tiền tố khóa Cache (Prefix)
    |--------------------------------------------------------------------------
    |
    | Khi sử dụng các kho cache như APC, database, memcached, Redis và DynamoDB,
    | có thể có ứng dụng khác dùng chung bộ nhớ cache. Vì vậy bạn nên thêm
    | tiền tố cho mọi khóa cache để tránh xung đột.
    |
    */

    'prefix' => env('CACHE_PREFIX', Str::slug((string) env('APP_NAME', 'laravel')).'-cache-'),

];
