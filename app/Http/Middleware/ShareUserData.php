<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class ShareUserData
{
    public function handle($request, Closure $next)
{
    $user = Auth::user();
    dd($user); // Debug untuk melihat apakah data pengguna sudah berhasil didapatkan

    view()->share('user', $user);

    return $next($request);
}

}
