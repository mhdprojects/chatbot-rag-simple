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
        Schema::table('messages', function (Blueprint $table) {
            $table->integer('prompt_tokens')->default(0);
            $table->integer('completion_tokens')->default(0);
            $table->integer('total_tokens')->default(0);
            $table->uuid('parent_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void{
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('prompt_tokens');
            $table->dropColumn('completion_tokens');
            $table->dropColumn('total_tokens');
            $table->dropColumn('parent_id');
        });
    }
};
