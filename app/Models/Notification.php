<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
    'type',
    'guru_id',
    'user_id',
    'material_id',
    'message',
    'read_at',
];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    
}
