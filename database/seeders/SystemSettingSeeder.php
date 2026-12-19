<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemSetting;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Deposit and payment configuration
            [
                'key' => 'deposit_amount',
                'value' => '50000000',
                'group' => 'payment',
                'description' => 'Số tiền cọc giữ xe mặc định',
            ],
            [
                'key' => 'reservation_hold_days',
                'value' => '3',
                'group' => 'payment',
                'description' => 'Số ngày giữ xe sau khi đặt cọc',
            ],
            [
                'key' => 'payment_notice',
                'value' => 'Khoản tiền đặt cọc sẽ được khấu trừ 100% vào tổng giá trị hợp đồng khi ký kết mua xe.',
                'group' => 'payment',
                'description' => 'Thông báo chính sách đặt cọc',
            ],
            [
                'key' => 'payment_methods',
                'value' => json_encode(SystemSetting::defaultPaymentMethods(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'group' => 'payment',
                'description' => 'Danh sách phương thức thanh toán',
            ],
            [
                'key' => 'payment_methods_version',
                'value' => '3',
                'group' => 'payment',
                'description' => 'Phiên bản cấu hình phương thức thanh toán',
            ],

            // Homepage hero banner
            [
                'key' => 'hero_image',
                'value' => 'uploads/banners/hero-autolux.jpg',
                'group' => 'homepage',
                'description' => 'Ảnh nền banner chính trên trang chủ',
            ],
            [
                'key' => 'hero_badge',
                'value' => 'AUTOLUX PRESTIGE MOTORS 2026',
                'group' => 'homepage',
                'description' => 'Nhãn nhỏ phía trên tiêu đề banner',
            ],
            [
                'key' => 'hero_title_line_1',
                'value' => 'KHOẢNH KHẮC',
                'group' => 'homepage',
                'description' => 'Dòng đầu tiêu đề banner',
            ],
            [
                'key' => 'hero_title_line_2',
                'value' => 'ĐỈNH CAO DANH VỌNG',
                'group' => 'homepage',
                'description' => 'Dòng nhấn màu vàng của tiêu đề banner',
            ],
            [
                'key' => 'hero_description',
                'value' => 'Khám phá bộ sưu tập siêu xe và xe sang độc bản chuẩn bị sẵn sàng giao ngay. Trải nghiệm dịch vụ lái thử riêng tư tại nhà, bảo hành chính hãng toàn cầu cùng chính sách ưu đãi tài chính hàng đầu.',
                'group' => 'homepage',
                'description' => 'Nội dung mô tả bên dưới tiêu đề banner',
            ],

            // Top announcement bar
            [
                'key' => 'top_notice_enabled',
                'value' => '1',
                'group' => 'homepage',
                'description' => 'Bật hoặc tắt thanh thông báo phía trên cùng',
            ],
            [
                'key' => 'top_notice_badge',
                'value' => 'HOT EVENT',
                'group' => 'homepage',
                'description' => 'Nhãn nổi bật trên thanh thông báo',
            ],
            [
                'key' => 'top_notice_text',
                'value' => 'Khai xuân 2026: Ưu đãi độc quyền tặng 100% lệ phí trước bạ hoặc gói bảo hiểm thân vỏ 2 năm cho đơn hàng đặt cọc online.',
                'group' => 'homepage',
                'description' => 'Nội dung thanh thông báo',
            ],
            [
                'key' => 'top_notice_link_text',
                'value' => 'Khám Phá Ngay →',
                'group' => 'homepage',
                'description' => 'Tên liên kết trên thanh thông báo',
            ],
            [
                'key' => 'top_notice_link_url',
                'value' => '/vehicles',
                'group' => 'homepage',
                'description' => 'Đường dẫn trên thanh thông báo',
            ],

            // Brand & Footer Introduction
            [
                'key' => 'brand_name',
                'value' => 'AUTOLUX',
                'group' => 'footer',
                'description' => 'Tên thương hiệu hiển thị trên Footer & Header',
            ],
            [
                'key' => 'brand_slogan',
                'value' => 'Prestige Motors',
                'group' => 'footer',
                'description' => 'Khẩu hiệu thương hiệu',
            ],
            [
                'key' => 'company_description',
                'value' => 'AutoLux là hệ thống phân phối siêu xe, xe thể thao và xe sang cao cấp hàng đầu Việt Nam. Cam kết 100% xe nhập khẩu chính hãng, bảo hành toàn cầu và dịch vụ đẳng cấp hoàng gia.',
                'group' => 'footer',
                'description' => 'Đoạn giới thiệu doanh nghiệp hiển thị tại chân trang',
            ],

            // Social Networks
            [
                'key' => 'social_facebook',
                'value' => 'https://facebook.com/autolux.motors.vn',
                'group' => 'footer',
                'description' => 'Đường dẫn Facebook AutoLux',
            ],
            [
                'key' => 'social_youtube',
                'value' => 'https://youtube.com/@autoluxmotors',
                'group' => 'footer',
                'description' => 'Đường dẫn YouTube AutoLux',
            ],
            [
                'key' => 'social_instagram',
                'value' => 'https://instagram.com/autolux.official',
                'group' => 'footer',
                'description' => 'Đường dẫn Instagram AutoLux',
            ],
            [
                'key' => 'social_tiktok',
                'value' => 'https://tiktok.com/@autolux.vn',
                'group' => 'footer',
                'description' => 'Đường dẫn TikTok AutoLux',
            ],

            // VIP Membership Newsletter
            [
                'key' => 'vip_newsletter_title',
                'value' => 'Đặc Quyền Hội Viên VIP',
                'group' => 'footer',
                'description' => 'Tiêu đề khối đăng ký bản tin VIP',
            ],
            [
                'key' => 'vip_newsletter_desc',
                'value' => 'Đăng ký email để nhận thư mời các sự kiện ra mắt siêu xe độc quyền và ưu đãi sớm nhất.',
                'group' => 'footer',
                'description' => 'Mô tả khối đăng ký bản tin VIP',
            ],
            [
                'key' => 'vip_security_badge',
                'value' => 'Bảo mật thông tin chuẩn ISO/IEC 27001',
                'group' => 'footer',
                'description' => 'Dòng cam kết bảo mật thông tin khách hàng',
            ],

            // Copyright & Policy Links
            [
                'key' => 'footer_copyright',
                'value' => '© 2026 AutoLux Motors Corporation. All Rights Reserved. Đồ án Cơ sở 2.',
                'group' => 'footer',
                'description' => 'Dòng thông báo bản quyền chân trang',
            ],
            [
                'key' => 'terms_of_service_text',
                'value' => 'Điều Khoản Dịch Vụ',
                'group' => 'footer',
                'description' => 'Tiêu đề liên kết Điều Khoản Dịch Vụ',
            ],
            [
                'key' => 'privacy_policy_text',
                'value' => 'Chính Sách Bảo Mật',
                'group' => 'footer',
                'description' => 'Tiêu đề liên kết Chính Sách Bảo Mật',
            ],
            [
                'key' => 'delivery_process_text',
                'value' => 'Quy Trình Giao Xe',
                'group' => 'footer',
                'description' => 'Tiêu đề liên kết Quy Trình Giao Xe',
            ],
        ];

        foreach ($settings as $item) {
            SystemSetting::updateOrCreate(
                ['key' => $item['key']],
                $item
            );
        }
    }
}
