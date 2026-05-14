<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Typography\FontFactory;

class TemplateRendererService
{
    private ImageManager $manager;

    private const DIMS = [
        'story' => ['w' => 1080, 'h' => 1920],
        'feed'  => ['w' => 1080, 'h' => 1080],
    ];

    // Branding bar height at bottom
    private const BRAND_BAR_H = 140;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    public function render(array $copy, string $backgroundPath, string $format = 'feed'): string
    {
        $dims = self::DIMS[$format] ?? self::DIMS['feed'];
        $w    = $dims['w'];
        $h    = $dims['h'];

        // value no truncado — puede ser contenido comparativo multilínea
        $copy['hook']  = $this->truncateWords($copy['hook']  ?? '', 8);

        $bgPath = $this->resolveBackground($backgroundPath, $format);
        $image  = $this->manager->read($bgPath)->cover($w, $h);
        $gd     = $image->core()->native();

        $this->drawVignette($gd, $w, $h);

        $brandBarTop = $h - self::BRAND_BAR_H;
        $cardTop     = $format === 'story' ? (int)($h * 0.54) : (int)($h * 0.40);
        $cardBottom  = $brandBarTop - 1;

        $this->drawContentCard($gd, $w, $cardTop, $cardBottom);

        $fontBold    = public_path('fonts/Inter-Bold.ttf');
        $fontRegular = public_path('fonts/Inter-Regular.ttf');
        $hasBold     = file_exists($fontBold)    && filesize($fontBold)    > 50000;
        $hasRegular  = file_exists($fontRegular) && filesize($fontRegular) > 50000;

        $isStory   = $format === 'story';
        $pad       = 56;
        $hookSize  = $isStory ? 70 : 62;
        $valueSize = $isStory ? 32 : 28;
        $ctaSize   = $isStory ? 26 : 22;

        $hookY  = $cardTop + $pad;
        $divY   = $hookY + $hookSize * 2 + 14;
        $valueY = $divY + 26;

        // Hook: shadow pass first, then main text on top
        $image->text($copy['hook'], $pad + 3, $hookY + 3, function (FontFactory $f) use ($hookSize, $hasBold, $fontBold, $w, $pad) {
            if ($hasBold) $f->filename($fontBold);
            $f->size($hookSize);
            $f->color('060818');
            $f->align('left');
            $f->valign('top');
            $f->wrap($w - $pad * 2);
        });
        $image->text($copy['hook'], $pad, $hookY, function (FontFactory $f) use ($hookSize, $hasBold, $fontBold, $w, $pad) {
            if ($hasBold) $f->filename($fontBold);
            $f->size($hookSize);
            $f->color('ffffff');
            $f->align('left');
            $f->valign('top');
            $f->wrap($w - $pad * 2);
        });

        // Divider under hook
        $this->drawDivider($gd, $pad, $divY, $w - $pad);

        // Value — comparison text, supports line breaks
        $valueText = $this->replaceEmojis($copy['value']);
        $image->text($valueText, $pad, $valueY, function (FontFactory $f) use ($valueSize, $hasRegular, $fontRegular, $w, $pad) {
            if ($hasRegular) $f->filename($fontRegular);
            $f->size($valueSize);
            $f->color('dde8ff');
            $f->align('left');
            $f->valign('top');
            $f->wrap($w - $pad * 2);
            $f->lineHeight(1.7);
        });

        // CTA at fixed distance from branding bar
        if (!empty($copy['cta'])) {
            $ctaY    = $brandBarTop - 88;
            $ctaText = '> ' . $this->replaceEmojis($copy['cta']);
            $image->text($ctaText, $pad, $ctaY, function (FontFactory $f) use ($ctaSize, $hasBold, $fontBold) {
                if ($hasBold) $f->filename($fontBold);
                $f->size($ctaSize);
                $f->color('5588ee');
                $f->align('left');
                $f->valign('top');
            });
            $this->drawDivider($gd, $pad, $ctaY + $ctaSize + 10, $pad + 240);
        }

        // Top bar
        $this->drawTopBar($gd, $image, $w, $hasRegular, $fontRegular);

        // Branding bar (bottom) — logo grande + datos contacto
        $this->drawBrandingBar($gd, $image, $w, $h, $brandBarTop, $hasBold, $hasRegular, $fontBold, $fontRegular);

        $filename = 'assets/post_' . uniqid() . '.jpg';
        Storage::disk('public')->put($filename, $image->toJpeg(92)->toString());

        return $filename;
    }

