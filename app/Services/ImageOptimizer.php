<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class ImageOptimizer
{
    /**
     * Optimasi dan simpan file gambar yang diunggah.
     * Mendukung GD (bawaan PHP di server produksi/cPanel/VPS)
     * dan fallback PowerShell/System.Drawing jika berjalan di environment Windows lokal tanpa GD.
     *
     * @param UploadedFile|string $file
     * @param string $destinationPath Path fisik lengkap file tujuan
     * @param int $maxWidth Lebar maksimal (default 1200px)
     * @param int $maxHeight Tinggi maksimal (default 1200px)
     * @param int $quality Kualitas kompresi JPG/WEBP (default 80)
     * @return bool
     */
    public static function optimizeAndSave(
        UploadedFile|string $file,
        string $destinationPath,
        int $maxWidth = 1200,
        int $maxHeight = 1200,
        int $quality = 80
    ): bool {
        $sourcePath = $file instanceof UploadedFile ? $file->getRealPath() : $file;

        if (!$sourcePath || !file_exists($sourcePath)) {
            return false;
        }

        $dir = dirname($destinationPath);
        if (!file_exists($dir)) {
            @mkdir($dir, 0777, true);
        }

        // Cek ekstensi file (SVG tidak perlu di-resize, langsung salin)
        $ext = strtolower(pathinfo($destinationPath, PATHINFO_EXTENSION));
        if ($ext === 'svg') {
            return @copy($sourcePath, $destinationPath);
        }

        // 1. Prioritas Utama: Menggunakan PHP GD extension (Standar di hosting/server)
        if (extension_loaded('gd')) {
            $gdSaved = self::resizeWithGd($sourcePath, $destinationPath, $maxWidth, $maxHeight, $quality);
            if ($gdSaved && file_exists($destinationPath) && filesize($destinationPath) > 0) {
                return true;
            }
        }

        // 2. Fallback untuk Windows lokal (XAMPP jika GD belum aktif atau gagal)
        if (PHP_OS_FAMILY === 'Windows') {
            $winOptimized = self::resizeWithWindowsPowerShell($sourcePath, $destinationPath, $maxWidth, $maxHeight, $quality);
            if ($winOptimized && file_exists($destinationPath) && filesize($destinationPath) > 0) {
                return true;
            }
        }

        // 3. Fallback terakhir jika resize gagal (tetap salin file asli agar upload tidak gagal)
        return @copy($sourcePath, $destinationPath);
    }

    /**
     * Resize & kompresi menggunakan GD
     */
    protected static function resizeWithGd(
        string $sourcePath,
        string $destinationPath,
        int $maxWidth,
        int $maxHeight,
        int $quality
    ): bool {
        $info = @getimagesize($sourcePath);
        if (!$info) {
            return @copy($sourcePath, $destinationPath);
        }

        [$width, $height, $imageType] = $info;

        $ratio = min($maxWidth / $width, $maxHeight / $height);
        $newWidth = $ratio < 1 ? (int) round($width * $ratio) : $width;
        $newHeight = $ratio < 1 ? (int) round($height * $ratio) : $height;

        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $src = @imagecreatefromjpeg($sourcePath);
                break;
            case IMAGETYPE_PNG:
                $src = @imagecreatefrompng($sourcePath);
                break;
            case IMAGETYPE_WEBP:
                $src = function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false;
                break;
            default:
                return @copy($sourcePath, $destinationPath);
        }

        if (!$src) {
            return @copy($sourcePath, $destinationPath);
        }

        $dst = imagecreatetruecolor($newWidth, $newHeight);

        // Pertahankan transparansi PNG / WEBP
        if ($imageType === IMAGETYPE_PNG || $imageType === IMAGETYPE_WEBP) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
            imagefilledrectangle($dst, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $saved = false;
        $destExt = strtolower(pathinfo($destinationPath, PATHINFO_EXTENSION));

        if ($destExt === 'png' && $imageType === IMAGETYPE_PNG) {
            $pngQuality = (int) round((100 - $quality) / 10);
            $saved = imagepng($dst, $destinationPath, $pngQuality);
        } elseif ($destExt === 'webp' && function_exists('imagewebp')) {
            $saved = imagewebp($dst, $destinationPath, $quality);
        } else {
            $saved = imagejpeg($dst, $destinationPath, $quality);
        }

        imagedestroy($src);
        imagedestroy($dst);

        return $saved;
    }

    /**
     * Fallback resizing menggunakan .NET System.Drawing via PowerShell di Windows
     */
    protected static function resizeWithWindowsPowerShell(
        string $sourcePath,
        string $destinationPath,
        int $maxWidth,
        int $maxHeight,
        int $quality
    ): bool {
        $escapedSrc = str_replace("'", "''", $sourcePath);
        $escapedDst = str_replace("'", "''", $destinationPath);

        $psScript = <<<PS
Add-Type -AssemblyName System.Drawing
\$src = '{$escapedSrc}'
\$dst = '{$escapedDst}'
\$maxW = {$maxWidth}
\$maxH = {$maxHeight}
\$quality = {$quality}

if (Test-Path \$src) {
    \$bytes = [System.IO.File]::ReadAllBytes(\$src)
    \$ms = New-Object System.IO.MemoryStream(\$bytes, 0, \$bytes.Length)
    \$origImg = [System.Drawing.Image]::FromStream(\$ms)

    \$ratio = [Math]::Min(\$maxW / \$origImg.Width, \$maxH / \$origImg.Height)
    if (\$ratio -gt 1.0) { \$ratio = 1.0 }
    \$newW = [int][Math]::Max(1, [Math]::Round(\$origImg.Width * \$ratio))
    \$newH = [int][Math]::Max(1, [Math]::Round(\$origImg.Height * \$ratio))

    \$destImg = New-Object System.Drawing.Bitmap(\$newW, \$newH, [System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
    \$g = [System.Drawing.Graphics]::FromImage(\$destImg)
    \$g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
    \$g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
    \$g.PixelOffsetMode = [System.Drawing.Drawing2D.PixelOffsetMode]::HighQuality

    if (-not \$dst.EndsWith(".png", [System.StringComparison]::InvariantCultureIgnoreCase)) {
        \$g.Clear([System.Drawing.Color]::White)
    }

    \$g.DrawImage(\$origImg, 0, 0, \$newW, \$newH)

    \$origImg.Dispose()
    \$ms.Dispose()
    \$g.Dispose()

    if (Test-Path \$dst) { Remove-Item \$dst -Force }

    if (\$dst.EndsWith(".png", [System.StringComparison]::InvariantCultureIgnoreCase)) {
        \$destImg.Save(\$dst, [System.Drawing.Imaging.ImageFormat]::Png)
    } else {
        \$codec = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { \$_.MimeType -eq "image/jpeg" }
        \$params = New-Object System.Drawing.Imaging.EncoderParameters(1)
        \$params.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter([System.Drawing.Imaging.Encoder]::Quality, [long]\$quality)
        \$destImg.Save(\$dst, \$codec, \$params)
    }
    \$destImg.Dispose()
    Write-Output "OK"
}
PS;

        $encodedCommand = base64_encode(mb_convert_encoding($psScript, 'UTF-16LE', 'UTF-8'));
        $output = @shell_exec("powershell -NoProfile -NonInteractive -EncodedCommand {$encodedCommand} 2>&1");

        return str_contains((string) $output, 'OK');
    }
}
