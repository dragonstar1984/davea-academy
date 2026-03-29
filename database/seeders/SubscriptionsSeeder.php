<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subscription;

class SubscriptionsSeeder extends Seeder
{
    public function run(): void
    {
        Subscription::create([
            'user_id' => 1,
            'course_id' => 1,
            'status' => 'active',
            'starts_at' => now(),
            'expires_at' => now()->addMonth(),
        ]);

        Subscription::create([
            'user_id' => 1,
            'course_id' => 2,
            'status' => 'expired',
            'starts_at' => now()->subMonths(2),
            'expires_at' => now()->subMonth(),
        ]);
    }
}