<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'enrollment_id',
        'student_id',
        'grade_id',
        'term_id',
        'date',
        'status',
        'marked_by',
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    /**
     * Scope: only attendance records visible to the given user.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin() || $user->isAssistant()) {
            return $query;
        }

        if ($user->isStudent()) {
            return $query->where('student_id', optional($user->student)->id);
        }

        if ($user->isTeacher()) {
            $teacher = $user->teacher;

            if (! $teacher) {
                return $query->whereRaw('1 = 0');
            }

            $subjectIds = $teacher->subjects()->pluck('subjects.id');

            return $query->whereHas('enrollment', function (Builder $q) use ($subjectIds) {
                $q->whereIn('subject_id', $subjectIds);
            });
        }

        return $query->whereRaw('1 = 0');
    }
}
