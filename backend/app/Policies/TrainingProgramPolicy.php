<?php

namespace App\Policies;

use App\Models\TrainingProgram;
use App\Models\User;

class TrainingProgramPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('programs.manage');
    }

    public function view(User $user, TrainingProgram $program): bool
    {
        return $user->can('programs.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('programs.manage');
    }

    public function update(User $user, TrainingProgram $program): bool
    {
        return $user->can('programs.manage');
    }

    public function delete(User $user, TrainingProgram $program): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
