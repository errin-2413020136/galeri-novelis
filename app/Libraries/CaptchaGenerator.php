<?php

namespace App\Libraries;

class CaptchaGenerator
{
    private const CHARSET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    /**
     * Hasilkan kode captcha acak sepanjang $length karakter.
     */
    public function generateCode(int $length = 5): string
    {
        $code  = '';
        $max   = strlen(self::CHARSET) - 1;

        for ($i = 0; $i < $length; $i++) {
            $code .= self::CHARSET[random_int(0, $max)];
        }

        return $code;
    }

    /**
     * Render gambar PNG untuk kode captcha menggunakan ekstensi GD.
     */
    public function renderPng(string $code): string
    {
        $width  = 190;
        $height = 56;
        $image  = imagecreatetruecolor($width, $height);

        $bgColor = imagecolorallocate($image, 248, 244, 236);
        imagefill($image, 0, 0, $bgColor);

        // Garis pengacak latar belakang
        for ($i = 0; $i < 6; $i++) {
            $lineColor = imagecolorallocate(
                $image,
                random_int(170, 215),
                random_int(160, 205),
                random_int(145, 195)
            );
            imageline(
                $image,
                random_int(0, $width),
                random_int(0, $height),
                random_int(0, $width),
                random_int(0, $height),
                $lineColor
            );
        }

        // Titik-titik noise halus
        for ($i = 0; $i < 120; $i++) {
            $dotColor = imagecolorallocate(
                $image,
                random_int(140, 200),
                random_int(140, 200),
                random_int(140, 200)
            );
            imagesetpixel($image, random_int(0, $width - 1), random_int(0, $height - 1), $dotColor);
        }

        // Gambar tiap karakter dengan skala 2x agar jelas tanpa butuh file .ttf eksternal
        $len   = strlen($code);
        $stepX = (int) (($width - 28) / max(1, $len));

        for ($i = 0; $i < $len; $i++) {
            $charImg = imagecreatetruecolor(12, 18);
            imagefill($charImg, 0, 0, imagecolorallocate($charImg, 248, 244, 236));
            imagecolortransparent($charImg, imagecolorallocate($charImg, 248, 244, 236));

            $textColor = imagecolorallocate(
                $charImg,
                random_int(20, 70),
                random_int(25, 65),
                random_int(30, 90)
            );
            imagestring($charImg, 5, 1, 1, $code[$i], $textColor);

            $destX = 16 + ($i * $stepX) + random_int(-2, 3);
            $destY = random_int(6, 14);
            imagecopyresized($image, $charImg, $destX, $destY, 0, 0, 24, 36, 12, 18);
            imagedestroy($charImg);
        }

        ob_start();
        imagepng($image);
        $pngData = ob_get_clean();
        imagedestroy($image);

        return $pngData ?: '';
    }
}
