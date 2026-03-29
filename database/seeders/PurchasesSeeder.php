<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Purchase;

class PurchasesSeeder extends Seeder
{
    public function run(): void
    {
        Purchase::create([
            'user_id' => 1,
            'course_id' => 1,
            'amount' => 199,
            'payment_method' => 'card',
            'transaction_id' => 'TXN-10001',
            'is_refunded' => false,
            'purchased_at' => now(),
        ]);

        Purchase::create([
            'user_id' => 1,
            'course_id' => 2,
            'amount' => 149,
            'payment_method' => 'card',
            'transaction_id' => 'TXN-10002',
            'is_refunded' => false,
            'purchased_at' => now(),
        ]);
    }
}