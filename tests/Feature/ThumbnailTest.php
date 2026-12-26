<?php

namespace Tests\Feature;

use Azuriom\Support\Thumbnail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ThumbnailTest extends TestCase
{
    public function test_social_images_and_responsive_sizes(): void
    {
        foreach (['banque-512-v1.webp' => [512, 288], 'banque-1024-v1.webp' => [1024, 576],
            'organisation-v1.png' => [512, 512], 'partage-v2.jpg' => [1200, 630]] as $file => $size) {
            $path = public_path('assets/libertyparis/media/'.$file);
            $this->assertSame($size, array_slice(getimagesize($path), 0, 2));
            $this->assertLessThan(str_starts_with($file, 'banque') ? 60000 : 200000, filesize($path));
        }
    }

    public function test_thumbnails_preserve_originals_and_reuse_cache(): void
    {
        if (! function_exists('imagewebp')) {
            $this->markTestSkipped('GD WebP required');
        }

        $disk = Storage::fake('public');
        $original = file_get_contents(public_path('assets/libertyparis/banque-de-paris.jpg'));
        foreach (['img' => 720, 'staff' => 420] as $directory => $width) {
            $disk->put($directory.'/test.jpg', $original);
            $thumb = Thumbnail::for($directory, 'test.jpg');
            $this->assertSame($width, $thumb['width']);
            $this->assertStringEndsWith('.webp', $thumb['url']);
            $this->assertSame($thumb, Thumbnail::for($directory, 'test.jpg'));
            $this->assertSame($original, $disk->get($directory.'/test.jpg'));
        }
        $this->assertCount(2, $disk->files('thumbnails'));
    }
}
