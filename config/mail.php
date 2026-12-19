<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Trình gửi email mặc định
    |--------------------------------------------------------------------------
    |
    | Tùy chọn này điều khiển trình gửi email mặc định dùng để gửi mọi thư
    | trừ khi một mailer khác được chỉ định rõ khi gửi. Tất cả các mailer
    | bổ sung được cấu hình trong mảng "mailers" kèm các ví dụ minh họa.
    |
    */

    'default' => env('MAIL_MAILER', 'log'),

    /*
    |--------------------------------------------------------------------------
    | Cấu hình các trình gửi email (Mailers)
    |--------------------------------------------------------------------------
    |
    | Tại đây bạn có thể cấu hình toàn bộ các trình gửi email mà ứng dụng sử
    | dụng cùng thiết lập chi tiết. Nhiều cấu hình mẫu đã được thiết lập sẵn
    | và bạn có thể tự thêm cấu hình riêng theo nhu cầu.
    |
    | Laravel hỗ trợ nhiều driver vận chuyển email ("transport") khác nhau,
    | bạn có thể chọn driver phù hợp cho từng mailer bên dưới.
    |
    | Hỗ trợ: "smtp", "sendmail", "mailgun", "ses", "ses-v2",
    |         "postmark", "resend", "log", "array",
    |         "failover", "roundrobin"
    |
    */

    'mailers' => [

        'smtp' => [
            'transport' => 'smtp',
            'scheme' => env('MAIL_SCHEME'),
            'url' => env('MAIL_URL'),
            'host' => env('MAIL_HOST', '127.0.0.1'),
            'port' => env('MAIL_PORT', 2525),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'timeout' => null,
            'local_domain' => env('MAIL_EHLO_DOMAIN', parse_url((string) env('APP_URL', 'http://localhost'), PHP_URL_HOST)),
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'postmark' => [
            'transport' => 'postmark',
            // Ví dụ tùy chọn cấu hình thêm cho Postmark:
            // 'message_stream_id' => env('POSTMARK_MESSAGE_STREAM_ID'),
            // 'client' => [
            //     'timeout' => 5,
            // ],
        ],

        'resend' => [
            'transport' => 'resend',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => env('MAIL_SENDMAIL_PATH', '/usr/sbin/sendmail -bs -i'),
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],

        'failover' => [
            'transport' => 'failover',
            'mailers' => [
                'smtp',
                'log',
            ],
            'retry_after' => 60,
        ],

        'roundrobin' => [
            'transport' => 'roundrobin',
            'mailers' => [
                'ses',
                'postmark',
            ],
            'retry_after' => 60,
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Địa chỉ người gửi mặc định toàn hệ thống
    |--------------------------------------------------------------------------
    |
    | Bạn có thể muốn mọi email gửi từ ứng dụng đều sử dụng cùng một địa chỉ
    | người gửi. Tại đây bạn có thể chỉ định tên và địa chỉ email mặc định
    | áp dụng chung cho toàn bộ email gửi đi.
    |
    */

    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Laravel')),
    ],

];
