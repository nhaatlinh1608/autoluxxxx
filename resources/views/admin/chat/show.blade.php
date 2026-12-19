{{-- =======================================================================
     CHI TIẾT PHÒNG CHAT HỖ TRỢ KHÁCH HÀNG (ADMIN CHAT SHOW)
     Controller: Admin\ChatController@show / @reply / @close
     Chức năng: Xem lịch sử tin nhắn, gửi phản hồi trực tiếp cho khách hàng
                và kết thúc phiên hỗ trợ khi đã giải quyết xong yêu cầu.
     ======================================================================= --}}
@extends('layouts.admin')

@section('title', 'Hỗ Trợ Trực Tuyến – AutoLux Admin')
@section('page_title', 'Hỗ Trợ Trực Tuyến · ' . ($session->customer_name ?: 'Khách Hàng'))

@push('styles')
    {{-- CSS khung hiển thị luồng tin nhắn và bong bóng chat tương thích cả chế độ Sáng và Tối --}}
    <style>
        .chat-room-feed {
            background: rgba(15, 23, 42, 0.55);
        }
        html.light .chat-room-feed {
            background: #F8FAFC;
        }
        .chat-bubble-staff {
            background: #F59E0B;
            color: #0F172A !important;
            border: 1px solid rgba(217, 119, 6, 0.4);
        }
        .chat-bubble-auto {
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.28);
            color: #F1F5F9;
        }
        html.light .chat-bubble-auto {
            background: #FFFBEB;
            border-color: #FCD34D;
            color: #1E293B;
        }
        .chat-bubble-customer {
            background: #1E293B;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #F8FAFC;
        }
        html.light .chat-bubble-customer {
            background: #FFFFFF;
            border-color: #E2E8F0;
            color: #0F172A;
        }
        .chat-composer-bar {
            background: #0F172A;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        html.light .chat-composer-bar {
            background: #FFFFFF;
            border-top-color: #E2E8F0;
        }
    </style>
@endpush

@section('content')
@php
    // Chuẩn bị tên hiển thị, ký tự viết tắt đại diện và nhãn tiếng Việt tương ứng trạng thái phiên chat
    $guestName = $session->customer_name ?: 'Khách Hàng';
    $guestInitial = mb_strtoupper(mb_substr(trim($guestName), 0, 1, 'UTF-8'), 'UTF-8');
    $statusBadgeClass = match($session->status) {
        'STAFF_ACTIVE' => 'lux-badge-emerald',
        'WAITING_STAFF' => 'lux-badge-ruby',
        'AI_ACTIVE' => 'lux-badge-gold',
        default => 'lux-badge-platinum',
    };
    $statusLabel = match($session->status) {
        'STAFF_ACTIVE' => 'Nhân Viên Đang Hỗ Trợ',
        'WAITING_STAFF' => 'Chờ Nhân Viên',
        'AI_ACTIVE' => 'Phản Hồi Tự Động',
        default => 'Đã Kết Thúc',
    };
@endphp

<div class="max-w-4xl mx-auto space-y-5">
    {{-- Thanh điều hướng quay lại danh sách và form kết thúc phiên chat --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.chat.index') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-[10px] text-amber-400"></i>
            <span>Quay lại danh sách chat</span>
        </a>
        <form action="{{ route('admin.chat.close', $session->id) }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl bg-rose-500/20 text-rose-400 border border-rose-500/30 text-xs font-bold hover:bg-rose-500/30 transition-colors inline-flex items-center gap-1.5">
                <i class="fa-solid fa-circle-xmark text-[11px]"></i>
                <span>Kết Thúc Phiên Chat</span>
            </button>
        </form>
    </div>

    {{-- Khung trò chuyện hỗ trợ trực tuyến --}}
    <div class="lux-admin-card overflow-hidden flex flex-col h-[600px]">
        {{-- Thanh thông tin khách hàng và huy hiệu trạng thái phiên --}}
        <div class="p-4 sm:p-5 border-b border-white/10 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <span class="lux-avatar-crest lux-avatar-crest--md">{{ $guestInitial }}</span>
                <div class="min-w-0">
                    <span class="lux-eyebrow text-[9px]">Phiên Chat Hỗ Trợ</span>
                    <h3 class="text-sm sm:text-base font-bold font-heading text-white truncate">{{ $guestName }}</h3>
                    <p class="text-[11px] text-zinc-400 truncate">
                        Email: {{ $session->customer_email ?? 'Chưa cập nhật' }} · SĐT: <span class="font-mono lux-tabular">{{ $session->customer_phone ?? 'Chưa cập nhật' }}</span>
                    </p>
                </div>
            </div>
            <span class="{{ $statusBadgeClass }} px-3 py-1 rounded-full text-[10px] font-bold inline-flex items-center gap-1.5">
                <i class="fa-solid fa-headset text-[9px]"></i>
                {{ $statusLabel }}
            </span>
        </div>

        {{-- Luồng tin nhắn trao đổi giữa khách hàng, phản hồi tự động và nhân viên --}}
        <div class="chat-room-feed flex-grow p-5 sm:p-6 overflow-y-auto space-y-4 text-xs" id="adminMessagesFeed">
            @foreach($session->messages as $msg)
                <div class="flex {{ $msg->sender_type === 'STAFF' ? 'justify-end' : 'justify-start' }} items-end gap-2">
                    <div class="max-w-[75%] rounded-2xl px-4 py-3 {{ $msg->sender_type === 'STAFF' ? 'chat-bubble-staff font-medium rounded-br-none' : ($msg->sender_type === 'AI' ? 'chat-bubble-auto rounded-bl-none' : 'chat-bubble-customer rounded-bl-none') }}">
                        <span class="flex items-center gap-1.5 text-[10px] font-bold mb-1.5 opacity-80">
                            @if($msg->sender_type === 'STAFF')
                                <i class="fa-solid fa-user-tie text-[9px]"></i>
                                <span>Bạn (Nhân Viên Hỗ Trợ)</span>
                            @elseif($msg->sender_type === 'AI')
                                <i class="fa-solid fa-headset text-[10px] text-amber-400"></i>
                                <span>Hỗ Trợ Trực Tuyến · Phản hồi tự động</span>
                            @else
                                <i class="fa-regular fa-user text-[9px] text-amber-400"></i>
                                <span>{{ $guestName }}</span>
                            @endif
                        </span>
                        <p class="leading-relaxed">{!! nl2br(e($msg->message)) !!}</p>
                        <span class="block text-[9px] opacity-60 text-right mt-1.5 lux-tabular">{{ $msg->created_at->format('H:i · d/m') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Form nhập nội dung và gửi phản hồi cho khách hàng --}}
        <form action="{{ route('admin.chat.reply', $session->id) }}" method="POST" class="chat-composer-bar p-4 flex gap-3 items-center">
            @csrf
            <div class="flex-1 min-w-0">
                <input type="text" name="message" placeholder="Nhập câu trả lời gửi đến khách hàng..." required autofocus
                    class="lux-input">
            </div>
            <button type="submit" class="lux-btn-gold px-5 sm:px-6 py-2.5 rounded-xl font-bold text-xs flex items-center gap-2 shrink-0">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Gửi Tin Nhắn</span>
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Tự động cuộn khung chat xuống tin nhắn mới nhất khi nhân viên mở phòng chat
    const feed = document.getElementById('adminMessagesFeed');
    if (feed) feed.scrollTop = feed.scrollHeight;
</script>
@endpush
