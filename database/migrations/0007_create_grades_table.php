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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->onDelete('cascade');
            $table->integer('grade_number'); // 1-6 for primary, 1-3 for preparatory/secondary
            $table->string('grade_name'); // "Grade 1", "Grade 2", etc.
            $table->integer('capacity')->nullable(); // max students
            $table->integer('current_students_count')->default(0);
            $table->timestamps();

            // Ensure grade_number is unique within each level
            $table->unique(['level_id', 'grade_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
