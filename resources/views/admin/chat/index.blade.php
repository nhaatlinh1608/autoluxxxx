{{-- =======================================================================
     QUẢN LÝ CHAT HỖ TRỢ TRỰC TUYẾN (ADMIN CHAT INDEX)
     Controller: Admin\ChatController@index
     Chức năng: Hiển thị hàng đợi khách hàng đang chờ nhân viên hỗ trợ và
                bảng theo dõi toàn bộ phiên chat trong hệ thống.
     ======================================================================= --}}
@extends('layouts.admin')

@section('title', 'Quản Lý Chat Hỗ Trợ Trực Tuyến – AutoLux Admin')
@section('page_title', 'Hỗ Trợ Trực Tuyến · Quản Lý Phiên Chat')

@push('styles')
    {{-- CSS khung hàng đợi chờ hỗ trợ và hộp trích dẫn tin nhắn cuối (hỗ trợ Dark & Light Mode) --}}
    <style>
        .chat-waiting-band {
            background: rgba(136, 19, 55, 0.16);
            border: 1px solid rgba(251, 113, 133, 0.32);
        }
        html.light .chat-waiting-band {
            background: #FFF1F2;
            border-color: rgba(244, 63, 94, 0.28);
        }
        .chat-last-quote {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        html.light .chat-last-quote {
            background: #F8FAFC;
            border-color: #E2E8F0;
        }
    </style>
@endpush

@section('content')
<div class="space-y-6 max-w-[1600px] mx-auto">
    {{-- Đầu trang thống kê tổng số phiên chat và số khách đang chờ --}}
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div>
            <span class="lux-eyebrow"><i class="fa-solid fa-headset mr-1.5"></i> Hỗ Trợ Khách Hàng</span>
            <h2 class="mt-1 text-2xl font-black font-heading text-white">
                Quản Lý <span class="lux-text-foil">Hỗ Trợ Trực Tuyến</span>
            </h2>
            <p class="mt-1 text-xs text-zinc-400">Tiếp nhận các phiên chat đang chờ nhân viên và theo dõi lịch sử tư vấn khách hàng trên website.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <span class="lux-badge-gold px-3 py-1.5 rounded-full text-[11px] font-bold lux-tabular inline-flex items-center gap-1.5">
                <i class="fa-solid fa-comments text-[10px]"></i>
                {{ $allSessions->count() }} Phiên Chat
            </span>
            @if($waitingSessions->isNotEmpty())
                <span class="lux-badge-ruby px-3 py-1.5 rounded-full text-[11px] font-bold lux-tabular inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                    {{ $waitingSessions->count() }} Đang Chờ Nhân Viên
                </span>
            @else
                <span class="lux-badge-emerald px-3 py-1.5 rounded-full text-[11px] font-bold inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-check text-[10px]"></i>
                    Không Có Phiên Chờ
                </span>
            @endif
        </div>
    </div>

    {{-- Danh sách hàng đợi các phiên chat có trạng thái WAITING_STAFF --}}
    @if($waitingSessions->isNotEmpty())
        <div class="chat-waiting-band rounded-2xl p-5 sm:p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-rose-400 uppercase tracking-wider flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                    Khách Hàng Đang Chờ Nhân Viên Hỗ Trợ ({{ $waitingSessions->count() }})
                </h3>
                <span class="text-[11px] text-zinc-400">Cần nhân viên tiếp nhận và phản hồi</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($waitingSessions as $ws)
                    @php
                        $guestName = $ws->customer_name ?: 'Khách Hàng Web';
                        $guestInitial = mb_strtoupper(mb_substr(trim($guestName), 0, 1, 'UTF-8'), 'UTF-8');
                    @endphp
                    <div class="lux-glass rounded-2xl p-4 space-y-3" data-lux-card>
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="lux-avatar-crest lux-avatar-crest--md">{{ $guestInitial }}</span>
                                <div class="min-w-0">
                                    <p class="font-bold text-white text-xs truncate">{{ $guestName }}</p>
                                    <p class="text-[10px] text-zinc-400">{{ $ws->last_message_at ? $ws->last_message_at->diffForHumans() : 'Vừa xong' }}</p>
                                </div>
                            </div>
                            <span class="lux-badge-ruby px-2 py-0.5 rounded-full text-[10px] font-bold shrink-0">Đang chờ</span>
                        </div>
                        <p class="chat-last-quote text-xs text-zinc-300 line-clamp-2 italic p-2.5 rounded-xl">
                            "{{ $ws->messages->last()?->message ?? 'Cần gặp nhân viên tư vấn trực tiếp' }}"
                        </p>
                        <a href="{{ route('admin.chat.show', $ws->id) }}"
                            class="lux-btn-gold w-full py-2.5 rounded-xl font-bold text-xs flex items-center justify-center gap-2">
                            <i class="fa-solid fa-headset"></i>
                            <span>Tiếp Nhận Phiên Chat</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Bảng tổng hợp toàn bộ phiên trò chuyện trong CSDL --}}
    <div class="lux-table-wrap">
        <div class="px-6 py-4 border-b border-white/10 flex flex-wrap items-center justify-between gap-2">
            <div>
                <span class="lux-eyebrow text-[10px]">Lịch Sử Hỗ Trợ</span>
                <h3 class="mt-0.5 text-base font-bold font-heading text-white">Danh Sách Phiên Trò Chuyện</h3>
            </div>
            <span class="text-[11px] text-zinc-400">Phản hồi tự động &amp; Nhân viên hỗ trợ trực tiếp</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr>
                        <th class="p-3.5">Mã Phiên</th>
                        <th class="p-3.5">Khách Hàng</th>
                        <th class="p-3.5">Tin Nhắn Cuối</th>
                        <th class="p-3.5">Người Phụ Trách</th>
                        <th class="p-3.5">Trạng Thái</th>
                        <th class="p-3.5">Thời Gian</th>
                        <th class="p-3.5 text-right">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allSessions as $s)
                        <tr>
                            <td class="p-3.5 font-mono text-zinc-400 lux-tabular">{{ substr($s->session_token, 0, 12) }}...</td>
                            <td class="p-3.5 font-bold text-white">{{ $s->customer_name ?: 'Khách Vãng Lai' }}</td>
                            <td class="p-3.5 text-zinc-300 max-w-xs truncate">{{ $s->messages->last()?->message ?? '-' }}</td>
                            <td class="p-3.5">
                                @if($s->assignedEmployee?->user?->full_name)
                                    <span class="text-zinc-200 font-semibold inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-user-tie text-amber-400 text-[11px]"></i>
                                        {{ $s->assignedEmployee->user->full_name }}
                                    </span>
                                @else
                                    <span class="text-amber-400 font-semibold inline-flex items-center gap-1.5">
                                        <i class="fa-solid fa-headset text-[11px]"></i>
                                        Hỗ Trợ Trực Tuyến
                                    </span>
                                @endif
                            </td>
                            {{-- Hiển thị trạng thái phiên chat (giữ nguyên giá trị enum trong CSDL để đảm bảo tương thích backend) --}}
                            <td class="p-3.5">
                                @if($s->status === 'STAFF_ACTIVE')
                                    <span class="lux-badge-emerald">
                                        <i class="fa-solid fa-headset text-[9px]"></i> Nhân Viên Đang Hỗ Trợ
                                    </span>
                                @elseif($s->status === 'WAITING_STAFF')
                                    <span class="lux-badge-ruby">
                                        <i class="fa-solid fa-bell text-[9px]"></i> Chờ Nhân Viên
                                    </span>
                                @elseif($s->status === 'AI_ACTIVE')
                                    <span class="lux-badge-gold">
                                        <i class="fa-solid fa-comments text-[9px]"></i> Phản Hồi Tự Động
                                    </span>
                                @else
                                    <span class="lux-badge-platinum">
                                        Đã Kết Thúc
                                    </span>
                                @endif
                            </td>
                            <td class="p-3.5 text-zinc-400 text-[11px] lux-tabular">
                                {{ $s->last_message_at ? $s->last_message_at->format('H:i · d/m') : '-' }}
                            </td>
                            <td class="p-3.5 text-right">
                                <a href="{{ route('admin.chat.show', $s->id) }}"
                                    class="lux-btn-crystal px-3.5 py-1.5 rounded-xl text-[11px] font-semibold inline-flex items-center gap-1.5">
                                    <i class="fa-regular fa-comments text-amber-400 text-[10px]"></i>
                                    <span>Mở Chat</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-comments text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                                Chưa có phiên trò chuyện nào được ghi nhận.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
