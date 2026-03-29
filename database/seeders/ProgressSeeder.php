<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Progress;

class ProgressSeeder extends Seeder
{
    public function run(): void
    {
        // Lecția 1 din cursul 1, modulul 1 — completată
        Progress::create([
            'user_id' => 1,
            'course_id' => 1,
            'module_id' => 1,
            'lesson_id' => 1,
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        // Lecția 2 din cursul 1, modulul 2 — necompletată
        Progress::create([
            'user_id' => 1,
            'course_id' => 1,
            'module_id' => 2,
            'lesson_id' => 2,
            'is_completed' => false,
            'completed_at' => null,
        ]);

        // Lecția 3 din cursul 2, modulul 3 — completată
        Progress::create([
            'user_id' => 1,
            'course_id' => 2,
            'module_id' => 3,
            'lesson_id' => 3,
            'is_completed' => true,
            'completed_at' => now(),
        ]);
    }
}