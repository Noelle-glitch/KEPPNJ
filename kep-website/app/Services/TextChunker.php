<?php

namespace App\Services;

class TextChunker
{
    public function split(
        string $text,
        int $chunkSize = 1000,
        int $overlap = 150
    ): array {
        $text = trim($text);

        if ($text === '') {
            return [];
        }

        if (
            $chunkSize <= 0 ||
            $overlap < 0 ||
            $overlap >= $chunkSize
        ) {
            throw new \InvalidArgumentException(
                'Invalid chunk size or overlap.'
            );
        }

        // Rapikan whitespace dari hasil ekstraksi DOCX.
        $text = preg_replace('/\s+/u', ' ', $text);
        $text = trim($text);

        // Pisahkan berdasarkan tanda akhir kalimat atau item.
        $sentences = preg_split(
            '/(?<=[.!?;])\s+(?=[\p{Lu}\d])/u',
            $text
        );

        $chunks = [];
        $current = '';

        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);

            if ($sentence === '') {
                continue;
            }

            // Pecah kalimat panjang berdasarkan batas kata.
            $pieces = $this->splitLongText(
                $sentence,
                $chunkSize
            );

            foreach ($pieces as $piece) {
                if ($current === '') {
                    $current = $piece;
                    continue;
                }

                $candidate = $current . ' ' . $piece;

                if (mb_strlen($candidate) <= $chunkSize) {
                    $current = $candidate;
                    continue;
                }

                $chunks[] = trim($current);

                $availableOverlap = min(
                    $overlap,
                    $chunkSize - mb_strlen($piece) - 1
                );

                $tail = $this->getOverlapTail(
                    $current,
                    max(0, $availableOverlap)
                );

                $current = trim($tail . ' ' . $piece);

                if ($current === '') {
                    $current = $piece;
                }
            }
        }

        if ($current !== '') {
            $chunks[] = trim($current);
        }

        return array_values(array_filter(
            $chunks,
            fn($chunk) => $chunk !== ''
        ));
    }

    private function splitLongText(
        string $text,
        int $chunkSize
    ): array {
        if (mb_strlen($text) <= $chunkSize) {
            return [$text];
        }

        $words = preg_split('/\s+/u', $text);

        $pieces = [];
        $current = '';

        foreach ($words as $word) {
            if (mb_strlen($word) > $chunkSize) {
                if ($current !== '') {
                    $pieces[] = $current;
                    $current = '';
                }

                $parts = mb_str_split($word, $chunkSize);

                foreach ($parts as $part) {
                    $pieces[] = $part;
                }

                continue;
            }

            $candidate = $current === ''
                ? $word
                : $current . ' ' . $word;

            if (mb_strlen($candidate) <= $chunkSize) {
                $current = $candidate;
            } else {
                $pieces[] = $current;
                $current = $word;
            }
        }

        if ($current !== '') {
            $pieces[] = $current;
        }

        return $pieces;
    }

    private function getOverlapTail(
        string $text,
        int $maxLength
    ): string {
        if ($maxLength <= 0) {
            return '';
        }

        $sentences = preg_split(
            '/(?<=[.!?;])\s+/u',
            trim($text)
        );

        $overlap = [];

        for ($i = count($sentences) - 1; $i >= 0; $i--) {
            $candidate = implode(
                ' ',
                array_merge([$sentences[$i]], $overlap)
            );

            if (mb_strlen($candidate) > $maxLength) {
                break;
            }

            array_unshift($overlap, $sentences[$i]);
        }

        return implode(' ', $overlap);
    }
}
