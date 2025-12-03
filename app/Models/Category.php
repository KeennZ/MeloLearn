<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Karena tabel kamu bernama "category" (singular)
    protected $table = 'category';

    // Fields yang boleh diisi
    protected $fillable = ['name'];

    // Relasi ke guru (user dengan role guru)
    public function teachers()
    {
        return $this->belongsToMany(
            \App\Models\User::class,
            'category_user',
            'category_id', // FK ke tabel category_user
            'user_id'      // FK ke users
        );
    }

    // Relasi ke materi
    public function materials()
    {
        return $this->hasMany(\App\Models\Material::class, 'category_id');
    }
}
