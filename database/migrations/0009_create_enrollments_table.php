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

            // Ensure a student has only one active enrollment at a time
            $table->unique(['student_id', 'status'], 'unique_active_enrollment_per_student');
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
