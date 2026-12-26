<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            // Primary (Grades 1-6)
            ['name' => 'Arabic Language', 'code' => 'ARAB-PRI', 'description' => 'Arabic language for primary stage.', 'is_core' => true],
            ['name' => 'Mathematics', 'code' => 'MATH-PRI', 'description' => 'Mathematics for primary stage.', 'is_core' => true],
            ['name' => 'English (Connect)', 'code' => 'ENG-CONNECT', 'description' => 'English language (Connect curriculum) for primary stage.', 'is_core' => true],
            ['name' => 'Discover (Multidisciplinary)', 'code' => 'DISCOVER', 'description' => 'Multidisciplinary Discover subject for primary stage.', 'is_core' => true],
            ['name' => 'Religious Education (Islamic / Christian)', 'code' => 'REL-EDU', 'description' => 'Religious education (Islamic or Christian).', 'is_core' => true],
            ['name' => 'Physical Education', 'code' => 'PE-PRI', 'description' => 'Physical education for primary stage.', 'is_core' => true],
            ['name' => 'Values & Respect for Others', 'code' => 'VALUES', 'description' => 'Values and respect for others.', 'is_core' => true],
            ['name' => 'Science', 'code' => 'SCI-PRI', 'description' => 'Science for primary stage.', 'is_core' => true],
            ['name' => 'Social Studies', 'code' => 'SOC-STUDIES', 'description' => 'Social studies (history & geography for preparatory levels).', 'is_core' => true],
            ['name' => 'Information & Communication Technology (ICT)', 'code' => 'ICT', 'description' => 'ICT and computer basics.', 'is_core' => true],
            ['name' => 'Professional Skills', 'code' => 'PROF-SKILLS', 'description' => 'Professional and life skills.', 'is_core' => true],

            // Preparatory (Grades 7-9)
            ['name' => 'Mathematics (Algebra & Geometry)', 'code' => 'MATH-PREP', 'description' => 'Mathematics (algebra & geometry) for preparatory stage.', 'is_core' => true],
            ['name' => 'English (First Foreign Language)', 'code' => 'ENG-FFL', 'description' => 'English as first foreign language for preparatory & secondary stages.', 'is_core' => true],
            ['name' => 'Art Education', 'code' => 'ART-EDU', 'description' => 'Art education.', 'is_core' => true],

            // Secondary (Grades 10-12)
            ['name' => 'Egyptian History', 'code' => 'EGY-HIST', 'description' => 'Egyptian history.', 'is_core' => true],
            ['name' => 'Integrated Sciences', 'code' => 'INTEGRATED-SCI', 'description' => 'Integrated sciences.', 'is_core' => true],
            ['name' => 'Philosophy & Logic', 'code' => 'PHIL-LOGIC', 'description' => 'Philosophy and logic.', 'is_core' => true],
            ['name' => 'Second Foreign Language (French / German / Italian / Spanish)', 'code' => 'SFL', 'description' => 'Second foreign language.', 'is_core' => true],
            ['name' => 'Programming & Computer Science', 'code' => 'PROG-CS', 'description' => 'Programming and computer science.', 'is_core' => true],
            ['name' => 'Accounting', 'code' => 'ACCT', 'description' => 'Accounting (elective).', 'is_core' => false],
            ['name' => 'Business Administration', 'code' => 'BUS-ADMIN', 'description' => 'Business administration (elective).', 'is_core' => false],
            ['name' => 'Psychology', 'code' => 'PSYCH', 'description' => 'Psychology (elective).', 'is_core' => false],
            ['name' => 'Physics', 'code' => 'PHYS', 'description' => 'Physics.', 'is_core' => true],
            ['name' => 'Biology', 'code' => 'BIOL', 'description' => 'Biology.', 'is_core' => true],
            ['name' => 'Chemistry', 'code' => 'CHEM', 'description' => 'Chemistry.', 'is_core' => true],
            ['name' => 'Advanced Biology', 'code' => 'ADV-BIOL', 'description' => 'Advanced biology (elective).', 'is_core' => false],
            ['name' => 'Advanced Chemistry', 'code' => 'ADV-CHEM', 'description' => 'Advanced chemistry (elective).', 'is_core' => false],
            ['name' => 'Advanced Mathematics', 'code' => 'ADV-MATH', 'description' => 'Advanced mathematics (elective).', 'is_core' => false],
            ['name' => 'Advanced Physics', 'code' => 'ADV-PHYS', 'description' => 'Advanced physics (elective).', 'is_core' => false],
            ['name' => 'Advanced Economics', 'code' => 'ADV-ECON', 'description' => 'Advanced economics (elective).', 'is_core' => false],
            ['name' => 'Advanced Geography', 'code' => 'ADV-GEO', 'description' => 'Advanced geography (elective).', 'is_core' => false],
            ['name' => 'Advanced Statistics', 'code' => 'ADV-STATS', 'description' => 'Advanced statistics (elective).', 'is_core' => false],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(['code' => $subject['code']], $subject);
        }
    }
}
