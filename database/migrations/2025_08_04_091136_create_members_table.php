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
        Schema::create('members', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('team_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('chatbot_id')->constrained()->restrictOnDelete();
            $table->string('name', 100);
            $table->string('channel', 50);
            $table->string('client_id')->nullable();
            $table->text('info')->nullable(); //array of additional information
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
        Schema::dropIfExists('members');
    }
};
