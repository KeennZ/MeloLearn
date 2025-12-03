<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'content',
        'guru_id',
        'category_id',
        'visibility',
        'published_at',
        'slides',      // ← penting
        'questions',   // ← tambahkan ini
    ];

    protected $casts = [
    'slides' => 'array',
    'questions' => 'array',
];


    protected $dates = [
        'deleted_at',
        'published_at',
    ];

    // Relasi
    public function guru()
{
    return $this->belongsTo(User::class, 'guru_id');  // Relasi banyak ke satu
}


    public function category()
    {
        return $this->belongsTo(\App\Models\Category::class, 'category_id');
    }

    // Scope
    public function scopePublished($q)
    {
        return $q->where('visibility', 'published');
    }
}
