<?php

namespace Database\Seeders;

use App\Models\Grade;
use App\Models\Term;
use Illuminate\Database\Seeder;

class TermSeeder extends Seeder
{
    public function run(): void
    {
        $grades = Grade::all();

        $termDates = [
            'first' => [
                'start_date' => '2026-09-01',
                'end_date' => '2027-01-15',
            ],
            'second' => [
                'start_date' => '2027-02-01',
                'end_date' => '2027-06-20',
            ],
        ];

        foreach ($grades as $grade) {
            foreach (['first', 'second'] as $termName) {
                Term::updateOrCreate(
                    ['grade_id' => $grade->id, 'term_name' => $termName],
                    [
                        'start_date' => $termDates[$termName]['start_date'],
                        'end_date' => $termDates[$termName]['end_date'],
                        'is_active' => false,
                    ]
                );
            }
        }
    }
}
