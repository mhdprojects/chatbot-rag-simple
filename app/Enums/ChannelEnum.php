<?php

namespace App\Enums;

enum ChannelEnum: string{
    case TESTING = "testing";
    case TELEGRAM = "telegram";

    public function label(): string{
        return match($this) {
            self::TESTING => 'Testing Bot',
            self::TELEGRAM => 'Telegram',
        };
    }

    public function color(): string{
        return match($this) {
            self::TESTING => '#000000',
            self::TELEGRAM => '#24A1DE',
        };
    }

    public function icon(): string{
        return match($this) {
            self::TESTING => 'https://telegram-bot-sdk.com/img/Telegram-Logo.png',
            self::TELEGRAM => 'https://telegram-bot-sdk.com/img/Telegram-Logo.png',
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
