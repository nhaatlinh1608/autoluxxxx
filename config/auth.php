<?php

use App\Models\User;

return [

    /*
    |--------------------------------------------------------------------------
    | Cấu hình xác thực mặc định
    |--------------------------------------------------------------------------
    |
    | Tùy chọn này xác định "guard" xác thực mặc định và "broker" đặt lại
    | mật khẩu cho ứng dụng. Bạn có thể thay đổi các giá trị này khi cần,
    | nhưng mặc định đã phù hợp cho hầu hết ứng dụng.
    |
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Các Guard xác thực
    |--------------------------------------------------------------------------
    |
    | Tiếp theo, bạn có thể định nghĩa mọi guard xác thực cho ứng dụng.
    | Cấu hình mặc định sử dụng lưu trữ session kết hợp với Eloquent user
    | provider.
    |
    | Mọi guard xác thực đều có một user provider quy định cách truy xuất
    | người dùng từ cơ sở dữ liệu hoặc hệ thống lưu trữ khác. Thông thường
    | Eloquent được sử dụng.
    |
    | Hỗ trợ: "session"
    |
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Trình cung cấp dữ liệu người dùng (User Providers)
    |--------------------------------------------------------------------------
    |
    | Mọi guard xác thực đều có một user provider quy định cách lấy dữ liệu
    | người dùng từ cơ sở dữ liệu hoặc hệ thống lưu trữ khác. Thông thường
    | Eloquent được sử dụng.
    |
    | Nếu có nhiều bảng hoặc model người dùng, bạn có thể cấu hình nhiều
    | provider đại diện cho từng model / bảng, sau đó gán vào các guard
    | xác thực bổ sung đã định nghĩa.
    |
    | Hỗ trợ: "database", "eloquent"
    |
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],

        // Ví dụ cấu hình user provider dùng database driver:
        // 'users' => [
        //     'driver' => 'database',
        //     'table' => 'users',
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Đặt lại mật khẩu
    |--------------------------------------------------------------------------
    |
    | Các tùy chọn này quy định hành vi của tính năng đặt lại mật khẩu trong
    | Laravel, bao gồm bảng lưu token và user provider dùng để truy xuất
    | thông tin người dùng.
    |
    | Thời gian hết hạn (expire) tính bằng phút cho mỗi token đặt lại. Tính
    | năng bảo mật này giữ token tồn tại ngắn hạn để giảm rủi ro bị đoán.
    |
    | Thiết lập throttle là số giây người dùng phải chờ trước khi tạo thêm
    | token đặt lại mật khẩu, giúp ngăn việc tạo quá nhiều token liên tục.
    |
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Thời gian hết hạn xác nhận mật khẩu
    |--------------------------------------------------------------------------
    |
    | Tại đây bạn có thể thiết lập số giây trước khi cửa sổ xác nhận mật khẩu
    | hết hạn và người dùng được yêu cầu nhập lại mật khẩu qua màn hình xác
    | nhận. Mặc định thời gian chờ là 3 giờ.
    |
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
