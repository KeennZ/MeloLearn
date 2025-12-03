<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'guru_id',
        'title',
        'description',
        'is_premium',
        'thumbnail_path',
        'content_url',
    ];

    public function guru()
    {
        // Guru pemilik materi
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function accessLogs()
    {
        return $this->hasMany(MaterialAccessLog::class);
    }
}
