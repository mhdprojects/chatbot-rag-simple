<?php

namespace App\Helper;

class Utils{

    public static function removeKeyIfExists(array $array, string $key): array {
        if (isset($array[$key])) {
            unset($array[$key]);
        }

        return $array;
    }

    public static function cleanText(string $text): string{
        $text = preg_replace('/\s+/', ' ', $text);

        return trim($text);
    }

    public static function replaceTags($string, $tags, $force_lower = false): string{
        return preg_replace_callback('/\\{\\{([^{}]+)\}\\}/',
            function($matches) use ($force_lower, $tags) {
                $key = $force_lower ? strtolower($matches[1]) : $matches[1];
                return array_key_exists($key, $tags)
                    ? $tags[$key]
                    : '';
            }
            , $string);
    }

    public static function replaceTemplate($template, array $replacements){
        return preg_replace_callback('/\{(.*?)\}/', function ($matches) use ($replacements) {
            return $replacements[$matches[1]] ?? $matches[0];
        }, $template);
    }

    public static function sanitize(string $s): string{
        // buang karakter kontrol yang tidak perlu
        $s = preg_replace('/[^\PC\s]/u', '', $s) ?? $s;
        // hard trim
        return trim($s);
    }

    public static function truncate(string $s, int $maxChars): string{
        if (mb_strlen($s, 'UTF-8') > $maxChars) {
            return mb_substr($s, 0, $maxChars, 'UTF-8');
        }
        return $s;
    }

    public static function formatContexts(array $contexts, int $maxChars = 1500): string{
        $out = [];
        $used = 0;
        foreach ($contexts as $i => $c) {
            $snippet = trim((string)($c['text'] ?? ''));
            if ($snippet === '') continue;
            $take = mb_substr($snippet, 0, 450, 'UTF-8');
            $line = "[#".($i+1)." k:".($c['knowledge_id'] ?? '-')." c:".($c['chunk_id'] ?? '-')."] ".$take;
            $len  = mb_strlen($line, 'UTF-8');
            if ($used + $len > $maxChars) return implode("\n---\n", $out);
            $out[] = $line;
            $used += $len;
        }
        return implode("\n---\n", $out);
    }
}
