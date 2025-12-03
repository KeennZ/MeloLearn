<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    // HAPUS / JANGAN PAKAI: protected $table = 'purchases';
    // Biar default-nya Laravel: 'subscriptions'

    protected $fillable = [
        'user_id',
        'order_number',
        'total',
        'payment_method',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
