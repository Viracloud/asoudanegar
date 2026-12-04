<?php

namespace App\Policies;

use App\Models\User;

class BusinessAreaPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->can('access-admin');
    }
}
