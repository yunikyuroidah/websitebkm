<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class ImageService
{
    public static function toDataUri(UploadedFile $file): string
    {
        return 'data:' . $file->getMimeType() . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));
    }
}
