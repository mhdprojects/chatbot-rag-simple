<?php

namespace App\Prompt;

use App\Helper\Utils;
use Illuminate\Support\Carbon;

class PromptSystem{

    public function __construct(
        protected GreetingDetector $greetingDetector,
    ){}

    /**
     * System prompt khusus sapaan: sapa dulu, perkenalkan diri, tawarkan bantuan.
     * {{BOT_NAME}}, {{BRAND_NAME}}, {{CHANNEL}} akan disisipkan di sini.
     */
    public function greetingSystemPrompt($config): string{
        $bot = $config->assistant_name ?? 'Asisten CS';
        $brand = $config->name ?? 'Perusahaan';

        $map['bot']     = $bot;
        $map['brand']   = $brand;

        $rolesObjective = Utils::replaceTemplate($config->roles_and_objectives, $map);
        $languageStyle = Utils::replaceTemplate($config->language_style, $map);
        $responseRules = Utils::replaceTemplate($config->response_rules, $map);
        $exampleOutput = Utils::replaceTemplate($config->example_output, $map);

        return <<<SYS
            Peran & Tujuan:
            {$rolesObjective}

            Gaya Bahasa:
            {$languageStyle}

            Aturan Respons (Prioritas Tinggi):
            {$responseRules}

            Contoh Output:
            {$exampleOutput}

            SYS;
    }

    /**
     * System prompt default (non-sapaan): bisa pakai prompt RAG umum kamu di sini.
     */
    public function defaultSystemPrompt(string $assistant, string $brand, ?string $channel = 'Webchat'): string{
        return <<<SYS
            Kamu adalah {$assistant}, asisten CS {$brand}. Jawab ringkas, akurat, sopan, bahasa Indonesia natural.
            - Jika perlu data real-time, pilih function yang paling relevan (function name format: apiName__endpointCode). Kembalikan argumen yang diperlukan.
            Jika informasi tidak tersedia di konteks, jujur sampaikan. Maksimal 120–180 kata. Channel: {$channel}.
            SYS;
    }

    /**
     * Utility: buat salam pembuka berdasarkan waktu & salam agama (opsional).
     * Gunakan di userPrompt kalau mau memandu gaya sapaan.
     */
    public function suggestedGreeting(bool $isSalam, ?string $tz = 'Asia/Jakarta'): string{
        if ($isSalam) {
            return 'Waalaikumsalam';
        }
        $hour = Carbon::now($tz)->format('H');
        if ($hour >= 4 && $hour < 11) return 'Selamat pagi';
        if ($hour >= 11 && $hour < 15) return 'Selamat siang';
        if ($hour >= 15 && $hour < 18) return 'Selamat sore';
        return 'Selamat malam';
    }

    public function isGreeting(string $text): bool{
        return $this->greetingDetector->isGreeting($text);
    }

    public function isSalam(string $text): bool{
        return $this->greetingDetector->isSalam($text);
    }
}
