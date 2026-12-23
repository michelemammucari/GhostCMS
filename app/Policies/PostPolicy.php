<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    public function view(User $user, Post $post): Response
    {
        // 404 e non 403: non riveliamo che esiste una bozza altrui.
        return $post->isLive() || $this->owns($user, $post) ? Response::allow() : Response::denyAsNotFound();
    }

    public function update(User $user, Post $post): bool
    {
        return $this->owns($user, $post);
    }

    public function delete(User $user, Post $post): bool
    {
        return $this->owns($user, $post);
    }

    private function owns(User $user, Post $post): bool
    {
        return $post->user_id === $user->id;
    }
}
