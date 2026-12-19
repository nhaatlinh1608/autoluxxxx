<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller quản lý hộp thoại chat hỗ trợ trực tuyến cho khách hàng.
 * Vận hành bằng logic khớp từ khóa PHP thuần (không sử dụng API bên ngoài)
 * kết hợp cơ chế chuyển tiếp trực tiếp tới nhân viên tư vấn trong trang quản trị.
 */
class ChatController extends Controller
{
    /**
     * Khởi tạo mới hoặc khôi phục phiên trò chuyện hiện tại cùng lịch sử tin nhắn qua JSON.
     */
    public function getSession(Request $request)
    {
        // Ưu tiên lấy mã phiên từ request hoặc Laravel Session
        $sessionToken = $request->input('session_token') ?: session()->get('chat_token');

        if (!$sessionToken) {
            $sessionToken = 'chat_' . bin2hex(random_bytes(16));
            session()->put('chat_token', $sessionToken);
        }

        $user = Auth::user();

        // Lưu ý: giữ nguyên hằng số trạng thái 'AI_ACTIVE' khớp cấu trúc ENUM của bảng chat_sessions
        $chatSession = ChatSession::with(['messages.sender'])->firstOrCreate(
            ['session_token' => $sessionToken],
            [
                'user_id' => $user?->id,
                'customer_name' => $user?->full_name ?: 'Khách hàng',
                'customer_email' => $user?->email,
                'customer_phone' => $user?->phone,
                'status' => 'AI_ACTIVE',
                'last_message_at' => now(),
            ]
        );

        // Tự động gửi lời chào mở đầu từ hệ thống hỗ trợ trực tuyến khi bắt đầu phiên mới
        if ($chatSession->messages->isEmpty()) {
            ChatMessage::create([
                'chat_session_id' => $chatSession->id,
                'sender_type' => 'AI',
                'message' => 'Hỗ trợ trực tuyến AutoLux xin chào! Bạn cần tìm hiểu dòng xe hay đặt lịch xem xe nào ạ?',
            ]);
            $chatSession->load('messages');
        }

        return response()->json([
            'session_token' => $sessionToken,
            'status' => $chatSession->status,
            'messages' => $chatSession->messages->map(fn ($m) => [
                'id' => $m->id,
                'sender_type' => $m->sender_type,
                'message' => $m->message,
                'time' => $m->created_at->format('H:i'),
            ]),
        ]);
    }

