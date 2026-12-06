<?php

namespace App\Policies;

use App\Models\Blog;
use App\Models\User;

class BlogPolicy
{
    public function create(User $user): bool
    {
        return $user->can('createPost');
    }

    public function update(User $user, Blog $blog): bool
    {
        // Адміністратор редагує будь-який запис
        if ($user->can('updatePost')) {
            return true;
        }
        // Автор: лише власний
        return $user->can('updateOwnPost')
            && (int) $blog->user_id === (int) $user->id;
    }

    public function delete(User $user, Blog $blog): bool
    {
        return $user->hasRole('admin');
    }
}
