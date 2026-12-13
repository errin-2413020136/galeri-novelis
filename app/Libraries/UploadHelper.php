<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class UploadHelper
{
    /**
     * Pindahkan file gambar baru ke public/uploads/{subDir} dan hapus file lama jika bukan default.
     */
    public static function replaceImage(
        UploadedFile $file,
        string $subDir,
        ?string $oldFilename = null,
        string $defaultFilename = ''
    ): string {
        $targetDir = FCPATH . 'uploads/' . trim($subDir, '/');
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);

        self::deleteImage($oldFilename, $subDir, $defaultFilename);

        return $newName;
    }

    /**
     * Hapus file gambar dari public/uploads/{subDir} kecuali file default atau kosong.
     */
    public static function deleteImage(?string $filename, string $subDir, string $defaultFilename = ''): void
    {
        if (empty($filename) || $filename === $defaultFilename) {
            return;
        }

        $path = FCPATH . 'uploads/' . trim($subDir, '/') . '/' . $filename;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
