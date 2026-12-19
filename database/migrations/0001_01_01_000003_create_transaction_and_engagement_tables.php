<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ========================
        // PERMISSIONS & RBAC
        // ========================
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('display_name', 150);
            $table->string('group', 50)->default('general');
            $table->timestamps();
        });

        Schema::create('permission_role', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permission_id')->constrained()->onDelete('cascade');
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->unique(['permission_id', 'role_id']);
        });

        // ========================
        // FAVORITES & COMPARISONS
        // ========================
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->unique(['user_id', 'vehicle_id']);
        });

        Schema::create('car_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('session_id', 100)->nullable();
            $table->json('variant_ids');
            $table->timestamps();
        });

        // ========================
        // CRM / LEADS & ACTIVITIES
        // ========================
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('lead_code', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('full_name', 150);
            $table->string('phone', 20);
            $table->string('email', 150)->nullable();
            $table->string('source', 50)->default('WEBSITE'); // WEBSITE, SHOWROOM, FACEBOOK, HOTLINE, REFERRAL
            $table->string('status', 30)->default('NEW'); // NEW, CONTACTED, QUALIFIED, PROPOSAL, NEGOTIATION, WON, LOST
            $table->string('priority', 20)->default('MEDIUM'); // LOW, MEDIUM, HIGH, URGENT
            $table->decimal('estimated_budget', 18, 2)->nullable();
            $table->foreignId('preferred_variant_id')->nullable()->constrained('car_variants')->onDelete('set null');
            $table->foreignId('showroom_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('assigned_employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('lead_code');
            $table->index('status');
            $table->index('priority');
            $table->index('phone');
        });

        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->string('activity_type', 50); // CALL, MEETING, TEST_DRIVE, EMAIL, QUOTE, NOTE
            $table->string('summary', 255);
            $table->text('details')->nullable();
            $table->dateTime('interaction_date');
            $table->dateTime('next_follow_up')->nullable();
            $table->timestamps();
        });

        // ========================
        // CONSULTATION REQUESTS
        // ========================
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->string('consultation_code', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('vehicle_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('showroom_id')->nullable()->constrained()->onDelete('set null');
            $table->string('full_name', 150);
            $table->string('phone', 20);
            $table->string('email', 150)->nullable();
            $table->string('preferred_contact', 30)->default('PHONE'); // PHONE, ZALO, EMAIL
            $table->string('status', 30)->default('PENDING'); // PENDING, CONTACTED, COMPLETED, CANCELLED
            $table->text('customer_notes')->nullable();
            $table->foreignId('assigned_employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->text('staff_notes')->nullable();
            $table->timestamps();

            $table->index('consultation_code');
            $table->index('status');
        });

        // ========================
        // TEST DRIVE BOOKINGS
        // ========================
        Schema::create('test_drive_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 30)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('showroom_id')->constrained()->onDelete('cascade');
            $table->string('customer_name', 150);
            $table->string('phone', 20);
            $table->string('email', 150)->nullable();
            $table->string('driver_license_number', 50)->nullable();
            $table->date('preferred_date');
            $table->string('time_slot', 30); // 08:30-09:30, etc.
            $table->string('status', 30)->default('PENDING'); // PENDING, CONFIRMED, COMPLETED, CANCELLED, NO_SHOW
            $table->foreignId('assigned_employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamps();

            $table->index('booking_code');
            $table->index('preferred_date');
            $table->index('status');
        });

        // ========================
        // PROMOTIONS
        // ========================
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('code', 50)->unique();
            $table->string('slug', 220)->unique();
            $table->text('description')->nullable();
            $table->string('discount_type', 30)->default('FIXED'); // FIXED, PERCENTAGE
            $table->decimal('discount_value', 18, 2);
            $table->decimal('min_order_amount', 18, 2)->default(0);
            $table->decimal('max_discount_amount', 18, 2)->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->integer('usage_limit')->default(100);
            $table->integer('usage_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('banner_image')->nullable();
            $table->timestamps();

            $table->index('code');
            $table->index('is_active');
        });

        // ========================
        // RESERVATIONS / DEPOSITS
        // ========================
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reservation_code', 30)->unique();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('showroom_id')->constrained()->onDelete('cascade');
            $table->decimal('deposit_amount', 18, 2)->default(20000000); // 20 million VND default
            $table->string('status', 30)->default('PENDING_PAYMENT'); // PENDING_PAYMENT, PAID, EXPIRED, CANCELLED, CONVERTED_TO_ORDER
            $table->string('payment_method', 50)->default('BANK_TRANSFER');
            $table->string('payment_status', 30)->default('UNPAID');
            $table->dateTime('expires_at');
            $table->foreignId('consultant_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('reservation_code');
            $table->index('status');
        });

        // ========================
        // SALES ORDERS
        // ========================
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->foreignId('showroom_id')->constrained()->onDelete('cascade');
            $table->foreignId('consultant_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->foreignId('reservation_id')->nullable()->constrained('reservations')->onDelete('set null');
            $table->foreignId('promotion_id')->nullable()->constrained('promotions')->onDelete('set null');
            $table->decimal('vehicle_price', 18, 2);
            $table->decimal('discount_amount', 18, 2)->default(0);
            $table->decimal('registration_fee', 18, 2)->default(0); // Phi trước bạ
            $table->decimal('insurance_fee', 18, 2)->default(0); // Bảo hiểm
            $table->decimal('service_fee', 18, 2)->default(0);
            $table->decimal('vat_amount', 18, 2)->default(0);
            $table->decimal('total_amount', 18, 2);
            $table->decimal('paid_amount', 18, 2)->default(0);
            $table->string('status', 30)->default('PENDING'); // PENDING, CONFIRMED, PROCESSING, COMPLETED, CANCELLED
            $table->string('payment_status', 30)->default('UNPAID'); // UNPAID, PARTIAL, FULLY_PAID, REFUNDED
            $table->string('delivery_status', 30)->default('PENDING'); // PENDING, SCHEDULED, DELIVERED, CANCELLED
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('order_code');
            $table->index('status');
            $table->index('payment_status');
        });

        // ========================
        // PAYMENTS
        // ========================
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_code', 30)->unique();
            $table->foreignId('order_id')->nullable()->constrained('orders')->onDelete('set null');
            $table->foreignId('reservation_id')->nullable()->constrained('reservations')->onDelete('set null');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 18, 2);
            $table->string('payment_method', 50)->default('VNPAY'); // VNPAY, MOMO, BANK_TRANSFER, CASH, CREDIT_CARD
            $table->string('transaction_reference', 100)->nullable();
            $table->string('status', 30)->default('PENDING'); // PENDING, SUCCESS, FAILED, REFUNDED
            $table->text('notes')->nullable();
            $table->json('gateway_response')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();

            $table->index('payment_code');
            $table->index('status');
        });

        // ========================
        // INVOICES
        // ========================
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->decimal('subtotal', 18, 2);
            $table->decimal('tax_rate', 5, 2)->default(10.00); // 10% VAT
            $table->decimal('tax_amount', 18, 2);
            $table->decimal('total_amount', 18, 2);
            $table->date('issue_date');
            $table->date('due_date')->nullable();
            $table->string('status', 30)->default('ISSUED'); // ISSUED, PAID, CANCELLED
            $table->string('pdf_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('invoice_number');
        });

        // ========================
        // VEHICLE DELIVERIES
        // ========================
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('delivery_code', 30)->unique();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->dateTime('delivery_date');
            $table->string('delivery_location', 255);
            $table->string('recipient_name', 150);
            $table->string('recipient_phone', 20);
            $table->string('license_plate', 20)->nullable();
            $table->integer('odometer_reading')->default(0);
            $table->string('status', 30)->default('SCHEDULED'); // SCHEDULED, DELIVERING, COMPLETED, CANCELLED
            $table->json('handover_checklist')->nullable(); // check equipment, keys, docs
            $table->string('customer_signature')->nullable();
            $table->foreignId('delivered_by')->nullable()->constrained('employees')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('delivery_code');
            $table->index('status');
        });

        // ========================
        // NEWS / ARTICLES
        // ========================
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('slug', 280)->unique();
            $table->string('category', 50)->default('NEWS'); // NEWS, REVIEW, GUIDE, PROMOTION
            $table->string('thumbnail')->nullable();
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->foreignId('author_id')->nullable()->constrained('users')->onDelete('set null');
            $table->boolean('is_published')->default(true);
            $table->dateTime('published_at')->nullable();
            $table->integer('view_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index('category');
            $table->index('is_published');
        });

        // ========================
        // NOTIFICATIONS
        // ========================
        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title', 200);
            $table->text('message');
            $table->string('type', 50)->default('INFO'); // INFO, SUCCESS, WARNING, ORDER, TEST_DRIVE, CHAT
            $table->json('data')->nullable();
            $table->boolean('is_read')->default(false);
            $table->dateTime('read_at')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('is_read');
        });

        // ========================
        // LIVE CHAT & AI SESSIONS
        // ========================
        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_token', 64)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('customer_name', 150)->nullable();
            $table->string('customer_phone', 20)->nullable();
            $table->string('customer_email', 150)->nullable();
            $table->foreignId('assigned_employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->string('status', 30)->default('AI_ACTIVE'); // AI_ACTIVE, WAITING_STAFF, STAFF_ACTIVE, CLOSED
            $table->string('topic', 100)->nullable();
            $table->dateTime('last_message_at')->nullable();
            $table->timestamps();

            $table->index('session_token');
            $table->index('status');
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_session_id')->constrained()->onDelete('cascade');
            $table->string('sender_type', 20); // CUSTOMER, AI, STAFF
            $table->foreignId('sender_id')->nullable()->constrained('users')->onDelete('set null');
            $table->text('message');
            $table->json('attachments')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();

            $table->index('chat_session_id');
            $table->index('created_at');
        });

        // ========================
        // AUDIT LOGS
        // ========================
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('action', 50); // CREATE, UPDATE, DELETE, LOGIN, EXPORT, PAYMENT
            $table->string('module', 50); // USERS, VEHICLES, ORDERS, PAYMENTS, LEADS
            $table->unsignedBigInteger('record_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index('action');
            $table->index('module');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_sessions');
        Schema::dropIfExists('app_notifications');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('deliveries');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('promotions');
        Schema::dropIfExists('test_drive_bookings');
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('lead_activities');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('car_comparisons');
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
    }
};
