<?php

namespace App\Service;

use App\Enums\ChunkMethodEnum;

class ParagraphChunkerService{
    /**
     * Potong teks menjadi chunks.
     *
     * Aturan:
     * - Default: 1 paragraf = 1 chunk.
     * - Jika paragraf > $maxWordsPerChunk, pecah berdasar kalimat (sentence-aware)
     *   dengan overlap agar konteks terjaga.
     *
     * @param  string $text
     * @param  string $chunkMethod
     * @param  int    $maxWordsPerChunk   Batas kata per chunk (mis. 220–400)
     * @param  int    $overlapWords       Overlap kata antar sub-chunk panjang (mis. 30–60)
     * @return array<int, array{text:string, meta:array}>
     */
    public function chunk(string $text, string $chunkMethod, int $maxWordsPerChunk = 500, int $overlapWords = 75): array{
        $text = $this->normalize($text);

        $chunks = [];
        $globalIndex = 0;

        if ($chunkMethod == ChunkMethodEnum::PARAGRAPH->value) {
            $paragraphs = $this->splitIntoParagraphs($text);

            foreach ($paragraphs as $pIndex => $paragraph) {
                if ($paragraph === '') continue;

                $wordCount = $this->countWords($paragraph);

                if ($wordCount <= $maxWordsPerChunk) {
                    $chunks[] = [
                        'text' => $paragraph,
                        'meta' => [
                            'type' => 'paragraph',
                            'paragraph_index' => $pIndex,
                            'part' => 0,
                            'word_count' => $wordCount,
                            'global_index' => $globalIndex++,
                            'checksum' => $this->checksum($paragraph),
                        ],
                    ];
                    continue;
                }

                // Paragraf panjang -> pecah di batas kalimat + overlap
                $sub = $this->splitLongParagraph($paragraph, $maxWordsPerChunk, $overlapWords);

                foreach ($sub as $partIndex => $chunkText) {
                    $chunks[] = [
                        'text' => $chunkText,
                        'meta' => [
                            'type' => 'paragraph_part',
                            'paragraph_index' => $pIndex,
                            'part' => $partIndex,
                            'word_count' => $this->countWords($chunkText),
                            'global_index' => $globalIndex++,
                            'checksum' => $this->checksum($chunkText),
                        ],
                    ];
                }
            }
        }else if ($chunkMethod == ChunkMethodEnum::MAX_LENGTH_TEXT->value) {
            $results = $this->chunkWithMaxText($text, $maxWordsPerChunk, $overlapWords);
            foreach ($results as $result) {
                $chunks[] = [
                    'text' => $result,
                    'meta' => [
                        'type' => ChunkMethodEnum::MAX_LENGTH_TEXT->value,
                        'paragraph_index' => 0,
                        'part' => 0,
                        'word_count' => $this->countWords($result),
                        'global_index' => $globalIndex++,
                        'checksum' => $this->checksum($result),
                    ],
                ];
            }
        }

        return $chunks;
    }

    /** ---------------- Helper methods ---------------- */

    protected function normalize(string $text): string{
        // Normalisasi newline, trim, kompres spasi
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        // Hilangkan whitespace berlebih di baris
        $lines = array_map(fn($l) => trim(preg_replace('/\s+/u', ' ', $l)), explode("\n", $text));
        // Biarkan baris kosong sebagai pemisah paragraf
        return trim(implode("\n", $lines));
    }

    /**
     * Pisahkan paragraf: 1+ baris kosong sebagai pemisah.
     */
    protected function splitIntoParagraphs(string $text): array{
        // Pecah di dua newline atau lebih
        $paras = preg_split("/\n{2,}/u", $text);
        // Gabungkan baris dalam satu paragraf
        $paras = array_map(function ($p) {
            $p = preg_replace('/\n+/u', ' ', trim($p));
            return preg_replace('/\s+/u', ' ', $p);
        }, $paras);

        return array_values(array_filter($paras, fn($p) => $p !== ''));
    }

