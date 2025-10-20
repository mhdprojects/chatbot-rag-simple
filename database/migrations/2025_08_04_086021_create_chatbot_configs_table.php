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
        Schema::create('chatbots', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('team_id')->constrained()->restrictOnDelete();
            $table->string('name', 50);
            $table->string('assistant_name', 50)->default('Chatbot');
            $table->foreignUuid('subscription_plan_id')->constrained()->restrictOnDelete();
            $table->text('channel_list')->nullable();
            $table->string('greeting_message')->default('Halo! Ada yang bisa saya bantu?');
            $table->text('persona_prompt')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('active_from_at')->nullable();
            $table->timestamp('active_until_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('team_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chatbot_configs');
    }
};