    // ─── Drawing helpers ──────────────────────────────────────────────────────

    private function drawVignette(\GdImage $gd, int $w, int $h): void
    {
        imagealphablending($gd, true);

        // Top subtle vignette
        for ($y = 0; $y < (int)($h * 0.18); $y++) {
            $a = (int)(60 * (1 - $y / ($h * 0.18)));
            $c = imagecolorallocatealpha($gd, 0, 0, 0, 127 - $a);
            imagefilledrectangle($gd, 0, $y, $w - 1, $y, $c);
            imagecolordeallocate($gd, $c);
        }

        // Bottom fade into card area
        $fadeStart = (int)($h * 0.52);
        $brandTop  = $h - self::BRAND_BAR_H;
        for ($y = $fadeStart; $y < $brandTop; $y++) {
            $p = ($y - $fadeStart) / ($brandTop - $fadeStart);
            $a = (int)(127 * min($p * 1.3, 1.0));
            $c = imagecolorallocatealpha($gd, 5, 5, 18, 127 - $a);
            imagefilledrectangle($gd, 0, $y, $w - 1, $y, $c);
            imagecolordeallocate($gd, $c);
        }
    }

    private function drawContentCard(\GdImage $gd, int $w, int $cardTop, int $cardBottom): void
    {
        imagealphablending($gd, true);

        // Multi-band gradient: more transparent at top → denser at bottom
        $height = $cardBottom - $cardTop;
        $steps  = 14;
        for ($i = 0; $i < $steps; $i++) {
            $y1    = $cardTop + (int)($i / $steps * $height);
            $y2    = $cardTop + (int)(($i + 1) / $steps * $height);
            $alpha = (int)(105 - ($i / $steps) * 80); // 105→25
            $c     = imagecolorallocatealpha($gd, 5, 6, 22, $alpha);
            imagefilledrectangle($gd, 0, $y1, $w - 1, $y2, $c);
            imagecolordeallocate($gd, $c);
        }

        // Blue accent line at top of card
        $accent = imagecolorallocate($gd, 0, 113, 227);
        imagefilledrectangle($gd, 0, $cardTop, $w - 1, $cardTop + 4, $accent);
        imagecolordeallocate($gd, $accent);

        // Left blue accent bar
        imagefilledrectangle($gd, 0, $cardTop + 4, 5, $cardBottom, $accent);
        imagecolordeallocate($gd, $accent);
    }

    private function drawBrandingBar(\GdImage $gd, $image, int $w, int $h, int $barTop, bool $hasBold, bool $hasRegular, string $fontBold, string $fontRegular): void
    {
        imagealphablending($gd, true);

        $bg = imagecolorallocate($gd, 5, 5, 18);
        imagefilledrectangle($gd, 0, $barTop, $w - 1, $h - 1, $bg);
        imagecolordeallocate($gd, $bg);

        $accent = imagecolorallocate($gd, 0, 113, 227);
        imagefilledrectangle($gd, 0, $barTop, $w - 1, $barTop + 3, $accent);
        imagecolordeallocate($gd, $accent);

        $iconSize = 28;
        $leftPad  = 44;
        $textX    = $leftPad + $iconSize + 12;
        $row1Y    = $barTop + 14;
        $row2Y    = $row1Y + 56;

        $this->drawInstagramIcon($gd, $leftPad, $row1Y, $iconSize, [255, 255, 255]);
        $image->text('Instagram: @gastontechok', $textX, $row1Y + 4, function (FontFactory $f) use ($hasBold, $fontBold) {
            if ($hasBold) $f->filename($fontBold);
            $f->size(28);
            $f->color('ffffff');
            $f->align('left');
            $f->valign('top');
        });

        $this->drawPhoneIcon($gd, $leftPad, $row2Y, $iconSize, [160, 160, 200]);
        $image->text('Celular: 3815616132', $textX, $row2Y + 4, function (FontFactory $f) use ($hasRegular, $fontRegular) {
            if ($hasRegular) $f->filename($fontRegular);
            $f->size(26);
            $f->color('a0a0c8');
            $f->align('left');
            $f->valign('top');
        });

        $logoPath = public_path('images/logo.png');
        if (file_exists($logoPath) && filesize($logoPath) > 100) {
            try {
                $logo = $this->manager->read($logoPath)->scale(height: 112);
                $image->place($logo, 'bottom-right', 32, 14);
            } catch (\Throwable $e) {
                // silent
            }
        }
    }

