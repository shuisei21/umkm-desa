<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Throwable;

class ImageCompressionService
{
    /**
     * Compress and resize an uploaded image, storing it on the public disk.
     */
    public function compressAndStore(
        UploadedFile $file,
        string $directory = 'uploads',
        int $maxWidth = 1200,
        int $quality = 78,
    ): string {
        $filename = Str::uuid()->toString().'.webp';
        $relativePath = trim($directory, '/').'/'.$filename;

        try {
            $image = Image::decode($file->getRealPath());
            $image->scaleDown(width: $maxWidth);
            $encoded = $image->encodeUsingMediaType('image/webp', quality: $quality);

            Storage::disk('public')->put($relativePath, (string) $encoded);

            return $relativePath;
        } catch (Throwable) {
            return $file->store($directory, 'public');
        }
    }

    /**
     * Compress an already-stored file on the public disk in place (converting to lightweight WebP).
     */
    public function compressStoredPath(
        string $storedPath,
        int $maxWidth = 1200,
        int $quality = 78,
    ): string {
        $disk = Storage::disk('public');
        if (! $disk->exists($storedPath)) {
            return $storedPath;
        }

        try {
            $fullPath = $disk->path($storedPath);
            $image = Image::decodePath($fullPath);
            $image->scaleDown(width: $maxWidth);
            $encoded = $image->encodeUsingMediaType('image/webp', quality: $quality);

            $newPath = preg_replace('/\.[^.]+$/', '.webp', $storedPath) ?: ($storedPath.'.webp');
            $disk->put($newPath, (string) $encoded);

            if ($newPath !== $storedPath) {
                $disk->delete($storedPath);
            }

            return $newPath;
        } catch (Throwable) {
            return $storedPath;
        }
    }
}
