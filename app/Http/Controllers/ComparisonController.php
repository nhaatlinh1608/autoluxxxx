<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

/**
 * Controller quản lý bảng so sánh thông số kỹ thuật các mẫu xe (tối đa 4 xe).
 * Dữ liệu danh sách ID xe được lưu trong Laravel Session và hỗ trợ cập nhật trực tiếp qua AJAX JSON.
 */
class ComparisonController extends Controller
{
    /**
     * Hiển thị trang bảng so sánh thông số kỹ thuật giữa các mẫu xe đã chọn.
     */
    public function index()
    {
        $comparisonIds = session()->get('comparison_vehicles', []);
        $vehicles = Vehicle::with(['variant.model.brand', 'primaryImage', 'images', 'showroom'])
            ->whereIn('id', $comparisonIds)
            ->get();

        return view('comparison.index', compact('vehicles'));
    }

    /**
     * Thêm một mẫu xe vào danh sách so sánh trong Session (giới hạn tối đa 4 xe).
     */
    public function add(Request $request)
    {
        $validated = $request->validate([
            'vehicle_id' => 'required|integer|exists:vehicles,id',
        ], [
            'vehicle_id.required' => 'Vui lòng chọn mẫu xe cần so sánh.',
            'vehicle_id.exists' => 'Mẫu xe không tồn tại trên hệ thống.',
        ]);

        $vehicleId = (int) $validated['vehicle_id'];
        $comparisonIds = array_map('intval', session()->get('comparison_vehicles', []));

        // Kiểm tra xe đã tồn tại trong danh sách so sánh hay chưa
        if (in_array($vehicleId, $comparisonIds, true)) {
            $count = count($comparisonIds);

            return response()->json([
                'success' => true,
                'already_added' => true,
                'message' => 'Mẫu xe này đã có sẵn trong danh sách so sánh.',
                'count' => $count,
                'comparison_count' => $count,
            ]);
        }

        // Giới hạn tối đa 4 xe để bảng so sánh hiển thị trực quan trên màn hình
        if (count($comparisonIds) >= 4) {
            $count = count($comparisonIds);

            return response()->json([
                'success' => false,
                'message' => 'Quý khách chỉ có thể so sánh tối đa 4 mẫu xe cùng lúc.',
                'count' => $count,
                'comparison_count' => $count,
            ]);
        }

        $comparisonIds[] = $vehicleId;
        session()->put('comparison_vehicles', $comparisonIds);
        $count = count($comparisonIds);

        return response()->json([
            'success' => true,
            'message' => 'Đã thêm xe vào danh sách so sánh.',
            'count' => $count,
            'comparison_count' => $count,
        ]);
    }

    /**
     * Xóa một mẫu xe khỏi danh sách so sánh hiện tại (hỗ trợ cả AJAX JSON và form chuẩn).
     */
    public function remove(Request $request)
    {
        $vehicleId = (int) $request->input('vehicle_id');
        $comparisonIds = array_map('intval', session()->get('comparison_vehicles', []));

        $comparisonIds = array_values(array_filter($comparisonIds, fn (int $id) => $id !== $vehicleId));
        session()->put('comparison_vehicles', $comparisonIds);
        $count = count($comparisonIds);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa mẫu xe khỏi bảng so sánh.',
                'count' => $count,
                'comparison_count' => $count,
            ]);
        }

        return back()->with('success', 'Đã xóa mẫu xe khỏi bảng so sánh.');
    }

    /**
     * Xóa toàn bộ các mẫu xe đang có trong danh sách so sánh.
     */
    public function clear()
    {
        session()->forget('comparison_vehicles');

        return redirect()->route('comparison.index')->with('success', 'Đã xóa toàn bộ danh sách so sánh.');
    }
}
