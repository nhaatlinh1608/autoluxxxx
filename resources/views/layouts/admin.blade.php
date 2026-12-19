<!DOCTYPE html>
<html lang="vi" class="dark">

<head>
    {{-- Cấu hình mã hóa UTF-8, khung nhìn di động và CSRF Token cho các thao tác quản trị --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AutoLux – Trang Quản Trị Hệ Thống')</title>

    {{-- Biểu tượng trang (Favicon) thương hiệu AutoLux --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=5">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}?v=5">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=5">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=5">

    {{-- Phông chữ Google Fonts: Be Vietnam Pro + Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    {{-- Bộ biểu tượng Font Awesome 6.5.1 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Áp dụng sớm giao diện Sáng / Tối đã lưu trong localStorage trước khi render --}}
    <script>
        (function () {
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

    {{-- Nạp gói CSS biên dịch sẵn kèm CSS giao diện & hiệu ứng cơ bản (v5) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('assets/css/autolux-luxury.css') }}?v=5">
    <link rel="stylesheet" href="{{ asset('assets/css/autolux-motion.css') }}?v=5">

    {{-- Tinh chỉnh cục bộ cho bảng dữ liệu & thanh lưu cài đặt trên trang quản trị --}}
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .gold-accent {
            color: #F59E0B;
        }

        html.light .settings-save-bar {
            background: #FFFFFF !important;
            border-color: #CBD5E1 !important;
            box-shadow: 0 10px 24px -12px rgba(15, 23, 42, 0.16) !important;
        }

        html.light .settings-save-bar .text-white {
            color: #0F172A !important;
        }

        @media (max-width: 767px) {
            .overflow-x-auto > table {
                min-width: 720px;
            }

            body.admin-menu-open {
                overflow: hidden;
            }
        }
    </style>
    @stack('styles')
</head>

<body class="min-h-screen flex flex-col antialiased">
    {{-- Thanh tiến trình tải trang đầu màn hình & khung thông báo Toast dùng chung --}}
    <div id="autoluxProgressBar" aria-hidden="true"></div>
    <div id="autoluxToastContainer" aria-live="polite"></div>

    {{-- Xác định nhóm quyền truy cập (RBAC) và khởi tạo avatar/chữ cái viết tắt cho nhân viên hiện tại --}}
    @php
        $currentUser = auth()->user();
        $hasFullAdminAccess = $currentUser->hasFullAdminAccess();
        $hasSalesAccess = $currentUser->hasSalesAccess();
        $hasDeliveryAccess = $currentUser->hasDeliveryAccess();

        $adminName = trim($currentUser->full_name ?? 'AL');
        $adminParts = preg_split('/\s+/u', $adminName, -1, PREG_SPLIT_NO_EMPTY);
        $adminInitials = count($adminParts) >= 2
            ? mb_strtoupper(mb_substr($adminParts[0], 0, 1, 'UTF-8') . mb_substr(end($adminParts), 0, 1, 'UTF-8'), 'UTF-8')
            : mb_strtoupper(mb_substr($adminName, 0, 2, 'UTF-8'), 'UTF-8');

        // Xử lý an toàn cả ảnh đại diện dạng URL tuyệt đối lẫn ảnh tải lên cục bộ (uploads/avatars/...)
        $adminAvatarUrl = null;
        if (!empty($currentUser->avatar)) {
            $adminAvatarUrl = \Illuminate\Support\Str::startsWith($currentUser->avatar, ['http://', 'https://'])
                ? $currentUser->avatar
                : asset(ltrim($currentUser->avatar, '/'));
        }
    @endphp

    <div class="flex-grow flex min-w-0">
        {{-- Thanh điều hướng bên trái (Sidebar phân quyền theo vai trò RBAC) --}}
        <aside id="adminSidebar"
            class="fixed inset-y-0 left-0 z-50 w-72 md:w-64 admin-sidebar flex-shrink-0 flex flex-col justify-between min-h-screen max-h-screen overflow-y-auto -translate-x-full md:translate-x-0 md:static transition-transform duration-300 ease-out">
            <div>
                {{-- Logo & tiêu đề trang quản trị --}}
                <div class="h-20 flex items-center px-5 border-b border-white/10 gap-3">
                    <div class="lux-brand-crest">
                        <i class="fa-solid fa-car-side text-base"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="text-lg font-black font-heading tracking-widest lux-text-foil block">AUTOLUX</span>
                        <span class="lux-admin-brand-sub truncate">Trang Quản Trị</span>
                    </div>
                    <button id="adminSidebarClose" type="button"
                        class="md:hidden ml-auto w-9 h-9 rounded-xl lux-icon-btn"
                        aria-label="Đóng menu"><i class="fa-solid fa-xmark"></i></button>
                </div>

                {{-- Danh sách liên kết chức năng quản trị theo từng nhóm nghiệp vụ --}}
                <nav class="p-3.5 space-y-1">
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ $hasFullAdminAccess ? '' : 'hidden ' }}lux-admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-chart-pie w-4 text-sm"></i>
                        <span>Tổng Quan KPI</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                        class="{{ $hasFullAdminAccess ? '' : 'hidden ' }}lux-admin-nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-users-gear w-4 text-sm"></i>
                        <span>Quản Lý Tài Khoản</span>
                    </a>

                    <div class="lux-admin-section-label">Kinh Doanh &amp; Kho Xe</div>

                    <a href="{{ route('admin.vehicles.index') }}"
                        class="lux-admin-nav-link {{ request()->routeIs('admin.vehicles.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-car-side w-4 text-sm"></i>
                        <span>Quản Lý Kho Xe</span>
                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                        class="lux-admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-receipt w-4 text-sm"></i>
                        <span>Đơn Hàng &amp; Đặt Cọc</span>
                    </a>

                    <a href="{{ route('admin.deliveries.index') }}"
                        class="{{ $hasDeliveryAccess ? '' : 'hidden ' }}lux-admin-nav-link {{ request()->routeIs('admin.deliveries.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-truck-ramp-box w-4 text-sm"></i>
                        <span>Bàn Giao Xe (PDI)</span>
                    </a>

                    <a href="{{ route('admin.showrooms.index') }}"
                        class="{{ $hasFullAdminAccess ? '' : 'hidden ' }}lux-admin-nav-link {{ request()->routeIs('admin.showrooms.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-store w-4 text-sm"></i>
                        <span>Quản Lý Showroom</span>
                    </a>

                    <div class="{{ $hasSalesAccess ? 'block' : 'hidden' }} lux-admin-section-label">
                        Khách Hàng &amp; CRM
                    </div>

                    <a href="{{ route('admin.leads.index') }}"
                        class="{{ $hasSalesAccess ? '' : 'hidden ' }}lux-admin-nav-link {{ request()->routeIs('admin.leads.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-users-viewfinder w-4 text-sm"></i>
                        <span>CRM Khách Tiềm Năng</span>
                    </a>

                    <a href="{{ route('admin.test-drives.index') }}"
                        class="{{ $hasSalesAccess ? '' : 'hidden ' }}lux-admin-nav-link {{ request()->routeIs('admin.test-drives.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-calendar-check w-4 text-sm"></i>
                        <span>Lịch Hẹn Lái Thử</span>
                    </a>

                    <a href="{{ route('admin.chat.index') }}"
                        class="{{ $hasSalesAccess ? '' : 'hidden ' }}lux-admin-nav-link justify-between {{ request()->routeIs('admin.chat.*') ? 'is-active' : '' }}">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-headset w-4 text-sm"></i>
                            <span>Chat Trực Tuyến</span>
                        </span>
                        @php $waitChat = \App\Models\ChatSession::where('status', 'WAITING_STAFF')->count(); @endphp
                        @if($waitChat > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rose-500 text-white">{{ $waitChat }}</span>
                        @endif
                    </a>

                    <div class="{{ $hasFullAdminAccess ? 'block' : 'hidden' }} lux-admin-section-label">
                        Báo Cáo &amp; Hệ Thống
                    </div>

                    <a href="{{ route('admin.reports.index') }}"
                        class="{{ $hasFullAdminAccess ? '' : 'hidden ' }}lux-admin-nav-link {{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-chart-line w-4 text-sm"></i>
                        <span>Báo Cáo Doanh Thu</span>
                    </a>

                    <a href="{{ route('admin.settings.index') }}"
                        class="{{ $hasFullAdminAccess ? '' : 'hidden ' }}lux-admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-sliders w-4 text-sm"></i>
                        <span>Banner &amp; Cài Đặt Hệ Thống</span>
                    </a>

                    <a href="{{ route('admin.payment-settings.index') }}"
                        class="{{ $hasFullAdminAccess ? '' : 'hidden ' }}lux-admin-nav-link {{ request()->routeIs('admin.payment-settings.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-money-check-dollar w-4 text-sm"></i>
                        <span>Cấu Hình Thanh Toán Cọc</span>
                    </a>

                    <a href="{{ route('admin.payments.index') }}"
                        class="{{ $hasFullAdminAccess ? '' : 'hidden ' }}lux-admin-nav-link {{ request()->routeIs('admin.payments.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-cash-register w-4 text-sm"></i>
                        <span>Xác Nhận Thu Tiền Mặt</span>
                    </a>

                    <a href="{{ route('admin.audit-logs.index') }}"
                        class="{{ $hasFullAdminAccess ? '' : 'hidden ' }}lux-admin-nav-link {{ request()->routeIs('admin.audit-logs.*') ? 'is-active' : '' }}">
                        <i class="fa-solid fa-shield-halved w-4 text-sm"></i>
                        <span>Nhật Ký Kiểm Toán</span>
                    </a>
                </nav>
            </div>

            {{-- Nút mở nhanh trang khách hàng & thẻ thông tin quản trị viên đang đăng nhập --}}
            <div class="p-4 border-t border-white/10 space-y-3">
                <a href="{{ route('home') }}" target="_blank"
                    class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl lux-btn-crystal text-xs font-semibold">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-amber-400"></i> Xem Trang Khách Hàng
                </a>

                <div class="flex items-center gap-3 p-2.5 rounded-xl lux-glass border border-white/10">
                    @if($adminAvatarUrl)
                        <img src="{{ $adminAvatarUrl }}" alt="{{ $currentUser->full_name }}"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';"
                             class="w-9 h-9 rounded-full object-cover border border-amber-500/50 flex-shrink-0">
                        <span class="lux-avatar-crest lux-avatar-crest--md" style="display: none;">{{ $adminInitials }}</span>
                    @else
                        <span class="lux-avatar-crest lux-avatar-crest--md">{{ $adminInitials }}</span>
                    @endif
                    <div class="overflow-hidden min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ $currentUser->full_name }}</p>
                        <p class="text-[10px] text-amber-400 truncate">
                            {{ $currentUser->roles->first()->display_name ?? 'Nhân Viên' }}
                        </p>
                    </div>
                </div>
            </div>
        </aside>

        <button id="adminSidebarOverlay" type="button"
            class="fixed inset-0 z-40 hidden bg-black/70 backdrop-blur-sm md:hidden"
            aria-label="Đóng menu quản trị"></button>

        {{-- Khu vực nội dung chính bên phải (Topbar + Thông báo + Trang con) --}}
        <div class="flex-grow flex flex-col min-h-screen min-w-0 w-full">
            {{-- Thanh tiêu đề Topbar --}}
            <header class="lux-admin-topbar min-h-16 md:h-20 flex items-center justify-between px-3 sm:px-4 md:px-6 py-3 z-30 gap-3 sticky top-0">
                <div class="flex items-center gap-3 min-w-0">
                    <button id="adminSidebarOpen" type="button"
                        class="md:hidden w-10 h-10 flex-shrink-0 rounded-xl lux-icon-btn text-amber-400"
                        aria-label="Mở menu"><i class="fa-solid fa-bars"></i></button>
                    <div class="min-w-0">
                        <h1 class="text-sm sm:text-base md:text-lg font-extrabold font-heading text-white truncate">
                            @yield('page_title', 'Bảng Điều Khiển AutoLux')
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
                    {{-- Nút chuyển đổi giao diện Sáng / Tối --}}
                    <button id="themeToggleBtn" type="button" aria-label="Toggle Theme" title="Chuyển chế độ Sáng / Tối"
                        class="lux-icon-btn">
                        <i id="themeIcon" class="fa-solid fa-sun text-xs text-amber-400"></i>
                    </button>

                    {{-- Nhãn trạng thái hệ thống trực tuyến --}}
                    <span class="hidden lg:flex lux-badge-emerald py-1.5 px-3 items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        <span>Hệ Thống Sẵn Sàng</span>
                    </span>

                    {{-- Nút đăng xuất an toàn bằng phương thức POST + CSRF --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-10 h-10 sm:w-auto text-xs text-rose-400 hover:text-rose-300 font-semibold sm:px-3 sm:py-1.5 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 transition-colors flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            <span class="hidden sm:inline">Đăng Xuất</span>
                        </button>
                    </form>
                </div>
            </header>

            {{-- Khối thông báo kết quả xử lý (thành công / lỗi) --}}
            @if(session('success') || session('error'))
            <div class="px-3 sm:px-4 md:px-6 pt-4 space-y-2.5">
                @if(session('success'))
                    <div class="p-3.5 rounded-2xl lux-glass border border-emerald-500/40 text-emerald-200 text-xs flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-200 p-1" aria-label="Đóng"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="p-3.5 rounded-2xl lux-glass border border-rose-500/40 text-rose-200 text-xs flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-triangle-exclamation text-rose-400 text-sm"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-rose-400 hover:text-rose-200 p-1" aria-label="Đóng"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                @endif
            </div>
            @endif

            {{-- Vùng hiển thị nội dung của từng trang quản trị --}}
            <main class="p-3 sm:p-4 md:p-6 flex-grow min-w-0">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Script quản lý chuyển đổi giao diện Sáng / Tối và đóng mở Sidebar di động --}}
    <script>
        // 1. Áp dụng và lưu chế độ giao diện Sáng / Tối cho khu vực quản trị
        function applyAdminTheme(theme) {
            const themeIcon = document.getElementById('themeIcon');
            if (theme === 'light') {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
                if (themeIcon) {
                    themeIcon.className = 'fa-solid fa-moon text-xs text-slate-800';
                }
            } else {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
                if (themeIcon) {
                    themeIcon.className = 'fa-solid fa-sun text-xs text-amber-400';
                }
            }
            window.dispatchEvent(new CustomEvent('autolux:themechange', { detail: { theme } }));
        }

        function toggleAdminTheme() {
            const isLight = document.documentElement.classList.contains('light');
            const newTheme = isLight ? 'dark' : 'light';
            localStorage.setItem('autolux_theme', newTheme);
            applyAdminTheme(newTheme);
        }

        const savedAdminTheme = localStorage.getItem('autolux_theme') || 'dark';
        applyAdminTheme(savedAdminTheme);

        const themeToggleBtn = document.getElementById('themeToggleBtn');
        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', toggleAdminTheme);
        }

        // 2. Điều khiển trượt đóng / mở Sidebar trên màn hình nhỏ
        const adminSidebar = document.getElementById('adminSidebar');
        const adminSidebarOpen = document.getElementById('adminSidebarOpen');
        const adminSidebarClose = document.getElementById('adminSidebarClose');
        const adminSidebarOverlay = document.getElementById('adminSidebarOverlay');

        function setAdminSidebar(open) {
            if (!adminSidebar || !adminSidebarOverlay) return;
            adminSidebar.classList.toggle('-translate-x-full', !open);
            adminSidebarOverlay.classList.toggle('hidden', !open);
            document.body.classList.toggle('admin-menu-open', open);
        }

        adminSidebarOpen?.addEventListener('click', () => setAdminSidebar(true));
        adminSidebarClose?.addEventListener('click', () => setAdminSidebar(false));
        adminSidebarOverlay?.addEventListener('click', () => setAdminSidebar(false));
        adminSidebar?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
            if (window.innerWidth < 768) setAdminSidebar(false);
        }));
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') setAdminSidebar(false);
        });
    </script>

    {{-- Nạp jQuery 3.7.1 và script hiệu ứng / thông báo Toast dùng chung (v5) --}}
    <script defer src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script defer src="{{ asset('assets/js/autolux-motion.js') }}?v=5"></script>
    @stack('scripts')
</body>

</html>
