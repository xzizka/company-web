<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

trait HandlesImageUploads
{
    protected function processUploadedImage(
        UploadedFile $file,
        string $directory = 'uploads',
        int $maxWidth = 1200,
        int $quality = 85,
    ): string {
        $manager = new ImageManager(new Driver());

        $image = $manager->read($file);

        if ($image->width() > $maxWidth) {
            $image->resize(width: $maxWidth);
        }

        $filename = time() . '_' . \Illuminate\Support\Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = $directory . '/' . $filename;

        Storage::disk('public')->put($path, $image->toJpeg($quality)->encode());

        return $path;
    }

    protected function deleteUploadedImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
