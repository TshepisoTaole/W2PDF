<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;
use RuntimeException;
use Throwable;

class WordToPdfConverter
{
    public function convertDocxToPdf(string $sourcePath, string $targetPath): void
    {
        if (! is_file($sourcePath)) {
            throw new RuntimeException('The source Word file could not be found.');
        }

        $targetDirectory = dirname($targetPath);

        $this->ensureDirectoryExists($targetDirectory);

        $tempDirectory = storage_path('app/private/conversions/tmp');
        $this->ensureDirectoryExists($tempDirectory);

        try {
            Settings::setOutputEscapingEnabled(true);
            Settings::setTempDir($tempDirectory);
            Settings::setPdfRenderer(Settings::PDF_RENDERER_DOMPDF, base_path('vendor/dompdf/dompdf'));

            $phpWord = IOFactory::load($sourcePath, 'Word2007');
            $pdfWriter = IOFactory::createWriter($phpWord, 'PDF');
            $pdfWriter->save($targetPath);
        } catch (Throwable $exception) {
            throw new RuntimeException('Conversion failed. Please make sure the file is a valid .docx document.', previous: $exception);
        }

        if (! is_file($targetPath) || filesize($targetPath) === 0) {
            throw new RuntimeException('Conversion failed because the output PDF was not created.');
        }
    }

    protected function ensureDirectoryExists(string $directory): void
    {
        if (is_dir($directory)) {
            return;
        }

        if (! mkdir($directory, 0775, true) && ! is_dir($directory)) {
            throw new RuntimeException('Unable to create the conversion directory.');
        }
    }
}
