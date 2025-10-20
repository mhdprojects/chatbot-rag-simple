<?php

namespace App\Enums;

enum KnowledgeStatusEnum: string{
    case PENDING = "pending";
    case PROCESSING = "processing";
    case COMPLETED = "completed";
    case FAILED = "failed";

    public function label(): string{
        return match($this) {
            self::PENDING => 'Pending',
            self::PROCESSING => 'Processing',
            self::COMPLETED => 'Completed',
            self::FAILED => 'Failed',
        };
    }

    public function color(): string{
        return match ($this) {
            self::PENDING => 'yellow',
            self::PROCESSING => 'orange',
            self::COMPLETED => 'green',
            self::FAILED => 'red',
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
