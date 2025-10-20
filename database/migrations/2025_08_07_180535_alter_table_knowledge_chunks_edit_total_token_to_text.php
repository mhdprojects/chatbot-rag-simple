<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void{
        Schema::table('knowledge_chunks', function (Blueprint $table) {
            $table->dropColumn('token_count');
        });

        Schema::table('knowledge_chunks', function (Blueprint $table) {
            $table->text('token_count')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('knowledge_chunks', function (Blueprint $table) {
            $table->dropColumn('vector');
        });

        Schema::table('knowledge_chunks', function (Blueprint $table) {
            $table->string('token_count')->nullable();
        });
    }
};
