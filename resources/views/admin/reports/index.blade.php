@extends('layouts.admin')

@section('title', 'Báo Cáo Doanh Thu & Phân Tích – AutoLux Admin')
@section('page_title', 'Báo Cáo Doanh Thu & Phân Tích Kinh Doanh Toàn Hệ Thống')

@push('styles')
    <style>
        .rep-track {
            width: 100%;
            height: 11px;
            border-radius: 9999px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 244, 204, 0.08);
        }
        html.light .rep-track {
            background: rgba(15, 23, 42, 0.07);
            border-color: rgba(180, 140, 50, 0.16);
        }
        .rep-bar-gold {
            background: linear-gradient(90deg, #A67C23 0%, #D4AF37 55%, #FFF2BF 100%);
            box-shadow: 0 0 14px rgba(212, 175, 55, 0.42);
        }
        .rep-bar-champagne {
            background: linear-gradient(90deg, #B8891F 0%, #E7C86E 100%);
        }
        .rep-bar-sapphire {
            background: linear-gradient(90deg, #0284C7 0%, #38BDF8 100%);
        }
        .rep-bar-emerald {
            background: linear-gradient(90deg, #059669 0%, #34D399 100%);
            box-shadow: 0 0 14px rgba(52, 211, 153, 0.35);
        }
        .rep-medallion {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(212, 175, 55, 0.32);
            background: linear-gradient(135deg, rgba(243, 217, 139, 0.2), rgba(212, 175, 55, 0.06));
            color: #F3D98B;
        }
        html.light .rep-medallion {
            background: linear-gradient(135deg, rgba(212, 175, 55, 0.18), rgba(166, 124, 35, 0.06));
            color: #9A7218;
        }
    </style>
@endpush

@section('content')
@php
    // Tính tỷ lệ phần trăm thực tế cho Phễu Chuyển Đổi (tránh chia cho 0 và không dùng độ rộng cứng)
    $fLeads = (int) ($funnel['leads'] ?? 0);
    $fTestDrives = (int) ($funnel['test_drives'] ?? 0);
    $fDeposits = (int) ($funnel['deposits'] ?? 0);
    $fOrders = (int) ($funnel['orders'] ?? 0);
    $fDelivered = (int) ($funnel['delivered'] ?? 0);

    $funnelMax = max(1, $fLeads, $fTestDrives, $fDeposits, $fOrders, $fDelivered);
    $funnelWidth = fn (int $count): int => $count > 0 ? max(8, min(100, (int) round(($count / $funnelMax) * 100))) : 0;
    $funnelRate = fn (int $num, int $den): string => $den > 0 ? number_format(min(999, ($num / $den) * 100), 0) . '%' : '0%';

    $funnelStages = [
        [
            'label' => '1. Khách Hàng Tiềm Năng (Leads)',
            'count' => $fLeads,
            'rate' => '100%',
            'width' => $funnelWidth($fLeads),
            'bar' => 'rep-bar-gold',
        ],
        [
            'label' => '2. Trải Nghiệm Lái Thử (Test Drive)',
            'count' => $fTestDrives,
            'rate' => $funnelRate($fTestDrives, $fLeads),
            'width' => $funnelWidth($fTestDrives),
            'bar' => 'rep-bar-champagne',
        ],
        [
            'label' => '3. Đặt Cọc Giữ Xe (Reservations)',
            'count' => $fDeposits,
            'rate' => $funnelRate($fDeposits, $fTestDrives),
            'width' => $funnelWidth($fDeposits),
            'bar' => 'rep-bar-sapphire',
        ],
        [
            'label' => '4. Ký Hợp Đồng Mua Xe (Orders)',
            'count' => $fOrders,
            'rate' => $funnelRate($fOrders, $fDeposits),
            'width' => $funnelWidth($fOrders),
            'bar' => 'rep-bar-emerald',
        ],
        [
            'label' => '5. Bàn Giao Thành Công (Delivered)',
            'count' => $fDelivered,
            'rate' => $funnelRate($fDelivered, $fOrders),
            'width' => $funnelWidth($fDelivered),
            'bar' => 'rep-bar-emerald',
        ],
    ];

    $brandMax = max(1, (float) collect($revenueByBrand)->max());
    $brandTotal = max(1, (float) collect($revenueByBrand)->sum());
@endphp

<div class="space-y-6 max-w-[1600px] mx-auto">
    <!-- Đầu trang báo cáo tài chính & quản trị -->
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div>
            <span class="lux-eyebrow"><i class="fa-solid fa-chart-line mr-1.5"></i> Phân Tích Kinh Doanh</span>
            <h2 class="mt-1 text-2xl font-black font-heading text-white">
                Báo Cáo <span class="lux-text-foil font-editorial italic">Doanh Thu &amp; Hiệu Suất</span>
            </h2>
            <p class="mt-1 text-xs text-zinc-400">Tổng hợp phễu chuyển đổi khách hàng, tỷ trọng thương hiệu và bảng xếp hạng chi nhánh.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="lux-btn-crystal px-4 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2 w-fit">
            <i class="fa-solid fa-arrow-left text-[10px] text-amber-400"></i>
            <span>Về Tổng Quan KPI</span>
        </a>
    </div>

    <!-- Các chỉ số tổng hợp doanh thu và vận hành -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" data-reveal-group>
        <div class="lux-kpi-card p-5" data-lux-card data-reveal-item>
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <span class="lux-eyebrow text-[10px]">Tổng Giá Trị Hợp Đồng</span>
                    <p class="text-xl sm:text-2xl font-black font-heading lux-text-foil lux-tabular mt-2 truncate" title="{{ number_format($totalSales, 0, ',', '.') }} VNĐ">
                        {{ number_format($totalSales, 0, ',', '.') }} <span class="text-xs font-semibold">VNĐ</span>
                    </p>
                </div>
                <span class="rep-medallion shrink-0"><i class="fa-solid fa-file-invoice-dollar"></i></span>
            </div>
        </div>

        <div class="lux-kpi-card p-5" data-lux-card data-reveal-item>
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <span class="lux-eyebrow text-[10px]">Doanh Số Đã Thu Tiền</span>
                    <p class="text-xl sm:text-2xl font-black font-heading text-emerald-400 lux-tabular mt-2 truncate" title="{{ number_format($totalCollected, 0, ',', '.') }} VNĐ">
                        {{ number_format($totalCollected, 0, ',', '.') }} <span class="text-xs font-semibold">VNĐ</span>
                    </p>
                </div>
                <span class="rep-medallion shrink-0"><i class="fa-solid fa-coins"></i></span>
            </div>
        </div>

        <div class="lux-kpi-card p-5" data-lux-card data-reveal-item>
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <span class="lux-eyebrow text-[10px]">Xe Đã Giao Tới Khách</span>
                    <p class="text-2xl font-black font-heading text-white lux-tabular mt-2">
                        {{ number_format($totalDelivered) }} <span class="text-xs font-semibold text-zinc-400">Chiếc</span>
                    </p>
                </div>
                <span class="rep-medallion shrink-0"><i class="fa-solid fa-key"></i></span>
            </div>
        </div>

        <div class="lux-kpi-card p-5" data-lux-card data-reveal-item>
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <span class="lux-eyebrow text-[10px]">Lượt Trải Nghiệm Lái Thử</span>
                    <p class="text-2xl font-black font-heading text-sky-400 lux-tabular mt-2">
                        {{ number_format($fTestDrives) }} <span class="text-xs font-semibold text-zinc-400">Lượt</span>
                    </p>
                </div>
                <span class="rep-medallion shrink-0"><i class="fa-solid fa-gauge-high"></i></span>
            </div>
        </div>
    </div>

    <!-- Phễu chuyển đổi bán hàng & cơ cấu doanh thu theo thương hiệu -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Phễu chuyển đổi bán hàng (5 cột) -->
        <div class="lg:col-span-5 lux-admin-card p-6 space-y-5" data-lux-card>
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <div>
                    <span class="lux-eyebrow text-[10px]">Tỷ Lệ Chuyển Đổi Thực</span>
                    <h3 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-filter text-amber-400"></i> Phễu Bán Hàng (Funnel)
                    </h3>
                </div>
                <span class="lux-badge-gold px-2.5 py-1 rounded-full text-[10px] font-bold lux-tabular">5 Giai Đoạn</span>
            </div>

            <div class="space-y-4 text-xs">
                @foreach($funnelStages as $stage)
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="font-semibold text-zinc-200">{{ $stage['label'] }}</span>
                            <div class="flex items-center gap-2 shrink-0 lux-tabular">
                                <span class="font-bold text-white">{{ number_format($stage['count']) }}</span>
                                <span class="lux-chip px-2 py-0.5 rounded-full text-[10px] font-bold">{{ $stage['rate'] }}</span>
                            </div>
                        </div>
                        <div class="rep-track">
                            <div class="{{ $stage['bar'] }} h-full rounded-full transition-all duration-500"
                                style="width: {{ $stage['width'] }}%;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Cơ cấu doanh thu theo thương hiệu (7 cột) -->
        <div class="lg:col-span-7 lux-admin-card p-6 space-y-5" data-lux-card>
            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                <div>
                    <span class="lux-eyebrow text-[10px]">Tỷ Trọng Thương Hiệu</span>
                    <h3 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-chart-pie text-amber-400"></i> Cơ Cấu Doanh Thu Theo Hãng Xe
                    </h3>
                </div>
                <span class="lux-badge-platinum px-2.5 py-1 rounded-full text-[10px] font-bold lux-tabular">
                    {{ count($revenueByBrand) }} Thương Hiệu
                </span>
            </div>

            @if(empty($revenueByBrand))
                <div class="lux-empty-state py-10 text-center text-xs text-zinc-400">
                    Chưa có dữ liệu doanh thu theo thương hiệu.
                </div>
            @else
                <div class="space-y-4 text-xs">
                    @foreach($revenueByBrand as $brandName => $amount)
                        @php
                            $amt = (float) $amount;
                            $barPct = $amt > 0 ? max(8, min(100, (int) round(($amt / $brandMax) * 100))) : 0;
                            $sharePct = $amt > 0 ? number_format(($amt / $brandTotal) * 100, 1) : '0.0';
                        @endphp
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="font-bold text-white truncate">{{ $brandName }}</span>
                                    <span class="lux-chip px-2 py-0.5 rounded-full text-[10px] font-semibold lux-tabular">{{ $sharePct }}%</span>
                                </div>
                                <span class="text-amber-400 font-mono font-bold lux-tabular shrink-0">
                                    {{ number_format($amt, 0, ',', '.') }} VNĐ
                                </span>
                            </div>
                            <div class="rep-track" style="height: 9px;">
                                <div class="rep-bar-gold h-full rounded-full transition-all duration-500"
                                    style="width: {{ $barPct }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Bảng xếp hạng doanh số showroom và tư vấn viên -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Hiệu suất doanh số theo showroom chi nhánh -->
        <div class="lux-table-wrap">
            <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
                <div>
                    <span class="lux-eyebrow text-[10px]">Hiệu Suất Chi Nhánh</span>
                    <h3 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-building text-amber-400"></i> Doanh Số Theo Showroom
                    </h3>
                </div>
            </div>

            <div class="overflow-x-auto text-xs">
                <table class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="px-6 py-3">Showroom</th>
                            <th class="px-4 py-3">Số Xe Đã Bán</th>
                            <th class="px-6 py-3 text-right">Doanh Thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($showrooms as $s)
                            <tr>
                                <td class="px-6 py-3.5 font-bold text-white">{{ $s['name'] }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="lux-badge-platinum lux-tabular">{{ $s['sold_count'] }} xe</span>
                                </td>
                                <td class="px-6 py-3.5 text-right font-bold text-amber-400 lux-tabular">
                                    {{ number_format($s['revenue'], 0, ',', '.') }} VNĐ
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-6 text-center text-zinc-400">Chưa có dữ liệu doanh số showroom.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bảng vinh danh tư vấn viên xuất sắc -->
        <div class="lux-table-wrap">
            <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
                <div>
                    <span class="lux-eyebrow text-[10px]">Bảng Vinh Danh</span>
                    <h3 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-trophy text-amber-400"></i> Tư Vấn Viên Xuất Sắc
                    </h3>
                </div>
            </div>

            <div class="overflow-x-auto text-xs">
                <table class="w-full text-left">
                    <thead>
                        <tr>
                            <th class="px-6 py-3">Chuyên Viên</th>
                            <th class="px-4 py-3">Vị Trí</th>
                            <th class="px-4 py-3">Số HĐ</th>
                            <th class="px-6 py-3 text-right">Tổng Doanh Số</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($consultants as $c)
                            <tr>
                                <td class="px-6 py-3.5 font-bold text-white">{{ $c['name'] }}</td>
                                <td class="px-4 py-3.5 text-zinc-400 text-[11px]">{{ $c['position'] }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="lux-badge-gold lux-tabular">{{ $c['order_count'] }} HĐ</span>
                                </td>
                                <td class="px-6 py-3.5 text-right font-bold text-emerald-400 lux-tabular">
                                    {{ number_format($c['total_sales'], 0, ',', '.') }} VNĐ
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-6 text-center text-zinc-400">Chưa có dữ liệu tư vấn viên.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
