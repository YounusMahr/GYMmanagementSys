<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('diet_plans', function (Blueprint $table) {
            $table->text('plan_content')->nullable()->change();
        });

        DB::statement("ALTER TABLE diet_plans MODIFY COLUMN status ENUM('requested', 'pending', 'approved', 'rejected') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE diet_plans MODIFY COLUMN status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending'");

        Schema::table('diet_plans', function (Blueprint $table) {
            $table->text('plan_content')->nullable(false)->change();
        });
    }
};
