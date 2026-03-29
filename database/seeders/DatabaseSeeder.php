<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,      // ← adăugat aici

            UsersSeeder::class,
            CategoriesSeeder::class,
            CoursesSeeder::class,
            ModulesSeeder::class,
            LessonsSeeder::class,
            PurchasesSeeder::class,
            SubscriptionsSeeder::class,
            ProgressSeeder::class,
        ]);
    }
}