<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('driver_activities', function (Blueprint $table) {
            $table->id();

            // علاقة مع جدول drivers
            $table->foreignId('driver_id')
                  ->constrained('drivers')
                  ->onDelete('cascade');

            // نوع النشاط (login, logout, location_update, availability_toggle, etc.)
            $table->string('type');

            // وصف النشاط (اختياري)
            $table->text('description')->nullable();

            // بيانات إضافية (json)
            $table->json('metadata')->nullable();

            // بيانات الجهاز والمستخدم
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();

            // إحداثيات الموقع
            $table->decimal('location_latitude', 10, 8)->nullable();
            $table->decimal('location_longitude', 11, 8)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_activities');
    }
};
