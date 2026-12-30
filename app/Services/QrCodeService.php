<?php

declare(strict_types=1);

namespace App\Services;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeService
{
    public function generateSvgDataUri(string $payload): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel' => EccLevel::M,
            'outputBase64' => true,
            'scale' => 6,
            'addQuietzone' => true,
        ]);

        return (string) (new QRCode($options))->render($payload);
    }

    public function generatePngDataUri(string $payload): string
    {
        if (! extension_loaded('gd')) {
            return $this->generateSvgDataUri($payload);
        }

        $options = new QROptions([
            'outputInterface' => QRGdImagePNG::class,
            'eccLevel' => EccLevel::M,
            'outputBase64' => true,
            'scale' => 6,
            'addQuietzone' => true,
        ]);

        return (string) (new QRCode($options))->render($payload);
    }
}
