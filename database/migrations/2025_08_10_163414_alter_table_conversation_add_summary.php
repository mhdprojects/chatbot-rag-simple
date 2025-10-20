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
        Schema::table('conversations', function (Blueprint $table) {
            $table->text('rolling_summary')->nullable();
            $table->timestamp('summary_updated_at')->nullable();
            $table->integer('turns_count')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn('rolling_summary');
            $table->dropColumn('summary_updated_at');
            $table->dropColumn('turns_count');
        });
    }
};
