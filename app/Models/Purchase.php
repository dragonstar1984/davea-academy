<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

// Importăm modelele folosite în relații
use App\Models\User;
use App\Models\Course;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'amount',
        'payment_method',
        'transaction_id',
        'is_refunded',
        'purchased_at',
        'stripe_session_id',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_refunded' => 'boolean',
        'purchased_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}