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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('grade_id')->constrained()->onDelete('cascade');
            $table->foreignId('term_id')->nullable()->constrained('terms')->onDelete('set null');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');

            // Enrollment status
            $table->enum('status', ['active', 'completed', 'dropped'])->default('active');
            $table->date('enrollment_date');
            $table->decimal('monthly_fees', 10, 2)->nullable();
            $table->enum('payment_status', ['paid', 'partial', 'unpaid'])->default('unpaid');

            $table->timestamps();

            // A student may enroll in many subjects per grade/term, but only once per
            // (student, grade, term, subject) combination.
            $table->unique(['student_id', 'grade_id', 'term_id', 'subject_id'], 'unique_student_grade_term_subject');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
