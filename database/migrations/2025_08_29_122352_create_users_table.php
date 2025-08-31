<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('firebase_uid')->unique();
            $table->string('email')->nullable();
            $table->string('name')->nullable();
            $table->boolean('email_verified')->default(false);
            $table->string('photo_url')->nullable();
            $table->string('provider')->nullable();
            $table->timestamps();
            
            $table->index('firebase_uid');
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};