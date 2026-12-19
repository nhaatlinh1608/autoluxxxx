{{-- =======================================================================
     BIỂU MẪU NHẬP XE MỚI VÀO KHO (CRUD CREATE)
     Controller: Admin\VehicleController@create / @store
     Chức năng: Nhập thông số xe (dòng xe, showroom, VIN 17 ký tự, mã kho,
                giá vốn/giá bán) và tải lên nhiều ảnh/video (multipart/form-data).
     ======================================================================= --}}
@extends('layouts.admin')

@section('title', 'Nhập Xe Mới Vào Kho – AutoLux Admin')
@section('page_title', 'Nhập Xe Mới Vào Kho & Hệ Thống Quản Lý')

@push('styles')
    {{-- CSS khung kéo/chọn tệp ảnh và video tương thích cả chế độ Tối và Sáng --}}
    <style>
        .veh-dropzone {
            border-radius: 1rem;
            border: 1px dashed rgba(212, 175, 55, 0.42);
            background: rgba(212, 175, 55, 0.06);
        }
        .veh-dropzone--video {
            border-color: rgba(56, 189, 248, 0.4);
            background: rgba(56, 189, 248, 0.06);
        }
        html.light .veh-dropzone {
            background: rgba(212, 175, 55, 0.08);
            border-color: rgba(180, 140, 50, 0.45);
        }
        html.light .veh-dropzone--video {
            background: rgba(14, 165, 233, 0.07);
            border-color: rgba(2, 132, 199, 0.35);
        }
    </style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto space-y-5">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.vehicles.index') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-[10px] text-amber-400"></i>
            <span>Quay lại danh sách kho xe</span>
        </a>
        <span class="lux-badge-gold px-3 py-1 rounded-full text-[10px] font-bold">Nhập Kho Mới</span>
    </div>

    <!-- Khung biểu mẫu nhập xe mới vào kho -->
    <div class="lux-admin-card p-6 sm:p-8 space-y-6" data-lux-card>
        <div class="border-b border-white/10 pb-4">
            <span class="lux-eyebrow text-[10px]">Hồ Sơ Tài Sản Mới</span>
            <h3 class="mt-1 text-xl font-black font-heading text-white flex items-center gap-2.5">
                <i class="fa-solid fa-plus text-amber-400 text-base"></i>
                <span>Thông Tin Xe <span class="lux-text-foil font-editorial italic">Nhập Kho</span></span>
            </h3>
        </div>

        {{-- Form gửi POST kèm enctype="multipart/form-data" để hỗ trợ upload nhiều ảnh & video lên server --}}
        <form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
            @csrf

            {{-- Nhóm 1: Khóa ngoại (Phiên bản xe, Showroom) và thông số định danh/giá bán --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Dòng Xe &amp; Phiên Bản (Variant) *</label>
                    <select name="car_variant_id" required class="lux-select w-full rounded-xl px-3.5 py-2.5">
                        @foreach($variants as $var)
                            <option value="{{ $var->id }}">{{ $var->model->brand->name }} {{ $var->model->name }} - {{ $var->variant_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Showroom Lưu Kho *</label>
                    <select name="showroom_id" required class="lux-select w-full rounded-xl px-3.5 py-2.5">
                        @foreach($showrooms as $sr)
                            <option value="{{ $sr->id }}">{{ $sr->name }} ({{ $sr->city }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Số Khung (VIN 17 ký tự) *</label>
                    <input type="text" name="vin" maxlength="17" placeholder="VD: WP0AB2A97TS189201" required
                        class="lux-input w-full rounded-xl px-3.5 py-2.5 uppercase font-mono">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Mã Quản Lý Kho (Stock Code) *</label>
                    <input type="text" name="stock_code" placeholder="VD: POR-911-GTS-02" required
                        class="lux-input w-full rounded-xl px-3.5 py-2.5 uppercase font-mono">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Màu Sơn Ngoại Thất *</label>
                    <input type="text" name="exterior_color" placeholder="VD: Carmine Red, Onyx Black" required
                        class="lux-input w-full rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Màu Nội Thất *</label>
                    <input type="text" name="interior_color" placeholder="VD: Black Leather, Nappa Tan" required
                        class="lux-input w-full rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Năm Sản Xuất *</label>
                    <input type="number" name="manufacturing_year" value="2026" min="2020" max="2027" required
                        class="lux-input w-full rounded-xl px-3.5 py-2.5 lux-tabular">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Số km đã chạy (Odometer)</label>
                    <input type="number" name="mileage" value="0" min="0"
                        class="lux-input w-full rounded-xl px-3.5 py-2.5 lux-tabular">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Giá Vốn Nhập Khẩu (Cost Price) *</label>
                    <input type="number" name="cost_price" placeholder="VNĐ" required
                        class="lux-input w-full rounded-xl px-3.5 py-2.5 lux-tabular">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Giá Bán Niêm Yết (Selling Price) *</label>
                    <input type="number" name="selling_price" placeholder="VNĐ" required
                        class="lux-input w-full rounded-xl px-3.5 py-2.5 lux-tabular">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Trạng Thái Kho *</label>
                    <select name="status" required class="lux-select w-full rounded-xl px-3.5 py-2.5">
                        <option value="AVAILABLE">AVAILABLE (Sẵn sàng bán)</option>
                        <option value="RESERVED">RESERVED (Đang giữ cọc)</option>
                        <option value="MAINTENANCE">MAINTENANCE (Bảo dưỡng)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">URL Ảnh Đại Diện Xe (Tùy chọn / CDN)</label>
                    <input type="url" name="image_url" placeholder="https://..."
                        class="lux-input w-full rounded-xl px-3.5 py-2.5">
                </div>
            </div>

            {{-- Nhóm 2: Khu vực tải lên thư viện đa phương tiện (image_files[] và video_files[]) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-5 border-t border-white/10">
                <div class="veh-dropzone p-4">
                    <label class="block text-white font-bold mb-2">
                        <i class="fa-regular fa-images text-amber-400 mr-1.5"></i> Tải nhiều ảnh xe
                    </label>
                    <input type="file" name="image_files[]" accept="image/jpeg,image/png,image/webp" multiple
                        class="block w-full text-zinc-300 file:mr-3 file:rounded-lg file:border-0 file:bg-amber-500 file:px-4 file:py-2 file:text-xs file:font-bold file:text-black hover:file:bg-amber-400">
                    <p class="mt-2 text-[11px] text-zinc-400">JPG, PNG hoặc WebP; tối đa 20 ảnh, mỗi ảnh 10 MB. Ảnh đầu tiên sẽ là ảnh đại diện.</p>
                </div>

                <div class="veh-dropzone veh-dropzone--video p-4">
                    <label class="block text-white font-bold mb-2">
                        <i class="fa-solid fa-video text-sky-400 mr-1.5"></i> Tải nhiều video xe
                    </label>
                    <input type="file" name="video_files[]" accept="video/mp4,video/webm,video/quicktime" multiple
                        class="block w-full text-zinc-300 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-500 file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-sky-400">
                    <p class="mt-2 text-[11px] text-zinc-400">MP4, WebM hoặc MOV; tối đa 5 video, mỗi video 100 MB.</p>
                </div>
            </div>

            {{-- Hiển thị danh sách lỗi kiểm tra dữ liệu (Validation) từ VehicleController@store nếu có --}}
            @if($errors->any())
                <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-rose-300">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <div class="pt-4 border-t border-white/10 flex justify-end gap-3">
                <a href="{{ route('admin.vehicles.index') }}" class="lux-btn-crystal px-5 py-2.5 rounded-xl font-semibold">Hủy Bỏ</a>
                <button type="submit" class="lux-btn-gold px-8 py-2.5 rounded-xl font-bold">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Lưu Xe Vào Kho
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
