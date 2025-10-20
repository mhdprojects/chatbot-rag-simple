<?php

namespace App\Enums;

enum SenderTypeEnum: string{
    case USER = "user";
    case BOT = "bot";

    public function label(): string{
        return match($this) {
            self::USER => 'user',
            self::BOT => 'bot',
        };
    }

    public function color(): string{
        return match ($this) {
            self::USER => 'blue',
            self::BOT => 'default',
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
