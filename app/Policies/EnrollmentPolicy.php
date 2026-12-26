<?php

namespace App\Policies;

use App\Models\Enrollment;
use App\Models\User;

class EnrollmentPolicy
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

    public function view(User $user, Enrollment $enrollment): bool
    {
        if ($user->isStudent()) {
            return $enrollment->student_id === optional($user->student)->id;
        }

        if ($user->isTeacher() || $user->isAssistant() || $user->isAdmin()) {
            // Teachers/Assistants can view enrollment of students in their scope (Phase 4 will refine this)
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Enrollment $enrollment): bool
    {
        if ($user->isStudent() && $enrollment->student_id === optional($user->student)->id) {
            return true;
        }

        if ($user->isTeacher() || $user->isAssistant() || $user->isAdmin()) {
            return true;
        }

        return false;
    }

    public function delete(User $user, Enrollment $enrollment): bool
    {
        return false;
    }
}
