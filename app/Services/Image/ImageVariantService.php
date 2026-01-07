<?php

namespace App\Services\Image;

use App\Models\Upload;
use App\Models\Image as ImageModel;
use App\Models\ImageVariant;
use App\Services\Image\ImageAttachService;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageVariantService
{
    protected ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver());
    }

    public function process(Upload $upload): void
    {
        $originalPath = storage_path("app/uploads/{$upload->original_filename}");

        if (!file_exists($originalPath)) {
            return;
        }

        $image = $this->manager->read($originalPath);

        $img = ImageModel::create([
            'upload_id' => $upload->id,
            'filename' => $upload->original_filename
        ]);

        foreach ([256, 512, 1024] as $size) {
            $resized = clone $image;

            $resized->scale(width: $size);

            $path = "uploads/{$size}_{$upload->original_filename}";
            $resized->save(storage_path("app/{$path}"));

            ImageVariant::create([
                'image_id' => $img->id,
                'size' => $size,
                'path' => $path
            ]);
        }

        app(ImageAttachService::class)->attach($img);
    }
}
