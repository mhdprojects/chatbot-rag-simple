<?php

namespace App\Prompt;

class GreetingDetector{
    /**
     * Deteksi apakah pesan adalah sapaan (atau diawali sapaan).
     * Menangkap "hai", "halo", "pagi", "assalamualaikum", dsb.
     */
    public function isGreeting(string $text): bool{
        $t = mb_strtolower(trim($text), 'UTF-8');

        // Bersihkan tanda baca ringan
        $t = preg_replace('/[^\p{L}\p{N}\s]/u', '', $t) ?? $t;

        // Pola sapaan umum (bisa diperluas)
        $keywords = [
            'hai','hi','halo','hallo','helo','hello',
            'pagi','siang','sore','malam',
            'assalamualaikum','assalamu\'alaikum','assalamualaikum wr wb','asalamualaikum',
            'selamat pagi','selamat siang','selamat sore','selamat malam',
            'permisi'
        ];

        foreach ($keywords as $k) {
            if ($t === $k) return true;                    // pesan = sapaan murni
            if (str_starts_with($t, $k.' ')) return true;  // diawali sapaan
        }
        return false;
    }

    /**
     * Deteksi salam agama Islami sederhana.
     */
    public function isSalam(string $text): bool{
        $t = mb_strtolower($text, 'UTF-8');
        return str_contains($t, 'assalamualaikum') || str_contains($t, "assalamu'alaikum");
    }
}
