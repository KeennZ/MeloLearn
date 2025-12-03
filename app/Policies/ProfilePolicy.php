<?php
// app/Policies/ProfilePolicy.php
namespace App\Policies;

use App\Models\User;
use App\Models\Profile;

class ProfilePolicy
{
    public function view(User $user, Profile $profile)
    {
        // Cek jika user yang sedang login adalah pemilik profil
        return $user->id === $profile->user_id || $user->isAdmin();
    }

    public function update(User $user, Profile $profile)
    {
        // Hanya pemilik profil atau admin yang bisa memperbarui profil
        return $user->id === $profile->user_id || $user->isAdmin();
    }
}
