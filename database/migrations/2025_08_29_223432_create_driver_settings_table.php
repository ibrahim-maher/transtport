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
        Schema::create('driver_settings', function (Blueprint $table) {
            $table->id();

            // علاقة مع جدول drivers
            $table->foreignId('driver_id')
                  ->constrained('drivers')
                  ->onDelete('cascade');

            // Notifications
            $table->boolean('notifications_email')->default(true);
            $table->boolean('notifications_push')->default(true);
            $table->boolean('notifications_sms')->default(false);

            // Ride behavior
            $table->boolean('auto_accept_rides')->default(false);
            $table->unsignedInteger('max_ride_distance')->nullable();
            $table->json('preferred_ride_types')->nullable();

            // Working hours (per day as JSON array: start/end)
            $table->json('working_hours_monday')->nullable();
            $table->json('working_hours_tuesday')->nullable();
            $table->json('working_hours_wednesday')->nullable();
            $table->json('working_hours_thursday')->nullable();
            $table->json('working_hours_friday')->nullable();
            $table->json('working_hours_saturday')->nullable();
            $table->json('working_hours_sunday')->nullable();

            // Breaks
            $table->boolean('break_time_enabled')->default(false);
            $table->time('break_time_start')->nullable();
            $table->time('break_time_end')->nullable();

            // Preferences
            $table->string('language', 10)->default('en');
            $table->string('currency', 10)->default('USD');
            $table->string('distance_unit', 5)->default('km'); // km or mi
            $table->string('navigation_app')->nullable();
            $table->json('music_preferences')->nullable();
            $table->integer('car_temperature')->nullable();

            // Privacy
            $table->boolean('privacy_share_location')->default(true);
            $table->boolean('privacy_show_rating')->default(true);

            // Emergency contacts
            $table->json('emergency_contacts')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_settings');
    }
};
