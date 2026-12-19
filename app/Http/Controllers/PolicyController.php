<?php

namespace App\Http\Controllers;

/**
 * Controller hiển thị các trang chính sách và hướng dẫn khách hàng của AutoLux:
 * - Điều khoản dịch vụ (/dieu-khoan-dich-vu)
 * - Chính sách bảo mật (/chinh-sach-bao-mat)
 * - Quy trình kiểm định & bàn giao xe (/quy-trinh-giao-xe)
 * - Hướng dẫn mua hàng 6 bước (/huong-dan-mua-hang)
 */
class PolicyController extends Controller
{
    /**
     * Hiển thị trang Điều khoản dịch vụ của AutoLux.
     */
    public function terms()
    {
        return $this->render([
            'icon' => 'fa-file-contract',
            'eyebrow' => 'Pháp lý & giao dịch',
            'title' => 'Điều Khoản Dịch Vụ',
            'description' => 'Các nguyên tắc sử dụng nền tảng, đặt lịch, đặt cọc và giao dịch mua xe tại AutoLux.',
            'sections' => [
                [
                    'title' => '1. Phạm vi áp dụng',
                    'paragraphs' => [
                        'Điều khoản này áp dụng cho khách truy cập, khách hàng đăng ký tài khoản và mọi giao dịch được khởi tạo trên website AutoLux.',
                        'Khi sử dụng website hoặc gửi yêu cầu dịch vụ, quý khách xác nhận đã đọc, hiểu và đồng ý tuân thủ các điều khoản được công bố tại đây.',
                    ],
                ],
                [
                    'title' => '2. Tài khoản khách hàng',
                    'items' => [
                        'Cung cấp thông tin chính xác, đầy đủ và cập nhật khi đăng ký.',
                        'Tự bảo mật mật khẩu và chịu trách nhiệm với hoạt động phát sinh từ tài khoản.',
                        'Thông báo ngay cho AutoLux khi phát hiện truy cập hoặc giao dịch bất thường.',
                    ],
                ],
                [
                    'title' => '3. Thông tin xe và giá bán',
                    'paragraphs' => [
                        'Hình ảnh, thông số và giá niêm yết được cập nhật theo dữ liệu showroom. Màu sắc thực tế, trang bị và chi phí lăn bánh có thể thay đổi theo từng xe, thời điểm và địa phương đăng ký.',
                        'Báo giá chính thức là báo giá được AutoLux xác nhận bằng văn bản hoặc thể hiện trong hợp đồng mua bán.',
                    ],
                ],
                [
                    'title' => '4. Đặt cọc và thanh toán',
                    'items' => [
                        'Xe chỉ được giữ chỗ sau khi khoản đặt cọc được xác nhận thành công.',
                        'Tiền đặt cọc được khấu trừ vào giá trị hợp đồng mua xe.',
                        'Điều kiện hoàn, chuyển hoặc hủy cọc thực hiện theo phiếu đặt cọc và hợp đồng cụ thể.',
                        'Khách hàng không chuyển tiền đến tài khoản cá nhân không được AutoLux công bố hoặc xác nhận.',
                    ],
                ],
                [
                    'title' => '5. Lái thử và sử dụng dịch vụ',
                    'paragraphs' => [
                        'Người lái thử phải có giấy phép lái xe hợp lệ, tuân thủ hướng dẫn an toàn và chịu trách nhiệm về hành vi vi phạm pháp luật trong thời gian trải nghiệm.',
                    ],
                ],
                [
                    'title' => '6. Giới hạn trách nhiệm và thay đổi điều khoản',
                    'paragraphs' => [
                        'AutoLux nỗ lực duy trì thông tin chính xác và hệ thống ổn định nhưng không bảo đảm website luôn hoạt động liên tục trong mọi tình huống bất khả kháng hoặc bảo trì.',
                        'Điều khoản có thể được cập nhật để phù hợp với hoạt động kinh doanh và quy định pháp luật. Phiên bản mới có hiệu lực kể từ thời điểm được đăng tải.',
                    ],
                ],
            ],
        ]);
    }

