<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

// Controller quản lý cấu hình tiền đặt cọc và các phương thức thanh toán
class PaymentSettingAdminController extends Controller
{
    // Hiển thị trang cấu hình thông số đặt cọc và danh sách phương thức thanh toán
    public function index()
    {
        return view('admin.payment-settings.index', [
            'depositAmount' => (int) SystemSetting::get('deposit_amount', 50000000),
            'reservationHoldDays' => (int) SystemSetting::get('reservation_hold_days', 3),
            'paymentNotice' => SystemSetting::get(
                'payment_notice',
                'Khoản tiền đặt cọc sẽ được khấu trừ 100% vào tổng giá trị hợp đồng khi ký kết mua xe.'
            ),
            'paymentMethods' => SystemSetting::paymentMethods(),
        ]);
    }

    // Cập nhật cấu hình tiền cọc, thời gian giữ xe và danh sách phương thức thanh toán
    public function update(Request $request)
    {
        // Kiểm tra dữ liệu cấu hình và tệp ảnh QR tải lên
        $validated = $request->validate([
            'deposit_amount' => ['required', 'integer', 'min:1000000', 'max:10000000000'],
            'reservation_hold_days' => ['required', 'integer', 'min:1', 'max:30'],
            'payment_notice' => ['required', 'string', 'max:1000'],
            'payment_methods' => ['required', 'array', 'min:1', 'max:10'],
            'payment_methods.*.code' => ['required', 'string', 'max:40', 'regex:/^[A-Za-z0-9_]+$/', 'distinct:ignore_case'],
            'payment_methods.*.name' => ['required', 'string', 'max:100'],
            'payment_methods.*.description' => ['nullable', 'string', 'max:200'],
            'payment_methods.*.type' => ['required', Rule::in(['gateway', 'wallet', 'bank_transfer', 'cash'])],
            'payment_methods.*.enabled' => ['nullable', 'boolean'],
            'payment_methods.*.bank_name' => ['nullable', 'string', 'max:100'],
            'payment_methods.*.account_number' => ['nullable', 'string', 'max:100'],
            'payment_methods.*.account_holder' => ['nullable', 'string', 'max:150'],
            'payment_methods.*.qr_path' => ['nullable', 'string', 'max:500'],
            'payment_methods.*.office_name' => ['nullable', 'string', 'max:150'],
            'payment_methods.*.office_address' => ['nullable', 'string', 'max:500'],
            'payment_methods.*.office_phone' => ['nullable', 'string', 'max:30'],
            'payment_methods.*.office_hours' => ['nullable', 'string', 'max:150'],
            'payment_methods.*.cash_instructions' => ['nullable', 'string', 'max:1000'],
            'payment_methods.*.cash_offices' => ['nullable', 'array', 'max:2'],
            'payment_methods.*.cash_offices.*.code' => ['required_with:payment_methods.*.cash_offices', 'string', 'max:30'],
            'payment_methods.*.cash_offices.*.city' => ['required_with:payment_methods.*.cash_offices', 'string', 'max:100'],
            'payment_methods.*.cash_offices.*.enabled' => ['nullable', 'boolean'],
            'payment_methods.*.cash_offices.*.name' => ['nullable', 'string', 'max:150'],
            'payment_methods.*.cash_offices.*.address' => ['nullable', 'string', 'max:500'],
            'payment_methods.*.cash_offices.*.phone' => ['nullable', 'string', 'max:30'],
            'payment_methods.*.cash_offices.*.hours' => ['nullable', 'string', 'max:150'],
            'payment_methods.*.cash_offices.*.instructions' => ['nullable', 'string', 'max:1000'],
            'method_qr' => ['nullable', 'array'],
            'method_qr.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'payment_methods.required' => 'Cần có ít nhất một phương thức thanh toán.',
            'payment_methods.*.code.regex' => 'Mã phương thức chỉ được dùng chữ, số và dấu gạch dưới.',
            'method_qr.*.max' => 'Mỗi ảnh QR không được vượt quá 5 MB.',
        ]);

        // Lưu giá trị cấu hình cũ để phục vụ ghi nhật ký thay đổi
        $oldValues = [
            'deposit_amount' => SystemSetting::get('deposit_amount', 50000000),
            'reservation_hold_days' => SystemSetting::get('reservation_hold_days', 3),
            'payment_notice' => SystemSetting::get('payment_notice', ''),
            'payment_methods' => SystemSetting::paymentMethods(),
        ];

        // Chuẩn hóa danh sách phương thức thanh toán, ảnh QR và danh sách văn phòng thu tiền mặt
        $methods = [];
        foreach ($validated['payment_methods'] as $index => $method) {
            $qrPath = $method['qr_path'] ?? '';
            if ($request->hasFile("method_qr.{$index}")) {
                $file = $request->file("method_qr.{$index}");
                $directory = public_path('uploads/payment-qr');
                if (!is_dir($directory)) {
                    mkdir($directory, 0755, true);
                }

                $filename = 'payment-' . Str::uuid() . '.' . $file->extension();
                $file->move($directory, $filename);
                $qrPath = 'uploads/payment-qr/' . $filename;
            }

            $cashOffices = [];
            foreach (($method['cash_offices'] ?? []) as $office) {
                $cashOffices[] = [
                    'code' => strtoupper(trim($office['code'])),
                    'city' => trim($office['city']),
                    'enabled' => (bool) ($office['enabled'] ?? false),
                    'name' => trim($office['name'] ?? ''),
                    'address' => trim($office['address'] ?? ''),
                    'phone' => trim($office['phone'] ?? ''),
                    'hours' => trim($office['hours'] ?? ''),
                    'instructions' => trim($office['instructions'] ?? ''),
                ];
            }

            $methods[] = [
                'code' => strtoupper(trim($method['code'])),
                'name' => trim($method['name']),
                'description' => trim($method['description'] ?? ''),
                'type' => $method['type'],
                'enabled' => (bool) ($method['enabled'] ?? false),
                'bank_name' => trim($method['bank_name'] ?? ''),
                'account_number' => trim($method['account_number'] ?? ''),
                'account_holder' => trim($method['account_holder'] ?? ''),
                'qr_path' => $qrPath,
                'office_name' => trim($method['office_name'] ?? ''),
                'office_address' => trim($method['office_address'] ?? ''),
                'office_phone' => trim($method['office_phone'] ?? ''),
                'office_hours' => trim($method['office_hours'] ?? ''),
                'cash_instructions' => trim($method['cash_instructions'] ?? ''),
                'cash_offices' => $cashOffices,
            ];
        }

        // Đảm bảo có ít nhất một phương thức được bật (và văn phòng tiền mặt nếu chọn thu tiền mặt)
        if (!collect($methods)->contains('enabled', true)) {
            return back()->withInput()->withErrors([
                'payment_methods' => 'Phải bật ít nhất một phương thức thanh toán.',
            ]);
        }

        foreach ($methods as $method) {
            if ($method['enabled'] && $method['type'] === 'cash'
                && !collect($method['cash_offices'])->contains('enabled', true)) {
                return back()->withInput()->withErrors([
                    'payment_methods' => 'Phương thức tiền mặt phải bật ít nhất một văn phòng.',
                ]);
            }
        }

        SystemSetting::set('deposit_amount', (string) $validated['deposit_amount'], 'payment', 'Số tiền cọc giữ xe mặc định');
        SystemSetting::set('reservation_hold_days', (string) $validated['reservation_hold_days'], 'payment', 'Số ngày giữ xe sau khi đặt cọc');
        SystemSetting::set('payment_notice', $validated['payment_notice'], 'payment', 'Thông báo chính sách đặt cọc');
        SystemSetting::set('payment_methods', json_encode($methods, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'payment', 'Danh sách phương thức thanh toán');
        SystemSetting::set('payment_methods_version', '3', 'payment', 'Phiên bản cấu hình phương thức thanh toán');

        AuditLog::log('UPDATE_PAYMENT_SETTINGS', 'SYSTEM_SETTING', 0, $oldValues, [
            'deposit_amount' => $validated['deposit_amount'],
            'reservation_hold_days' => $validated['reservation_hold_days'],
            'payment_notice' => $validated['payment_notice'],
            'payment_methods' => $methods,
        ]);

        return back()->with('success', 'Đã cập nhật cấu hình tiền cọc và phương thức thanh toán.');
    }
}
