@extends('layouts.admin')

@section('title', 'Tạo Tài Khoản – AutoLux Admin')
@section('page_title', 'Tạo Tài Khoản Người Dùng')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">
    <!-- Thanh điều hướng quay lại danh sách tài khoản -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.users.index') }}" class="lux-btn-crystal px-3.5 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-2">
            <i class="fa-solid fa-arrow-left text-[10px] text-amber-400"></i>
            <span>Quay lại danh sách tài khoản</span>
        </a>
        <span class="lux-badge-gold">Tài Khoản Mới</span>
    </div>

    <!-- Biểu mẫu tạo tài khoản người dùng mới -->
    <form action="{{ route('admin.users.store') }}" method="POST" class="lux-admin-card p-6 sm:p-8 space-y-6" data-lux-card>
        @csrf

        <!-- Nhóm thông tin đăng nhập cơ bản -->
        <div class="border-b border-white/10 pb-4">
            <span class="lux-eyebrow text-[10px]">Khởi Tạo Định Danh</span>
            <h2 class="mt-1 text-xl font-black font-heading text-white">
                Thông Tin <span class="lux-text-foil font-editorial italic">Đăng Nhập &amp; Phân Quyền</span>
            </h2>
            <p class="text-xs text-zinc-400 mt-1">Tạo tài khoản nhân viên showroom hoặc khách hàng mới trong hệ thống AutoLux.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs">
            <div>
                <label class="block text-zinc-300 font-semibold mb-1.5">Họ và tên *</label>
                <input name="full_name" value="{{ old('full_name') }}" required class="lux-input">
                @error('full_name')<p class="text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-zinc-300 font-semibold mb-1.5">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="lux-input">
                @error('email')<p class="text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-zinc-300 font-semibold mb-1.5">Số điện thoại</label>
                <input name="phone" value="{{ old('phone') }}" class="lux-input font-mono">
                @error('phone')<p class="text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-zinc-300 font-semibold mb-1.5">Vai trò *</label>
                <select name="role_id" id="roleSelect" required class="lux-select">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" data-role="{{ $role->name }}" {{ (string) old('role_id') === (string) $role->id ? 'selected' : '' }}>{{ $role->display_name }}</option>
                    @endforeach
                </select>
                @error('role_id')<p class="text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-zinc-300 font-semibold mb-1.5">Mật khẩu *</label>
                <input type="password" name="password" required class="lux-input">
                <p class="text-[10px] text-zinc-400 mt-1">Tối thiểu 8 ký tự, có chữ hoa, chữ thường và số.</p>
                @error('password')<p class="text-rose-400 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-zinc-300 font-semibold mb-1.5">Xác nhận mật khẩu *</label>
                <input type="password" name="password_confirmation" required class="lux-input">
            </div>
        </div>

        <!-- Nhóm thông tin hồ sơ nhân viên (ẩn khi chọn vai trò khách hàng) -->
        <div id="employeeFields" class="space-y-4 border-t border-white/10 pt-5">
            <div>
                <span class="lux-eyebrow text-[10px]">Biên Chế Showroom</span>
                <h3 class="mt-0.5 text-sm font-bold text-white">Thông Tin Nhân Viên</h3>
                <p class="text-[11px] text-zinc-400 mt-0.5">Bỏ qua phần này nếu đang tạo tài khoản khách hàng.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 text-xs">
                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Showroom</label>
                    <select name="showroom_id" class="lux-select">
                        <option value="">Chưa phân showroom</option>
                        @foreach($showrooms as $showroom)
                            <option value="{{ $showroom->id }}" {{ (string) old('showroom_id') === (string) $showroom->id ? 'selected' : '' }}>{{ $showroom->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Phòng ban</label>
                    <input name="department" value="{{ old('department') }}" class="lux-input">
                </div>
                <div>
                    <label class="block text-zinc-300 font-semibold mb-1.5">Chức vụ</label>
                    <input name="position" value="{{ old('position') }}" class="lux-input">
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 border-t border-white/10 pt-5">
            <a href="{{ route('admin.users.index') }}" class="lux-btn-crystal px-5 py-2.5 rounded-xl text-xs font-semibold">Hủy</a>
            <button type="submit" class="lux-btn-gold px-6 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2">
                <i class="fa-solid fa-user-plus"></i>
                <span>Tạo Tài Khoản</span>
            </button>
        </div>
    </form>
</div>

<script>
    // Ẩn hoặc hiện khối thông tin nhân viên dựa trên vai trò đang chọn
    (() => {
        const roleSelect = document.getElementById('roleSelect');
        const employeeFields = document.getElementById('employeeFields');
        const syncFields = () => {
            const option = roleSelect.options[roleSelect.selectedIndex];
            employeeFields.classList.toggle('hidden', option?.dataset.role === 'CUSTOMER');
        };
        roleSelect.addEventListener('change', syncFields);
        syncFields();
    })();
</script>
@endsection
