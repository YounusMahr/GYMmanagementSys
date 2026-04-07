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
        Schema::table('devices', function (Blueprint $table) {
            $table->string('isup_domain')->nullable()->after('status');
            $table->integer('isup_port')->nullable()->after('isup_domain');
            $table->string('isup_device_id')->nullable()->after('isup_port');
            $table->text('isup_encryption_key')->nullable()->after('isup_device_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropColumn(['isup_domain', 'isup_port', 'isup_device_id', 'isup_encryption_key']);
        });
    }
};
