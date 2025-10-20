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
        Schema::create('external_api_configs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('team_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('chatbot_id')->constrained()->restrictOnDelete();
            $table->string('api_name'); // Contoh: "Product Inventory API"
            $table->string('base_url');
            $table->string('auth_type', 50)->nullable(); // Contoh: 'bearer_token', 'api_key', 'basic_auth'
            $table->text('credentials')->nullable(); // Disimpan dalam bentuk terenkripsi
            $table->text('endpoints_config')->nullable(); // JSON untuk mapping endpoint (misal: "check_stock_path": "/api/v1/stock/{id}")
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('team_id');
            $table->index('chatbot_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('external_api_configs');
    }
};
