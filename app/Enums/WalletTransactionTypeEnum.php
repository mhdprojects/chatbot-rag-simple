<?php

namespace App\Enums;

enum WalletTransactionTypeEnum: string{
    case TOP_UP = "top-up";
    case SUBSCRIPTION = "subscription";

    public function label(): string{
        return match($this) {
            self::TOP_UP => 'Top Up',
            self::SUBSCRIPTION => 'Subscription',
        };
    }

    public function color(): string{
        return match ($this) {
            self::TOP_UP => 'green',
            self::SUBSCRIPTION => 'danger',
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
