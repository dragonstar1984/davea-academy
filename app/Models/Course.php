<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Category;
use App\Models\Module;
use App\Models\Lesson;
use App\Models\Purchase;
use App\Models\Subscription;
use App\Models\Progress;
use App\Models\User;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'description',
        'price',
        'image',
        'status',

        // Promo fields
        'promo_percent',
        'promo_limit',
        'promo_used',
        'promo_expires_at',

        // 🔥 FIX: acces premium
        'is_paid',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'status' => 'string',
        'promo_expires_at' => 'datetime',

        // 🔥 FIX: cast boolean
        'is_paid' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELAȚII
    |--------------------------------------------------------------------------
    */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function modules()
    {
        return $this->hasMany(Module::class);
    }

    public function allLessons()
    {
        return $this->hasManyThrough(Lesson::class, Module::class);
    }

    public function lessons()
    {
        return $this->hasManyThrough(Lesson::class, Module::class);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    public function progress()
    {
        return $this->hasMany(Progress::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'course_user')
            ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | LOGICĂ PROMO
    |--------------------------------------------------------------------------
    */

    public function getIsPromoActiveAttribute()
    {
        if (!$this->promo_percent) return false;

        if ($this->promo_limit && $this->promo_used >= $this->promo_limit) {
            return false;
        }

        if ($this->promo_expires_at && now()->gt($this->promo_expires_at)) {
            return false;
        }

        return true;
    }

    public function getDiscountedPriceAttribute()
    {
        if (!$this->isPromoActive) {
            return $this->price;
        }

        return round($this->price - ($this->price * $this->promo_percent / 100), 2);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCES PREMIUM
    |--------------------------------------------------------------------------
    */

    // 🔥 optional, dar util
    public function getIsPaidAttribute($value)
    {
        return (bool) $value;
    }
}
