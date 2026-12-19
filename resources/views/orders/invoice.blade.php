<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hóa Đơn Giá Trị Gia Tăng – {{ $order->invoice->invoice_number ?? $order->order_code }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@500;600;700;800&family=Cormorant+Garamond:ital,wght@0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #171717;
            --ink-muted: #52525B;
            --gold: #A97D1E;
            --gold-light: #DFC070;
            --gold-tint: #FBF7EC;
            --crimson: #8B1A22;
            --border-soft: #DCCEA8;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 28px 18px 48px;
            font-family: 'Plus Jakarta Sans', 'Times New Roman', serif;
            color: var(--ink);
            background:
                radial-gradient(ellipse 80% 45% at 50% 0%, rgba(212, 175, 55, 0.16), transparent 65%),
                #F4EFE4;
            font-size: 13px;
            line-height: 1.55;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .toolbar {
            max-width: 840px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .toolbar-note {
            font-size: 12px;
            color: #5C4B24;
            font-weight: 600;
        }
        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn-print {
            padding: 10px 22px;
            border: 1px solid #9A7018;
            border-radius: 10px;
            background: linear-gradient(135deg, #F6E09D 0%, #D4AF37 52%, #AD7F1C 100%);
            color: #14110A;
            font-family: 'Be Vietnam Pro', sans-serif;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px -8px rgba(169, 125, 30, 0.55);
            transition: transform 0.2s ease, filter 0.2s ease;
        }
        .btn-print:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
        }
        .btn-back {
            padding: 10px 16px;
            border: 1px solid #CDB887;
            border-radius: 10px;
            background: #FFFFFF;
            color: #27272A;
            font-family: 'Be Vietnam Pro', sans-serif;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }
        .invoice-box {
            max-width: 840px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 2px solid var(--gold);
            padding: 8px;
            box-shadow: 0 24px 60px -24px rgba(32, 24, 8, 0.25);
        }
        .invoice-inner {
            border: 1px solid var(--crimson);
            padding: 28px 32px 32px;
            position: relative;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            border-bottom: 1.5px solid var(--gold);
            padding-bottom: 16px;
            margin-bottom: 18px;
        }
        .company-brand {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }
        .crest-seal {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
        }
        .company-name {
            margin: 0;
            font-family: 'Be Vietnam Pro', sans-serif;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.03em;
            color: var(--crimson);
        }
        .company-meta {
            margin: 3px 0 0;
            font-size: 12px;
            color: var(--ink-muted);
        }
        .invoice-meta {
            text-align: right;
            font-size: 12px;
            flex-shrink: 0;
            background: var(--gold-tint);
            border: 1px solid var(--border-soft);
            padding: 10px 14px;
            border-radius: 8px;
        }
        .invoice-meta p {
            margin: 2px 0;
        }
        .invoice-no {
            color: var(--crimson);
            font-size: 15px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }
        .header-title {
            text-align: center;
            margin: 18px 0 20px;
        }
        .header-title .eyebrow {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.24em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 4px;
        }
        .header-title h1 {
            font-family: 'Cormorant Garamond', 'Times New Roman', serif;
            color: var(--crimson);
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .header-title p {
            margin: 3px 0;
            font-style: italic;
            color: var(--ink-muted);
            font-size: 12.5px;
        }
        .gold-rule {
            height: 1px;
            width: 180px;
            margin: 10px auto 8px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }
        .buyer-box {
            background: var(--gold-tint);
            border: 1px solid var(--border-soft);
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 18px;
        }
        .buyer-box p {
            margin: 4px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 16px 0;
            font-variant-numeric: tabular-nums;
        }
        th, td {
            border: 1px solid #CBB98F;
            padding: 9px 10px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #F6EEDB;
            color: #4A3812;
            font-family: 'Be Vietnam Pro', sans-serif;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            text-align: center;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .tabular { font-variant-numeric: tabular-nums; }
        .vehicle-specs {
            margin-top: 4px;
            font-size: 12px;
            color: #3F3F46;
            line-height: 1.5;
        }
        .summary-row td {
            background-color: #FCF9F2;
        }
        .grand-total-row td {
            background-color: #F7EED8;
            border-top: 1.5px solid var(--gold);
        }
        .footer-signs {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-top: 34px;
            text-align: center;
        }
        .sign-col {
            flex: 1;
        }
        .sign-title {
            font-family: 'Be Vietnam Pro', sans-serif;
            font-weight: 700;
            font-size: 12px;
            margin: 0;
            color: #18181B;
        }
        .sign-desc {
            font-style: italic;
            font-size: 11px;
            color: var(--ink-muted);
            margin: 3px 0 0;
        }
        .sign-name {
            margin-top: 58px;
            font-weight: 700;
            font-size: 12.5px;
        }
        .stamp-box {
            margin-top: 24px;
            color: var(--crimson);
            font-family: 'Be Vietnam Pro', sans-serif;
            font-weight: 700;
            font-size: 10.5px;
            line-height: 1.45;
            border: 2px double var(--crimson);
            background: rgba(139, 26, 34, 0.04);
            padding: 8px 12px;
            display: inline-block;
            border-radius: 6px;
        }
        .cert-footnote {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 1px dashed var(--border-soft);
            text-align: center;
            font-size: 11px;
            color: var(--ink-muted);
        }
        /* Định dạng chuẩn in ấn A4 sắc nét */
        @page {
            size: A4;
            margin: 10mm;
        }
        @media print {
            body {
                background: #FFFFFF !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .invoice-box {
                max-width: 100%;
                box-shadow: none !important;
                margin: 0;
            }
            .invoice-inner {
                padding: 20px 24px;
            }
        }
    </style>
</head>
<body>
    <!-- Thanh công cụ in hóa đơn (tự ẩn khi in) -->
    <div class="toolbar no-print">
        <div class="toolbar-note">
            Chứng từ điện tử chuẩn in A4 • AutoLux Prestige Motors
        </div>
        <div class="toolbar-actions">
            <a href="{{ route('orders.show', $order->id) }}" class="btn-back">← Chi Tiết Hợp Đồng</a>
            <button type="button" onclick="window.print()" class="btn-print">
                In Hóa Đơn Điện Tử (Print / PDF)
            </button>
        </div>
    </div>

    <!-- Khung chứng nhận hóa đơn giá trị gia tăng -->
    <div class="invoice-box">
        <div class="invoice-inner">
            <!-- Thông tin đơn vị bán hàng và ký hiệu hóa đơn -->
            <div class="header">
                <div class="company-brand">
                    <svg class="crest-seal" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="2" y="2" width="60" height="60" rx="14" fill="#FBF6E8" stroke="#A97D1E" stroke-width="2"/>
                        <rect x="7" y="7" width="50" height="50" rx="10" stroke="#DFC070" stroke-width="1"/>
                        <path d="M18 40L22 24L32 31L42 24L46 40H18Z" fill="#A97D1E"/>
                        <circle cx="22" cy="21" r="2.2" fill="#8B1A22"/>
                        <circle cx="32" cy="18" r="2.6" fill="#8B1A22"/>
                        <circle cx="42" cy="21" r="2.2" fill="#8B1A22"/>
                        <rect x="18" y="43" width="28" height="3.2" rx="1.6" fill="#8B1A22"/>
                    </svg>
                    <div>
                        <h2 class="company-name">CÔNG TY CỔ PHẦN TẬP ĐOÀN SIÊU XE AUTOLUX</h2>
                        <p class="company-meta">Mã số thuế: <strong class="tabular">0318992888</strong></p>
                        <p class="company-meta">Địa chỉ: Tầng trệt, Vincom Center Landmark 81, 720A Điện Biên Phủ, P.22, Bình Thạnh, TP.HCM</p>
                        <p class="company-meta">Hotline: 028 3822 8899 | Website: autolux.vn</p>
                    </div>
                </div>
                <div class="invoice-meta">
                    <p>Mẫu số: <strong>01GTKT0/001</strong></p>
                    <p>Ký hiệu: <strong>AL/26E</strong></p>
                    <p>Số hóa đơn: <span class="invoice-no">{{ $order->invoice->invoice_number ?? 'INV-2026-0001' }}</span></p>
                </div>
            </div>

            <!-- Tiêu đề hóa đơn -->
            <div class="header-title">
                <div class="eyebrow">AutoLux Certified Ownership Document</div>
                <h1>HÓA ĐƠN GIÁ TRỊ GIA TĂNG</h1>
                <div class="gold-rule"></div>
                <p>(Kiêm Biên Bản Nghiệm Thu Bàn Giao Xe Ô Tô Nguyên Chiếc)</p>
                <p>Ngày {{ date('d') }} tháng {{ date('m') }} năm {{ date('Y') }}</p>
            </div>

            <!-- Thông tin người mua hàng -->
            <div class="buyer-box">
                <p><strong>Họ tên người mua hàng:</strong> {{ $order->customer->user->full_name }}</p>
                <p><strong>Số điện thoại:</strong> <span class="tabular">{{ $order->customer->user->phone ?? '0909000000' }}</span></p>
                <p><strong>Địa chỉ:</strong> {{ $order->customer->address ?? $order->customer->user->address ?? 'TP. Hồ Chí Minh' }}</p>
                <p><strong>Hình thức thanh toán:</strong> Chuyển khoản / VNPAY &nbsp;•&nbsp; <strong>Mã số hợp đồng:</strong> <span class="tabular">{{ $order->order_code }}</span></p>
            </div>

            <!-- Bảng kê chi tiết hàng hóa, thuế và tổng thanh toán -->
            <table>
                <thead>
                    <tr>
                        <th style="width: 42px;">STT</th>
                        <th>Tên Hàng Hóa, Dịch Vụ &amp; Thông Số Kỹ Thuật</th>
                        <th style="width: 66px;">ĐVT</th>
                        <th style="width: 52px;">SL</th>
                        <th style="width: 128px;">Đơn Giá (VNĐ)</th>
                        <th style="width: 138px;">Thành Tiền (VNĐ)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>
                            <strong>{{ $order->vehicle->title }}</strong>
                            <div class="vehicle-specs">
                                - Số khung (VIN): <strong class="tabular">{{ $order->vehicle->vin }}</strong><br>
                                - Màu sắc: {{ $order->vehicle->exterior_color }}<br>
                                - Năm sản xuất: <span class="tabular">{{ $order->vehicle->manufacturing_year }}</span><br>
                                - Nguồn gốc: Nhập khẩu chính hãng nguyên chiếc mới 100%
                            </div>
                        </td>
                        <td class="text-center">Chiếc</td>
                        <td class="text-center">01</td>
                        <td class="text-right tabular">{{ number_format($order->vehicle_price, 0, ',', '.') }}</td>
                        <td class="text-right tabular">{{ number_format($order->vehicle_price, 0, ',', '.') }}</td>
                    </tr>
                    @if($order->discount_amount > 0)
                    <tr>
                        <td class="text-center">2</td>
                        <td>Ưu đãi chiết khấu khai xuân độc quyền AutoLux 2026</td>
                        <td class="text-center">Gói</td>
                        <td class="text-center">01</td>
                        <td class="text-right tabular">- {{ number_format($order->discount_amount, 0, ',', '.') }}</td>
                        <td class="text-right tabular">- {{ number_format($order->discount_amount, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td class="text-center">{{ $order->discount_amount > 0 ? 3 : 2 }}</td>
                        <td>Lệ phí trước bạ xe ô tô (10%) &amp; Gói dịch vụ đăng ký biển số</td>
                        <td class="text-center">Gói</td>
                        <td class="text-center">01</td>
                        <td class="text-right tabular">{{ number_format($order->registration_fee + $order->service_fee, 0, ',', '.') }}</td>
                        <td class="text-right tabular">{{ number_format($order->registration_fee + $order->service_fee, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-center">{{ $order->discount_amount > 0 ? 4 : 3 }}</td>
                        <td>Bảo hiểm thân vỏ vật chất cao cấp 02 năm trọn gói</td>
                        <td class="text-center">Gói</td>
                        <td class="text-center">01</td>
                        <td class="text-right tabular">{{ number_format($order->insurance_fee, 0, ',', '.') }}</td>
                        <td class="text-right tabular">{{ number_format($order->insurance_fee, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="summary-row">
                        <td colspan="5" class="text-right"><strong>Cộng tiền hàng (Subtotal):</strong></td>
                        <td class="text-right tabular"><strong>{{ number_format($order->vehicle_price - $order->discount_amount, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr class="summary-row">
                        <td colspan="5" class="text-right"><strong>Thuế suất GTGT (VAT 10%):</strong></td>
                        <td class="text-right tabular"><strong>{{ number_format($order->vat_amount, 0, ',', '.') }}</strong></td>
                    </tr>
                    <tr class="grand-total-row">
                        <td colspan="5" class="text-right"><strong style="color: #8B1A22; font-size: 13.5px;">TỔNG CỘNG TIỀN THANH TOÁN:</strong></td>
                        <td class="text-right tabular" style="color: #8B1A22; font-size: 15px; font-weight: 800;">{{ number_format($order->total_amount, 0, ',', '.') }} VNĐ</td>
                    </tr>
                </tbody>
            </table>

            <!-- Khu vực chữ ký xác nhận và con dấu điện tử -->
            <div class="footer-signs">
                <div class="sign-col">
                    <p class="sign-title">NGƯỜI MUA HÀNG</p>
                    <p class="sign-desc">(Ký, ghi rõ họ tên)</p>
                    <div class="sign-name">{{ $order->customer->user->full_name }}</div>
                </div>
                <div class="sign-col">
                    <p class="sign-title">NGƯỜI LẬP HÓA ĐƠN</p>
                    <p class="sign-desc">(Ký, ghi rõ họ tên)</p>
                    <div class="sign-name">Kế Toán Trưởng AutoLux</div>
                </div>
                <div class="sign-col">
                    <p class="sign-title">THỦ TRƯỞNG ĐƠN VỊ</p>
                    <p class="sign-desc">(Ký, đóng dấu điện tử)</p>
                    <div class="stamp-box">
                        ĐÃ KÝ ĐIỆN TỬ BỞI<br>
                        TỔNG GIÁM ĐỐC AUTOLUX MOTORS<br>
                        <span style="font-size: 9.5px; font-weight: 600;">MST: 0318992888</span>
                    </div>
                </div>
            </div>

            <div class="cert-footnote">
                Hóa đơn điện tử có giá trị pháp lý theo Nghị định 123/2020/NĐ-CP &amp; Luật Giao Dịch Điện Tử 2023 • Tra cứu tại autolux.vn
            </div>
        </div>
    </div>
</body>
</html>
