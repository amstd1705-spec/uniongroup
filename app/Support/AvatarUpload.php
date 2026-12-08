<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class AvatarUpload
{
    public const DIR = 'uploads/avatars';
    public const PROOF_DIR = 'uploads/proofs';
    public const PARTNER_DIR = 'uploads/partners';
    public const CMS_DIR = 'uploads/cms';
    public const COVER_DIR = 'uploads/covers';

    public static function store(UploadedFile $file, string $prefix = 'user'): string
    {
        return self::saveToDir($file, self::DIR, $prefix, ['jpg', 'jpeg', 'png', 'webp', 'gif'], 'jpg');
    }

    public static function storeProof(UploadedFile $file, string $prefix = 'proof'): string
    {
        return self::saveToDir($file, self::PROOF_DIR, $prefix, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], 'jpg');
    }

    public static function storePartnerLogo(UploadedFile $file, string $prefix = 'partner'): string
    {
        return self::saveToDir($file, self::PARTNER_DIR, $prefix, ['jpg', 'jpeg', 'png', 'webp', 'svg'], 'png');
    }

    public static function storeCmsMedia(UploadedFile $file, string $prefix = 'cms'): string
    {
        return self::saveToDir($file, self::CMS_DIR, $prefix, ['jpg', 'jpeg', 'png', 'webp', 'svg'], 'png');
    }

    public static function storePublicationCover(UploadedFile $file, string $prefix = 'cover'): string
    {
        return self::saveToDir($file, self::COVER_DIR, $prefix, ['jpg', 'jpeg', 'png', 'webp', 'svg'], 'jpg');
    }

    public static function delete(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }
        if (
            ! str_starts_with($relativePath, self::DIR . '/')
            && ! str_starts_with($relativePath, self::PROOF_DIR . '/')
            && ! str_starts_with($relativePath, self::PARTNER_DIR . '/')
            && ! str_starts_with($relativePath, self::CMS_DIR . '/')
            && ! str_starts_with($relativePath, self::COVER_DIR . '/')
        ) {
            return;
        }

        $full = public_path($relativePath);
        if (is_file($full)) {
            @unlink($full);
        }
    }

    /**
     * @param  list<string>  $allowedExtensions
     */
    private static function saveToDir(UploadedFile $file, string $dir, string $prefix, array $allowedExtensions, string $fallbackExt): string
    {
        $targetDir = public_path($dir);
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: $fallbackExt);
        if (! in_array($ext, $allowedExtensions, true)) {
            $ext = $fallbackExt;
        }

        $filename = Str::slug($prefix) . '-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(6)) . '.' . $ext;
        $destination = $targetDir . DIRECTORY_SEPARATOR . $filename;

        $bytes = @file_get_contents($file->getPathname());
        if ($bytes !== false) {
            file_put_contents($destination, $bytes);
        } else {
            $file->move($targetDir, $filename);
        }

        return $dir . '/' . $filename;
    }
}
