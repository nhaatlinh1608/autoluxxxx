<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\CarModel;
use App\Models\CarVariant;
use App\Models\Showroom;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $hcmShowroom = Showroom::where('code', 'SR-HCM-01')->first();
        $hnShowroom = Showroom::where('code', 'SR-HN-01')->first();
        $dnShowroom = Showroom::where('code', 'SR-DN-01')->first();

        $catalog = [
            [
                'brand' => [
                    'name' => 'Porsche',
                    'slug' => 'porsche',
                    'logo' => 'uploads/vehicles/porsche-911-gts-1.jpg',
                    'country' => 'Đức',
                    'description' => 'Biểu tượng xe thể thao đỉnh cao và sự hoàn hảo trong từng chi tiết kỹ nghệ cơ khí Đức.',
                ],
                'models' => [
                    [
                        'name' => '911 Carrera',
                        'slug' => 'porsche-911-carrera',
                        'description' => 'Huyền thoại thể thao động cơ đặt sau với DNA đua xe thuần túy.',
                        'variants' => [
                            [
                                'variant_name' => '911 Carrera GTS (992.2)',
                                'model_year' => 2026,
                                'engine' => '3.6L T-Hybrid Boxer 6 xi-lanh',
                                'engine_capacity' => '3591 cc',
                                'horsepower' => 541,
                                'torque' => '610 Nm',
                                'transmission' => '8-Speed PDK',
                                'drivetrain' => 'RWD',
                                'fuel_type' => 'HYBRID',
                                'seat_count' => 4,
                                'warranty_period' => '4 Năm',
                                'warranty_mileage' => 'Không giới hạn km',
                                'warranty_description' => 'Bảo hành chính hãng Porsche Toàn cầu kèm gói hỗ trợ Porsche Roadside 24/7',
                                'base_price' => 10580000000,
                                'description' => 'Đỉnh cao sức mạnh với động cơ T-Hybrid điện khí hóa hoàn toàn mới, tăng tốc 0-100 km/h chỉ 3.0 giây.',
                                'vehicles' => [
                                    [
                                        'vin' => 'WP0AB2A97TS189201',
                                        'stock_code' => 'POR-911-GTS-01',
                                        'exterior_color' => 'Carmine Red',
                                        'interior_color' => 'Black Leather with Crayon Stitching',
                                        'manufacturing_year' => 2026,
                                        'mileage' => 45,
                                        'cost_price' => 9500000000,
                                        'selling_price' => 10850000000,
                                        'showroom_id' => $hcmShowroom?->id,
                                        'status' => 'AVAILABLE',
                                        'images' => [
                                            'uploads/vehicles/porsche-911-gts-1.jpg',
                                            'uploads/vehicles/porsche-911-gts-2.jpg',
                                            'uploads/vehicles/porsche-911-gts-3.jpg',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'Panamera',
                        'slug' => 'porsche-panamera',
                        'description' => 'Chiếc sedan thể thao sang trọng đỉnh cao kết hợp hiệu năng vượt trội và không gian tiện nghi.',
                        'variants' => [
                            [
                                'variant_name' => 'Panamera 4 E-Hybrid',
                                'model_year' => 2026,
                                'engine' => '2.9L Twin-Turbo V6 + Electric Motor',
                                'engine_capacity' => '2894 cc',
                                'horsepower' => 470,
                                'torque' => '650 Nm',
                                'transmission' => '8-Speed PDK',
                                'drivetrain' => 'AWD',
                                'fuel_type' => 'PLUG_IN_HYBRID',
                                'seat_count' => 5,
                                'warranty_period' => '4 Năm',
                                'warranty_mileage' => 'Không giới hạn km',
                                'warranty_description' => 'Bảo hành chính hãng Porsche 4 năm, pin hybrid bảo hành 8 năm.',
                                'base_price' => 6420000000,
                                'description' => 'Hệ thống treo chủ động Porsche Active Ride hoàn toàn mới mang đến độ êm ái chưa từng có.',
                                'vehicles' => [
                                    [
                                        'vin' => 'WP0AA2A94TS204812',
                                        'stock_code' => 'POR-PAN-4EH-01',
                                        'exterior_color' => 'Gentian Blue Metallic',
                                        'interior_color' => 'Saddle Brown / Luxor Beige',
                                        'manufacturing_year' => 2026,
                                        'mileage' => 120,
                                        'cost_price' => 5800000000,
                                        'selling_price' => 6650000000,
                                        'showroom_id' => $hnShowroom?->id,
                                        'status' => 'AVAILABLE',
                                        'images' => [
                                            'uploads/vehicles/porsche-panamera-1.jpg',
                                            'uploads/vehicles/porsche-panamera-2.jpg',
                                            'uploads/vehicles/porsche-panamera-3.jpg',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'brand' => [
                    'name' => 'Mercedes-Benz',
                    'slug' => 'mercedes-benz',
                    'logo' => 'uploads/vehicles/maybach-s680-1.jpg',
                    'country' => 'Đức',
                    'description' => 'Đỉnh cao của sự sang trọng, công nghệ dẫn đầu thế giới xe hơi trong hơn 130 năm.',
                ],
                'models' => [
                    [
                        'name' => 'S-Class Maybach',
                        'slug' => 'mercedes-maybach-s-class',
                        'description' => 'Biểu tượng tối thượng của giới tinh hoa và doanh nhân thành đạt.',
                        'variants' => [
                            [
                                'variant_name' => 'Maybach S 680 4MATIC',
                                'model_year' => 2026,
                                'engine' => '6.0L V12 Biturbo',
                                'engine_capacity' => '5980 cc',
                                'horsepower' => 621,
                                'torque' => '900 Nm',
                                'transmission' => '9G-TRONIC',
                                'drivetrain' => 'AWD',
                                'fuel_type' => 'GASOLINE',
                                'seat_count' => 4,
                                'warranty_period' => '3 Năm',
                                'warranty_mileage' => 'Không giới hạn km',
                                'warranty_description' => 'Đặc quyền chăm sóc Maybach First Class toàn cầu',
                                'base_price' => 15990000000,
                                'description' => 'Khoang nội thất hạng nhất với ghế thương gia bọc da Nappa Exclusive, hệ thống âm thanh Burmester 4D High-End.',
                                'vehicles' => [
                                    [
                                        'vin' => 'W1K680MAYBACH9901',
                                        'stock_code' => 'MB-MAY-S680-01',
                                        'exterior_color' => 'Two-Tone Onyx Black / High-Tech Silver',
                                        'interior_color' => 'Exclusive Nappa Crystal White',
                                        'manufacturing_year' => 2026,
                                        'mileage' => 15,
                                        'cost_price' => 14200000000,
                                        'selling_price' => 16390000000,
                                        'showroom_id' => $hcmShowroom?->id,
                                        'status' => 'AVAILABLE',
                                        'images' => [
                                            'uploads/vehicles/maybach-s680-1.jpg',
                                            'uploads/vehicles/maybach-s680-2.jpg',
                                            'uploads/vehicles/maybach-s680-3.jpg',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    [
                        'name' => 'G-Class',
                        'slug' => 'mercedes-amg-g-class',
                        'description' => 'Ông vua địa hình việt dã biểu tượng với khả năng chinh phục mọi cung đường.',
                        'variants' => [
                            [
                                'variant_name' => 'Mercedes-AMG G 63 V8 Biturbo',
                                'model_year' => 2026,
                                'engine' => '4.0L V8 Biturbo with Mild-Hybrid 48V',
                                'engine_capacity' => '3982 cc',
                                'horsepower' => 585,
                                'torque' => '850 Nm',
                                'transmission' => 'AMG SPEEDSHIFT TCT 9G',
                                'drivetrain' => '4WD',
                                'fuel_type' => 'GASOLINE',
                                'seat_count' => 5,
                                'warranty_period' => '3 Năm',
                                'warranty_mileage' => 'Không giới hạn km',
                                'warranty_description' => 'Gói bảo dưỡng cao cấp AMG Service Partner',
                                'base_price' => 11750000000,
                                'description' => 'Hệ thống treo AMG ACTIVE RIDE CONTROL mới nhất kiểm soát chống lật thủy lực vượt trội.',
                                'vehicles' => [
                                    [
                                        'vin' => 'W463G63AMG2026002',
                                        'stock_code' => 'MB-G63-AMG-01',
                                        'exterior_color' => 'G Manufaktur Night Black Magno',
                                        'interior_color' => 'Bengal Red / Black Quilted Leather',
                                        'manufacturing_year' => 2026,
                                        'mileage' => 88,
                                        'cost_price' => 10500000000,
                                        'selling_price' => 12190000000,
                                        'showroom_id' => $hnShowroom?->id,
                                        'status' => 'AVAILABLE',
                                        'images' => [
                                            'uploads/vehicles/amg-g63-1.jpg',
                                            'uploads/vehicles/amg-g63-2.jpg',
                                            'uploads/vehicles/amg-g63-3.jpg',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'brand' => [
                    'name' => 'BMW',
                    'slug' => 'bmw',
                    'logo' => 'uploads/vehicles/bmw-7series-1.jpg',
                    'country' => 'Đức',
                    'description' => 'Niềm cảm hứng lái bất tận - The Ultimate Driving Machine với công nghệ hiện đại hàng đầu.',
                ],
                'models' => [
                    [
                        'name' => '7 Series',
                        'slug' => 'bmw-7-series',
                        'description' => 'Sedan đầu bảng phong cách tương lai với rạp chiếu phim Theatre Screen 31.3 inch.',
                        'variants' => [
                            [
                                'variant_name' => 'BMW 735i M Sport',
                                'model_year' => 2026,
                                'engine' => '3.0L TwinPower Turbo 6 xi-lanh',
                                'engine_capacity' => '2998 cc',
                                'horsepower' => 286,
                                'torque' => '425 Nm',
                                'transmission' => '8-Speed Steptronic Sport',
                                'drivetrain' => 'RWD',
                                'fuel_type' => 'MILD_HYBRID',
                                'seat_count' => 5,
                                'warranty_period' => '5 Năm',
                                'warranty_mileage' => 'Không giới hạn km',
                                'warranty_description' => 'Bảo hành 5 năm chính hãng BMW kèm gói cứu hộ khẩn cấp BMW Roadside Assistance',
                                'base_price' => 5199000000,
                                'description' => 'Màn hình Panorama Theatre Screen 8K 31.3 inch biến hàng ghế sau thành rạp chiếu phim di động đỉnh cao.',
                                'vehicles' => [
                                    [
                                        'vin' => 'WBA735IMSPORT2601',
                                        'stock_code' => 'BMW-735-MSP-01',
                                        'exterior_color' => 'Oxide Grey Metallic',
                                        'interior_color' => 'BMW Individual Merino Amarone',
                                        'manufacturing_year' => 2026,
                                        'mileage' => 210,
                                        'cost_price' => 4600000000,
                                        'selling_price' => 5350000000,
                                        'showroom_id' => $dnShowroom?->id,
                                        'status' => 'AVAILABLE',
                                        'images' => [
                                            'uploads/vehicles/bmw-7series-1.jpg',
                                            'uploads/vehicles/bmw-7series-2.jpg',
                                            'uploads/vehicles/bmw-7series-3.jpg',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'brand' => [
                    'name' => 'Lexus',
                    'slug' => 'lexus',
                    'logo' => 'uploads/vehicles/lexus-lx600-1.jpg',
                    'country' => 'Nhật Bản',
                    'description' => 'Triết lý hiếu khách Omotenashi kết hợp độ bền bỉ và sự tĩnh lặng tuyệt đối.',
                ],
                'models' => [
                    [
                        'name' => 'LX 600',
                        'slug' => 'lexus-lx-600',
                        'description' => 'Mẫu SUV full-size sang trọng đầu bảng của thương hiệu hạng sang Nhật Bản.',
                        'variants' => [
                            [
                                'variant_name' => 'LX 600 VIP 4 Chỗ',
                                'model_year' => 2026,
                                'engine' => '3.5L V6 Twin-Turbo',
                                'engine_capacity' => '3445 cc',
                                'horsepower' => 409,
                                'torque' => '650 Nm',
                                'transmission' => '10-Speed Direct-Shift',
                                'drivetrain' => '4WD',
                                'fuel_type' => 'GASOLINE',
                                'seat_count' => 4,
                                'warranty_period' => '5 Năm',
                                'warranty_mileage' => 'Không giới hạn km',
                                'warranty_description' => 'Bảo dưỡng miễn phí toàn diện 3 năm hoặc 60.000 km.',
                                'base_price' => 9210000000,
                                'description' => 'Cấu hình 4 chỗ độc bản với ghế sau thương gia ngả 48 độ, bàn làm việc và hệ thống giải trí độc lập.',
                                'vehicles' => [
                                    [
                                        'vin' => 'JTJHY01W0P4019283',
                                        'stock_code' => 'LEX-LX600-VIP-01',
                                        'exterior_color' => 'Sonic Titanium',
                                        'interior_color' => 'Sunflare Ochre Semi-Aniline Leather',
                                        'manufacturing_year' => 2026,
                                        'mileage' => 1500,
                                        'cost_price' => 8400000000,
                                        'selling_price' => 9590000000,
                                        'showroom_id' => $hcmShowroom?->id,
                                        'status' => 'AVAILABLE',
                                        'images' => [
                                            'uploads/vehicles/lexus-lx600-1.jpg',
                                            'uploads/vehicles/lexus-lx600-2.jpg',
                                            'uploads/vehicles/lexus-lx600-3.jpg',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'brand' => [
                    'name' => 'Land Rover',
                    'slug' => 'land-rover',
                    'logo' => 'uploads/vehicles/range-rover-sv-1.jpg',
                    'country' => 'Anh Quốc',
                    'description' => 'Đẳng cấp quý tộc hoàng gia Anh kết hợp khả năng off-road huyền thoại.',
                ],
                'models' => [
                    [
                        'name' => 'Range Rover',
                        'slug' => 'range-rover-flagship',
                        'description' => 'Chiếc SUV sang trọng đỉnh cao tinh tế bậc nhất trên thế giới.',
                        'variants' => [
                            [
                                'variant_name' => 'Range Rover SV LWB P530',
                                'model_year' => 2026,
                                'engine' => '4.4L Twin-Turbo V8',
                                'engine_capacity' => '4395 cc',
                                'horsepower' => 530,
                                'torque' => '750 Nm',
                                'transmission' => '8-Speed ZF Automatic',
                                'drivetrain' => 'AWD',
                                'fuel_type' => 'GASOLINE',
                                'seat_count' => 4,
                                'warranty_period' => '5 Năm',
                                'warranty_mileage' => '150.000 km',
                                'warranty_description' => 'Gói bảo dưỡng cao cấp Land Rover Care 5 năm.',
                                'base_price' => 23850000000,
                                'description' => 'Dòng SV cá nhân hóa đỉnh cao từ trung tâm Special Vehicle Operations (SVO) của Jaguar Land Rover.',
                                'vehicles' => [
                                    [
                                        'vin' => 'SALWS2V88PA901823',
                                        'stock_code' => 'RR-SV-LWB-01',
                                        'exterior_color' => 'Sunrise Copper Gloss',
                                        'interior_color' => 'Caraway / Perlino Semi-Aniline Leather',
                                        'manufacturing_year' => 2026,
                                        'mileage' => 60,
                                        'cost_price' => 21000000000,
                                        'selling_price' => 24200000000,
                                        'showroom_id' => $hnShowroom?->id,
                                        'status' => 'AVAILABLE',
                                        'images' => [
                                            'uploads/vehicles/range-rover-sv-1.jpg',
                                            'uploads/vehicles/range-rover-sv-2.jpg',
                                            'uploads/vehicles/range-rover-sv-3.jpg',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($catalog as $brandData) {
            $brand = Brand::firstOrCreate(
                ['slug' => $brandData['brand']['slug']],
                $brandData['brand']
            );

            foreach ($brandData['models'] as $modelData) {
                $model = CarModel::firstOrCreate(
                    ['slug' => $modelData['slug']],
                    [
                        'brand_id' => $brand->id,
                        'name' => $modelData['name'],
                        'description' => $modelData['description'],
                        'status' => 'ACTIVE',
                    ]
                );

                foreach ($modelData['variants'] as $variantData) {
                    $vehicles = $variantData['vehicles'] ?? [];
                    unset($variantData['vehicles']);

                    $variant = CarVariant::firstOrCreate(
                        [
                            'car_model_id' => $model->id,
                            'variant_name' => $variantData['variant_name'],
                        ],
                        $variantData
                    );

                    foreach ($vehicles as $vehData) {
                        $images = $vehData['images'] ?? [];
                        unset($vehData['images']);

                        $vehData['car_variant_id'] = $variant->id;
                        $vehicle = Vehicle::firstOrCreate(
                            ['vin' => $vehData['vin']],
                            $vehData
                        );

                        foreach ($images as $idx => $imgUrl) {
                            VehicleImage::firstOrCreate(
                                [
                                    'vehicle_id' => $vehicle->id,
                                    'image_path' => $imgUrl,
                                ],
                                [
                                    'is_primary' => $idx === 0,
                                    'display_order' => $idx,
                                ]
                            );
                        }
                    }
                }
            }
        }
    }
}
