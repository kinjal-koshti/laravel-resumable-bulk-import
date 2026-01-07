<?php

namespace App\Services\Image;

use App\Models\User;
use App\Models\Image as ImageModel;

class ImageAttachService
{
    public function attach(ImageModel $image): void
    {
        // Find user by image reference (filename from CSV)
        $user = User::where(
            'profile_image_ref_ref',
            $image->filename
        )->first();

        // No matching user → do nothing
        if (!$user) {
            return;
        }

        // If already attached → no-op (idempotent)
        if (
            $user->images()
                 ->where('filename', $image->filename)
                 ->exists()
        ) {
            return;
        }

        // Unset previous primary image
        $user->images()->update([
            'is_primary' => false
        ]);

        // Attach new primary image
        $image->update([
            'user_id'    => $user->id,
            'is_primary' => true
        ]);
    }
}
