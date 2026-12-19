<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\AuditLog;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Consultation;
use App\Models\Customer;
use App\Models\Delivery;
use App\Models\Employee;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Promotion;
use App\Models\Reservation;
use App\Models\Showroom;
use App\Models\TestDriveBooking;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BusinessDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@autolux.vn')->first();
        $sales = Employee::first();
        $customer = Customer::first();
        $showroom = Showroom::first();
        $vehicle = Vehicle::first();

        // 1. Promotions
        $promotions = [
            [
                'title' => 'Đặc Quyền Khai Xuân 2026 – Tặng Gói Bảo Hiểm Thân Vỏ 2 Năm',
                'code' => 'AUTOLUX2026',
                'slug' => 'dac-quyen-khai-xuan-2026',
                'description' => 'Áp dụng cho mọi hợp đồng đặt cọc xe từ 5 tỷ đồng trong tháng khai trương.',
                'discount_type' => 'FIXED',
                'discount_value' => 150000000, // 150M VND
                'min_order_amount' => 5000000000,
                'max_discount_amount' => 150000000,
                'start_date' => now()->subDays(10),
                'end_date' => now()->addDays(60),
                'usage_limit' => 50,
                'usage_count' => 8,
                'is_active' => true,
                'banner_image' => 'uploads/vehicles/porsche-911-gts-2.jpg',
            ],
            [
                'title' => 'Ưu Đãi Độc Quyền VIP Member – Giảm 2% Giá Trị Hợp Đồng',
                'code' => 'VIPLUXURY',
                'slug' => 'uu-dai-doc-quyen-vip-member',
                'description' => 'Dành riêng cho khách hàng VIP Diamond sở hữu xe sang thứ hai tại AutoLux.',
                'discount_type' => 'PERCENTAGE',
                'discount_value' => 2.0,
                'min_order_amount' => 8000000000,
                'max_discount_amount' => 300000000,
                'start_date' => now()->subDays(5),
                'end_date' => now()->addDays(90),
                'usage_limit' => 20,
                'usage_count' => 3,
                'is_active' => true,
                'banner_image' => 'uploads/vehicles/maybach-s680-1.jpg',
            ],
        ];

        foreach ($promotions as $promo) {
            Promotion::firstOrCreate(['code' => $promo['code']], $promo);
        }

        // 2. Articles
        $articles = [
            [
                'title' => 'Đánh giá Porsche 911 GTS 2026: Kỷ nguyên mới của động cơ T-Hybrid điện khí hoá',
                'slug' => 'danh-gia-porsche-911-gts-2026-t-hybrid',
                'category' => 'REVIEW',
                'thumbnail' => 'uploads/articles/article-porsche-911-gts.jpg',
                'summary' => 'Porsche 911 thế hệ 992.2 đưa hiệu năng thể thao lên tầm cao mới với hệ dẫn động lai điện T-Hybrid sản sinh 541 mã lực.',
                'content' => 'Porsche vừa chính thức trình làng phiên bản 911 Carrera GTS mới với công nghệ T-Hybrid đột phá, giúp chiếc xe tăng tốc từ 0 lên 100 km/h chỉ trong vỏn vẹn 3.0 giây. Hệ thống tăng áp khí xả tích hợp mô-tơ điện triệt tiêu hoàn toàn hiện tượng turbo lag, đem lại phản ứng chân ga tức thì và âm thanh Boxer mê hoặc đặc trưng.',
                'author_id' => $admin?->id,
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'view_count' => 1250,
            ],
            [
                'title' => 'AutoLux chính thức khai trương Siêu Showroom Flagship tại Landmark 81',
                'slug' => 'autolux-khai-truong-sieu-showroom-landmark-81',
                'category' => 'NEWS',
                'thumbnail' => 'uploads/articles/article-showroom-flagship.jpg',
                'summary' => 'Không gian trưng bày siêu xe và xe sang rộng hơn 2.500m2 tiêu chuẩn châu Âu lần đầu tiên xuất hiện tại trung tâm TP.HCM.',
                'content' => 'Với tổng diện tích mặt sàn hơn 2.500m2, AutoLux Landmark 81 mang đến trải nghiệm mua sắm siêu xe đẳng cấp 6 sao với phòng VIP Lounge cá nhân hóa, xưởng dịch vụ kỹ thuật tiêu chuẩn cao và đội ngũ chuyên gia tư vấn hàng đầu.',
                'author_id' => $admin?->id,
                'is_published' => true,
                'published_at' => now()->subDays(7),
                'view_count' => 3420,
            ],
            [
                'title' => 'Quy trình giao xe hoàng gia tại AutoLux: Tỉ mỉ từ lễ bàn giao đến hoa chúc mừng',
                'slug' => 'quy-trinh-giao-xe-hoang-gia-tai-autolux',
                'category' => 'GUIDE',
                'thumbnail' => 'uploads/articles/article-delivery-center.jpg',
                'summary' => 'Mỗi khoảnh khắc nhận xe tại AutoLux là một kỷ niệm đáng nhớ với champagne thượng hạng, hoa tươi và nghi thức trang trọng.',
                'content' => 'Quy trình kiểm tra 168 điểm kỹ thuật PDI được thực hiện bởi đội ngũ kỹ sư lành nghề, đảm bảo chiếc xe xuất hiện trong tình trạng hoàn mỹ nhất trước khi lăn bánh về tay chủ nhân.',
                'author_id' => $admin?->id,
                'is_published' => true,
                'published_at' => now()->subDays(12),
                'view_count' => 890,
            ],
        ];

        foreach ($articles as $art) {
            Article::firstOrCreate(['slug' => $art['slug']], $art);
        }

        // 3. CRM Leads & Activities
        if ($sales && $showroom) {
            $lead = Lead::firstOrCreate(
                ['lead_code' => 'LEAD-2026-001'],
                [
                    'user_id' => $customer?->user_id,
                    'full_name' => 'Đỗ Gia Huy',
                    'phone' => '0988776655',
                    'email' => 'customer@autolux.vn',
                    'source' => 'WEBSITE',
                    'status' => 'QUALIFIED',
                    'priority' => 'HIGH',
                    'estimated_budget' => 12000000000,
                    'preferred_variant_id' => $vehicle?->car_variant_id,
                    'showroom_id' => $showroom->id,
                    'assigned_employee_id' => $sales->id,
                    'notes' => 'Khách hàng có nhu cầu nhận xe trước Tết, yêu cầu màu Carmine Red hoặc Night Black.',
                ]
            );

            LeadActivity::firstOrCreate(
                ['lead_id' => $lead->id, 'summary' => 'Gọi điện tư vấn chi tiết dòng Porsche 911 Carrera GTS'],
                [
                    'employee_id' => $sales->id,
                    'activity_type' => 'CALL',
                    'details' => 'Đã tư vấn bảng tính lăn bánh, thời gian giao xe dự kiến và các gói cá nhân hóa nội thất.',
                    'interaction_date' => now()->subDays(2),
                    'next_follow_up' => now()->addDays(1),
                ]
            );

            // 4. Test Drive Booking
            TestDriveBooking::firstOrCreate(
                ['booking_code' => 'TDR-2026-001'],
                [
                    'user_id' => $customer?->user_id,
                    'vehicle_id' => $vehicle->id,
                    'showroom_id' => $showroom->id,
                    'customer_name' => 'Đỗ Gia Huy',
                    'phone' => '0988776655',
                    'email' => 'customer@autolux.vn',
                    'driver_license_number' => 'B2-7901829102',
                    'preferred_date' => now()->addDays(2)->toDateString(),
                    'time_slot' => '09:30 - 11:00',
                    'status' => 'CONFIRMED',
                    'assigned_employee_id' => $sales->id,
                    'notes' => 'Yêu cầu chạy thử tuyến đường đại lộ Mai Chí Thọ và cầu Ba Son.',
                ]
            );

            // 5. Consultation Request
            Consultation::firstOrCreate(
                ['consultation_code' => 'REQ-2026-001'],
                [
                    'user_id' => $customer?->user_id,
                    'vehicle_id' => $vehicle->id,
                    'showroom_id' => $showroom->id,
                    'full_name' => 'Đỗ Gia Huy',
                    'phone' => '0988776655',
                    'email' => 'customer@autolux.vn',
                    'preferred_contact' => 'PHONE',
                    'status' => 'CONTACTED',
                    'customer_notes' => 'Cần tư vấn chính sách trả góp ngân hàng đối tác và hỗ trợ đăng ký biển số đẹp.',
                    'assigned_employee_id' => $sales->id,
                    'staff_notes' => 'Đã gửi bảng dự toán tài chính qua Zalo và email.',
                ]
            );

            // 6. Reservation / Deposit
            $reservation = Reservation::firstOrCreate(
                ['reservation_code' => 'RES-2026-001'],
                [
                    'customer_id' => $customer->id,
                    'vehicle_id' => $vehicle->id,
                    'showroom_id' => $showroom->id,
                    'deposit_amount' => 50000000, // 50M VND
                    'status' => 'PAID',
                    'payment_method' => 'VNPAY',
                    'payment_status' => 'PAID',
                    'expires_at' => now()->addDays(7),
                    'consultant_id' => $sales->id,
                    'notes' => 'Đã đặt cọc giữ xe trong 7 ngày để hoàn thiện thủ tục ngân hàng.',
                ]
            );

            // 7. Order
            $order = Order::firstOrCreate(
                ['order_code' => 'ORD-2026-001'],
                [
                    'customer_id' => $customer->id,
                    'vehicle_id' => $vehicle->id,
                    'showroom_id' => $showroom->id,
                    'consultant_id' => $sales->id,
                    'reservation_id' => $reservation->id,
                    'vehicle_price' => $vehicle->selling_price,
                    'discount_amount' => 150000000,
                    'registration_fee' => $vehicle->selling_price * 0.1, // 10%
                    'insurance_fee' => 85000000,
                    'service_fee' => 15000000,
                    'vat_amount' => $vehicle->selling_price * 0.1,
                    'total_amount' => $vehicle->selling_price + 85000000 + 15000000 - 150000000,
                    'paid_amount' => 50000000,
                    'status' => 'CONFIRMED',
                    'payment_status' => 'PARTIAL',
                    'delivery_status' => 'PENDING',
                    'notes' => 'Hợp đồng mua bán siêu xe Porsche 911 Carrera GTS. Bàn giao dự kiến ngày 20/10.',
                ]
            );

            // 8. Payment
            Payment::firstOrCreate(
                ['payment_code' => 'PAY-2026-001'],
                [
                    'order_id' => $order->id,
                    'reservation_id' => $reservation->id,
                    'customer_id' => $customer->id,
                    'amount' => 50000000,
                    'payment_method' => 'VNPAY',
                    'transaction_reference' => 'VNP_20261009123847',
                    'status' => 'SUCCESS',
                    'paid_at' => now()->subDay(),
                    'notes' => 'Thanh toán tiền đặt cọc giữ xe qua cổng VNPAY.',
                ]
            );

            // 9. Invoice
            Invoice::firstOrCreate(
                ['invoice_number' => 'INV-2026-0001'],
                [
                    'order_id' => $order->id,
                    'customer_id' => $customer->id,
                    'subtotal' => $order->vehicle_price,
                    'tax_rate' => 10.0,
                    'tax_amount' => $order->vehicle_price * 0.1,
                    'total_amount' => $order->total_amount,
                    'issue_date' => now()->toDateString(),
                    'due_date' => now()->addDays(15)->toDateString(),
                    'status' => 'ISSUED',
                    'notes' => 'Hóa đơn giá trị gia tăng xe nguyên chiếc nhập khẩu chính hãng.',
                ]
            );

            // 10. Phiên chat hỗ trợ trực tuyến mẫu
            $chatSession = ChatSession::firstOrCreate(
                ['session_token' => 'sess_' . md5('customer@autolux.vn')],
                [
                    'user_id' => $customer->user_id,
                    'customer_name' => 'Đỗ Gia Huy',
                    'customer_email' => 'customer@autolux.vn',
                    'customer_phone' => '0988776655',
                    'assigned_employee_id' => $sales->id,
                    'status' => 'AI_ACTIVE',
                    'topic' => 'Tư vấn thông số và lịch lái thử Porsche 911 GTS',
                    'last_message_at' => now(),
                ]
            );

            ChatMessage::firstOrCreate(
                ['chat_session_id' => $chatSession->id, 'message' => 'Xin chào AutoLux! Tôi muốn tìm hiểu về dòng xe Porsche 911 Carrera GTS 2026 hiện có sẵn tại showroom không?'],
                [
                    'sender_type' => 'CUSTOMER',
                    'sender_id' => $customer->user_id,
                    'is_read' => true,
                ]
            );

            ChatMessage::firstOrCreate(
                ['chat_session_id' => $chatSession->id, 'message' => 'Dạ AutoLux xin chào anh Đỗ Gia Huy! Mẫu Porsche 911 Carrera GTS 2026 động cơ T-Hybrid màu Carmine Red hiện đang có sẵn tại Flagship Landmark 81. Em đã kết nối anh với Chuyên viên tư vấn Lê Thanh Thảo để hỗ trợ trải nghiệm thực tế ngay hôm nay ạ!'],
                [
                    'sender_type' => 'AI',
                    'sender_id' => null,
                    'is_read' => true,
                ]
            );

            // 11. Audit Log
            AuditLog::create([
                'user_id' => $admin?->id,
                'action' => 'SYSTEM_INIT',
                'module' => 'SYSTEM',
                'record_id' => 1,
                'new_values' => ['message' => 'Khởi tạo hệ thống AutoLux Showroom Management & Sales System hoàn tất.'],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'AutoLux Console Seeder',
            ]);
        }
    }
}
