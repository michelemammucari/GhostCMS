<?php

namespace App\Policies;

use App\Models\Gallery;
use App\Models\User;

class GalleryPolicy
{
    public function delete(User $user, Gallery $image): bool
    {
        return $image->user_id === $user->id;
    }
}
