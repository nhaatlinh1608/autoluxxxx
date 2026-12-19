{{-- =======================================================================
     TRANG TỔNG QUAN QUẢN TRỊ (ADMIN DASHBOARD)
     Controller: Admin\DashboardController@index
     Chức năng: Hiển thị chỉ số KPI doanh thu/kho xe, biểu đồ doanh thu 6 tháng
                (ApexCharts hỗ trợ Dark/Light), danh sách việc cần xử lý,
                giao dịch hợp đồng mới nhất và nhật ký hoạt động gần đây.
     ======================================================================= --}}
@extends('layouts.admin')

@section('title', 'Tổng Quan Quản Trị – AutoLux')
@section('page_title', 'Tổng Quan Kinh Doanh')

@push('styles')
    {{-- CSS cục bộ riêng cho các huy hiệu icon KPI, hàng tác vụ ưu tiên và cột dự phòng --}}
    <style>
        .dash-medallion {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
            border: 1px solid rgba(255, 244, 204, 0.16);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.16);
        }
        .dash-medallion--gold {
            background: linear-gradient(135deg, rgba(243, 217, 139, 0.22), rgba(212, 175, 55, 0.08));
            color: #F3D98B;
            border-color: rgba(212, 175, 55, 0.35);
        }
        .dash-medallion--sapphire {
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.2), rgba(14, 165, 233, 0.07));
            color: #38BDF8;
            border-color: rgba(56, 189, 248, 0.3);
        }
        .dash-medallion--emerald {
            background: linear-gradient(135deg, rgba(52, 211, 153, 0.2), rgba(16, 185, 129, 0.07));
            color: #34D399;
            border-color: rgba(52, 211, 153, 0.3);
        }
        .dash-medallion--ruby {
            background: linear-gradient(135deg, rgba(251, 113, 133, 0.22), rgba(244, 63, 94, 0.07));
            color: #FB7185;
            border-color: rgba(251, 113, 133, 0.32);
        }
        .dash-medallion--platinum {
            background: linear-gradient(135deg, rgba(226, 232, 240, 0.16), rgba(148, 163, 184, 0.06));
            color: #E2E8F0;
            border-color: rgba(226, 232, 240, 0.22);
        }
        html.light .dash-medallion--gold {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.18), rgba(166, 124, 35, 0.08));
            color: #9A7218;
        }
        html.light .dash-medallion--sapphire {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.14), rgba(2, 132, 199, 0.05));
            color: #0284C7;
        }
        html.light .dash-medallion--emerald {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.14), rgba(5, 150, 105, 0.05));
            color: #059669;
        }
        html.light .dash-medallion--ruby {
            background: linear-gradient(135deg, rgba(244, 63, 94, 0.14), rgba(225, 29, 72, 0.05));
            color: #E11D48;
        }
        html.light .dash-medallion--platinum {
            background: linear-gradient(135deg, rgba(100, 116, 139, 0.14), rgba(71, 85, 105, 0.05));
            color: #475569;
            border-color: rgba(100, 116, 139, 0.22);
        }
        .dash-queue-row {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.9rem 0.75rem;
            border-radius: 14px;
            transition: background-color 0.22s ease, transform 0.22s ease;
        }
        .dash-queue-row:hover {
            background: rgba(212, 175, 55, 0.07);
            transform: translateX(3px);
        }
        html.light .dash-queue-row:hover {
            background: rgba(180, 140, 50, 0.09);
        }
        .dash-bar-pillar {
            background: linear-gradient(180deg, #F59E0B 0%, #D97706 100%);
        }
        .dash-chart-tooltip {
            padding: 0.55rem 0.8rem;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            backdrop-filter: blur(12px);
        }
    </style>
@endpush

@section('content')
    @php
        // Tổng hợp số liệu phục vụ hiển thị KPI:
        // - $maxRevenue: giá trị lớn nhất trong 6 tháng (dùng chia tỷ lệ chiều cao biểu đồ cột dự phòng, tránh chia cho 0)
        // - $revenueCompact: rút gọn doanh thu sang đơn vị "tỷ" nếu >= 1 tỷ VNĐ để hiển thị gọn trên thẻ KPI
        $maxRevenue = max(1, (float) collect($monthlyRevenue)->max());
        $revenueCompact = $totalRevenue >= 1000000000
            ? number_format($totalRevenue / 1000000000, 1, ',', '.') . ' tỷ'
            : number_format($totalRevenue, 0, ',', '.') . ' VNĐ';
    @endphp

    <div class="admin-dashboard mx-auto max-w-[1600px] space-y-6">
        {{-- 1. Khung tiêu đề điều hành & nhóm nút lối tắt tác vụ quản trị nhanh --}}
        <section class="lux-admin-card lux-glass-gold p-5 sm:p-6" data-lux-card data-reveal>
            <div class="flex flex-col gap-4 lg:flex-row justify-between items-start sm:items-center">
                <div class="space-y-1.5">
                    <span class="lux-eyebrow">
                        <i class="fa-solid fa-chart-pie mr-1.5"></i> TRANG QUẢN TRỊ HỆ THỐNG
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black font-heading text-white tracking-tight">
                        Tổng Quan <span class="lux-text-foil">Hoạt Động Showroom</span>
                    </h2>
                    <p class="text-xs text-zinc-400">
                        Theo dõi doanh thu, tình trạng kho xe và các công việc cần nhân viên xử lý trong hệ thống.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="lux-badge-emerald inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-semibold">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        Cập nhật {{ now()->format('H:i · d/m/Y') }}
                    </span>
                    <a href="{{ route('admin.vehicles.create') }}"
                        class="lux-btn-gold px-4 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-2">
                        <i class="fa-solid fa-plus text-[11px]"></i>
                        <span>Nhập Xe Mới</span>
                    </a>
                    <a href="{{ route('admin.orders.index') }}"
                        class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-receipt text-amber-400 text-[11px]"></i>
                        <span>Hợp Đồng</span>
                    </a>
                    <a href="{{ route('admin.chat.index') }}"
                        class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-headset text-amber-400 text-[11px]"></i>
                        <span>Chat Hỗ Trợ</span>
                        @if($waitingChats > 0)
                            <span class="lux-badge-ruby px-1.5 py-0.5 rounded-full text-[10px] font-bold">{{ $waitingChats }}</span>
                        @endif
                    </a>
                </div>
            </div>
        </section>

        {{-- 2. Hàng 4 thẻ KPI tổng hợp (dùng data-count-to để chạy hiệu ứng đếm số mượt) --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4" data-reveal-group>
            <article data-reveal-item data-lux-card class="lux-kpi-card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="lux-eyebrow text-[10px]">Doanh Thu Thực Thu</p>
                        <p class="mt-2 truncate text-2xl sm:text-3xl font-black font-heading lux-text-foil lux-tabular"
                            title="{{ number_format($totalRevenue, 0, ',', '.') }} VNĐ">{{ $revenueCompact }}</p>
                    </div>
                    <span class="dash-medallion dash-medallion--gold">
                        <i class="fa-solid fa-coins text-base"></i>
                    </span>
                </div>
                <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between text-[11px] text-zinc-400">
                    <span>Từ hợp đồng đã thanh toán</span>
                    <span class="text-amber-400 font-semibold lux-tabular">VNĐ</span>
                </div>
            </article>

            <article data-reveal-item data-lux-card class="lux-kpi-card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="lux-eyebrow text-[10px]">Tổng Hợp Đồng</p>
                        <p class="mt-2 text-2xl sm:text-3xl font-black font-heading text-white lux-tabular"
                            data-count-to="{{ $totalOrders }}">{{ number_format($totalOrders) }}</p>
                    </div>
                    <span class="dash-medallion dash-medallion--sapphire">
                        <i class="fa-regular fa-file-lines text-base"></i>
                    </span>
                </div>
                <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between text-[11px] text-zinc-400">
                    <span>Đơn mua xe toàn hệ thống</span>
                    <a href="{{ route('admin.orders.index') }}" class="text-sky-400 hover:text-amber-400 font-semibold">Chi tiết &rarr;</a>
                </div>
            </article>

            <article data-reveal-item data-lux-card class="lux-kpi-card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="lux-eyebrow text-[10px]">Xe Sẵn Sàng Giao</p>
                        <p class="mt-2 text-2xl sm:text-3xl font-black font-heading text-white lux-tabular"
                            data-count-to="{{ $vehiclesInStock }}">{{ number_format($vehiclesInStock) }}</p>
                    </div>
                    <span class="dash-medallion dash-medallion--emerald">
                        <i class="fa-solid fa-car-side text-base"></i>
                    </span>
                </div>
                <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between text-[11px] text-zinc-400">
                    <span>Có thể tư vấn &amp; bàn giao ngay</span>
                    <a href="{{ route('admin.vehicles.index') }}" class="text-emerald-400 hover:text-amber-400 font-semibold">Kho xe &rarr;</a>
                </div>
            </article>

            <article data-reveal-item data-lux-card class="lux-kpi-card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="lux-eyebrow text-[10px]">Lái Thử Chờ Duyệt</p>
                        <p class="mt-2 text-2xl sm:text-3xl font-black font-heading {{ $pendingTestDrives > 0 ? 'text-rose-400' : 'text-white' }} lux-tabular"
                            data-count-to="{{ $pendingTestDrives }}">{{ number_format($pendingTestDrives) }}</p>
                    </div>
                    <span class="dash-medallion {{ $pendingTestDrives > 0 ? 'dash-medallion--ruby' : 'dash-medallion--platinum' }}">
                        <i class="fa-regular fa-calendar-check text-base"></i>
                    </span>
                </div>
                <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between text-[11px] text-zinc-400">
                    <span>Yêu cầu hẹn lái thử cần xử lý</span>
                    <a href="{{ route('admin.test-drives.index') }}" class="text-amber-400 hover:underline font-semibold">Xử lý &rarr;</a>
                </div>
            </article>
        </section>

        {{-- 3. Biểu đồ xu hướng doanh thu 6 tháng (trái) & danh sách đầu việc ưu tiên (phải) --}}
        <section class="grid grid-cols-1 gap-5 xl:grid-cols-3">
            <article class="lux-admin-card p-5 sm:p-6 xl:col-span-2" data-lux-card data-reveal>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-b border-white/10 pb-4">
                    <div>
                        <p class="lux-eyebrow text-[10px]">Hiệu Suất Tài Chính</p>
                        <h3 class="mt-1 text-base font-bold font-heading text-white">Xu Hướng Doanh Thu 6 Tháng Gần Nhất</h3>
                        <p class="mt-0.5 text-[11px] text-zinc-400">Đơn vị tính: Tỷ VNĐ · Tổng hợp từ các hợp đồng đã ghi nhận</p>
                    </div>
                    <a href="{{ route('admin.reports.index') }}"
                        class="lux-btn-crystal px-3.5 py-2 rounded-xl text-[11px] font-semibold inline-flex items-center gap-1.5 w-fit">
                        <span>Báo Cáo Chuyên Sâu</span>
                        <i class="fa-solid fa-arrow-right text-[10px] text-amber-400"></i>
                    </a>
                </div>

                {{-- Vùng mount biểu đồ vùng ApexCharts (sẽ được JS bỏ class hidden trước khi gọi render) --}}
                <div id="revenueApexChart" class="mt-4 w-full h-64 hidden"></div>

                {{-- Biểu đồ cột HTML/CSS dự phòng: tự động hiển thị nếu trình duyệt không tải được CDN ApexCharts --}}
                <div id="revenueChartFallback" class="relative mt-6 h-56 sm:h-64">
                    <div class="pointer-events-none absolute inset-0 flex flex-col justify-between pb-7">
                        @for($line = 0; $line < 4; $line++)
                            <span class="block border-t border-dashed border-white/10"></span>
                        @endfor
                    </div>
                    <div class="relative flex h-full items-end gap-2 sm:gap-4">
                        @foreach($monthlyRevenue as $month => $value)
                            @php $height = max(8, round(((float) $value / $maxRevenue) * 82)); @endphp
                            <div class="group flex h-full min-w-0 flex-1 flex-col items-center justify-end">
                                <span
                                    class="mb-2 hidden text-[10px] font-bold text-amber-400 lux-tabular group-hover:block sm:block">{{ number_format($value / 1000000000, 1, ',', '.') }}</span>
                                <div class="dash-bar-pillar w-full max-w-16 rounded-t-lg transition-all duration-300 group-hover:brightness-110"
                                    style="height: {{ $height }}%"></div>
                                <span class="mt-2 truncate text-[10px] text-zinc-400 sm:text-[11px] lux-tabular">{{ $month }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </article>

            {{-- Cột phải: Danh sách các đầu việc đang chờ xử lý (Chat Hỗ Trợ, CRM Lead, Hồ sơ khách) --}}
            <article class="lux-admin-card p-5 sm:p-6 flex flex-col justify-between" data-lux-card data-reveal>
                <div>
                    <div class="flex items-center justify-between border-b border-white/10 pb-4">
                        <div>
                            <p class="lux-eyebrow text-[10px]">Công Việc Hiện Tại</p>
                            <h3 class="mt-1 text-base font-bold font-heading text-white">Cần Xử Lý Ngay</h3>
                        </div>
                        <span class="dash-medallion dash-medallion--gold" style="width:36px;height:36px;border-radius:11px;">
                            <i class="fa-regular fa-bell text-sm"></i>
                        </span>
                    </div>

                    <div class="mt-4 space-y-2">
                        <a href="{{ route('admin.chat.index') }}" class="dash-queue-row">
                            <span class="dash-medallion {{ $waitingChats > 0 ? 'dash-medallion--ruby' : 'dash-medallion--sapphire' }}" style="width:36px;height:36px;border-radius:11px;">
                                <i class="fa-solid fa-headset text-xs"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-white">Khách Chờ Tư Vấn</p>
                                <p class="mt-0.5 text-[11px] text-zinc-400">Phiên chat cần nhân viên hỗ trợ</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold lux-tabular {{ $waitingChats > 0 ? 'lux-badge-ruby' : 'lux-badge-platinum' }}">
                                {{ $waitingChats }}
                            </span>
                        </a>

                        <a href="{{ route('admin.leads.index') }}" class="dash-queue-row">
                            <span class="dash-medallion dash-medallion--emerald" style="width:36px;height:36px;border-radius:11px;">
                                <i class="fa-solid fa-user-group text-xs"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-white">Khách Hàng Tiềm Năng</p>
                                <p class="mt-0.5 text-[11px] text-zinc-400">Đang trong phễu chăm sóc CRM</p>
                            </div>
                            <span class="lux-badge-emerald px-2.5 py-1 rounded-full text-[11px] font-bold lux-tabular">
                                {{ $activeLeads }}
                            </span>
                        </a>

                        <a href="{{ route('admin.users.index') }}" class="dash-queue-row">
                            <span class="dash-medallion dash-medallion--gold" style="width:36px;height:36px;border-radius:11px;">
                                <i class="fa-solid fa-gem text-xs"></i>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-bold text-white">Hồ Sơ Khách Hàng</p>
                                <p class="mt-0.5 text-[11px] text-zinc-400">Tài khoản định danh toàn hệ thống</p>
                            </div>
                            <span class="lux-badge-gold px-2.5 py-1 rounded-full text-[11px] font-bold lux-tabular">
                                {{ $totalCustomers }}
                            </span>
                        </a>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-white/10 grid grid-cols-2 gap-2">
                    <a href="{{ route('admin.payments.index') }}"
                        class="lux-btn-crystal py-2 px-3 rounded-xl text-[11px] font-semibold text-center">
                        <i class="fa-solid fa-cash-register text-amber-400 mr-1"></i> Thu Tiền Mặt
                    </a>
                    <a href="{{ route('admin.deliveries.index') }}"
                        class="lux-btn-crystal py-2 px-3 rounded-xl text-[11px] font-semibold text-center">
                        <i class="fa-solid fa-truck-ramp-box text-amber-400 mr-1"></i> Lịch Giao Xe
                    </a>
                </div>
            </article>
        </section>

        {{-- 4. Bảng liệt kê các giao dịch hợp đồng mới nhất kèm huy hiệu màu theo trạng thái --}}
        <section class="lux-table-wrap" data-reveal>
            <div class="flex items-center justify-between gap-3 border-b border-white/10 px-5 py-4 sm:px-6">
                <div>
                    <p class="lux-eyebrow text-[10px]">Sổ Hợp Đồng</p>
                    <h3 class="mt-0.5 text-base font-bold font-heading text-white">Giao Dịch Mới Nhất</h3>
                </div>
                <a href="{{ route('admin.orders.index') }}"
                    class="lux-btn-crystal px-3.5 py-1.5 rounded-xl text-[11px] font-semibold inline-flex items-center gap-1.5">
                    <span>Xem Tất Cả</span>
                    <i class="fa-solid fa-arrow-right text-[10px] text-amber-400"></i>
                </a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="px-6 py-12 text-center">
                    <i class="fa-regular fa-file-lines text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                    <p class="text-xs text-zinc-400">Chưa có giao dịch hợp đồng nào được ghi nhận.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left text-xs">
                        <thead>
                            <tr>
                                <th class="px-6 py-3.5 font-bold uppercase text-[10px] tracking-wider">Mã Hợp Đồng</th>
                                <th class="px-4 py-3.5 font-bold uppercase text-[10px] tracking-wider">Khách Hàng</th>
                                <th class="px-4 py-3.5 font-bold uppercase text-[10px] tracking-wider">Mẫu Xe</th>
                                <th class="px-4 py-3.5 font-bold uppercase text-[10px] tracking-wider">Giá Trị</th>
                                <th class="px-4 py-3.5 font-bold uppercase text-[10px] tracking-wider">Đã Thanh Toán</th>
                                <th class="px-6 py-3.5 font-bold uppercase text-[10px] tracking-wider text-right">Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                                <tr class="transition-colors">
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                            class="font-mono font-bold text-amber-400 hover:underline lux-tabular">{{ $order->order_code }}</a>
                                    </td>
                                    <td class="px-4 py-4 font-semibold text-white">{{ $order->customer->user->full_name }}</td>
                                    <td class="max-w-64 truncate px-4 py-4 text-zinc-300" title="{{ $order->vehicle->title }}">
                                        {{ $order->vehicle->title }}
                                    </td>
                                    <td class="px-4 py-4 font-bold text-white lux-tabular">
                                        {{ number_format($order->total_amount, 0, ',', '.') }} ₫
                                    </td>
                                    <td class="px-4 py-4 font-semibold text-emerald-400 lux-tabular">
                                        {{ number_format($order->paid_amount, 0, ',', '.') }} ₫
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold
                                            @if($order->status === 'COMPLETED') lux-badge-emerald
                                            @elseif($order->status === 'PROCESSING') lux-badge-sapphire
                                            @elseif($order->status === 'CANCELLED') lux-badge-ruby
                                            @else lux-badge-gold @endif">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- 5. Luồng nhật ký kiểm toán gần đây (tối đa 6 thao tác hệ thống mới nhất) --}}
        <section class="lux-admin-card p-5 sm:p-6" data-reveal>
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-4">
                <div>
                    <p class="lux-eyebrow text-[10px]">An Toàn &amp; Kiểm Toán</p>
                    <h3 class="mt-0.5 text-base font-bold font-heading text-white">Hoạt Động Gần Đây</h3>
                </div>
                <a href="{{ route('admin.audit-logs.index') }}"
                    class="lux-btn-crystal px-3.5 py-1.5 rounded-xl text-[11px] font-semibold inline-flex items-center gap-1.5">
                    <span>Xem Nhật Ký</span>
                    <i class="fa-solid fa-arrow-right text-[10px] text-amber-400"></i>
                </a>
            </div>

            <div class="mt-3 divide-y divide-white/5">
                @forelse($recentLogs->take(6) as $log)
                    <div class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="h-2 w-2 shrink-0 rounded-full bg-amber-400"></span>
                            <p class="truncate text-xs text-zinc-300">
                                <span class="font-bold text-white">{{ $log->user->full_name ?? 'Hệ thống' }}</span>
                                <span class="px-1.5 text-zinc-500">·</span>
                                <span class="font-mono font-semibold text-amber-400">{{ $log->action }}</span>
                                <span class="ml-2 lux-chip px-2 py-0.5 rounded text-[10px] font-semibold">{{ $log->module }}</span>
                            </p>
                        </div>
                        <span class="pl-5 text-[11px] text-zinc-400 lux-tabular sm:pl-0">
                            {{ $log->created_at->format('H:i · d/m/Y') }}
                        </span>
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-zinc-400">
                        Chưa có hoạt động kiểm toán mới.
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    {{-- Thư viện biểu đồ ApexCharts vẽ đồ thị xu hướng doanh thu 6 tháng --}}
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.49.1/dist/apexcharts.min.js"></script>
    <script>
        // Khởi tạo biểu đồ xu hướng doanh thu 6 tháng với bảng màu Champagne Gold thích ứng cả Dark & Light Mode
        document.addEventListener('DOMContentLoaded', () => {
            const chartEl = document.getElementById('revenueApexChart');
            const fallbackEl = document.getElementById('revenueChartFallback');
            // Nếu thiếu vùng chứa hoặc không tải được ApexCharts thì giữ nguyên biểu đồ cột dự phòng
            if (!chartEl || typeof ApexCharts === 'undefined') return;

            // Nhận dữ liệu mảng tháng và doanh thu (quy đổi sang đơn vị tỷ VNĐ) từ Laravel Controller
            const labels = @json(array_keys($monthlyRevenue));
            const values = @json(collect($monthlyRevenue)->values()->map(fn($v) => round((float) $v / 1000000000, 2))->all());

            // Hàm trả về bộ màu trục, lưới, điểm đánh dấu và tooltip tương ứng chế độ Sáng/Tối hiện tại
            function getThemeOptions() {
                const isLight = document.documentElement.classList.contains('light');
                return {
                    mode: isLight ? 'light' : 'dark',
                    strokeColor: isLight ? '#D97706' : '#F59E0B',
                    markerBg: isLight ? '#FFFFFF' : '#111827',
                    markerStroke: isLight ? '#D97706' : '#F59E0B',
                    labelColor: isLight ? '#475569' : '#94A3B8',
                    gridColor: isLight ? 'rgba(15, 23, 42, 0.08)' : 'rgba(255, 255, 255, 0.08)',
                    opacityFrom: isLight ? 0.25 : 0.35,
                    opacityTo: 0.02,
                };
            }

            const t = getThemeOptions();
            // Khôi phục biểu đồ cột dự phòng nếu quá trình khởi tạo hoặc render ApexCharts gặp lỗi
            const showFallback = () => {
                chartEl.classList.add('hidden');
                if (fallbackEl) fallbackEl.classList.remove('hidden');
            };

            // Hiển thị vùng chứa biểu đồ TRƯỚC khi mount để ApexCharts đo đúng chiều rộng thực tế (tránh lỗi 0px)
            chartEl.classList.remove('hidden');
            if (fallbackEl) fallbackEl.classList.add('hidden');

            let chart;
            try {
                chart = new ApexCharts(chartEl, {
                    chart: {
                        type: 'area',
                        width: '100%',
                        height: 262,
                        toolbar: { show: false },
                        background: 'transparent',
                        fontFamily: 'Plus Jakarta Sans, sans-serif',
                        animations: {
                            enabled: true,
                            easing: 'easeinout',
                            speed: 520,
                        },
                    },
                    series: [{
                        name: 'Doanh thu (tỷ VNĐ)',
                        data: values,
                    }],
                    colors: [t.strokeColor],
                    stroke: {
                        curve: 'smooth',
                        width: 3,
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            type: 'vertical',
                            colorStops: [
                                { offset: 0, color: '#F3D98B', opacity: t.opacityFrom },
                                { offset: 55, color: '#D4AF37', opacity: t.opacityFrom * 0.45 },
                                { offset: 100, color: '#34D399', opacity: t.opacityTo },
                            ],
                        },
                    },
                    markers: {
                        size: 5,
                        colors: [t.markerBg],
                        strokeColors: t.markerStroke,
                        strokeWidth: 2.5,
                        hover: { size: 7 },
                    },
                    dataLabels: { enabled: false },
                    grid: {
                        borderColor: t.gridColor,
                        strokeDashArray: 4,
                        padding: { left: 10, right: 10, top: 6 },
                    },
                    xaxis: {
                        categories: labels,
                        axisBorder: { show: false },
                        axisTicks: { show: false },
                        labels: {
                            style: { colors: t.labelColor, fontSize: '11px', fontWeight: 600 },
                        },
                    },
                    yaxis: {
                        labels: {
                            style: { colors: t.labelColor, fontSize: '11px' },
                            formatter: (val) => val.toFixed(1) + ' tỷ',
                        },
                    },
                    tooltip: {
                        theme: t.mode,
                        x: { show: true },
                        y: {
                            formatter: (val) => val.toLocaleString('vi-VN', { maximumFractionDigits: 2 }) + ' tỷ VNĐ',
                        },
                    },
                });

                chart.render().catch(showFallback);
            } catch (_) {
                showFallback();
                return;
            }

            // Lắng nghe sự kiện đổi giao diện Sáng/Tối từ layout admin để cập nhật màu biểu đồ tức thì
            window.addEventListener('autolux:themechange', () => {
                const next = getThemeOptions();
                chart.updateOptions({
                    colors: [next.strokeColor],
                    markers: {
                        colors: [next.markerBg],
                        strokeColors: next.markerStroke,
                    },
                    fill: {
                        gradient: {
                            colorStops: [
                                { offset: 0, color: '#F3D98B', opacity: next.opacityFrom },
                                { offset: 55, color: '#D4AF37', opacity: next.opacityFrom * 0.45 },
                                { offset: 100, color: '#34D399', opacity: next.opacityTo },
                            ],
                        },
                    },
                    grid: { borderColor: next.gridColor },
                    xaxis: { labels: { style: { colors: next.labelColor } } },
                    yaxis: { labels: { style: { colors: next.labelColor } } },
                    tooltip: { theme: next.mode },
                }, false, false);
            });
        });
    </script>
@endpush
