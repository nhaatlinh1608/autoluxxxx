{{-- =======================================================================
     CHI TIẾT & PHÊ DUYỆT CHUYỂN TRẠNG THÁI HỢP ĐỒNG (ORDER DETAIL)
     Controller: Admin\OrderController@show / @updateStatus
     Chức năng: Phê duyệt chuyển đổi trạng thái hợp đồng/thanh toán/bàn giao,
                in hóa đơn VAT, chuyển sang xếp lịch PDI và tra cứu lịch sử thanh toán.
     ======================================================================= --}}
@extends('layouts.admin')

@section('title', 'Xử Lý Hợp Đồng ' . $order->order_code . ' – AutoLux Admin')
@section('page_title', 'Chi Tiết & Phê Duyệt Hợp Đồng: ' . $order->order_code)

@section('content')
@php
    // Phân quyền thao tác theo vai trò đăng nhập:
    // - $canManageOrders: quyền cập nhật trạng thái hợp đồng & thanh toán (Admin/Manager/Sales)
    // - $canManageDeliveries: quyền khởi tạo lịch kiểm tra kỹ thuật PDI & bàn giao xe
    $canManageOrders = auth()->user()->hasSalesAccess();
    $canManageDeliveries = auth()->user()->hasDeliveryAccess();
@endphp
<div class="space-y-6 max-w-5xl mx-auto">
    {{-- Thanh công cụ nhanh: quay lại danh sách, mở hóa đơn VAT để in, và nút xếp lịch bàn giao khi đã thanh toán --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.orders.index') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-[10px] text-amber-400"></i>
            <span>Quay lại danh sách đơn</span>
        </a>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('orders.invoice', $order->id) }}" target="_blank"
                class="lux-btn-crystal px-4 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-2">
                <i class="fa-solid fa-print text-amber-400"></i>
                <span>Xem &amp; In Hóa Đơn VAT</span>
            </a>
            @if($canManageDeliveries && !$order->delivery && in_array($order->payment_status, ['PARTIAL', 'FULLY_PAID']))
                <a href="{{ route('admin.deliveries.create', ['order_id' => $order->id]) }}"
                    class="lux-btn-gold px-4 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-2">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                    <span>Xếp Lịch Bàn Giao Xe</span>
                </a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Cột trái (5/12): Form chuyển trạng thái hợp đồng (PUT) hoặc thẻ chỉ xem đối với nhân viên PDI/Service --}}
        <div class="lg:col-span-5 space-y-6">
            @if($canManageOrders)
                <div class="lux-admin-card p-6 space-y-4" data-lux-card>
                    <div class="border-b border-white/10 pb-3">
                        <span class="lux-eyebrow text-[10px]">Phê Duyệt Tiến Độ</span>
                        <h3 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider">
                            Cập Nhật Trạng Thái Hợp Đồng
                        </h3>
                    </div>

                    {{-- Gửi yêu cầu PUT tới admin.orders.update_status để lưu chuyển đổi trạng thái HĐ/Thanh toán/Giao xe --}}
                    <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST" class="space-y-4 text-xs">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-zinc-300 font-semibold mb-1.5">Trạng Thái Hợp Đồng *</label>
                            <select name="status" class="lux-select">
                                <option value="PENDING" {{ $order->status === 'PENDING' ? 'selected' : '' }}>PENDING (Chờ xử lý)</option>
                                <option value="CONFIRMED" {{ $order->status === 'CONFIRMED' ? 'selected' : '' }}>CONFIRMED (Đã duyệt hợp đồng)</option>
                                <option value="PROCESSING" {{ $order->status === 'PROCESSING' ? 'selected' : '' }}>PROCESSING (Đang hoàn thiện thủ tục / PDI)</option>
                                <option value="COMPLETED" {{ $order->status === 'COMPLETED' ? 'selected' : '' }}>COMPLETED (Đã bàn giao xe &amp; hoàn tất)</option>
                                <option value="CANCELLED" {{ $order->status === 'CANCELLED' ? 'selected' : '' }}>CANCELLED (Hủy hợp đồng)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-zinc-300 font-semibold mb-1.5">Trạng Thái Thanh Toán *</label>
                            <select name="payment_status" class="lux-select">
                                <option value="UNPAID" {{ $order->payment_status === 'UNPAID' ? 'selected' : '' }}>UNPAID (Chưa thu)</option>
                                <option value="PARTIAL" {{ $order->payment_status === 'PARTIAL' ? 'selected' : '' }}>PARTIAL (Đã nộp cọc / thanh toán 1 phần)</option>
                                <option value="FULLY_PAID" {{ $order->payment_status === 'FULLY_PAID' ? 'selected' : '' }}>FULLY_PAID (Đã tất toán 100%)</option>
                                <option value="REFUNDED" {{ $order->payment_status === 'REFUNDED' ? 'selected' : '' }}>REFUNDED (Hoàn cọc / Hủy)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-zinc-300 font-semibold mb-1.5">Trạng Thái Bàn Giao (Delivery) *</label>
                            <select name="delivery_status" class="lux-select">
                                <option value="PENDING" {{ $order->delivery_status === 'PENDING' ? 'selected' : '' }}>PENDING (Chưa xếp lịch)</option>
                                <option value="SCHEDULED" {{ $order->delivery_status === 'SCHEDULED' ? 'selected' : '' }}>SCHEDULED (Đã xếp lịch bàn giao)</option>
                                <option value="DELIVERED" {{ $order->delivery_status === 'DELIVERED' ? 'selected' : '' }}>DELIVERED (Đã giao xe cho khách)</option>
                                <option value="CANCELLED" {{ $order->delivery_status === 'CANCELLED' ? 'selected' : '' }}>CANCELLED (Hủy)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-zinc-300 font-semibold mb-1.5">Ghi chú nội bộ</label>
                            <textarea name="notes" rows="3" class="lux-textarea">{{ $order->notes }}</textarea>
                        </div>

                        <button type="submit" class="lux-btn-gold w-full py-2.5 rounded-xl font-bold">
                            <i class="fa-solid fa-floppy-disk mr-1.5"></i> Cập Nhật Tiến Độ Hợp Đồng
                        </button>
                    </form>
                </div>
            @else
                <div class="lux-admin-card p-6 space-y-4 text-xs" data-lux-card>
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <h3 class="text-sm font-bold text-white uppercase tracking-wider">Trạng Thái Hợp Đồng</h3>
                        <span class="lux-badge-sapphire"><i class="fa-solid fa-eye"></i> Chỉ xem</span>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-zinc-400">Hợp đồng</span>
                            <span class="lux-badge-gold">{{ $order->status }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-zinc-400">Thanh toán</span>
                            <span class="lux-badge-emerald">{{ $order->payment_status }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <span class="text-zinc-400">Bàn giao</span>
                            <span class="lux-badge-sapphire">{{ $order->delivery_status }}</span>
                        </div>
                    </div>
                    <p class="text-zinc-400 leading-relaxed pt-2 border-t border-white/10">Nhân viên dịch vụ cập nhật tiến độ tại mục Bàn Giao Xe (PDI).</p>
                </div>
            @endif
        </div>

        {{-- Cột phải (7/12): Thông tin mẫu xe trong hợp đồng, bảng quyết toán công nợ và lịch sử giao dịch --}}
        <div class="lg:col-span-7 space-y-6">
            <div class="lux-admin-card p-6 space-y-5 text-xs" data-lux-card>
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-3">
                    <div>
                        <span class="lux-eyebrow text-[10px]">Hồ Sơ Giao Dịch</span>
                        <h3 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider">
                            Thông Tin Hợp Đồng &amp; Chi Phí
                        </h3>
                    </div>
                    <span class="lux-badge-gold font-mono lux-tabular">{{ $order->order_code }}</span>
                </div>

                <div class="lux-glass-gold flex items-center gap-4 p-4 rounded-2xl">
                    <img src="{{ $order->vehicle->thumbnail_url }}" alt="{{ $order->vehicle->title }}"
                        class="w-24 h-16 object-cover rounded-xl flex-shrink-0 border border-amber-500/30">
                    <div class="min-w-0">
                        <h4 class="font-bold text-white text-sm truncate">{{ $order->vehicle->title }}</h4>
                        <p class="font-mono text-zinc-400 text-[11px] lux-tabular mt-0.5">VIN: {{ $order->vehicle->vin }}</p>
                        <p class="text-amber-400 font-bold mt-1 lux-tabular">Giá niêm yết: {{ number_format($order->vehicle_price, 0, ',', '.') }} VNĐ</p>
                    </div>
                </div>

                <div class="space-y-2.5 pt-2">
                    <div class="flex justify-between gap-3 py-1.5 border-b border-white/5">
                        <span class="text-zinc-400">Khách hàng đứng tên:</span>
                        <span class="font-bold text-white text-right">{{ $order->customer->user->full_name }} <span class="font-mono text-amber-400 lux-tabular">({{ $order->customer->user->phone }})</span></span>
                    </div>
                    <div class="flex justify-between gap-3 py-1.5 border-b border-white/5">
                        <span class="text-zinc-400">Địa chỉ:</span>
                        <span class="text-zinc-300 text-right">{{ $order->customer->address ?? $order->customer->user->address ?? 'TP.HCM' }}</span>
                    </div>
                    <div class="flex justify-between gap-3 py-1.5 border-b border-white/5">
                        <span class="text-zinc-400">Tổng giá trị hợp đồng:</span>
                        <span class="font-black lux-text-foil text-sm lux-tabular">{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="flex justify-between gap-3 py-1.5 border-b border-white/5 text-emerald-400 font-bold">
                        <span>Đã thu tiền:</span>
                        <span class="lux-tabular">{{ number_format($order->paid_amount, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="flex justify-between gap-3 py-1.5 border-b border-white/5 text-rose-400 font-bold">
                        <span>Còn nợ:</span>
                        <span class="lux-tabular">{{ number_format($order->remaining_balance, 0, ',', '.') }} VNĐ</span>
                    </div>
                    <div class="flex justify-between gap-3 py-1.5">
                        <span class="text-zinc-400">Showroom thực hiện:</span>
                        <span class="font-semibold text-white">{{ $order->showroom->name }}</span>
                    </div>
                </div>

                {{-- Danh sách các phiếu thanh toán thuộc hợp đồng ($order->payments) --}}
                <div class="pt-4 border-t border-white/10 space-y-3">
                    <h4 class="font-bold text-white flex items-center gap-2">
                        <i class="fa-solid fa-money-bill-transfer text-amber-400"></i>
                        <span>Lịch Sử Các Giao Dịch Thanh Toán</span>
                    </h4>
                    @if($order->payments->isEmpty())
                        <p class="text-zinc-400 italic py-2">Chưa có giao dịch trực tuyến nào được ghi nhận.</p>
                    @else
                        <div class="space-y-2.5">
                            @foreach($order->payments as $pay)
                                <div class="lux-spec-tile p-3.5 flex items-center justify-between gap-3 text-[11px]">
                                    <div>
                                        <span class="font-mono text-amber-400 font-bold lux-tabular">{{ $pay->payment_code }}</span>
                                        <p class="text-zinc-400 mt-0.5">{{ $pay->payment_method }} · Ref: {{ $pay->transaction_reference }}</p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="font-bold text-emerald-400 lux-tabular">{{ number_format($pay->amount, 0, ',', '.') }} VNĐ</span>
                                        <p class="text-zinc-500 text-[10px] lux-tabular mt-0.5">{{ $pay->created_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
