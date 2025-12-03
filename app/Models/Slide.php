<?php
// app/Models/Slide.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id', // foreign key
        'title',
        'content',
    ];

    // Relasi ke materi
    public function material()
{
    return $this->belongsTo(Material::class, 'material_id');
}
}