    /**
     * Hiển thị trang Chính sách bảo mật thông tin khách hàng.
     */
    public function privacy()
    {
        return $this->render([
            'icon' => 'fa-shield-halved',
            'eyebrow' => 'An toàn thông tin',
            'title' => 'Chính Sách Bảo Mật',
            'description' => 'Cách AutoLux thu thập, sử dụng, lưu trữ và bảo vệ thông tin cá nhân của khách hàng.',
            'sections' => [
                [
                    'title' => '1. Thông tin được thu thập',
                    'items' => [
                        'Thông tin nhận dạng và liên hệ: họ tên, email, số điện thoại, địa chỉ.',
                        'Thông tin phục vụ giao dịch: xe quan tâm, lịch lái thử, đặt cọc, hợp đồng và thanh toán.',
                        'Dữ liệu kỹ thuật: địa chỉ IP, loại thiết bị, trình duyệt và nhật ký truy cập cần thiết cho bảo mật.',
                        'Nội dung trao đổi với bộ phận AutoLux Concierge hoặc chuyên viên tư vấn.',
                    ],
                ],
                [
                    'title' => '2. Mục đích sử dụng',
                    'items' => [
                        'Xử lý yêu cầu tư vấn, lái thử, đặt cọc, mua xe và bàn giao xe.',
                        'Xác thực tài khoản, phòng chống gian lận và bảo vệ giao dịch.',
                        'Cải thiện trải nghiệm, chất lượng dịch vụ và chăm sóc sau bán hàng.',
                        'Gửi thông tin ưu đãi khi khách hàng đã đồng ý nhận truyền thông.',
                    ],
                ],
                [
                    'title' => '3. Chia sẻ dữ liệu',
                    'paragraphs' => [
                        'AutoLux không bán thông tin cá nhân. Dữ liệu chỉ được chia sẻ trong phạm vi cần thiết với đơn vị thanh toán, ngân hàng, bảo hiểm, đăng ký xe, vận chuyển hoặc cơ quan có thẩm quyền theo quy định pháp luật.',
                        'Các đối tác tiếp nhận dữ liệu phải tuân thủ nghĩa vụ bảo mật tương ứng với dịch vụ được cung cấp.',
                    ],
                ],
                [
                    'title' => '4. Lưu trữ và bảo vệ',
                    'paragraphs' => [
                        'Dữ liệu được lưu trong thời gian cần thiết để cung cấp dịch vụ, thực hiện hợp đồng và đáp ứng nghĩa vụ pháp lý. AutoLux áp dụng kiểm soát truy cập, mã hóa mật khẩu, nhật ký kiểm toán và sao lưu phù hợp để hạn chế rủi ro.',
                    ],
                ],
                [
                    'title' => '5. Quyền của khách hàng',
                    'items' => [
                        'Yêu cầu xem, cập nhật hoặc sửa thông tin cá nhân.',
                        'Rút lại sự đồng ý nhận nội dung quảng bá.',
                        'Yêu cầu hạn chế hoặc xóa dữ liệu khi pháp luật và nghĩa vụ giao dịch cho phép.',
                        'Gửi khiếu nại về việc xử lý dữ liệu tới bộ phận chăm sóc khách hàng AutoLux.',
                    ],
                ],
                [
                    'title' => '6. Cookie và cập nhật chính sách',
                    'paragraphs' => [
                        'Website có thể sử dụng cookie cần thiết để duy trì phiên đăng nhập, danh sách so sánh và tùy chọn giao diện. Chính sách này có thể được cập nhật khi quy trình hoặc quy định pháp luật thay đổi.',
                    ],
                ],
            ],
        ]);
    }

