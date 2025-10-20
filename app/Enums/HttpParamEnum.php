<?php

namespace App\Enums;

enum HttpParamEnum: string{
    case QUERY = "query";
    case FIELD = "field";

    public function label(): string{
        return match($this) {
            self::QUERY => 'Query Param',
            self::FIELD => 'Field Body',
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
