<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'grade_id',
        'term_id',
        'subject_id',
        'status',
        'enrollment_date',
        'monthly_fees',
        'payment_status',
    ];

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

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Scope: only enrollments visible to the given user.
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

            return $query->whereIn('subject_id', $subjectIds);
        }

        return $query->whereRaw('1 = 0');
    }
}
