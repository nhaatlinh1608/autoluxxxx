<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cấu hình dịch vụ bên thứ ba
    |--------------------------------------------------------------------------
    |
    | Tệp này dùng để lưu trữ thông tin xác thực cho các dịch vụ bên thứ ba
    | như Mailgun, Postmark, AWS, Google OAuth và các dịch vụ khác. Đây là nơi
    | tập trung mặc định giúp các gói mở rộng dễ dàng tìm thấy khóa dịch vụ.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // Đăng nhập Google OAuth
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', '/auth/google/callback'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
