<?php

namespace App\Policies;

use App\Models\Enrollment;
use App\Models\User;

class EnrollmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('enrollments.manage');
    }

    public function view(User $user, Enrollment $enrollment): bool
    {
        return $enrollment->user_id === $user->id || $user->can('enrollments.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('enrollments.manage');
    }

    public function update(User $user, Enrollment $enrollment): bool
    {
        return false;
    }

    public function delete(User $user, Enrollment $enrollment): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
