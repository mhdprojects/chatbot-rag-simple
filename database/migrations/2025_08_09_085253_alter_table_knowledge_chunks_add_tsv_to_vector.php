<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('knowledge_chunks', function (Blueprint $table) {
            $table->integer('chunk_index')->default(1);
        });

        DB::statement("ALTER TABLE knowledge_chunks ADD COLUMN tsv tsvector");
        // Initial build of tsv from chunk_text
        DB::statement("UPDATE knowledge_chunks SET tsv = to_tsvector('simple', coalesce(text, ''))");
        // GIN index for full-text search
        DB::statement("CREATE INDEX knowledge_chunks_tsv_idx ON knowledge_chunks USING GIN (tsv)");

        // Trigger to auto-update tsv on insert/update
        DB::statement(<<<'SQL'
        CREATE OR REPLACE FUNCTION knowledge_chunks_tsv_trigger() RETURNS trigger AS $$
        begin
          new.tsv := to_tsvector('simple', coalesce(new.text,''));
          return new;
        end
        $$ LANGUAGE plpgsql;
        SQL);

        DB::statement(<<<'SQL'
        CREATE TRIGGER tsv_update BEFORE INSERT OR UPDATE ON knowledge_chunks
        FOR EACH ROW EXECUTE FUNCTION knowledge_chunks_tsv_trigger();
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('knowledge_chunks', function (Blueprint $table) {
            $table->dropColumn('chunk_index');
        });
        DB::statement("DROP TRIGGER IF EXISTS tsv_update ON knowledge_chunks");
        DB::statement("DROP FUNCTION IF EXISTS knowledge_chunks_tsv_trigger()");
    }
};
