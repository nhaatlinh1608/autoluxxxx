<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Brand;
use App\Models\Customer;
use App\Models\Promotion;
use App\Models\Showroom;
use App\Models\SystemSetting;
use App\Models\Vehicle;
use Illuminate\Http\Request;

/**
 * Controller phụ trách các trang hiển thị công khai chính của AutoLux:
 * - Trang chủ (xe nổi bật, thương hiệu, ưu đãi, bài viết, showroom, thống kê nhanh).
 * - Trang Giới thiệu thương hiệu (/gioi-thieu).
 * - Trang Hệ thống Showroom theo thành phố (/showrooms, hỗ trợ lọc AJAX JSON).
 * - Trang Liên hệ & Tư vấn riêng tư (/lien-he).
 */
class HomeController extends Controller
{
    /**
     * Bản đồ ảnh đại diện nội bộ cho từng chi nhánh Showroom Flagship.
     */
    private const SHOWROOM_IMAGE_MAP = [
        'SR-HCM-01' => 'uploads/showrooms/showroom-hcm.jpg',
        'SR-HN-01' => 'uploads/showrooms/showroom-hn.jpg',
        'SR-DN-01' => 'uploads/showrooms/showroom-dn.jpg',
    ];

    /**
     * Tổng hợp dữ liệu hiển thị trên trang chủ showroom AutoLux.
     */
    public function index()
    {
        // 1. Lấy 6 mẫu xe nổi bật đang ở trạng thái sẵn sàng giao ngay
        $featuredVehicles = Vehicle::with(['variant.model.brand', 'primaryImage', 'images', 'showroom'])
            ->where('status', 'AVAILABLE')
            ->latest()
            ->take(6)
            ->get();

        // 2. Danh sách thương hiệu xe sang đang hoạt động kèm số lượng dòng xe
        $brands = Brand::withCount('models')->where('status', 'ACTIVE')->get();

        // 3. Các chương trình ưu đãi đang kích hoạt và còn thời hạn áp dụng
        $promotions = Promotion::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhere('end_date', '>=', now());
            })
            ->latest()
            ->take(3)
            ->get();

        // 4. Các bài viết tạp chí & đánh giá siêu xe mới xuất bản
        $articles = Article::where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        // 5. Danh sách hệ thống showroom flagship đang hoạt động
        $showrooms = Showroom::where('status', 'ACTIVE')->get();

        // 6. Số liệu tổng quan hiển thị tại khu vực Hero KPI
        $stats = [
            'vehicles_available' => Vehicle::where('status', 'AVAILABLE')->count(),
            'brands_count' => Brand::where('status', 'ACTIVE')->count(),
            'showrooms_count' => Showroom::where('status', 'ACTIVE')->count(),
            'happy_customers' => 1250,
        ];

        // 7. Đọc cấu hình nội dung banner Hero từ bảng system_settings
        $homeSettings = SystemSetting::whereIn('key', [
            'hero_image',
            'hero_badge',
            'hero_title_line_1',
            'hero_title_line_2',
            'hero_description',
        ])->pluck('value', 'key')->toArray();

        return view('home', compact(
            'featuredVehicles',
            'brands',
            'promotions',
            'articles',
            'showrooms',
            'stats',
            'homeSettings'
        ));
    }

    /**
     * Hiển thị trang Giới thiệu thương hiệu AutoLux (/gioi-thieu).
     * Truyền danh sách showroom, thương hiệu phân phối và số liệu thống kê thực từ CSDL.
     */
    public function about()
    {
        $showrooms = Showroom::where('status', 'ACTIVE')
            ->withCount(['vehicles' => fn ($query) => $query->where('status', 'AVAILABLE')])
            ->get();

        $brands = Brand::withCount('models')
            ->where('status', 'ACTIVE')
            ->get();

        // Tổng hợp số liệu thống kê thực tế từ cơ sở dữ liệu
        $stats = [
            'vehicles_available' => Vehicle::where('status', 'AVAILABLE')->count(),
            'vehicles_count' => Vehicle::count(),
            'brands_count' => Brand::where('status', 'ACTIVE')->count(),
            'showrooms_count' => Showroom::where('status', 'ACTIVE')->count(),
            'customers_count' => Customer::count(),
            'happy_customers' => 1250,
        ];

        return view('pages.about', compact('showrooms', 'brands', 'stats'));
    }

    /**
     * Hiển thị hệ thống Showroom theo thành phố (/showrooms).
     * Hỗ trợ đồng thời render HTML truyền thống và trả về JSON cho bộ lọc thành phố bằng jQuery AJAX.
     */
    public function showrooms(Request $request)
    {
        $selectedCity = trim((string) $request->input('city', ''));

        // Lấy danh sách các thành phố duy nhất có showroom đang hoạt động
        $cities = Showroom::where('status', 'ACTIVE')
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        // Truy vấn showroom kèm số lượng xe sẵn sàng bán tại từng chi nhánh
        $query = Showroom::where('status', 'ACTIVE')
            ->withCount(['vehicles' => fn ($q) => $q->where('status', 'AVAILABLE')]);

        if ($selectedCity !== '') {
            $query->where('city', $selectedCity);
        }

        $showrooms = $query->orderBy('id')->get();

        // Nếu yêu cầu gửi qua jQuery AJAX hoặc header Accept: application/json thì trả về JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'selected_city' => $selectedCity,
                'count' => $showrooms->count(),
                'showrooms' => $showrooms->map(function (Showroom $sr) {
                    $open = substr((string) $sr->opening_time, 0, 5);
                    $close = substr((string) $sr->closing_time, 0, 5);

                    return [
                        'id' => $sr->id,
                        'code' => $sr->code,
                        'name' => $sr->name,
                        'city' => $sr->city,
                        'address' => $sr->address,
                        'phone' => $sr->phone,
                        'email' => $sr->email,
                        'opening_hours' => $open . ' – ' . $close,
                        'vehicles_count' => (int) $sr->vehicles_count,
                        'image_url' => $this->resolveShowroomImageUrl($sr),
                        'vehicles_link' => route('vehicles.index', ['showroom_id' => $sr->id]),
                        'test_drive_link' => route('test-drive.create', ['showroom_id' => $sr->id]),
                    ];
                })->values(),
            ]);
        }

        return view('pages.showrooms', compact('showrooms', 'cities', 'selectedCity'));
    }

    /**
     * Hiển thị trang Liên hệ & Biểu mẫu tư vấn trực tuyến (/lien-he).
     */
    public function contact()
    {
        $showrooms = Showroom::where('status', 'ACTIVE')
            ->withCount(['vehicles' => fn ($query) => $query->where('status', 'AVAILABLE')])
            ->orderBy('id')
            ->get();

        // Nạp danh sách xe đang sẵn sàng để khách hàng chọn dòng xe quan tâm trong form liên hệ
        $vehicles = Vehicle::with(['variant.model.brand', 'showroom'])
            ->where('status', 'AVAILABLE')
            ->latest()
            ->get();

        return view('pages.contact', compact('showrooms', 'vehicles'));
    }

    /**
     * Trả về URL ảnh đại diện phù hợp cho từng Showroom theo mã chi nhánh hoặc thành phố.
     */
    private function resolveShowroomImageUrl(Showroom $showroom): string
    {
        if (isset(self::SHOWROOM_IMAGE_MAP[$showroom->code])) {
            return asset(self::SHOWROOM_IMAGE_MAP[$showroom->code]);
        }

        $cityLower = mb_strtolower((string) $showroom->city);
        if (str_contains($cityLower, 'hà nội')) {
            return asset('uploads/showrooms/showroom-hn.jpg');
        }

        if (str_contains($cityLower, 'đà nẵng')) {
            return asset('uploads/showrooms/showroom-dn.jpg');
        }

        return asset('uploads/showrooms/showroom-hcm.jpg');
    }
}
