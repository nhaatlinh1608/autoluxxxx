<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'SUPER_ADMIN',
                'display_name' => 'Tổng Quản Trị Hệ Thống (Super Admin)',
                'description' => 'Toàn quyền cấu hình, quản trị người dùng, hệ thống và bảo mật',
            ],
            [
                'name' => 'SHOWROOM_MANAGER',
                'display_name' => 'Giám Đốc Chi Nhánh / Showroom',
                'description' => 'Quản lý xe, kho bãi, nhân viên, doanh số và phê duyệt đơn hàng tại showroom',
            ],
            [
                'name' => 'SALES_CONSULTANT',
                'display_name' => 'Chuyên Viên Tư Vấn & Kinh Doanh',
                'description' => 'Chăm sóc khách hàng, tư vấn xe, đăng ký lái thử, tạo báo giá và đơn đặt cọc',
            ],
            [
                'name' => 'SERVICE_STAFF',
                'display_name' => 'Nhân Viên Hỗ Trợ Kỹ Thuật & Bàn Giao',
                'description' => 'Kiểm tra kỹ thuật xe, xử lý quy trình bàn giao xe (PDI & Delivery)',
            ],
            [
                'name' => 'CUSTOMER',
                'display_name' => 'Khách Hàng',
                'description' => 'Người dùng tìm kiếm, so sánh xe, đặt lịch lái thử, đặt cọc và theo dõi đơn hàng',
            ],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(['name' => $roleData['name']], $roleData);
        }

        $permissions = [
            // User & Employee
            ['name' => 'users.view', 'display_name' => 'Xem danh sách người dùng', 'group' => 'Người Dùng'],
            ['name' => 'users.create', 'display_name' => 'Tạo người dùng mới', 'group' => 'Người Dùng'],
            ['name' => 'users.edit', 'display_name' => 'Chỉnh sửa người dùng', 'group' => 'Người Dùng'],
            ['name' => 'users.delete', 'display_name' => 'Xoá người dùng', 'group' => 'Người Dùng'],
            ['name' => 'users.password', 'display_name' => 'Đổi mật khẩu tài khoản nhân viên', 'group' => 'Người Dùng'],
            ['name' => 'customers.vip', 'display_name' => 'Cấp và thu hồi thành viên VIP', 'group' => 'Người Dùng'],
            // Vehicles & Inventory
            ['name' => 'vehicles.view', 'display_name' => 'Xem kho xe', 'group' => 'Kho Xe'],
            ['name' => 'vehicles.create', 'display_name' => 'Nhập xe mới vào kho', 'group' => 'Kho Xe'],
            ['name' => 'vehicles.edit', 'display_name' => 'Cập nhật thông tin xe', 'group' => 'Kho Xe'],
            ['name' => 'vehicles.delete', 'display_name' => 'Xoá xe khỏi hệ thống', 'group' => 'Kho Xe'],
            // Sales & Orders
            ['name' => 'orders.view', 'display_name' => 'Xem danh sách đơn hàng', 'group' => 'Kinh Doanh'],
            ['name' => 'orders.create', 'display_name' => 'Tạo đơn hàng & đặt cọc', 'group' => 'Kinh Doanh'],
            ['name' => 'orders.edit', 'display_name' => 'Chỉnh sửa đơn hàng', 'group' => 'Kinh Doanh'],
            ['name' => 'orders.approve', 'display_name' => 'Phê duyệt hợp đồng mua xe', 'group' => 'Kinh Doanh'],
            // CRM & Leads
            ['name' => 'crm.view', 'display_name' => 'Xem danh sách khách hàng tiềm năng', 'group' => 'CRM'],
            ['name' => 'crm.manage', 'display_name' => 'Chăm sóc và phân bổ khách hàng', 'group' => 'CRM'],
            // Test Drive
            ['name' => 'test_drives.manage', 'display_name' => 'Quản lý lịch lái thử', 'group' => 'Lái Thử'],
            // Operations
            ['name' => 'deliveries.manage', 'display_name' => 'Quản lý PDI và bàn giao xe', 'group' => 'Vận Hành'],
            ['name' => 'chat.manage', 'display_name' => 'Tư vấn khách hàng qua chat', 'group' => 'CRM'],
            ['name' => 'showrooms.manage', 'display_name' => 'Quản lý hệ thống showroom', 'group' => 'Vận Hành'],
            ['name' => 'settings.manage', 'display_name' => 'Cấu hình banner và hệ thống', 'group' => 'Hệ Thống'],
            // Reports & Dashboard
            ['name' => 'reports.view', 'display_name' => 'Xem báo cáo doanh thu & phân tích', 'group' => 'Báo Cáo'],
            // Audit Logs
            ['name' => 'audit_logs.view', 'display_name' => 'Xem nhật ký kiểm toán hệ thống', 'group' => 'Bảo Mật'],
        ];

        foreach ($permissions as $permData) {
            Permission::firstOrCreate(['name' => $permData['name']], $permData);
        }

        // Assign permissions to Admin & Manager
        $adminRole = Role::where('name', 'SUPER_ADMIN')->first();
        if ($adminRole) {
            $adminRole->permissions()->sync(Permission::all()->pluck('id'));
        }

        $managerRole = Role::where('name', 'SHOWROOM_MANAGER')->first();
        if ($managerRole) {
            $managerRole->permissions()->sync(Permission::all()->pluck('id'));
        }

        $salesRole = Role::where('name', 'SALES_CONSULTANT')->first();
        if ($salesRole) {
            $salesPerms = Permission::whereIn('name', [
                'vehicles.view',
                'orders.view',
                'orders.create',
                'orders.edit',
                'crm.view',
                'crm.manage',
                'test_drives.manage',
                'chat.manage',
            ])->pluck('id');
            $salesRole->permissions()->sync($salesPerms);
        }

        $serviceRole = Role::where('name', 'SERVICE_STAFF')->first();
        if ($serviceRole) {
            $servicePerms = Permission::whereIn('name', [
                'vehicles.view',
                'orders.view',
                'deliveries.manage',
            ])->pluck('id');
            $serviceRole->permissions()->sync($servicePerms);
        }
    }
}
