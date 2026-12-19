<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Controller quản lý các phiên trò chuyện hỗ trợ khách hàng trực tuyến
class ChatAdminController extends Controller
{
    // Hiển thị danh sách các phiên chat đang chờ, đang xử lý và toàn bộ lịch sử
    public function index()
    {
        $waitingSessions = ChatSession::with(['user', 'messages'])
            ->where('status', 'WAITING_STAFF')
            ->latest('last_message_at')
            ->get();

        $activeSessions = ChatSession::with(['user', 'messages', 'assignedEmployee.user'])
            ->where('status', 'STAFF_ACTIVE')
            ->latest('last_message_at')
            ->get();

        $allSessions = ChatSession::with(['user', 'messages'])
            ->latest('last_message_at')
            ->paginate(15);

        return view('admin.chat.index', compact('waitingSessions', 'activeSessions', 'allSessions'));
    }

    // Hiển thị chi tiết nội dung một phiên chat
    public function show($id)
    {
        $session = ChatSession::with(['user', 'messages.sender', 'assignedEmployee.user'])->findOrFail($id);

        return view('admin.chat.show', compact('session'));
    }

    // Gửi tin nhắn phản hồi của nhân viên tới khách hàng và cập nhật trạng thái phiên chat
    public function reply(Request $request, $id)
    {
        $session = ChatSession::findOrFail($id);

        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $employee = Auth::user()->employee;

        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender_type' => 'STAFF',
            'sender_id' => Auth::id(),
            'message' => $validated['message'],
        ]);

        $session->update([
            'status' => 'STAFF_ACTIVE',
            'assigned_employee_id' => $employee?->id,
            'last_message_at' => now(),
        ]);

        return back()->with('success', 'Đã gửi tin nhắn đến khách hàng!');
    }

    // Đóng phiên chat và gửi thông báo kết thúc hỗ trợ
    public function close($id)
    {
        $session = ChatSession::findOrFail($id);
        $session->update(['status' => 'CLOSED']);

        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender_type' => 'STAFF',
            'message' => 'Cuộc trò chuyện hỗ trợ đã kết thúc. Cảm ơn quý khách đã liên hệ AutoLux!',
        ]);

        return redirect()->route('admin.chat.index')->with('success', 'Đã kết thúc phiên chat.');
    }
}
