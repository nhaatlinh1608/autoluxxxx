<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller quản lý danh sách xe yêu thích (Wishlist / Favorites) của khách hàng.
 * Yêu cầu đăng nhập (middleware auth) và hỗ trợ bật/tắt trạng thái bằng jQuery AJAX.
 */
class FavoriteController extends Controller
{
    /**
     * Hiển thị danh sách các mẫu xe yêu thích của người dùng hiện tại có phân trang.
     */
    public function index()
    {
        $user = Auth::user();
        $favorites = Favorite::with(['vehicle.variant.model.brand', 'vehicle.primaryImage', 'vehicle.images', 'vehicle.showroom'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(12);

        return view('favorites.index', compact('favorites'));
    }

    /**
     * Thêm hoặc xóa một mẫu xe khỏi danh sách yêu thích và trả về tổng số mới qua JSON/Redirect.
     */
    public function toggle(Request $request)
    {
        // Kiểm tra mã xe hợp lệ trước khi thao tác cơ sở dữ liệu
        $validated = $request->validate([
            'vehicle_id' => 'required|integer|exists:vehicles,id',
        ], [
            'vehicle_id.required' => 'Thiếu thông tin mẫu xe cần lưu.',
            'vehicle_id.exists' => 'Mẫu xe không tồn tại trên hệ thống.',
        ]);

        $vehicleId = (int) $validated['vehicle_id'];
        $user = Auth::user();

        $favorite = Favorite::where('user_id', $user->id)
            ->where('vehicle_id', $vehicleId)
            ->first();

        // Nếu xe đã có trong yêu thích thì xóa, ngược lại thêm mới vào bảng favorites
        if ($favorite) {
            $favorite->delete();
            $isFavorited = false;
            $message = 'Đã xóa mẫu xe khỏi danh sách yêu thích.';
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'vehicle_id' => $vehicleId,
            ]);
            $isFavorited = true;
            $message = 'Đã thêm mẫu xe vào danh sách yêu thích!';
        }

        $favoritesCount = Favorite::where('user_id', $user->id)->count();

        // Trả về JSON để autolux-ajax.js cập nhật biểu tượng trái tim và huy hiệu #navFavCount ngay lập tức
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'favorited' => $isFavorited,
                'isFavorited' => $isFavorited,
                'message' => $message,
                'favorites_count' => $favoritesCount,
                'totalFavorites' => $favoritesCount,
            ]);
        }

        return back()->with('success', $message);
    }
}
