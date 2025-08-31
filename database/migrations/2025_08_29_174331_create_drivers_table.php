<?php
// ===========================================
// database/migrations/create_drivers_table.php
// ===========================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('firebase_uid')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('bio')->nullable();
            $table->string('location')->nullable();
            $table->string('photo_url')->nullable();
            
            // License Information
            $table->string('license_number')->nullable();
            $table->date('license_expiry_date')->nullable();
            
            // Vehicle Information
            $table->enum('vehicle_type', ['sedan', 'suv', 'hatchback', 'truck', 'van', 'motorcycle'])->nullable();
            $table->string('vehicle_make')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->integer('vehicle_year')->nullable();
            $table->string('vehicle_color')->nullable();
            $table->string('vehicle_plate_number')->nullable();
            $table->string('vehicle_registration')->nullable();
            
            // Insurance Information
            $table->string('insurance_policy_number')->nullable();
            $table->date('insurance_expiry_date')->nullable();
            
            // Background Check
            $table->enum('background_check_status', ['pending', 'passed', 'failed', 'expired'])->default('pending');
            $table->date('background_check_date')->nullable();
            
            // Verification
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamp('verification_date')->nullable();
            
            // Performance Metrics
            $table->decimal('rating', 2, 1)->default(0.0);
            $table->integer('total_rides')->default(0);
            $table->decimal('total_earnings', 10, 2)->default(0.00);
            
            // Status
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('inactive');
            $table->enum('availability_status', ['available', 'busy', 'offline'])->default('offline');
            
            // Location Tracking
            $table->decimal('current_latitude', 10, 8)->nullable();
            $table->decimal('current_longitude', 11, 8)->nullable();
            $table->timestamp('last_location_update')->nullable();
            
            // Admin Actions
            $table->date('join_date')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // Financial Information
            $table->string('bank_account_number')->nullable();
            $table->string('bank_routing_number')->nullable();
            $table->string('bank_account_holder_name')->nullable();
            $table->string('tax_id')->nullable();
            
            // Emergency Contact
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            
            // Preferences
            $table->json('preferred_areas')->nullable();
            $table->json('working_hours')->nullable();
            $table->json('documents_uploaded')->nullable();
            $table->json('documents_verified')->nullable();
            
            $table->timestamp('last_active_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['firebase_uid']);
            $table->index(['email']);
            $table->index(['status', 'verification_status']);
            $table->index(['availability_status']);
            $table->index(['current_latitude', 'current_longitude']);
            $table->index(['license_expiry_date']);
            $table->index(['insurance_expiry_date']);
            
            // Foreign Keys
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->foreign('rejected_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};

// ===========================================
// database/migrations/create_driver_activities_table.php
// ===========================================

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id');
            $table->string('type'); // login, logout, profile_updated, location_updated, etc.
            $table->text('description');
            $table->json('metadata')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->decimal('location_latitude', 10, 8)->nullable();
            $table->decimal('location_longitude', 11, 8)->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['driver_id', 'created_at']);
            $table->index(['type']);
            
            // Foreign Key
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_activities');
    }
};

// ===========================================
// database/migrations/create_driver_settings_table.php
// ===========================================

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id')->unique();
            
            // Notification Settings
            $table->boolean('notifications_email')->default(true);
            $table->boolean('notifications_push')->default(true);
            $table->boolean('notifications_sms')->default(false);
            
            // Ride Settings
            $table->boolean('auto_accept_rides')->default(false);
            $table->integer('max_ride_distance')->default(50); // in km
            $table->json('preferred_ride_types')->nullable();
            
            // Working Hours
            $table->json('working_hours_monday')->nullable();
            $table->json('working_hours_tuesday')->nullable();
            $table->json('working_hours_wednesday')->nullable();
            $table->json('working_hours_thursday')->nullable();
            $table->json('working_hours_friday')->nullable();
            $table->json('working_hours_saturday')->nullable();
            $table->json('working_hours_sunday')->nullable();
            
            // Break Time
            $table->boolean('break_time_enabled')->default(false);
            $table->time('break_time_start')->nullable();
            $table->time('break_time_end')->nullable();
            
            // App Preferences
            $table->string('language', 10)->default('en');
            $table->string('currency', 3)->default('USD');
            $table->enum('distance_unit', ['km', 'miles'])->default('km');
            $table->enum('navigation_app', ['google_maps', 'apple_maps', 'waze'])->default('google_maps');
            $table->json('music_preferences')->nullable();
            $table->integer('car_temperature')->nullable();
            
            // Privacy Settings
            $table->boolean('privacy_share_location')->default(true);
            $table->boolean('privacy_show_rating')->default(true);
            
            // Emergency Contacts
            $table->json('emergency_contacts')->nullable();
            
            $table->timestamps();
            
            // Foreign Key
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_settings');
    }
};

// ===========================================
// database/migrations/create_driver_documents_table.php
// ===========================================

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id');
            $table->enum('type', [
                'license', 'insurance', 'registration', 'background_check',
                'profile_photo', 'vehicle_photo', 'inspection_certificate'
            ]);
            $table->string('file_path');
            $table->string('file_url')->nullable();
            $table->string('original_filename');
            $table->unsignedBigInteger('file_size');
            $table->string('mime_type');
            
            // Verification
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamp('verified_at')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->text('rejection_reason')->nullable();
            
            // Document Details
            $table->date('expiry_date')->nullable();
            $table->string('document_number')->nullable();
            $table->string('issuing_authority')->nullable();
            $table->json('metadata')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['driver_id', 'type']);
            $table->index(['verification_status']);
            $table->index(['expiry_date']);
            
            // Foreign Keys
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_documents');
    }
};

