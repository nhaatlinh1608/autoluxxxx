@extends('layouts.admin')

@section('title', 'Xác Nhận Thanh Toán – AutoLux Admin')
@section('page_title', 'Thanh Toán & Phiếu Thu Tiền Mặt')

@section('content')
<div class="space-y-6 max-w-[1600px] mx-auto">
    <!-- Đầu trang & hướng dẫn kiểm tra trước khi xác nhận thu tiền mặt -->
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col md:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl bg-amber-500/20 border border-amber-500/30 text-amber-400 flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-cash-register text-base"></i>
            </div>
            <div>
                <span class="lux-eyebrow text-[10px]">Đối Soát Quỹ Showroom</span>
                <h2 class="mt-0.5 text-lg sm:text-xl font-black font-heading text-white">
                    Xác Nhận <span class="lux-text-foil font-editorial italic">Phiếu Thu Tiền Mặt</span>
                </h2>
                <p class="text-xs text-zinc-400 mt-1">
                    Chỉ nhấn “Đã Thu Tiền” sau khi nhân viên đã kiểm đếm thực tế, lập phiếu thu và đối chiếu chính xác thông tin khách hàng.
                </p>
            </div>
        </div>
        <span class="lux-badge-gold px-3.5 py-1.5 rounded-full text-xs font-bold lux-tabular w-fit shrink-0">
            {{ $payments->total() }} Giao Dịch
        </span>
    </div>

    <!-- Bảng danh sách giao dịch thanh toán và phiếu thu -->
    <div class="lux-table-wrap">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr>
                        <th class="p-4">Mã Phiếu</th>
                        <th class="p-4">Khách Hàng</th>
                        <th class="p-4">Loại Giao Dịch</th>
                        <th class="p-4">Số Tiền</th>
                        <th class="p-4">Phương Thức</th>
                        <th class="p-4">Trạng Thái</th>
                        <th class="p-4 text-right">Xử Lý</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td class="p-4 font-mono font-bold text-amber-400 lux-tabular">{{ $payment->payment_code }}</td>
                            <td class="p-4">
                                <p class="font-bold text-white">{{ $payment->customer->user->full_name }}</p>
                                <p class="text-[11px] text-zinc-400 font-mono lux-tabular mt-0.5">{{ $payment->customer->user->phone ?: $payment->customer->user->email }}</p>
                            </td>
                            <td class="p-4 text-zinc-300 font-medium">
                                {{ $payment->reservation_id ? 'Đặt cọc giữ xe' : 'Thanh toán đơn hàng' }}
                            </td>
                            <td class="p-4 font-bold text-white lux-tabular">{{ number_format($payment->amount, 0, ',', '.') }} VNĐ</td>
                            <td class="p-4 text-zinc-300">
                                <span class="lux-chip text-[10px]">{{ $payment->payment_method }}</span>
                                @if(data_get($payment->gateway_response, 'cash_office.city'))
                                    <p class="text-amber-400 text-[11px] font-semibold mt-1">
                                        <i class="fa-solid fa-location-dot mr-1 text-[10px]"></i>{{ data_get($payment->gateway_response, 'cash_office.city') }}
                                    </p>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="{{ $payment->status === 'SUCCESS' ? 'lux-badge-emerald' : 'lux-badge-gold' }}">
                                    <i class="fa-solid {{ $payment->status === 'SUCCESS' ? 'fa-circle-check' : 'fa-clock' }} text-[9px]"></i>
                                    {{ $payment->status === 'SUCCESS' ? 'Đã thanh toán' : 'Chờ thu tiền' }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                @if($payment->status === 'PENDING')
                                    <form action="{{ route('admin.payments.confirm', $payment) }}" method="POST"
                                        onsubmit="return confirm('Xác nhận đã thu đủ {{ number_format($payment->amount, 0, ',', '.') }} VNĐ bằng tiền mặt?')">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="lux-btn-gold px-4 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-check"></i>
                                            <span>Đã Thu Tiền</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-zinc-400 font-mono text-[11px] lux-tabular">{{ optional($payment->paid_at)->format('d/m/Y H:i') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-cash-register text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                                Chưa có giao dịch thanh toán nào được ghi nhận.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($payments->hasPages())
            <div class="p-4 border-t border-white/10">{{ $payments->links() }}</div>
        @endif
    </div>
</div>
@endsection
