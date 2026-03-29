<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CoursesSeeder extends Seeder
{
    public function run(): void
    {
        Course::create([
            'category_id' => 1,
            'title' => 'Laravel pentru Începători',
            'slug' => 'laravel-pentru-incepatori',
            'description' => 'Un curs complet pentru a învăța Laravel de la zero.',
            'price' => 199,
            'image' => 'laravel.jpg',
        ]);

        Course::create([
            'category_id' => 1,
            'title' => 'PHP Modern',
            'slug' => 'php-modern',
            'description' => 'Tot ce trebuie să știi despre PHP 8+.',
            'price' => 149,
            'image' => 'php.jpg',
        ]);

        Course::create([
            'category_id' => 2,
            'title' => 'UI/UX Design Fundamentals',
            'slug' => 'ui-ux-design-fundamentals',
            'description' => 'Principiile esențiale ale designului modern.',
            'price' => 249,
            'image' => 'design.jpg',
        ]);
    }
}