<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'description',
    ];

    /**
     * Get a setting by key with optional default value.
     */
    public static function get(string $key, $default = null)
    {
        return Cache::remember("setting_{$key}", 3600, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }

    /**
     * Set a setting value and invalidate cache.
     */
    public static function set(string $key, $value, string $group = 'general', ?string $description = null): self
    {
        $setting = static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group,
                'description' => $description,
            ]
        );

        Cache::forget("setting_{$key}");
        Cache::forget("settings_group_{$group}");

        return $setting;
    }

    /**
     * Get all settings in a specific group.
     */
    public static function getGroup(string $group): array
    {
        return Cache::remember("settings_group_{$group}", 3600, function () use ($group) {
            return static::where('group', $group)->pluck('value', 'key')->toArray();
        });
    }

    /**
     * Default payment methods used before an administrator saves a custom list.
     */
    public static function defaultPaymentMethods(): array
    {
        return [
            [
                'code' => 'VNPAY',
                'name' => 'VNPAY QR',
                'description' => 'Thẻ ATM và quét QR',
                'type' => 'gateway',
                'enabled' => true,
                'bank_name' => '',
                'account_number' => '',
                'account_holder' => '',
                'qr_path' => '',
            ],
            [
                'code' => 'MOMO',
                'name' => 'Ví MoMo',
                'description' => 'Ví điện tử MoMo',
                'type' => 'wallet',
                'enabled' => true,
                'bank_name' => 'MoMo',
                'account_number' => '',
                'account_holder' => 'AUTOLUX MOTORS',
                'qr_path' => '',
            ],
            [
                'code' => 'BANK_TRANSFER',
                'name' => 'Chuyển khoản',
                'description' => 'Tài khoản công ty',
                'type' => 'bank_transfer',
                'enabled' => true,
                'bank_name' => 'Techcombank',
                'account_number' => '190388998899',
                'account_holder' => 'CONG TY CP TAP DOAN AUTOLUX',
                'qr_path' => '',
            ],
            [
                'code' => 'CASH',
                'name' => 'Tiền mặt tại văn phòng',
                'description' => 'Đến văn phòng AutoLux để thanh toán cọc',
                'type' => 'cash',
                'enabled' => true,
                'bank_name' => '',
                'account_number' => '',
                'account_holder' => '',
                'qr_path' => '',
                'cash_offices' => static::defaultCashOffices(),
            ],
        ];
    }

    public static function defaultCashOffices(): array
    {
        return [
            [
                'code' => 'HCM',
                'city' => 'TP. Hồ Chí Minh',
                'enabled' => true,
                'name' => 'AutoLux Central Landmark Flagship',
                'address' => 'Tầng trệt Landmark 81, 720A Điện Biên Phủ, Bình Thạnh, TP. Hồ Chí Minh',
                'phone' => '028 3822 8899',
                'hours' => '08:00 - 20:00, Thứ Hai - Chủ Nhật',
                'instructions' => 'Vui lòng mang theo CCCD và mã đặt cọc khi đến văn phòng.',
            ],
            [
                'code' => 'DANANG',
                'city' => 'Đà Nẵng',
                'enabled' => true,
                'name' => 'AutoLux Han River Riverside',
                'address' => 'Số 88 Đường Bạch Đằng, Phường Hải Châu 1, Quận Hải Châu, Đà Nẵng',
                'phone' => '0236 388 9900',
                'hours' => '08:00 - 19:00, Thứ Hai - Chủ Nhật',
                'instructions' => 'Vui lòng mang theo CCCD và mã đặt cọc khi đến văn phòng.',
            ],
        ];
    }

    /**
     * Return normalized payment methods stored as JSON in system_settings.
     */
    public static function paymentMethods(bool $enabledOnly = false): array
    {
        $decoded = json_decode((string) static::get('payment_methods', ''), true);
        $methods = is_array($decoded) && $decoded !== [] ? $decoded : static::defaultPaymentMethods();

        // Existing installations receive the new cash option once. After the
        // administrator saves version 2 they can remove it without it returning.
        if ((int) static::get('payment_methods_version', 1) < 2
            && !collect($methods)->contains(fn ($method) => is_array($method) && ($method['type'] ?? '') === 'cash')) {
            $cash = collect(static::defaultPaymentMethods())->firstWhere('type', 'cash');
            if ($cash) {
                $methods[] = $cash;
            }
        }

        $methods = array_values(array_map(function (array $method): array {
            $normalized = array_merge([
                'code' => '',
                'name' => '',
                'description' => '',
                'type' => 'bank_transfer',
                'enabled' => false,
                'bank_name' => '',
                'account_number' => '',
                'account_holder' => '',
                'qr_path' => '',
                'office_name' => '',
                'office_address' => '',
                'office_phone' => '',
                'office_hours' => '',
                'cash_instructions' => '',
                'cash_offices' => [],
            ], $method, [
                'code' => strtoupper((string) ($method['code'] ?? '')),
                'enabled' => filter_var($method['enabled'] ?? false, FILTER_VALIDATE_BOOL),
            ]);

            if ($normalized['type'] === 'cash') {
                $offices = is_array($normalized['cash_offices']) && $normalized['cash_offices'] !== []
                    ? $normalized['cash_offices']
                    : static::defaultCashOffices();

                // Upgrade the former single-office configuration to TP.HCM.
                if (!empty($method['office_name']) || !empty($method['office_address'])) {
                    $offices[0] = array_merge($offices[0] ?? [], [
                        'code' => 'HCM',
                        'city' => 'TP. Hồ Chí Minh',
                        'enabled' => true,
                        'name' => $method['office_name'] ?? '',
                        'address' => $method['office_address'] ?? '',
                        'phone' => $method['office_phone'] ?? '',
                        'hours' => $method['office_hours'] ?? '',
                        'instructions' => $method['cash_instructions'] ?? '',
                    ]);
                }

                $normalized['cash_offices'] = array_values(array_map(function (array $office): array {
                    return array_merge([
                        'code' => '', 'city' => '', 'enabled' => false, 'name' => '',
                        'address' => '', 'phone' => '', 'hours' => '', 'instructions' => '',
                    ], $office, [
                        'code' => strtoupper((string) ($office['code'] ?? '')),
                        'enabled' => filter_var($office['enabled'] ?? false, FILTER_VALIDATE_BOOL),
                    ]);
                }, array_filter($offices, 'is_array')));
            }

            return $normalized;
        }, array_filter($methods, 'is_array')));

        return $enabledOnly
            ? array_values(array_filter($methods, fn (array $method) => $method['enabled'] && $method['code'] !== ''))
            : $methods;
    }

    public static function enabledPaymentCodes(): array
    {
        return array_column(static::paymentMethods(true), 'code');
    }
}
