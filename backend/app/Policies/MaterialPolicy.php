<?php

namespace App\Policies;

use App\Models\Material;
use App\Models\User;

class MaterialPolicy
{
    public function viewAny(User $u): bool
    {
        return $u->can('content.manage');
    }

    public function view(User $u, Material $m): bool
    {
        return $u->can('content.manage');
    }

    public function create(User $u): bool
    {
        return $u->can('content.manage');
    }

    public function update(User $u, Material $m): bool
    {
        return false;
    }

    public function delete(User $u, Material $m): bool
    {
        return false;
    }

    public function deleteAny(User $u): bool
    {
        return false;
    }
}
