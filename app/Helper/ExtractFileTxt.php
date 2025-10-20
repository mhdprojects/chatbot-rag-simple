<?php

namespace App\Helper;

use Illuminate\Support\Str;

class ExtractFileTxt{

    public static function extractText(string $filePath): string{
        $content = file_get_contents($filePath);

        if (!mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8');
        }

        return Str::of($content)
            ->replaceMatches('/\s+/', ' ')
            ->trim();
    }
}
