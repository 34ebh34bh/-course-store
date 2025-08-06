<?php

namespace App\Providers;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Gate::define('admin', function ($user) {
            return $user->role == 'admin';
        });

        Gate::define('teacher', function ($user) {
            return $user->role == 'teacher';
        });

        Gate::define('teacher_update', function ($user) {
            return in_array($user->role, ['teacher', 'admin']);
        });

        Gate::define('teacher_delete', function ($user) {
            return in_array($user->role,  ['teacher', 'admin']);
        });

        Gate::define('student_course', function ($user) {
            return $user->role == 'student';
        });
    }
}
