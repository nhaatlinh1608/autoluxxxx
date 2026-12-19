@extends('layouts.admin')

@section('title', 'Cập Nhật Thông Tin Xe – AutoLux Admin')
@section('page_title', 'Chỉnh Sửa Mẫu Xe: ' . $vehicle->stock_code)

@push('styles')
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
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.vehicles.index') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-[10px] text-amber-400"></i>
            <span>Quay lại danh sách kho xe</span>
        </a>
        <span class="lux-badge-gold px-3 py-1 rounded-full font-mono text-[11px] font-bold lux-tabular">{{ $vehicle->stock_code }}</span>
    </div>

    <!-- Khung cập nhật thông tin và thư viện đa phương tiện của xe -->
    <div class="lux-admin-card p-6 sm:p-8 space-y-6" data-lux-card>
        <div class="border-b border-white/10 pb-4">
            <span class="lux-eyebrow text-[10px]">Chỉnh Sửa Hồ Sơ Xe</span>
            <h3 class="mt-1 text-xl font-black font-heading text-white flex items-center gap-2.5">
                <i class="fa-solid fa-pen-to-square text-amber-400 text-base"></i>
                <span>{{ $vehicle->title }}</span>
            </h3>
        </div>

        <!-- Biểu mẫu chỉnh sửa thông tin xe và bổ sung ảnh/video -->
        <form action="{{ route('admin.vehicles.update', $vehicle->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-zinc-400 font-semibold mb-1.5">Số Khung (VIN) [Cố định]</label>
                    <input type="text" value="{{ $vehicle->vin }}" readonly class="lux-input w-full rounded-xl px-3.5 py-2.5 font-mono opacity-75">
                </div>

                <div>
                    <label class="block text-zinc-400 font-semibold mb-1.5">Mã Kho [Cố định]</label>
                    <input type="text" value="{{ $vehicle->stock_code }}" readonly class="lux-input w-full rounded-xl px-3.5 py-2.5 font-mono opacity-75">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Showroom Lưu Kho *</label>
                    <select name="showroom_id" required class="lux-select w-full rounded-xl px-3.5 py-2.5">
                        @foreach($showrooms as $sr)
                            <option value="{{ $sr->id }}" {{ $vehicle->showroom_id == $sr->id ? 'selected' : '' }}>{{ $sr->name }} ({{ $sr->city }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Trạng Thái Kho *</label>
                    <select name="status" required class="lux-select w-full rounded-xl px-3.5 py-2.5">
                        <option value="AVAILABLE" {{ $vehicle->status === 'AVAILABLE' ? 'selected' : '' }}>AVAILABLE (Sẵn sàng bán)</option>
                        <option value="RESERVED" {{ $vehicle->status === 'RESERVED' ? 'selected' : '' }}>RESERVED (Đang giữ cọc)</option>
                        <option value="SOLD" {{ $vehicle->status === 'SOLD' ? 'selected' : '' }}>SOLD (Đã bán)</option>
                        <option value="MAINTENANCE" {{ $vehicle->status === 'MAINTENANCE' ? 'selected' : '' }}>MAINTENANCE (Bảo dưỡng)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Màu Sơn Ngoại Thất *</label>
                    <input type="text" name="exterior_color" value="{{ old('exterior_color', $vehicle->exterior_color) }}" required
                        class="lux-input w-full rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Màu Nội Thất *</label>
                    <input type="text" name="interior_color" value="{{ old('interior_color', $vehicle->interior_color) }}" required
                        class="lux-input w-full rounded-xl px-3.5 py-2.5">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Giá Vốn Nhập Khẩu (Cost Price) *</label>
                    <input type="number" name="cost_price" value="{{ old('cost_price', $vehicle->cost_price) }}" required
                        class="lux-input w-full rounded-xl px-3.5 py-2.5 lux-tabular">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Giá Bán Niêm Yết (Selling Price) *</label>
                    <input type="number" name="selling_price" value="{{ old('selling_price', $vehicle->selling_price) }}" required
                        class="lux-input w-full rounded-xl px-3.5 py-2.5 lux-tabular">
                </div>

                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Số km đã chạy (Odometer)</label>
                    <input type="number" name="mileage" value="{{ old('mileage', $vehicle->mileage) }}"
                        class="lux-input w-full rounded-xl px-3.5 py-2.5 lux-tabular">
                </div>
            </div>

            <!-- Khối tải thêm ảnh và video mới cho xe -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-5 border-t border-white/10">
                <div class="veh-dropzone p-4">
                    <label class="block text-white font-bold mb-2">
                        <i class="fa-regular fa-images text-amber-400 mr-1.5"></i> Thêm nhiều ảnh
                    </label>
                    <input type="file" name="image_files[]" accept="image/jpeg,image/png,image/webp" multiple
                        class="block w-full text-zinc-300 file:mr-3 file:rounded-lg file:border-0 file:bg-amber-500 file:px-4 file:py-2 file:text-xs file:font-bold file:text-black hover:file:bg-amber-400">
                    <p class="mt-2 text-[11px] text-zinc-400">Tối đa 20 ảnh, mỗi ảnh 10 MB.</p>
                </div>
                <div class="veh-dropzone veh-dropzone--video p-4">
                    <label class="block text-white font-bold mb-2">
                        <i class="fa-solid fa-video text-sky-400 mr-1.5"></i> Thêm nhiều video
                    </label>
                    <input type="file" name="video_files[]" accept="video/mp4,video/webm,video/quicktime" multiple
                        class="block w-full text-zinc-300 file:mr-3 file:rounded-lg file:border-0 file:bg-sky-500 file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-sky-400">
                    <p class="mt-2 text-[11px] text-zinc-400">Tối đa 5 video, mỗi video 100 MB.</p>
                </div>
            </div>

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
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Lưu Thay Đổi
                </button>
            </div>
        </form>

        <!-- Khu vực quản lý thư viện ảnh/video hiện có của xe -->
        <div class="pt-6 border-t border-white/10 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <span class="lux-eyebrow text-[10px]">Media Gallery</span>
                    <h3 class="mt-0.5 text-base font-bold font-heading text-white">Thư Viện Ảnh &amp; Video</h3>
                    <p class="text-[11px] text-zinc-400 mt-0.5">Chọn một hình ảnh làm ảnh đại diện trưng bày hoặc xóa từng tệp không cần thiết.</p>
                </div>
                <span class="lux-badge-platinum px-3 py-1 rounded-full text-[11px] font-bold lux-tabular w-fit">{{ $vehicle->media->count() }} tệp</span>
            </div>

            @if($vehicle->media->isEmpty())
                <div class="lux-empty-state rounded-2xl border border-white/10 p-8 text-center text-zinc-400 text-xs">
                    <i class="fa-regular fa-images text-2xl text-amber-400 opacity-60 mb-2 block"></i>
                    <p>Xe chưa có hình ảnh hoặc video nào.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($vehicle->media as $media)
                        <div class="{{ $media->is_primary ? 'lux-glass-gold' : 'lux-glass' }} rounded-2xl overflow-hidden">
                            <div class="aspect-video bg-black flex items-center justify-center overflow-hidden">
                                @if($media->is_video)
                                    <video src="{{ $media->url }}" controls preload="metadata" class="w-full h-full object-contain"></video>
                                @else
                                    <img src="{{ $media->url }}" alt="Ảnh xe" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="p-3.5 space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] text-zinc-300 truncate font-medium" title="{{ $media->original_name ?: $media->image_path }}">
                                        {{ $media->original_name ?: ($media->is_video ? 'Video xe' : 'Ảnh xe') }}
                                    </span>
                                    @if($media->is_primary)
                                        <span class="lux-badge-gold shrink-0 px-2 py-0.5 rounded-full text-[9px] font-bold">ĐẠI DIỆN</span>
                                    @endif
                                </div>
                                <div class="flex gap-2">
                                    @if(!$media->is_video && !$media->is_primary)
                                        <form action="{{ route('admin.vehicles.media.primary', [$vehicle, $media]) }}" method="POST" class="flex-1">
                                            @csrf @method('PATCH')
                                            <button class="lux-btn-crystal w-full rounded-lg px-2.5 py-2 text-[11px] font-semibold">
                                                <i class="fa-solid fa-star text-amber-400 mr-1"></i> Đặt đại diện
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.vehicles.media.destroy', [$vehicle, $media]) }}" method="POST"
                                        class="{{ !$media->is_video && !$media->is_primary ? '' : 'w-full' }}"
                                        onsubmit="return confirm('Xóa tệp này khỏi thư viện xe?')">
                                        @csrf @method('DELETE')
                                        <button class="w-full rounded-lg bg-rose-500/10 border border-rose-500/30 px-3 py-2 text-[11px] font-semibold text-rose-400 hover:bg-rose-500/20 transition-colors">
                                            <i class="fa-solid fa-trash-can mr-1"></i> Xóa
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
