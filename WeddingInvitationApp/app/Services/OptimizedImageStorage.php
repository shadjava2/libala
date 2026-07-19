<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;
use Throwable;

class OptimizedImageStorage
{
    public function __construct(
        private readonly ImageManager $imageManager
    ) {}

    /**
     * Stocke une image sur le disque "public" après redimensionnement et compression.
     * En cas d’échec (fichier non pris en charge, animation, etc.), repli sur le stockage brut.
     */
    public function store(UploadedFile $file, string $directory): string
    {
        $directory = trim($directory, '/');
        $real = $file->getRealPath();
        if ($real === false) {
            return $file->store($directory, 'public');
        }

        try {
            $image = $this->imageManager->decodePath($real);
        } catch (Throwable) {
            return $file->store($directory, 'public');
        }

        if ($image->isAnimated()) {
            return $file->store($directory, 'public');
        }

        $this->scaleDown($image);

        return $this->encodeAndWrite(
            $image,
            $directory.'/'.Str::ulid(),
            storage_path('app/public')
        );
    }

    private function scaleDown(ImageInterface $image): void
    {
        $max = (int) config('images.max_width', 1600);
        if ($max < 1) {
            return;
        }
        if ($image->width() > $max) {
            $image->scaleDown(width: $max);
        }
    }

    private function encodeAndWrite(ImageInterface $image, string $relativePathWithoutExt, string $publicRoot): string
    {
        $webpQ = (int) config('images.webp_quality', 80);
        $jpegQ = (int) config('images.jpeg_quality', 85);

        try {
            $encoded = $image->encodeUsingFormat(Format::WEBP, quality: $webpQ);
            $rel = $relativePathWithoutExt.'.webp';
        } catch (Throwable) {
            $encoded = $image->encodeUsingFormat(Format::JPEG, quality: $jpegQ);
            $rel = $relativePathWithoutExt.'.jpg';
        }

        $full = $publicRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $rel);
        $dir = dirname($full);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $encoded->save($full);

        return $rel;
    }
}
