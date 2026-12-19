@extends('layouts.admin')

@section('title', 'CRM Khách Hàng Tiềm Năng – AutoLux Admin')
@section('page_title', 'CRM – Quản Lý Phễu Bán Hàng & Chăm Sóc Khách Hàng')

@section('content')
<div class="space-y-6 max-w-[1600px] mx-auto">
    <!-- Đầu trang CRM -->
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div>
            <span class="lux-eyebrow"><i class="fa-solid fa-users-viewfinder mr-1.5"></i> Quản Trị Quan Hệ Khách Hàng</span>
            <h2 class="mt-1 text-2xl font-black font-heading text-white">
                CRM <span class="lux-text-foil font-editorial italic">Khách Hàng Tiềm Năng</span>
            </h2>
            <p class="mt-1 text-xs text-zinc-400">Theo dõi từng giai đoạn chăm sóc, ngân sách dự kiến và phân bổ tư vấn viên VIP.</p>
        </div>
        <span class="lux-badge-gold px-3.5 py-1.5 rounded-full text-xs font-bold lux-tabular w-fit">
            <i class="fa-solid fa-filter mr-1.5 text-[10px]"></i>
            {{ $leads->total() }} Hồ Sơ Lead
        </span>
    </div>

    <!-- Thanh bộ lọc khách hàng tiềm năng -->
    <form action="{{ route('admin.leads.index') }}" method="GET" class="lux-filter-dock flex flex-wrap items-center gap-3 p-4 rounded-2xl">
        <div class="flex-1" style="min-width: 220px;">
            <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tên khách, SĐT, mã lead..."
                class="lux-input">
        </div>

        <div style="min-width: 210px;">
            <select name="status" class="lux-select">
                <option value="">Tất cả giai đoạn (Stage)</option>
                <option value="NEW" {{ request('status') === 'NEW' ? 'selected' : '' }}>Mới tiếp nhận (New)</option>
                <option value="CONTACTED" {{ request('status') === 'CONTACTED' ? 'selected' : '' }}>Đã liên hệ (Contacted)</option>
                <option value="QUALIFIED" {{ request('status') === 'QUALIFIED' ? 'selected' : '' }}>Tiềm năng cao (Qualified)</option>
                <option value="PROPOSAL" {{ request('status') === 'PROPOSAL' ? 'selected' : '' }}>Đã gửi báo giá (Proposal)</option>
                <option value="NEGOTIATION" {{ request('status') === 'NEGOTIATION' ? 'selected' : '' }}>Đang đàm phán (Negotiation)</option>
                <option value="WON" {{ request('status') === 'WON' ? 'selected' : '' }}>Thành công (Won)</option>
                <option value="LOST" {{ request('status') === 'LOST' ? 'selected' : '' }}>Thất bại (Lost)</option>
            </select>
        </div>

        <div style="min-width: 175px;">
            <select name="priority" class="lux-select">
                <option value="">Tất cả mức ưu tiên</option>
                <option value="LOW" {{ request('priority') === 'LOW' ? 'selected' : '' }}>Thấp</option>
                <option value="MEDIUM" {{ request('priority') === 'MEDIUM' ? 'selected' : '' }}>Trung bình</option>
                <option value="HIGH" {{ request('priority') === 'HIGH' ? 'selected' : '' }}>Cao</option>
                <option value="URGENT" {{ request('priority') === 'URGENT' ? 'selected' : '' }}>Khẩn cấp VIP</option>
            </select>
        </div>

        <button type="submit" class="lux-btn-gold px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
            <i class="fa-solid fa-magnifying-glass text-[10px]"></i>
            <span>Lọc Lead</span>
        </button>
        @if(request()->hasAny(['keyword', 'status', 'priority']))
            <a href="{{ route('admin.leads.index') }}" class="lux-btn-crystal px-3.5 py-2.5 rounded-xl text-xs font-semibold">Xóa lọc</a>
        @endif
    </form>

    <!-- Bảng danh sách khách hàng tiềm năng (CRM) -->
    <div class="lux-table-wrap">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr>
                        <th class="p-3.5">Mã Lead</th>
                        <th class="p-3.5">Khách Hàng</th>
                        <th class="p-3.5">Số Điện Thoại</th>
                        <th class="p-3.5">Xe Quan Tâm</th>
                        <th class="p-3.5">Ngân Sách Dự Kiến</th>
                        <th class="p-3.5">Ưu Tiên</th>
                        <th class="p-3.5">Trạng Thái CRM</th>
                        <th class="p-3.5">Chuyên Viên Tư Vấn</th>
                        <th class="p-3.5 text-right">Chi Tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        <tr>
                            <td class="p-3.5 font-mono font-bold text-amber-400 lux-tabular">{{ $lead->lead_code }}</td>
                            <td class="p-3.5 font-bold text-white">{{ $lead->full_name }}</td>
                            <td class="p-3.5 text-zinc-300 font-mono lux-tabular">{{ $lead->phone }}</td>
                            <td class="p-3.5 text-zinc-300">{{ $lead->preferredVariant->variant_name ?? 'Chưa xác định' }}</td>
                            <td class="p-3.5 font-bold text-white lux-tabular">
                                {{ $lead->estimated_budget ? number_format($lead->estimated_budget, 0, ',', '.') . ' đ' : 'N/A' }}
                            </td>
                            <td class="p-3.5">
                                <span class="
                                    @if($lead->priority === 'URGENT') lux-badge-ruby
                                    @elseif($lead->priority === 'HIGH') lux-badge-gold
                                    @else lux-badge-platinum @endif">
                                    {{ $lead->priority }}
                                </span>
                            </td>
                            <td class="p-3.5">
                                <span class="
                                    @if($lead->status === 'WON') lux-badge-emerald
                                    @elseif($lead->status === 'LOST') lux-badge-platinum
                                    @elseif($lead->status === 'QUALIFIED') lux-badge-sapphire
                                    @else lux-badge-gold @endif">
                                    {{ $lead->status }}
                                </span>
                            </td>
                            <td class="p-3.5 text-zinc-300">{{ $lead->assignedEmployee->user->full_name ?? 'Chưa phân bổ' }}</td>
                            <td class="p-3.5 text-right">
                                <a href="{{ route('admin.leads.show', $lead->id) }}"
                                    class="lux-btn-crystal px-3 py-1.5 rounded-xl text-[11px] font-semibold inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-user-check text-amber-400 text-[10px]"></i>
                                    <span>Chăm Sóc</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-users-viewfinder text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                                Chưa tìm thấy khách hàng tiềm năng nào phù hợp bộ lọc.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Phân trang -->
    <div>
        {{ $leads->links() }}
    </div>
</div>
@endsection
