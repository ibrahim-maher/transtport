<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            // علاقة مع السائق
            $table->foreignId('driver_id')
                ->constrained('drivers')
                ->onDelete('cascade');

            $table->string('make');  // Toyota, BMW ..
            $table->string('model'); // Corolla, X5 ..
            $table->integer('year')->nullable();
            $table->string('color')->nullable();

            $table->string('license_plate')->unique();
            $table->string('registration_number')->nullable();
            $table->string('vin_number')->nullable();

            // بيانات التأمين
            $table->string('insurance_policy_number')->nullable();
            $table->string('insurance_provider')->nullable();
            $table->date('insurance_expiry_date')->nullable();

            // بيانات التسجيل
            $table->date('registration_expiry_date')->nullable();

            // بيانات الفحص الفني
            $table->string('vehicle_type')->nullable(); // Sedan, SUV ..
            $table->integer('seat_capacity')->nullable();
            $table->string('fuel_type')->nullable();    // Petrol, Diesel, Electric ..
            $table->string('transmission')->nullable(); // Auto, Manual
            $table->json('features')->nullable();

            $table->date('inspection_date')->nullable();
            $table->date('inspection_expiry_date')->nullable();
            $table->string('inspection_certificate')->nullable();

            // صور
            $table->json('photos')->nullable();

            // حالة المركبة
            $table->enum('status', ['active', 'inactive', 'under_maintenance'])
                ->default('active');

            // بيانات العداد والصيانة
            $table->unsignedInteger('odometer_reading')->nullable();
            $table->date('last_maintenance_date')->nullable();
            $table->date('next_maintenance_due')->nullable();
            $table->json('maintenance_history')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
