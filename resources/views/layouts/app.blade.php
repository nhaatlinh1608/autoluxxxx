<!DOCTYPE html>
<html lang="vi" class="dark">
<head>
    {{-- Thẻ meta cơ bản, mã CSRF bảo mật cho các yêu cầu POST/AJAX và đường dẫn so sánh --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="compare-add-url" content="{{ route('comparison.add') }}">
    <title>@yield('title', 'AutoLux – Hệ Thống Showroom & Kinh Doanh Ô Tô')</title>
    <meta name="description" content="AutoLux - Website giới thiệu và kinh doanh xe ô tô chính hãng, hỗ trợ đặt lịch lái thử và đặt cọc trực tuyến.">

    {{-- Biểu tượng trang (Favicon) & nhận diện thương hiệu trên trình duyệt --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=5">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}?v=5">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=5">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=5">

    {{-- Nạp Google Fonts: Be Vietnam Pro (Tiêu đề) + Plus Jakarta Sans (Nội dung) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- Bộ biểu tượng Font Awesome 6.5.1 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Khôi phục sớm giao diện Sáng / Tối từ localStorage trước khi trình duyệt vẽ trang (tránh chớp sáng) --}}
    <script>
        (function() {
            const savedTheme = localStorage.getItem('autolux_theme');
            if (savedTheme === 'light') {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            } else {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
            }
        })();
    </script>

    {{-- Nạp CSS nền biên dịch sẵn cùng CSS giao diện & hiệu ứng cơ bản (v5) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/autolux-luxury.css') }}?v=5">
    <link rel="stylesheet" href="{{ asset('assets/css/autolux-motion.css') }}?v=5">

    {{-- Tinh chỉnh cục bộ cho menu di động và hộp thoại hỗ trợ trực tuyến ở chế độ Sáng --}}
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        html.light #mobileMenu {
            background-color: #FFFFFF !important;
            border-color: #E2E8F0 !important;
        }
        html.light #mobileMenu a {
            color: #334155 !important;
        }
        html.light #chatMessagesFeed {
            background-color: #F8FAFC !important;
        }
        html.light #chatModal .lux-chat-head {
            background: #FFFFFF !important;
            border-bottom: 1px solid #E2E8F0 !important;
        }
        html.light #chatModal .lux-chat-quickbar {
            background-color: #F8FAFC !important;
            border-color: #E2E8F0 !important;
        }
        html.light #chatModal .lux-chat-foot {
            background-color: #FFFFFF !important;
            border-color: #E2E8F0 !important;
        }
        html.light #chatModal .lux-chat-bubble-support {
            background-color: #FFFFFF !important;
            border-color: #E2E8F0 !important;
            color: #1E293B !important;
        }
        html.light #chatModal .lux-chat-bubble-staff {
            background-color: #ECFDF5 !important;
            border-color: rgba(16, 185, 129, 0.35) !important;
            color: #064E3B !important;
        }
        @media (max-width: 639px) {
            body { padding-bottom: env(safe-area-inset-bottom); }
            button, a, input, select, textarea { -webkit-tap-highlight-color: transparent; }
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased">
    {{-- Thanh tiến trình tải trang ở mép trên & vùng chứa thông báo Toast nổi --}}
    <div id="autoluxProgressBar" aria-hidden="true"></div>
    <div id="autoluxToastContainer" aria-live="polite"></div>

    {{-- Chuẩn bị cấu hình động từ bảng system_settings, bộ đếm điều hướng & URL avatar người dùng --}}
    @php
        $topNoticeEnabled = \App\Models\SystemSetting::get('top_notice_enabled', '1') === '1';
        $topNoticeBadge = 'THÔNG BÁO';
        $topNoticeText = 'Hỗ trợ tư vấn, đặt lịch lái thử và mua xe ô tô trực tuyến.';
        $topNoticeLinkText = 'Xem danh sách xe →';
        $topNoticeLinkUrl = \App\Models\SystemSetting::get('top_notice_link_url', route('vehicles.index'));
        $headerBrandName = \App\Models\SystemSetting::get('brand_name', 'AUTOLUX');
        $headerBrandSlogan = 'SHOWROOM Ô TÔ';

        // Liên kết các trang công khai mở rộng (fallback an toàn theo URL nếu route chưa nạp cache)
        $aboutUrl = \Illuminate\Support\Facades\Route::has('about') ? route('about') : url('/gioi-thieu');
        $showroomsUrl = \Illuminate\Support\Facades\Route::has('showrooms.index') ? route('showrooms.index') : url('/showrooms');
        $buyingGuideUrl = \Illuminate\Support\Facades\Route::has('policies.buying-guide') ? route('policies.buying-guide') : url('/huong-dan-mua-hang');
        $contactUrl = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/lien-he');
        $adminLoginUrl = \Illuminate\Support\Facades\Route::has('admin.login') ? route('admin.login') : url('/quan-tri');

        // Đếm số xe đang có trong danh sách so sánh (lưu trong session) và yêu thích (CSDL)
        $compCount = count(session('comparison_vehicles', []));
        $favCount = auth()->check() ? \App\Models\Favorite::where('user_id', auth()->id())->count() : 0;

        // Khởi tạo chữ cái viết tắt (Monogram) và đường dẫn ảnh đại diện chuẩn (hỗ trợ ảnh nội bộ uploads/avatars)
        $headerUserInitials = 'AL';
        $headerUserAvatarUrl = null;
        if (auth()->check()) {
            $uName = trim(auth()->user()->full_name ?? 'AL');
            $uParts = preg_split('/\s+/u', $uName, -1, PREG_SPLIT_NO_EMPTY);
            $headerUserInitials = count($uParts) >= 2
                ? mb_strtoupper(mb_substr($uParts[0], 0, 1, 'UTF-8') . mb_substr(end($uParts), 0, 1, 'UTF-8'), 'UTF-8')
                : mb_strtoupper(mb_substr($uName, 0, 2, 'UTF-8'), 'UTF-8');

            $rawAvatar = auth()->user()->avatar;
            if (!empty($rawAvatar)) {
                $headerUserAvatarUrl = \Illuminate\Support\Str::startsWith($rawAvatar, ['http://', 'https://'])
                    ? $rawAvatar
                    : asset(ltrim($rawAvatar, '/'));
            }
        }
    @endphp

    {{-- Thanh thông báo ngắn ở đầu trang --}}
    @if($topNoticeEnabled)
        <div class="lux-top-notice">
            <span class="lux-top-notice-badge">
                <i class="fa-solid fa-circle-info text-[9px]"></i>
                {{ $topNoticeBadge }}
            </span>
            <span>{{ $topNoticeText }}</span>
            @if($topNoticeLinkText && $topNoticeLinkUrl)
                <a href="{{ $topNoticeLinkUrl }}" class="font-bold text-amber-300 hover:text-white underline transition-colors whitespace-nowrap">{{ $topNoticeLinkText }}</a>
            @endif
        </div>
    @endif

    {{-- Thanh điều hướng chính (1 dòng gọn gàng trên desktop 1440px) --}}
    <header class="lux-header">
        <div class="lux-header-inner">
            {{-- Logo & nhận diện thương hiệu AutoLux --}}
            <a href="{{ route('home') }}" class="lux-brand group">
                <div class="lux-brand-crest">
                    <i class="fa-solid fa-car-side text-base sm:text-lg"></i>
                </div>
                <div>
                    <span class="lux-brand-title text-white group-hover:text-amber-400 transition-colors">{{ $headerBrandName }}</span>
                    <span class="lux-brand-sub">{{ $headerBrandSlogan }}</span>
                </div>
            </a>

            {{-- Danh mục điều hướng chính 6 mục gọn gàng trên 1 dòng (Desktop >= 1024px) --}}
            <nav class="lux-nav autolux-nav" aria-label="Điều hướng chính">
                <span class="nav-pill-indicator" aria-hidden="true"></span>
                <a href="{{ route('home') }}" class="lux-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">Trang Chủ</a>
                <a href="{{ $aboutUrl }}" class="lux-nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}">Giới Thiệu</a>
                <a href="{{ route('vehicles.index') }}" class="lux-nav-link {{ request()->routeIs('vehicles.*') ? 'is-active' : '' }}">Danh Mục Xe</a>
                <a href="{{ $showroomsUrl }}" class="lux-nav-link {{ request()->routeIs('showrooms.*') ? 'is-active' : '' }}">Showroom</a>
                <a href="{{ route('articles.index') }}" class="lux-nav-link {{ request()->routeIs('articles.*') ? 'is-active' : '' }}">Tin Tức</a>
                <a href="{{ $contactUrl }}" class="lux-nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}">Liên Hệ</a>
            </nav>

            {{-- Cụm công cụ bên phải: Tìm kiếm AJAX, So sánh, Yêu thích, Giao diện Sáng/Tối & Tài khoản --}}
            <div class="lux-header-actions">
                {{-- Ô tìm kiếm nhanh hỗ trợ gợi ý trực tiếp bằng jQuery AJAX (/vehicles/quick-search) --}}
                <div class="lux-search-wrap">
                    <form action="{{ route('vehicles.index') }}" method="GET" autocomplete="off">
                        <input type="text" name="keyword" value="{{ request('keyword') }}"
                            data-search-url="{{ route('vehicles.search') }}"
                            placeholder="Tìm xe, số VIN..."
                            aria-label="Tìm kiếm nhanh xe ô tô"
                            class="lux-search-input">
                        <i class="fa-solid fa-magnifying-glass lux-search-icon"></i>
                    </form>
                    {{-- Khung thả xuống hiển thị danh sách kết quả tìm kiếm nhanh bằng AJAX --}}
                    <div id="luxSearchDropdown" class="lux-search-dropdown hidden" role="listbox" aria-label="Gợi ý tìm kiếm xe"></div>
                </div>

                {{-- Nút biểu tượng So sánh xe kèm huy hiệu số lượng cập nhật trực tiếp bằng AJAX --}}
                <a href="{{ route('comparison.index') }}" class="hidden lg:flex relative lux-icon-btn" title="So sánh xe">
                    <i class="fa-solid fa-code-compare text-xs"></i>
                    <span id="navCompareCount" class="lux-nav-badge {{ $compCount > 0 ? '' : 'hidden' }}">{{ $compCount }}</span>
                </a>

                {{-- Nút biểu tượng Danh sách xe yêu thích (chỉ hiển thị khi đã đăng nhập) --}}
                @auth
                <a href="{{ route('favorites.index') }}" class="hidden lg:flex relative lux-icon-btn" title="Danh sách xe yêu thích">
                    <i class="fa-regular fa-heart text-sm"></i>
                    <span id="navFavCount" class="lux-nav-badge lux-nav-badge--ruby {{ $favCount > 0 ? '' : 'hidden' }}">{{ $favCount }}</span>
                </a>
                @endauth

                {{-- Nút chuyển đổi giao diện Sáng / Tối --}}
                <button id="themeToggleBtn" type="button" aria-label="Chuyển chế độ Sáng hoặc Tối" title="Chuyển chế độ Sáng / Tối" class="hidden lg:flex lux-icon-btn">
                    <i id="themeIcon" class="fa-solid fa-sun text-sm text-amber-400"></i>
                </button>

                {{-- Khu vực tài khoản hội viên hoặc nút Đăng nhập / Đăng ký --}}
                @auth
                    <div class="relative group hidden lg:block">
                        <button type="button" class="flex items-center gap-2 py-1 px-2.5 rounded-full lux-btn-crystal">
                            @if($headerUserAvatarUrl)
                                <img src="{{ $headerUserAvatarUrl }}" alt="{{ auth()->user()->full_name }}"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';"
                                     class="w-7 h-7 rounded-full object-cover border border-amber-500/50 flex-shrink-0">
                                <span class="lux-avatar-crest lux-avatar-crest--sm" style="display: none;">{{ $headerUserInitials }}</span>
                            @else
                                <span class="lux-avatar-crest lux-avatar-crest--sm">{{ $headerUserInitials }}</span>
                            @endif
                            <span class="text-xs font-semibold max-w-[120px] truncate whitespace-nowrap">{{ auth()->user()->full_name }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-amber-400 group-hover:rotate-180 transition-transform"></i>
                        </button>

                        {{-- Menu thả xuống quản lý hồ sơ, đơn hàng và quyền quản trị --}}
                        <div class="lux-account-menu absolute right-0 mt-2 rounded-2xl lux-modal-shell py-2 invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 z-50">
                            <div class="px-4 py-3 border-b border-white/10">
                                <p class="text-xs font-bold text-white truncate">{{ auth()->user()->full_name }}</p>
                                <p class="text-[11px] text-zinc-400 truncate mt-0.5">{{ auth()->user()->email }}</p>
                                <div class="flex flex-wrap gap-1.5 mt-2">
                                    @if(auth()->user()->roles->isNotEmpty())
                                        <span class="lux-badge-gold text-[10px] py-0.5 px-2">
                                            {{ auth()->user()->roles->first()->display_name }}
                                        </span>
                                    @endif
                                    @if(auth()->user()->customer?->is_vip)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold gold-gradient-bg">
                                            <i class="fa-solid fa-star mr-1"></i>Thân thiết
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if($adminRoute = auth()->user()->adminLandingRouteName())
                                <a href="{{ route($adminRoute) }}" class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-amber-400 hover:bg-amber-500/10 transition-colors">
                                    <i class="fa-solid fa-gauge-high w-4"></i> Trang Quản Trị Hệ Thống
                                </a>
                            @endif

                            <a href="{{ route('profile') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs text-zinc-300 hover:bg-white/5 hover:text-amber-300 transition-colors">
                                <i class="fa-solid fa-user-gear w-4 text-amber-400"></i> Thông Tin Cá Nhân
                            </a>
                            <a href="{{ route('my-reservations') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs text-zinc-300 hover:bg-white/5 hover:text-amber-300 transition-colors">
                                <i class="fa-solid fa-file-invoice-dollar w-4 text-amber-400"></i> Đặt Cọc Của Tôi
                            </a>
                            <a href="{{ route('my-orders') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs text-zinc-300 hover:bg-white/5 hover:text-amber-300 transition-colors">
                                <i class="fa-solid fa-receipt w-4 text-amber-400"></i> Đơn Mua Xe Của Tôi
                            </a>
                            <a href="{{ route('my-test-drives') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs text-zinc-300 hover:bg-white/5 hover:text-amber-300 transition-colors">
                                <i class="fa-solid fa-calendar-check w-4 text-amber-400"></i> Lịch Hẹn Lái Thử
                            </a>
                            <div class="border-t border-white/10 my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs text-rose-400 hover:bg-rose-500/10 transition-colors text-left">
                                    <i class="fa-solid fa-right-from-bracket w-4"></i> Đăng Xuất
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="hidden lg:flex items-center gap-2">
                        <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-full text-xs font-semibold lux-btn-crystal whitespace-nowrap">
                            Đăng Nhập
                        </a>
                        <a href="{{ route('register') }}" class="px-3.5 py-2 rounded-full text-xs font-bold lux-btn-gold whitespace-nowrap">
                            Đăng Ký
                        </a>
                    </div>
                @endauth

                {{-- Nút mở ngăn kéo điều hướng trên thiết bị di động (< 1024px) --}}
                <button id="mobileMenuBtn" type="button" class="lg:hidden w-10 h-10 rounded-xl lux-icon-btn" aria-expanded="false" aria-controls="mobileMenu" aria-label="Mở menu điều hướng">
                    <i class="fa-solid fa-bars text-base"></i>
                </button>
            </div>
        </div>

        {{-- Menu điều hướng đầy đủ dành cho màn hình điện thoại & máy tính bảng --}}
        <div id="mobileMenu" class="hidden lg:hidden lux-mobile-drawer border-t border-white/10 bg-zinc-950/95 px-4 pt-4 pb-6 space-y-1.5 overflow-y-auto shadow-2xl">
            <form action="{{ route('vehicles.index') }}" method="GET" class="relative mb-4">
                <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Tìm xe, số VIN..." class="lux-input pl-10 py-2.5 text-sm">
                <i class="fa-solid fa-magnifying-glass lux-search-icon"></i>
            </form>
            <a href="{{ route('home') }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-amber-400"><i class="fa-solid fa-house w-5 text-amber-400"></i> Trang Chủ</a>
            <a href="{{ $aboutUrl }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-amber-400"><i class="fa-solid fa-circle-info w-5 text-amber-400"></i> Giới Thiệu</a>
            <a href="{{ route('vehicles.index') }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-amber-400"><i class="fa-solid fa-car-side w-5 text-amber-400"></i> Danh Mục Xe</a>
            <a href="{{ $showroomsUrl }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-amber-400"><i class="fa-solid fa-store w-5 text-amber-400"></i> Hệ Thống Showroom</a>
            <a href="{{ route('comparison.index') }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-amber-400"><i class="fa-solid fa-code-compare w-5 text-amber-400"></i> So Sánh Xe</a>
            <a href="{{ route('test-drive.create') }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-amber-400"><i class="fa-solid fa-calendar-check w-5 text-amber-400"></i> Đặt Lịch Lái Thử</a>
            <a href="{{ $buyingGuideUrl }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-amber-400"><i class="fa-solid fa-book-open w-5 text-amber-400"></i> Hướng Dẫn Mua Hàng</a>
            <a href="{{ route('articles.index') }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-amber-400"><i class="fa-solid fa-newspaper w-5 text-amber-400"></i> Tin Tức &amp; Sự Kiện</a>
            <a href="{{ $contactUrl }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300 hover:bg-white/5 hover:text-amber-400"><i class="fa-solid fa-headset w-5 text-amber-400"></i> Liên Hệ Tư Vấn</a>
            @auth
                <div class="lux-divider my-2"></div>
                @if($adminRoute = auth()->user()->adminLandingRouteName())
                    <a href="{{ route($adminRoute) }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm font-bold text-amber-400 bg-amber-500/10 border border-amber-500/30"><i class="fa-solid fa-gauge-high w-5"></i> Trang Quản Trị</a>
                @endif
                <a href="{{ route('favorites.index') }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300"><i class="fa-regular fa-heart w-5 text-amber-400"></i> Xe Yêu Thích</a>
                <a href="{{ route('profile') }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300"><i class="fa-solid fa-user-gear w-5 text-amber-400"></i> Thông Tin Cá Nhân</a>
                <a href="{{ route('my-reservations') }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300"><i class="fa-solid fa-file-invoice-dollar w-5 text-amber-400"></i> Đặt Cọc Của Tôi</a>
                <a href="{{ route('my-orders') }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300"><i class="fa-solid fa-receipt w-5 text-amber-400"></i> Đơn Mua Xe Của Tôi</a>
                <a href="{{ route('my-test-drives') }}" class="flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-zinc-300"><i class="fa-solid fa-clock w-5 text-amber-400"></i> Lịch Hẹn Lái Thử</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 py-3 px-3 rounded-xl text-sm text-rose-400"><i class="fa-solid fa-right-from-bracket w-5"></i> Đăng Xuất</button>
                </form>
            @else
                <div class="grid grid-cols-2 gap-3 pt-3">
                    <a href="{{ route('login') }}" class="py-3 rounded-xl text-sm font-bold text-center lux-btn-crystal">Đăng Nhập</a>
                    <a href="{{ route('register') }}" class="py-3 rounded-xl text-sm font-bold text-center lux-btn-gold">Đăng Ký</a>
                </div>
                <a href="{{ $adminLoginUrl }}" class="flex items-center justify-center gap-2 py-2.5 px-3 mt-1 rounded-xl text-xs font-semibold text-amber-400 hover:bg-white/5"><i class="fa-solid fa-shield-halved"></i> Đăng Nhập Quản Trị</a>
            @endauth
            <div class="pt-4 mt-3 border-t border-white/10 flex items-center justify-between gap-3 text-xs text-zinc-400">
                <span>Chế độ hiển thị:</span>
                <button type="button" onclick="toggleTheme()" class="px-3.5 py-2 rounded-xl lux-btn-crystal text-xs font-semibold flex items-center gap-2">
                    <i class="theme-icon-indicator fa-solid fa-sun text-amber-400"></i>
                    <span>Sáng / Tối</span>
                </button>
            </div>
        </div>
    </header>

    {{-- Khối thông báo kết quả xử lý phiên (Flash Alert: thành công / lỗi / validate) --}}
    @if(session('success') || session('error') || $errors->any())
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full space-y-3">
        @if(session('success'))
            <div class="p-4 rounded-2xl lux-glass border border-emerald-500/40 text-emerald-200 text-sm flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-400 flex-shrink-0">
                        <i class="fa-solid fa-circle-check"></i>
                    </span>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-200 p-1" aria-label="Đóng"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 rounded-2xl lux-glass border border-rose-500/40 text-rose-200 text-sm flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full bg-rose-500/15 border border-rose-500/30 flex items-center justify-center text-rose-400 flex-shrink-0">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </span>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-200 p-1" aria-label="Đóng"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif
        @if($errors->any())
            <div class="p-4 rounded-2xl lux-glass border border-rose-500/40 text-rose-200 text-sm shadow-lg">
                <div class="flex items-center gap-2 font-bold mb-1.5 text-rose-300">
                    <i class="fa-solid fa-circle-exclamation text-rose-400"></i> Vui lòng kiểm tra lại thông tin:
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 text-rose-200">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
    @endif

    {{-- Khu vực nạp nội dung từng trang con qua Blade @yield --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Chân trang website (dữ liệu Showroom từ CSDL) --}}
    @php
        $footerShowrooms = \App\Models\Showroom::where('status', 'ACTIVE')->orderBy('id', 'asc')->get();
        $brandName = \App\Models\SystemSetting::get('brand_name', 'AUTOLUX');
        $brandDesc = 'AutoLux là hệ thống giới thiệu và kinh doanh xe ô tô chính hãng. Hỗ trợ tra cứu thông số kỹ thuật, so sánh xe, đặt lịch lái thử và đặt cọc trực tuyến.';
        $fbUrl = \App\Models\SystemSetting::get('social_facebook', 'https://facebook.com/autolux');
        $ytUrl = \App\Models\SystemSetting::get('social_youtube', 'https://youtube.com/autolux');
        $igUrl = \App\Models\SystemSetting::get('social_instagram', 'https://instagram.com/autolux');
        $ttUrl = \App\Models\SystemSetting::get('social_tiktok', 'https://tiktok.com/@autolux');
        $newsletterTitle = 'Đăng Ký Nhận Tin';
        $newsletterDesc = 'Nhập email để nhận thông báo về các mẫu xe mới về và chương trình hỗ trợ từ showroom.';
        $newsletterBadge = 'Thông tin email của bạn được bảo mật';
        $copyrightText = '© 2026 AutoLux Showroom. Đồ án Cơ sở 2.';
        $termsText = \App\Models\SystemSetting::get('terms_of_service_text', 'Điều Khoản Dịch Vụ');
        $privacyText = \App\Models\SystemSetting::get('privacy_policy_text', 'Chính Sách Bảo Mật');
        $deliveryText = \App\Models\SystemSetting::get('delivery_process_text', 'Quy Trình Giao Xe');
    @endphp
    <footer class="site-footer mt-12 sm:mt-20 pt-10 sm:pt-16 pb-8 sm:pb-12 text-zinc-400 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                {{-- Cột 1: Thông tin thương hiệu & các kênh mạng xã hội --}}
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="lux-brand-crest">
                            <i class="fa-solid fa-car-side text-lg"></i>
                        </div>
                        <div>
                            <span class="text-2xl font-black font-heading lux-text-foil tracking-widest block">{{ $brandName }}</span>
                            <span class="lux-brand-sub">{{ $headerBrandSlogan }}</span>
                        </div>
                    </div>
                    <p class="text-xs text-zinc-400 leading-relaxed mb-6">
                        {{ $brandDesc }}
                    </p>
                    <div class="flex gap-2.5">
                        @if($fbUrl)<a href="{{ $fbUrl }}" target="_blank" rel="noopener" aria-label="Facebook" class="lux-footer-social-btn"><i class="fa-brands fa-facebook-f text-xs"></i></a>@endif
                        @if($ytUrl)<a href="{{ $ytUrl }}" target="_blank" rel="noopener" aria-label="YouTube" class="lux-footer-social-btn"><i class="fa-brands fa-youtube text-xs"></i></a>@endif
                        @if($igUrl)<a href="{{ $igUrl }}" target="_blank" rel="noopener" aria-label="Instagram" class="lux-footer-social-btn"><i class="fa-brands fa-instagram text-xs"></i></a>@endif
                        @if($ttUrl)<a href="{{ $ttUrl }}" target="_blank" rel="noopener" aria-label="TikTok" class="lux-footer-social-btn"><i class="fa-brands fa-tiktok text-xs"></i></a>@endif
                    </div>
                </div>

                {{-- Cột 2: Danh sách địa chỉ hệ thống Showroom --}}
                <div>
                    <h4 class="text-xs font-bold text-white uppercase tracking-[0.18em] mb-4 flex items-center gap-2">
                        <span class="lux-footer-accent-bar"></span>
                        <span>Hệ Thống Showroom</span>
                    </h4>
                    <div class="space-y-3 text-xs">
                        @forelse($footerShowrooms as $sr)
                            <a href="{{ $showroomsUrl }}?city={{ urlencode($sr->city) }}" class="lux-footer-showroom-card block">
                                <p class="font-bold text-amber-300">{{ $sr->name }}</p>
                                <p class="text-zinc-400 mt-0.5 leading-relaxed">{{ $sr->address }}</p>
                                <p class="text-zinc-500 mt-1">Hotline: <span class="font-mono text-zinc-200 font-bold lux-tabular">{{ $sr->phone }}</span></p>
                            </a>
                        @empty
                            <p class="text-zinc-500 text-xs">Đang cập nhật địa chỉ showroom...</p>
                        @endforelse
                    </div>
                </div>

                {{-- Cột 3: Liên kết dịch vụ, hướng dẫn mua hàng & trang quản trị --}}
                <div>
                    <h4 class="text-xs font-bold text-white uppercase tracking-[0.18em] mb-4 flex items-center gap-2">
                        <span class="lux-footer-accent-bar"></span>
                        <span>Dịch Vụ &amp; Hỗ Trợ</span>
                    </h4>
                    <ul class="space-y-2.5 text-xs text-zinc-400">
                        <li><a href="{{ $aboutUrl }}" class="hover:text-amber-300 transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] text-amber-500"></i> Giới Thiệu AutoLux</a></li>
                        <li><a href="{{ route('vehicles.index') }}" class="hover:text-amber-300 transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] text-amber-500"></i> Danh Mục Xe Có Sẵn</a></li>
                        <li><a href="{{ $showroomsUrl }}" class="hover:text-amber-300 transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] text-amber-500"></i> Hệ Thống Showroom</a></li>
                        <li><a href="{{ $buyingGuideUrl }}" class="hover:text-amber-300 transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] text-amber-500"></i> Hướng Dẫn Mua Hàng &amp; Đặt Cọc</a></li>
                        <li><a href="{{ route('test-drive.create') }}" class="hover:text-amber-300 transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] text-amber-500"></i> Đặt Lịch Lái Thử</a></li>
                        <li><a href="{{ route('comparison.index') }}" class="hover:text-amber-300 transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] text-amber-500"></i> So Sánh Xe</a></li>
                        <li><a href="{{ $contactUrl }}" class="hover:text-amber-300 transition-colors flex items-center gap-2"><i class="fa-solid fa-angle-right text-[10px] text-amber-500"></i> Liên Hệ Tư Vấn</a></li>
                        <li><a href="{{ $adminLoginUrl }}" class="hover:text-amber-300 transition-colors flex items-center gap-2"><i class="fa-solid fa-shield-halved text-[10px] text-amber-500"></i> Đăng Nhập Quản Trị</a></li>
                    </ul>
                </div>

                {{-- Cột 4: Đăng ký nhận tin mới --}}
                <div>
                    <h4 class="text-xs font-bold text-white uppercase tracking-[0.18em] mb-4 flex items-center gap-2">
                        <span class="lux-footer-accent-bar"></span>
                        <span>{{ $newsletterTitle }}</span>
                    </h4>
                    <p class="text-xs text-zinc-400 leading-relaxed mb-4">{{ $newsletterDesc }}</p>
                    <form onsubmit="event.preventDefault(); if (window.autoluxToast) { window.autoluxToast('Cảm ơn bạn đã đăng ký nhận thông tin từ AutoLux!', 'success'); } this.reset();" class="space-y-2.5">
                        <input type="email" placeholder="Nhập địa chỉ email của bạn..." required class="lux-footer-input">
                        <button type="submit" class="w-full py-2.5 rounded-xl text-xs font-bold lux-btn-gold">Đăng Ký</button>
                    </form>
                    <p class="text-[11px] text-zinc-500 mt-3 flex items-center gap-1.5"><i class="fa-solid fa-shield-halved text-amber-400"></i> <span>{{ $newsletterBadge }}</span></p>
                </div>
            </div>

            {{-- Dòng bản quyền và các liên kết chính sách --}}
            <div class="border-t border-white/10 mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-zinc-500 gap-4">
                <p>{{ $copyrightText }}</p>
                <div class="flex flex-wrap gap-x-5 gap-y-3">
                    <a href="{{ $buyingGuideUrl }}" class="hover:text-amber-300 transition-colors">Hướng Dẫn Mua Hàng</a>
                    <a href="{{ route('policies.terms') }}" class="hover:text-amber-300 transition-colors">{{ $termsText }}</a>
                    <a href="{{ route('policies.privacy') }}" class="hover:text-amber-300 transition-colors">{{ $privacyText }}</a>
                    <a href="{{ route('policies.delivery') }}" class="hover:text-amber-300 transition-colors">{{ $deliveryText }}</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Hộp thoại hỗ trợ trực tuyến & kết nối nhân viên tư vấn --}}
    <div id="chatWidgetContainer" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50">
        {{-- Nút mở/đóng hộp thoại hỗ trợ trực tuyến (chỉ hiển thị 1 icon tại mỗi thời điểm) --}}
        <button id="chatToggleBtn" type="button" aria-label="Mở hộp thoại hỗ trợ trực tuyến" aria-expanded="false" class="lux-chat-fab">
            <i class="fa-solid fa-comments lux-fab-icon lux-fab-icon--open" aria-hidden="true"></i>
            <i class="fa-solid fa-xmark lux-fab-icon lux-fab-icon--close" aria-hidden="true"></i>
            <span class="lux-chat-online-dot" aria-hidden="true"></span>
        </button>

        {{-- Khung nội dung trò chuyện hỗ trợ trực tuyến --}}
        <div id="chatModal" class="hidden lux-chat-drawer lux-modal-shell">
            {{-- Thanh tiêu đề hộp thoại --}}
            <div class="lux-chat-head">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="relative flex-shrink-0">
                        <div class="w-10 h-10 rounded-full bg-amber-500/15 border border-amber-500/40 flex items-center justify-center text-amber-300">
                            <i class="fa-solid fa-headset text-base"></i>
                        </div>
                        <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-400 border border-zinc-950"></span>
                    </div>
                    <div class="min-w-0">
                        <h4 class="text-xs font-bold text-white flex items-center gap-1.5 flex-wrap">
                            <span>Hỗ Trợ Trực Tuyến</span>
                            <span id="chatStatusBadge" class="lux-chat-status-pill lux-badge-gold">Trực tuyến</span>
                        </h4>
                        <p class="text-[10px] text-zinc-400 truncate mt-0.5">Tư vấn xe &amp; đặt lịch lái thử</p>
                    </div>
                </div>
                <div class="flex items-center gap-1 flex-shrink-0">
                    <button id="requestHumanBtn" type="button" title="Kết nối trực tiếp nhân viên hỗ trợ" class="text-amber-300 hover:text-white text-[11px] font-semibold px-2.5 py-1.5 rounded-lg bg-amber-500/10 border border-amber-500/30 hover:bg-amber-500/20 transition-colors whitespace-nowrap">
                        <i class="fa-solid fa-headset mr-1"></i>Nhân viên
                    </button>
                    <button id="closeChatBtn" type="button" aria-label="Đóng hộp thoại" class="text-zinc-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5 transition-colors"><i class="fa-solid fa-xmark text-sm"></i></button>
                </div>
            </div>

            {{-- Luồng hiển thị tin nhắn --}}
            <div id="chatMessagesFeed" class="flex-grow p-4 overflow-y-auto space-y-3 text-xs">
                {{-- Tin nhắn lịch sử và phản hồi mới sẽ được chèn động tại đây --}}
            </div>

            {{-- Các nút câu hỏi gợi ý nhanh --}}
            <div class="lux-chat-quickbar">
                <button type="button" onclick="sendQuickMessage('Bảng giá xe hiện đang có sẵn?')" class="lux-chip py-1 px-2.5 text-[11px]"><i class="fa-solid fa-tag text-amber-400 text-[10px]"></i> Bảng giá xe</button>
                <button type="button" onclick="sendQuickMessage('Hướng dẫn đăng ký đặt lịch lái thử xe')" class="lux-chip py-1 px-2.5 text-[11px]"><i class="fa-solid fa-calendar-check text-amber-400 text-[10px]"></i> Đặt lịch lái thử</button>
                <button type="button" onclick="sendQuickMessage('Thủ tục đặt cọc mua xe như thế nào?')" class="lux-chip py-1 px-2.5 text-[11px]"><i class="fa-solid fa-file-invoice-dollar text-amber-400 text-[10px]"></i> Thủ tục đặt cọc</button>
            </div>

            {{-- Biểu mẫu nhập và gửi câu hỏi trực tuyến --}}
            <form id="chatInputForm" class="lux-chat-foot">
                <input type="text" id="chatMessageInput" placeholder="Nhập câu hỏi cần hỗ trợ..." required
                    class="lux-input flex-grow py-2 px-3 text-xs">
                <button type="submit" aria-label="Gửi tin nhắn" class="w-9 h-9 rounded-xl lux-btn-gold flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- Script xử lý tương tác cục bộ trên layout chính (Menu di động, Hộp thoại hỗ trợ, Sáng/Tối) --}}
    <script>
        // 1. Đóng / mở menu điều hướng trên màn hình di động
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                const isOpening = mobileMenu.classList.contains('hidden');
                if (isOpening) {
                    mobileMenu.classList.remove('hidden');
                    mobileMenu.classList.add('menu-entering');
                    requestAnimationFrame(() => mobileMenu.classList.remove('menu-entering'));
                } else {
                    mobileMenu.classList.add('hidden');
                }
                const isOpen = !mobileMenu.classList.contains('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                mobileMenuBtn.querySelector('i').className = isOpen ? 'fa-solid fa-xmark text-base' : 'fa-solid fa-bars text-base';
            });
            mobileMenu.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenuBtn.setAttribute('aria-expanded', 'false');
                mobileMenuBtn.querySelector('i').className = 'fa-solid fa-bars text-base';
            }));
        }

        // 2. Xử lý hộp thoại hỗ trợ trực tuyến & kết nối nhân viên tư vấn
        const chatToggleBtn = document.getElementById('chatToggleBtn');
        const chatModal = document.getElementById('chatModal');
        const closeChatBtn = document.getElementById('closeChatBtn');
        const chatMessagesFeed = document.getElementById('chatMessagesFeed');
        const chatInputForm = document.getElementById('chatInputForm');
        const chatMessageInput = document.getElementById('chatMessageInput');
        const requestHumanBtn = document.getElementById('requestHumanBtn');
        const chatStatusBadge = document.getElementById('chatStatusBadge');

        let chatToken = localStorage.getItem('autolux_chat_token') || '';
        let chatCloseTimer = null;

        function toggleChat() {
            if (!chatModal) return;
            clearTimeout(chatCloseTimer);
            const isHidden = chatModal.classList.contains('hidden');
            if (isHidden) {
                chatModal.classList.remove('hidden');
                chatModal.classList.add('flex');
                chatToggleBtn?.classList.add('is-open');
                chatToggleBtn?.setAttribute('aria-expanded', 'true');
                requestAnimationFrame(() => chatModal.classList.add('chat-open'));
                if (chatMessagesFeed.children.length === 0) {
                    loadChatSession();
                }
            } else {
                chatModal.classList.remove('chat-open');
                chatToggleBtn?.classList.remove('is-open');
                chatToggleBtn?.setAttribute('aria-expanded', 'false');
                chatCloseTimer = setTimeout(() => {
                    chatModal.classList.add('hidden');
                    chatModal.classList.remove('flex');
                }, 260);
            }
        }

        if (chatToggleBtn) chatToggleBtn.addEventListener('click', toggleChat);
        if (closeChatBtn) closeChatBtn.addEventListener('click', toggleChat);

        async function loadChatSession() {
            try {
                const res = await fetch(`{{ route('chat.session') }}?session_token=${chatToken}`);
                const data = await res.json();
                chatToken = data.session_token;
                localStorage.setItem('autolux_chat_token', chatToken);
                updateChatBadge(data.status);

                chatMessagesFeed.innerHTML = '';
                data.messages.forEach(msg => appendMessage(msg.sender_type, msg.message, msg.time));
                scrollToBottom();
            } catch (e) {
                console.error(e);
            }
        }

        function updateChatBadge(status) {
            if (!chatStatusBadge) return;
            if (status === 'STAFF_ACTIVE') {
                chatStatusBadge.textContent = 'Nhân viên hỗ trợ';
                chatStatusBadge.className = 'lux-chat-status-pill lux-badge-emerald';
            } else if (status === 'WAITING_STAFF') {
                chatStatusBadge.textContent = 'Chờ nhân viên...';
                chatStatusBadge.className = 'lux-chat-status-pill lux-badge-sapphire';
            } else {
                chatStatusBadge.textContent = 'Trực tuyến';
                chatStatusBadge.className = 'lux-chat-status-pill lux-badge-gold';
            }
        }

        function appendMessage(sender, text, time = '') {
            const isUser = sender === 'CUSTOMER';
            const isStaff = sender === 'STAFF';
            const div = document.createElement('div');
            div.className = `flex ${isUser ? 'justify-end' : 'justify-start'} items-end gap-2`;

            const bubble = document.createElement('div');
            bubble.className = `max-w-[80%] rounded-2xl px-3.5 py-2.5 text-xs leading-relaxed ${
                isUser
                    ? 'gold-gradient-bg font-semibold rounded-br-none'
                    : isStaff
                        ? 'lux-chat-bubble-staff rounded-bl-none'
                        : 'lux-chat-bubble-support rounded-bl-none'
            }`;

            // Chuyển đổi ký tự đặc biệt HTML để đảm bảo an toàn khi hiển thị nội dung tin nhắn
            const safeHtml = String(text || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/\n/g, '<br>');

            if (isStaff) {
                bubble.innerHTML = `<span class="block text-[10px] font-bold text-emerald-400 mb-1"><i class="fa-solid fa-headset mr-1"></i>Nhân viên hỗ trợ:</span>` + safeHtml;
            } else {
                bubble.innerHTML = safeHtml;
            }

            div.appendChild(bubble);
            chatMessagesFeed.appendChild(div);
            scrollToBottom();
        }

        function scrollToBottom() {
            if (chatMessagesFeed) {
                chatMessagesFeed.scrollTop = chatMessagesFeed.scrollHeight;
            }
        }

        if (chatInputForm) {
            chatInputForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const text = chatMessageInput.value.trim();
                if (!text) return;

                chatMessageInput.value = '';
                appendMessage('CUSTOMER', text);

                try {
                    const res = await fetch(`{{ route('chat.message') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ session_token: chatToken, message: text }),
                    });
                    const data = await res.json();
                    if (data.ai_reply) {
                        appendMessage('SUPPORT', data.ai_reply);
                    }
                    updateChatBadge(data.status);
                } catch (e) {
                    console.error(e);
                }
            });
        }

        function sendQuickMessage(text) {
            chatMessageInput.value = text;
            chatInputForm.dispatchEvent(new Event('submit'));
        }

        if (requestHumanBtn) {
            requestHumanBtn.addEventListener('click', async () => {
                try {
                    await fetch(`{{ route('chat.request_human') }}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ session_token: chatToken }),
                    });
                    appendMessage('SUPPORT', 'Đã gửi yêu cầu kết nối tới nhân viên hỗ trợ của AutoLux.');
                    updateChatBadge('WAITING_STAFF');
                } catch (e) {
                    console.error(e);
                }
            });
        }

        // 3. Bộ điều khiển chuyển đổi chế độ Sáng / Tối
        function applyTheme(theme) {
            const themeIcon = document.getElementById('themeIcon');
            const mobileIcons = document.querySelectorAll('.theme-icon-indicator');
            if (theme === 'light') {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
                if (themeIcon) {
                    themeIcon.className = 'fa-solid fa-moon text-sm text-slate-800';
                }
                mobileIcons.forEach(ic => ic.className = 'theme-icon-indicator fa-solid fa-moon text-slate-800');
            } else {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
                if (themeIcon) {
                    themeIcon.className = 'fa-solid fa-sun text-sm text-amber-400';
                }
                mobileIcons.forEach(ic => ic.className = 'theme-icon-indicator fa-solid fa-sun text-amber-400');
            }
            window.dispatchEvent(new CustomEvent('autolux:themechange', { detail: { theme } }));
        }

        function toggleTheme() {
            const isLight = document.documentElement.classList.contains('light');
            const newTheme = isLight ? 'dark' : 'light';
            localStorage.setItem('autolux_theme', newTheme);
            applyTheme(newTheme);
        }

        const currentTheme = localStorage.getItem('autolux_theme') || 'dark';
        applyTheme(currentTheme);

        const themeToggleBtn = document.getElementById('themeToggleBtn');
        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', toggleTheme);
        }
    </script>

    {{-- Nạp thư viện jQuery 3.7.1, module AJAX (autolux-ajax.js) và module hiệu ứng (autolux-motion.js) --}}
    <script defer src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script defer src="{{ asset('assets/js/autolux-ajax.js') }}?v=5"></script>
    <script defer src="{{ asset('assets/js/autolux-motion.js') }}?v=5"></script>
    @stack('scripts')
</body>
</html>
