@extends('layouts.admin')

@section('title', 'Chăm Sóc Lead #' . $lead->lead_code . ' – AutoLux CRM')
@section('page_title', 'Hồ Sơ Khách Hàng Tiềm Năng: ' . $lead->full_name)

@push('styles')
    <style>
        .crm-timeline {
            border-left: 2px solid rgba(212, 175, 55, 0.32);
        }
        .crm-timeline-dot {
            background: linear-gradient(135deg, #FFF2BF, #D4AF37);
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.55);
        }
    </style>
@endpush

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Thanh điều hướng quay lại danh sách CRM và mã Lead -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.leads.index') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-[10px] text-amber-400"></i>
            <span>Quay lại danh sách CRM</span>
        </a>
        <div class="flex items-center gap-2">
            <span class="lux-badge-gold px-3 py-1 rounded-full font-mono text-xs font-bold lux-tabular">
                Mã Lead: {{ $lead->lead_code }}
            </span>
            <span class="px-3 py-1 rounded-full text-[10px] font-bold
                @if($lead->status === 'WON') lux-badge-emerald
                @elseif($lead->status === 'LOST') lux-badge-platinum
                @elseif($lead->status === 'QUALIFIED') lux-badge-sapphire
                @else lux-badge-gold @endif">
                {{ $lead->status }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Cột trái: Cập nhật trạng thái và thông tin liên lạc (5 cột) -->
        <div class="lg:col-span-5 space-y-6">
            <div class="lux-admin-card p-6 space-y-4" data-lux-card>
                <div class="border-b border-white/10 pb-3">
                    <span class="lux-eyebrow text-[10px]">Tiến Độ Phễu CRM</span>
                    <h3 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider">
                        Thông Tin &amp; Giai Đoạn Bán Hàng
                    </h3>
                </div>

                <form action="{{ route('admin.leads.update_status', $lead->id) }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-zinc-300 font-semibold mb-1.5">Giai Đoạn Bán Hàng (CRM Stage) *</label>
                        <select name="status" class="lux-select w-full rounded-xl px-3.5 py-2.5">
                            <option value="NEW" {{ $lead->status === 'NEW' ? 'selected' : '' }}>NEW (Tiếp nhận ban đầu)</option>
                            <option value="CONTACTED" {{ $lead->status === 'CONTACTED' ? 'selected' : '' }}>CONTACTED (Đã kết nối điện thoại)</option>
                            <option value="QUALIFIED" {{ $lead->status === 'QUALIFIED' ? 'selected' : '' }}>QUALIFIED (Xác nhận nhu cầu &amp; tài chính)</option>
                            <option value="PROPOSAL" {{ $lead->status === 'PROPOSAL' ? 'selected' : '' }}>PROPOSAL (Đã gửi báo giá lăn bánh)</option>
                            <option value="NEGOTIATION" {{ $lead->status === 'NEGOTIATION' ? 'selected' : '' }}>NEGOTIATION (Đàm phán hợp đồng &amp; ưu đãi)</option>
                            <option value="WON" {{ $lead->status === 'WON' ? 'selected' : '' }}>WON (Chốt đơn mua xe thành công)</option>
                            <option value="LOST" {{ $lead->status === 'LOST' ? 'selected' : '' }}>LOST (Không mua / Hủy nhu cầu)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-zinc-300 font-semibold mb-1.5">Mức Độ Ưu Tiên *</label>
                        <select name="priority" class="lux-select w-full rounded-xl px-3.5 py-2.5">
                            <option value="LOW" {{ $lead->priority === 'LOW' ? 'selected' : '' }}>Thấp</option>
                            <option value="MEDIUM" {{ $lead->priority === 'MEDIUM' ? 'selected' : '' }}>Trung bình</option>
                            <option value="HIGH" {{ $lead->priority === 'HIGH' ? 'selected' : '' }}>Cao</option>
                            <option value="URGENT" {{ $lead->priority === 'URGENT' ? 'selected' : '' }}>Khẩn cấp VIP</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-zinc-300 font-semibold mb-1.5">Phân Bổ Cho Tư Vấn Viên</label>
                        <select name="assigned_employee_id" class="lux-select w-full rounded-xl px-3.5 py-2.5">
                            <option value="">-- Chọn nhân viên phụ trách --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ $lead->assigned_employee_id == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->user->full_name }} ({{ $emp->department }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-zinc-300 font-semibold mb-1.5">Ghi Chú Tiến Độ</label>
                        <textarea name="notes" rows="3" class="lux-textarea">{{ $lead->notes }}</textarea>
                    </div>

                    <button type="submit" class="lux-btn-gold w-full py-2.5 rounded-xl font-bold">
                        <i class="fa-solid fa-floppy-disk mr-1.5"></i> Lưu Cập Nhật CRM
                    </button>
                </form>
            </div>

            <!-- Hộp thông tin liên lạc khách hàng -->
            <div class="lux-admin-card lux-glass-gold p-6 space-y-3 text-xs" data-lux-card>
                <span class="lux-eyebrow text-[10px]">Hồ Sơ Liên Hệ</span>
                <p class="text-white font-black font-heading text-base">{{ $lead->full_name }}</p>
                <div class="space-y-2 pt-2 border-t border-white/10">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-zinc-400">Điện thoại:</span>
                        <strong class="text-amber-400 font-mono lux-tabular">{{ $lead->phone }}</strong>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-zinc-400">Email:</span>
                        <span class="text-zinc-200">{{ $lead->email ?? 'Chưa cập nhật' }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-zinc-400">Nguồn khách:</span>
                        <span class="lux-chip px-2 py-0.5 rounded-full text-[10px] font-semibold">{{ $lead->source }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-zinc-400">Ngân sách dự kiến:</span>
                        <strong class="text-white lux-tabular">{{ $lead->estimated_budget ? number_format($lead->estimated_budget, 0, ',', '.') . ' VNĐ' : 'N/A' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cột phải: Ghi nhận chăm sóc mới và lịch sử tương tác (7 cột) -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Biểu mẫu ghi nhận hoạt động chăm sóc khách hàng -->
            <div class="lux-admin-card p-6 space-y-4 text-xs" data-lux-card>
                <div class="border-b border-white/10 pb-3">
                    <span class="lux-eyebrow text-[10px]">Hoạt Động Chăm Sóc</span>
                    <h3 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-amber-400"></i> Ghi Nhận Lịch Sử Tương Tác
                    </h3>
                </div>

                <form action="{{ route('admin.leads.add_activity', $lead->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-zinc-300 font-semibold mb-1.5">Loại Tương Tác *</label>
                            <select name="activity_type" required class="lux-select w-full rounded-xl px-3.5 py-2.5">
                                <option value="CALL">Cuộc gọi tư vấn (Call)</option>
                                <option value="MEETING">Gặp trực tiếp tại showroom</option>
                                <option value="TEST_DRIVE">Lái thử xe</option>
                                <option value="EMAIL">Gửi email báo giá</option>
                                <option value="NOTE">Ghi chú quan trọng</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-zinc-300 font-semibold mb-1.5">Thời Gian Tương Tác *</label>
                            <input type="datetime-local" name="interaction_date" value="{{ date('Y-m-d\TH:i') }}" required
                                class="lux-input w-full rounded-xl px-3.5 py-2.5">
                        </div>
                    </div>

                    <div>
                        <label class="block text-zinc-300 font-semibold mb-1.5">Tiêu Đề Tóm Tắt *</label>
                        <input type="text" name="summary" placeholder="VD: Khách yêu cầu màu đỏ, hẹn ngày mai xem xe..." required
                            class="lux-input w-full rounded-xl px-3.5 py-2.5">
                    </div>

                    <div>
                        <label class="block text-zinc-300 font-semibold mb-1.5">Chi Tiết Tương Tác &amp; Phản Hồi Của Khách</label>
                        <textarea name="details" rows="2" class="lux-textarea" placeholder="Nội dung thảo luận chi tiết..."></textarea>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 pt-2">
                        <div class="flex-1">
                            <label class="block text-zinc-400 text-[10px] font-semibold mb-1">Lịch Hẹn Kế Tiếp (Follow-up)</label>
                            <input type="datetime-local" name="next_follow_up" class="lux-input">
                        </div>
                        <button type="submit" class="lux-btn-gold px-6 py-2.5 rounded-xl font-bold shrink-0">
                            <i class="fa-solid fa-plus mr-1.5"></i> Lưu Nhật Ký
                        </button>
                    </div>
                </form>
            </div>

            <!-- Dòng thời gian lịch sử tương tác -->
            <div class="lux-admin-card p-6 space-y-4">
                <div class="border-b border-white/10 pb-3">
                    <span class="lux-eyebrow text-[10px]">Dòng Thời Gian</span>
                    <h4 class="mt-0.5 text-sm font-bold text-white uppercase tracking-wider">Lịch Sử Tương Tác</h4>
                </div>
                @if($lead->activities->isEmpty())
                    <div class="lux-empty-state py-6 text-center text-xs text-zinc-400 italic">
                        Chưa có lịch sử chăm sóc nào được ghi nhận.
                    </div>
                @else
                    <div class="crm-timeline space-y-5 relative ml-3 pl-4">
                        @foreach($lead->activities as $act)
                            <div class="relative text-xs">
                                <span class="crm-timeline-dot absolute -left-[23px] top-0 w-3 h-3 rounded-full"></span>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="lux-badge-gold px-2.5 py-0.5 rounded-full text-[9px] font-bold">
                                        {{ $act->activity_type }}
                                    </span>
                                    <span class="text-[10px] text-zinc-400 lux-tabular">{{ $act->interaction_date->format('H:i · d/m/Y') }}</span>
                                </div>
                                <h5 class="font-bold text-white mt-1.5">{{ $act->summary }}</h5>
                                @if($act->details)
                                    <p class="text-zinc-400 mt-1 leading-relaxed">{{ $act->details }}</p>
                                @endif
                                <p class="text-[10px] text-zinc-500 mt-1.5">
                                    <i class="fa-solid fa-user-pen text-amber-400 opacity-70 mr-1"></i>
                                    Người ghi nhận: <span class="text-zinc-300 font-semibold">{{ $act->employee->user->full_name ?? 'Nhân Viên' }}</span>
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
