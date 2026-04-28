<?php
namespace App\Services;

use Smalot\PdfParser\Parser;

class OcrExtractService
{
    /**
     * Extract raw text from uploaded file (PDF or image)
     */
    public function extractText(string $filePath, string $fileType): string
    {
        return $fileType === 'pdf'
            ? $this->extractFromPdf($filePath)
            : $this->extractFromImage($filePath);
    }

    private function extractFromPdf(string $filePath): string
    {
        // Method 1: pdftotext (best quality, needs poppler-utils)
        if ($this->commandExists('pdftotext')) {
            $escaped = escapeshellarg($filePath);
            $text    = shell_exec("pdftotext -layout {$escaped} -");
            if (!empty(trim($text)) && strlen(trim($text)) > 50) return $text;
        }

        // Method 2: smalot/pdfparser (fallback, pure PHP)
        $phpText = '';
        try {
            $parser  = new Parser();
            $pdf     = $parser->parseFile($filePath);
            $phpText = $pdf->getText();
        } catch (\Exception $e) {}

        if (!empty(trim($phpText)) && strlen(trim($phpText)) > 50) return $phpText;

        // Method 3: image-based / scanned PDF — convert pages to images then OCR
        return $this->extractFromScannedPdf($filePath);
    }

    private function extractFromScannedPdf(string $filePath): string
    {
        if (!$this->commandExists('pdftoppm') || !$this->commandExists('tesseract')) {
            return '';
        }

        $tmpDir  = sys_get_temp_dir() . '/brm_pdf_' . uniqid();
        mkdir($tmpDir, 0700);
        $escaped = escapeshellarg($filePath);
        $outBase = escapeshellarg($tmpDir . '/page');

        // Convert up to first 5 pages at 200dpi
        shell_exec("pdftoppm -r 200 -l 5 {$escaped} {$outBase} 2>/dev/null");

        $pages = glob($tmpDir . '/page-*.ppm') ?: glob($tmpDir . '/page*.ppm') ?: [];
        sort($pages);

        $allText = '';
        foreach ($pages as $img) {
            $imgEsc  = escapeshellarg($img);
            $outBase2 = tempnam(sys_get_temp_dir(), 'tess_');
            shell_exec("tesseract {$imgEsc} {$outBase2} --psm 6 2>/dev/null");
            $outFile  = $outBase2 . '.txt';
            if (file_exists($outFile)) {
                $allText .= file_get_contents($outFile) . "\n";
                @unlink($outFile);
            }
            @unlink($outBase2);
            @unlink($img);
        }

        @rmdir($tmpDir);
        return $allText;
    }

    private function extractFromImage(string $filePath): string
    {
        if (!$this->commandExists('tesseract')) {
            return '';
        }

        $escaped  = escapeshellarg($filePath);
        $outBase  = tempnam(sys_get_temp_dir(), 'tess_');
        shell_exec("tesseract {$escaped} {$outBase} --psm 6 2>/dev/null");

        $outFile = $outBase . '.txt';
        $text    = file_exists($outFile) ? file_get_contents($outFile) : '';

        // Cleanup temp files
        @unlink($outBase);
        @unlink($outFile);

        return $text;
    }

    private function commandExists(string $cmd): bool
    {
        return !empty(shell_exec("which {$cmd} 2>/dev/null"));
    }
}
