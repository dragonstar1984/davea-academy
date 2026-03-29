<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;

class ModulesSeeder extends Seeder
{
    public function run(): void
    {
        Module::create([
            'course_id' => 1,
            'title' => 'Introducere în Laravel',
            'order' => 1,
        ]);

        Module::create([
            'course_id' => 1,
            'title' => 'Routing și Controlere',
            'order' => 2,
        ]);

        Module::create([
            'course_id' => 2,
            'title' => 'Sintaxa Modernă PHP',
            'order' => 1,
        ]);
    }
}