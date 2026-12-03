<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Support\Facades\Gate;

class MediaPolicy
{
    public function before(User $user): ?bool
    {
        return Gate::forUser($user)->allows('access-admin') ? null : false;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user): bool
    {
        return true;
    }

    public function delete(User $user): bool
    {
        return true;
    }
}
