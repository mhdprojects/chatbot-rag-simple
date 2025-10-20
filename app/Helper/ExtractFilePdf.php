<?php

namespace App\Helper;

use Illuminate\Support\Facades\Log;
use Spatie\PdfToImage\Exceptions\PdfDoesNotExist;
use Spatie\PdfToText\Exceptions\PdfNotFound;
use Spatie\PdfToText\Pdf;
use Spatie\PdfToImage\Pdf as PdfToImage;
use thiagoalessio\TesseractOCR\TesseractOCR;
use thiagoalessio\TesseractOCR\TesseractOcrException;

class ExtractFilePdf{

    public static function extractTextDirectly(string $filePath): ?string{
        Log::info("starting PDF extractTextDirectly");
        try {
            $text = (new Pdf())->setPdf($filePath)
                ->text();
            if ($text) {
                return $text;
            }

            return null;
        } catch (PdfNotFound $e) {
            Log::warning("extractPdfToTextDirectly PdfNotFound {$e->getMessage()}");
            Log::error($e->getTraceAsString());

            return null;
        }
    }

    public static function extractTextUsingOcr(string $pdfPath): ?string{
        Log::info("starting PDF extractTextUsingOcr");
        $outputPath = storage_path('app/temp_pdf_images/');
        if (!file_exists($outputPath)) {
            mkdir($outputPath, 0777, true);
        }

        $outputPrefix = $outputPath."_tmp_image_";

        $extractedText = "";
        try {
            $pdf = new PdfToImage($pdfPath);

            $pageTotal = $pdf->pageCount();
            Log::info("Total Pages: {$pageTotal}");
            for ($i=1; $i<=$pageTotal; $i++) {
                $imagePath = $outputPrefix."{$i}.jpg";
                Log::info("Image Path: {$imagePath}");

                $pdf->selectPage($i)->save($imagePath);
            }

            $command = "gs -dNOPAUSE -sDEVICE=jpeg -r300 -o {$outputPrefix}%d.jpg {$pdfPath}";
            exec($command, $output, $returnVar);

            if ($returnVar !== 0) {
                Log::error("Ghostscript conversion failed");
                throw new \Exception("Ghostscript conversion failed");
            }

            $imageFiles = glob("{$outputPrefix}*.jpg");
            foreach ($imageFiles as $i => $path) {
                $pageNumber = $i + 1;
                $text = (new TesseractOCR($path))
                    ->run();

                $extractedText .= "\n\n[Page {$pageNumber}]\n" . $text;
                unlink($path);
            }

            return $extractedText;
        } catch (PdfDoesNotExist $e) {
            Log::warning("extractPdfToTextUsingOcr PdfDoesNotExist {$e->getMessage()}");
            Log::error($e->getTraceAsString());

            return null;
        } catch (TesseractOcrException $e) {
            Log::warning("extractPdfToTextUsingOcr TesseractOcrException {$e->getMessage()}");
            Log::error($e->getTraceAsString());

            return null;
        }
    }
}
