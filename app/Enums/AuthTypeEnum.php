<?php

namespace App\Enums;

enum AuthTypeEnum: string{
    case BEARER = "bearer_token";
    case APIKEY = "api_key";
    case BASIC_AUTH = "basic_auth";
    case NONE = "none";

    public function label(): string{
        return match($this) {
            self::BEARER => 'Bearer Token',
            self::APIKEY => 'API Key',
            self::BASIC_AUTH => 'Basic Auth',
            self::NONE => 'None',
        };
    }

    public static function tryFromNullable(?string $value): ?self{
        if ($value === null || $value === '') {
            return null;
        }

        return self::tryFrom($value);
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
