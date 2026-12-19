{{-- =======================================================================
     QUẢN LÝ DANH SÁCH HỢP ĐỒNG & ĐẶT CỌC XE (ORDERS INDEX)
     Controller: Admin\OrderController@index
     Chức năng: Lọc đơn hàng theo từ khóa, trạng thái hợp đồng và tình trạng
                thanh toán; theo dõi tổng tiền, số tiền đã thu và công nợ.
     ======================================================================= --}}
@extends('layouts.admin')

@section('title', 'Quản Lý Đơn Hàng & Hợp Đồng – AutoLux Admin')
@section('page_title', 'Quản Lý Hợp Đồng Mua Bán Xe & Đặt Cọc')

@section('content')
{{-- Kiểm tra quyền kinh doanh (Sales/Admin được cập nhật trạng thái HĐ, nhân sự khác chỉ xem chi tiết) --}}
@php($canManageOrders = auth()->user()->hasSalesAccess())
<div class="space-y-6 max-w-[1600px] mx-auto">
    {{-- Đầu trang thống kê nhanh tổng số hợp đồng --}}
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div>
            <span class="lux-eyebrow"><i class="fa-solid fa-receipt mr-1.5"></i> Thương Mại &amp; Đặt Cọc</span>
            <h2 class="mt-1 text-2xl font-black font-heading text-white">
                Hợp Đồng <span class="lux-text-foil font-editorial italic">Mua Bán &amp; Thanh Toán</span>
            </h2>
            <p class="mt-1 text-xs text-zinc-400">Giám sát giá trị hợp đồng trọn gói, công nợ còn lại, tiến độ tất toán và bàn giao xe cho khách hàng.</p>
        </div>
        <span class="lux-badge-gold px-3.5 py-1.5 rounded-full text-xs font-bold lux-tabular w-fit">
            {{ $orders->total() }} Hợp Đồng
        </span>
    </div>

    {{-- Thanh bộ lọc GET: kết hợp tìm theo mã HĐ/khách hàng với trạng thái hợp đồng & thanh toán --}}
    <form action="{{ route('admin.orders.index') }}" method="GET" class="lux-filter-dock flex flex-wrap items-center gap-3 p-4 rounded-2xl">
        <div class="flex-1" style="min-width: 220px;">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Mã HĐ, tên khách, SĐT..."
                class="lux-input">
        </div>

        <div style="min-width: 200px;">
            <select name="status" class="lux-select">
                <option value="">Tất cả trạng thái HĐ</option>
                <option value="PENDING" {{ request('status') === 'PENDING' ? 'selected' : '' }}>Chờ xử lý (Pending)</option>
                <option value="CONFIRMED" {{ request('status') === 'CONFIRMED' ? 'selected' : '' }}>Đã ký (Confirmed)</option>
                <option value="PROCESSING" {{ request('status') === 'PROCESSING' ? 'selected' : '' }}>Đang xử lý (Processing)</option>
                <option value="COMPLETED" {{ request('status') === 'COMPLETED' ? 'selected' : '' }}>Hoàn tất (Completed)</option>
                <option value="CANCELLED" {{ request('status') === 'CANCELLED' ? 'selected' : '' }}>Đã hủy (Cancelled)</option>
            </select>
        </div>

        <div style="min-width: 210px;">
            <select name="payment_status" class="lux-select">
                <option value="">Tất cả thanh toán</option>
                <option value="UNPAID" {{ request('payment_status') === 'UNPAID' ? 'selected' : '' }}>Chưa thanh toán</option>
                <option value="PARTIAL" {{ request('payment_status') === 'PARTIAL' ? 'selected' : '' }}>Đã nộp cọc / một phần</option>
                <option value="FULLY_PAID" {{ request('payment_status') === 'FULLY_PAID' ? 'selected' : '' }}>Đã thanh toán 100%</option>
            </select>
        </div>

        <button type="submit" class="lux-btn-gold px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
            <i class="fa-solid fa-filter text-[10px]"></i>
            <span>Lọc Đơn</span>
        </button>
        @if(request()->hasAny(['keyword', 'status', 'payment_status']))
            <a href="{{ route('admin.orders.index') }}" class="lux-btn-crystal px-3.5 py-2.5 rounded-xl text-xs font-semibold">Xóa lọc</a>
        @endif
    </form>

    {{-- Bảng danh sách hợp đồng: hiển thị công nợ (Tổng / Đã thu / Còn lại) và 2 nhóm badge trạng thái --}}
    <div class="lux-table-wrap">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr>
                        <th class="p-3.5">Mã HĐ</th>
                        <th class="p-3.5">Khách Hàng</th>
                        <th class="p-3.5">Mẫu Xe</th>
                        <th class="p-3.5">Tổng Tiền Trọn Gói</th>
                        <th class="p-3.5">Đã Thu</th>
                        <th class="p-3.5">Còn Lại</th>
                        <th class="p-3.5">Trạng Thái HĐ</th>
                        <th class="p-3.5">Thanh Toán</th>
                        <th class="p-3.5 text-right">Chi Tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $ord)
                        <tr>
                            <td class="p-3.5 font-mono font-bold text-amber-400 lux-tabular">{{ $ord->order_code }}</td>
                            <td class="p-3.5">
                                <p class="font-bold text-white">{{ $ord->customer->user->full_name }}</p>
                                <span class="text-[10px] text-zinc-400 font-mono lux-tabular">{{ $ord->customer->user->phone ?? 'SĐT: N/A' }}</span>
                            </td>
                            <td class="p-3.5 text-zinc-300 font-semibold">{{ $ord->vehicle->title }}</td>
                            <td class="p-3.5 font-bold text-white lux-tabular">{{ number_format($ord->total_amount, 0, ',', '.') }} VNĐ</td>
                            <td class="p-3.5 font-bold text-emerald-400 lux-tabular">{{ number_format($ord->paid_amount, 0, ',', '.') }} VNĐ</td>
                            <td class="p-3.5 font-bold text-rose-400 lux-tabular">{{ number_format($ord->remaining_balance, 0, ',', '.') }} VNĐ</td>
                            {{-- Huy hiệu màu theo trạng thái vòng đời hợp đồng (COMPLETED / PROCESSING / CONFIRMED / CANCELLED) --}}
                            <td class="p-3.5">
                                <span class="
                                    @if($ord->status === 'COMPLETED') lux-badge-emerald
                                    @elseif($ord->status === 'PROCESSING') lux-badge-sapphire
                                    @elseif($ord->status === 'CONFIRMED') lux-badge-gold
                                    @elseif($ord->status === 'CANCELLED') lux-badge-ruby
                                    @else lux-badge-platinum @endif">
                                    {{ $ord->status }}
                                </span>
                            </td>
                            {{-- Huy hiệu màu theo tình trạng thanh toán (FULLY_PAID / PARTIAL / UNPAID) --}}
                            <td class="p-3.5">
                                <span class="
                                    @if($ord->payment_status === 'FULLY_PAID') lux-badge-emerald
                                    @elseif($ord->payment_status === 'PARTIAL') lux-badge-gold
                                    @else lux-badge-ruby @endif">
                                    {{ $ord->payment_status }}
                                </span>
                            </td>
                            <td class="p-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $ord->id) }}"
                                    class="lux-btn-crystal px-3 py-1.5 rounded-xl text-[11px] font-semibold inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-file-signature text-amber-400 text-[10px]"></i>
                                    <span>{{ $canManageOrders ? 'Xử Lý HĐ' : 'Xem Chi Tiết' }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-receipt text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                                Không tìm thấy hợp đồng nào phù hợp với bộ lọc.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Phân trang -->
    <div>
        {{ $orders->links() }}
    </div>
</div>
@endsection
