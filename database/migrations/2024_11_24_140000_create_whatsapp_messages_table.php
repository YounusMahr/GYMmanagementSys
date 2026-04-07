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
        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Campaign/Message Name');
            $table->enum('user_selection_type', ['all', 'new', 'custom'])->default('all')->comment('all=All Users, new=New Users, custom=Custom Selection');
            $table->json('selected_user_ids')->nullable()->comment('Array of user IDs for custom selection');
            $table->unsignedBigInteger('whatsapp_template_id');
            $table->integer('number_of_messages')->default(1)->comment('Number of messages to send');
            $table->integer('days_before_expiry')->nullable()->comment('Days before membership expires to send message');
            $table->enum('status', ['pending', 'active', 'completed', 'cancelled'])->default('pending');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('whatsapp_template_id')->references('id')->on('whatsapp_templates')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('admins')->onDelete('set null');
            $table->foreign('updated_by')->references('id')->on('admins')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whatsapp_messages');
    }
};

