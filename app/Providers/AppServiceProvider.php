<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('view-all', function (User $user): bool {
            return $user->isAdmin();
        });

        Gate::define('manage-student', function (User $user, Student $student): bool {
            return $user->isAdmin() || $user->id === $student->user_id;
        });

        Gate::define('manage-course', function (User $user, Course $course): bool {
            return $user->isAdmin() || $user->id === $course->user_id;
        });
    }
}