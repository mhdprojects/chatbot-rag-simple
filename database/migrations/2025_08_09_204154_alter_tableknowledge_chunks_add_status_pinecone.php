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
        Schema::table('knowledge_chunks', function (Blueprint $table) {
            $table->boolean('status_pinecone')->default(false);
            $table->timestamp('pinecone_updated')->nullable();
            $table->text('pinecone_error')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('knowledge_chunks', function (Blueprint $table) {
            $table->dropColumn('status_pinecone');
            $table->dropColumn('pinecone_updated');
            $table->dropColumn('pinecone_error');
        });
    }
};
