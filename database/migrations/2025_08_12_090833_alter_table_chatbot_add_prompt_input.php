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
        Schema::table('chatbots', function (Blueprint $table) {
            $table->text('roles_and_objectives')->nullable()->comment('Peran & Tujuan chatbot, misalnya: "Kamu adalah asisten customer service otomatis dari BrandName."');
            $table->text('language_style')->nullable()->comment('Gaya bahasa yang digunakan chatbot, misalnya: "Bahasa Indonesia natural, ramah, ringkas, profesional."');
            $table->text('response_rules')->nullable()->comment('Aturan respons chatbot, misal: "Jika intent = sapaan, balas sapa yang sesuai, perkenalan diri, dan tawarkan bantuan."');
            $table->text('example_output')->nullable()->comment('Contoh output yang diharapkan dari chatbot, misal: "Halo! Saya BotName, asisten CS BrandName. Ada yang bisa saya bantu cek stok, harga, atau status pesanan?"');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chatbots', function (Blueprint $table) {
            $table->dropColumn('roles_and_objectives');
            $table->dropColumn('language_style');
            $table->dropColumn('response_rules');
            $table->dropColumn('example_output');
        });
    }
};