    private function drawInstagramIcon(\GdImage $gd, int $x, int $y, int $size, array $rgb): void
    {
        $color = imagecolorallocate($gd, $rgb[0], $rgb[1], $rgb[2]);
        $t     = max(2, (int)round($size / 11));
        $r     = (int)round($size * 0.22);
        $s     = $size - 1;

        for ($i = 0; $i < $t; $i++) {
            $xi = $x + $i; $yi = $y + $i; $si = $s - $i * 2; $ri = max(1, $r - $i);
            imageline($gd, $xi + $ri, $yi,       $xi + $si - $ri, $yi,       $color);
            imageline($gd, $xi + $ri, $yi + $si, $xi + $si - $ri, $yi + $si, $color);
            imageline($gd, $xi,       $yi + $ri, $xi,       $yi + $si - $ri, $color);
            imageline($gd, $xi + $si, $yi + $ri, $xi + $si, $yi + $si - $ri, $color);
            imagearc($gd, $xi + $ri,       $yi + $ri,       $ri * 2, $ri * 2, 180, 270, $color);
            imagearc($gd, $xi + $si - $ri, $yi + $ri,       $ri * 2, $ri * 2, 270, 360, $color);
            imagearc($gd, $xi + $ri,       $yi + $si - $ri, $ri * 2, $ri * 2,  90, 180, $color);
            imagearc($gd, $xi + $si - $ri, $yi + $si - $ri, $ri * 2, $ri * 2,   0,  90, $color);
        }

        $cx = $x + (int)($size / 2);
        $cy = $y + (int)($size / 2);
        $cr = (int)round($size * 0.27);
        for ($i = 0; $i < $t; $i++) {
            imageellipse($gd, $cx, $cy, ($cr - $i) * 2, ($cr - $i) * 2, $color);
        }

        $dotX = $x + (int)round($size * 0.73);
        $dotY = $y + (int)round($size * 0.22);
        imagefilledellipse($gd, $dotX, $dotY, $t + 2, $t + 2, $color);

        imagecolordeallocate($gd, $color);
    }

