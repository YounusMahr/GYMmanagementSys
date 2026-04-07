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
        Schema::table('members', function (Blueprint $table) {
            $table->integer('age')->nullable()->after('dob');
            $table->string('location')->nullable()->after('age');
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable()->after('location');
            $table->string('profession')->nullable()->after('marital_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn(['age', 'location', 'marital_status', 'profession']);
        });
    }
};
