<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->defineDashboardGates();
    }

    /**
     * Define dashboard access gates for each role.
     */
    protected function defineDashboardGates(): void
    {
        Gate::define('view-admin-dashboard', fn (User $user) => $user->isAdmin());
        Gate::define('view-teacher-dashboard', fn (User $user) => $user->isTeacher());
        Gate::define('view-assistant-dashboard', fn (User $user) => $user->isAssistant());
        Gate::define('view-student-dashboard', fn (User $user) => $user->isStudent());
    }
}
