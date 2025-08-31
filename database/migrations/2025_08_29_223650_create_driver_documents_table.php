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
        Schema::create('driver_documents', function (Blueprint $table) {
            $table->id();

            // علاقة مع السائق
            $table->foreignId('driver_id')
                ->constrained('drivers')
                ->onDelete('cascade');

            // نوع المستند (رخصة - بطاقة هوية - تأمين ..الخ)
            $table->string('type');

            // بيانات الملف
            $table->string('file_path');              // مكان التخزين (storage/app...)
            $table->string('file_url')->nullable();   // لو هترفع على S3 أو URL خارجي
            $table->string('original_filename')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('mime_type')->nullable();

            // حالة التحقق
            $table->enum('verification_status', ['pending', 'approved', 'rejected'])
                ->default('pending');
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->text('rejection_reason')->nullable();

            // صلاحية المستند
            $table->date('expiry_date')->nullable();
            $table->string('document_number')->nullable();
            $table->string('issuing_authority')->nullable();

            // Metadata إضافية
            $table->json('metadata')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_documents');
    }
};
