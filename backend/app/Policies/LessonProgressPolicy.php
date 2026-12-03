<?php

namespace App\Policies;

use App\Models\LessonProgress;
use App\Models\User;

class LessonProgressPolicy
{
    public function viewAny(User $u): bool
    {
        return $u->can('enrollments.manage');
    }

    public function view(User $u, LessonProgress $p): bool
    {
        return $u->can('enrollments.manage');
    }

    public function create(User $u): bool
    {
        return false;
    }

    public function update(User $u, LessonProgress $p): bool
    {
        return false;
    }

    public function delete(User $u, LessonProgress $p): bool
    {
        return false;
    }

    public function deleteAny(User $u): bool
    {
        return false;
    }
}
