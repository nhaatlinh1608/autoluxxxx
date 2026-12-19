@extends('layouts.admin')

@section('title', 'Cấu Hình Giao Diện & Hệ Thống – AutoLux Admin')
@section('page_title', 'Cấu Hình Banner, Thông Báo & Thương Hiệu')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Đầu trang cấu hình nhận diện thương hiệu -->
    <div class="lux-admin-card lux-glass-gold p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-lux-card>
        <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl bg-amber-500/20 border border-amber-500/30 text-amber-400 flex items-center justify-center text-base shrink-0">
                <i class="fa-solid fa-sliders"></i>
            </div>
            <div>
                <span class="lux-eyebrow text-[10px]">Nhận Diện Showroom</span>
                <h2 class="mt-0.5 text-lg sm:text-xl font-black font-heading text-white">
                    Cấu Hình <span class="lux-text-foil font-editorial italic">Trang Chủ &amp; Thương Hiệu</span>
                </h2>
                <p class="text-xs text-zinc-400 mt-1">Các thay đổi tại đây sẽ được áp dụng ngay lập tức trên toàn bộ giao diện khách hàng.</p>
            </div>
        </div>
        <a href="{{ route('admin.showrooms.index') }}" class="lux-btn-crystal px-4 py-2 rounded-xl text-xs font-semibold inline-flex items-center gap-1.5 w-fit shrink-0">
            <i class="fa-solid fa-store text-amber-400 text-[10px]"></i>
            <span>Quản Lý Showroom</span>
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs">
            <div class="font-bold mb-2"><i class="fa-solid fa-triangle-exclamation mr-1.5"></i>Chưa thể lưu cấu hình:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        // Xác định URL ảnh banner hiện tại (URL ngoài hoặc đường dẫn nội bộ)
        $defaultHeroImage = 'uploads/banners/hero-autolux.jpg';
        $currentHeroImage = $settings['hero_image'] ?? $defaultHeroImage;
        $currentHeroImageUrl = str_starts_with($currentHeroImage, 'http://') || str_starts_with($currentHeroImage, 'https://')
            ? $currentHeroImage
            : asset(ltrim($currentHeroImage, '/'));
    @endphp

    <!-- Biểu mẫu cập nhật cấu hình giao diện & hệ thống -->
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <!-- Phần 1: Banner trang chủ & thanh thông báo trên cùng -->
        <div class="lux-admin-card p-6 sm:p-8 space-y-6" data-lux-card>
            <div class="border-b border-white/10 pb-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-500/20 border border-amber-500/30 text-amber-400 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-image"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">1. Banner Trang Chủ &amp; Thanh Thông Báo</h3>
                    <p class="text-[11px] text-zinc-400">Thay ảnh nền, tiêu đề hero và nội dung HOT EVENT phía trên menu</p>
                </div>
            </div>

            <div class="space-y-3">
                <label class="block text-xs font-semibold text-zinc-300">Ảnh Banner Chính</label>
                <div class="settings-banner-preview lux-stage-frame relative overflow-hidden aspect-[21/8]">
                    <img id="hero-image-preview" src="{{ $currentHeroImageUrl }}" alt="Xem trước banner trang chủ" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-transparent"></div>
                    <div class="absolute left-5 bottom-4">
                        <p class="text-[10px] uppercase tracking-widest text-amber-300 font-bold">Xem trước trực tiếp</p>
                        <p class="text-base font-black text-white mt-0.5">{{ $settings['hero_title_line_1'] ?? 'KHOẢNH KHẮC' }}</p>
                    </div>
                </div>
                <input id="hero-image-input" type="file" name="hero_image" accept="image/jpeg,image/png,image/webp"
                    class="block w-full text-xs text-zinc-300 file:mr-4 file:rounded-xl file:border-0 file:bg-amber-500 file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-black hover:file:bg-amber-400">
                <p class="text-[11px] text-zinc-400">JPG, PNG hoặc WebP; tối đa 5 MB. Khuyến nghị tỷ lệ 2:1, kích thước từ 1600×800 px.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Nhãn Nhỏ Trên Banner</label>
                    <input type="text" name="hero_badge" value="{{ old('hero_badge', $settings['hero_badge'] ?? 'AUTOLUX PRESTIGE MOTORS 2026') }}" required maxlength="100"
                        class="lux-input">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tiêu Đề Dòng 1</label>
                    <input type="text" name="hero_title_line_1" value="{{ old('hero_title_line_1', $settings['hero_title_line_1'] ?? 'KHOẢNH KHẮC') }}" required maxlength="100"
                        class="lux-input font-bold">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tiêu Đề Dòng 2 (Ánh Kim Vàng)</label>
                    <input type="text" name="hero_title_line_2" value="{{ old('hero_title_line_2', $settings['hero_title_line_2'] ?? 'ĐỈNH CAO DANH VỌNG') }}" required maxlength="100"
                        class="lux-input font-bold">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Mô Tả Banner</label>
                    <textarea name="hero_description" rows="3" required maxlength="1000"
                        class="lux-textarea leading-relaxed">{{ old('hero_description', $settings['hero_description'] ?? 'Khám phá bộ sưu tập siêu xe và xe sang độc bản chuẩn bị sẵn sàng giao ngay.') }}</textarea>
                </div>
            </div>

            <div class="border-t border-white/10 pt-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h4 class="text-xs font-bold text-white">Thanh Thông Báo Trên Cùng</h4>
                        <p class="text-[11px] text-zinc-400 mt-0.5">Hiển thị trên tất cả trang khách hàng.</p>
                    </div>
                    <label class="lux-glass inline-flex items-center gap-2.5 cursor-pointer px-3.5 py-2 rounded-xl">
                        <input type="hidden" name="top_notice_enabled" value="0">
                        <input type="checkbox" name="top_notice_enabled" value="1" @checked(old('top_notice_enabled', $settings['top_notice_enabled'] ?? '1') === '1')
                            class="w-4 h-4 accent-amber-500">
                        <span class="text-xs font-semibold text-zinc-200">Bật thông báo</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Nhãn Thông Báo</label>
                        <input type="text" name="top_notice_badge" value="{{ old('top_notice_badge', $settings['top_notice_badge'] ?? 'HOT EVENT') }}" required maxlength="50"
                            class="lux-input">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Chữ Liên Kết</label>
                        <input type="text" name="top_notice_link_text" value="{{ old('top_notice_link_text', $settings['top_notice_link_text'] ?? 'Khám Phá Ngay →') }}" maxlength="100"
                            class="lux-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Nội Dung Thông Báo</label>
                        <textarea name="top_notice_text" rows="2" required maxlength="500"
                            class="lux-textarea">{{ old('top_notice_text', $settings['top_notice_text'] ?? 'Khai xuân 2026: Ưu đãi độc quyền dành cho đơn hàng đặt cọc online.') }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Liên Kết Khi Bấm</label>
                        <input type="text" name="top_notice_link_url" value="{{ old('top_notice_link_url', $settings['top_notice_link_url'] ?? '/vehicles') }}" placeholder="/vehicles hoặc https://..."
                            class="lux-input">
                    </div>
                </div>
            </div>
        </div>

        <!-- Phần 2: Thương hiệu & giới thiệu chân trang -->
        <div class="lux-admin-card p-6 sm:p-8 space-y-6" data-lux-card>
            <div class="border-b border-white/10 pb-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-500/20 border border-amber-500/30 text-amber-400 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-crown"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">2. Thương Hiệu &amp; Giới Thiệu Chân Trang</h3>
                    <p class="text-[11px] text-zinc-400">Cấu hình tên nhãn hiệu, slogan và đoạn văn mô tả đẳng cấp showroom</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tên Thương Hiệu</label>
                    <input type="text" name="brand_name" value="{{ $settings['brand_name'] ?? 'AUTOLUX' }}" required
                        class="lux-input font-bold tracking-wider">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Khẩu Hiệu (Slogan / Sub-title)</label>
                    <input type="text" name="brand_slogan" value="{{ $settings['brand_slogan'] ?? 'Prestige Motors' }}" required
                        class="lux-input">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Đoạn Giới Thiệu Doanh Nghiệp (Cột 1 Footer)</label>
                    <textarea name="company_description" rows="3" required
                        class="lux-textarea leading-relaxed">{{ $settings['company_description'] ?? '' }}</textarea>
                    <p class="text-[11px] text-zinc-400 mt-1">Đoạn văn ngắn giới thiệu uy tín, cam kết chính hãng và dịch vụ phân phối siêu xe.</p>
                </div>
            </div>
        </div>

        <!-- Phần 3: Kênh mạng xã hội chính thức -->
        <div class="lux-admin-card p-6 sm:p-8 space-y-6" data-lux-card>
            <div class="border-b border-white/10 pb-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-sky-500/20 border border-sky-500/30 text-sky-400 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-share-nodes"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">3. Kênh Mạng Xã Hội Chính Thức</h3>
                    <p class="text-[11px] text-zinc-400">Các liên kết mạng xã hội dưới chân trang cho khách hàng theo dõi</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">
                        <i class="fa-brands fa-facebook-f text-sky-400 mr-1.5"></i> Facebook Fanpage URL
                    </label>
                    <input type="url" name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}" placeholder="https://facebook.com/..."
                        class="lux-input">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">
                        <i class="fa-brands fa-youtube text-rose-400 mr-1.5"></i> YouTube Channel URL
                    </label>
                    <input type="url" name="social_youtube" value="{{ $settings['social_youtube'] ?? '' }}" placeholder="https://youtube.com/..."
                        class="lux-input">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">
                        <i class="fa-brands fa-instagram text-pink-400 mr-1.5"></i> Instagram Profile URL
                    </label>
                    <input type="url" name="social_instagram" value="{{ $settings['social_instagram'] ?? '' }}" placeholder="https://instagram.com/..."
                        class="lux-input">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">
                        <i class="fa-brands fa-tiktok text-emerald-400 mr-1.5"></i> TikTok Channel URL
                    </label>
                    <input type="url" name="social_tiktok" value="{{ $settings['social_tiktok'] ?? '' }}" placeholder="https://tiktok.com/..."
                        class="lux-input">
                </div>
            </div>
        </div>

        <!-- Phần 4: Khối đăng ký bản tin VIP & chứng nhận bảo mật -->
        <div class="lux-admin-card p-6 sm:p-8 space-y-6" data-lux-card>
            <div class="border-b border-white/10 pb-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">4. Khối Đăng Ký Bản Tin VIP (Cột 4 Footer)</h3>
                    <p class="text-[11px] text-zinc-400">Tiêu đề, thông điệp kêu gọi đăng ký nhận đặc quyền &amp; chứng nhận an ninh</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tiêu Đề Khối VIP</label>
                    <input type="text" name="vip_newsletter_title" value="{{ $settings['vip_newsletter_title'] ?? 'Đặc Quyền Hội Viên VIP' }}" required
                        class="lux-input">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Cam Kết Bảo Mật Thông Tin (Badge)</label>
                    <input type="text" name="vip_security_badge" value="{{ $settings['vip_security_badge'] ?? 'Bảo mật thông tin chuẩn ISO/IEC 27001' }}" required
                        class="lux-input">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Mô Tả Lợi Ích Bản Tin VIP</label>
                    <textarea name="vip_newsletter_desc" rows="2" required
                        class="lux-textarea">{{ $settings['vip_newsletter_desc'] ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- Phần 5: Thông tin bản quyền & liên kết pháp lý cuối trang -->
        <div class="lux-admin-card p-6 sm:p-8 space-y-6" data-lux-card>
            <div class="border-b border-white/10 pb-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-amber-500/15 border border-amber-500/30 text-amber-400 flex items-center justify-center text-sm shrink-0">
                    <i class="fa-solid fa-copyright"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-white">5. Thông Tin Bản Quyền &amp; Chính Sách Dưới Cùng</h3>
                    <p class="text-[11px] text-zinc-400">Dòng thông báo sở hữu trí tuệ và các liên kết pháp lý chân trang</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Dòng Thông Báo Bản Quyền (Copyright Text)</label>
                    <input type="text" name="footer_copyright" value="{{ $settings['footer_copyright'] ?? '© 2026 AutoLux Motors Corporation. All Rights Reserved. Đồ án Cơ sở 2.' }}" required
                        class="lux-input">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tên Liên Kết 1</label>
                    <input type="text" name="terms_of_service_text" value="{{ $settings['terms_of_service_text'] ?? 'Điều Khoản Dịch Vụ' }}" required
                        class="lux-input">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tên Liên Kết 2</label>
                    <input type="text" name="privacy_policy_text" value="{{ $settings['privacy_policy_text'] ?? 'Chính Sách Bảo Mật' }}" required
                        class="lux-input">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Tên Liên Kết 3</label>
                    <input type="text" name="delivery_process_text" value="{{ $settings['delivery_process_text'] ?? 'Quy Trình Giao Xe' }}" required
                        class="lux-input">
                </div>
            </div>
        </div>

        <!-- Thanh lưu cấu hình cố định phía dưới -->
        <div class="settings-save-bar lux-glass-gold sticky bottom-4 z-20 p-4 rounded-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="text-xs text-zinc-300">
                <i class="fa-solid fa-circle-info text-amber-400 mr-1.5"></i>
                Nhấn <span class="font-bold text-white">"Lưu Toàn Bộ Cấu Hình"</span> để áp dụng ngay lên trang chủ và toàn hệ thống.
            </div>
            <button type="submit" class="lux-btn-gold px-8 py-3 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 shrink-0">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>Lưu Toàn Bộ Cấu Hình</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Xem trước ảnh banner trang chủ ngay khi người dùng chọn tệp ảnh mới
    const heroImageInput = document.getElementById('hero-image-input');
    const heroImagePreview = document.getElementById('hero-image-preview');

    heroImageInput?.addEventListener('change', (event) => {
        const [file] = event.target.files;
        if (file) {
            heroImagePreview.src = URL.createObjectURL(file);
        }
    });
</script>
@endpush
