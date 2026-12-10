<?php

namespace App\Services;

use PhpOffice\PhpWord\IOFactory;
use RuntimeException;

class DocumentReader
{
    public function readDocx(string $path): string
    {
        if (!is_file($path)) {
            throw new RuntimeException(
                "Document not found: {$path}"
            );
        }

        $phpWord = IOFactory::load($path);
        $text = [];

        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                $this->extractText($element, $text);
            }
        }

        return trim(implode("\n", $text));
    }

    private function extractText($element, array &$text): void
    {
        // Tabel: baca setiap baris dan sel.
        if (method_exists($element, 'getRows')) {
            foreach ($element->getRows() as $row) {
                $this->extractText($row, $text);
            }

            return;
        }

        // Baris tabel: baca setiap sel.
        if (method_exists($element, 'getCells')) {
            foreach ($element->getCells() as $cell) {
                $this->extractText($cell, $text);
            }

            return;
        }

        // Container seperti sel atau TextRun.
        if (method_exists($element, 'getElements')) {
            foreach ($element->getElements() as $child) {
                $this->extractText($child, $text);
            }

            return;
        }

        // Elemen teks biasa.
        if (method_exists($element, 'getText')) {
            $value = $element->getText();

            if (is_string($value) && trim($value) !== '') {
                $text[] = trim($value);
            }
        }
    }
}
