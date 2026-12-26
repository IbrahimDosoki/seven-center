<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('grade_id')->nullable()->constrained('grades')->onDelete('set null');
            $table->foreignId('term_id')->nullable()->constrained('terms')->onDelete('set null');
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'excused']);
            $table->enum('marked_by', ['teacher', 'assistant', 'admin']);
            $table->timestamps();

            // Ensure each enrollment has at most one attendance record per day
            $table->unique(['enrollment_id', 'date'], 'unique_attendance_per_enrollment_per_day');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};
