<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Models\Module;
use App\Models\Progress;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'title',
        'slug',
        'content_type',
        'content_path',
        'is_free',
        'order',
    ];

    protected $casts = [
        'is_free' => 'boolean',
    ];

    // Lecția aparține unui modul
    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    // Progresul utilizatorilor pe lecția aceasta
    public function progress()
    {
        return $this->hasMany(Progress::class);
    }
}