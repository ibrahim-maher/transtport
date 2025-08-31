<?php
// ===========================================
// database/migrations/xxxx_xx_xx_update_vehicle_status_constraint.php
// ===========================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Modify column default (works for MySQL, PostgreSQL, etc.)
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('status')->default('pending_verification')->change();
        });

        // For SQLite or to enforce correct values
        DB::statement("UPDATE vehicles SET status = 'active' WHERE status = 'pending_verification'");
    }

    public function down()
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('status')->default('active')->change(); // rollback
        });
    }
};
