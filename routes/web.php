<?php

/**
 * Tệp định tuyến (Routing) chính của hệ thống AutoLux Luxury Car Showroom.
 * Phân chia rõ 3 phân hệ theo mô hình MVC & RBAC:
 * 1. Phân hệ công khai (khách vãng lai tham quan showroom, xem xe, tư vấn).
 * 2. Phân hệ khách hàng đã đăng nhập (hồ sơ cá nhân, yêu thích, đặt cọc, đơn hàng, thanh toán).
 * 3. Phân hệ quản trị & nhân viên (kiểm soát quyền truy cập theo từng vai trò Role Middleware).
 */

use App\Http\Controllers\Admin\AuditLogAdminController;
use App\Http\Controllers\Admin\ChatAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryAdminController;
use App\Http\Controllers\Admin\LeadAdminController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\PaymentAdminController;
use App\Http\Controllers\Admin\PaymentSettingAdminController;
use App\Http\Controllers\Admin\ReportAdminController;
use App\Http\Controllers\Admin\SettingAdminController;
use App\Http\Controllers\Admin\ShowroomAdminController;
use App\Http\Controllers\Admin\TestDriveAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\VehicleAdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ComparisonController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TestDriveController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. CÁC ROUTE CÔNG KHAI (PUBLIC STOREFRONT)
// =========================================================================

// Trang chủ & các trang thông tin thương hiệu, showroom theo thành phố, liên hệ
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gioi-thieu', [HomeController::class, 'about'])->name('about');
Route::get('/showrooms', [HomeController::class, 'showrooms'])->name('showrooms.index');
Route::get('/lien-he', [HomeController::class, 'contact'])->name('contact');

// Danh mục xe, API tìm kiếm nhanh AJAX và trang chi tiết từng xe
Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/quick-search', [VehicleController::class, 'quickSearch'])->name('vehicles.search');
Route::get('/vehicles/{id}', [VehicleController::class, 'show'])->name('vehicles.show');

// So sánh thông số kỹ thuật giữa các mẫu xe (lưu qua Session, hỗ trợ AJAX JSON)
Route::get('/comparison', [ComparisonController::class, 'index'])->name('comparison.index');
Route::post('/comparison/add', [ComparisonController::class, 'add'])->name('comparison.add');
Route::post('/comparison/remove', [ComparisonController::class, 'remove'])->name('comparison.remove');
Route::get('/comparison/clear', [ComparisonController::class, 'clear'])->name('comparison.clear');

// Yêu cầu tư vấn (AJAX/Form) & đặt lịch hẹn lái thử tại showroom
Route::post('/consultation', [ConsultationController::class, 'store'])->name('consultation.store');
Route::get('/test-drive', [TestDriveController::class, 'create'])->name('test-drive.create');
Route::post('/test-drive', [TestDriveController::class, 'store'])->name('test-drive.store');
Route::get('/test-drive/confirmation/{id}', [TestDriveController::class, 'confirmation'])->name('test-drive.confirmation');

