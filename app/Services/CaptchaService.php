<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class CaptchaService
{
    /**
     * Generate a new Math CAPTCHA.
     * Returns an array with the question and stores the answer in session.
     */
    public static function generateMath(): array
    {
        $num1 = rand(1, 10);
        $num2 = rand(1, 10);
        $operators = ['+', '-'];
        $operator = $operators[array_rand($operators)];

        if ($operator === '-') {
            // Ensure positive result
            if ($num1 < $num2) {
                $temp = $num1;
                $num1 = $num2;
                $num2 = $temp;
            }
            $answer = $num1 - $num2;
        } else {
            $answer = $num1 + $num2;
        }

        $question = "{$num1} {$operator} {$num2} = ?";
        
        // Store answer in session (hashed or plaintext since it's server-side session)
        Session::put('captcha_math_answer', (string) $answer);

        return [
            'question' => $question,
        ];
    }

    /**
     * Validate the math CAPTCHA input.
     */
    public static function validateMath(?string $input): bool
    {
        if (is_null($input)) {
            return false;
        }

        $answer = Session::pull('captcha_math_answer'); // pulls and forgets to prevent replay

        return trim($input) === (string) $answer;
    }

    /**
     * Generate a new Image CAPTCHA as a base64 encoded string.
     * Returns the base64 image data and stores the answer in session.
     */
    public static function generateImage(int $width = 200, int $height = 55): string
    {
        // 1. Create a random clear code from 100% unambiguous uppercase characters
        $characters = '23456789ABCDEFHKMNPQRSTWXYZ';
        $code = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }

        Session::put('captcha_image_code', strtolower($code));

        // 2. Create GD image
        $image = imagecreatetruecolor($width, $height);
        
        // Pure White background
        $bg = imagecolorallocate($image, 255, 255, 255);
        imagefilledrectangle($image, 0, 0, $width, $height, $bg);

        // Subtle background grid
        $gridColor = imagecolorallocate($image, 238, 242, 246);
        for ($x = 25; $x < $width; $x += 30) {
            imageline($image, $x, 0, $x, $height, $gridColor);
        }
        for ($y = 15; $y < $height; $y += 15) {
            imageline($image, 0, $y, $width, $y, $gridColor);
        }

        // Distinct, high-contrast dark text colors
        $textColors = [
            imagecolorallocate($image, 15, 23, 42),    // Dark Slate
            imagecolorallocate($image, 30, 58, 138),   // Dark Blue
            imagecolorallocate($image, 6, 78, 59),     // Dark Emerald
            imagecolorallocate($image, 136, 19, 55),   // Dark Rose
            imagecolorallocate($image, 67, 56, 202),   // Dark Indigo
        ];

        $fontPath = storage_path('app/fonts/arialbd.ttf');
        $useTtf = function_exists('imagettftext') && file_exists($fontPath);

        // Draw 5 LARGE, BOLD, CRYSTAL-CLEAR characters
        $charWidth = ($width - 25) / 5;
        for ($i = 0; $i < strlen($code); $i++) {
            $char = $code[$i];
            $color = $textColors[$i % count($textColors)];
            
            if ($useTtf) {
                $fontSize = 22; // 22pt LARGE BOLD TTF FONT
                $angle = rand(-5, 5);
                $x = (int) (12 + ($i * $charWidth) + rand(-1, 1));
                $y = (int) ($height - 15 + rand(-2, 2));
                imagettftext($image, $fontSize, $angle, $x, $y, $color, $fontPath, $char);
            } else {
                // High-visibility fallback
                $x = (int) (15 + ($i * $charWidth));
                $y = 16;
                imagechar($image, 5, $x, $y, $char, $color);
                imagechar($image, 5, $x + 1, $y, $char, $color);
            }
        }

        // Subtle background wave line
        $waveColor = imagecolorallocate($image, 203, 213, 225);
        imageline($image, 0, rand(10, 20), $width, rand(35, 45), $waveColor);

        // Outer border
        $borderColor = imagecolorallocate($image, 203, 213, 225);
        imagerectangle($image, 0, 0, $width - 1, $height - 1, $borderColor);

        // 3. Output as base64
        ob_start();
        imagepng($image);
        $imageData = ob_get_clean();
        imagedestroy($image);

        return 'data:image/png;base64,' . base64_encode($imageData);
    }

    /**
     * Validate the image CAPTCHA input.
     */
    public static function validateImage(?string $input): bool
    {
        if (is_null($input)) {
            return false;
        }

        $code = Session::pull('captcha_image_code'); // pulls and forgets to prevent replay

        return strtolower(trim($input)) === (string) $code;
    }

    /**
     * Generate a secure Slider Puzzle CAPTCHA using PHP GD.
     * Cuts a jigsaw piece at a random (X, Y) coordinate, stores X in session,
     * and returns the cutout background + puzzle piece as base64 PNGs.
     */
    public static function generateSliderPuzzle(int $width = 320, int $height = 150): array
    {
        $pieceBase = 40;
        $tabRadius = 7;
        $boxSize   = $pieceBase + ($tabRadius * 2); // 54x54 bounding box

        // Safe random target coordinates (away from left start & right edge)
        $targetX = random_int(95, $width - $boxSize - 18);
        $targetY = random_int(22, $height - $boxSize - 14);

        Session::put('captcha_slider_puzzle', [
            'x'          => $targetX,
            'y'          => $targetY,
            'created_at' => now()->timestamp,
        ]);

        // 1. Create rich procedural background canvas
        $bg = imagecreatetruecolor($width, $height);
        imagesavealpha($bg, true);

        $palettes = [
            [[15, 23, 42], [30, 64, 175], [14, 165, 233], [56, 189, 248]],   // Deep Blue -> Sky
            [[6, 78, 59], [5, 150, 105], [20, 184, 166], [94, 234, 212]],    // Emerald -> Teal
            [[49, 46, 129], [109, 40, 217], [217, 70, 239], [244, 114, 182]], // Indigo -> Fuchsia
            [[30, 41, 59], [180, 83, 9], [245, 158, 11], [253, 224, 71]],    // Slate -> Amber Gold
        ];
        $pal = $palettes[array_rand($palettes)];

        // Vertical + subtle horizontal gradient
        for ($y = 0; $y < $height; $y++) {
            $t = $y / ($height - 1);
            $r = (int) ($pal[0][0] * (1 - $t) + $pal[1][0] * $t);
            $g = (int) ($pal[0][1] * (1 - $t) + $pal[1][1] * $t);
            $b = (int) ($pal[0][2] * (1 - $t) + $pal[1][2] * $t);
            $col = imagecolorallocate($bg, $r, $g, $b);
            imageline($bg, 0, $y, $width - 1, $y, $col);
        }

        // Layered decorative waves / hills for strong visual alignment cues
        imagealphablending($bg, true);
        $wave1 = imagecolorallocatealpha($bg, $pal[2][0], $pal[2][1], $pal[2][2], 55);
        $wave2 = imagecolorallocatealpha($bg, $pal[3][0], $pal[3][1], $pal[3][2], 70);
        $phase1 = random_int(0, 100) / 20.0;
        $phase2 = random_int(0, 100) / 20.0;

        for ($x = 0; $x < $width; $x++) {
            $h1 = (int) ($height * 0.58 + sin($x / 32.0 + $phase1) * 18);
            imageline($bg, $x, $h1, $x, $height - 1, $wave1);

            $h2 = (int) ($height * 0.74 + cos($x / 24.0 + $phase2) * 14);
            imageline($bg, $x, $h2, $x, $height - 1, $wave2);
        }

        // Random geometric circles & lines so every pixel region is distinct
        for ($i = 0; $i < 8; $i++) {
            $c = imagecolorallocatealpha(
                $bg,
                random_int(140, 255),
                random_int(140, 255),
                random_int(140, 255),
                random_int(85, 110)
            );
            $cx = random_int(15, $width - 15);
            $cy = random_int(15, $height - 15);
            $d  = random_int(18, 46);
            imagefilledellipse($bg, $cx, $cy, $d, $d, $c);
        }

        $gridCol = imagecolorallocatealpha($bg, 255, 255, 255, 112);
        for ($gx = 20; $gx < $width; $gx += 28) {
            imageline($bg, $gx, 0, $gx, $height, $gridCol);
        }
        for ($gy = 20; $gy < $height; $gy += 28) {
            imageline($bg, 0, $gy, $width, $gy, $gridCol);
        }

        // 2. Build jigsaw piece (54x54 transparent canvas) & cutout hole on bg
        $piece = imagecreatetruecolor($boxSize, $boxSize);
        imagealphablending($piece, false);
        imagesavealpha($piece, true);
        $transparent = imagecolorallocatealpha($piece, 0, 0, 0, 127);
        imagefilledrectangle($piece, 0, 0, $boxSize - 1, $boxSize - 1, $transparent);

        $isInsidePiece = function (int $px, int $py) use ($pieceBase, $tabRadius): bool {
            // Core square offset by $tabRadius on top & left
            $sqLeft   = $tabRadius;
            $sqTop    = $tabRadius;
            $sqRight  = $tabRadius + $pieceBase - 1;
            $sqBottom = $tabRadius + $pieceBase - 1;

            if ($px >= $sqLeft && $px <= $sqRight && $py >= $sqTop && $py <= $sqBottom) {
                return true;
            }

            // Top tab
            $topCx = $sqLeft + ($pieceBase / 2);
            $topCy = $sqTop;
            if ((($px - $topCx) ** 2 + ($py - $topCy) ** 2) <= ($tabRadius ** 2)) {
                return true;
            }

            // Right tab
            $rightCx = $sqRight;
            $rightCy = $sqTop + ($pieceBase / 2);
            if ((($px - $rightCx) ** 2 + ($py - $rightCy) ** 2) <= ($tabRadius ** 2)) {
                return true;
            }

            return false;
        };

        $holeFill   = imagecolorallocatealpha($bg, 10, 15, 28, 35);
        $borderGlow = imagecolorallocatealpha($bg, 255, 255, 255, 25);
        $pieceEdge  = imagecolorallocatealpha($piece, 255, 255, 255, 10);

        for ($py = 0; $py < $boxSize; $py++) {
            for ($px = 0; $px < $boxSize; $px++) {
                if (!$isInsidePiece($px, $py)) {
                    continue;
                }

                $srcX = $targetX + $px;
                $srcY = $targetY + $py;
                if ($srcX < 0 || $srcX >= $width || $srcY < 0 || $srcY >= $height) {
                    continue;
                }

                $isEdge = !$isInsidePiece($px - 1, $py)
                    || !$isInsidePiece($px + 1, $py)
                    || !$isInsidePiece($px, $py - 1)
                    || !$isInsidePiece($px, $py + 1);

                // Copy original pixel to puzzle piece
                $rgb = imagecolorat($bg, $srcX, $srcY);
                if ($isEdge) {
                    imagesetpixel($piece, $px, $py, $pieceEdge);
                    imagesetpixel($bg, $srcX, $srcY, $borderGlow);
                } else {
                    imagesetpixel($piece, $px, $py, $rgb);
                    imagesetpixel($bg, $srcX, $srcY, $holeFill);
                }
            }
        }

        // Encode both images as base64 PNG
        ob_start();
        imagepng($bg);
        $bgData = ob_get_clean();
        imagedestroy($bg);

        ob_start();
        imagepng($piece);
        $pieceData = ob_get_clean();
        imagedestroy($piece);

        return [
            'bgImage'      => 'data:image/png;base64,' . base64_encode($bgData),
            'pieceImage'   => 'data:image/png;base64,' . base64_encode($pieceData),
            'y'            => $targetY,
            'width'        => $width,
            'height'       => $height,
            'pieceBoxSize' => $boxSize,
        ];
    }

    /**
     * Validate Slider Puzzle CAPTCHA coordinates and human interaction telemetry.
     * Immediately deletes the session puzzle state to prevent replay attacks.
     */
    public static function validateSliderPuzzle(
        ?int $submittedX,
        ?int $durationMs,
        ?int $trailCount,
        int $tolerance = 5
    ): bool {
        $stored = Session::pull('captcha_slider_puzzle');

        if (!is_array($stored) || !isset($stored['x'], $stored['created_at'])) {
            return false;
        }

        // Reject expired puzzle (> 10 minutes)
        if ((now()->timestamp - (int) $stored['created_at']) > 600) {
            return false;
        }

        // Reject missing or bot-like instant/zero-trail submissions
        if ($submittedX === null || $durationMs === null || $trailCount === null) {
            return false;
        }

        if ($durationMs < 100 || $durationMs > 300000 || $trailCount < 3) {
            return false;
        }

        return abs($submittedX - (int) $stored['x']) <= $tolerance;
    }
}
