<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Throwable;

class AvatarService
{
    public const MAX_SIZE_KB = 2048;

    public const DIMENSION = 400;

    /**
     * Crop uploaded avatar to 400x400 square, encode as WebP, store on configured avatar disk,
     * update user's avatar_path, and remove the previous avatar file if any.
     */
    public function updateAvatar(User $user, UploadedFile $file): string
    {
        $diskName = User::avatarDisk();
        $disk = Storage::disk($diskName);
        $oldPath = $user->avatar_path;

        $filename = 'avatars/'.$user->id.'-'.Str::uuid()->toString().'.webp';

        try {
            $image = Image::decode($file->getRealPath());
            $image->cover(self::DIMENSION, self::DIMENSION);
            $encoded = $image->encodeUsingMediaType('image/webp', quality: 82);

            $disk->put($filename, (string) $encoded, ['visibility' => 'public']);
            $newPath = $filename;
        } catch (Throwable) {
            $newPath = $file->storePublicly('avatars', $diskName);
        }

        $user->forceFill(['avatar_path' => $newPath])->save();

        if (filled($oldPath) && $oldPath !== $newPath && ! str_starts_with($oldPath, 'http')) {
            $disk->delete($oldPath);
        }

        return $newPath;
    }

    /**
     * Remove the user's current avatar file from disk and clear avatar_path.
     */
    public function deleteAvatar(User $user): void
    {
        $oldPath = $user->avatar_path;

        $user->forceFill(['avatar_path' => null])->save();

        if (filled($oldPath) && ! str_starts_with($oldPath, 'http')) {
            Storage::disk(User::avatarDisk())->delete($oldPath);
        }
    }
}