    /**
     * Hiển thị trang Quy trình kiểm tra PDI 168 điểm và bàn giao xe 6 bước.
     */
    public function delivery()
    {
        return $this->render([
            'icon' => 'fa-truck-ramp-box',
            'eyebrow' => 'Trải nghiệm sở hữu',
            'title' => 'Quy Trình Giao Xe',
            'description' => 'Sáu bước kiểm soát minh bạch từ khi xác nhận đơn hàng đến khi bàn giao xe và chăm sóc sau bán hàng.',
            'sections' => [
                [
                    'title' => '1. Xác nhận đơn hàng',
                    'paragraphs' => [
                        'Chuyên viên xác nhận mẫu xe, số VIN, màu sắc, trang bị, giá bán, ưu đãi và thời gian giao dự kiến với khách hàng.',
                    ],
                ],
                [
                    'title' => '2. Hoàn thiện hợp đồng và thanh toán',
                    'paragraphs' => [
                        'Hai bên ký hợp đồng mua bán, đối chiếu thông tin xuất hóa đơn và hoàn tất các đợt thanh toán theo tiến độ đã thống nhất.',
                    ],
                ],
                [
                    'title' => '3. Hồ sơ đăng ký và bảo hiểm',
                    'paragraphs' => [
                        'AutoLux hỗ trợ chuẩn bị hóa đơn, hồ sơ nguồn gốc, đăng ký biển số, bảo hiểm bắt buộc và các gói bảo hiểm tự nguyện theo lựa chọn của khách hàng.',
                    ],
                ],
                [
                    'title' => '4. Kiểm tra PDI 168 điểm',
                    'items' => [
                        'Ngoại thất, nội thất, lốp, mâm và phụ kiện đi kèm.',
                        'Động cơ, truyền động, hệ thống điện và các tính năng an toàn.',
                        'Mức nhiên liệu hoặc pin, dung dịch vận hành và cập nhật phần mềm.',
                        'Vệ sinh, hiệu chỉnh và chạy thử xác nhận trước bàn giao.',
                    ],
                ],
                [
                    'title' => '5. Hẹn lịch và bàn giao',
                    'paragraphs' => [
                        'Khách hàng chọn nhận xe tại showroom hoặc địa điểm đã thỏa thuận. Khi bàn giao, chuyên viên hướng dẫn vận hành, kết nối ứng dụng, kiểm đếm chìa khóa, tài liệu, phụ kiện và cùng ký biên bản nhận xe.',
                    ],
                ],
                [
                    'title' => '6. Chăm sóc sau bán hàng',
                    'paragraphs' => [
                        'Sau bàn giao, AutoLux tiếp tục hỗ trợ lịch bảo dưỡng, bảo hành, cứu hộ, giải đáp vận hành và các chương trình chăm sóc dành cho chủ xe.',
                    ],
                ],
            ],
        ]);
    }

