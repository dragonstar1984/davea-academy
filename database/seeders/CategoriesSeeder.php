<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        Category::updateOrCreate(
            ['slug' => 'programare'],
            [
                'name' => 'Programare',
                'description' => 'Cursuri pentru dezvoltatori începători și avansați.',
                'icon' => 'code',
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'design'],
            [
                'name' => 'Design',
                'description' => 'Cursuri de UI/UX, grafică și animație.',
                'icon' => 'palette',
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'marketing'],
            [
                'name' => 'Marketing',
                'description' => 'Cursuri de promovare, social media și strategie.',
                'icon' => 'chart',
            ]
        );
    }
}