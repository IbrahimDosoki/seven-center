<?php

namespace Database\Seeders;

use App\Models\Level;
use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['name' => 'primary', 'code' => 'PRI', 'description' => 'Primary stage (Grades 1-6).'],
            ['name' => 'preparatory', 'code' => 'PREP', 'description' => 'Preparatory stage (Grades 7-9).'],
            ['name' => 'secondary', 'code' => 'SEC', 'description' => 'Secondary (Baccalaureate) stage (Grades 10-12).'],
        ];

        foreach ($levels as $level) {
            Level::updateOrCreate(['code' => $level['code']], $level);
        }
    }
}
