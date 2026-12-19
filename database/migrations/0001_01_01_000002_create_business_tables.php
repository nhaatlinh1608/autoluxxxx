<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ========================
        // SHOWROOMS
        // ========================
        Schema::create('showrooms', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 20)->unique();
            $table->string('address');
            $table->string('city', 100);
            $table->string('phone', 20);
            $table->string('email', 150)->nullable();
            $table->time('opening_time')->default('08:00');
            $table->time('closing_time')->default('18:00');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('status', 20)->default('ACTIVE');
            $table->timestamps();
        });

        // ========================
        // CUSTOMERS
        // ========================
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('customer_code', 20)->unique();
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 10)->nullable();
            $table->string('identity_number', 20)->nullable();
            $table->string('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('customer_code');
        });

        // ========================
        // EMPLOYEES
        // ========================
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('showroom_id')->nullable()->constrained()->onDelete('set null');
            $table->string('employee_code', 20)->unique();
            $table->string('department', 100)->nullable();
            $table->string('position', 100)->nullable();
            $table->date('hire_date')->nullable();
            $table->string('support_status', 20)->default('OFFLINE'); // ONLINE, BUSY, OFFLINE
            $table->string('status', 20)->default('ACTIVE');
            $table->timestamps();

            $table->index('employee_code');
        });

        // ========================
        // BRANDS
        // ========================
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->string('logo')->nullable();
            $table->string('country', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('status', 20)->default('ACTIVE');
            $table->softDeletes();
            $table->timestamps();

            $table->index('slug');
        });

        // ========================
        // CAR MODELS
        // ========================
        Schema::create('car_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->string('name', 150);
            $table->string('slug', 170)->unique();
            $table->text('description')->nullable();
            $table->string('status', 20)->default('ACTIVE');
            $table->softDeletes();
            $table->timestamps();

            $table->index('slug');
        });

        // ========================
        // CAR VARIANTS
        // ========================
        Schema::create('car_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_model_id')->constrained()->onDelete('cascade');
            $table->string('variant_name', 150);
            $table->integer('model_year');
            $table->string('engine', 100)->nullable();
            $table->string('engine_capacity', 20)->nullable();
            $table->integer('horsepower')->nullable();
            $table->string('torque', 50)->nullable();
            $table->string('transmission', 30)->default('AUTOMATIC');
            $table->string('drivetrain', 30)->nullable(); // FWD, RWD, AWD, 4WD
            $table->string('fuel_type', 30)->default('GASOLINE');
            $table->integer('seat_count')->default(5);
            $table->string('warranty_period', 50)->nullable();
            $table->string('warranty_mileage', 50)->nullable();
            $table->text('warranty_description')->nullable();
            $table->decimal('base_price', 18, 2)->default(0);
            $table->text('description')->nullable();
            $table->string('status', 20)->default('ACTIVE');
            $table->timestamps();
        });

        // ========================
        // VEHICLES (Physical Inventory)
        // ========================
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_variant_id')->constrained()->onDelete('cascade');
            $table->foreignId('showroom_id')->nullable()->constrained()->onDelete('set null');
            $table->string('vin', 17)->unique();
            $table->string('stock_code', 30)->unique();
            $table->string('exterior_color', 50)->nullable();
            $table->string('interior_color', 50)->nullable();
            $table->integer('manufacturing_year')->nullable();
            $table->date('import_date')->nullable();
            $table->integer('mileage')->default(0);
            $table->decimal('cost_price', 18, 2)->default(0);
            $table->decimal('selling_price', 18, 2)->default(0);
            $table->string('location', 100)->nullable();
            $table->string('status', 20)->default('AVAILABLE');
            $table->softDeletes();
            $table->timestamps();

            $table->index('vin');
            $table->index('stock_code');
            $table->index('status');
            $table->index('selling_price');
        });

        // ========================
        // VEHICLE IMAGES
        // ========================
        Schema::create('vehicle_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->string('image_path');
            $table->string('thumbnail_path')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_images');
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('car_variants');
        Schema::dropIfExists('car_models');
        Schema::dropIfExists('brands');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('showrooms');
    }
};
