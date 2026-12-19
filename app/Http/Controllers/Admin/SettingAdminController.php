<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

// Controller quản lý cấu hình nội dung trang chủ, thông báo và chân trang
class SettingAdminController extends Controller
{
    // Hiển thị trang cài đặt chung của hệ thống
    public function index()
    {
        $settings = SystemSetting::all()->pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    // Lưu các cấu hình giao diện, thông báo, thương hiệu và ảnh banner
    public function update(Request $request)
    {
        // Kiểm tra tính hợp lệ của dữ liệu cấu hình và ảnh banner
        $validated = $request->validate([
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'hero_badge' => ['sometimes', 'string', 'max:100'],
            'hero_title_line_1' => ['sometimes', 'string', 'max:100'],
            'hero_title_line_2' => ['sometimes', 'string', 'max:100'],
            'hero_description' => ['sometimes', 'string', 'max:1000'],
            'top_notice_enabled' => ['sometimes', 'boolean'],
            'top_notice_badge' => ['sometimes', 'string', 'max:50'],
            'top_notice_text' => ['sometimes', 'string', 'max:500'],
            'top_notice_link_text' => ['sometimes', 'string', 'max:100'],
            'top_notice_link_url' => ['nullable', 'string', 'max:2048', 'regex:~^(https?://|/(?!/))~i'],
            'brand_name' => ['sometimes', 'string', 'max:100'],
            'brand_slogan' => ['sometimes', 'string', 'max:150'],
            'company_description' => ['sometimes', 'string', 'max:1500'],
            'social_facebook' => ['nullable', 'url:http,https', 'max:2048'],
            'social_youtube' => ['nullable', 'url:http,https', 'max:2048'],
            'social_instagram' => ['nullable', 'url:http,https', 'max:2048'],
            'social_tiktok' => ['nullable', 'url:http,https', 'max:2048'],
            'vip_newsletter_title' => ['sometimes', 'string', 'max:150'],
            'vip_newsletter_desc' => ['sometimes', 'string', 'max:1000'],
            'vip_security_badge' => ['sometimes', 'string', 'max:200'],
            'footer_copyright' => ['sometimes', 'string', 'max:300'],
            'terms_of_service_text' => ['sometimes', 'string', 'max:100'],
            'privacy_policy_text' => ['sometimes', 'string', 'max:100'],
            'delivery_process_text' => ['sometimes', 'string', 'max:100'],
        ], [
            'hero_image.image' => 'Ảnh banner không đúng định dạng ảnh.',
            'hero_image.mimes' => 'Ảnh banner chỉ chấp nhận JPG, PNG hoặc WebP.',
            'hero_image.max' => 'Dung lượng ảnh banner không được vượt quá 5 MB.',
            'top_notice_link_url.regex' => 'Liên kết thông báo phải bắt đầu bằng /, http:// hoặc https://.',
        ]);

        // Phân nhóm các khóa cấu hình trang chủ và chân trang
        $contentKeys = [
            'hero_badge',
            'hero_title_line_1',
            'hero_title_line_2',
            'hero_description',
            'top_notice_enabled',
            'top_notice_badge',
            'top_notice_text',
            'top_notice_link_text',
            'top_notice_link_url',
        ];

        $footerKeys = [
            'brand_name',
            'brand_slogan',
            'company_description',
            'social_facebook',
            'social_youtube',
            'social_instagram',
            'social_tiktok',
            'vip_newsletter_title',
            'vip_newsletter_desc',
            'vip_security_badge',
            'footer_copyright',
            'terms_of_service_text',
            'privacy_policy_text',
            'delivery_process_text',
        ];

        $allowedKeys = array_merge($contentKeys, $footerKeys, ['hero_image']);

        $oldValues = SystemSetting::whereIn('key', $allowedKeys)->pluck('value', 'key')->toArray();
        $newValues = [];

        // Cập nhật từng cấu hình văn bản và trạng thái bật/tắt thông báo
        foreach (array_merge($contentKeys, $footerKeys) as $key) {
            if (array_key_exists($key, $validated)) {
                $val = $key === 'top_notice_enabled'
                    ? (string) ((int) $request->boolean($key))
                    : $validated[$key];
                $group = in_array($key, $contentKeys, true) ? 'homepage' : 'footer';
                SystemSetting::set($key, $val, $group);
                $newValues[$key] = $val;
            }
        }

        // Xử lý tải lên ảnh banner mới và xóa ảnh banner cũ trên ổ đĩa nếu có
        if ($request->hasFile('hero_image')) {
            $file = $request->file('hero_image');
            $uploadDirectory = public_path('uploads/banners');

            if (!is_dir($uploadDirectory)) {
                mkdir($uploadDirectory, 0755, true);
            }

            $oldImage = $oldValues['hero_image'] ?? null;
            $filename = 'hero-' . Str::uuid() . '.' . $file->extension();
            $file->move($uploadDirectory, $filename);
            $imagePath = 'uploads/banners/' . $filename;

            SystemSetting::set('hero_image', $imagePath, 'homepage');
            $newValues['hero_image'] = $imagePath;

            if ($oldImage && str_starts_with($oldImage, 'uploads/banners/')) {
                $oldImagePath = public_path($oldImage);
                if (is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
        }

        AuditLog::log('UPDATE_SYSTEM_SETTINGS', 'SYSTEM_SETTING', 0, $oldValues, $newValues);

        return back()->with('success', 'Đã lưu banner, thông báo, thương hiệu và thông tin chân trang thành công!');
    }
}
