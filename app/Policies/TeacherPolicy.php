<?php

namespace App\Policies;

use App\Models\Teacher;
use App\Models\User;

class TeacherPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, Teacher $teacher): bool
    {
        return $user->teacher && $user->teacher->id === $teacher->id;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Teacher $teacher): bool
    {
        return false;
    }

    public function delete(User $user, Teacher $teacher): bool
    {
        return false;
    }
}
