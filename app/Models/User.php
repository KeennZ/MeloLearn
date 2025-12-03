<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name','email','password','username','phone','role','avatar','bio',
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = ['email_verified_at' => 'datetime'];

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            $url = Storage::disk('public')->url($this->avatar);
            $ver = optional($this->updated_at)->timestamp ?? time();
            return $url.'?v='.$ver;
        }
        return asset('images/default-avatar.png');
    }

    /* ===== Relasi ===== */
    public function categories()
    {
        return $this->belongsToMany(\App\Models\Category::class, 'category_user');
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'guru_id');
    }

    public function course()
    {
        return $this->hasMany(Course::class, 'guru_id');
    }

    public function materials()
    {
        return $this->hasMany(Material::class, 'guru_id');
    }

    public function materialAccessLogs()
    {
        return $this->hasMany(MaterialAccessLog::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
    
    public function notifications()
{
    return $this->hasMany(\App\Models\Notification::class, 'guru_id');
}

    /* ===== Helper role ===== */
    public function hasRole($role): bool     { return $this->role === $role; }
    public function isUser(): bool           { return $this->role === 'user'; }
    public function isGuru(): bool           { return $this->role === 'guru'; }
    public function isAdmin(): bool          { return $this->role === 'admin'; }

   public function accessedMaterials()
{
    return $this->belongsToMany(Material::class, 'user_material_access')
                ->withTimestamps()
                ->orderBy('user_material_access.created_at', 'desc');

}

}
