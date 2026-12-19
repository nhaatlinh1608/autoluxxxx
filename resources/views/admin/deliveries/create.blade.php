@extends('layouts.admin')

@section('title', 'Xếp Lịch Bàn Giao Xe – AutoLux Admin')
@section('page_title', 'Thiết Lập Lễ Bàn Giao Xe & Kiểm Tra PDI')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.orders.show', $order->id) }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-[10px] text-amber-400"></i>
            <span>Quay lại hợp đồng</span>
        </a>
        <span class="lux-badge-gold font-mono lux-tabular">HĐ {{ $order->order_code }}</span>
    </div>

    <div class="lux-admin-card p-6 sm:p-8 space-y-6" data-lux-card>
        <!-- Tiêu đề biểu mẫu -->
        <div class="border-b border-white/10 pb-4">
            <span class="lux-eyebrow text-[10px]">Nghi Thức Trao Chìa Khóa</span>
            <h3 class="mt-1 text-xl font-black font-heading text-white">
                Lễ Bàn Giao <span class="lux-text-foil font-editorial italic">{{ $order->vehicle->title }}</span>
            </h3>
            <p class="text-xs text-zinc-400 mt-1">Thiết lập thời gian kiểm định PDI 168 điểm, biển số và nhân sự phụ trách bàn giao VIP.</p>
        </div>

        <!-- Biểu mẫu tạo lịch bàn giao xe -->
        <form action="{{ route('admin.deliveries.store') }}" method="POST" class="space-y-5 text-xs">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->id }}">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Thời Gian Bàn Giao *</label>
                    <input type="datetime-local" name="delivery_date" value="{{ date('Y-m-d\T10:00', strtotime('+3 days')) }}" required
                        class="lux-input">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Biển Số Đã Cấp</label>
                    <input type="text" name="license_plate" placeholder="VD: 51K-999.88"
                        class="lux-input uppercase font-mono">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Họ Tên Người Nhận Bàn Giao *</label>
                    <input type="text" name="recipient_name" value="{{ $order->customer->user->full_name }}" required
                        class="lux-input">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Số Điện Thoại Người Nhận *</label>
                    <input type="tel" name="recipient_phone" value="{{ $order->customer->user->phone ?? '0909000000' }}" required
                        class="lux-input font-mono">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-zinc-300 font-semibold mb-1.5">Địa Điểm Bàn Giao Xe *</label>
                    <input type="text" name="delivery_location" value="{{ $order->showroom->address }}" required
                        class="lux-input">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Số ODO Lúc Giao Xe (km) *</label>
                    <input type="number" name="odometer_reading" value="{{ $order->vehicle->mileage ?? 15 }}" required
                        class="lux-input lux-tabular">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Kỹ Thuật Viên Phụ Trách PDI &amp; Giao Xe</label>
                    <select name="delivered_by" class="lux-select">
                        <option value="">-- Chọn nhân viên --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->user->full_name }} ({{ $emp->position }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Danh mục kiểm tra kỹ thuật PDI tiêu chuẩn -->
            <div class="lux-glass-gold p-4 rounded-2xl space-y-2.5">
                <span class="font-bold text-amber-400 flex items-center gap-2 text-xs">
                    <i class="fa-solid fa-list-check"></i> Danh Mục Kiểm Tra PDI Tiêu Chuẩn AutoLux
                </span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] text-zinc-300">
                    <div class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400 text-[10px]"></i> Kiểm tra 168 điểm kỹ thuật</div>
                    <div class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400 text-[10px]"></i> Đủ 02 chìa khóa thông minh</div>
                    <div class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400 text-[10px]"></i> Sổ bảo hành &amp; biên bản PDI</div>
                    <div class="flex items-center gap-2"><i class="fa-solid fa-check text-emerald-400 text-[10px]"></i> Vệ sinh khoang máy &amp; phủ bóng sơn</div>
                </div>
            </div>

            <div>
                <label class="block text-zinc-300 font-semibold mb-1.5">Ghi Chú Kịch Bản Lễ Bàn Giao</label>
                <textarea name="notes" rows="2" placeholder="Ví dụ: Chuẩn bị hoa hồng tươi, rượu champagne Moët & Chandon, chụp ảnh kỷ niệm..."
                    class="lux-textarea"></textarea>
            </div>

            <div class="pt-4 border-t border-white/10 flex justify-end gap-3">
                <a href="{{ route('admin.orders.show', $order->id) }}" class="lux-btn-crystal px-5 py-2.5 rounded-xl font-semibold">Hủy Bỏ</a>
                <button type="submit" class="lux-btn-gold px-8 py-2.5 rounded-xl font-bold">
                    <i class="fa-solid fa-calendar-check mr-1.5"></i> Xác Nhận Lịch Bàn Giao Xe
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
