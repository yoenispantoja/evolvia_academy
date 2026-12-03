<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->can('users.manage');
    }

    public function view(User $actor, User $target): bool
    {
        return $this->update($actor, $target);
    }

    public function create(User $actor): bool
    {
        return $actor->hasRole('super_administrator');
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->hasRole('super_administrator') || ($actor->can('users.manage') && $target->hasRole('student') && ! $target->hasAnyRole(['manager', 'super_administrator', 'instructor']));
    }

    public function delete(User $actor, User $target): bool
    {
        return false;
    }

    public function deleteAny(User $actor): bool
    {
        return false;
    }
}
