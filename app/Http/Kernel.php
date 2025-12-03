<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array
     */
    protected $middleware = [
        
        \Illuminate\Http\Middleware\HandleCors::class, // Middleware untuk CORS
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class, // Middleware untuk validasi ukuran post
        
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class, // Middleware untuk menambahkan cookie yang sudah排队
        \Illuminate\Session\Middleware\StartSession::class, // Middleware untuk memulai sesi
        \Illuminate\Session\Middleware\AuthenticateSession::class, // Middleware untuk autentikasi sesi
        
        \Illuminate\View\Middleware\ShareErrorsFromSession::class, // Middleware untuk membagikan error untuk view
        
        \Illuminate\Routing\Middleware\SubstituteBindings::class, // Middleware untuk penggantian binding route
    ];

    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array
     */
    protected $routeMiddleware = [
        
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class, // Middleware untuk autentikasi dasar
        'bindings' => \Illuminate\Routing\Middleware\SubstituteBindings::class, // Middleware untuk substitusi bindings route
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class, // Middleware untuk set cache headers
        'can' => \Illuminate\Auth\Middleware\Authorize::class, // Middleware untuk pengecekan hak akses
        
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class, // Middleware untuk konfirmasi password
        'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class, // Middleware untuk validasi signature
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class, // Middleware untuk throttle requests
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class, // Middleware untuk memastikan email sudah diverifikasi
        'role' => \App\Http\Middleware\RoleMiddleware::class, // Middleware untuk pengecekan role
        'share.user' => \App\Http\Middleware\ShareUserData::class, // Middleware untuk membagikan data pengguna
    ];
}
