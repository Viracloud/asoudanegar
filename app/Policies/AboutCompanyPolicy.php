<?php

namespace App\Policies;

use App\Models\User;

class AboutCompanyPolicy
{
    public function update(User $user): bool
    {
        return $user->can('access-admin') && $user->hasVerifiedEmail();
    }
}
