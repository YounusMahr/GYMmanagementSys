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
        Schema::table('subscription_histories', function (Blueprint $table) {
            $table->decimal('registration_fee', 10, 2)->default(0)->after('plan_price');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('registration_fee');
            $table->decimal('discount_percentage', 5, 2)->default(0)->after('discount_amount');
            $table->decimal('personal_training_fee', 10, 2)->default(0)->after('discount_percentage');
            $table->unsignedBigInteger('trainer_id')->nullable()->after('personal_training_fee');
            
            $table->foreign('trainer_id')->references('id')->on('trainers')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_histories', function (Blueprint $table) {
            $table->dropForeign(['trainer_id']);
            $table->dropColumn(['registration_fee', 'discount_amount', 'discount_percentage', 'personal_training_fee', 'trainer_id']);
        });
    }
};
