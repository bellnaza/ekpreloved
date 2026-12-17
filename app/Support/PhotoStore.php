<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Laravel\Facades\Image;

/** Saves an uploaded product photo, shrunk to max 1600px and re-encoded (strips EXIF/GPS too). */
final class PhotoStore
{
    public static function store(UploadedFile $file, string $directory = 'products'): string
    {
        $path = $directory.'/'.now()->format('Y/m').'/'.Str::random(32).'.jpg';
        // Intervention Image v4: decode → fix phone rotation → shrink → progressive JPEG without metadata
        $image = Image::decode($file->getRealPath())->orient()->scaleDown(1600, 1600);

        Storage::disk('public')->put($path, (string) $image->encode(new JpegEncoder(quality: 82, progressive: true, strip: true)));

        return $path;
    }
}
