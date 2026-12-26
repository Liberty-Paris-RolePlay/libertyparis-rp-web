<?php

namespace Azuriom\Support;

use Illuminate\Support\Facades\Storage;

final class Thumbnail
{
    /** @return array{url: string, width: int|null, height: int|null} */
    public static function for(string $directory, string $file): array
    {
        $disk = Storage::disk('public');
        $source = $directory.'/'.basename($file);
        $fallback = ['url' => url($disk->url($source)), 'width' => null, 'height' => null];
        if (! function_exists('imagewebp') || ! $disk->exists($source)) {
            return $fallback;
        }

        $width = $directory === 'staff' ? 420 : 720;
        $key = hash('sha256', $source.'|'.$disk->lastModified($source).'|'.$disk->size($source).'|'.$width);
        $target = 'thumbnails/'.$key.'.webp';
        $size = @getimagesize($disk->path($target));
        if (! $size) {
            $path = $disk->path($source);
            $info = @getimagesize($path);
            if (! $info || $info[0] * $info[1] > 16000000) {
                return $fallback;
            }

            $image = match ($info[2]) {
                IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
                IMAGETYPE_PNG => @imagecreatefrompng($path),
                IMAGETYPE_WEBP => @imagecreatefromwebp($path),
                default => false,
            };
            if (! $image) {
                return $fallback;
            }

            $scale = min(1, $width / $info[0], $width / $info[1]);
            $size = [max(1, (int) round($info[0] * $scale)), max(1, (int) round($info[1] * $scale))];
            $thumb = imagecreatetruecolor(...$size);
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            imagecopyresampled($thumb, $image, 0, 0, 0, 0, $size[0], $size[1], $info[0], $info[1]);
            ob_start();
            imagewebp($thumb, null, 78);
            $bytes = ob_get_clean();
            if (! $bytes || ! $disk->put($target, $bytes)) {
                return $fallback;
            }
        }

        return ['url' => url($disk->url($target)), 'width' => $size[0], 'height' => $size[1]];
    }
}
