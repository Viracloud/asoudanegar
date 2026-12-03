<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Support\Facades\Gate;

class HeroSlidePolicy
{
    public function viewAny(User $user): bool
    {
        return Gate::forUser($user)->allows('access-admin');
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user): bool
    {
        return $this->viewAny($user);
    }
}
