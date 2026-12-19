<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Showroom;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder khởi tạo dữ liệu mẫu cho 3 chi nhánh Showroom Flagship và 5 tài khoản phân quyền RBAC:
 * - Super Admin (username: admin / password: admin)
 * - Showroom Manager (username: giamdocvip / password: 123123)
 * - Sales Consultant (username: nhanvien01 / password: nhanvien123)
 * - Service Staff (username: service / password: Service@123456)
 * - VIP Customer (username: customer / password: Customer@123456)
 */
class UserAndStaffSeeder extends Seeder
{
    /**
     * Thực thi nạp dữ liệu Showroom và tài khoản nhân sự/khách hàng vào cơ sở dữ liệu.
     */
    public function run(): void
    {
        // 1. Khởi tạo 3 chi nhánh Showroom Flagship tại TP.HCM, Hà Nội và Đà Nẵng
        $showrooms = [
            [
                'name' => 'AutoLux Central Landmark Flagship',
                'code' => 'SR-HCM-01',
                'address' => 'Tầng trệt & 1, Vincom Center Landmark 81, 720A Điện Biên Phủ, Phường 22, Bình Thạnh',
                'city' => 'TP. Hồ Chí Minh',
                'phone' => '028 3822 8899',
                'email' => 'hcm.flagship@autolux.vn',
                'opening_time' => '08:00',
                'closing_time' => '20:00',
                'latitude' => 10.795123,
                'longitude' => 106.721890,
                'status' => 'ACTIVE',
            ],
            [
                'name' => 'AutoLux West Lake Prestige',
                'code' => 'SR-HN-01',
                'address' => 'Số 128 Đường Lạc Long Quân, Phường Bưởi, Quận Tây Hồ',
                'city' => 'Hà Nội',
                'phone' => '024 3755 6677',
                'email' => 'hn.westlake@autolux.vn',
                'opening_time' => '08:00',
                'closing_time' => '19:30',
                'latitude' => 21.053421,
                'longitude' => 105.812345,
                'status' => 'ACTIVE',
            ],
            [
                'name' => 'AutoLux Han River Riverside',
                'code' => 'SR-DN-01',
                'address' => 'Số 88 Đường Bạch Đằng, Phường Hải Châu 1, Quận Hải Châu',
                'city' => 'Đà Nẵng',
                'phone' => '0236 388 9900',
                'email' => 'dn.riverside@autolux.vn',
                'opening_time' => '08:00',
                'closing_time' => '19:00',
                'latitude' => 16.068234,
                'longitude' => 108.223456,
                'status' => 'ACTIVE',
            ],
        ];

        $showroomModels = [];
        foreach ($showrooms as $sr) {
            $showroomModels[] = Showroom::firstOrCreate(['code' => $sr['code']], $sr);
        }

        // Nạp danh sách các vai trò RBAC từ bảng roles
        $adminRole = Role::where('name', 'SUPER_ADMIN')->first();
        $managerRole = Role::where('name', 'SHOWROOM_MANAGER')->first();
        $salesRole = Role::where('name', 'SALES_CONSULTANT')->first();
        $serviceRole = Role::where('name', 'SERVICE_STAFF')->first();
        $customerRole = Role::where('name', 'CUSTOMER')->first();

        // 2. Tài khoản Quản trị viên tối cao (Super Admin: user = admin / pass = admin)
        $admin = User::firstOrCreate(
            ['email' => 'admin@autolux.vn'],
            [
                'full_name' => 'Nguyễn Minh Quân (Super Admin)',
                'username' => 'admin',
                'phone' => '0909000001',
                'password' => Hash::make('admin'),
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80',
                'is_active' => true,
                'city' => 'TP. Hồ Chí Minh',
            ]
        );
        $admin->update([
            'username' => 'admin',
            'password' => Hash::make('admin'),
        ]);
        $admin->roles()->sync([$adminRole->id]);

        // 3. Tài khoản Giám đốc Showroom (Showroom Manager)
        $manager = User::firstOrCreate(
            ['email' => 'manager@autolux.vn'],
            [
                'full_name' => 'Trần Hoàng Bảo (Showroom Director)',
                'username' => 'giamdocvip',
                'phone' => '0909000002',
                'password' => Hash::make('123123'),
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80',
                'is_active' => true,
                'city' => 'TP. Hồ Chí Minh',
            ]
        );
        $manager->update([
            'username' => 'giamdocvip',
            'password' => Hash::make('123123'),
        ]);
        $manager->roles()->sync([$managerRole->id]);
        Employee::firstOrCreate(
            ['user_id' => $manager->id],
            [
                'showroom_id' => $showroomModels[0]->id,
                'employee_code' => 'EMP-MGR-001',
                'department' => 'Ban Giám Đốc Chi Nhánh',
                'position' => 'Tổng Quản Lý Showroom',
                'hire_date' => '2022-01-15',
                'support_status' => 'ONLINE',
                'status' => 'ACTIVE',
            ]
        );

        // 4. Tài khoản Chuyên viên tư vấn bán hàng (Sales Consultant)
        $sales = User::firstOrCreate(
            ['email' => 'sales@autolux.vn'],
            [
                'full_name' => 'Lê Thanh Thảo (Senior Sales Consultant)',
                'username' => 'nhanvien01',
                'phone' => '0909000003',
                'password' => Hash::make('nhanvien123'),
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80',
                'is_active' => true,
                'city' => 'TP. Hồ Chí Minh',
            ]
        );
        $sales->update([
            'username' => 'nhanvien01',
            'password' => Hash::make('nhanvien123'),
        ]);
        $sales->roles()->sync([$salesRole->id]);
        Employee::firstOrCreate(
            ['user_id' => $sales->id],
            [
                'showroom_id' => $showroomModels[0]->id,
                'employee_code' => 'EMP-SALES-001',
                'department' => 'Khối Kinh Doanh Xe Sang',
                'position' => 'Chuyên Viên Tư Vấn Cao Cấp',
                'hire_date' => '2023-03-01',
                'support_status' => 'ONLINE',
                'status' => 'ACTIVE',
            ]
        );

        // 5. Tài khoản Kỹ thuật viên PDI & Bàn giao xe (Service Staff)
        $service = User::firstOrCreate(
            ['email' => 'service@autolux.vn'],
            [
                'full_name' => 'Phạm Tuấn Kiệt (PDI & Delivery Lead)',
                'username' => 'service',
                'phone' => '0909000004',
                'password' => Hash::make('Service@123456'),
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80',
                'is_active' => true,
                'city' => 'TP. Hồ Chí Minh',
            ]
        );
        $service->roles()->sync([$serviceRole->id]);
        Employee::firstOrCreate(
            ['user_id' => $service->id],
            [
                'showroom_id' => $showroomModels[0]->id,
                'employee_code' => 'EMP-TECH-001',
                'department' => 'Dịch Vụ & Bàn Giao Xe',
                'position' => 'Kỹ Thuật Viên Trưởng PDI',
                'hire_date' => '2023-05-10',
                'support_status' => 'ONLINE',
                'status' => 'ACTIVE',
            ]
        );

        // 6. Tài khoản Khách hàng VIP mẫu (Customer)
        $customer = User::firstOrCreate(
            ['email' => 'customer@autolux.vn'],
            [
                'full_name' => 'Đỗ Gia Huy (VIP Diamond)',
                'username' => 'customer',
                'phone' => '0988776655',
                'password' => Hash::make('Customer@123456'),
                'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=300&q=80',
                'is_active' => true,
                'city' => 'TP. Hồ Chí Minh',
                'address' => 'Khu biệt thự Chateau, Phú Mỹ Hưng, Quận 7',
            ]
        );
        $customer->roles()->sync([$customerRole->id]);
        $customerProfile = Customer::firstOrCreate(
            ['user_id' => $customer->id],
            [
                'customer_code' => 'CUST-VIP-001',
                'date_of_birth' => '1988-06-20',
                'gender' => 'Nam',
                'identity_number' => '079088001234',
                'address' => 'Khu biệt thự Chateau, Phú Mỹ Hưng, Quận 7',
                'city' => 'TP. Hồ Chí Minh',
                'notes' => 'Khách hàng VIP Diamond, đam mê dòng thể thao Porsche và SUV Maybach.',
            ]
        );

        // Kích hoạt hạng thành viên VIP cho tài khoản khách hàng mẫu
        if (!$customerProfile->is_vip) {
            $customerProfile->update([
                'is_vip' => true,
                'vip_since' => now(),
            ]);
        }
    }
}
