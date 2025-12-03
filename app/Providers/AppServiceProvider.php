<?php

// app/Providers/AppServiceProvider.php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Course;
use App\Models\Profile;
use App\Policies\CoursePolicy;
use App\Policies\ProfilePolicy;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Mendaftarkan Policy untuk Course
        Gate::define('create-course', [CoursePolicy::class, 'create']);
        Gate::define('update-course', [CoursePolicy::class, 'update']);
        Gate::define('view-course', [CoursePolicy::class, 'view']);
        
        // Mendaftarkan Policy untuk Profile
        Gate::define('view-profile', [ProfilePolicy::class, 'view']);
        Gate::define('update-profile', [ProfilePolicy::class, 'update']);
    }

    public function register()
    {
        //
    }
}
