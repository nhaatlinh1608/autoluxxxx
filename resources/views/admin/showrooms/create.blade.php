@extends('layouts.admin')

@section('title', 'Thêm Showroom Mới – AutoLux Admin')
@section('page_title', 'Thêm Chi Nhánh Showroom Mới')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">
    <!-- Thanh điều hướng quay lại danh sách -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.showrooms.index') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-[10px] text-amber-400"></i>
            <span>Quay lại danh sách showroom</span>
        </a>
        <span class="lux-badge-gold px-3 py-1 rounded-full text-[10px] font-bold">Chi Nhánh Mới</span>
    </div>

    <!-- Biểu mẫu thêm chi nhánh showroom mới -->
    <div class="lux-admin-card p-6 sm:p-8 space-y-6" data-lux-card>
        <div class="border-b border-white/10 pb-4">
            <span class="lux-eyebrow text-[10px]">Mở Rộng Mạng Lưới</span>
            <h3 class="mt-1 text-xl font-black font-heading text-white">
                Thiết Lập <span class="lux-text-foil font-editorial italic">Showroom Flagship</span>
            </h3>
        </div>

        <form action="{{ route('admin.showrooms.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tên Showroom / Chi Nhánh <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="VD: AutoLux Saigon Riverside Flagship" required
                        class="lux-input w-full rounded-xl px-4 py-2.5 text-xs">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Mã Định Danh (Code) <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" placeholder="VD: SR-HCM-02" required
                        class="lux-input w-full rounded-xl px-4 py-2.5 text-xs uppercase font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Thành Phố / Tỉnh <span class="text-rose-500">*</span></label>
                    <input type="text" name="city" value="{{ old('city') }}" placeholder="VD: TP. Hồ Chí Minh, Hà Nội, Đà Nẵng..." required
                        class="lux-input w-full rounded-xl px-4 py-2.5 text-xs">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Địa Chỉ Chi Tiết (Hiển thị chân trang &amp; Google Map) <span class="text-rose-500">*</span></label>
                    <input type="text" name="address" value="{{ old('address') }}" placeholder="VD: Landmark 81, 720A Điện Biên Phủ, P. 22, Bình Thạnh" required
                        class="lux-input w-full rounded-xl px-4 py-2.5 text-xs">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Hotline Liên Hệ <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="VD: 028 3822 8899" required
                        class="lux-input w-full rounded-xl px-4 py-2.5 text-xs font-mono">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Email Chi Nhánh</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="VD: hcm.flagship@autolux.vn"
                        class="lux-input w-full rounded-xl px-4 py-2.5 text-xs">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Giờ Mở Cửa <span class="text-rose-500">*</span></label>
                    <input type="time" name="opening_time" value="{{ old('opening_time', '08:00') }}" required
                        class="lux-input w-full rounded-xl px-4 py-2.5 text-xs">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Giờ Đóng Cửa <span class="text-rose-500">*</span></label>
                    <input type="time" name="closing_time" value="{{ old('closing_time', '20:00') }}" required
                        class="lux-input w-full rounded-xl px-4 py-2.5 text-xs">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-300 mb-2">Trạng Thái Hoạt Động <span class="text-rose-500">*</span></label>
                    <div class="flex flex-wrap items-center gap-4">
                        <label class="lux-glass flex items-center gap-2.5 cursor-pointer px-4 py-2.5 rounded-xl">
                            <input type="radio" name="status" value="ACTIVE" checked class="accent-amber-500">
                            <span class="text-xs text-white font-semibold">Đang Hoạt Động (Hiển thị ngoài Footer &amp; Lái thử)</span>
                        </label>
                        <label class="lux-glass flex items-center gap-2.5 cursor-pointer px-4 py-2.5 rounded-xl">
                            <input type="radio" name="status" value="INACTIVE" class="accent-amber-500">
                            <span class="text-xs text-zinc-400">Tạm Ngừng / Bảo Trì</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-white/10 flex items-center justify-end gap-3">
                <a href="{{ route('admin.showrooms.index') }}" class="lux-btn-crystal px-5 py-2.5 rounded-xl text-xs font-semibold">Hủy Bỏ</a>
                <button type="submit" class="lux-btn-gold px-6 py-2.5 rounded-xl text-xs font-bold">
                    <i class="fa-solid fa-check mr-1.5"></i> Lưu &amp; Kích Hoạt Showroom
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
