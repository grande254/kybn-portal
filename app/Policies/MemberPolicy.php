<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Member;
use App\Models\User;

class MemberPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role->canAccessAdmin();
    }

    public function view(User $user, Member $member): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Member $member): bool
    {
        return $this->viewAny($user);
    }

    public function approve(User $user, Member $member): bool
    {
        return $this->viewAny($user);
    }

    public function reject(User $user, Member $member): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function delete(User $user, Member $member): bool
    {
        return false;
    }

    public function restore(User $user, Member $member): bool
    {
        return false;
    }

    public function forceDelete(User $user, Member $member): bool
    {
        return false;
    }
}
