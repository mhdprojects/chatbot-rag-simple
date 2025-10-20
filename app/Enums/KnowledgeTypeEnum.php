<?php

namespace App\Enums;

enum KnowledgeTypeEnum: string{
    case DOCUMENT = "document";
    case TEXT = "text";

    public function label(): string{
        return match($this) {
            self::DOCUMENT => 'Document',
            self::TEXT => 'Text',
        };
    }

    public function color(): string{
        return match ($this) {
            self::DOCUMENT => 'blue',
            self::TEXT => 'green',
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