    /**
     * Split paragraf panjang menjadi beberapa chunk di batas kalimat,
     * dengan overlap agar konteks tetap menyambung.
     */
    protected function splitLongParagraph(string $paragraph, int $maxWords, int $overlapWords): array{
        $sentences = $this->splitIntoSentences($paragraph);
        $chunks = [];

        $current = [];
        $currentWords = 0;

        foreach ($sentences as $s) {
            $sWords = $this->countWords($s);

            if ($currentWords + $sWords <= $maxWords) {
                $current[] = $s;
                $currentWords += $sWords;
                continue;
            }

            // Flush current chunk
            if (!empty($current)) {
                $chunks[] = $this->joinSentences($current);
            }

            // Siapkan overlap: ambil tail dari current
            $overlap = $this->takeTailByWords($current, $overlapWords);

            // Mulai chunk baru dengan overlap + kalimat sekarang
            $current = array_merge($overlap, [$s]);
            $currentWords = $this->countWords($this->joinSentences($current));

            // Jika 1 kalimat saja sudah > maxWords (kalimat super panjang),
            // pecah kasar berdasarkan kata agar tidak mentok.
            if ($sWords > $maxWords) {
                $forced = $this->forceSplitByWords($s, $maxWords, $overlapWords);
                // Gantikan current dengan forced terakhir; push forced awal ke $chunks
                foreach (array_slice($forced, 0, -1) as $f) {
                    $chunks[] = $f;
                }
                $current = [end($forced)];
                $currentWords = $this->countWords(end($forced));
            }
        }

        if (!empty($current)) {
            $chunks[] = $this->joinSentences($current);
        }

        // Jaga agar tidak ada chunk kosong / duplikat whitespace
        return array_values(array_filter(array_map(fn($c) => trim(preg_replace('/\s+/u', ' ', $c)), $chunks)));
    }

    /**
     * Split kalimat dari paragraf. Cukup robust untuk teks Indonesia/Inggris.
     */
    protected function splitIntoSentences(string $text): array{
        // Pecah berdasarkan . ? ! … diikuti spasi/akhir string.
        $pattern = '/(?<=[\.\?\!…])\s+(?=[^\p{Ll}\p{N}]*\p{Lu}|\p{Lu}|\p{N}|$)/u';
        $raw = preg_split($pattern, trim($text)) ?: [$text];

        // Satukan potongan yang terlalu pendek (mis. akronim “dsb.”) — opsional sederhana
        $sentences = [];
        foreach ($raw as $r) {
            $r = trim($r);
            if ($r === '') continue;
            // Jika kalimat terakhir sangat pendek, gabung
            if (!empty($sentences) && $this->countWords(end($sentences)) < 3) {
                $last = array_pop($sentences);
                $sentences[] = trim($last . ' ' . $r);
            } else {
                $sentences[] = $r;
            }
        }

        return $sentences;
    }

    protected function joinSentences(array $sentences): string{
        return trim(implode(' ', array_map(fn($s) => rtrim($s), $sentences)));
    }

    /**
     * Ambil tail dari kumpulan kalimat sedemikian rupa sehingga total >= $overlapWords.
     */
    protected function takeTailByWords(array $sentences, int $overlapWords): array{
        if ($overlapWords <= 0 || empty($sentences)) return [];

        $tail = [];
        $sum = 0;
        for ($i = count($sentences) - 1; $i >= 0; $i--) {
            array_unshift($tail, $sentences[$i]);
            $sum += $this->countWords($sentences[$i]);
            if ($sum >= $overlapWords) break;
        }
        return $tail;
    }

    /**
     * Force split 1 kalimat super panjang berdasarkan kata (fallback).
     */
    protected function forceSplitByWords(string $sentence, int $maxWords, int $overlapWords): array{
        $words = preg_split('/\s+/u', trim($sentence)) ?: [];
        $chunks = [];

        $start = 0;
        $n = count($words);
        while ($start < $n) {
            $end = min($start + $maxWords, $n);
            $slice = array_slice($words, $start, $end - $start);
            $chunks[] = implode(' ', $slice);
            if ($end >= $n) break;
            // next start with overlap
            $start = max(0, $end - $overlapWords);
        }

        return $chunks;
    }

    protected function countWords(string $text): int{
        $text = trim($text);
        if ($text === '') return 0;
        $words = preg_split('/\s+/u', $text);
        return $words ? count($words) : 0;
    }

    protected function checksum(string $text): string{
        // Normalisasi ringan sebelum hash supaya konsisten
        $norm = preg_replace('/\s+/u', ' ', trim($text));
        return hash('sha256', $norm);
    }

    private function chunkWithMaxText(string $text, int $chunkSize = 500, int $overlap = 50): array{
        $textChunks = [];
        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
        $totalWords = count($words);
        $i = 0;

        while ($i < $totalWords) {
            $chunkWords = array_slice($words, $i, $chunkSize);
            $textChunks[] = implode(' ', $chunkWords);
            $i += ($chunkSize - $overlap);
            if ($i >= $totalWords - $overlap) break;
        }
        return $textChunks;
    }
}
