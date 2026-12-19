<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicle_images', function (Blueprint $table) {
            $table->string('media_type', 20)->default('image')->after('thumbnail_path');
            $table->string('mime_type', 100)->nullable()->after('media_type');
            $table->string('original_name')->nullable()->after('mime_type');
            $table->unsignedBigInteger('file_size')->nullable()->after('original_name');
            $table->index(['vehicle_id', 'media_type']);
        });
    }

    public function down(): void
    {
        Schema::table('vehicle_images', function (Blueprint $table) {
            $table->dropIndex(['vehicle_id', 'media_type']);
            $table->dropColumn(['media_type', 'mime_type', 'original_name', 'file_size']);
        });
    }
};
