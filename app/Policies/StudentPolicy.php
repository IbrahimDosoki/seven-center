<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    /**
     * Admin has full access to all student operations.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any students.
     * Teachers and Assistants can view student lists.
     */
    public function viewAny(User $user): bool
    {
        return $user->isTeacher() || $user->isAssistant();
    }

    /**
     * Determine whether the user can view a specific student.
     * - Assistant: can view any student info.
     * - Teacher: can view (data scoping in Phase 4 will restrict to assigned students).
     * - Student: can view only their own record.
     */
    public function view(User $user, Student $student): bool
    {
        if ($user->isAssistant() || $user->isTeacher()) {
            return true;
        }

        if ($user->isStudent()) {
            return $user->student && $user->student->id === $student->id;
        }

        return false;
    }

    /**
     * Determine whether the user can create students. Only Admin.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update student info.
     * Assistant can update basic operational info if permitted.
     */
    public function update(User $user, Student $student): bool
    {
        if ($user->isAssistant()) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete a student. Only Admin.
     */
    public function delete(User $user, Student $student): bool
    {
        return false;
    }
}
