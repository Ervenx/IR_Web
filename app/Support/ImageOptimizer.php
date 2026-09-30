<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Perkecil foto upload ke sisi terpanjang MAX_EDGE px dan simpan sebagai WebP memakai GD
 * (ekstensi bawaan PHP, tanpa dependensi tambahan). Transparansi PNG/WebP dipertahankan,
 * orientasi EXIF foto JPEG dari kamera HP diluruskan.
 *
 * Mengembalikan null kalau tidak bisa diproses (GD/WebP tidak tersedia, format tidak dikenal,
 * gambar terlalu besar untuk memori); pemanggil lalu menyimpan file aslinya.
 */
class ImageOptimizer
{
    public const MAX_EDGE = 1200;

    public const QUALITY = 82;

    /** Batas piksel sumber (~24 MP) supaya decode GD tidak melebihi memory_limit. */
    public const MAX_SOURCE_PIXELS = 24_000_000;

    public static function toWebp(UploadedFile $file): ?string
    {
        if (! function_exists('imagewebp')) {
            return null;
        }

        $info = @getimagesize($file->getRealPath());
        if (! $info || $info[0] * $info[1] > self::MAX_SOURCE_PIXELS) {
            return null;
        }

        $source = match ($info[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($file->getRealPath()),
            IMAGETYPE_PNG => @imagecreatefrompng($file->getRealPath()),
            IMAGETYPE_WEBP => @imagecreatefromwebp($file->getRealPath()),
            default => false,
        };
        if (! $source) {
            return null;
        }

        if ($info[2] === IMAGETYPE_JPEG) {
            $source = self::applyExifOrientation($source, $file->getRealPath());
        }

        $image = self::resize($source);

        ob_start();
        $ok = imagewebp($image, null, self::QUALITY);
        $data = ob_get_clean();

        return $ok && $data !== '' ? $data : null;
    }

    private static function resize(GdImage $source): GdImage
    {
        $width = imagesx($source);
        $height = imagesy($source);
        $scale = min(1, self::MAX_EDGE / max($width, $height));

        $target = imagecreatetruecolor(max(1, (int) round($width * $scale)), max(1, (int) round($height * $scale)));
        imagealphablending($target, false);
        imagesavealpha($target, true);
        imagefill($target, 0, 0, imagecolorallocatealpha($target, 0, 0, 0, 127));
        imagecopyresampled($target, $source, 0, 0, 0, 0, imagesx($target), imagesy($target), $width, $height);

        return $target;
    }

    private static function applyExifOrientation(GdImage $image, string $path): GdImage
    {
        $orientation = function_exists('exif_read_data') ? (@exif_read_data($path)['Orientation'] ?? 1) : 1;

        return match ((int) $orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };
    }

    /** Nama file unik dengan ekstensi .webp di folder tujuan. */
    public static function path(string $folder): string
    {
        return trim($folder, '/').'/'.Str::random(40).'.webp';
    }
}
