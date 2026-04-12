<?php

namespace App\Policies;

use App\Models\GrantForm;
use App\Models\User;

class GrantFormPolicy
{
    /**
     * Faqat o‘zi yaratgan arizani o‘zgartira oladi
     */
    public function update(User $user, GrantForm $grantForm): bool
    {
        return $user->id === $grantForm->user_id;
    }

    /**
     * Faqat o‘zi yaratgan arizani o‘chira oladi
     */
    public function delete(User $user, GrantForm $grantForm): bool
    {
        return $user->id === $grantForm->user_id;
    }
}
