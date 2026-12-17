<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Pictures extends Platform
{
    public static function save(UploadedFile $image): string
    {
        $source = @imagecreatefromstring($image->get());
        self::check($source !== false, 'Изображение повреждено.', 'image');
        $path = 'events/'.Str::uuid();
        $width = imagesx($source);
        $height = imagesy($source);
        $cropW = min($width, (int) ($height * 16 / 9));
        $cropH = min($height, (int) ($width * 9 / 16));
        foreach (['small' => 400, 'large' => 1200] as $suffix => $w) {
            $h = (int) ($w * 9 / 16);
            $out = imagecreatetruecolor($w, $h);
            imagecopyresampled($out, $source, 0, 0, intdiv($width - $cropW, 2), intdiv($height - $cropH, 2), $w, $h, $cropW, $cropH);
            ob_start();
            imagewebp($out, null, 86);
            $bytes = ob_get_clean();
            self::check($bytes && Storage::disk('public')->put("$path-$suffix.webp", $bytes), 'Не удалось сохранить изображение.', 'image');
        }

        return $path;
    }

    public static function remove(string $path): void
    {
        Storage::disk('public')->delete(["$path-small.webp", "$path-large.webp"]);
    }
}
