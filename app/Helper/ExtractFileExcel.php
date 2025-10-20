<?php

namespace App\Helper;

use PhpOffice\PhpSpreadsheet\IOFactory as ExcelIOFactory;

class ExtractFileExcel{

    public static function extractTextFromExcel(string $filePath): string{
        $spreadsheet = ExcelIOFactory::load($filePath);
        $content = '';

        foreach ($spreadsheet->getAllSheets() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(true);

                foreach ($cellIterator as $cell) {
                    $content .= $cell->getValue() . ' ';
                }
            }
        }

        return Utils::cleanText($content);
    }
}
