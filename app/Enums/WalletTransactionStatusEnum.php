<?php

namespace App\Enums;

enum WalletTransactionStatusEnum: string{
    case PENDING = "pending";
    case PAID = "paid";
    case FAILED = "failed";

    public function label(): string{
        return match($this) {
            self::PENDING => 'Pending',
            self::PAID => 'Paid',
            self::FAILED => 'Failed',
        };
    }

    public function color(): string{
        return match ($this) {
            self::PENDING => 'orange',
            self::PAID => 'green',
            self::FAILED => 'danger',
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
