<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Level;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        $levels = Level::all()->keyBy('name');

        $grades = [
            // Primary (Grades 1-6)
            ['level' => 'primary', 'grade_number' => 1, 'grade_name' => 'Grade 1', 'capacity' => 40],
            ['level' => 'primary', 'grade_number' => 2, 'grade_name' => 'Grade 2', 'capacity' => 40],
            ['level' => 'primary', 'grade_number' => 3, 'grade_name' => 'Grade 3', 'capacity' => 40],
            ['level' => 'primary', 'grade_number' => 4, 'grade_name' => 'Grade 4', 'capacity' => 40],
            ['level' => 'primary', 'grade_number' => 5, 'grade_name' => 'Grade 5', 'capacity' => 40],
            ['level' => 'primary', 'grade_number' => 6, 'grade_name' => 'Grade 6', 'capacity' => 40],

            // Preparatory (Grades 7-9)
            ['level' => 'preparatory', 'grade_number' => 1, 'grade_name' => 'Grade 7', 'capacity' => 35],
            ['level' => 'preparatory', 'grade_number' => 2, 'grade_name' => 'Grade 8', 'capacity' => 35],
            ['level' => 'preparatory', 'grade_number' => 3, 'grade_name' => 'Grade 9', 'capacity' => 35],

            // Secondary (Grades 10-12)
            ['level' => 'secondary', 'grade_number' => 1, 'grade_name' => 'Grade 10', 'capacity' => 30],
            ['level' => 'secondary', 'grade_number' => 2, 'grade_name' => 'Grade 11', 'capacity' => 30],
            ['level' => 'secondary', 'grade_number' => 3, 'grade_name' => 'Grade 12', 'capacity' => 30],
        ];

        foreach ($grades as $grade) {
            $level = $levels->get($grade['level']);
            Grade::updateOrCreate(
                ['level_id' => $level->id, 'grade_number' => $grade['grade_number']],
                [
                    'grade_name' => $grade['grade_name'],
                    'capacity' => $grade['capacity'],
                    'current_students_count' => 0,
                ]
            );
        }
    }
}
