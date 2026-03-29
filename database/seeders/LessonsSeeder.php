<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lesson;

class LessonsSeeder extends Seeder
{
    public function run(): void
    {
        Lesson::create([
            'course_id' => 1,
            'module_id' => 1,
            'title' => 'Instalarea Laravel',
            'slug' => 'instalarea-laravel',
            'content_type' => 'video',
            'content_path' => 'videos/laravel/install.mp4',
            'is_free' => true,
            'order' => 1,
        ]);

        Lesson::create([
            'course_id' => 1,
            'module_id' => 2,
            'title' => 'Crearea primului controller',
            'slug' => 'primul-controller',
            'content_type' => 'video',
            'content_path' => 'videos/laravel/controller.mp4',
            'is_free' => false,
            'order' => 1,
        ]);

        Lesson::create([
            'course_id' => 2,
            'module_id' => 3,
            'title' => 'Introducere în PHP 8',
            'slug' => 'introducere-php-8',
            'content_type' => 'video',
            'content_path' => 'videos/php/intro.mp4',
            'is_free' => true,
            'order' => 1,
        ]);
    }
}