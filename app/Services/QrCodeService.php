<?php

namespace App\Services;

class QrCodeService
{
    /**
     * Generate pure SVG string for the given text.
     */
    public function generateSvg(string $text, int $size = 300): string
    {
        $matrix = $this->encodeToMatrix($text);
        $moduleCount = count($matrix);
        $quietZone = 4;
        $totalModules = $moduleCount + ($quietZone * 2);

        $svg = [];
        $svg[] = sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 %d %d" width="%d" height="%d" shape-rendering="crispEdges">',
            $totalModules,
            $totalModules,
            $size,
            $size
        );
        $svg[] = sprintf('<rect width="100%%" height="100%%" fill="#FFFFFF"/>');

        for ($r = 0; $r < $moduleCount; $r++) {
            for ($c = 0; $c < $moduleCount; $c++) {
                if ($matrix[$r][$c]) {
                    $svg[] = sprintf(
                        '<rect x="%d" y="%d" width="1" height="1" fill="#1E293B"/>',
                        $c + $quietZone,
                        $r + $quietZone
                    );
                }
            }
        }

        $svg[] = '</svg>';

        return implode("\n", $svg);
    }

    /**
     * Generate data URI for embedding in <img> tag.
     */
    public function generateDataUri(string $text, int $size = 300): string
    {
        $svg = $this->generateSvg($text, $size);

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    /**
     * Encode string into boolean matrix representing standard QR Code.
     *
     * @return array<int, array<int, bool>>
     */
    protected function encodeToMatrix(string $text): array
    {
        $len = strlen($text);
        // Select Version: Version 3 (29x29, capacity up to 55 bytes in L) or Version 4 (33x33, up to 80 bytes in L)
        $version = $len <= 53 ? 3 : ($len <= 78 ? 4 : 5);
        $size = 17 + (4 * $version);

        $matrix = array_fill(0, $size, array_fill(0, $size, null));
        $reserved = array_fill(0, $size, array_fill(0, $size, false));

        // 1. Finder patterns
        $this->placeFinder($matrix, $reserved, 0, 0);
        $this->placeFinder($matrix, $reserved, $size - 7, 0);
        $this->placeFinder($matrix, $reserved, 0, $size - 7);

        // 2. Alignment pattern for Version >= 2
        if ($version >= 2) {
            $alignCoords = match ($version) {
                3 => [6, 22],
                4 => [6, 26],
                5 => [6, 30],
                default => [6, 22],
            };
            foreach ($alignCoords as $r) {
                foreach ($alignCoords as $c) {
                    if ($matrix[$r][$c] === null) {
                        $this->placeAlignment($matrix, $reserved, $r - 2, $c - 2);
                    }
                }
            }
        }

        // 3. Timing patterns
        for ($i = 8; $i < $size - 8; $i++) {
            $val = ($i % 2 === 0);
            if ($matrix[6][$i] === null) {
                $matrix[6][$i] = $val;
                $reserved[6][$i] = true;
            }
            if ($matrix[$i][6] === null) {
                $matrix[$i][6] = $val;
                $reserved[$i][6] = true;
            }
        }

        // 4. Dark module & format reservations
        $matrix[4 * $version + 9][8] = true;
        $reserved[4 * $version + 9][8] = true;

        for ($i = 0; $i < 9; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }
        for ($i = $size - 8; $i < $size; $i++) {
            $reserved[8][$i] = true;
            $reserved[$i][8] = true;
        }

        // 5. Encode data stream
        $dataCodewords = $this->createDataCodewords($text, $version);
        $allCodewords = $this->addErrorCorrection($dataCodewords, $version);

        // 6. Place data into matrix with zigzag layout
        $this->placeDataBits($matrix, $reserved, $allCodewords, $size);

        // 7. Apply standard mask (Pattern 0: (row + col) % 2 == 0)
        $this->applyMask($matrix, $reserved, $size);

        // 8. Place format info for Mask 0, Error Level L
        $this->placeFormatInfo($matrix, $size, 0);

        return $matrix;
    }

    protected function placeFinder(array &$matrix, array &$reserved, int $r, int $c): void
    {
        for ($row = -1; $row <= 7; $row++) {
            for ($col = -1; $col <= 7; $col++) {
                $currR = $r + $row;
                $currC = $c + $col;
                if ($currR >= 0 && $currR < count($matrix) && $currC >= 0 && $currC < count($matrix)) {
                    $isBlack = ($row >= 0 && $row <= 6 && ($col === 0 || $col === 6)) ||
                               ($col >= 0 && $col <= 6 && ($row === 0 || $row === 6)) ||
                               ($row >= 2 && $row <= 4 && $col >= 2 && $col <= 4);
                    $matrix[$currR][$currC] = $isBlack;
                    $reserved[$currR][$currC] = true;
                }
            }
        }
    }

    protected function placeAlignment(array &$matrix, array &$reserved, int $r, int $c): void
    {
        for ($row = 0; $row < 5; $row++) {
            for ($col = 0; $col < 5; $col++) {
                $isBlack = ($row === 0 || $row === 4 || $col === 0 || $col === 4 || ($row === 2 && $col === 2));
                $matrix[$r + $row][$c + $col] = $isBlack;
                $reserved[$r + $row][$c + $col] = true;
            }
        }
    }

    protected function createDataCodewords(string $text, int $version): array
    {
        $bits = '';
        // Byte mode indicator: 0100
        $bits .= '0100';
        // Character count indicator: 8 bits for byte mode in version 1-9
        $bits .= str_pad(decbin(strlen($text)), 8, '0', STR_PAD_LEFT);

        // Data bytes
        for ($i = 0; $i < strlen($text); $i++) {
            $bits .= str_pad(decbin(ord($text[$i])), 8, '0', STR_PAD_LEFT);
        }

        // Capacity in data codewords for Error Correction Level L
        $totalDataCodewords = match ($version) {
            3 => 55,
            4 => 80,
            default => 108,
        };
        $totalDataBits = $totalDataCodewords * 8;

        // Terminator
        $bits .= '0000';
        if (strlen($bits) > $totalDataBits) {
            $bits = substr($bits, 0, $totalDataBits);
        }

        // Align to 8 bits
        while (strlen($bits) % 8 !== 0) {
            $bits .= '0';
        }

        // Pad bytes
        $padBytes = ['11101100', '00010001'];
        $padIdx = 0;
        while (strlen($bits) < $totalDataBits) {
            $bits .= $padBytes[$padIdx % 2];
            $padIdx++;
        }

        $codewords = [];
        for ($i = 0; $i < strlen($bits); $i += 8) {
            $codewords[] = bindec(substr($bits, $i, 8));
        }

        return $codewords;
    }

    protected function addErrorCorrection(array $dataCodewords, int $version): array
    {
        $ecCount = match ($version) {
            3 => 15,
            4 => 20,
            default => 26,
        };

        $generator = $this->getRsGenerator($ecCount);
        $msg = array_merge($dataCodewords, array_fill(0, $ecCount, 0));

        for ($i = 0; $i < count($dataCodewords); $i++) {
            $coef = $msg[$i];
            if ($coef !== 0) {
                for ($j = 0; $j < count($generator); $j++) {
                    $msg[$i + $j] ^= $this->gfMultiply($generator[$j], $coef);
                }
            }
        }

        $ecCodewords = array_slice($msg, count($dataCodewords));

        return array_merge($dataCodewords, $ecCodewords);
    }

    protected function placeDataBits(array &$matrix, array $reserved, array $codewords, int $size): void
    {
        $bits = '';
        foreach ($codewords as $cw) {
            $bits .= str_pad(decbin($cw), 8, '0', STR_PAD_LEFT);
        }

        $bitIdx = 0;
        $bitLen = strlen($bits);
        $col = $size - 1;
        $upwards = true;

        while ($col > 0) {
            if ($col === 6) {
                $col--;
            }

            for ($i = 0; $i < $size; $i++) {
                $row = $upwards ? ($size - 1 - $i) : $i;

                for ($cOffset = 0; $cOffset < 2; $cOffset++) {
                    $currCol = $col - $cOffset;
                    if (! $reserved[$row][$currCol]) {
                        $matrix[$row][$currCol] = ($bitIdx < $bitLen && $bits[$bitIdx] === '1');
                        $bitIdx++;
                    }
                }
            }

            $col -= 2;
            $upwards = ! $upwards;
        }
    }

    protected function applyMask(array &$matrix, array $reserved, int $size): void
    {
        for ($r = 0; $r < $size; $r++) {
            for ($c = 0; $c < $size; $c++) {
                if (! $reserved[$r][$c]) {
                    // Mask 0: (row + col) % 2 === 0
                    if (($r + $c) % 2 === 0) {
                        $matrix[$r][$c] = ! $matrix[$r][$c];
                    }
                }
            }
        }
    }

    protected function placeFormatInfo(array &$matrix, int $size, int $mask): void
    {
        // Format string for EC Level L, Mask 0 is 111011111000100 (BCH 15,5)
        $formatBits = '111011111000100';

        for ($i = 0; $i < 6; $i++) {
            $matrix[8][$i] = ($formatBits[$i] === '1');
        }
        $matrix[8][7] = ($formatBits[6] === '1');
        $matrix[8][8] = ($formatBits[7] === '1');
        $matrix[7][8] = ($formatBits[8] === '1');
        for ($i = 9; $i < 15; $i++) {
            $matrix[14 - $i][8] = ($formatBits[$i] === '1');
        }

        for ($i = 0; $i < 8; $i++) {
            $matrix[$size - 1 - $i][8] = ($formatBits[$i] === '1');
        }
        for ($i = 8; $i < 15; $i++) {
            $matrix[8][$size - 15 + $i] = ($formatBits[$i] === '1');
        }
    }

    protected function gfMultiply(int $x, int $y): int
    {
        if ($x === 0 || $y === 0) {
            return 0;
        }
        $logTable = $this->getGfLog();
        $expTable = $this->getGfExp();

        return $expTable[($logTable[$x] + $logTable[$y]) % 255];
    }

    protected function getGfExp(): array
    {
        static $exp = null;
        if ($exp === null) {
            $exp = array_fill(0, 512, 0);
            $x = 1;
            for ($i = 0; $i < 255; $i++) {
                $exp[$i] = $x;
                $exp[$i + 255] = $x;
                $x <<= 1;
                if ($x & 0x100) {
                    $x ^= 0x11D;
                }
            }
        }

        return $exp;
    }

    protected function getGfLog(): array
    {
        static $log = null;
        if ($log === null) {
            $log = array_fill(0, 256, 0);
            $exp = $this->getGfExp();
            for ($i = 0; $i < 255; $i++) {
                $log[$exp[$i]] = $i;
            }
        }

        return $log;
    }

    protected function getRsGenerator(int $degree): array
    {
        $gen = [1];
        $exp = $this->getGfExp();
        for ($i = 0; $i < $degree; $i++) {
            $next = array_fill(0, count($gen) + 1, 0);
            for ($j = 0; $j < count($gen); $j++) {
                $next[$j] ^= $gen[$j];
                $next[$j + 1] ^= $this->gfMultiply($gen[$j], $exp[$i]);
            }
            $gen = $next;
        }

        return $gen;
    }
}
