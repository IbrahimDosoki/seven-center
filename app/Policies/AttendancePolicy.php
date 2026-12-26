<?php

namespace App\Policies;

use App\Models\Attendance;
use App\Models\User;

class AttendancePolicy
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
        if ($user->isTeacher() || $user->isAssistant() || $user->isAdmin()) {
            return true;
        }

        return false;
    }

    public function view(User $user, Attendance $attendance): bool
    {
        if ($user->isStudent()) {
            return $attendance->student_id === optional($user->student)->id;
        }

        if ($user->isTeacher() || $user->isAssistant() || $user->isAdmin()) {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        if ($user->isTeacher() || $user->isAssistant() || $user->isAdmin()) {
            return true;
        }

        return false;
    }

    public function update(User $user, Attendance $attendance): bool
    {
        if ($user->isTeacher() || $user->isAssistant() || $user->isAdmin()) {
            return true;
        }

        return false;
    }

    public function delete(User $user, Attendance $attendance): bool
    {
        return false;
    }
}
