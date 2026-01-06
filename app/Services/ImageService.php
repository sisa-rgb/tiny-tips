<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class ImageService
{
    public function uploadPostImage(UploadedFile $file): array
    {
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();

        $original = Image::read($file);
        $original->scaleDown(width: 1200);
        $originalPath = 'posts/' . $filename;
        Storage::disk('public')->put($originalPath, $original->toJpeg(85));

        $thumbnail = Image::read($file);
        $thumbnail->cover(400, 300);
        $thumbnailPath = 'posts/thumbnails/' . $filename;
        Storage::disk('public')->put($thumbnailPath, $thumbnail->toJpeg(80));

        return [
            'original' => $originalPath,
            'thumbnail' => $thumbnailPath,
        ];
    }

    public function deletePostImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
