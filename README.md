# Website Quản Lý Showroom Ô Tô AutoLux

Đồ án Cơ sở 2 — Học kỳ 1, Năm học 2026 – 2027  
Trường Đại học Công nghệ Thông tin và Truyền thông Việt – Hàn (VKU) — Khoa Khoa học Máy tính

## Thông tin đồ án

- **Đề tài:** Xây dựng website quản lý showroom ô tô AutoLux
- **Ngành:** Công nghệ thông tin (Cử nhân)
- **Lớp:** 25IT3
- **Giảng viên hướng dẫn:** ThS. Ngô Lê Quân
- **Sinh viên thực hiện:**
  1. Phạm Nguyễn Nhật Linh — MSSV: `25ITB090`
  2. Ngô Vũ Trọng Nguyên — MSSV: `25ITB109`

## Công nghệ sử dụng

- **Backend:** PHP 8.2+, Laravel 12 (mô hình MVC, phân quyền RBAC 5 vai trò)
- **Cơ sở dữ liệu:** MySQL 8.0 (`database/autolux.sql` — 31 bảng nghiệp vụ / 39 bảng tổng, 54 khóa ngoại)
- **Frontend:** Blade Template, Tailwind CSS (prebuilt tại `public/build/`), jQuery 3.7.1 + AJAX, ApexCharts, SwiperJS

## Các chức năng chính

- **Phân hệ Khách hàng:**
  - Tra cứu danh mục xe đa tiêu chí, tìm kiếm nhanh AJAX trên thanh điều hướng, lọc tab jQuery trên trang chủ.
  - Xem chi tiết thông số kỹ thuật, thư viện ảnh/video, ước tính trả góp, so sánh tối đa 4 xe và lưu xe yêu thích bằng AJAX.
  - Đăng ký / đăng nhập tài khoản, quản lý hồ sơ cá nhân, đổi ảnh đại diện và đổi mật khẩu.
  - Đặt lịch lái thử tại chi nhánh showroom, đặt cọc giữ xe theo số VIN, lập đơn hàng mua xe, áp dụng mã ưu đãi, thanh toán QR/tiền mặt và in hóa đơn VAT.
  - Hộp thoại hỗ trợ trực tuyến (phản hồi tự động theo từ khóa và chuyển tiếp nhân viên tư vấn).
- **Phân hệ Quản trị & Nhân viên (`/quan-tri`):**
  - Phân quyền RBAC chặt chẽ ở cả giao diện và middleware backend theo 5 vai trò (`SUPER_ADMIN`, `SHOWROOM_MANAGER`, `SALES_CONSULTANT`, `SERVICE_STAFF`, `CUSTOMER`).
  - Tổng quan KPI & biểu đồ doanh thu theo tháng, quản lý kho xe & ảnh/video, quản lý đơn hàng, thanh toán, bàn giao PDI, showroom, khách hàng tiềm năng (CRM), lịch lái thử, chat trực tuyến, tài khoản người dùng, báo cáo doanh thu và nhật ký hệ thống (Audit Logs).

## Hướng dẫn cài đặt và chạy dự án

### Yêu cầu môi trường
- PHP >= 8.2 (bật các extension: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `curl`, `tokenizer`)
- Composer 2.x
- MySQL 8.0+ (hoặc MariaDB 10.6+ qua XAMPP / Laragon / MySQL Server)

### Các bước cài đặt

1. **Tải mã nguồn:**
   ```bash
   git clone https://github.com/nhaatlinh1608/autoluxxxx.git
   cd autoluxxxx
   ```

2. **Cài đặt thư viện PHP:**
   ```bash
   composer install
   ```

3. **Tạo file cấu hình môi trường `.env`:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Mở file `.env` và cập nhật thông tin kết nối MySQL trên máy của bạn (`DB_DATABASE=autolux`, `DB_USERNAME=root`, `DB_PASSWORD=...`).

4. **Khởi tạo cơ sở dữ liệu MySQL:**
   Tạo database tên `autolux` (`utf8mb4_unicode_ci`) và import file `database/autolux.sql` qua phpMyAdmin / MySQL Workbench hoặc dòng lệnh:
   ```bash
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS autolux CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p autolux < database/autolux.sql
   ```
   *(Hoặc chạy `php artisan migrate:fresh --seed` để tạo bảng và dữ liệu mẫu từ Laravel Seeder.)*

5. **Khởi chạy máy chủ nội bộ:**
   ```bash
   php artisan optimize:clear
   php artisan serve --host=127.0.0.1 --port=8081
   ```
   Truy cập:
   - Giao diện khách hàng: `http://127.0.0.1:8081/`
   - Cổng đăng nhập quản trị & nhân viên: `http://127.0.0.1:8081/quan-tri`

## Tài khoản dùng thử (Phân quyền RBAC)

| Vai trò | Mã quyền | Đường dẫn | Tài khoản | Mật khẩu |
|---|---|---|---|---|
| Quản trị viên | `SUPER_ADMIN` | `/quan-tri` | `admin` | `admin` |
| Quản lý Showroom | `SHOWROOM_MANAGER` | `/quan-tri` | `giamdocvip` | `123123` |
| Nhân viên bán hàng | `SALES_CONSULTANT` | `/quan-tri` | `nhanvien01` | `nhanvien123` |
| Nhân viên kỹ thuật | `SERVICE_STAFF` | `/quan-tri` | `service` | `Service@123456` |
| Khách hàng | `CUSTOMER` | `/login` | `customer` | `Customer@123456` |

Xem hướng dẫn chi tiết hơn trong tệp `HUONG_DAN_CAI_DAT_SU_DUNG.txt`.
