<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Term;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@sevencenter.edu.eg'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 2. Teacher: Dr. Ahmed Hassan
        $teacherUser = User::updateOrCreate(
            ['email' => 'ahmed.hassan@sevencenter.edu.eg'],
            [
                'name' => 'Dr. Ahmed Hassan',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'email_verified_at' => now(),
            ]
        );

        Teacher::updateOrCreate(
            ['user_id' => $teacherUser->id],
            [
                'employee_id' => 'TCH-001',
                'qualification' => 'Master',
                'specialization' => 'Mathematics',
                'hire_date' => '2024-09-01',
                'salary' => 12000.00,
                'status' => 'active',
            ]
        );

        // Link teacher to Mathematics subject
        $mathSubject = Subject::where('name', 'Mathematics')->first();
        if ($mathSubject) {
            $teacherRecord = Teacher::where('user_id', $teacherUser->id)->first();
            $teacherRecord->subjects()->attach($mathSubject->id);
        }

        // 3. Students: both in Primary Grade 1
        $grade1 = Grade::where('grade_number', 1)->first();

        $students = [
            [
                'name' => 'Nour Ahmed Hassan',
                'email' => 'nour@example.com',
                'student_number' => 'STU-0001',
                'parent_name' => 'Ahmed Hassan',
                'parent_phone' => '+201000000001',
                'date_of_birth' => '2018-05-12',
                'address' => 'Cairo, Egypt',
            ],
            [
                'name' => 'Youssef El-Sayed',
                'email' => 'youssef@example.com',
                'student_number' => 'STU-0002',
                'parent_name' => 'El-Sayed Mohamed',
                'parent_phone' => '+201000000002',
                'date_of_birth' => '2018-07-20',
                'address' => 'Giza, Egypt',
            ],
        ];

        $studentRecords = [];

        foreach ($students as $s) {
            $user = User::updateOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['name'],
                    'password' => Hash::make('password'),
                    'role' => 'student',
                    'email_verified_at' => now(),
                ]
            );

            $student = Student::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'student_number' => $s['student_number'],
                    'current_grade_id' => $grade1->id,
                    'enrollment_status' => 'active',
                    'date_of_birth' => $s['date_of_birth'],
                    'parent_name' => $s['parent_name'],
                    'parent_phone' => $s['parent_phone'],
                    'address' => $s['address'],
                ]
            );

            $studentRecords[$s['email']] = $student;
        }

        // 4. Enrollments: Grade 1 -> Term 1 -> 6 subjects for both students
        $term1 = Term::where('grade_id', $grade1->id)
            ->where('term_name', 'first')
            ->first();

        $grade1Subjects = [
            'Arabic Language',
            'Mathematics',
            'English (Connect)',
            'Discover (Multidisciplinary)',
            'Religious Education (Islamic / Christian)',
            'Physical Education',
        ];

        $enrollmentDate = '2026-09-01';
        $monthlyFees = 800.00;

        foreach ($studentRecords as $student) {
            foreach ($grade1Subjects as $subjectName) {
                $subject = Subject::where('name', $subjectName)->first();

                Enrollment::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'grade_id' => $grade1->id,
                        'term_id' => $term1->id,
                        'subject_id' => $subject->id,
                    ],
                    [
                        'status' => 'active',
                        'enrollment_date' => $enrollmentDate,
                        'monthly_fees' => $monthlyFees,
                        'payment_status' => 'unpaid',
                    ]
                );
            }
        }
    }
}
