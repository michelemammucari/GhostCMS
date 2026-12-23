<?php

namespace App\Support;

use App\Models\Gallery;
use App\Models\Post;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

/**
 * Immagini caricate dagli utenti, condivise tra post e galleria.
 */
class ImageStore
{
    public const DIRECTORY = 'images/uploadImages';

    public const RULES = ['image', 'mimes:jpg,jpeg,png,webp', 'max:5048'];

    public function store(UploadedFile $file): string
    {
        $name = $file->hashName();
        $file->move(public_path(self::DIRECTORY), $name);

        return $name;
    }

    /**
     * Elimina il file solo se nessun post e nessuna galleria lo usa ancora.
     */
    public function deleteIfUnused(?string $name): void
    {
        if ($name === null
            || Post::where('image_path', $name)->exists()
            || Gallery::where('image_path', $name)->exists()) {
            return;
        }

        File::delete(public_path(self::DIRECTORY.'/'.basename($name)));
    }
}