    /**
     * Hiển thị trang Hướng dẫn mua xe sang trực tuyến 6 bước tại AutoLux (/huong-dan-mua-hang).
     */
    public function buyingGuide()
    {
        return $this->render([
            'icon' => 'fa-compass',
            'eyebrow' => 'Hướng dẫn giao dịch',
            'title' => 'Hướng Dẫn Mua Hàng',
            'description' => 'Sáu bước sở hữu siêu xe và xe sang minh bạch, an toàn và cá nhân hóa trọn vẹn tại hệ thống Showroom AutoLux.',
            'sections' => [
                [
                    'title' => 'Bước 1: Tra cứu & So sánh mẫu xe',
                    'paragraphs' => [
                        'Quý khách truy cập mục Bộ Sưu Tập Xe hoặc sử dụng thanh tìm kiếm nhanh trên thanh điều hướng để lọc xe theo thương hiệu, showroom trưng bày, loại nhiên liệu, hộp số và tầm giá mong muốn.',
                    ],
                    'items' => [
                        'Xem chi tiết bộ ảnh độ phân giải cao, thông số kỹ thuật, màu ngoại thất/nội thất và bảng dự toán trả góp.',
                        'Thêm tối đa 4 mẫu xe vào bảng So Sánh Thông Số để đối chiếu công suất, mô-men xoắn và trang bị.',
                        'Lưu các mẫu xe tâm đắc vào Danh Sách Yêu Thích để theo dõi thuận tiện trong tài khoản cá nhân.',
                    ],
                ],
                [
                    'title' => 'Bước 2: Đặt lịch lái thử VIP',
                    'paragraphs' => [
                        'Trước khi quyết định, quý khách có thể đặt lịch lái thử trực tuyến tại một trong 3 Flagship Showroom (TP. Hồ Chí Minh, Hà Nội, Đà Nẵng) hoặc yêu cầu đưa xe trải nghiệm tận tư gia.',
                    ],
                    'items' => [
                        'Chọn mẫu xe, chi nhánh showroom, ngày giờ phù hợp và nhập số giấy phép lái xe hợp lệ.',
                        'Nhận mã xác nhận lịch hẹn ngay lập tức và được chuyên viên kinh doanh phụ trách liên hệ chuẩn bị xe trước giờ hẹn.',
                    ],
                ],
                [
                    'title' => 'Bước 3: Đặt cọc trực tuyến giữ số VIN độc bản',
                    'paragraphs' => [
                        'Khi đã chọn đúng chiếc xe ưng ý, quý khách đăng nhập tài khoản khách hàng và nhấn nút "Đặt Cọc Giữ Xe" ngay tại trang chi tiết xe để khóa quyền ưu tiên trên đúng số khung (VIN) đó.',
                    ],
                    'items' => [
                        'Mức đặt cọc tiêu chuẩn theo niêm yết hệ thống và thời hạn bảo lưu xe rõ ràng trên phiếu đặt cọc.',
                        '100% khoản tiền đặt cọc được khấu trừ trực tiếp vào tổng giá trị hợp đồng khi quý khách chuyển đổi sang đơn hàng mua xe.',
                    ],
                ],
                [
                    'title' => 'Bước 4: Lập hợp đồng & Áp dụng ưu đãi thành viên',
                    'paragraphs' => [
                        'Từ trang chi tiết xe hoặc phiếu đặt cọc đã thanh toán, quý khách khởi tạo đơn hàng mua xe với bảng dự toán chi phí lăn bánh minh bạch (giá xe, lệ phí trước bạ, bảo hiểm, phí dịch vụ đăng kiểm và thuế VAT).',
                    ],
                    'items' => [
                        'Nhập mã ưu đãi (Promotion Code) còn hiệu lực như chương trình VIP Member để hệ thống tự động tính chiết khấu.',
                        'Hệ thống tự động sinh mã đơn hàng và hóa đơn VAT điện tử để quý khách tra cứu, đối chiếu hoặc in lưu hồ sơ bất cứ lúc nào.',
                    ],
                ],
                [
                    'title' => 'Bước 5: Thanh toán linh hoạt & Bảo mật',
                    'paragraphs' => [
                        'AutoLux cung cấp đa dạng phương thức thanh toán được cấu hình minh bạch tại cổng thanh toán:',
                    ],
                    'items' => [
                        'Thanh toán trực tuyến qua cổng VNPAY, ví điện tử MoMo hoặc chuyển khoản ngân hàng qua mã QR định danh.',
                        'Đăng ký thanh toán trực tiếp bằng tiền mặt/thẻ tại văn phòng AutoLux TP. Hồ Chí Minh hoặc Đà Nẵng có biên lai xác nhận.',
                        'Hỗ trợ kết nối ngân hàng đối tác cho gói vay mua xe sang lên đến 80% giá trị xe với lãi suất ưu đãi.',
                    ],
                ],
                [
                    'title' => 'Bước 6: Kiểm định PDI 168 điểm & Bàn giao xe + Bảo hành',
                    'paragraphs' => [
                        'Đội ngũ kỹ thuật viên trưởng tiến hành quy trình kiểm định PDI 168 hạng mục nghiêm ngặt trước khi làm lễ bàn giao xe trang trọng tại VIP Lounge hoặc tận nơi theo yêu cầu.',
                    ],
                    'items' => [
                        'Bàn giao đầy đủ chìa khóa thông minh, sổ bảo hành chính hãng, hồ sơ đăng ký và biên bản nghiệm thu.',
                        'Kích hoạt chế độ bảo hành chính hãng, bảo dưỡng định kỳ và đặc quyền cứu hộ 24/7 trên toàn quốc.',
                    ],
                ],
            ],
        ]);
    }

    /**
     * Gắn ngày cập nhật mặc định và render giao diện dùng chung cho nhóm trang chính sách.
     */
    private function render(array $policy)
    {
        $policy['updatedAt'] = '18/12/2026';

        return view('policies.show', compact('policy'));
    }
}