// Tạp chí, tin tức & đánh giá xe sang
Route::get('/news', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/news/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Các trang chính sách & hướng dẫn mua hàng dành cho khách hàng
Route::get('/dieu-khoan-dich-vu', [PolicyController::class, 'terms'])->name('policies.terms');
Route::get('/chinh-sach-bao-mat', [PolicyController::class, 'privacy'])->name('policies.privacy');
Route::get('/quy-trinh-giao-xe', [PolicyController::class, 'delivery'])->name('policies.delivery');
Route::get('/huong-dan-mua-hang', [PolicyController::class, 'buyingGuide'])->name('policies.buying-guide');

// Các endpoint hộp thoại AutoLux Concierge (khớp từ khóa PHP thuần & chuyên viên tư vấn trực tuyến)
Route::get('/chat/session', [ChatController::class, 'getSession'])->name('chat.session');
Route::post('/chat/message', [ChatController::class, 'sendMessage'])->name('chat.message');
Route::post('/chat/request-human', [ChatController::class, 'requestHuman'])->name('chat.request_human');

// Xác thực tài khoản khách hàng (đăng nhập, đăng ký, Google OAuth, đăng xuất)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/auth/google', [AuthController::class, 'googleRedirect'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'googleCallback'])->name('auth.google.callback');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Cổng đăng nhập riêng dành cho Ban Quản Trị & Nhân sự nội bộ
Route::get('/quan-tri', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/quan-tri', [AuthController::class, 'adminLogin'])->name('admin.login.submit');
Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login.alias');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.alias.submit');

// =========================================================================
// 2. CÁC ROUTE KHÁCH HÀNG ĐÃ ĐĂNG NHẬP (YÊU CẦU MIDDLEWARE AUTH)
// =========================================================================
Route::middleware('auth')->group(function () {
    // Quản lý hồ sơ cá nhân, tải ảnh đại diện và đổi mật khẩu bảo mật
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');

    // Danh sách xe yêu thích (hỗ trợ bật/tắt bằng AJAX không tải lại trang)
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Tra cứu lịch hẹn lái thử cá nhân
    Route::get('/my-test-drives', [TestDriveController::class, 'myBookings'])->name('my-test-drives');

    // Đặt cọc giữ số VIN xe & theo dõi phiếu đặt cọc
    Route::get('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/{id}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::get('/my-reservations', [ReservationController::class, 'myReservations'])->name('my-reservations');

    // Lập đơn hàng mua xe, xem chi tiết và xuất hóa đơn VAT
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{id}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('my-orders');

    // Cổng thanh toán trực tuyến / đăng ký tiền mặt tại văn phòng & xem biên lai
    Route::get('/payments/checkout', [PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::post('/payments/process', [PaymentController::class, 'process'])->name('payments.process');
    Route::get('/payments/receipt/{id}', [PaymentController::class, 'receipt'])->name('payments.receipt');
});

// =========================================================================
// 3. CÁC ROUTE QUẢN TRỊ & NHÂN VIÊN (PHÂN QUYỀN RBAC THEO VAI TRÒ)
// =========================================================================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:SUPER_ADMIN,SHOWROOM_MANAGER,SALES_CONSULTANT,SERVICE_STAFF'])->group(function () {
    // Nhóm tra cứu kho xe và đơn hàng dùng chung cho toàn bộ nhân sự nội bộ
    Route::get('/vehicles', [VehicleAdminController::class, 'index'])->name('vehicles.index');
    Route::get('/orders', [OrderAdminController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderAdminController::class, 'show'])->name('orders.show');

    // Nhóm quyền quản trị cấp cao: chỉ SUPER_ADMIN và SHOWROOM_MANAGER được phép truy cập
    Route::middleware('role:SUPER_ADMIN,SHOWROOM_MANAGER')->group(function () {
        // Bảng điều khiển tổng quan (KPI & biểu đồ doanh thu)
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Quản lý tài khoản người dùng, phân quyền vai trò, khóa/mở khóa và cấp VIP
        Route::get('/users', [UserAdminController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserAdminController::class, 'create'])->name('users.create');
        Route::post('/users', [UserAdminController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserAdminController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserAdminController::class, 'update'])->name('users.update');
        Route::put('/users/{user}/password', [UserAdminController::class, 'updatePassword'])->name('users.password');
        Route::patch('/users/{user}/status', [UserAdminController::class, 'toggleStatus'])->name('users.status');
        Route::patch('/users/{user}/vip', [UserAdminController::class, 'toggleVip'])->name('users.vip');

        // CRUD kho xe và quản lý thư viện ảnh/video của từng xe
        Route::get('/vehicles/create', [VehicleAdminController::class, 'create'])->name('vehicles.create');
        Route::post('/vehicles', [VehicleAdminController::class, 'store'])->name('vehicles.store');
        Route::get('/vehicles/{id}/edit', [VehicleAdminController::class, 'edit'])->name('vehicles.edit');
        Route::put('/vehicles/{id}', [VehicleAdminController::class, 'update'])->name('vehicles.update');
        Route::patch('/vehicles/{vehicle}/media/{media}/primary', [VehicleAdminController::class, 'setPrimaryMedia'])->name('vehicles.media.primary');
        Route::delete('/vehicles/{vehicle}/media/{media}', [VehicleAdminController::class, 'destroyMedia'])->name('vehicles.media.destroy');
        Route::delete('/vehicles/{id}', [VehicleAdminController::class, 'destroy'])->name('vehicles.destroy');

        // Báo cáo thống kê doanh thu & nhật ký kiểm toán hệ thống (Audit Logs)
        Route::get('/reports', [ReportAdminController::class, 'index'])->name('reports.index');
        Route::get('/audit-logs', [AuditLogAdminController::class, 'index'])->name('audit-logs.index');

        // Quản lý danh sách các chi nhánh Showroom Flagship
        Route::get('/showrooms', [ShowroomAdminController::class, 'index'])->name('showrooms.index');
        Route::get('/showrooms/create', [ShowroomAdminController::class, 'create'])->name('showrooms.create');
        Route::post('/showrooms', [ShowroomAdminController::class, 'store'])->name('showrooms.store');
        Route::get('/showrooms/{id}/edit', [ShowroomAdminController::class, 'edit'])->name('showrooms.edit');
        Route::put('/showrooms/{id}', [ShowroomAdminController::class, 'update'])->name('showrooms.update');
        Route::delete('/showrooms/{id}', [ShowroomAdminController::class, 'destroy'])->name('showrooms.destroy');

        // Cấu hình thông số hệ thống, phương thức thanh toán & đối soát giao dịch
        Route::get('/settings', [SettingAdminController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingAdminController::class, 'update'])->name('settings.update');
        Route::get('/payment-settings', [PaymentSettingAdminController::class, 'index'])->name('payment-settings.index');
        Route::post('/payment-settings', [PaymentSettingAdminController::class, 'update'])->name('payment-settings.update');
        Route::get('/payments', [PaymentAdminController::class, 'index'])->name('payments.index');
        Route::patch('/payments/{payment}/confirm', [PaymentAdminController::class, 'confirm'])->name('payments.confirm');
    });

    // Nhóm quyền kinh doanh (CRM, đơn hàng, lịch lái thử & hộp thoại tư vấn trực tuyến)
    Route::middleware('role:SUPER_ADMIN,SHOWROOM_MANAGER,SALES_CONSULTANT')->group(function () {
        Route::put('/orders/{id}/status', [OrderAdminController::class, 'updateStatus'])->name('orders.update_status');

        Route::get('/leads', [LeadAdminController::class, 'index'])->name('leads.index');
        Route::get('/leads/{id}', [LeadAdminController::class, 'show'])->name('leads.show');
        Route::post('/leads/{id}/activity', [LeadAdminController::class, 'addActivity'])->name('leads.add_activity');
        Route::put('/leads/{id}/status', [LeadAdminController::class, 'updateStatus'])->name('leads.update_status');

        Route::get('/test-drives', [TestDriveAdminController::class, 'index'])->name('test-drives.index');
        Route::put('/test-drives/{id}/status', [TestDriveAdminController::class, 'updateStatus'])->name('test-drives.update_status');

        Route::get('/chat', [ChatAdminController::class, 'index'])->name('chat.index');
        Route::get('/chat/{id}', [ChatAdminController::class, 'show'])->name('chat.show');
        Route::post('/chat/{id}/reply', [ChatAdminController::class, 'reply'])->name('chat.reply');
        Route::post('/chat/{id}/close', [ChatAdminController::class, 'close'])->name('chat.close');
    });

    // Nhóm quyền kỹ thuật & bàn giao xe (kiểm định PDI 168 điểm và lịch giao xe)
    Route::middleware('role:SUPER_ADMIN,SHOWROOM_MANAGER,SERVICE_STAFF')->group(function () {
        Route::get('/deliveries', [DeliveryAdminController::class, 'index'])->name('deliveries.index');
        Route::get('/deliveries/create', [DeliveryAdminController::class, 'create'])->name('deliveries.create');
        Route::post('/deliveries', [DeliveryAdminController::class, 'store'])->name('deliveries.store');
        Route::put('/deliveries/{id}/status', [DeliveryAdminController::class, 'updateStatus'])->name('deliveries.update_status');
    });
});
