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
        Schema::create('api_configurations', function (Blueprint $table) {
            $table->id();
            $table->string('model')->nullable()->comment('API Model (e.g., gpt-4, gpt-3.5-turbo, claude-3, custom, etc.)');
            $table->string('custom_model_name')->nullable()->comment('Custom model name if model is set to custom');
            $table->text('api_key')->nullable()->comment('API Key for authentication');
            $table->text('prompt')->nullable()->comment('Default prompt template');
            $table->enum('status', ['active', 'inactive'])->default('inactive')->comment('API Configuration status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_configurations');
    }
};
