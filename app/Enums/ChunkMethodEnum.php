<?php

namespace App\Enums;

enum ChunkMethodEnum: string{
    case PARAGRAPH = "paragraph";
    case MAX_LENGTH_TEXT = "max_length_text";

    public function label(): string{
        return match($this) {
            self::PARAGRAPH => 'Paragraph',
            self::MAX_LENGTH_TEXT => 'Max length text',
        };
    }

    public static function values(): array{
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn($case) => $case->label(), self::cases())
        );
    }
}