    /**
     * Tiếp nhận tin nhắn từ khách hàng và trả lời tự động bằng kịch bản khớp từ khóa PHP thuần.
     */
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'session_token' => 'required|string',
            'message' => 'required|string|max:1000',
        ], [
            'message.required' => 'Vui lòng nhập nội dung tin nhắn.',
            'message.max' => 'Nội dung tin nhắn không vượt quá 1000 ký tự.',
        ]);

        $sessionToken = $validated['session_token'];
        $messageText = trim($validated['message']);

        $chatSession = ChatSession::where('session_token', $sessionToken)->firstOrFail();
        $user = Auth::user();

        // Lưu nội dung tin nhắn khách hàng vào bảng chat_messages
        ChatMessage::create([
            'chat_session_id' => $chatSession->id,
            'sender_type' => 'CUSTOMER',
            'sender_id' => $user?->id,
            'message' => $messageText,
        ]);

        $chatSession->update(['last_message_at' => now()]);

        $conciergeReply = null;

        // Xử lý phản hồi tự động bằng so khớp từ khóa tiếng Việt khi phiên đang ở chế độ tự động
        if ($chatSession->status === 'AI_ACTIVE') {
            $lower = mb_strtolower($messageText);

            if (str_contains($lower, 'nhân viên') || str_contains($lower, 'tư vấn viên') || str_contains($lower, 'người thật') || str_contains($lower, 'chuyên viên')) {
                $chatSession->update(['status' => 'WAITING_STAFF']);
                $conciergeReply = 'Dạ vâng! AutoLux đang chuyển cuộc trò chuyện của quý khách tới Chuyên viên kinh doanh trực tuyến. Xin quý khách vui lòng giữ máy trong giây lát ạ.';
            } elseif (str_contains($lower, 'giá') || str_contains($lower, 'bảng giá') || str_contains($lower, 'bao nhiêu')) {
                $vehicles = Vehicle::with('variant.model.brand')->where('status', 'AVAILABLE')->take(3)->get();
                $conciergeReply = "Dạ hiện tại AutoLux đang có các dòng xe sẵn sàng giao ngay:\n";
                foreach ($vehicles as $v) {
                    $conciergeReply .= '• ' . $v->title . ' — ' . number_format((float) $v->selling_price, 0, ',', '.') . " VNĐ\n";
                }
                $conciergeReply .= 'Quý khách có muốn nhận bảng dự toán lăn bánh chi tiết không ạ?';
            } elseif (str_contains($lower, 'lái thử') || str_contains($lower, 'test drive')) {
                $conciergeReply = "Dạ AutoLux hỗ trợ lái thử tận nơi hoặc tại 3 Flagship Showroom (Landmark 81, Tây Hồ Hà Nội, Bạch Đằng Đà Nẵng). Quý khách có thể bấm vào nút 'Đăng Ký Lái Thử' trên menu hoặc để lại Số điện thoại để em xếp lịch ngay nhé!";
            } elseif (str_contains($lower, 'đặt cọc') || str_contains($lower, 'giữ xe') || str_contains($lower, 'mua xe')) {
                $conciergeReply = 'Dạ để giữ xe xuất xưởng có sẵn số khung, quý khách chỉ cần đặt cọc trực tuyến 50.000.000 VNĐ qua cổng thanh toán bảo mật VNPAY/MoMo hoặc chuyển khoản trực tiếp. Tiền cọc được bảo lưu đầy đủ và khấu trừ vào hợp đồng mua bán ạ!';
            } elseif (str_contains($lower, 'porsche')) {
                $conciergeReply = 'Mẫu Porsche 911 Carrera GTS 2026 T-Hybrid (541 HP) màu Carmine Red đang có mặt tại Flagship Landmark 81 với giá niêm yết 10.850.000.000 VNĐ. Xe trang bị mâm RS Spyder, nội thất da Nappa và gói Sports Exhaust.';
            } elseif (str_contains($lower, 'mercedes') || str_contains($lower, 'maybach')) {
                $conciergeReply = 'Dạ mẫu Mercedes-Maybach S 680 4MATIC động cơ V12 Biturbo sơn 2 tông màu Onyx Black / High-Tech Silver đang có sẵn tại showroom với đặc quyền bảo dưỡng Maybach First Class toàn cầu!';
            } else {
                $conciergeReply = 'Cảm ơn bạn đã quan tâm đến AutoLux! Hệ thống hỗ trợ trực tuyến có thể cung cấp thông tin về thông số xe, chương trình khuyến mãi, dự toán trả góp hoặc hỗ trợ đặt lịch lái thử tại showroom.';
            }

            if ($conciergeReply) {
                ChatMessage::create([
                    'chat_session_id' => $chatSession->id,
                    'sender_type' => 'AI',
                    'message' => $conciergeReply,
                ]);
            }
        }

        // Giữ tương thích khóa phản hồi JSON cho widget chat hiện hành
        return response()->json([
            'success' => true,
            'status' => $chatSession->status,
            'reply' => $conciergeReply,
            'ai_reply' => $conciergeReply,
        ]);
    }

    /**
     * Chuyển trạng thái phiên trò chuyện sang WAITING_STAFF để chuyên viên kinh doanh tiếp nhận.
     */
    public function requestHuman(Request $request)
    {
        $sessionToken = $request->input('session_token');
        $chatSession = ChatSession::where('session_token', $sessionToken)->firstOrFail();

        $chatSession->update(['status' => 'WAITING_STAFF']);

        ChatMessage::create([
            'chat_session_id' => $chatSession->id,
            'sender_type' => 'AI',
            'message' => 'Hệ thống đã điều phối Chuyên viên tư vấn chăm sóc phiên trò chuyện của quý khách. Xin vui lòng đợi trong giây lát!',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đã gửi yêu cầu kết nối chuyên viên!',
        ]);
    }
}