    private function drawPhoneIcon(\GdImage $gd, int $x, int $y, int $size, array $rgb): void
    {
        $color = imagecolorallocate($gd, $rgb[0], $rgb[1], $rgb[2]);
        $t     = max(2, (int)round($size / 11));
        $pw    = (int)round($size * 0.58);
        $ph    = $size;
        $px    = $x + (int)(($size - $pw) / 2);
        $py    = $y;
        $r     = (int)round($pw * 0.22);

        for ($i = 0; $i < $t; $i++) {
            $pxi = $px + $i; $pyi = $py + $i;
            $pwi = $pw - $i * 2 - 1; $phi = $ph - $i * 2 - 1;
            $ri  = max(1, $r - $i);
            imageline($gd, $pxi + $ri,        $pyi,              $pxi + $pwi - $ri, $pyi,              $color);
            imageline($gd, $pxi + $ri,        $pyi + $phi,       $pxi + $pwi - $ri, $pyi + $phi,       $color);
            imageline($gd, $pxi,              $pyi + $ri,        $pxi,              $pyi + $phi - $ri, $color);
            imageline($gd, $pxi + $pwi,       $pyi + $ri,        $pxi + $pwi,       $pyi + $phi - $ri, $color);
            imagearc($gd, $pxi + $ri,        $pyi + $ri,        $ri * 2, $ri * 2, 180, 270, $color);
            imagearc($gd, $pxi + $pwi - $ri, $pyi + $ri,        $ri * 2, $ri * 2, 270, 360, $color);
            imagearc($gd, $pxi + $ri,        $pyi + $phi - $ri, $ri * 2, $ri * 2,  90, 180, $color);
            imagearc($gd, $pxi + $pwi - $ri, $pyi + $phi - $ri, $ri * 2, $ri * 2,   0,  90, $color);
        }

        $spW = (int)round($pw * 0.32);
        imageline($gd, $px + (int)(($pw - $spW) / 2), $py + (int)round($ph * 0.1),
                       $px + (int)(($pw + $spW) / 2), $py + (int)round($ph * 0.1), $color);

        $btnR = max(2, (int)round($pw * 0.1));
        imageellipse($gd, $px + (int)($pw / 2), $py + $ph - (int)round($ph * 0.1), $btnR * 2, $btnR * 2, $color);

        imagecolordeallocate($gd, $color);
    }

    private function drawTopBar(\GdImage $gd, $image, int $w, bool $hasRegular, string $fontRegular): void
    {
        imagealphablending($gd, true);
        $bar = imagecolorallocatealpha($gd, 0, 0, 0, 75);
        imagefilledrectangle($gd, 0, 0, $w - 1, 80, $bar);
        imagecolordeallocate($gd, $bar);

        $image->text('@gastontechok', 40, 24, function (FontFactory $f) use ($hasRegular, $fontRegular) {
            if ($hasRegular) $f->filename($fontRegular);
            $f->size(26);
            $f->color('ffffff');
            $f->align('left');
            $f->valign('top');
        });
    }

    private function drawDivider(\GdImage $gd, int $x1, int $y, int $x2): void
    {
        imagealphablending($gd, true);

        // Main 4px line, semi-transparent blue
        $line = imagecolorallocatealpha($gd, 0, 113, 227, 52);
        imagefilledrectangle($gd, $x1 + 18, $y, $x2, $y + 3, $line);
        imagecolordeallocate($gd, $line);

        // Glowing dot at start
        $dot = imagecolorallocatealpha($gd, 0, 113, 227, 10);
        imagefilledellipse($gd, $x1 + 7, $y + 1, 18, 18, $dot);
        imagecolordeallocate($gd, $dot);

        $dotInner = imagecolorallocatealpha($gd, 0, 160, 255, 30);
        imagefilledellipse($gd, $x1 + 7, $y + 1, 9, 9, $dotInner);
        imagecolordeallocate($gd, $dotInner);
    }

    // ─── Utilities ────────────────────────────────────────────────────────────

    private function replaceEmojis(string $text): string
    {
        $map = [
            '✅' => '+', '❌' => '-', '💡' => '>', '⚡' => '!',
            '🔥' => '!', '💻' => '', '🎮' => '', '📈' => '',
            '🖥️' => '', '🖥' => '', '⌨️' => '', '🖱️' => '',
        ];
        return str_replace(array_keys($map), array_values($map), $text);
    }

    private function truncateWords(string $text, int $max): string
    {
        $words = preg_split('/\s+/', trim($text), -1, PREG_SPLIT_NO_EMPTY);
        if (count($words) <= $max) return $text;
        return implode(' ', array_slice($words, 0, $max)) . '…';
    }

    private function resolveBackground(string $path, string $format): string
    {
        if (str_starts_with($path, 'images/')) {
            return public_path($path);
        }
        $storagePath = Storage::disk('public')->path($path);
        if (file_exists($storagePath) && filesize($storagePath) > 1000) {
            return $storagePath;
        }
        return public_path("images/fallback-bg-{$format}.jpg");
    }
}
