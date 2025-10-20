<?php

namespace App\Helper;

use PhpOffice\PhpWord\IOFactory as WordIOFactory;

// Only Supported docx extension
class ExtractFileDocs{

    public static function extractTextFromWord(string $filePath): string{
        $phpWord = WordIOFactory::load($filePath);
        $content = '';

        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                if (method_exists($element, 'getElements')) {
                    foreach ($element->getElements() as $childElement) {
                        if (method_exists($childElement, 'getText')) {
                            $content .= $childElement->getText() . ' ';
                        }
                    }
                } elseif (method_exists($element, 'getText')) {
                    $content .= $element->getText() . ' ';
                }
            }
        }

        return Utils::cleanText($content);
    }
}