// ===========================================
// database/migrations/create_vehicles_table.php
// ===========================================

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id')->unique();
            
            // Basic Vehicle Info
            $table->string('make');
            $table->string('model');
            $table->integer('year');
            $table->string('color');
            $table->string('license_plate')->unique();
            $table->string('registration_number')->nullable();
            $table->string('vin_number')->nullable();
            
            // Insurance
            $table->string('insurance_policy_number')->nullable();
            $table->string('insurance_provider')->nullable();
            $table->date('insurance_expiry_date')->nullable();
            
            // Registration
            $table->date('registration_expiry_date')->nullable();
            
            // Vehicle Details
            $table->enum('vehicle_type', ['sedan', 'suv', 'hatchback', 'truck', 'van', 'motorcycle']);
            $table->integer('seat_capacity')->default(4);
            $table->enum('fuel_type', ['gasoline', 'diesel', 'hybrid', 'electric'])->default('gasoline');
            $table->enum('transmission', ['manual', 'automatic', 'cvt'])->default('automatic');
            $table->json('features')->nullable(); // AC, GPS, USB, etc.
            
            // Inspection
            $table->date('inspection_date')->nullable();
            $table->date('inspection_expiry_date')->nullable();
            $table->string('inspection_certificate')->nullable();
            
            // Photos
            $table->json('photos')->nullable();
            
            // Status
            $table->enum('status', ['active', 'inactive', 'pending_verification', 'maintenance'])->default('pending_verification');
            
            // Maintenance
            $table->integer('odometer_reading')->nullable();
            $table->date('last_maintenance_date')->nullable();
            $table->date('next_maintenance_due')->nullable();
            $table->json('maintenance_history')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['driver_id']);
            $table->index(['license_plate']);
            $table->index(['status']);
            $table->index(['insurance_expiry_date']);
            $table->index(['registration_expiry_date']);
            $table->index(['inspection_expiry_date']);
            
            // Foreign Key
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};

// ===========================================
// database/migrations/create_driver_earnings_table.php
// ===========================================

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_earnings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id');
            $table->unsignedBigInteger('ride_id')->nullable();
            
            // Earning Details
            $table->enum('earning_type', ['ride', 'bonus', 'tip', 'incentive', 'referral', 'adjustment']);
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('USD');
            
            // Commission
            $table->decimal('commission_rate', 5, 2)->default(0.00);
            $table->decimal('commission_amount', 10, 2)->default(0.00);
            $table->decimal('net_amount', 10, 2);
            
            // Additional Amounts
            $table->decimal('bonus_amount', 10, 2)->default(0.00);
            $table->decimal('tip_amount', 10, 2)->default(0.00);
            $table->decimal('tax_amount', 10, 2)->default(0.00);
            
            $table->text('description')->nullable();
            
            // Payment
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'cancelled'])->default('pending');
            $table->timestamp('payment_date')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('transaction_id')->nullable();
            
            $table->timestamp('earning_date');
            $table->json('metadata')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['driver_id', 'earning_date']);
            $table->index(['ride_id']);
            $table->index(['payment_status']);
            $table->index(['earning_type']);
            
            // Foreign Keys
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
            $table->foreign('ride_id')->references('id')->on('rides')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_earnings');
    }
};

// ===========================================
// database/migrations/create_rides_table.php (Basic structure for reference)
// ===========================================

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rides', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->unsignedBigInteger('user_id');
            
            // Pickup Location
            $table->text('pickup_address');
            $table->decimal('pickup_latitude', 10, 8);
            $table->decimal('pickup_longitude', 11, 8);
            
            // Destination
            $table->text('destination_address');
            $table->decimal('destination_latitude', 10, 8);
            $table->decimal('destination_longitude', 11, 8);
            
            // Trip Details
            $table->decimal('distance', 8, 2)->nullable(); // in km
            $table->integer('duration')->nullable(); // in minutes
            
            // Pricing
            $table->decimal('fare_amount', 10, 2);
            $table->decimal('tip_amount', 10, 2)->default(0.00);
            $table->decimal('total_amount', 10, 2);
            
            // Status
            $table->enum('status', [
                'requested', 'accepted', 'arrived', 'started', 
                'completed', 'cancelled', 'failed'
            ])->default('requested');
            
            // Timestamps
            $table->timestamp('requested_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            // Cancellation
            $table->text('cancellation_reason')->nullable();
            
            // Rating & Feedback
            $table->decimal('rating', 2, 1)->nullable();
            $table->text('feedback')->nullable();
            
            // Ride Type
            $table->enum('ride_type', ['standard', 'premium', 'pool', 'delivery'])->default('standard');
            
            // Payment
            $table->enum('payment_method', ['cash', 'card', 'wallet', 'bank_transfer'])->default('cash');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            
            $table->timestamps();
            
            // Indexes
            $table->index(['driver_id']);
            $table->index(['user_id']);
            $table->index(['status']);
            $table->index(['requested_at']);
            $table->index(['pickup_latitude', 'pickup_longitude']);
            
            // Foreign Keys
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rides');
    }
};