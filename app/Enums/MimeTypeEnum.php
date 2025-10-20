<?php

namespace App\Enums;

enum MimeTypeEnum: string{
    case FILE_TEXT = "text/plain";
    case FILE_DOCX = "application/vnd.openxmlformats-officedocument.wordprocessingml.document";
    case FILE_DOC = "application/msword";
    case FILE_XLS = "application/vnd.ms-excel";
    case FILE_XLSX = "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet";
    case FILE_PDF = "application/pdf";

    public function label(): string{
        return match($this) {
            self::FILE_TEXT => 'Txt',
            self::FILE_DOC => 'Doc',
            self::FILE_DOCX => 'Docx',
            self::FILE_XLS => 'Xls',
            self::FILE_XLSX => 'Xlsx',
            self::FILE_PDF => 'Pdf',
        };
    }

    public static function values(): array{
        return array_column(self::cases(), 'value');
    }

    public static function options(): array{
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn($case) => $case->label(), self::cases())
        );
    }

    public static function mimeDocuments(): array{
        return [
            self::FILE_DOC,
            self::FILE_DOCX,
        ];
    }

    public static function mimeExcels(): array{
        return [
            self::FILE_XLS,
            self::FILE_XLSX,
        ];
    }
}
